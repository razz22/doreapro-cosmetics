@extends('layouts.admin.app')

@section('title', translate('product_showcase_setup'))

@section('content')
    <div class="content container-fluid">
        <div class="d-flex justify-content-between align-items-center gap-3 mb-3">
            <h2 class="h1 mb-1 text-capitalize d-flex align-items-center gap-2 flex-wrap">
                <img width="20" src="{{ dynamicAsset(path: 'public/assets/back-end/img/category.png') }}" alt="">
                {{ translate('product_showcase_setup') }}
            </h2>
        </div>

        <div class="row g-3">

            {{-- Add New Item --}}
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="mb-0">{{ translate('add_showcase_item') }}</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.product-showcase.store') }}" method="post"
                              enctype="multipart/form-data">
                            @csrf

                            <div class="form-group mb-3">
                                <label class="form-label fw-semibold">
                                    {{ translate('product') }} <span class="text-danger">*</span>
                                </label>
                                <select name="product_id" class="custom-select js-select2-custom" required>
                                    <option value="" disabled selected>{{ translate('select_product') }}</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}">{{ $product->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group mb-3">
                                <label class="form-label fw-semibold">
                                    {{ translate('campaign_image') }} <span class="text-danger">*</span>
                                    <small class="text-muted fw-normal d-block">{{ translate('recommended') }}: 760×640px (landscape)</small>
                                </label>
                                <label for="add-psc-image" id="add-psc-img-wrap"
                                       style="display:flex; align-items:center; justify-content:center; border:2px dashed #ddd; border-radius:8px; overflow:hidden; cursor:pointer; height:180px; background:#f8f9fa; width:100%; margin:0;">
                                    <div id="add-psc-placeholder" class="text-center p-3">
                                        <i class="fi fi-sr-picture" style="font-size:2rem; color:#ccc;"></i>
                                        <p class="text-muted mt-2 mb-0 font-size-sm">{{ translate('click_to_upload') }}</p>
                                    </div>
                                    <img id="add-psc-preview" src="" alt=""
                                         style="width:100%; height:180px; object-fit:cover; display:none;">
                                </label>
                                <input type="file" id="add-psc-image" name="image" accept="image/*" style="display:none;" required>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fi fi-sr-plus me-1"></i> {{ translate('add_to_showcase') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Current Items --}}
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">{{ translate('showcase_items') }}</h5>
                        <small class="text-muted">{{ translate('drag_to_reorder') }} &bull; {{ translate('odd_items_product_left_even_items_image_left') }}</small>
                    </div>
                    <div class="card-body">
                        @if($items->count() > 0)
                            <div class="psc-admin-list" id="sortable-psc">
                                @foreach($items as $index => $item)
                                    <div class="psc-admin-row" data-id="{{ $item->id }}">
                                        <span class="psc-drag-handle" title="{{ translate('drag_to_reorder') }}">
                                            <i class="fi fi-sr-grip-dots-vertical"></i>
                                        </span>
                                        <span class="psc-order-badge">{{ $index + 1 }}</span>
                                        <div class="psc-admin-product">
                                            <img src="{{ getStorageImages(path: $item->product->thumbnail_full_url ?? null, type: 'product') }}"
                                                 alt="{{ $item->product->name ?? '' }}"
                                                 class="psc-admin-thumb">
                                            <span class="psc-admin-name">{{ $item->product->name ?? '—' }}</span>
                                        </div>
                                        <div class="psc-admin-campaign">
                                            <img src="{{ getStorageImages(path: $item->image_full_url, type: 'banner') }}"
                                                 alt=""
                                                 class="psc-admin-thumb">
                                            <span class="text-muted font-size-sm">{{ translate('campaign_image') }}</span>
                                        </div>
                                        <div class="psc-admin-actions">
                                            <label for="replace-psc-img-{{ $item->id }}"
                                                   class="btn btn-sm btn-outline-secondary"
                                                   title="{{ translate('change_image') }}">
                                                <i class="fi fi-sr-picture"></i>
                                            </label>
                                            <button type="button"
                                                    class="btn btn-sm btn-danger btn-delete-psc"
                                                    data-id="{{ $item->id }}">
                                                <i class="fi fi-rr-trash"></i>
                                            </button>
                                        </div>

                                        <form action="{{ route('admin.product-showcase.update-image') }}"
                                              method="post" enctype="multipart/form-data" class="d-none">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $item->id }}">
                                            <input type="file" id="replace-psc-img-{{ $item->id }}"
                                                   name="image" accept="image/*" style="display:none;"
                                                   onchange="this.closest('form').submit()">
                                        </form>
                                    </div>
                                @endforeach
                            </div>
                            <p class="text-muted font-size-sm mt-3 mb-0">
                                <i class="fi fi-sr-info me-1"></i>
                                {{ translate('item_1_3_5_product_on_left_item_2_4_6_product_on_right') }}
                            </p>
                        @else
                            <div class="text-center py-5">
                                <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/empty-state-icon/default.png') }}" width="80" alt="">
                                <p class="text-muted mt-3">{{ translate('no_showcase_items_yet') }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Delete modal --}}
    <div class="modal fade" id="deletePscModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center p-4">
                    <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/delete-warning.png') }}" width="60" alt="" class="mb-3">
                    <h5 class="mb-1">{{ translate('are_you_sure') }}</h5>
                    <p class="text-muted mb-3">{{ translate('this_item_will_be_removed_from_the_showcase') }}</p>
                    <div class="d-flex gap-2 justify-content-center">
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">{{ translate('cancel') }}</button>
                        <button type="button" class="btn btn-sm btn-danger" id="confirm-delete-psc">{{ translate('delete') }}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('css_or_js')
<style>
.psc-admin-list { display: flex; flex-direction: column; gap: 12px; }
.psc-admin-row {
    display: flex;
    align-items: center;
    gap: 12px;
    background: #f9f9f9;
    border: 1px solid #e8e8e8;
    border-radius: 8px;
    padding: 10px 14px;
    cursor: grab;
}
.psc-drag-handle { color: #aaa; font-size: 1.1rem; cursor: grab; flex-shrink: 0; }
.psc-order-badge {
    width: 24px; height: 24px; border-radius: 50%;
    background: var(--c1, #333); color: #fff;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.75rem; font-weight: 700; flex-shrink: 0;
}
.psc-admin-product, .psc-admin-campaign {
    display: flex; align-items: center; gap: 8px; flex: 1; min-width: 0;
}
.psc-admin-thumb {
    width: 56px; height: 42px; object-fit: cover; border-radius: 4px; flex-shrink: 0;
    border: 1px solid #e0e0e0;
}
.psc-admin-name { font-size: 0.85rem; font-weight: 500; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.psc-admin-actions { display: flex; gap: 6px; flex-shrink: 0; }
</style>
@endpush

@push('script')
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script>
        $(document).ready(function () {
            $('.js-select2-custom').select2();

            $('#add-psc-image').on('change', function () {
                if (this.files[0]) {
                    var reader = new FileReader();
                    reader.onload = function (e) {
                        $('#add-psc-preview').attr('src', e.target.result).show();
                        $('#add-psc-placeholder').hide();
                    };
                    reader.readAsDataURL(this.files[0]);
                }
            });

            var pscSortable = document.getElementById('sortable-psc');
            if (pscSortable) {
                Sortable.create(pscSortable, {
                    handle: '.psc-drag-handle',
                    animation: 150,
                    onEnd: function () {
                        var ids = [];
                        $('#sortable-psc .psc-admin-row').each(function () {
                            ids.push($(this).data('id'));
                        });
                        $.post('{{ route('admin.product-showcase.sort-order') }}', {
                            _token: '{{ csrf_token() }}',
                            ids: ids,
                        }, function (res) {
                            toastMagic.success(res.message);
                        });
                    }
                });
            }

            var deleteId = null;
            $(document).on('click', '.btn-delete-psc', function () {
                deleteId = $(this).data('id');
                $('#deletePscModal').modal('show');
            });

            $('#confirm-delete-psc').on('click', function () {
                if (!deleteId) return;
                $.post('{{ route('admin.product-showcase.delete') }}', {
                    _token: '{{ csrf_token() }}',
                    id: deleteId,
                }, function (res) {
                    $('#deletePscModal').modal('hide');
                    toastMagic.success(res.message);
                    setTimeout(() => location.reload(), 800);
                });
            });
        });
    </script>
@endpush
