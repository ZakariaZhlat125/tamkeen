@extends(getTemplate().'.layouts.app')

@push('styles_top')
    <link rel="stylesheet" href="/assets/vendors/leaflet/leaflet.css">
    <style>
        .contact-page-banner.site-top-banner {
            height: 320px;
        }

        .contact-page-banner .contact-us-head {
            padding-top: 0;
            align-items: center;
        }

        .contact-page-location {
            margin: 50px 0 60px;
        }

        .contact-page-map {
            position: relative;
            width: 100%;
            margin: 0 auto;
            overflow: hidden;
            border-radius: 15px;
            box-shadow: 0 1rem 3rem rgba(0, 0, 0, .175);
        }

        .contact-page-map iframe {
            display: block;
            width: 100%;
            height: 550px;
            border: 0;
        }

        .contact-page .contact-items {
            height: calc(100% - 30px);
        }

        .contact-page .contact-items p {
            overflow-wrap: anywhere;
        }

        @media (max-width: 991px) {
            .contact-page-banner.site-top-banner {
                height: 260px;
            }

            .contact-page-map iframe {
                height: 420px;
            }
        }

        @media (max-width: 575px) {
            .contact-page-banner h1 {
                font-size: 24px;
            }

            .contact-page-banner.site-top-banner {
                height: 200px;
            }

            .contact-page-location {
                margin: 30px 0 40px;
            }

            .contact-page-map {
                border-radius: 12px;
            }

            .contact-page-map iframe {
                height: 320px;
            }

            .contact-page .contact-icon-box {
                width: 64px;
                height: 64px;
                border-radius: 18px;
            }

            .contact-page .contact-icon-box svg {
                width: 30px;
                height: 30px;
            }

            .contact-page .contact-items h3 {
                margin-top: 15px !important;
            }

            .contact-page textarea.form-control {
                height: 180px;
            }

            .contact-page .contact-submit {
                width: 100%;
            }
        }
    </style>
@endpush


