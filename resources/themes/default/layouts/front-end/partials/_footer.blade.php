<div class="__inline-9 rtl">
    <footer class="page-footer font-small mdb-color rtl footer-dark">
        <div class="container">
            <div class="row footer-dark-top gy-4 align-items-center">
                <div class="col-md-4 text-center text-md-start">
                    <ul class="footer-contact-list list-unstyled mb-0">
                        @if(getWebConfig(name: 'company_phone') || $web_config['phone'])
                            <li>
                                <a class="footer-contact-link" href="{{ 'tel:'.($web_config['phone'] ?? getWebConfig(name: 'company_phone')) }}">
                                    <i class="fa fa-phone"></i>
                                    <span class="direction-ltr">{{ $web_config['phone'] ?? getWebConfig(name: 'company_phone') }}</span>
                                </a>
                            </li>
                        @endif

                        @if(getWebConfig(name: 'shop_address'))
                            <li>
                                <span class="footer-contact-link">
                                    <i class="fa fa-map-marker"></i>
                                    <span>{{ getWebConfig(name: 'shop_address') }}</span>
                                </span>
                            </li>
                        @endif

                        @if(getWebConfig(name: 'company_email'))
                            <li>
                                <a class="footer-contact-link" href="{{ 'mailto:'.getWebConfig(name: 'company_email') }}">
                                    <i class="fa fa-envelope"></i>
                                    <span>{{ getWebConfig(name: 'company_email') }}</span>
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>

                <div class="col-md-4 text-center">
                    <a class="d-inline-block footer-dark-logo" href="{{ route('home') }}">
                        <img src="{{ getStorageImages(path: $web_config['footer_logo'], type: 'logo') }}"
                             alt="{{ $web_config['company_name'] }}"/>
                    </a>
                    @if($web_config['social_media'])
                        <div class="d-flex justify-content-center gap-3 mt-3">
                            @foreach ($web_config['social_media'] as $item)
                                <a class="footer-dark-social-btn" target="_blank" href="{{ $item->link }}">
                                    <i class="{{ $item->icon }}" aria-hidden="true"></i>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="col-md-4 text-center text-md-start">
                    <p class="footer-dark-about mb-2">{{ "We believe self-care is more than a routine—it's a celebration of you. Our products are crafted to support healthy, radiant skin every day. Glow naturally, embrace confidence, and shine your own way." }}</p>
                    @if($web_config['business_pages']?->firstWhere('slug', 'about-us'))
                        <a class="footer-dark-read-more" href="{{ route('business-page.view', ['slug' => 'about-us']) }}">
                            {{ translate('read_more') }}
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="footer-dark-divider"></div>

        <div class="container">
            <div class="row align-items-center gy-2 footer-dark-bottom">
                <div class="col-md-4 text-center text-md-start">
                    <p class="m-0 fs-14">{{ $web_config['copyright_text'] }}</p>
                </div>

                <div class="col-md-8 text-center text-md-end">
                    <ul class="footer-dark-links list-unstyled d-flex flex-wrap justify-content-center justify-content-md-end mb-0">
                        @if(count($web_config['business_pages']->where('default_status', 0)) > 0)
                            @foreach($web_config['business_pages']->where('default_status', 0) as $businessPage)
                                <li>
                                    <a href="{{ route('business-page.view', ['slug' => $businessPage['slug']]) }}">
                                        {{ Str::limit($businessPage['title'], 25, '...') }}
                                    </a>
                                </li>
                            @endforeach
                        @endif
                        <li>
                            <a href="{{ asset('sitemap.xml') }}" target="_blank">
                                {{ translate('sitemap') }}
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        @php($cookie = $web_config['cookie_setting'] ? json_decode($web_config['cookie_setting']['value'], true) : null)
        @if($cookie && $cookie['status']==1)
            <section id="cookie-section"></section>
        @endif
    </footer>
</div>
