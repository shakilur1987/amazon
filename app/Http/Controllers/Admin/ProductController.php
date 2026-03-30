<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\Storage;
use App\Models\Media;

class ProductController extends Controller
{
    protected $aiService;

    public function __construct(\App\Services\AIService $aiService)
    {
        $this->aiService = $aiService;
    }

    public function index(Request $request)
    {
        $search = $request->query('search');
        $products = Product::when($search, function ($query, $search) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%")
                  ->orWhere('asin', 'like', "%{$search}%");
        })->latest()
          ->paginate(10)
          ->withQueryString();

        return view('admin.products.index', compact('products', 'search'));
    }

    public function create()
    {
        return view('admin.products.form');
    }

    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();
        
        $requestedSlug = $request->input('slug') ?: Str::slug($request->input('name'));
        $data['slug'] = Product::generateUniqueSlug($requestedSlug);

        // Safely map arrays
        $data['pros'] = array_values(array_filter($request->input('pros', []), fn($v) => !empty(trim($v))));
        $data['cons'] = array_values(array_filter($request->input('cons', []), fn($v) => !empty(trim($v))));
        $data['key_features'] = array_values(array_filter($request->input('key_features', []), fn($v) => !empty(trim($v))));

        \Illuminate\Support\Facades\DB::beginTransaction();

        try {
            $product = Product::create($data);

            if ($request->filled('affiliate_url')) {
                $product->affiliateLinks()->create([
                    'url' => $request->affiliate_url,
                    'store_name' => 'Amazon',
                    'is_active' => true,
                    'cta_text' => 'Check Current Price'
                ]);
            }

            // Sync Gallery
            if ($request->has('gallery_ids')) {
                $syncData = [];
                foreach ($request->input('gallery_ids') as $index => $id) {
                    $syncData[$id] = ['sort_order' => $index];
                }
                $product->gallery()->sync($syncData);
            }

            \Illuminate\Support\Facades\DB::commit();
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            return back()->withErrors(['error' => 'Failed to save product: ' . $e->getMessage()])->withInput();
        }

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.form', compact('product'));
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $data = $request->validated();
        
        $requestedSlug = $request->input('slug') ?: Str::slug($request->input('name'));
        $data['slug'] = Product::generateUniqueSlug($requestedSlug, $product->id);

        // Safely map arrays
        $data['pros'] = array_values(array_filter($request->input('pros', []), fn($v) => !empty(trim($v))));
        $data['cons'] = array_values(array_filter($request->input('cons', []), fn($v) => !empty(trim($v))));
        $data['key_features'] = array_values(array_filter($request->input('key_features', []), fn($v) => !empty(trim($v))));

        \Illuminate\Support\Facades\DB::beginTransaction();

        try {
            $product->update($data);

            if ($request->filled('affiliate_url')) {
                $product->affiliateLinks()->updateOrCreate(
                    ['product_id' => $product->id],
                    [
                        'url' => $request->affiliate_url,
                        'store_name' => 'Amazon',
                        'is_active' => true,
                        'cta_text' => 'Check Current Price'
                    ]
                );
            }

            // Sync Gallery
            if ($request->has('gallery_ids')) {
                $syncData = [];
                foreach ($request->input('gallery_ids') as $index => $id) {
                    $syncData[$id] = ['sort_order' => $index];
                }
                $product->gallery()->sync($syncData);
            }

            \Illuminate\Support\Facades\DB::commit();
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            return back()->withErrors(['error' => 'Failed to update product: ' . $e->getMessage()])->withInput();
        }

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        \Illuminate\Support\Facades\Gate::authorize('delete-content');
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully.');
    }


    public function generateFromAI(Request $request)
    {
        try {
            $url = $request->url;
            if (!$url || !filter_var($url, FILTER_VALIDATE_URL)) {
                return response()->json(['success' => false, 'message' => 'Invalid Product URL'], 400);
            }

            // 1. PHP cURL Scraper with Professional User-Agent (Chrome 119)
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/119.0.0.0 Safari/537.36');
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
            curl_setopt($ch, CURLOPT_TIMEOUT, 15);
            $html = curl_exec($ch);
            curl_close($ch);

            // 2. Extract Fallback Name from URL Slug
            $fallbackName = $this->extractNameFromUrl($url);

            // 3. Block Detection: If HTML is too sparse, it's likely a bot challenge
            if (!$html || strlen($html) < 1000) {
                $html = "SYSTEM_NOTE: Amazon blocked the direct scraper. Please use your internal knowledge for: " . $fallbackName;
            }

            // 4. Call AI Service (Strict URL Scraper Mode)
            $content = $this->aiService->generateReviewFromHtml($html, $fallbackName);

            return response()->json([
                'success' => true,
                'data' => $content,
                'amazon_url' => $url,
                'asin' => $this->extractAsin($url)
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('AI Generation Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    private function extractNameFromUrl(string $url): string
    {
        $path = parse_url($url, PHP_URL_PATH);
        if (!$path) return 'Product';
        
        $parts = explode('/', trim($path, '/'));
        $slug = $parts[0] ?? 'Product';
        
        // Amazon specific: if it starts with 'gp' or 'dp', the name is likely missing or elsewhere
        if (in_array($slug, ['gp', 'dp'])) return 'Amazon Product';
        
        return ucwords(str_replace(['-', '_'], ' ', $slug));
    }

    private function processAiImage(array $data): ?Media
    {
        try {
            $source = $data['image_url'] ?? $data['base64_image'] ?? null;
            if (!$source) return null;

            $manager = new ImageManager(new Driver());
            $image = $manager->read($source);
            
            $filename = 'ai_scrape_' . time() . '_' . Str::random(5) . '.webp';
            $path = 'media/' . $filename;
            
            $encoded = $image->toWebp(80);
            Storage::disk('public')->put($path, $encoded);

            return Media::create([
                'filename' => $filename,
                'path' => $path,
                'url' => asset('storage/' . $path),
                'mime_type' => 'image/webp',
                'size_bytes' => Storage::disk('public')->size($path),
                'alt_text' => 'Product Image for ' . ($data['title'] ?? 'Product')
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('AI Image Processing Failed: ' . $e->getMessage());
            return null;
        }
    }

    private function extractAsin(string $url): ?string
    {
        preg_match('/(?:dp|gp\/product|ASIN)\/([A-Z0-9]{10})/i', $url, $matches);
        return $matches[1] ?? null;
    }

    public function toggleStatus(Product $product)
    {
        $product->update([
            'status' => $product->status === 'published' ? 'draft' : 'published'
        ]);

        return back()->with('success', 'Product status updated to ' . ucfirst($product->status));
    }
}
