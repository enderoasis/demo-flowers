@php($waNumber = preg_replace('/\D+/', '', (string) data_get($tenant, 'data.contacts.whatsapp', $tenant->phone)))

<div class="info-footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                    <h3>{{ $tenant->name }}</h3>
                    <ul>
                        <li><i class="fas fa-long-arrow-alt-right"></i> Доставка цветов по городу {{ $tenant->city }}</li>
                        <li><i class="fas fa-long-arrow-alt-right"></i> <a href="tel:{{ $tenant->phone }}">{{ $tenant->phone }}</a></li>
                        @if(data_get($tenant, 'data.contacts.working_hours'))
                            <li><i class="fas fa-long-arrow-alt-right"></i> {{ data_get($tenant, 'data.contacts.working_hours') }}</li>
                        @endif
                    </ul>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                    <h3>Разделы</h3>
                    <ul>
                        <li><i class="fas fa-long-arrow-alt-right"></i><a href="{{ route('tenant.home') }}">Главная</a></li>
                        <li><i class="fas fa-long-arrow-alt-right"></i><a href="{{ route('tenant.about') }}">О нас</a></li>
                        <li><i class="fas fa-long-arrow-alt-right"></i><a href="{{ route('tenant.delivery') }}">Доставка</a></li>
                        <li><i class="fas fa-long-arrow-alt-right"></i><a href="{{ route('tenant.contact') }}">Контакты</a></li>
                        <li><i class="fas fa-long-arrow-alt-right"></i><a href="{{ route('tenant.cart.index') }}">Корзина</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                    <h3>Почему мы</h3>
                    <ul>
                        <li><i class="fas fa-long-arrow-alt-right"></i> Свежие цветы каждый день</li>
                        <li><i class="fas fa-long-arrow-alt-right"></i> Быстрая доставка по городу</li>
                        <li><i class="fas fa-long-arrow-alt-right"></i> Оплата удобным способом</li>
                        <li><i class="fas fa-long-arrow-alt-right"></i> Поддержка в WhatsApp</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 social">
                <p>СВЯЖИТЕСЬ С НАМИ:</p>
                @if($waNumber)
                    <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener" id="link-insta"></a>
                @endif
                <h1>Консультация</h1>
                <h2>Напишите нам в WhatsApp — поможем подобрать букет и оформить доставку.</h2>
                @if($waNumber)
                    <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener" class="tenant-btn tenant-btn-footer">WhatsApp</a>
                @endif
            </div>
        </div>
    </div>
</div>

<footer>
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 logo-footer">
                <a href="{{ route('tenant.home') }}" class="logo-bot">{{ $tenant->name }}</a>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 copy">
                <span>Copyright</span><i class="far fa-copyright"></i><span class="engo">{{ date('Y') }} {{ $tenant->name }}</span>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 gmail-footer">
                <span id="gmail-footer"><a href="tel:{{ $tenant->phone }}">{{ $tenant->phone }}</a></span>
            </div>
        </div>
    </div>
    <div class="hidden-lg hidden-md back-to-top fade"><i class="fas fa-caret-up"></i></div>
    <div class="BG-menu"></div>
</footer>

<script src="/js/jquery.min_af.js"></script>
<script src="/js/bootstrap.min_0028.js"></script>
<script src="/js/funtion-header-v3.js"></script>
<script src="/js/function-search-v2.js"></script>
<script src="/js/function-back-top.js"></script>
@stack('scripts')
</body>
</html>
