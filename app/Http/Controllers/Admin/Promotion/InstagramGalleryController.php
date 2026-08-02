<?php

namespace App\Http\Controllers\Admin\Promotion;

use App\Http\Controllers\Controller;
use App\Models\BusinessSetting;
use App\Models\InstagramGalleryItem;
use App\Traits\FileManagerTrait;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class InstagramGalleryController extends Controller
{
    use FileManagerTrait {
        delete as deleteFile;
        update as updateFile;
    }

    public function index(): View
    {
        $items = InstagramGalleryItem::orderBy('sort_order')->get();
        $headerConfig = json_decode(BusinessSetting::firstWhere('type', 'instagram_gallery_header')?->value, true);
        return view('admin-views.promotion.instagram-gallery.index', compact('items', 'headerConfig'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'images'         => 'required|array|min:1',
            'images.*'       => 'image|max:5120',
            'instagram_url'  => 'nullable|url',
        ]);

        $sortStart = InstagramGalleryItem::max('sort_order') + 1;

        foreach ($request->file('images') as $i => $file) {
            $imageName = $this->upload(dir: 'instagram-gallery/', format: 'webp', image: $file);
            InstagramGalleryItem::create([
                'image'         => $imageName,
                'instagram_url' => $request->instagram_url,
                'sort_order'    => $sortStart + $i,
            ]);
        }

        Cache::forget('cache_instagram_gallery_items');
        ToastMagic::success(translate('images_added_successfully'));
        return back();
    }

    public function updateHeader(Request $request): RedirectResponse
    {
        $request->validate([
            'button_text' => 'nullable|string|max:100',
            'button_url'  => 'nullable|url',
        ]);

        BusinessSetting::updateOrCreate(['type' => 'instagram_gallery_header'], [
            'value' => json_encode([
                'button_text' => $request->button_text,
                'button_url'  => $request->button_url,
            ]),
        ]);

        ToastMagic::success(translate('header_link_updated_successfully'));
        return back();
    }

    public function updateUrl(Request $request): RedirectResponse
    {
        $request->validate([
            'id'            => 'required|exists:instagram_gallery_items,id',
            'instagram_url' => 'nullable|url',
        ]);

        InstagramGalleryItem::findOrFail($request->id)->update(['instagram_url' => $request->instagram_url]);

        Cache::forget('cache_instagram_gallery_items');
        ToastMagic::success(translate('url_updated_successfully'));
        return back();
    }

    public function updateImage(Request $request): RedirectResponse
    {
        $request->validate([
            'id'    => 'required|exists:instagram_gallery_items,id',
            'image' => 'required|image|max:5120',
        ]);

        $item      = InstagramGalleryItem::findOrFail($request->id);
        $imageName = $this->updateFile(dir: 'instagram-gallery/', oldImage: $item->image, format: 'webp', image: $request->file('image'));
        $item->update(['image' => $imageName]);

        Cache::forget('cache_instagram_gallery_items');
        ToastMagic::success(translate('image_updated_successfully'));
        return back();
    }

    public function delete(Request $request): JsonResponse
    {
        $item = InstagramGalleryItem::findOrFail($request->id);
        if ($item->image) {
            $this->deleteFile(filePath: '/instagram-gallery/' . $item->image);
        }
        $item->delete();

        Cache::forget('cache_instagram_gallery_items');
        return response()->json(['message' => translate('image_removed_successfully')]);
    }

    public function updateSortOrder(Request $request): JsonResponse
    {
        foreach ($request->ids as $order => $id) {
            InstagramGalleryItem::where('id', $id)->update(['sort_order' => $order]);
        }
        Cache::forget('cache_instagram_gallery_items');

        return response()->json(['message' => translate('sort_order_updated')]);
    }
}
