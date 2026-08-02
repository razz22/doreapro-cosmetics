@extends('layouts.admin.app')

@section('title', translate('bestseller_setup'))

@section('content')
    <div class="content container-fluid">
        <div class="d-flex justify-content-between align-items-center gap-3 mb-3">
            <h2 class="h1 mb-1 text-capitalize d-flex align-items-center gap-2 flex-wrap">
                <img width="20" src="{{ dynamicAsset(path: 'public/assets/back-end/img/products.png') }}" alt="">
                {{ translate('bestseller_setup') }}
            </h2>
        </div>

        <div class="row g-3">
            {{-- Section Title Form --}}
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">{{ translate('section_title') }}</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.bestseller.update-title') }}" method="post">
                            @csrf
                            <div class="form-group mb-3">
                                <label class="form-label">{{ translate('title') }} <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control"
                                       value="{{ old('title', json_decode($bestsellerTitle->value ?? '')->title ?? translate('bestsellers')) }}"
                                       required maxlength="255">
                            </div>
                            <button type="submit" class="btn btn-primary">
                                {{ translate('save') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Add Product Form --}}
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="mb-0">{{ translate('add_product_to_bestseller') }}</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.bestseller.store') }}" method="post">
                            @csrf
                            <div class="form-group mb-3">
                                <label class="form-label">{{ translate('select_product') }} <span class="text-danger">*</span></label>
                                <select name="product_id" class="custom-select js-select2-custom" required>
                                    <option value="" disabled selected>{{ translate('select_a_product') }}</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}">{{ $product->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="tio-add"></i> {{ translate('add_to_bestseller') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Bestseller Products List --}}
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">{{ translate('bestseller_products') }}</h5>
                        <form action="{{ route('admin.bestseller.list') }}" method="get" class="d-flex gap-2">
                            <input type="text" name="searchValue" class="form-control form-control-sm"
                                   placeholder="{{ translate('search_products') }}" value="{{ $searchValue }}">
                            <button type="submit" class="btn btn-sm btn-primary">
                                <i class="tio-search"></i>
                            </button>
                            @if($searchValue)
                                <a href="{{ route('admin.bestseller.list') }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="tio-clear"></i>
                                </a>
                            @endif
                        </form>
                    </div>

                    <div class="card-body p-0">
                        @if($bestsellerProducts->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover table-borderless table-thead-bordered table-nowrap table-align-middle card-table">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>#</th>
                                            <th>{{ translate('product') }}</th>
                                            <th>{{ translate('price') }}</th>
                                            <th>{{ translate('sort_order') }}</th>
                                            <th class="text-center">{{ translate('action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody id="sortable-bestsellers">
                                        @foreach($bestsellerProducts as $index => $item)
                                            @if($item->product)
                                                <tr data-id="{{ $item->id }}">
                                                    <td>
                                                        <i class="tio-menu-hamburger text-muted cursor-move drag-handle" style="cursor:grab;"></i>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center gap-3">
                                                            <img src="{{ getStorageImages(path: $item->product->thumbnail_full_url, type: 'product') }}"
                                                                 alt="{{ $item->product->name }}"
                                                                 class="rounded" width="50" height="50" style="object-fit:cover;">
                                                            <div>
                                                                <span class="d-block font-size-sm text-dark">
                                                                    {{ Str::limit($item->product->name, 50) }}
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>{{ webCurrencyConverter(amount: $item->product->unit_price) }}</td>
                                                    <td>{{ $item->sort_order + 1 }}</td>
                                                    <td class="text-center">
                                                        <button type="button"
                                                                class="btn btn-sm btn-outline-danger btn-delete-bestseller"
                                                                data-id="{{ $item->id }}"
                                                                data-name="{{ $item->product->name }}">
                                                            <i class="fi fi-rr-trash"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="px-3 py-2">
                                {{ $bestsellerProducts->links() }}
                            </div>
                        @else
                            <div class="text-center py-5">
                                <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/empty-state-icon/default.png') }}"
                                     alt="" width="100">
                                <p class="text-muted mt-3">{{ translate('no_bestseller_products_added_yet') }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Delete Confirmation Modal --}}
    <div class="modal fade" id="deleteBestsellerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center p-4">
                    <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/delete-warning.png') }}" width="60" alt="" class="mb-3">
                    <h5 class="mb-1">{{ translate('are_you_sure') }}</h5>
                    <p class="text-muted mb-3 delete-product-name"></p>
                    <div class="d-flex gap-2 justify-content-center">
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">
                            {{ translate('cancel') }}
                        </button>
                        <button type="button" class="btn btn-sm btn-danger" id="confirm-delete-bestseller">
                            {{ translate('delete') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script>
        $(document).ready(function () {
            // Initialize Select2
            $('.js-select2-custom').select2({
                placeholder: "{{ translate('select_a_product') }}",
                allowClear: true,
            });

            // Sortable drag-and-drop
            var sortable = Sortable.create(document.getElementById('sortable-bestsellers'), {
                handle: '.drag-handle',
                animation: 150,
                onEnd: function () {
                    var ids = [];
                    $('#sortable-bestsellers tr').each(function () {
                        ids.push($(this).data('id'));
                    });
                    $.ajax({
                        url: '{{ route('admin.bestseller.sort-order') }}',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            ids: ids,
                        },
                        success: function (res) {
                            toastMagic.success(res.message);
                        },
                        error: function () {
                            toastMagic.error('{{ translate('failed_to_update_sort_order') }}');
                        }
                    });
                }
            });

            // Delete bestseller product
            var deleteId = null;
            $(document).on('click', '.btn-delete-bestseller', function () {
                deleteId = $(this).data('id');
                var name = $(this).data('name');
                $('.delete-product-name').text('{{ translate('remove') }} "' + name + '" {{ translate('from_bestseller_list') }}?');
                $('#deleteBestsellerModal').modal('show');
            });

            $('#confirm-delete-bestseller').on('click', function () {
                if (!deleteId) return;
                $.ajax({
                    url: '{{ route('admin.bestseller.delete') }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: deleteId,
                    },
                    success: function (res) {
                        $('#deleteBestsellerModal').modal('hide');
                        toastMagic.success(res.message);
                        setTimeout(function () { location.reload(); }, 1000);
                    },
                    error: function () {
                        toastMagic.error('{{ translate('something_went_wrong') }}');
                    }
                });
            });
        });
    </script>
@endpush
