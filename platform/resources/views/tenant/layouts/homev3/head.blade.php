<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? data_get($tenant, 'data.seo.home.title', $tenant->name . ' - Цветочный магазин') }}</title>
    <meta name="description" content="{{ $metaDescription ?? data_get($tenant, 'data.seo.home.description', 'Свежие цветы и букеты с доставкой по городу') }}">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="icon" href="/img/favicon.png" type="image/x-icon"/>
    <link rel="stylesheet" type="text/css" href="/css/style-homev3.css">
    <link rel="stylesheet" type="text/css" href="/css/style-res-v3.css">
    <link rel="stylesheet" type="text/css" href="/css/style-fix-nav.css">
    <link rel="stylesheet" type="text/css" href="/css/style-form-search-mobile.css">
    <link rel="stylesheet" type="text/css" href="/slick/slick.css">
    <link rel="stylesheet" type="text/css" href="/slick/slick-theme.css">
    <link href="https://fonts.googleapis.com/css?family=Abril+Fatface" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.0.13/css/all.css">
    <style>
        body { font-family: "Poppins", Arial, sans-serif; }
        p {
            font-family: "Poppins", Arial, sans-serif;
            font-weight: 400;
            font-size: 16px;
            color: #000;
            padding: 0 90px 20px 0;
            margin: 0;
            line-height: 1.65;
        }
        header .icon-menu::before {
            content: attr(data-cart-count);
        }
        header .icon-menu[data-cart-count="0"]::before {
            display: none;
        }
        #header-v3 .tenant-header-v3__row {
            position: relative;
        }
        #header-v3 .tenant-header-brand--center {
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            z-index: 2;
            max-width: min(42vw, 320px);
            text-align: center;
            pointer-events: none;
            width: auto;
            float: none;
        }
        #header-v3 .tenant-header-brand__link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            max-width: 100%;
            pointer-events: auto;
            text-decoration: none;
            color: inherit;
        }
        #header-v3 .tenant-header-brand__logo {
            display: block;
            max-width: 100%;
            max-height: 72px;
            width: auto;
            height: auto;
            object-fit: contain;
        }
        #header-v3 .tenant-header-brand__name {
            display: inline-flex;
            align-items: center;
            min-height: 72px;
            max-width: 320px;
            font-family: "Abril Fatface", serif;
            font-size: 26px;
            line-height: 1.1;
            color: #000;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .cart-add-inline { display: inline; margin: 0; padding: 0; }
        .cart-add-inline button {
            border: 0;
            background: transparent;
            padding: 0;
            color: inherit;
            cursor: pointer;
        }
        .category .tab-content {
            width: 100%;
            clear: both;
        }
        .category .tab-pane.active {
            display: block;
        }
        .category .product-icon-category .cart-add-inline button {
            font-size: inherit;
            line-height: inherit;
        }
        .logo-footer .logo-bot {
            font-family: "Abril Fatface", serif;
            font-size: 28px;
            color: #222;
            text-decoration: none;
        }
        .tenant-alert { border: 1px solid #cdebd5; background: #f2fff5; border-radius: 10px; padding: 10px 12px; margin-bottom: 16px; }
        .tenant-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            background: #e91e63;
            border: 1px solid #e91e63;
            color: #fff;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            padding: 10px 18px;
        }
        .tenant-btn:hover { color: #fff; background: #d41458; border-color: #d41458; text-decoration: none; }
        .tenant-btn-secondary { background: #fff; color: #333; border-color: #e0ced9; }
        .tenant-btn-secondary:hover { background: #f6f0f4; color: #111; border-color: #d9c3d1; }
        .tenant-btn-footer { margin-top: 12px; }
        .page-title-band { background: linear-gradient(180deg, #fff 0%, #f7f1f5 100%); border-bottom: 1px solid #e9dce6; padding: 24px 0; margin-bottom: 28px; }
        .page-title-band h1 { margin: 0 0 4px; font-size: 38px; }
        .page-title-band p { margin: 0; color: #333; padding: 0; font-size: 16px; }
        .tenant-page-content { background: #fff; border: 1px solid #ebdce7; border-radius: 14px; padding: 24px; white-space: pre-line; font-weight: 400; font-size: 16px; line-height: 1.65; color: #000; margin-bottom: 34px; }
        .cart-page-section { margin-bottom: 36px; }
        .cart-grid { display: grid; grid-template-columns: 1fr 320px; gap: 20px; }
        .cart-list { display: grid; gap: 14px; }
        .cart-item { background: #fff; border: 1px solid #ebdce7; border-radius: 12px; display: grid; grid-template-columns: 120px 1fr auto; gap: 14px; padding: 12px; align-items: center; }
        .cart-item-image img { width: 100%; height: 110px; object-fit: cover; border-radius: 8px; background: #f1ecef; }
        .cart-item-content h4 { margin: 0 0 8px; font-size: 16px; }
        .cart-item-price { margin: 0 0 8px; font-weight: 600; color: #444; padding: 0; }
        .cart-actions-inline { display: flex; align-items: center; gap: 8px; margin-bottom: 8px; flex-wrap: wrap; }
        .cart-actions-inline label { margin: 0; font-size: 13px; color: #666; }
        .cart-actions-inline .form-control { width: 90px; height: 36px; border-radius: 8px; border-color: #e2d5de; }
        .tenant-link-btn { border: 0; padding: 0; background: transparent; color: #a64d6f; text-decoration: underline; font-size: 13px; }
        .cart-item-total { font-size: 20px; font-weight: 700; color: #e91e63; white-space: nowrap; }
        .cart-summary { background: #fff; border: 1px solid #ebdce7; border-radius: 12px; padding: 18px; height: fit-content; position: sticky; top: 16px; }
        .cart-summary h3 { margin: 0 0 12px; font-size: 24px; }
        .cart-summary-row { display: flex; justify-content: space-between; margin-bottom: 8px; }
        .cart-summary-total { border-top: 1px solid #ebdce7; padding-top: 10px; margin-top: 10px; font-size: 18px; }
        .cart-summary-note { color: #666; font-size: 13px; margin: 12px 0 16px; padding: 0; }
        .cart-empty { background: #fff; border: 1px solid #ebdce7; border-radius: 14px; text-align: center; padding: 32px 20px; }
        .cart-empty p { padding: 0; }
        @media (max-width: 991px) {
            p { padding-right: 0; }
            .cart-grid { grid-template-columns: 1fr; }
            .cart-summary { position: static; }
            #header-v3 .tenant-header-brand--center {
                max-width: calc(100% - 140px);
            }
            #header-v3 .tenant-header-brand__name {
                min-height: 48px;
                max-width: 100%;
                font-size: 20px;
            }
            #header-v3 .tenant-header-brand__logo {
                max-height: 48px;
            }
            .category .menu-category {
                padding-left: 0;
                padding-top: 24px;
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                gap: 8px 16px;
                margin-bottom: 28px;
            }
            .category .menu-category li {
                padding-right: 0;
                float: none;
            }
            .slide2 .carousel-caption {
                left: 8%;
                right: 8%;
                text-align: center;
                padding-bottom: 24px;
            }
            .slide2 .carousel-caption h1 {
                font-size: 34px;
                padding-bottom: 8px;
            }
            .slide2 .carousel-caption h2 {
                font-size: 16px;
                padding-bottom: 16px;
            }
        }
        @media (max-width: 575px) {
            .cart-item { grid-template-columns: 1fr; }
            .cart-item-image img { height: auto; max-height: 220px; }
            #header-v3 .tenant-header-brand--center {
                max-width: calc(100% - 110px);
            }
            #header-v3 .tenant-header-brand__name {
                min-height: 40px;
                font-size: 17px;
            }
            #header-v3 .tenant-header-brand__logo {
                max-height: 40px;
            }
            header .icon-menu {
                padding-top: 10px;
            }
            .category h1 {
                font-size: 32px;
                margin-bottom: 8px;
            }
            .category .menu-category {
                padding-top: 16px;
                gap: 6px 12px;
            }
            .category .menu-category li a {
                font-size: 15px;
            }
            .slide2 .carousel-caption h1 {
                font-size: 26px;
            }
            .slide2 .carousel-caption h2 {
                font-size: 13px;
                padding-bottom: 10px;
            }
            .slide2 .carousel-caption a {
                font-size: 14px;
                padding: 8px 24px;
            }
            .category .product-category.col-xs-6 {
                width: 100%;
                float: none;
            }
        }
    </style>
    @stack('head')
</head>
<body>
