
<div class="cart-left-image">
    @foreach($product->media->image as $item)
        <img class="img-fluid" src="{{ getFile(optional($product->media)->image_driver, $item) }}" alt="">
        @break
    @endforeach
</div>
<div class="cart-left-content">
    <div class="product-details p-0">
        <div class="product-title">
            <h4 class="productTitle lh-sm mb-3">@lang($product->title)</h4>
            <div class="prodcut-prize" id="specificVariantData">
                <span class="productVariantPrice">{{ basicControl()->currency_symbol . $product->price }}</span>
                <span class="productVariantComparePrice">{{ basicControl()->currency_symbol . $product->compare_price }}</span>
                <h5><span class="productVariantQty">0</span></h5>
            </div>
            <form action="{{ route('cart.store') }}" method="POST" enctype="multipart/form-data" class="addToCart">
                @csrf
                @foreach ($allVariants as $variantType => $variantValues)
                    <div class="{{ strtolower($variantType) }}-box mb-0">
                        <h4 class="pt-2">{{ strtolower($variantType) }}</h4>
                        @foreach ($variantValues as $index => $value)
                            @if($variantType == 'Color')
                                <input class="color-{{ $value }} form-check-input variant-check-value radioInput" type="radio"
                                       name="{{$variantType}}"
                                       id="exampleRadio{{ $index + 1 }}" value="{{ $value }}"
                                       {{ $index == 0 ? 'checked' : '' }}
                                       style="background-color: {{ $value }}; border: 2px solid #f00;"/>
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

                <div class="count-box d-flex flex-wrap gap-2">
                    <div class="count d-flex">
                        <button type="button" class="quickCartDecrement"><i class="fa-solid fa-minus"></i></button>
                        <input type="text" class="form-control product_qty text-center" id="quickCartCountInput" name="quantity"
                               value="1">
                        <button type="button" class="quickCartIncrement"><i class="fa-solid fa-plus"></i></button>
                    </div>
                    <div class="cart-btn">
                        <button class="addToCart"><i class="fa-solid fa-cart-shopping"></i>add to cart</button>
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
        $(".quickCartIncrement").on("click", function () {
            count++;
            updateInputValue();
        });
        // Decrement button click
        $(".quickCartDecrement").on("click", function () {
            if (count > 1) {
                count--;
                updateInputValue();
            }
        });
        // Function to update input value
        function updateInputValue() {
            $("#quickCartCountInput").val(count);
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
        // Notiflix.Block.dots('#specificVariantData');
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
                // Notiflix.Block.remove('#specificVariantData');
                $('#selectedVariants').val(JSON.stringify(response.variants));
                $('.productVariantPrice').text('{{ basicControl()->currency_symbol }}' + response.price);
                $('.productVariantComparePrice').text('{{ basicControl()->currency_symbol }}' + response.compare_price);
                if (response.qty === 0){
                    $('.productVariantQty').text('Out of Stock');
                }else{
                    $('.productVariantQty').text(response.qty + ' qty available in stock');
                }
            }
        });
    }
</script>
