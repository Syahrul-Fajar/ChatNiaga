
@extends('admin.layouts.app')
@section('page_title', __('subscribers'))
@section('content')
    <div class="content container-fluid">
        <div class="page-header">
            <div class="row align-items-end">
                <div class="col-sm mb-2 mb-sm-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb breadcrumb-no-gutter">
                            <li class="breadcrumb-item">
                                <a class="breadcrumb-link" href="javascript:void(0)">
                                    @lang('Dashboard')
                                </a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">@lang('subscriber')</li>
                        </ol>
                    </nav>
                    <h1 class="page-header-title">@lang('subscriber')</h1>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title m-0">@lang('subscriber List')</h4>
                <a href="{{ route('admin.subscriber.sendEmailForm') }}" class="btn btn-primary">@lang('Send Email')</a>
            </div>

            <div class="table-responsive">
                <table class="table table-thead-bordered table-nowrap table-align-middle card-table text-center">
                    <thead class="thead-light">
                        <tr>
                            <th>@lang('No.')</th>
                            <th>@lang('Email')</th>
                            <th>@lang('Joined')</th>
                            <th>@lang('Action')</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($subscribers as $key => $subscriber)
                            <tr>
                                <td>{{ $loop->iteration  }}</td>
                                <td>
                                    @lang($subscriber->email)
                                </td>
                                <td>
                                    {{ dateTime($subscriber->created_at) }}
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a class="dropdown-item deleteBtn text-danger"
                                           href="javascript:void(0)"
                                           data-route="{{ route('admin.subscriber.remove', $subscriber->id) }}"
                                           data-bs-toggle="modal" data-bs-target="#deleteModal">
                                            <i class="bi-trash dropdown-item-icon text-danger"></i> @lang("Delete")
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr class="odd"><td valign="top" colspan="8" class="dataTables_empty"><div class="text-center p-4">
                                        <img class="mb-3 dataTables-image" src="{{ asset('assets/admin/img/oc-error.svg') }}" alt="Image Description" data-hs-theme-appearance="default">
                                        <img class="mb-3 dataTables-image" src="{{ asset('assets/admin/img/oc-error-light.svg') }}" alt="Image Description" data-hs-theme-appearance="dark">
                                        <p class="mb-0">@lang("No data to show")</p>
                                    </div></td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Delete Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel"
         data-bs-backdrop="static"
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
                        <p>@lang("Do you want to delete this Subscriber")</p>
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

@push('script')
    <script>
        "use script";
        $(document).ready(function () {
            $('.deleteBtn').on('click', function () {
                let route = $(this).data('route');
                $('.setRoute').attr('action', route);
            })
        })
    </script>
@endpush





