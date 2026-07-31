<?php



namespace App\Http\Controllers\Tenant;



use App\Http\Controllers\Controller;

use App\Models\Category;

use App\Models\Product;

use App\Models\TenantPageView;

use App\Support\DemoCatalog;
use App\Support\StorefrontCatalog;
use App\Support\TenantContentResolver;

use Illuminate\Http\Request;
use Illuminate\Http\Response;



class StorefrontController extends Controller

{

    public function home(Request $request)

    {

        $tenant = tenant();

        $request->validate([
            'sort' => ['nullable', 'string', 'in:default,price_asc,price_desc,name'],
            'per_page' => ['nullable', 'integer', 'in:12,24,36'],
            'category' => ['nullable', 'string', 'max:120'],
            'q' => ['nullable', 'string', 'max:200'],
        ]);

        $this->trackPageView($tenant->id, '/');



        $catalog = StorefrontCatalog::paginate($tenant->id, $request);

        $filterCategories = StorefrontCatalog::filterCategories($tenant->id, $catalog['is_demo']);

        return view('tenant.home', [

            'tenant' => $tenant,

            'categories' => $filterCategories,

            'filterCategories' => $filterCategories,

            'products' => $catalog['products'],

            'catalogFilters' => $catalog['filters'],

            'catalogIsDemo' => $catalog['is_demo'],

            'catalogTotalUnfiltered' => $catalog['total_unfiltered'],

            'perPageOptions' => StorefrontCatalog::perPageOptions(),

            'cartCount' => $this->cartCount($tenant->id),

        ]);

    }



    public function product(string $slug)

    {

        $tenant = tenant();

        $product = Product::query()

            ->where('tenant_id', $tenant->id)

            ->where('is_active', true)

            ->where('slug', $slug)

            ->first();

        $isDemo = false;

        if (! $product) {

            $product = DemoCatalog::findBySlug($slug);

            $isDemo = $product !== null;

        }

        if (! $product) {

            abort(404);

        }

        $path = '/product/'.$slug;

        $this->trackPageView($tenant->id, $path);



        return view('tenant.product-show', [

            'tenant' => $tenant,

            'product' => $product,

            'isDemo' => $isDemo,

            'cartCount' => $this->cartCount($tenant->id),

        ]);

    }



    public function delivery()

    {

        return $this->renderPage('delivery', '/delivery');

    }



    public function contact()

    {

        return $this->renderPage('contact', '/contact');

    }



    public function payment()

    {

        return $this->renderPage('payment', '/payment');

    }



    public function robots(): Response

    {

        $content = "User-agent: *\nAllow: /\nSitemap: " . url('/sitemap.xml') . "\n";



        return response($content, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);

    }



    public function sitemap(): Response

    {

        $urls = [

            url('/'),

            url('/delivery'),

            url('/contact'),

            url('/payment'),

        ];



        $xml = view('tenant.sitemap', ['urls' => $urls])->render();



        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);

    }



    private function renderPage(string $pageKey, string $path)

    {

        $tenant = tenant();

        $this->trackPageView($tenant->id, $path);



        return view('tenant.page-show', [

            'tenant' => $tenant,

            'pageKey' => $pageKey,

            'title' => TenantContentResolver::resolveTitle($tenant, $pageKey),

            'content' => TenantContentResolver::resolveBody($tenant, $pageKey),

            'cartCount' => $this->cartCount($tenant->id),

        ]);

    }



    private function trackPageView(int|string $tenantId, string $path): void

    {

        $date = now()->toDateString();



        $record = TenantPageView::query()->firstOrCreate([

            'tenant_id' => $tenantId,

            'path' => $path,

            'view_date' => $date,

        ], [

            'views' => 0,

        ]);



        $record->increment('views');

    }



    private function cartCount(int|string $tenantId): int

    {

        $rawCart = session('cart.' . $tenantId, []);

        if (! is_array($rawCart)) {

            return 0;

        }



        return array_sum(array_map(static fn ($qty) => max(0, (int) $qty), $rawCart));

    }

}


