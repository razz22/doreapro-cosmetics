@if(isset($product))
    @php($overallRating = getOverallRating($product?->reviews))
    <div class="product-single-hover style--category">

        {{-- Image block --}}
        <a href="{{ route('product', $product->slug) }}" class="psc-cat-img-wrap d-block">
            <img loading="lazy"
                 alt="{{ $product->name }}"
                 src="{{ getStorageImages(path: $product->thumbnail_full_url, type: 'product') }}"
                 class="psc-cat-img">

            {{-- Hover overlay: quick Add to Cart --}}
            <div class="psc-cat-overlay">
                @if($product->product_type == 'physical' && $product->current_stock <= 0)
                    <span class="psc-cat-atc-btn psc-cat-atc-btn--oos">
                        {{ translate('out_of_stock') }}
                    </span>
                @else
                    <button type="button"
                            class="psc-cat-atc-btn product-add-to-cart-button stopPropagation"
                            data-form=".psc-cat-cart-form-{{ $product->id }}"
                            data-update="{{ translate('added') }}"
                            data-add="{{ translate('add_to_cart') }}"
                            onclick="event.preventDefault()">
                        {{ translate('add_to_cart') }}
                    </button>
                @endif
            </div>

            {{-- Discount badge --}}
            @if(getProductPriceByType(product: $product, type: 'discount', result: 'value') > 0)
                <span class="psc-cat-badge">
                    -{{ getProductPriceByType(product: $product, type: 'discount', result: 'string') }}
                </span>
            @endif
        </a>

        {{-- Hidden cart form --}}
        <form class="addToCartDynamicForm psc-cat-cart-form-{{ $product->id }} d-none"
              data-product-id="{{ $product->id }}">
            @csrf
            <input type="hidden" name="id" value="{{ $product->id }}">
            <input type="hidden" name="quantity" value="1">
        </form>

        {{-- Info block --}}
        <div class="psc-cat-info">
            <h3 class="psc-cat-name">
                <a href="{{ route('product', $product->slug) }}">{{ $product->name }}</a>
            </h3>

            @if($overallRating[0] != 0)
                <div class="psc-cat-rating">
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <= (int)$overallRating[0])
                            <i class="tio-star"></i>
                        @elseif($overallRating[0] > (int)$overallRating[0] && $i <= (int)$overallRating[0] + 1)
                            <i class="tio-star-half"></i>
                        @else
                            <i class="tio-star-outlined"></i>
                        @endif
                    @endfor
                    <span class="psc-cat-review-count">({{ count($product->reviews) }})</span>
                </div>
            @endif

            <div class="psc-cat-price">
                @if(getProductPriceByType(product: $product, type: 'discount', result: 'value') > 0)
                    <del class="psc-cat-old-price">
                        {{ webCurrencyConverter(amount: $product->unit_price) }}
                    </del>
                @endif
                <span class="psc-cat-new-price">
                    {{ getProductPriceByType(product: $product, type: 'discounted_unit_price', result: 'string') }}
                </span>
            </div>
        </div>

    </div>
@endif
