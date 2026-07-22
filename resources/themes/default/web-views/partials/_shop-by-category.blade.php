@if(isset($shopByCategoryItems) && $shopByCategoryItems->count() > 0)
    <section class="sbc-section">
        <div class="container">

            {{-- Section heading above the grid --}}
            <div class="sbc-header">
                <h2 class="sbc-heading">{{ translate('shop_by_category') }}</h2>
                <a href="{{ route('categories') }}" class="sbc-view-all">
                    {{ translate('all_categories') }}
                    <i class="czi-arrow-{{ Session::get('direction') === 'rtl' ? 'left' : 'right' }} ms-1"></i>
                </a>
            </div>

            <div class="sbc-layout">

                {{-- Large card (first item) --}}
                @php($first = $shopByCategoryItems[0])
                <div class="sbc-large-col">
                    <a href="{{ route('products', ['category_id' => $first->category_id, 'data_from' => 'category', 'page' => 1]) }}"
                       class="sbc-card sbc-card--large">
                        <img loading="lazy"
                             src="{{ getStorageImages(path: $first->image_full_url, type: 'banner') }}"
                             alt="{{ $first->category->name ?? '' }}"
                             class="sbc-card-img">
                        <span class="sbc-card-label">{{ $first->category->name ?? '' }}</span>
                    </a>
                </div>

                {{-- Right stack (items 2 & 3) --}}
                @if($shopByCategoryItems->count() >= 2)
                    <div class="sbc-stack-col">
                        @foreach($shopByCategoryItems->slice(1) as $item)
                            <a href="{{ route('products', ['category_id' => $item->category_id, 'data_from' => 'category', 'page' => 1]) }}"
                               class="sbc-card sbc-card--small">
                                <img loading="lazy"
                                     src="{{ getStorageImages(path: $item->image_full_url, type: 'banner') }}"
                                     alt="{{ $item->category->name ?? '' }}"
                                     class="sbc-card-img">
                                <span class="sbc-card-label">{{ $item->category->name ?? '' }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif

            </div>
        </div>
    </section>
@endif
