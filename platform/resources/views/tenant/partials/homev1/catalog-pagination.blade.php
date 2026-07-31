@if($products->hasPages())
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        @include('tenant.partials.homev1.pagination', ['paginator' => $products])
    </div>
@endif
