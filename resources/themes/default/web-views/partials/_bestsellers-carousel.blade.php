@if(isset($adminBestsellerProducts) && $adminBestsellerProducts->count() > 0)
    @php($decimalPointSettings = !empty(getWebConfig(name: 'decimal_point_settings')) ? getWebConfig(name: 'decimal_point_settings') : 0)
    <section class="bestsellers-section">
        <div class="container">
            <div class="bestsellers-header">
                <div>
                    <h2 class="bestsellers-title">{{ getWebConfig(name: 'bestseller_section_title')['title'] ?? translate('bestsellers') }}</h2>
                    <a href="{{ route('products', ['page' => 1]) }}"
                       class="bestsellers-shop-now">{{ translate('shop_now') }}</a>
                </div>
            </div>

            <div class="bestsellers-carousel-wrap position-relative">
                <div class="owl-carousel owl-theme bestsellers-carousel">
                    @foreach($adminBestsellerProducts as $product)
                        @php($overallRating = getOverallRating($product->reviews))
                        <div class="bestseller-card">
                            <a href="{{ route('product', $product->slug) }}" class="bestseller-card-img-wrap d-block">
                                @if(getProductPriceByType(product: $product, type: 'discount', result: 'value') > 0)
                                    <span class="bestseller-badge">
                                        -{{ getProductPriceByType(product: $product, type: 'discount', result: 'string') }}
                                    </span>
                                @endif
                                <img loading="lazy"
                                     src="{{ getStorageImages(path: $product->thumbnail_full_url, type: 'product') }}"
                                     alt="{{ $product->name }}"
                                     class="bestseller-card-img">
                            </a>
                            <div class="bestseller-card-body">
                                <h3 class="bestseller-card-name">
                                    <a href="{{ route('product', $product->slug) }}">{{ $product->name }}</a>
                                </h3>
                                <div class="bestseller-card-price">
                                    @if(getProductPriceByType(product: $product, type: 'discount', result: 'value') > 0)
                                        <del class="bestseller-old-price">
                                            {{ webCurrencyConverter(amount: $product->unit_price, decimal: $decimalPointSettings) }}
                                        </del>
                                    @endif
                                    <span class="bestseller-new-price">
                                        {{ getProductPriceByType(product: $product, type: 'discounted_unit_price', result: 'string') }}
                                    </span>
                                </div>
                                @if($overallRating[0] != 0)
                                    <div class="bestseller-rating">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= (int)$overallRating[0])
                                                <i class="tio-star text-warning"></i>
                                            @elseif($overallRating[0] != 0 && $i <= (int)$overallRating[0] + 1.1 && $overallRating[0] > (int)$overallRating[0])
                                                <i class="tio-star-half text-warning"></i>
                                            @else
                                                <i class="tio-star-outlined text-warning"></i>
                                            @endif
                                        @endfor
                                        <span class="bestseller-rating-count">({{ count($product->reviews) }})</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif
