@extends('layouts.admin.app')

@section('title', translate('instagram_gallery_setup'))

@section('content')
    <div class="content container-fluid">
        <div class="d-flex justify-content-between align-items-center gap-3 mb-3">
            <h2 class="h1 mb-1 text-capitalize d-flex align-items-center gap-2 flex-wrap">
                <img width="20" src="{{ dynamicAsset(path: 'public/assets/back-end/img/category.png') }}" alt="">
                {{ translate('instagram_gallery_setup') }}
                <span class="badge badge-soft-info ms-2">{{ translate('dior_you_section') }}</span>
            </h2>
        </div>

        <div class="row g-3">

            {{-- Header Button Form --}}
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">{{ translate('header_button_setup') }}</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.instagram-gallery.update-header') }}" method="post">
                            @csrf
                            <div class="form-group mb-3">
                                <label class="form-label fw-semibold">{{ translate('button_text') }}</label>
                                <input type="text" name="button_text" class="form-control"
                                       value="{{ $headerConfig['button_text'] ?? '' }}"
                                       placeholder="{{ translate('find_us_on_social') }}">
                            </div>
                            <div class="form-group mb-3">
                                <label class="form-label fw-semibold">
                                    {{ translate('button_link') }}
                                    <small class="text-muted fw-normal d-block">{{ translate('this_link_is_used_for_the_header_button') }}</small>
                                </label>
                                <input type="url" name="button_url" class="form-control"
                                       value="{{ $headerConfig['button_url'] ?? '' }}"
                                       placeholder="https://www.instagram.com/yourbrand">
                            </div>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fi fi-sr-disk me-1"></i> {{ translate('save') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Upload Form --}}
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">{{ translate('add_images') }}</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.instagram-gallery.store') }}" method="post"
                              enctype="multipart/form-data">
                            @csrf

                            <div class="form-group mb-3">
                                <label class="form-label fw-semibold">
                                    {{ translate('instagram_page_url') }}
                                    <small class="text-muted fw-normal d-block">{{ translate('clicking_image_redirects_to_this_url') }}</small>
                                </label>
                                <input type="url" name="instagram_url" class="form-control"
                                       placeholder="https://www.instagram.com/yourbrand">
                            </div>

                            <div class="form-group mb-3">
                                <label class="form-label fw-semibold">
                                    {{ translate('images') }} <span class="text-danger">*</span>
                                    <small class="text-muted fw-normal d-block">{{ translate('you_can_select_multiple_images') }}</small>
                                </label>
                                <label for="ig-images-input" id="ig-drop-zone"
                                       style="display:flex; flex-direction:column; align-items:center; justify-content:center; border:2px dashed #ddd; border-radius:8px; overflow:hidden; cursor:pointer; min-height:160px; background:#f8f9fa; width:100%; margin:0; padding:16px;">
                                    <i class="fi fi-sr-picture" style="font-size:2.5rem; color:#ccc;"></i>
                                    <p class="text-muted mt-2 mb-0 font-size-sm text-center">{{ translate('click_to_upload_multiple_images') }}</p>
                                </label>
                                <input type="file" id="ig-images-input" name="images[]" accept="image/*"
                                       multiple style="display:none;" required>
                                <div id="ig-preview-wrap" class="d-flex flex-wrap gap-2 mt-2"></div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fi fi-sr-plus me-1"></i> {{ translate('add_images') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Current Items --}}
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            {{ translate('gallery_images') }}
                            <span class="badge badge-soft-secondary ms-1">{{ $items->count() }}</span>
                        </h5>
                        <small class="text-muted">{{ translate('drag_to_reorder') }}</small>
                    </div>
                    <div class="card-body">
                        @if($items->count() > 0)
                            <div class="ig-admin-grid" id="sortable-ig">
                                @foreach($items as $item)
                                    <div class="ig-admin-card" data-id="{{ $item->id }}">
                                        <div class="ig-admin-img-wrap">
                                            <img src="{{ getStorageImages(path: $item->image_full_url, type: 'banner') }}"
                                                 alt="">
                                            <div class="ig-admin-actions">
                                                <label for="replace-ig-{{ $item->id }}"
                                                       class="btn btn-sm btn-white"
                                                       title="{{ translate('change_image') }}">
                                                    <i class="fi fi-sr-picture"></i>
                                                </label>
                                                <button type="button"
                                                        class="btn btn-sm btn-warning btn-edit-ig-url"
                                                        data-id="{{ $item->id }}"
                                                        data-url="{{ $item->instagram_url }}"
                                                        title="{{ translate('edit_url') }}">
                                                    <i class="fi fi-sr-link"></i>
                                                </button>
                                                <button type="button"
                                                        class="btn btn-sm btn-danger btn-delete-ig"
                                                        data-id="{{ $item->id }}"
                                                        title="{{ translate('remove') }}">
                                                    <i class="fi fi-rr-trash"></i>
                                                </button>
                                            </div>
                                            <span class="ig-drag-handle" title="{{ translate('drag_to_reorder') }}">
                                                <i class="fi fi-sr-grip-dots-vertical"></i>
                                            </span>
                                        </div>
                                        @if($item->instagram_url)
                                            <p class="ig-url-label" title="{{ $item->instagram_url }}">
                                                <i class="fi fi-brands-instagram me-1"></i>
                                                {{ Str::limit($item->instagram_url, 30) }}
                                            </p>
                                        @else
                                            <p class="ig-url-label text-muted">{{ translate('no_url_set') }}</p>
                                        @endif

                                        {{-- Hidden replace image form --}}
                                        <form action="{{ route('admin.instagram-gallery.update-image') }}"
                                              method="post" enctype="multipart/form-data" class="d-none">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $item->id }}">
                                            <input type="file" id="replace-ig-{{ $item->id }}"
                                                   name="image" accept="image/*" style="display:none;"
                                                   onchange="this.closest('form').submit()">
                                        </form>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-5">
                                <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/empty-state-icon/default.png') }}" width="80" alt="">
                                <p class="text-muted mt-3">{{ translate('no_images_added_yet') }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- Edit URL Modal --}}
    <div class="modal fade" id="editIgUrlModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('admin.instagram-gallery.update-url') }}" method="post">
                    @csrf
                    <input type="hidden" name="id" id="edit-ig-id">
                    <div class="modal-header">
                        <h5 class="modal-title">{{ translate('edit_instagram_url') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <label class="form-label">{{ translate('instagram_url') }}</label>
                        <input type="url" name="instagram_url" id="edit-ig-url" class="form-control"
                               placeholder="https://www.instagram.com/yourbrand">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">{{ translate('cancel') }}</button>
                        <button type="submit" class="btn btn-primary">{{ translate('save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Delete Modal --}}
    <div class="modal fade" id="deleteIgModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center p-4">
                    <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/delete-warning.png') }}" width="60" alt="" class="mb-3">
                    <h5 class="mb-1">{{ translate('are_you_sure') }}</h5>
                    <p class="text-muted mb-3">{{ translate('this_image_will_be_removed') }}</p>
                    <div class="d-flex gap-2 justify-content-center">
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">{{ translate('cancel') }}</button>
                        <button type="button" class="btn btn-sm btn-danger" id="confirm-delete-ig">{{ translate('delete') }}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('css_or_js')
<style>
.ig-admin-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 14px;
}
.ig-admin-card {
    width: calc(25% - 11px);
    min-width: 120px;
    cursor: grab;
}
@media (max-width: 991px) { .ig-admin-card { width: calc(33.33% - 10px); } }
@media (max-width: 575px) { .ig-admin-card { width: calc(50% - 7px); } }
.ig-admin-img-wrap {
    position: relative;
    border-radius: 8px;
    overflow: hidden;
    aspect-ratio: 1 / 1;
    background: #f0f0f0;
}
.ig-admin-img-wrap img {
    width: 100%; height: 100%; object-fit: cover;
}
.ig-admin-actions {
    position: absolute; top: 6px; right: 6px;
    display: flex; flex-direction: column; gap: 5px;
    opacity: 0; transition: opacity 0.2s;
}
.ig-admin-img-wrap:hover .ig-admin-actions { opacity: 1; }
.ig-drag-handle {
    position: absolute; top: 6px; left: 6px;
    background: rgba(255,255,255,0.85); border-radius: 4px;
    padding: 2px 5px; font-size: 0.8rem; cursor: grab; color: #555;
}
.ig-url-label {
    font-size: 0.72rem; margin: 5px 0 0;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    color: #444;
}
.btn-white { background: rgba(255,255,255,0.9); border: none; color: #333; }
.btn-white:hover { background: #fff; }
</style>
@endpush

@push('script')
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script>
        $(document).ready(function () {

            // Multi-image preview
            $('#ig-images-input').on('change', function () {
                var wrap = $('#ig-preview-wrap').empty();
                Array.from(this.files).forEach(function (file) {
                    var reader = new FileReader();
                    reader.onload = function (e) {
                        wrap.append('<img src="' + e.target.result + '" style="width:60px;height:60px;object-fit:cover;border-radius:6px;border:1px solid #ddd;">');
                    };
                    reader.readAsDataURL(file);
                });
            });

            // Sortable
            var igSortable = document.getElementById('sortable-ig');
            if (igSortable) {
                Sortable.create(igSortable, {
                    handle: '.ig-drag-handle',
                    animation: 150,
                    onEnd: function () {
                        var ids = [];
                        $('#sortable-ig .ig-admin-card').each(function () { ids.push($(this).data('id')); });
                        $.post('{{ route('admin.instagram-gallery.sort-order') }}', {
                            _token: '{{ csrf_token() }}', ids: ids,
                        }, function (res) { toastMagic.success(res.message); });
                    }
                });
            }

            // Edit URL
            $(document).on('click', '.btn-edit-ig-url', function () {
                $('#edit-ig-id').val($(this).data('id'));
                $('#edit-ig-url').val($(this).data('url'));
                $('#editIgUrlModal').modal('show');
            });

            // Delete
            var deleteId = null;
            $(document).on('click', '.btn-delete-ig', function () {
                deleteId = $(this).data('id');
                $('#deleteIgModal').modal('show');
            });
            $('#confirm-delete-ig').on('click', function () {
                if (!deleteId) return;
                $.post('{{ route('admin.instagram-gallery.delete') }}', {
                    _token: '{{ csrf_token() }}', id: deleteId,
                }, function (res) {
                    $('#deleteIgModal').modal('hide');
                    toastMagic.success(res.message);
                    setTimeout(() => location.reload(), 800);
                });
            });
        });
    </script>
@endpush
