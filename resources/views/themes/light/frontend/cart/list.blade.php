@extends($theme . 'layouts.app')
@section('title',trans('Cart List'))
@section('content')
    <section class="cart-page">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="cart-left-container">
                        <div class="cart-left-title">
                            <h4>@lang('Your Cart')</h4>
                            <p>{{ count($cartItems) }}@lang(  ' Items')</p>
                        </div>
                        <div class="cart-left-container-inner">
                            @forelse($cartItems as $item)
                                <div class="cart-single cart-single-1">
                                    <div class="cart-left-image">
                                        <img src="{{ $item->attributes->image }}" alt="">
                                    </div>
                                    <div class="cart-left-content">
                                        <div class="title">
                                            <h4>@lang($item->name)</h4>
                                            <a href="javascript:void(0)" class="remove-item" data-item-id="{{ $item->id }}"><i class="fa-light fa-trash"></i></a>
                                        </div>
                                        <div class="cart-left-info">
                                            <span>@lang('Price : ')</span><span class="itemPrice" data-price="{{ $item->price }}">{{ currencyPosition($item->price) }}</span>
                                        </div>
                                        <div class="cart-left-info">
                                            @if($item->attributes->variants == null)
                                                <span>@lang('N/A')</span>
                                            @else
                                                @foreach($item->attributes->variants as $key => $value)
                                                    @if($value !== null)
                                                        <span>{{ ucfirst($key) . ' : ' . ucfirst($value) }}</span>
                                                    @endif
                                                @endforeach
                                            @endif
                                        </div>
                                        <div class="cart-left-count">
                                            <div class="product_quantity d-flex" data-item_id="{{$item->id}}">
                                                <button type="button" class="minus btn btn-sm border decrement"><i aria-hidden="true" class="fal fa-minus"></i></button>
                                                <input class="border text-center countInput" name="quantity" type="number" readonly="readonly" value="{{ $item->quantity }}">
                                                <button type="button" class="plus btn btn-sm border increment"><i aria-hidden="true" class="fal fa-plus"></i></button>
                                            </div>
                                            <a href="javascript:void(0);" class="cart-count-number">{{ currencyPosition($item->price * $item->quantity) }}</a>
                                        </div>
                                    </div>
                                </div>
                            @empty
                            @endforelse
                        </div>
                        <div class="cart-cupon">
                            <div>
                            </div>
                            <a href="javascript:void(0);" class="update-cart btn-1 clearAllCartItem">@lang('Clear Cart') <span></span></a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="cart-right-container">
                        <div class="cart-right-title">
                            <h5>@lang('Total')</h5>
                            <h5 class="cartTotalPrice">{{ currencyPosition(Cart::getTotal()) }}</h5>
                        </div>
                        <p>@lang('Shipping options will be updated during checkout portion')</p>
                        <div class="cart-right-filter-btn">
                            <a href="{{ route('checkout') }}" class="btn-1 checkOutBtn">@lang('Proceed To Checkout') <span></span></a>
                            <a href="{{ route('products') }}" class="shopping">@lang('Continue Shopping')</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('script')
    <script>
        var currencySymbol = {!! json_encode($basic->currency_symbol) !!};

        $(document).ready(function () {
            let content = @json(Cart::getContent());
            renderCartItem(content);

            //clear all cart item
            $(document).on('click','.clearAllCartItem', function () {
                $.ajax({
                    url: "{{ route('cart.clear') }}",
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                    },
                    success: function (response) {
                        window.location.href = "{{ route('products') }}";
                        Notiflix.Notify.success(response.message);
                    }
                });
            });

        });

        $(document).on('click', '.checkOutBtn', function (){
            let content = @json(Cart::getContent());
            let contentArray = Object.values(content);
            let ids = contentArray.map(item => item.id);
            let num_of_items = contentArray.length;
            let price = "{{ Cart::getTotal() }}";
            let contents = contentArray.map(item => ({
                id: item.id,
                quantity: item.quantity,
                item_price: item.price
            }));
            fbq('track', 'InitiateCheckout', {
                contents: contents,
                content_ids: [ids],
                content_type: 'product',
                value: price,
                num_items: num_of_items,
                currency: @json(basicControl()->base_currency)
            });
        })

        // Increment button click
        $(document).on('click', '.increment', function () {
            let inputField = $(this).closest('.product_quantity').find('.countInput');
            let currentQuantity = parseInt(inputField.val());
            let newQuantity = currentQuantity + 1;
            inputField.val(newQuantity);

            let itemId = $(this).closest('.product_quantity').data('item_id');
            let price = parseFloat($(this).closest('.cart-left-content').find('.itemPrice').data('price'));
            let total = newQuantity * price;
            let formattedTotal = currencyPosition(total);

            $(this).closest('.cart-left-content').find('.cart-count-number').text(formattedTotal);
            updateTotalAndSession(itemId, newQuantity);
        });


        // Decrement button click
        $(document).on('click','.decrement', function () {
            let inputField = $(this).closest('.product_quantity').find('.countInput');
            if (inputField.val() > 0) {
                inputField.val(parseInt(inputField.val()) - 1);

                let itemId = $(this).closest('.product_quantity').data('item_id');
                let quantity = inputField.val();
                let price = parseFloat($(this).closest('.cart-left-content').find('.itemPrice').data('price'));
                let total = quantity * price;
                let formattedTotal = currencyPosition(total);

                $(this).closest('.cart-left-content').find('.cart-count-number').text(formattedTotal);
                updateTotalAndSession(itemId, quantity);
            }
            if (parseInt(inputField.val()) === 0) {
                let itemId = $(this).closest('.product_quantity').data('item_id');
                $.ajax({
                    url: "{{ route('cart.remove') }}",
                    type: 'POST',
                    data: {
                        itemId: itemId,
                        _token: '{{ csrf_token() }}',
                    },
                    success: function (response) {
                        renderCartItem(response.totalCartItem);
                        let cartTotalQty = response.totalQuantity;
                        if (cartTotalQty === 0){
                            window.location.href = "{{ route('products') }}";
                        }
                    }
                });
                $(this).closest('.cart-single').remove();
            }
        });


        // Function to update total price and session data
        function updateTotalAndSession(itemId, quantity) {
            $.ajax({
                url: "{{ route('cart.update') }}",
                type: 'POST',
                data: {
                    item_id: itemId,
                    new_quantity: quantity,
                    _token: '{{ csrf_token() }}',
                },
                success: function (response) {
                    $('.cartNumber').text(response.totalQuantity);
                    $('.cartSubTotal').text(currencyPosition(response.totalPrice));
                    $('.cartTotalPrice').text(currencyPosition(response.totalPrice));
                    renderCartItem(response.totalCartItem);

                    $('#subtotalAmount').text(currencyPosition(response.totalPrice));
                }
            });
        }
    </script>
@endpush

