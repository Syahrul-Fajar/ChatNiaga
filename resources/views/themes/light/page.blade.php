@extends($theme . 'layouts.app')
@section('title',@$slug)
@section('content')
    {!!  $sectionsData !!}
@endsection

@push('script')
    <script>
        @if(request()->routeIs('page', '/'))
            //quick product cart view
            $(document).on('click', '.quickCart', function () {
                $('#quick_product_cart_view').empty();
                Notiflix.Block.dots('#quick_product_cart_view');
                let product_id = $(this).data('product-id');

                $.ajax({
                    url: "{{ route('product.quick.cart.view') }}",
                    method: 'GET',
                    data: {
                        product_id: product_id,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function (response) {
                        $('#quick_product_cart_view').html(response);
                    }
                });
            });

        @endif
    </script>
@endpush

