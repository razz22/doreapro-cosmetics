@extends('layouts.admin.app')

@section('title', translate('shop_by_category_setup'))

@section('content')
    <div class="content container-fluid">
        <div class="d-flex justify-content-between align-items-center gap-3 mb-3">
            <h2 class="h1 mb-1 text-capitalize d-flex align-items-center gap-2 flex-wrap">
                <img width="20" src="{{ dynamicAsset(path: 'public/assets/back-end/img/category.png') }}" alt="">
                {{ translate('shop_by_category_setup') }}
                <span class="badge badge-soft-info ms-2">{{ translate('max_3_categories') }}</span>
            </h2>
        </div>

        <div class="row g-3">

            {{-- Add New Item --}}
            @if($items->count() < 3)
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="mb-0">{{ translate('add_category') }}
                            <small class="text-muted">({{ $items->count() }}/3)</small>
                        </h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.shop-by-category.store') }}" method="post"
                              enctype="multipart/form-data">
                            @csrf

                            <div class="form-group mb-3">
                                <label class="form-label fw-semibold">
                                    {{ translate('category') }} <span class="text-danger">*</span>
                                </label>
                                <select name="category_id" class="custom-select js-select2-custom" required>
                                    <option value="" disabled selected>{{ translate('select_category') }}</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group mb-3">
                                <label class="form-label fw-semibold">
                                    {{ translate('category_image') }} <span class="text-danger">*</span>
                                    <small class="text-muted fw-normal d-block">{{ translate('recommended') }}: 600×800px (portrait)</small>
                                </label>
                                <label for="add-sbc-image" id="add-sbc-img-wrap"
                                       style="display:flex; align-items:center; justify-content:center; border:2px dashed #ddd; border-radius:8px; overflow:hidden; cursor:pointer; height:200px; background:#f8f9fa; width:100%; margin:0;">
                                    <div id="add-sbc-placeholder" class="text-center p-3">
                                        <i class="fi fi-sr-picture" style="font-size:2rem; color:#ccc;"></i>
                                        <p class="text-muted mt-2 mb-0 font-size-sm">{{ translate('click_to_upload') }}</p>
                                    </div>
                                    <img id="add-sbc-preview" src="" alt=""
                                         style="width:100%; height:200px; object-fit:cover; display:none;">
                                </label>
                                <input type="file" id="add-sbc-image" name="image" accept="image/*" style="display:none;" required>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fi fi-sr-plus me-1"></i> {{ translate('add_category') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endif

            {{-- Current Items --}}
            <div class="{{ $items->count() < 3 ? 'col-lg-8' : 'col-12' }}">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">{{ translate('current_categories') }}</h5>
                        <small class="text-muted">{{ translate('drag_to_reorder') }}</small>
                    </div>
                    <div class="card-body">
                        @if($items->count() > 0)

                            {{-- Visual preview of how it'll look --}}
                            <div class="sbc-preview-grid mb-4" id="sortable-sbc">
                                @foreach($items as $item)
                                    <div class="sbc-preview-card" data-id="{{ $item->id }}">
                                        <div class="sbc-preview-img-wrap">
                                            <img src="{{ getStorageImages(path: $item->image_full_url, type: 'banner') }}"
                                                 alt="{{ $item->category->name ?? '' }}">
                                            <div class="sbc-preview-actions">
                                                {{-- Replace image --}}
                                                <label for="replace-img-{{ $item->id }}"
                                                       class="btn btn-sm btn-white"
                                                       title="{{ translate('change_image') }}">
                                                    <i class="fi fi-sr-picture"></i>
                                                </label>
                                                {{-- Delete --}}
                                                <button type="button"
                                                        class="btn btn-sm btn-danger btn-delete-sbc"
                                                        data-id="{{ $item->id }}"
                                                        title="{{ translate('remove') }}">
                                                    <i class="fi fi-rr-trash"></i>
                                                </button>
                                            </div>
                                            <span class="sbc-drag-handle" title="{{ translate('drag_to_reorder') }}">
                                                <i class="fi fi-sr-grip-dots-vertical"></i>
                                            </span>
                                        </div>
                                        <p class="sbc-preview-label">{{ $item->category->name ?? '—' }}</p>

                                        {{-- Hidden form for image replacement --}}
                                        <form action="{{ route('admin.shop-by-category.update-image') }}"
                                              method="post" enctype="multipart/form-data" class="d-none sbc-replace-form-{{ $item->id }}">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $item->id }}">
                                            <input type="file" id="replace-img-{{ $item->id }}"
                                                   name="image" accept="image/*" style="display:none;"
                                                   onchange="this.closest('form').submit()">
                                        </form>
                                    </div>
                                @endforeach
                            </div>

                            <p class="text-muted font-size-sm mb-0">
                                <i class="fi fi-sr-info me-1"></i>
                                {{ translate('first_item_displays_large_on_left_remaining_two_stack_on_right') }}
                            </p>

                        @else
                            <div class="text-center py-5">
                                <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/empty-state-icon/default.png') }}" width="80" alt="">
                                <p class="text-muted mt-3">{{ translate('no_categories_added_yet') }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Delete modal --}}
    <div class="modal fade" id="deleteSbcModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center p-4">
                    <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/delete-warning.png') }}" width="60" alt="" class="mb-3">
                    <h5 class="mb-1">{{ translate('are_you_sure') }}</h5>
                    <p class="text-muted mb-3">{{ translate('this_category_will_be_removed_from_the_section') }}</p>
                    <div class="d-flex gap-2 justify-content-center">
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">{{ translate('cancel') }}</button>
                        <button type="button" class="btn btn-sm btn-danger" id="confirm-delete-sbc">{{ translate('delete') }}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('css_or_js')
