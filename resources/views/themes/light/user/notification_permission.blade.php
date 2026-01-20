@extends($theme.'layouts.user')
@section('title',trans('Notification Settings'))
@section('content')
    <div class="content container-fluid">
        <div class="page-header">
            <div class="row align-items-end">
                <div class="col-sm mb-2 mb-sm-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb breadcrumb-no-gutter">
                            <li class="breadcrumb-item">
                                <a class="breadcrumb-link"
                                   href="{{ route('user.dashboard') }}">@lang('Dashboard')</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">@lang('Notification Settings')</li>
                        </ol>
                    </nav>
                    <h1 class="page-header-title">@lang('Notification Settings')</h1>
                </div>
            </div>
        </div>

        <div class="row d-flex justify-content-center">
            <div class="col-lg-12">
                <div class="card" id="connectedAccountsSection">
                        <div class="card-header">
                            <h4 class="card-title">@lang("Notification Permission")</h4>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('user.notification.permission.update') }}" method="POST">
                                @csrf
                                <div class="table-responsive">
                                    <table class="table align-middle">
                                        <thead style="background: aliceblue">
                                            <tr class="text-start">
                                                <th scope="col">@lang('Notification Name')</th>
                                                <th scope="col">@lang('Email')</th>
                                                <th scope="col">@lang('SMS')</th>
                                                <th scope="col">@lang('Push')</th>
                                                <th class="text-start" scope="col">@lang('In App')</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($allTemplates as $item)
                                                <tr>
                                                    <td data-label="Notification Name">
                                                        {{$item->name}}
                                                    </td>
                                                    <td data-label="Email">
                                                        <div class="form-check form-switch">
                                                            <input class="form-check-input" type="checkbox"
                                                                   role="switch" name="email_key[]"
                                                                   value="{{$item->template_key ?? ""}}"
                                                                   {{ !$item->email ? 'disabled':'' }}
                                                                   id="emailSwitch"
                                                                {{ in_array($item->template_key, optional($user->notifypermission)->template_email_key ?? []) ? 'checked' : '' }}
                                                            >
                                                        </div>
                                                    </td>
                                                    <td data-label="SMS">
                                                        <div class="form-check form-switch">
                                                            <input class="form-check-input" type="checkbox"
                                                                   role="switch" name="sms_key[]"
                                                                   value="{{$item->template_key ?? ""}}"
                                                                   {{ !$item->sms ? 'disabled':'' }}
                                                                   id="smsSwitch"
                                                                {{ in_array($item->template_key, optional($user->notifypermission)->template_sms_key ?? []) ? 'checked' : '' }}
                                                            >
                                                        </div>
                                                    </td>
                                                    <td data-label="Push">
                                                        <div class="form-check form-switch">
                                                            <input class="form-check-input" type="checkbox"
                                                                   role="switch"
                                                                   name="push_key[]"
                                                                   value="{{ $item->template_key ?? "" }}"
                                                                   {{ !$item->push ? 'disabled' : '' }}
                                                                   id="pushSwitch"
                                                                {{ in_array($item->template_key, optional($user->notifypermission)->template_push_key ?? []) ? 'checked' : '' }}
                                                            >
                                                        </div>
                                                    </td>
                                                    <td data-label="In App">
                                                        <div class="form-check form-switch">
                                                            <input class="form-check-input" type="checkbox"
                                                                   role="switch"
                                                                   name="in_app_key[]"
                                                                   value="{{$item->template_key ?? ""}}"
                                                                   id="appSwitch"
                                                                {{!$item->in_app ? 'disabled':''}}
                                                                {{ in_array($item->template_key, optional($user->notifypermission)->template_in_app_key ?? []) ? 'checked' : '' }}
                                                            >
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td class="text-center text-danger" colspan="100%">@lang('No Data Found.')</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </form>
                        </div>
                        <div class="card-footer bg-white">
                            <button type="submit" class="btn btn-sm btn-primary mt-2">@lang('Submit')</button>
                        </div>
                    </div>
            </div>
        </div>

    </div>

@endsection
