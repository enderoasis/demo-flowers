<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? data_get($tenant, 'data.seo.home.title', __('storefront.meta.home_title', ['name' => $tenant->name])) }}</title>
    <meta name="description" content="{{ $metaDescription ?? data_get($tenant, 'data.seo.home.description', __('storefront.meta.home_description')) }}">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="icon" href="/img/favicon.png" type="image/x-icon"/>
    <link rel="stylesheet" type="text/css" href="/css/style-homev1.css">
    <link rel="stylesheet" type="text/css" href="/css/style-res-v1.css">
    <link rel="stylesheet" type="text/css" href="/css/style-fix-nav.css">
    <link rel="stylesheet" type="text/css" href="/css/style-form-search-mobile.css">
    <link rel="stylesheet" type="text/css" href="/css/style-full-screen.css">
    <link rel="stylesheet" type="text/css" href="/css/tenant-header-boutique.css">
    <link href="https://fonts.googleapis.com/css?family=Abril+Fatface" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,700" rel="stylesheet">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.0.13/css/all.css">
    <style>
        body { visibility: visible; }
        @php($tenantHomeBg = asset('img/BG-home1.jpg'))
        body.tenant-page-home,
        main.tenant-home {
            background-image: url('{{ $tenantHomeBg }}') !important;
            background-position: -515px 0;
            background-repeat: no-repeat;
            background-color: #fff;
        }
        body.tenant-page-home {
            min-height: 100vh;
        }
        main.tenant-home {
            background-attachment: scroll;
        }
        @media (max-width: 991px) {
            body.tenant-page-home,
            main.tenant-home {
                background-position: -280px 0;
                background-size: auto;
            }
        }
        .tenant-home #showcase-2 .gallery figure {
            opacity: 1 !important;
            position: static !important;
            top: auto !important;
            left: auto !important;
        }

        .tenant-main { padding-top: 180px; }
        .tenant-home { padding-top: 120px; }
        .tenant-home .collection h1 {
            padding-top: 0;
            font-size: 42px;
            margin-bottom: 8px;
        }
        .tenant-home .collection h2 {
            padding-bottom: 28px;
            margin-top: 0;
            font-weight: 400;
            color: #555;
        }
        .cart-add-inline { display: inline; margin: 0; padding: 0; }
        .cart-add-inline button {
            border: 0;
            background: transparent;
            padding: 0;
            color: inherit;
            cursor: pointer;
        }
        .product-icon-collec .cart-add-inline button {
            font-size: inherit;
            line-height: inherit;
        }
        .collection .catalog-products .product-collection {
            margin-bottom: 30px;
        }
        .product-collection {
            position: relative;
        }
        .product-collection__media-link {
            display: block;
            color: inherit;
            text-decoration: none;
        }
        .product-collection__media-link:hover,
        .product-collection__media-link:focus {
            text-decoration: none;
            color: inherit;
        }
        .product-image-collec--card {
            position: relative;
        }
        .product-image-collec--card .product-card-actions {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 3;
            margin-top: 0;
            padding-bottom: 10px;
            pointer-events: none;
        }
        .product-image-collec--card .product-card-actions .cart-add-inline,
        .product-image-collec--card .product-card-actions .product-card-actions__btn {
            pointer-events: auto;
        }
        .product-title-collec h5 a {
            color: inherit;
            text-decoration: none;
        }
        .product-title-collec h5 a:hover {
            text-decoration: underline;
        }
        .tenant-product-show {
            padding-bottom: 48px;
        }
        .tenant-product-breadcrumb {
            font-family: Poppins, sans-serif;
            font-size: 13px;
            color: #666;
            margin: 0 0 24px;
            line-height: 1.6;
        }
        .tenant-product-breadcrumb a {
            color: #333;
            text-decoration: none;
        }
        .tenant-product-breadcrumb a:hover {
            text-decoration: underline;
        }
        .tenant-product-breadcrumb__sep {
            margin: 0 8px;
            color: #bbb;
        }
        .tenant-product-breadcrumb__current {
            color: #999;
        }
        .tenant-product-show__layout {
            margin-bottom: 24px;
        }
        .tenant-product-show__gallery-card {
            background: #fff;
            border: 1px solid #eee;
            padding: 12px;
            margin-bottom: 24px;
        }
        .product-card-slider--detail-wrap .product-image-collec__figure,
        .product-card-slider--detail-wrap figure.hot,
        .product-card-slider--detail-wrap figure.sale {
            line-height: normal;
            font-size: inherit;
        }
        .product-card-slider--detail .product-card-slider__viewport {
            aspect-ratio: unset;
            height: auto;
            min-height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fafafa;
        }
        .product-card-slider--detail .product-card-slider__track {
            height: auto;
            align-items: center;
        }
        .product-card-slider--detail .product-card-slider__slide {
            height: auto;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 4px 0;
        }
        .product-card-slider--detail .product-card-slider__slide img {
            width: auto !important;
            height: auto !important;
            max-width: 100%;
            max-height: min(78vh, 960px);
            object-fit: contain;
            margin: 0 auto !important;
            image-rendering: auto;
        }
        .tenant-product-show__panel {
            font-family: Poppins, sans-serif;
        }
        .tenant-product-show__title {
            font-family: Abril Fatface, serif;
            font-size: 36px;
            font-weight: 400;
            margin: 0 0 20px;
            line-height: 1.2;
            color: #111;
        }
        .tenant-product-show__price-block {
            margin-bottom: 18px;
        }
        .tenant-product-show__price {
            font-size: 28px;
            font-weight: 600;
            color: #111;
        }
        .tenant-product-show__price-old {
            font-size: 18px;
            color: #999;
            text-decoration: line-through;
            margin-top: 4px;
        }
        .tenant-product-show__delivery {
            display: flex;
            flex-direction: column;
            gap: 4px;
            padding: 14px 0;
            border-top: 1px solid #eee;
            border-bottom: 1px solid #eee;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .tenant-product-show__delivery-label {
            font-weight: 600;
            color: #222;
        }
        .tenant-product-show__delivery-note {
            color: #666;
        }
        .tenant-product-show__cart-form {
            margin-bottom: 20px;
        }
        .tenant-btn--block {
            display: block;
            width: 100%;
            text-align: center;
            border: 0;
            cursor: pointer;
            font-size: 15px;
            font-weight: 500;
            padding: 14px 18px;
        }
        .tenant-product-show__add-btn {
            margin-bottom: 8px;
        }
        .tenant-product-show__demo-hint {
            font-size: 13px;
            color: #666;
            margin-bottom: 12px;
        }
        .tenant-product-show__description {
            font-size: 15px;
            line-height: 1.7;
            color: #444;
            margin-bottom: 24px;
        }
        .tenant-product-show__quality {
            background: #f7f7f7;
            border: 1px solid #ececec;
            padding: 16px 18px;
            border-radius: 4px;
        }
        .tenant-product-show__quality-title {
            font-size: 15px;
            font-weight: 600;
            margin: 0 0 8px;
            color: #222;
        }
        .tenant-product-show__quality p {
            margin: 0;
            font-size: 14px;
            line-height: 1.6;
            color: #555;
        }
        @media (min-width: 992px) {
            .tenant-product-show__panel {
                padding-left: 12px;
            }
        }
        .collection .product-collection .product-image-collec--card:hover {
            box-shadow: none;
        }
        .product-image-collec .product-card-slider {
            width: 100%;
            margin: 0;
        }
        .product-image-collec--card {
            display: block;
            width: 100%;
        }
        .product-image-collec--card .product-icon-collec {
            display: none;
        }
        .product-image-collec__figure,
        .product-image-collec figure.hot,
        .product-image-collec figure.sale {
            display: block;
            width: 100%;
            margin: 0;
            padding: 0;
            line-height: 0;
            font-size: 0;
        }
        .product-card-slider__viewport {
            position: relative;
            width: 100%;
            aspect-ratio: 1 / 1;
            overflow: hidden;
            margin: 0;
            background: #f3f3f3;
            touch-action: none;
            cursor: grab;
            user-select: none;
            -webkit-user-select: none;
        }
        .product-card-slider--swipeable .product-card-slider__viewport:active {
            cursor: grabbing;
        }
        .product-card-slider__track {
            display: flex;
            height: 100%;
            width: calc(100% * var(--slide-count, 1));
            will-change: transform;
        }
        .product-card-slider__slide {
            flex: 0 0 calc(100% / var(--slide-count, 1));
            width: calc(100% / var(--slide-count, 1));
            height: 100%;
            overflow: hidden;
            position: relative;
        }
        .product-card-slider__slide img {
            width: 100% !important;
            height: 100% !important;
            max-width: none !important;
            margin: 0 !important;
            object-fit: cover;
            display: block;
            user-select: none;
            -webkit-user-drag: none;
            pointer-events: none;
        }
        .product-card-slider__dots {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 8px;
            display: flex;
            justify-content: center;
            gap: 6px;
            z-index: 4;
            pointer-events: none;
        }
        .product-card-slider__dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.55);
            box-shadow: 0 0 0 1px rgba(0, 0, 0, 0.12);
            transition: background 0.2s ease, transform 0.2s ease;
        }
        .product-card-slider__dot.is-active {
            background: #fff;
            transform: scale(1.12);
            box-shadow: 0 0 0 1px rgba(0, 0, 0, 0.25);
        }
        .product-card-actions {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 10px;
            width: 100%;
            line-height: normal;
            font-size: 14px;
        }
        .product-card-actions__btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #fff;
            border: 1px solid #e5e5e5;
            color: #333;
            text-decoration: none;
            transition: border-color 0.2s ease, color 0.2s ease;
        }
        .product-card-actions__btn:hover {
            border-color: #bbb;
            color: #000;
            text-decoration: none;
        }
        .product-card-actions__btn--muted {
            color: #bbb;
        }
        .product-card-actions .cart-add-inline button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #fff;
            border: 1px solid #e5e5e5;
            color: #000;
        }
        .product-image-collec figure.hot,
        .product-image-collec figure.sale {
            position: relative;
        }
        .product-image-collec .hot::before,
        .product-image-collec .sale::before {
            z-index: 5;
        }
        .tenant-footer-compact {
            height: auto;
            min-height: 0;
            background-image: none;
            background: #f7f7f7;
            border-top: 1px solid #e8e8e8;
            padding-top: 36px;
            padding-bottom: 0;
        }
        .tenant-footer-compact__grid {
            margin-bottom: 24px;
        }
        .tenant-footer-compact__col h3 {
            font-family: Poppins, sans-serif;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin: 0 0 14px;
            color: #222;
        }
        .tenant-footer-compact__links {
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .tenant-footer-compact__links li {
            margin-bottom: 8px;
        }
        .tenant-footer-compact__links a {
            font-family: Poppins, sans-serif;
            font-size: 14px;
            color: #444;
            text-decoration: none;
        }
        .tenant-footer-compact__links a:hover {
            color: #000;
            text-decoration: underline;
        }
        .tenant-footer-compact__bar {
            background: #fff;
            border-top: 1px solid #e8e8e8;
            margin-top: 8px;
        }
        .tenant-footer-compact .tenant-shop-name--footer {
            margin-top: 24px;
            margin-bottom: 0;
            text-align: left;
        }
        footer.tenant-footer-compact .footer-logo .footer-row .col-lg-4 span {
            padding-top: 16px;
            padding-bottom: 16px;
        }
        footer.tenant-footer-compact .footer-logo .footer-row .col-lg-4 span#gmail-footer {
            padding-top: 16px;
            padding-right: 0;
        }
        footer.tenant-footer-compact .footer-logo .footer-row .col-lg-4.cop {
            padding-bottom: 16px;
        }
        @media (max-width: 991px) {
            .tenant-footer-compact__col {
                margin-bottom: 24px;
            }
            .tenant-footer-compact .tenant-shop-name--footer {
                margin-top: 12px;
                text-align: center;
            }
        }
        .tenant-alert { border: 1px solid #cdebd5; background: #f2fff5; padding: 10px 12px; margin-bottom: 16px; }
        .tenant-page-content {
            white-space: pre-line;
            font-family: Poppins, sans-serif;
            font-size: 16px;
            line-height: 1.75;
            color: #333;
            padding: 28px 32px;
            border: 1px solid #eee;
            background: #fff;
            margin-bottom: 34px;
        }
        .cart-page-section { margin-bottom: 36px; }
        .cart-grid { display: grid; grid-template-columns: 1fr 320px; gap: 20px; }
        .cart-list { display: grid; gap: 14px; }
        .cart-item { display: grid; grid-template-columns: 120px 1fr auto; gap: 14px; padding: 12px; border: 1px solid #eee; align-items: center; }
        .cart-item-image img { width: 100%; height: 110px; object-fit: cover; }
        .cart-summary { padding: 18px; border: 1px solid #eee; }
        .cart-summary-row { display: flex; justify-content: space-between; margin-bottom: 8px; }
        .cart-summary-total { font-size: 18px; margin-top: 8px; padding-top: 8px; border-top: 1px solid #eee; }
        .tenant-btn-secondary {
            display: inline-block;
            background: #fff;
            color: #000;
            border: 1px solid #ccc;
            padding: 10px 18px;
            text-decoration: none;
        }
        .tenant-btn-secondary:hover { color: #000; text-decoration: none; }
        .tenant-checkout { padding-bottom: 48px; }
        .tenant-checkout__title {
            font-family: Abril Fatface, serif;
            font-size: 36px;
            font-weight: 400;
            margin: 0 0 8px;
        }
        .tenant-checkout__lead {
            font-family: Poppins, sans-serif;
            color: #666;
            margin-bottom: 24px;
        }
        .tenant-checkout__panel,
        .tenant-checkout__summary {
            border: 1px solid #eee;
            background: #fff;
            padding: 22px;
            margin-bottom: 24px;
        }
        @media (min-width: 992px) {
            .tenant-checkout__summary {
                position: sticky;
                top: 140px;
            }
        }
        .tenant-checkout__field {
            margin-bottom: 16px;
        }
        .tenant-checkout__field label {
            display: block;
            font-family: Poppins, sans-serif;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 6px;
            color: #222;
        }
        .tenant-checkout__field .form-control {
            border-radius: 0;
            border-color: #ddd;
            box-shadow: none;
            height: 44px;
        }
        .tenant-checkout__phone::placeholder {
            color: #aaa;
            letter-spacing: 0.02em;
        }
        .tenant-checkout__field textarea.form-control {
            height: auto;
            min-height: 88px;
        }
        .tenant-checkout__req { color: #c00; }
        .tenant-checkout__hint {
            font-size: 13px;
            color: #666;
            margin: 8px 0 0;
        }
        .tenant-checkout__summary-title {
            font-family: Poppins, sans-serif;
            font-size: 16px;
            font-weight: 600;
            margin: 0 0 16px;
        }
        .tenant-checkout__lines {
            list-style: none;
            margin: 0 0 16px;
            padding: 0;
        }
        .tenant-checkout__line {
            display: grid;
            grid-template-columns: 56px 1fr auto;
            gap: 10px;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .tenant-checkout__line-thumb img {
            width: 56px;
            height: 56px;
            object-fit: cover;
            display: block;
        }
        .tenant-checkout__line-name {
            display: block;
            font-size: 14px;
            font-weight: 500;
            color: #222;
        }
        .tenant-checkout__line-meta {
            font-size: 12px;
            color: #888;
        }
        .tenant-checkout__line-total {
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
        }
        .tenant-checkout__total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-family: Poppins, sans-serif;
            font-size: 14px;
        }
        .tenant-checkout__total-row--grand {
            font-size: 17px;
            margin-top: 10px;
            padding-top: 12px;
            border-top: 1px solid #eee;
        }
        .tenant-checkout__submit { margin-top: 16px; }
        .tenant-checkout__back-cart {
            display: block;
            text-align: center;
            margin-top: 12px;
            font-size: 13px;
            color: #555;
        }
        .tenant-alert--error {
            border-color: #f5c6cb;
            background: #fff5f5;
        }
        .tenant-checkout__errors {
            margin: 0;
            padding-left: 18px;
        }
        #div-cart-menu .tenant-cart-dropdown-checkout {
            display: block;
            margin-top: 6px;
        }
        .tenant-checkout input[type="date"] {
            appearance: auto;
            -webkit-appearance: auto;
            cursor: pointer;
            position: relative;
            z-index: 1;
            min-height: 44px;
            line-height: normal;
            color-scheme: light;
        }
        .tenant-checkout input[type="date"]::-webkit-calendar-picker-indicator {
            cursor: pointer;
            opacity: 1;
            width: 1.25rem;
            height: 1.25rem;
        }
        .cart-actions-inline { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .tenant-btn {
            display: inline-block;
            background: #000;
            color: #fff;
            padding: 10px 18px;
            text-decoration: none;
        }
        .tenant-btn:hover { color: #fff; text-decoration: none; }
        .tenant-link-btn { border: 0; background: transparent; color: #000; text-decoration: underline; }
        .carousel-inner .slide-1 .carousel-caption p,
        .carousel-inner .slide-2 .carousel-caption p {
            margin-bottom: 28px;
        }
        .carousel-inner .slide-1 .carousel-caption a,
        .carousel-inner .slide-2 .carousel-caption a {
            display: inline-block;
            margin-top: 12px;
        }
        .collection .catalog-products {
            margin-top: 10px;
        }
        .collection .product-title-collec .star {
            display: none;
        }
        .tenant-page-section {
            margin-bottom: 48px;
            max-width: 820px;
            margin-left: auto;
            margin-right: auto;
        }
        .tenant-page-title {
            font-family: 'Abril Fatface', serif;
            font-size: 48px;
            font-weight: 400;
            text-align: center;
            margin: 0 0 12px;
            color: #000;
        }
        .tenant-page-subtitle {
            font-family: Poppins, sans-serif;
            font-size: 16px;
            text-align: center;
            color: #666;
            margin-bottom: 32px;
        }
        .siter-whatsapp {
            position: fixed;
            right: 48px;
            bottom: 48px;
            z-index: 10050;
        }
        .siter-whatsapp__wrapper {
            position: relative;
            display: block;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.2);
        }
        .siter-whatsapp__wrapper .siter-whatsapp__waves {
            position: absolute;
            inset: 0;
            pointer-events: none;
            transition-property: opacity;
            transition-duration: 0.8s;
            transition-timing-function: ease-out;
        }
        .siter-whatsapp__wave {
            position: absolute;
            inset: 0;
            border-radius: 50%;
            background: #00e676;
            opacity: 0.45;
            animation: siter-whatsapp-pulse 2.4s ease-out infinite;
        }
        .siter-whatsapp__wave_2 {
            animation-delay: 1.2s;
        }
        .siter-whatsapp__icon {
            position: relative;
            z-index: 2;
            display: block;
            width: 56px;
            height: 56px;
        }
        .siter-whatsapp__wrapper:hover .siter-whatsapp__waves {
            opacity: 0.85;
        }
        @keyframes siter-whatsapp-pulse {
            0% {
                transform: scale(1);
                opacity: 0.5;
            }
            100% {
                transform: scale(2.2);
                opacity: 0;
            }
        }
        .tenant-shop-name {
            font-family: 'Abril Fatface', serif;
            font-size: 17px;
            line-height: 1.2;
            color: #000;
            text-decoration: none;
            text-align: center;
        }
        .tenant-shop-name:hover,
        .tenant-shop-name:focus {
            color: #000;
            text-decoration: none;
        }
        .tenant-shop-name--footer {
            display: inline-block;
            margin-top: 40px;
            font-size: 15px;
        }
        @media (max-width: 991px) {
            .tenant-main { padding-top: 120px; }
            .tenant-home { padding-top: 100px; }
            .tenant-home .collection h1 { font-size: 32px; }
            .cart-grid { grid-template-columns: 1fr; }
            .tenant-shop-name { font-size: 14px; }
        }
        @media (max-width: 767px) {
            /* Header is in document flow (style-res-v1 .pos-header), not fixed — drop clearance padding */
            .tenant-main {
                padding-top: 20px;
            }
            .tenant-home {
                padding-top: 24px;
            }
            .tenant-checkout__title {
                font-size: 30px;
            }
            .tenant-checkout__lead {
                margin-bottom: 18px;
            }
        }
        .tenant-catalog {
            padding-bottom: 40px;
        }
        .tenant-catalog__layout {
            margin-top: 8px;
        }
        .tenant-catalog__filters {
            margin-bottom: 16px;
            padding: 16px 0;
            border-top: 1px solid #eee;
            border-bottom: 1px solid #eee;
        }
        .tenant-catalog__filters-fields {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            gap: 12px 16px;
        }
        .tenant-catalog__control--search {
            flex: 1 1 200px;
            min-width: 160px;
            max-width: 320px;
        }
        .tenant-catalog__control--category {
            flex: 1 1 160px;
            min-width: 140px;
            max-width: 220px;
        }
        .tenant-catalog__search {
            height: 38px;
            border: 1px solid #d8d8d8;
            border-radius: 2px;
            font-family: Poppins, sans-serif;
            font-size: 13px;
            box-shadow: none;
        }
        .tenant-catalog__search:focus {
            border-color: #999;
            outline: none;
            box-shadow: none;
        }
        .tenant-catalog__apply-btn {
            height: 38px;
            padding: 0 18px;
            border: 1px solid #111;
            background: #111;
            color: #fff;
            font-family: Poppins, sans-serif;
            font-size: 13px;
            cursor: pointer;
            border-radius: 2px;
        }
        .tenant-catalog__apply-btn:hover {
            background: #333;
            border-color: #333;
        }
        .tenant-catalog__sidebar-panel {
            position: static !important;
            right: auto !important;
            width: auto !important;
            height: auto !important;
            padding: 0 !important;
            display: block !important;
            overflow: visible !important;
        }
        .tenant-catalog__sidebar .list-group-item {
            border-radius: 0;
        }
        .tenant-catalog__toolbar {
            margin-bottom: 24px;
            align-items: center;
        }
        .tenant-catalog__toolbar-left {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            padding-top: 4px;
            padding-bottom: 4px;
        }
        .tenant-catalog__toolbar-right {
            text-align: right;
            padding-top: 4px;
            padding-bottom: 4px;
        }
        .tenant-catalog__controls-form {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: flex-end;
            gap: 12px 16px;
        }
        .tenant-catalog__control {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 4px;
            min-width: 0;
        }
        .tenant-catalog__toolbar-right .tenant-catalog__control:last-child {
            flex: 1 1 200px;
            max-width: 280px;
        }
        .tenant-catalog__toolbar-right .tenant-catalog__control:first-child {
            flex: 0 0 auto;
        }
        .tenant-catalog__select {
            display: block;
            width: 100%;
            min-width: 72px;
            height: 38px;
            padding: 8px 32px 8px 12px;
            border: 1px solid #d8d8d8;
            border-radius: 2px;
            background-color: #fff;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6' viewBox='0 0 10 6'%3E%3Cpath fill='%23333' d='M0 0l5 6 5-6z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 10px 6px;
            font-family: Poppins, sans-serif;
            font-size: 13px;
            line-height: 1.3;
            color: #333;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            cursor: pointer;
            box-sizing: border-box;
        }
        .tenant-catalog__select--sort {
            min-width: 200px;
        }
        .tenant-catalog__select--per-page {
            width: 72px;
            min-width: 72px;
        }
        .tenant-catalog__control-label {
            font-family: Poppins, sans-serif;
            font-size: 12px;
            color: #888;
            margin: 0;
            white-space: nowrap;
        }
        .tenant-catalog__control-label.visually-hidden {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            border: 0;
        }
        .tenant-catalog__results {
            font-family: Poppins, sans-serif;
            font-size: 13px;
            color: #666;
        }
        .tenant-catalog__view-btn {
            border: 1px solid #ddd;
            background: #fff;
            width: 34px;
            height: 34px;
            padding: 0;
            line-height: 32px;
            text-align: center;
            color: #333;
            cursor: pointer;
        }
        .tenant-catalog__view-btn.is-active {
            background: #111;
            color: #fff;
            border-color: #111;
        }
        .tenant-catalog__filters-toggle {
            border: 1px solid #ddd;
            background: #fff;
            padding: 6px 12px;
            font-family: Poppins, sans-serif;
            font-size: 13px;
        }
        .tenant-catalog__sidebar .list-group-item {
            border-radius: 0;
            font-family: Poppins, sans-serif;
        }
        .tenant-catalog__sidebar .list-group-item.active,
        .tenant-catalog__sidebar .list-group-item.active a {
            background: #f5f5f5;
            color: #000;
            font-weight: 600;
        }
        .tenant-catalog__sidebar .list-group-item a {
            color: #333;
            text-decoration: none;
            display: block;
        }
        .tenant-catalog__category-heading {
            font-weight: 700;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.04em;
        }
        .tenant-catalog__empty {
            padding: 24px 15px;
            font-family: Poppins, sans-serif;
        }
        .tenant-catalog__pagi {
            text-align: center;
            margin-top: 24px;
        }
        .tenant-catalog__pagi .pagination {
            margin: 0;
        }
        .catalog-products.is-list .product-collection {
            display: flex;
            flex-direction: row;
            align-items: flex-start;
            gap: 20px;
            width: 100%;
            float: none;
            clear: both;
            margin-bottom: 28px;
            text-align: left;
        }
        .catalog-products.is-list .product-image-collec {
            flex: 0 0 180px;
            width: 180px;
            max-width: 42%;
        }
        .catalog-products.is-list .product-title-collec {
            flex: 1 1 auto;
            width: auto;
            min-width: 0;
            padding-left: 0;
            padding-top: 8px;
            text-align: left;
        }
        .catalog-products.is-list .product-title-collec h5 {
            margin-top: 0;
        }
        .tenant-catalog__toolbar-right .select,
        .tenant-catalog__controls-form .select {
            display: none !important;
        }
        @media (max-width: 767px) {
            .tenant-catalog__toolbar-right {
                text-align: left;
                margin-top: 12px;
            }
            .tenant-catalog__controls-form {
                justify-content: flex-start;
                width: 100%;
            }
            .tenant-catalog__toolbar-right .tenant-catalog__control:last-child {
                flex: 1 1 100%;
                max-width: none;
            }
            .tenant-catalog__select--sort {
                min-width: 0;
                width: 100%;
            }
            .catalog-products.is-list .product-image-collec {
                flex: 0 0 120px;
                width: 120px;
            }
            .tenant-catalog__sidebar {
                display: none;
                margin-bottom: 16px;
            }
            .tenant-catalog__sidebar.is-open {
                display: block;
            }
            .tenant-catalog__filters-fields {
                flex-direction: column;
                align-items: stretch;
            }
            .tenant-catalog__control--search,
            .tenant-catalog__control--category {
                max-width: none;
                flex: 1 1 auto;
            }
        }
    </style>
    @stack('head')
</head>
<body class="tenant-storefront {{ $bodyClass ?? '' }}">
