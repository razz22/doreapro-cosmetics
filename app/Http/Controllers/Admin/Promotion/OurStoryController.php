<?php

namespace App\Http\Controllers\Admin\Promotion;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\OurStory;
use App\Traits\FileManagerTrait;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OurStoryController extends Controller
{
    use FileManagerTrait {
        delete as deleteFile;
        update as updateFile;
    }

    public function index(): View
    {
        $ourStory = OurStory::first();
        $categories = Category::where('position', 0)->orderBy('name')->get();
        return view('admin-views.promotion.our-story.index', compact('ourStory', 'categories'));
    }

    public function save(Request $request): RedirectResponse
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'content'     => 'required|string',
            'button_text' => 'required|string|max:100',
            'category_id' => 'required|exists:categories,id',
        ]);

        $ourStory = OurStory::first() ?? new OurStory();
        $isNew = !$ourStory->exists;

        if ($request->hasFile('image')) {
            if (!$isNew && $ourStory->image) {
                $imageName = $this->updateFile(dir: 'our-story/', oldImage: $ourStory->image, format: 'webp', image: $request->file('image'));
            } else {
                $imageName = $this->upload(dir: 'our-story/', format: 'webp', image: $request->file('image'));
            }
            $ourStory->image = $imageName;
        }

        $ourStory->title       = $request->title;
        $ourStory->content     = $request->content;
        $ourStory->button_text = $request->button_text;
        $ourStory->category_id = $request->category_id;
        $ourStory->status      = $request->has('status') ? 1 : 0;
        $ourStory->save();

        ToastMagic::success(translate('our_story_saved_successfully'));
        return back();
    }
}
