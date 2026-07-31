@php($waNumber = preg_replace('/\D+/', '', (string) data_get($tenant, 'data.contacts.whatsapp', $tenant->phone)))

@php($tenantEmail = data_get($tenant, 'data.contacts.email', $tenant->phone . '@example.com'))



<footer class="tenant-footer-compact">

<div class="container">

    <div class="row tenant-footer-compact__grid">

        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 tenant-footer-compact__col">

            <h3>{{ __('storefront.footer.about_service') }}</h3>

            <ul class="tenant-footer-compact__links">

                <li><a href="{{ route('tenant.contact') }}">{{ __('storefront.nav.contact') }}</a></li>

                <li><a href="{{ route('tenant.delivery') }}">{{ __('storefront.nav.delivery') }}</a></li>

                <li><a href="{{ route('tenant.payment') }}">{{ __('storefront.nav.payment') }}</a></li>

                <li><a href="{{ route('tenant.cart.index') }}">{{ __('storefront.nav.cart') }}</a></li>

            </ul>

        </div>

        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 tenant-footer-compact__col">

            <h3>{{ __('storefront.footer.info') }}</h3>

            <ul class="tenant-footer-compact__links">

                <li><a href="{{ route('tenant.home') }}">{{ __('storefront.nav.home') }}</a></li>

                <li><a href="{{ route('tenant.home') }}#showcase-2">{{ __('storefront.catalog.title') }}</a></li>

                <li><a href="{{ route('tenant.contact') }}">{{ __('storefront.nav.contact_us') }}</a></li>

                <li><a href="{{ route('tenant.delivery') }}">{{ __('storefront.nav.delivery_terms') }}</a></li>

            </ul>

        </div>

        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 tenant-footer-compact__col">

            <h3>{{ __('storefront.footer.contact_block') }}</h3>

            <ul class="tenant-footer-compact__links tenant-footer-compact__contact">

                <li><a href="tel:{{ $tenant->phone }}">{{ $tenant->phone }}</a></li>

                <li><a href="mailto:{{ $tenantEmail }}">{{ $tenantEmail }}</a></li>

                @if($waNumber)

                    <li><a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener">WhatsApp</a></li>

                @endif

            </ul>

        </div>

    </div>

</div>

<div class="footer-logo tenant-footer-compact__bar">

    <div class="container">

        <div class="row footer-row">

            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">

                <a href="{{ route('tenant.home') }}" class="tenant-shop-name tenant-shop-name--footer">{{ $tenant->name }}</a>

            </div>

            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 cop">

                <span>{{ __('storefront.footer.copyright') }}</span><i class="far fa-copyright"></i><span>{{ date('Y') }} {{ $tenant->name }}</span>

            </div>

            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">

                <span id="gmail-footer"><a href="mailto:{{ $tenantEmail }}">E: {{ $tenantEmail }}</a></span>

            </div>

        </div>

    </div>

</div>

<div class="hidden-lg hidden-md back-to-top fade"><i class="fas fa-caret-up"></i></div>

<div class="BG-menu"></div>

</footer>



@include('tenant.partials.homev1.whatsapp-float')



<script src="/js/jquery.min_af.js"></script>

<script src="/js/bootstrap.min_0028.js"></script>

<script src="/js/function-homev1.js"></script>

<script src="/js/function-sidebar.js"></script>

<script src="/js/tenant-header-boutique.js"></script>

<script src="/js/function-back-top.js"></script>

<script src="/js/function-select-custom.js"></script>

<script src="/js/function-search-v2.js"></script>

<script type="text/javascript" src="/scrolling/TweenMax.min.js"></script>

<script src="/scrolling/jquery.superscrollorama.js"></script>

<script src="/js/function-scroll.js"></script>

@stack('scripts')

</body>

</html>

