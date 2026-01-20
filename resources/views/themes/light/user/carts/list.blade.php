@extends($theme.'layouts.user')
@section('title',trans('CartItem'))
@section('content')

    <div class="container-fluid">
        <div class="main row">
            <div class="col-12">
                <div class="dashboard-heading">
                    <h4 class="mb-0">@lang("Cart List")</h4>
                </div>
                <table class="table table-hover nowrap w-100" id="cartsTables">
                    <thead>
                    <tr>
                        <th>@lang("SL")</th>
                        <th>@lang("Product Name")</th>
                        <th>@lang("Product Price")</th>
                        <th>@lang("Qty")</th>
                        <th>@lang("Action")</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($cartItem as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="d-flex">
                                    @foreach($item->products->media->image as $img)
                                        <img class="product_image" src="{{ getFile(optional($item->products->media)->image_driver, $img) }}" alt=""/>
                                        @break
                                    @endforeach
                                    <p class="ms-2 my-auto">{{ $item->products->title }}</p>
                                </div>

                            </td>
                            <td>{{ $item->products->price ?? 0 }}</td>
                            <td>{{ $item->product_qty ?? 0 }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a class="text-primary" href="#">
                                        <i class="fa fa-edit p-1"></i>
                                    </a>
                                    <a class="deleteBtn text-danger" href="javascript:void(0)" data-route="{{ route('user.carts.destroy', $item->id) }}" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                        <i class="fas fa-trash-alt p-1"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="text-center py-3" colspan="6">@lang('No data found')</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>


    <!-- Delete Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" data-bs-backdrop="static"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="deleteModalLabel"><i
                            class="bi bi-check2-square"></i> @lang("Confirmation")</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="" method="post" class="setRoute">
                    @csrf
                    @method("delete")
                    <div class="modal-body">
                        <p>@lang("Do you want to delete") `<span class="page-name"></span>` @lang("Cart Item?") </p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-white" data-bs-dismiss="modal">@lang('Close')</button>
                        <button type="submit" class="btn btn-primary">@lang('Confirm')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End Delete Modal -->

@endsection

@push('style')

@endpush

@push('css-lib')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
@endpush

@push('js-lib')
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
@endpush

@push('script')

    <script>
        "use script";
        $(document).ready(function () {
            $('.deleteBtn').on('click', function () {
                let page_name = $(this).data('pagename');
                $(".page-name").text(page_name);
                let route = $(this).data('route');
                $('.setRoute').attr('action', route);
            })

            // for dataTable
            new DataTable('#cartsTables', {
                responsive: true
            });

        })



    </script>

@endpush

