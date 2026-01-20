@extends($theme.'layouts.user')
@section('title',trans('Create Ticket'))
@section('content')
    <div class="content container-fluid" id="create_ticket">
        <div class="page-header">
            <div class="row align-items-end">
                <div class="col-sm mb-2 mb-sm-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb breadcrumb-no-gutter">
                            <li class="breadcrumb-item"><a class="breadcrumb-link" href="{{ route('user.dashboard') }}">@lang("Dashboard")</a></li>
                            <li class="breadcrumb-item"><a class="breadcrumb-link" href="{{ route('user.ticket.list') }}">@lang("Support Tickets")</a></li>
                            <li class="breadcrumb-item active" aria-current="page">@lang("Support Ticket Create")</li>
                        </ol>
                    </nav>
                    <h1 class="page-header-title">@lang("Support Ticket Create")</h1>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-10 m-auto">
                <div class="card">
                    <div class="card-header card-header-content-md-between">
                        <h5>@lang('Create Form')</h5>
                    </div>
                    <form class="form-row" action="{{route('user.ticket.store')}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="card-body">
                            <div class="form-group mb-2">
                                <label>@lang('Subject')</label>
                                <input class="form-control" type="text" name="subject"
                                       value="{{old('subject')}}" placeholder="@lang('Enter Subject')">
                                @error('subject')
                                <div class="error text-danger">@lang($message) </div>
                                @enderror
                            </div>

                            <div class="form-group mb-2">
                                <label>@lang('Message')</label>
                                <textarea class="form-control ticket-box" name="message" rows="5"
                                          id="textarea1"
                                          placeholder="@lang('Enter Message')">{{old('message')}}</textarea>
                                @error('message')
                                <div class="error text-danger">@lang($message) </div>
                                @enderror
                            </div>

                            <div class="form-group mb-2">
                                <input type="file" name="attachments[]"
                                       class="form-control "
                                       multiple
                                       placeholder="@lang('Upload File')">

                                @error('attachments')
                                <span class="text-danger">{{trans($message)}}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">
                                    <span>@lang('Submit')</span></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
