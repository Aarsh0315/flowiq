<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\Admin\AdminDashboardService;
use App\Services\Content\ProductContentService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    public function __construct(
        private AdminDashboardService $dashboard,
        private ProductContentService $content,
    ) {}

    public function index(Request $request): View
    {
        $search = $request->query('q');
        $search = is_string($search) ? mb_substr(trim($search), 0, 120) : '';
        $status = $request->query('status');
        $status = in_array($status, array_keys(Product::STATUSES), true) ? $status : '';
        $visibility = $request->query('visibility');
        $visibility = in_array($visibility, ['public', 'hidden'], true) ? $visibility : '';
        $featured = $request->query('featured');
        $featured = in_array($featured, ['yes', 'no'], true) ? $featured : '';

        $query = Product::query()->withCount(['enquiries', 'demoRequests'])->inDisplayOrder();
        if ($search !== '') {
            $pattern = '%'.addcslashes(mb_strtolower($search), '\\%_').'%';
            $query->where(function ($query) use ($pattern): void {
                $query->whereRaw("LOWER(name) LIKE ? ESCAPE '\\'", [$pattern])
                    ->orWhereRaw("LOWER(slug) LIKE ? ESCAPE '\\'", [$pattern]);
            });
        }
        if ($status !== '') {
            $query->where('development_status', $status);
        }
        if ($visibility !== '') {
            $query->where('is_visible', $visibility === 'public');
        }
        if ($featured !== '') {
            $query->where('is_featured', $featured === 'yes');
        }

        return view('admin.products.index', $this->context($request, 'Products', 'Manage the public catalogue and track product interest.') + [
            'products' => $query->paginate(15)->withQueryString(),
            'filters' => ['q' => $search, 'status' => $status, 'visibility' => $visibility, 'featured' => $featured],
            'summary' => [
                'total' => Product::count(),
                'public' => Product::where('is_visible', true)->count(),
                'hidden' => Product::where('is_visible', false)->count(),
                'featured' => Product::where('is_visible', true)->where('is_featured', true)->count(),
            ],
        ]);
    }

    public function show(Request $request, Product $product): View
    {
        return view('admin.products.show', $this->context($request, $product->name, $product->slug) + [
            'product' => $product->loadCount([
                'enquiries', 'demoRequests',
                'enquiries as archived_enquiries_count' => fn ($query) => $query->onlyTrashed(),
                'demoRequests as archived_demo_requests_count' => fn ($query) => $query->onlyTrashed(),
            ]),
            'hasPublicPage' => $this->content->hasConfiguredPage($product->slug),
        ]);
    }

    public function edit(Request $request, Product $product): View
    {
        return view('admin.products.edit', $this->context($request, 'Edit Product', $product->slug) + ['product' => $product]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $attributes = $request->validate([
            'slug' => ['prohibited'],
            'name' => ['required', 'string', 'max:160'],
            'short_description' => ['required', 'string', 'max:500'],
            'detailed_description' => ['required', 'string', 'max:4000'],
            'development_status' => ['required', 'string', Rule::in(array_keys(Product::STATUSES))],
            'display_order' => ['required', 'integer', 'between:0,999999'],
            'seo_title' => ['required', 'string', 'max:160'],
            'meta_description' => ['required', 'string', 'max:320'],
        ]);

        $product->update($attributes);

        return to_route('admin.products.show', $product)->with('admin_notice', 'Product details saved.');
    }

    public function publication(Request $request, Product $product): RedirectResponse
    {
        $attributes = $request->validate([
            'is_visible' => ['required_without:is_featured', 'boolean'],
            'is_featured' => ['required_without:is_visible', 'boolean'],
        ]);

        if (($attributes['is_visible'] ?? false) && ! $this->content->hasConfiguredPage($product->slug)) {
            throw ValidationException::withMessages(['is_visible' => 'This product needs a configured presentation before it can be published.']);
        }

        $product->update($attributes);

        return to_route('admin.products.show', $product)->with('admin_notice', 'Product publication settings saved.');
    }

    private function context(Request $request, string $heading, string $subheading): array
    {
        return $this->dashboard->getSharedAdminContext($request->user(), 'products') + [
            'pageTitle' => $heading.' — FlowIQ Admin',
            'pageHeading' => $heading,
            'pageSubheading' => $subheading,
            'statuses' => Product::STATUSES,
        ];
    }
}