@section('content')
<!--{{ $contactSettings['background'] }}-->
    {{--<section class="site-top-banner search-top-banner opacity-04 position-relative">
        <img src="{{ asset('store/1/default_images/contact_cover.png') }}" class="img-cover" alt="{{ $pageTitle ?? '' }}"/>

        <div class="container h-100">
            <div class="row contact-us-head h-100 justify-content-center text-center">
                <div class="col-12 col-md-9 col-lg-7">
                    <div class="top-search-categories-form">
                        <h1 class="text-white font-30 mb-15">{{ trans('site.contact_us') }}</h1>
                    </div>
                </div>
            </div>
        </div>
    </section>--}}
    
    <section class="site-top-banner search-top-banner contact-page-banner opacity-04 position-relative">
        {{--<img src="{{ asset('store/1/default_images/contact_cover.png') }}" class="img-cover" alt="{{ $pageTitle ?? '' }}"/>--}}

        <div class="container h-100">
            <div class="row contact-us-head h-100 justify-content-center text-center">
                <div class="col-12 col-md-9 col-lg-7">
                    <div class="top-search-categories-form">
                        <h1 class="text-white font-30 mb-15">{{ trans('site.contact_us') }}</h1>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container contact-page">
        <section class="">

            <div class="row">
                <div class="col-12 col-md-4">
                    <div class="contact-items mt-30 rounded-lg py-20 py-md-40 px-15 px-md-30 text-center">
                        <div class="contact-icon-box box-info p-20 d-flex align-items-center justify-content-center mx-auto">
                            <i data-feather="map-pin" width="50" height="50" class="text-white"></i>
                        </div>

                        <h3 class="mt-30 font-16 font-weight-bold text-dark-blue">{{ trans('site.our_address') }}</h3>
                        @php
                            $contactAddress = (app()->getLocale() != 'ar' and !empty($contactSettings['address_en'])) ? $contactSettings['address_en'] : ($contactSettings['address'] ?? null);
                        @endphp
                        @if(!empty($contactAddress))
                            @php
                                $mapQuery = (!empty($contactSettings['latitude']) and !empty($contactSettings['longitude']))
                                    ? $contactSettings['latitude'] . ',' . $contactSettings['longitude']
                                    : strip_tags($contactAddress);
                            @endphp
                            <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($mapQuery) }}" target="_blank" rel="noopener" class="d-block font-weight-500 font-14 text-gray mt-10">{!! nl2br($contactAddress) !!}</a>
                        @else
                            <p class="font-weight-500 text-gray font-14 mt-10">{{ trans('site.not_defined') }}</p>
                        @endif
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="contact-items mt-30 rounded-lg py-20 py-md-40 px-15 px-md-30 text-center">
                        <div class="contact-icon-box box-green p-20 d-flex align-items-center justify-content-center mx-auto">
                            <i data-feather="phone" width="50" height="50" class="text-white"></i>
                        </div>

                        <h3 class="mt-30 font-16 font-weight-bold text-dark-blue">{{ trans('site.phone_number') }}</h3>
                        @if(!empty($contactSettings['phones']))
                            <p class="font-weight-500 text-gray font-14 mt-10">
                                @foreach(preg_split('/[,\r\n]+/', $contactSettings['phones'], -1, PREG_SPLIT_NO_EMPTY) as $contactPhone)
                                    <span class="d-flex align-items-center justify-content-center mb-5">
                                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contactPhone) }}" class="text-gray" dir="ltr">{{ trim($contactPhone) }}</a>
                                        @include('web.default.includes.whatsapp_link', ['phone' => $contactPhone, 'countryCode' => '966'])
                                    </span>
                                @endforeach
                            </p>
                        @else
                            <p class="font-weight-500 text-gray font-14 mt-10">{{ trans('site.not_defined') }}</p>
                        @endif
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="contact-items mt-30 rounded-lg py-20 py-md-40 px-15 px-md-30 text-center">
                        <div class="contact-icon-box box-red p-20 d-flex align-items-center justify-content-center mx-auto">
                            <i data-feather="mail" width="50" height="50" class="text-white"></i>
                        </div>

                        <h3 class="mt-30 font-16 font-weight-bold text-dark-blue">{{ trans('public.email') }}</h3>
                        @if(!empty($contactSettings['emails']))
                            <p class="font-weight-500 text-gray font-14 mt-10">
                                @foreach(preg_split('/[,\r\n]+/', $contactSettings['emails'], -1, PREG_SPLIT_NO_EMPTY) as $contactEmail)
                                    <a href="mailto:{{ trim($contactEmail) }}" class="d-block text-gray">{{ trim($contactEmail) }}</a>
                                @endforeach
                            </p>
                        @else
                            <p class="font-weight-500 text-gray font-14 mt-10">{{ trans('site.not_defined') }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        <section class="mt-30 mt-md-50">
            <h2 class="font-16 font-weight-bold text-secondary">{{ trans('site.send_your_message_directly') }}</h2>

            @if(session('contact_message_sent'))
    <div class="alert alert-success my-25 d-flex align-items-center">
        <i data-feather="check-square" width="50" height="50" class="mr-2"></i>
        {{ trans('site.contact_store_success') }}
    </div>
@endif


            <form action="/contact/store" method="post" class="mt-20">
                {{ csrf_field() }}

                <div class="row">
                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label class="input-label font-weight-500">{{ trans('site.your_name') }}</label>
                            <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name')  is-invalid @enderror"/>
                            @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label class="input-label font-weight-500">{{ trans('public.email') }}</label>
                            <input type="text" name="email" value="{{ old('email') }}" class="form-control @error('email')  is-invalid @enderror"/>
                            @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label class="input-label font-weight-500">{{ trans('site.phone_number') }}</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" class="form-control @error('phone')  is-invalid @enderror"/>
                            @error('phone')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label class="input-label font-weight-500">{{ trans('site.subject') }}</label>
                            <input type="text" name="subject" value="{{ old('subject') }}" class="form-control @error('subject')  is-invalid @enderror"/>
                            @error('subject')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="form-group">
                            <label class="input-label font-weight-500">{{ trans('site.message') }}</label>
                            <textarea name="message" id="" rows="10" class="form-control @error('message')  is-invalid @enderror">{{ old('message') }}</textarea>
                            @error('message')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-md-6">
                        @include('web.default.includes.captcha_input')
                    </div>
                </div>

                <button type="submit" class="btn btn-primary mt-20 contact-submit">{{ trans('site.send_message') }}</button>
            </form>
        </section>

        <section class="contact-page-location">
            @if(!empty($contactSettings['latitude']) and !empty($contactSettings['longitude']))
                {{--<div class="contact-map" id="contactMap"
                     data-latitude="{{ $contactSettings['latitude'] }}"
                     data-longitude="{{ $contactSettings['longitude'] }}"
                     data-zoom="{{ $contactSettings['map_zoom'] ?? 12 }}"
                ></div>--}}
                <div class="google-maps contact-page-map">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d7249.1553820032!2d46.687976!3d24.70704!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e2f03c2430c4337%3A0x8cbbc39b0fd9e0ac!2z2KfZhNiq2YHYp9i52YQg2KfZhNin2YrYrNin2KjZiiDZhNmE2KrYr9ix2YrYqCAtINin2YTZhdix2YPYsiDYp9mE2LHYptmK2LPZig!5e0!3m2!1sar!2ssa!4v1762873860742!5m2!1sar!2ssa" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            @endif
        </section>

    </div>
@endsection

@push('scripts_bottom')
    <script src="/assets/vendors/leaflet/leaflet.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        var leafletApiPath = '{{ getLeafletApiPath() }}';
(function ($) {
  "use strict";

  var mapContainer = $('#contactMap');

  if (mapContainer && mapContainer.length) {
    var mapOption = {
      dragging: false,
      zoomControl: false,
      scrollWheelZoom: false
    };

    var lat = mapContainer.attr('data-latitude');
    var lng = mapContainer.attr('data-longitude');
    var zoom = mapContainer.attr('data-zoom');

    var contactMap = L.map('contactMap', mapOption).setView([lat, lng], zoom);

    L.tileLayer(leafletApiPath, {
      maxZoom: 18,
      tileSize: 512,
      zoomOffset: -1,
      attribution: '© <a target="_blank" rel="nofollow" href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(contactMap);

    var myIcon = L.icon({
      iconUrl: '/assets/default/img/location.png',
      iconAnchor: [16, 32]
    });

    var marker = L.marker([lat, lng], {
      icon: myIcon
    }).addTo(contactMap);

    marker.bindPopup("<b>تمكين للتدريب - المركز الرئيسي</b>").openPopup();
  }

})(jQuery);

    </script>

    @if(session('contact_message_sent'))
    <script>
        Swal.fire({
            icon: 'success',
            title: @json(trans('site.contact_store_success')),
            showConfirmButton: false,
            timer: 2500
        });
    </script>
    @endif
@endpush
