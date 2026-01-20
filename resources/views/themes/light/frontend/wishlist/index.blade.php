@extends($theme . 'layouts.app')
@section('title',trans('Wishlist'))
@section('content')
    <section class="wishlist-section">
        <div class="container">
            <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 table-column">
                    <div class="mk_table-outer">
                        <table class="mk_cart-table">
                            <thead class="cart-header">
                                <tr>
                                    <th>&nbsp;</th>
                                    <th class="prod-column">@lang('Product')</th>
                                    <th>&nbsp;</th>
                                    <th>&nbsp;</th>
                                    <th class="price">@lang('Price')</th>
                                    <th>@lang('added-date')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($wishlists as $wishlist)
                                    <tr class="table-row-1 cart-single cart-single-1">
                                        <td colspan="4" class="prod-column">
                                            <div class="column-box">
                                                <div class="remove-btn removeWishlist" data-route="{{ route('wishlist.destroy', $wishlist->id) }}">
                                                    <i class="fa-light fa-trash-can"></i>
                                                </div>
                                                <div class="prod-thumb">
                                                    @foreach(collect(optional(optional($wishlist->getProduct)->media)->image) as $img)
                                                        <img src="{{ getFile(optional(optional($wishlist->getProduct)->media)->image_driver, $img) }}" alt="">
                                                        @break
                                                    @endforeach
                                                </div>
                                                <div class="prod-title">
                                                    <a href="{{ route('productDetailsView', ['vendor' => optional(optional($wishlist->getProduct)->vendor)->username, 'slug' => optional($wishlist->getProduct)->slug]) }}">
                                                        @lang(Illuminate\Support\Str::limit(optional($wishlist->getProduct)->title, 80))
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="price">{{ currencyPosition(optional($wishlist->getProduct)->price) }}</td>
                                        <td class="sub-total">{{ dateTime($wishlist->created_at) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="col-lg-12">
                            <div class="paigination">
                                <ul>
                                    {{ $wishlists->appends($_GET)->links($theme.'partials.pagination') }}
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
@endsection

@push('script')
    <script>
        let wishlistCount = '{{ count($wishlists) }}';
        if (wishlistCount == 0){
            window.location.href = '{{ route('products') }}';
        }

        $(document).on('click', '.removeWishlist', function () {
            let route = $(this).data('route');
            let reload = '{{ route('wish.list') }}';

            $.ajax({
                url: route,
                type: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function (response) {
                    Notiflix.Notify.success(response.message);
                    window.location.href = reload;
                }
            });
        })
    </script>
@endpush

