@if(isset($productShowcaseItems) && $productShowcaseItems->count() > 0)
    <section class="psc-section">
        @foreach($productShowcaseItems as $index => $item)
            @if(!$item->product) @continue @endif
            @php($isEven = ($index % 2 !== 0))

            {{-- Full-width gray background --}}
            <div class="psc-bg">
                <div class="container">
                    <div class="psc-row {{ $isEven ? 'psc-row--reverse' : '' }}">

                        {{-- Product panel --}}
                        <div class="psc-panel psc-panel--product">
                            <div class="psc-product-inner">
                                <a href="{{ route('product', $item->product->slug) }}" class="psc-product-img-link d-block">
                                    <img loading="lazy"
                                         src="{{ getStorageImages(path: $item->product->thumbnail_full_url, type: 'product') }}"
                                         alt="{{ $item->product->name }}"
                                         class="psc-product-img">
                                </a>
                                <div class="psc-product-info">
                                    <h3 class="psc-product-name">
                                        <a href="{{ route('product', $item->product->slug) }}">{{ $item->product->name }}</a>
                                    </h3>
                                    @if($item->product->details)
                                        <p class="psc-product-subtitle">{{ Str::limit(strip_tags($item->product->details), 60) }}</p>
                                    @endif
                                    @php($shadeCount = $item->product->shades ? $item->product->shades->count() : 0)
                                    @if($shadeCount > 0)
                                        <p class="psc-shades-text">{{ $shadeCount }} {{ strtoupper(translate('shades_available')) }}</p>
                                    @endif
                                    <p class="psc-product-price">
                                        {{ webCurrencyConverter(getProductPriceByType(product: $item->product, type: 'discounted_unit_price', result: 'value')) }}
                                    </p>
                                    <a href="{{ route('product', $item->product->slug) }}" class="psc-discover-link">
                                        {{ translate('discover') }}
                                    </a>
                                </div>
                            </div>
                        </div>

                        {{-- Campaign image panel --}}
                        <div class="psc-panel psc-panel--image">
                            <img loading="lazy"
                                 src="{{ getStorageImages(path: $item->image_full_url, type: 'banner') }}"
                                 alt="{{ $item->product->name }}"
                                 class="psc-campaign-img">
                        </div>

                    </div>
                </div>
            </div>

        @endforeach
    </section>
@endif
