@php
    $waNumber = preg_replace('/\D+/', '', (string) data_get($tenant, 'data.contacts.whatsapp', $tenant->phone));
    $waText = urlencode(__('storefront.whatsapp.prefill', ['name' => $tenant->name]));
@endphp
@if($waNumber !== '')
<div class="siter-whatsapp" aria-label="WhatsApp">
    <a class="siter-whatsapp__wrapper" target="_blank" rel="noopener noreferrer"
       href="https://api.whatsapp.com/send?phone={{ $waNumber }}&text={{ $waText }}">
        <span class="siter-whatsapp__waves">
            <span class="siter-whatsapp__wave siter-whatsapp__wave_1"></span>
            <span class="siter-whatsapp__wave siter-whatsapp__wave_2"></span>
        </span>
        <img class="siter-whatsapp__icon" src="/img/whatsapp_logo.svg" alt="WhatsApp">
    </a>
</div>
@endif
