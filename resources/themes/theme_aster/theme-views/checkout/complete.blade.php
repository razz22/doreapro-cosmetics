@extends('theme-views.layouts.app')

@section('title', translate('order_Complete').' | '.$web_config['company_name'].' '.translate('ecommerce'))

@section('content')
    <main class="main-content d-flex flex-column gap-3 py-3 mb-5">
        <div class="container">
            <div class="card">
                <div class="card-body p-md-5">
                    <div class="row justify-content-center">
                        <div class="col-xl-6 col-md-10">
                            <div class="text-center d-flex flex-column align-items-center gap-3">
                                <img width="46" src="{{ theme_asset('assets/img/icons/check.png') }}" class="dark-support" alt="">
                                <h3 class="text-capitalize">
                                    @if(isset($isNewCustomerInSession) && $isNewCustomerInSession)
                                        {{ translate('Order_Placed_&_Account_Created_Successfully') }}!
                                    @else
                                        {{ translate('Order_Placed_Successfully') }}!
                                    @endif
                                </h3>
                                <p class="text-muted">{{ translate('thank_you_for_your_order') }}! {{ translate('your_order_has_been_processed').'.'.translate('check_your_email_to_get_the_order_id_and_details').'.' }}</p>
                                <div class="d-flex flex-wrap justify-content-center gap-3">
                                    <a href="{{route('home')}}" class="btn btn-outline-primary bg-primary-light border-transparent text-capitalize">{{ translate('continue_shopping') }}</a>
                                    <a href="{{ route('track-order.index') }}" class="btn btn-primary text-capitalize">{{ translate('track_order') }}</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@push('script')
    @if(isset($ga4Orders) && $ga4Orders->count() > 0)
        <script>
            'use strict';
            $(document).ready(function () {
                if (typeof ga4PushPurchase === 'function') {
                    ga4PushPurchase(
                        '{{ $ga4Orders->pluck('id')->implode('-') }}',
                        '{{ \App\Utils\Helpers::currency_code() }}',
                        {{ (float)$ga4Orders->sum('order_amount') }},
                        [
                            @foreach ($ga4Orders as $ga4Order)
                                @foreach ($ga4Order->details as $ga4Detail)
                                    @php($ga4Product = json_decode($ga4Detail->product_details, true))
                                    {
                                        item_id: {{ $ga4Detail->product_id }},
                                        item_name: @json($ga4Product['name'] ?? ''),
                                        price: {{ (float)($ga4Detail->price - $ga4Detail->discount) }},
                                        quantity: {{ (int)$ga4Detail->qty }},
                                        currency: '{{ \App\Utils\Helpers::currency_code() }}'
                                    },
                                @endforeach
                            @endforeach
                        ]
                    );
                }
            });
        </script>
    @endif
@endpush
