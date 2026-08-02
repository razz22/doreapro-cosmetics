<?php

namespace App\Http\Controllers\Admin\Promotion;

use App\Contracts\Repositories\BusinessSettingRepositoryInterface;
use App\Http\Controllers\Controller;
use App\Models\BestsellerProduct;
use App\Models\Product;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class BestsellerController extends Controller
{
    public function __construct(
        private readonly BusinessSettingRepositoryInterface $businessSettingRepo,
    )
    {
    }

    public function index(Request $request): View
    {
        $searchValue = $request->get('searchValue');

        $bestsellerProducts = BestsellerProduct::with(['product' => function ($q) {
            $q->with(['reviews']);
        }])
            ->when($searchValue, function ($query) use ($searchValue) {
                $query->whereHas('product', function ($q) use ($searchValue) {
                    $q->where('name', 'like', "%{$searchValue}%");
                });
            })
            ->orderBy('sort_order')
            ->paginate(getWebConfig(name: 'pagination_limit'));

        $products = Product::active()->select('id', 'name', 'thumbnail', 'thumbnail_storage_type')
            ->whereNotIn('id', BestsellerProduct::pluck('product_id'))
            ->orderBy('name')
            ->get();

        $bestsellerTitle = $this->businessSettingRepo->getFirstWhere(params: ['type' => 'bestseller_section_title']);

        return view('admin-views.promotion.bestseller.index', compact('bestsellerProducts', 'products', 'searchValue', 'bestsellerTitle'));
    }

    public function updateTitle(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $this->businessSettingRepo->updateOrInsert(type: 'bestseller_section_title', value: json_encode(['title' => $request->title]));

        ToastMagic::success(translate('Updated_successfully'));
        return back();
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        if (BestsellerProduct::where('product_id', $request->product_id)->exists()) {
            ToastMagic::warning(translate('product_already_in_bestseller_list'));
            return back();
        }

        $sortOrder = BestsellerProduct::max('sort_order') + 1;

        BestsellerProduct::create([
            'product_id' => $request->product_id,
            'sort_order' => $sortOrder,
        ]);

        Cache::forget(CACHE_FOR_BESTSELLER_PRODUCTS_LIST);
        ToastMagic::success(translate('product_added_to_bestseller_list'));
        return back();
    }

    public function delete(Request $request): JsonResponse
    {
        $bestseller = BestsellerProduct::findOrFail($request->id);
        $bestseller->delete();

        Cache::forget(CACHE_FOR_BESTSELLER_PRODUCTS_LIST);

        return response()->json(['message' => translate('product_removed_from_bestseller_list')]);
    }

    public function updateSortOrder(Request $request): JsonResponse
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:bestseller_products,id',
        ]);

        foreach ($request->ids as $order => $id) {
            BestsellerProduct::where('id', $id)->update(['sort_order' => $order]);
        }

        Cache::forget(CACHE_FOR_BESTSELLER_PRODUCTS_LIST);

        return response()->json(['message' => translate('sort_order_updated')]);
    }
}
