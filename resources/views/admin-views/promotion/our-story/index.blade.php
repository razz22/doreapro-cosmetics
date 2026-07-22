@extends('layouts.admin.app')

@section('title', translate('our_story_setup'))

@section('content')
    <div class="content container-fluid">
        <div class="d-flex justify-content-between align-items-center gap-3 mb-3">
            <h2 class="h1 mb-1 text-capitalize d-flex align-items-center gap-2 flex-wrap">
                <img width="20" src="{{ dynamicAsset(path: 'public/assets/back-end/img/banner.png') }}" alt="">
                {{ translate('our_story_setup') }}
            </h2>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('admin.our-story.save') }}" method="post"
                              enctype="multipart/form-data">
                            @csrf

                            <div class="row g-4">
                                {{-- Left: image upload + status --}}
                                <div class="col-lg-4">
                                    <div class="form-group mb-3">
                                        <label class="form-label fw-semibold">
                                            {{ translate('section_image') }}
                                            <span class="text-muted fw-normal font-size-sm">({{ translate('recommended') }}: 1920×800px)</span>
                                        </label>

                                        <label for="our-story-image-input"
                                               id="our-story-img-wrap"
                                               style="display:flex; align-items:center; justify-content:center; border:2px dashed #ddd; border-radius:8px; overflow:hidden; cursor:pointer; min-height:220px; background:#f8f9fa; width:100%; margin:0;">

                                            @if($ourStory && $ourStory->image)
                                                <img id="our-story-preview"
                                                     src="{{ getStorageImages(path: $ourStory->image_full_url, type: 'banner') }}"
                                                     style="width:100%; height:220px; object-fit:cover;">
                                            @else
                                                <div id="our-story-placeholder" class="text-center p-4">
                                                    <i class="fi fi-sr-picture" style="font-size:2rem; color:#ccc;"></i>
                                                    <p class="text-muted mt-2 mb-0">{{ translate('click_to_upload_image') }}</p>
                                                </div>
                                                <img id="our-story-preview" src="" style="width:100%; height:220px; object-fit:cover; display:none;">
                                            @endif
                                        </label>

                                        <input type="file" name="image" id="our-story-image-input"
                                               accept="image/*"
                                               style="display:none;">
                                    </div>

                                    <div class="form-group">
                                        <div class="d-flex align-items-center gap-3">
                                            <label class="form-label mb-0 fw-semibold">{{ translate('status') }}</label>
                                            <label class="switcher">
                                                <input type="checkbox" name="status" value="1"
                                                       {{ (!$ourStory || $ourStory->status) ? 'checked' : '' }}>
                                                <span class="switcher-control"></span>
                                            </label>
                                        </div>
                                        <small class="text-muted">{{ translate('enable_or_disable_the_our_story_section') }}</small>
                                    </div>
                                </div>

                                {{-- Right: text fields --}}
                                <div class="col-lg-8">
                                    <div class="form-group mb-3">
                                        <label class="form-label fw-semibold">
                                            {{ translate('title') }} <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" name="title" class="form-control"
                                               value="{{ old('title', $ourStory->title ?? '') }}"
                                               placeholder="{{ translate('ex: highlight, bronze, tint') }}"
                                               required maxlength="255">
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="form-label fw-semibold">
                                            {{ translate('content') }} <span class="text-danger">*</span>
                                        </label>
                                        <textarea name="content" class="form-control" rows="4"
                                                  placeholder="{{ translate('write_your_story_description_here') }}"
                                                  required maxlength="1000">{{ old('content', $ourStory->content ?? '') }}</textarea>
                                    </div>

                                    <div class="row g-3">
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label class="form-label fw-semibold">
                                                    {{ translate('button_text') }} <span class="text-danger">*</span>
                                                </label>
                                                <input type="text" name="button_text" class="form-control"
                                                       value="{{ old('button_text', $ourStory->button_text ?? '') }}"
                                                       placeholder="{{ translate('ex: SHOP THE COLLECTION') }}"
                                                       required maxlength="100">
                                            </div>
                                        </div>

                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label class="form-label fw-semibold">
                                                    {{ translate('category') }} <span class="text-danger">*</span>
                                                    <small class="text-muted fw-normal">({{ translate('button_links_to_this_category') }})</small>
                                                </label>
                                                <select name="category_id" class="custom-select js-select2-custom" required>
                                                    <option value="" disabled {{ !($ourStory && $ourStory->category_id) ? 'selected' : '' }}>
                                                        {{ translate('select_category') }}
                                                    </option>
                                                    @foreach($categories as $category)
                                                        <option value="{{ $category->id }}"
                                                            {{ ($ourStory && $ourStory->category_id == $category->id) ? 'selected' : '' }}>
                                                            {{ $category->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Live preview --}}
                                    <div class="mt-4 p-3 rounded" style="background:#f8f9fa; border:1px solid #eee;">
                                        <p class="text-muted mb-2 font-size-sm fw-semibold">{{ translate('button_will_link_to') }}:</p>
                                        <code id="preview-link" class="text-primary">{{ route('products', ['category_id' => $ourStory->category_id ?? '', 'data_from' => 'category', 'page' => 1]) }}</code>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                                <button type="submit" class="btn btn-primary px-5">
                                    <i class="fi fi-sr-check me-1"></i>
                                    {{ translate('save') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        $(document).ready(function () {
            $('.js-select2-custom').select2();

            // Image preview
            $('#our-story-image-input').on('change', function () {
                var file = this.files[0];
                if (file) {
                    var reader = new FileReader();
                    reader.onload = function (e) {
                        $('#our-story-preview').attr('src', e.target.result).show();
                        $('#our-story-placeholder').hide();
                    };
                    reader.readAsDataURL(file);
                }
            });

            // Update preview link on category change
            $('select[name="category_id"]').on('change', function () {
                var catId = $(this).val();
                if (catId) {
                    var base = '{{ route('products', ['category_id' => '__ID__', 'data_from' => 'category', 'page' => 1]) }}';
                    $('#preview-link').text(base.replace('__ID__', catId));
                }
            });
        });
    </script>
@endpush
