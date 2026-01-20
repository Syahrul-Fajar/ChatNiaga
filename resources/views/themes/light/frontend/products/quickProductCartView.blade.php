
<div class="cart-left-image w-50">
    @foreach($product->media->image as $item)
        <img src="{{ getFile(optional($product->media)->image_driver, $item) }}" alt="">
        @break
    @endforeach
</div>
<div class="cart-left-content">
    <div class="product-details p-0">
        <div class="product-title">
            <h4 class="productTitle lh-sm mb-3">@lang($product->title)</h4>
            <div class="prodcut-prize" id="specificVariantData">
                <span class="productVariantPrice">{{ currencyPosition($product->price) }}</span>
                <span class="productVariantComparePrice">{{ currencyPosition($product->compare_price) }}</span>
                <h5><span class="productVariantQty">0</span></h5>
            </div>
            <form action="{{ route('cart.store') }}" method="POST" enctype="multipart/form-data" class="addToCart">
                @csrf
                @foreach ($allVariants as $variantType => $variantValues)
                    <div class="{{ strtolower($variantType) }}-box mb-0">
                        <h4 class="pt-2">{{ ucfirst($variantType) }}</h4>
                        @foreach ($variantValues as $index => $value)
                            @if($variantType == 'Color')
                                <input class="color-{{ $value }} form-check-input variant-check-value radioInput" type="radio" title="{{ $value }}"
                                       name="{{$variantType}}"
                                       id="exampleRadio{{ $index + 1 }}" value="{{ $value }}"
                                       {{ $index == 0 ? 'checked' : '' }}
                                       style="background-color: {{ $value }}; border: 2px solid #d3cccc;"/>
                            @else
                                <input type="radio" class="btn-check form-check-input variant-check-value"
                                       name="{{ $variantType}}" id="{{ $variantType.$index }}"
                                       value="{{ $value }}" autocomplete="off"
                                    {{ $index == 0 ? 'checked' : '' }}
                                />
                                <label class="Variants {{ $index == 0 ? 'selectedClass' : '' }}" data-class="{{ $variantType }}" for="{{ $variantType.$index }}"> {{ ucfirst($value) }}</label>
                            @endif
                        @endforeach
                    </div>
                @endforeach

                <div class="count-box">
                    <div class="count d-flex">
                        <button type="button" class="decrement"><i class="fa-solid fa-minus"></i></button>
                        <input type="text" class="form-control product_qty text-center" id="countInput" name="quantity"
                               value="1">
                        <button type="button" class="increment"><i class="fa-solid fa-plus"></i></button>
                    </div>
                    <div class="cart-btn">
                        <button class="addToCart"
                                data-product_id="{{ $product->id }}"
                                data-name="{{ $product->title }}"
                                data-price="{{ $product->price }}"
                                data-categoryname="{{ optional($product->category)->name }}">@lang('add to cart')</button>
                    </div>
                </div>
                <input type="hidden" value="{{ $product->id }}" name="id">
                <input type="hidden" value="{{ $product->title }}" name="name">
                <input type="hidden" value="{{ $product->media->image[0]}}" name="image">
                <input type="hidden" value="{{ $product->media->image_driver}}" name="driver">
                <input type="hidden" value="{{ $product->price }}" name="price">
                <input type="hidden" value="" name="variants" id="selectedVariants">
            </form>
        </div>
    </div>
</div>


<script>
    $(document).ready(function () {

        $('.Variants').on('click',function (){
            let variantClass =  $(this).data('class');
            let activeClass = variantClass + 'Active';
            $('.'+activeClass).not(this).removeClass(activeClass).removeAttr('style');
            // Toggle the activeClass on the clicked element
            $(this).addClass(activeClass);
            $('.'+activeClass).css({
                'background-color': '#f76b6a',
                'color':'white'
            });
        })
        $('input[type=radio]').click(function(){
            $(this).siblings('label').addClass('selectedClass');
            $(this).siblings('label').not(this).siblings('label').removeClass('selectedClass');
        });


        var count = 1;
        // Increment button click
        $(".increment").on("click", function () {
            count++;
            updateInputValue();
        });
        // Decrement button click
        $(".decrement").on("click", function () {
            if (count > 1) {
                count--;
                updateInputValue();
            }
        });
        // Function to update input value
        function updateInputValue() {
            $("#countInput").val(count);
        }




        if ($('.variant-check-value:checked').length > 0) {
            getSpecificProductByVariants();
        }

        $('.variant-check-value').on('change', function() {
            getSpecificProductByVariants();
        });


    });

    // Function to get specific product details by variants
    function getSpecificProductByVariants() {
        Notiflix.Block.circle('#quick_product_cart_view');
        var selectedValues = {};

        $('.variant-check-value:checked').each(function() {
            let name = $(this).attr("name");
            let value = $(this).val();
            selectedValues[name] = value;
        });

        var productId = "{{ $product->id }}";
        var csrfToken = "{{ csrf_token() }}";
        $.ajax({
            type: 'POST',
            url: "{{ route('product.find') }}",
            data: {
                id: productId,
                variants: selectedValues,
                _token: csrfToken
            },
            success: function(response) {
                $('#selectedVariants').val(JSON.stringify(response.variants));
                $('.productVariantPrice').text(currencyPosition(response.price));
                $('.productVariantComparePrice').text(currencyPosition(response.compare_price));
                if (response.qty === 0){
                    $('.productVariantQty').text('Out of Stock');
                }else{
                    $('.productVariantQty').text(response.qty + ' qty available in stock');
                }
                Notiflix.Block.remove('#quick_product_cart_view');
            }
        });
    }
</script>
