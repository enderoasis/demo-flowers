@php

    $sliderImages = $images ?? [];

    $sliderAlt = $alt ?? '';

    $slideCount = max(1, count($sliderImages));

    $hasMultiple = $slideCount > 1;

    $variant = $variant ?? 'card';

    $isDetail = $variant === 'detail';

@endphp

<div

    class="product-card-slider{{ $hasMultiple ? ' product-card-slider--swipeable' : '' }}{{ $isDetail ? ' product-card-slider--detail' : '' }}"

    style="--slide-count: {{ $slideCount }};"

    @if($hasMultiple) data-product-slider data-slide-count="{{ $slideCount }}" @endif

    @if($isDetail) data-product-slider-detail @endif

>

    <div class="product-card-slider__viewport">

        <div class="product-card-slider__track">

            @foreach($sliderImages as $imageUrl)

                <div class="product-card-slider__slide">

                    <img

                        src="{{ $imageUrl }}"

                        alt="{{ $sliderAlt }}"

                        @if($isDetail && $loop->first) loading="eager" fetchpriority="high" decoding="async" @else loading="lazy" @endif

                        draggable="false"

                    >

                </div>

            @endforeach

        </div>

        @if($hasMultiple)

            <div class="product-card-slider__dots" aria-hidden="true">

                @foreach($sliderImages as $dotIndex => $imageUrl)

                    <span class="product-card-slider__dot{{ $dotIndex === 0 ? ' is-active' : '' }}"></span>

                @endforeach

            </div>

        @endif

    </div>

</div>