<style>
.sbc-preview-grid {
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
}
.sbc-preview-card {
    flex: 1;
    min-width: 140px;
    max-width: 220px;
    cursor: grab;
}
.sbc-preview-img-wrap {
    position: relative;
    border-radius: 8px;
    overflow: hidden;
    aspect-ratio: 3/4;
    background: #f0f0f0;
}
.sbc-preview-img-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.sbc-preview-actions {
    position: absolute;
    top: 8px;
    right: 8px;
    display: flex;
    flex-direction: column;
    gap: 6px;
    opacity: 0;
    transition: opacity 0.2s;
}
.sbc-preview-img-wrap:hover .sbc-preview-actions { opacity: 1; }
.sbc-drag-handle {
    position: absolute;
    top: 8px;
    left: 8px;
    background: rgba(255,255,255,0.85);
    border-radius: 4px;
    padding: 3px 6px;
    font-size: 0.85rem;
    cursor: grab;
    color: #555;
}
.sbc-preview-label {
    text-align: center;
    font-size: 0.9rem;
    font-weight: 500;
    margin: 8px 0 0;
    color: #333;
}
.btn-white {
    background: rgba(255,255,255,0.9);
    border: none;
    color: #333;
}
.btn-white:hover { background: #fff; }
</style>
@endpush

@push('script')
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script>
        $(document).ready(function () {
            $('.js-select2-custom').select2();

            // Add image preview
            $('#add-sbc-image').on('change', function () {
                if (this.files[0]) {
                    var reader = new FileReader();
                    reader.onload = function (e) {
                        $('#add-sbc-preview').attr('src', e.target.result).show();
                        $('#add-sbc-placeholder').hide();
                    };
                    reader.readAsDataURL(this.files[0]);
                }
            });

            // Sortable drag-and-drop
            var sbcSortable = document.getElementById('sortable-sbc');
            if (sbcSortable) {
                Sortable.create(sbcSortable, {
                    handle: '.sbc-drag-handle',
                    animation: 150,
                    onEnd: function () {
                        var ids = [];
                        $('#sortable-sbc .sbc-preview-card').each(function () {
                            ids.push($(this).data('id'));
                        });
                        $.post('{{ route('admin.shop-by-category.sort-order') }}', {
                            _token: '{{ csrf_token() }}',
                            ids: ids,
                        }, function (res) {
                            toastMagic.success(res.message);
                        });
                    }
                });
            }

            // Delete
            var deleteId = null;
            $(document).on('click', '.btn-delete-sbc', function () {
                deleteId = $(this).data('id');
                $('#deleteSbcModal').modal('show');
            });

            $('#confirm-delete-sbc').on('click', function () {
                if (!deleteId) return;
                $.post('{{ route('admin.shop-by-category.delete') }}', {
                    _token: '{{ csrf_token() }}',
                    id: deleteId,
                }, function (res) {
                    $('#deleteSbcModal').modal('hide');
                    toastMagic.success(res.message);
                    setTimeout(() => location.reload(), 800);
                });
            });
        });
    </script>
@endpush
