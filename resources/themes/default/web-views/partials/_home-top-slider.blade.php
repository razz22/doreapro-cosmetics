@if ($categories->count() > 0)
    <nav class="home-category-nav-wrap d-none d-lg-block">
        <ul class="home-category-nav">
            @if(getWebConfig(name: 'product_brand'))
                @php($homeNavBrands = \App\Utils\BrandManager::getActiveBrandWithCountingAndPriorityWiseSorting())
                <li class="home-category-nav-item {{ count($homeNavBrands) > 0 ? 'has-dropdown' : '' }}">
                    <a href="{{route('brands')}}">
                        {{ translate('brand') }}
                        @if (count($homeNavBrands) > 0)
                            <i class="czi-arrow-{{Session::get('direction') === "rtl" ? 'left' : 'right'}}"></i>
                        @endif
                    </a>
                    @if (count($homeNavBrands) > 0)
                        <div class="home-category-dropdown home-brand-dropdown">
                            @foreach ($homeNavBrands as $brand)
                                <a href="{{route('products',['brand_id'=> $brand['id'],'data_from'=>'brand','page'=>1])}}">
                                    {{ $brand['name'] }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                </li>
            @endif
            @foreach ($categories as $category)
                <li class="home-category-nav-item {{ $category->childes->count() > 0 ? 'has-dropdown' : '' }}">
                    <a href="{{route('products',['category_id'=> $category['id'],'data_from'=>'category','page'=>1])}}">
                        {{ $category->name }}
                        @if ($category->childes->count() > 0)
                            <i class="czi-arrow-{{Session::get('direction') === "rtl" ? 'left' : 'right'}}"></i>
                        @endif
                    </a>
                    @if ($category->childes->count() > 0)
                        <div class="home-category-dropdown">
                            @foreach ($category->childes as $sub_category)
                                <div class="home-category-dropdown-col">
                                    <h6><a href="{{route('products',['sub_category_id'=> $sub_category['id'],'data_from'=>'category','page'=>1])}}">{{$sub_category->name}}</a></h6>
                                    @if ($sub_category->childes->count() > 0)
                                        @foreach ($sub_category->childes as $sub_sub_category)
                                            <a href="{{route('products',['sub_sub_category_id'=> $sub_sub_category['id'],'data_from'=>'category','page'=>1])}}">{{$sub_sub_category->name}}</a>
                                        @endforeach
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </li>
            @endforeach
            <li class="home-category-nav-item">
                <a href="{{route('categories')}}" class="text-primary text-capitalize">
                    {{translate('view_all')}}
                </a>
            </li>
        </ul>
    </nav>
@endif

@if(count($bannerTypeMainBanner) > 0)
<section class="hero-full-bleed">
    <div class="owl-theme owl-carousel hero-slider hero-slider-full" data-loop="{{ count($bannerTypeMainBanner) > 1 ? 1 : 0 }}">
        @foreach($bannerTypeMainBanner as $key=>$banner)
            <div class="hero-slide position-relative d-block">
                <a href="{{$banner['url']}}" target="_blank">
                    <img class="hero-slide-img" alt="" src="{{ getStorageImages(path: $banner->photo_full_url, type: 'banner') }}">
                </a>
                @if(!empty($banner['heading']) || !empty($banner['button_text']))
                    <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="z-index:2;">
                        <div class="container">
                            <div class="hero-slide-content">
                                @if(!empty($banner['heading']))
                                    <h1 class="hero-slide-heading fw-bold mb-3"
                                        style="color:{{ $banner['heading_color'] ?: '#111111' }};">
                                        {{ $banner['heading'] }}
                                    </h1>
                                @endif
                                @if(!empty($banner['button_text']))
                                    <a href="{{ $banner['button_redirect_url'] ?: $banner['url'] }}"
                                       target="_blank"
                                       class="btn hero-slide-btn"
                                       style="background-color:{{ $banner['button_bg_color'] ?: '#000000' }}; color:{{ $banner['button_text_color'] ?: '#ffffff' }}; border:none;">
                                        {{ $banner['button_text'] }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</section>
@endif
