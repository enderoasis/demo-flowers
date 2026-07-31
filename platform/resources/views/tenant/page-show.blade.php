@include('tenant.layouts.homev1.head', ['title' => $title . ' - ' . $tenant->name])
@include('tenant.layouts.homev1.header')

@include('tenant.page')

@include('tenant.layouts.homev1.footer')
