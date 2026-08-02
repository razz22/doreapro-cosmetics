@if(isset($instagramGalleryItems) && $instagramGalleryItems->count() > 0)
    <section class="ig-gallery-section">
        <div class="container">
            @php($igHeaderConfig = getWebConfig(name: 'instagram_gallery_header'))
            <div class="ig-gallery-header">
                {{-- <h2 class="ig-gallery-title">{{ translate('dior_you') }}</h2> --}}
                <a href="{{ $igHeaderConfig['button_url'] ?? 'https://www.instagram.com' }}" target="_blank" rel="noopener" class="ig-find-us-btn">
                    {{ strtoupper($igHeaderConfig['button_text'] ?? translate('find_us_on_social')) }}
                </a>
            </div>
        </div>

        <div class="ig-gallery-carousel-wrap">
            <div class="owl-carousel owl-theme ig-gallery-carousel">
                @foreach($instagramGalleryItems as $item)
                    <a href="{{ $item->instagram_url ?: 'https://www.instagram.com' }}"
                       target="_blank" rel="noopener"
                       class="ig-gallery-item">
                        <img loading="lazy"
                             src="{{ getStorageImages(path: $item->image_full_url, type: 'banner') }}"
                             alt=""
                             class="ig-gallery-img">
                        <div class="ig-gallery-overlay">
                            <i class="tio-instagram"></i>
                        </div>
                    </a>
                @endforeach
            </div>

            {{-- Custom nav arrows --}}
            <div class="ig-gallery-nav" id="ig-nav">
                <button class="ig-nav-btn" id="ig-prev" aria-label="Previous">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
                </button>
                <button class="ig-nav-btn" id="ig-next" aria-label="Next">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
                </button>
            </div>
        </div>
    </section>
@endif
