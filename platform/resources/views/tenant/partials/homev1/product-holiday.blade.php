<div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 product-holiday">
    <div class="product-image-holiday">
        @if($hot ?? false)
            <figure class="hot"><a href="#"><img src="{{ $product->display_image_url }}" class="img-responsive" alt="{{ $product->name }}"></a></figure>
        @elseif($sale ?? false)
            <figure class="sale"><a href="#"><img src="{{ $product->display_image_url }}" class="img-responsive" alt="{{ $product->name }}"></a></figure>
        @else
            <a href="#"><img src="{{ $product->display_image_url }}" class="img-responsive" alt="{{ $product->name }}"></a>
        @endif
        <div class="product-icon-holiday">
            <a href="{{ $product->display_image_url }}" target="_blank" rel="noopener"><i class="far fa-eye"></i></a>
            <form method="post" action="{{ route('tenant.cart.add') }}" class="cart-add-inline">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" title="В корзину"><i class="fas fa-shopping-basket"></i></button>
            </form>
            <a href="#"><i class="far fa-heart"></i></a>
        </div>
    </div>
    <div class="product-title-holiday">
        <h5><a href="#">{{ $product->name }}</a></h5>
        <div class="star"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
        <div class="prince">{{ number_format((float) $product->price, 0, '.', ' ') }} ₸</div>
    </div>
</div>
