<?php

namespace App\Http\Controllers\Admin\Promotion;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ShopByCategoryItem;
use App\Traits\FileManagerTrait;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ShopByCategoryController extends Controller
{
    use FileManagerTrait {
        delete as deleteFile;
        update as updateFile;
    }

    private const MAX_ITEMS = 3;

    public function index(): View
    {
        $items      = ShopByCategoryItem::with('category')->orderBy('sort_order')->get();
        $usedIds    = $items->pluck('category_id')->toArray();
        $categories = Category::where('position', 0)->whereNotIn('id', $usedIds)->orderBy('name')->get();

        return view('admin-views.promotion.shop-by-category.index', compact('items', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        if (ShopByCategoryItem::count() >= self::MAX_ITEMS) {
            ToastMagic::warning(translate('maximum_3_categories_allowed'));
            return back();
        }

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'image'       => 'required|image|max:5120',
        ]);

        $imageName = $this->upload(dir: 'shop-by-category/', format: 'webp', image: $request->file('image'));

        ShopByCategoryItem::create([
            'category_id' => $request->category_id,
            'image'       => $imageName,
            'sort_order'  => ShopByCategoryItem::max('sort_order') + 1,
        ]);

        ToastMagic::success(translate('category_added_successfully'));
        return back();
    }

    public function updateImage(Request $request): RedirectResponse
    {
        $request->validate([
            'id'    => 'required|exists:shop_by_category_items,id',
            'image' => 'required|image|max:5120',
        ]);

        $item      = ShopByCategoryItem::findOrFail($request->id);
        $imageName = $this->updateFile(dir: 'shop-by-category/', oldImage: $item->image, format: 'webp', image: $request->file('image'));
        $item->update(['image' => $imageName]);

        ToastMagic::success(translate('image_updated_successfully'));
        return back();
    }

    public function delete(Request $request): JsonResponse
    {
        $item = ShopByCategoryItem::findOrFail($request->id);
        if ($item->image) {
            $this->deleteFile(filePath: '/shop-by-category/' . $item->image);
        }
        $item->delete();

        return response()->json(['message' => translate('category_removed_successfully')]);
    }

    public function updateSortOrder(Request $request): JsonResponse
    {
        foreach ($request->ids as $order => $id) {
            ShopByCategoryItem::where('id', $id)->update(['sort_order' => $order]);
        }
        \Illuminate\Support\Facades\Cache::forget('cache_shop_by_category_items');

        return response()->json(['message' => translate('sort_order_updated')]);
    }
}
