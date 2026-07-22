<?php

namespace App\Http\Controllers\Admin\Promotion;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductShowcaseItem;
use App\Traits\FileManagerTrait;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ProductShowcaseController extends Controller
{
    use FileManagerTrait {
        delete as deleteFile;
        update as updateFile;
    }

    public function index(): View
    {
        $items = ProductShowcaseItem::with('product')->orderBy('sort_order')->get();
        $usedIds = $items->pluck('product_id')->toArray();
        $products = Product::active()->select('id', 'name', 'thumbnail', 'thumbnail_storage_type')
            ->whereNotIn('id', $usedIds)
            ->orderBy('name')
            ->get();

        return view('admin-views.promotion.product-showcase.index', compact('items', 'products'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'image'      => 'required|image|max:5120',
        ]);

        if (ProductShowcaseItem::where('product_id', $request->product_id)->exists()) {
            ToastMagic::warning(translate('product_already_in_showcase'));
            return back();
        }

        $imageName = $this->upload(dir: 'product-showcase/', format: 'webp', image: $request->file('image'));

        ProductShowcaseItem::create([
            'product_id' => $request->product_id,
            'image'      => $imageName,
            'sort_order' => ProductShowcaseItem::max('sort_order') + 1,
        ]);

        Cache::forget('cache_product_showcase_items');
        ToastMagic::success(translate('product_added_to_showcase'));
        return back();
    }

    public function updateImage(Request $request): RedirectResponse
    {
        $request->validate([
            'id'    => 'required|exists:product_showcase_items,id',
            'image' => 'required|image|max:5120',
        ]);

        $item = ProductShowcaseItem::findOrFail($request->id);
        $imageName = $this->updateFile(dir: 'product-showcase/', oldImage: $item->image, format: 'webp', image: $request->file('image'));
        $item->update(['image' => $imageName]);

        Cache::forget('cache_product_showcase_items');
        ToastMagic::success(translate('image_updated_successfully'));
        return back();
    }

    public function delete(Request $request): JsonResponse
    {
        $item = ProductShowcaseItem::findOrFail($request->id);
        if ($item->image) {
            $this->deleteFile(filePath: '/product-showcase/' . $item->image);
        }
        $item->delete();

        Cache::forget('cache_product_showcase_items');
        return response()->json(['message' => translate('item_removed_from_showcase')]);
    }

    public function updateSortOrder(Request $request): JsonResponse
    {
        foreach ($request->ids as $order => $id) {
            ProductShowcaseItem::where('id', $id)->update(['sort_order' => $order]);
        }
        Cache::forget('cache_product_showcase_items');

        return response()->json(['message' => translate('sort_order_updated')]);
    }
}
