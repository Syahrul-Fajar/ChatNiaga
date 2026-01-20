@extends($theme.'layouts.user')
@section('title',__('2FA Security'))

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
                            <li class="breadcrumb-item active" aria-current="page">@lang('2FA Security')</li>
                        </ol>
                    </nav>
                    <h1 class="page-header-title">@lang('2FA Security')</h1>
                </div>
            </div>
        </div>

            <div class="row">
                @if(auth()->user()->two_fa == 1)
                    <div class="col-lg-6 col-md-6 mb-3 coin-box-wrapper">
                        <div class="card text-center py-2 two-factor-authenticator">
                            <h4 class="card-title golden-text">@lang('Two Factor Authenticator')</h4>
                            <button type="button" data-bs-toggle="modal" data-bs-target="#regenerateModal" class="btn btn-primary btn-sm">@lang("Regenerate")</button>
                            <div class="card-body">
                                <div class="box refferal-link">
                                    <div class="input-group mt-0">
                                        <input
                                            type="text"
                                            value="{{$secret}}"
                                            class="form-control"
                                            id="referralURL"
                                            readonly
                                        />
                                        <button class="gold-btn copytext input-group-text" id="copyBoard" onclick="copyFunction()"><i class="fal fa-copy"></i></button>
                                    </div>
                                </div>

                                <div class="form-group mx-auto text-center py-4">
                                    <img class="w-40 mx-auto" src="https://quickchart.io/chart?cht=qr&chs=150x150&chl=myqrcode={{$qrCodeUrl}}" alt="QR Code">
                                </div>

                                <div class="form-group mx-auto text-center">
                                    <a href="javascript:void(0)" class="btn btn-primary btn-sm btn-custom-authenticator"
                                       data-bs-toggle="modal" data-bs-target="#disableModal">@lang('Disable Two Factor Authenticator')</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="col-lg-6 col-md-6 mb-3 coin-box-wrapper">
                        <div class="card text-center py-2 two-factor-authenticator">
                            <div class="card-body">
                                <div class="card-box-header mb-3 d-flex justify-content-between align-items-center">
                                    <h4 class="mb-2">@lang("Two Factor Authenticator")</h4>
                                    <button type="button" data-bs-toggle="modal" data-bs-target="#regenerateModal" class="btn btn-primary btn-sm">@lang("Regenerate")</button>
                                </div>
                                <div class="box refferal-link">
                                    <div class="input-group mt-0">
                                        <input
                                            type="text"
                                            value="{{$secret}}"
                                            class="form-control"
                                            id="referralURL"
                                            readonly
                                        />
                                        <button class="gold-btn copytext input-group-text" id="copyBoard" onclick="copyFunction()"><i class="fal fa-copy"></i></button>
                                    </div>
                                </div>
                                <div class="form-group mx-auto text-center py-4">
                                    <img src="https://quickchart.io/chart?cht=qr&chs=150x150&chl=myqrcode={{$qrCodeUrl}}" alt="QR Code">
                                </div>

                                <div class="form-group mx-auto text-center">
                                    <a href="javascript:void(0)" class="btn btn-primary btn-sm btn-custom-authenticator"
                                       data-bs-toggle="modal"
                                       data-bs-target="#enableModal">@lang('Enable Two Factor Authenticator')</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif


                <div class="col-lg-6 col-md-6 mb-3">
                    <div class="card text-center py-2 two-factor-authenticator h-100">
                        <h3 class="card-title golden-text pt-4">@lang('Google Authenticator')</h3>
                        <div class="card-body">
                            <h6 class="text-uppercase my-3">@lang('Use Google Authenticator to Scan the QR code  or use the code')</h6>
                            <p class="py-3">@lang('Google Authenticator is a multifactor app for mobile devices. It generates timed codes used during the 2-step verification process. To use Google Authenticator, install the Google Authenticator application on your mobile device.')</p>
                            <a class="btn btn-primary btn-sm btn-custom-authenticator"
                               href="https://play.google.com/store/apps/details?id=com.google.android.apps.authenticator2&hl=en"
                               target="_blank">@lang('DOWNLOAD APP')</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <!-- Enable Modal -->
    <div class="modal fade" id="enableModal" tabindex="-1" role="dialog" aria-labelledby="planModalLabel" data-bs-backdrop="static"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="planModalLabel">@lang("Verify Your OTP")</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{route('user.twoStepEnable')}}" method="post">
                    @csrf
                    <div class="modal-body">
                        <div class="input-box col-12">
                            <input type="hidden" name="key" value="{{$secret}}">
                            <input type="text" class="form-control" name="code" placeholder="@lang('Enter Google Authenticator Code')" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-white close__btn" data-bs-dismiss="modal">@lang('Close')</button>
                        <button type="submit" class="btn btn-primary">@lang('Verify')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>



    <!-- Disable Modal -->
    <div class="modal fade" id="disableModal" tabindex="-1" role="dialog" aria-labelledby="planModalLabel" data-bs-backdrop="static"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="planModalLabel">@lang("Verify Your OTP to Disable")</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{route('user.twoStepDisable')}}" method="post">
                    @csrf
                    <div class="modal-body">
                        <div class="input-box col-12">
                            <input type="text" class="form-control" name="password" placeholder="@lang('Enter Your Password')" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-white close__btn" data-bs-dismiss="modal">@lang('Close')</button>
                        <button type="submit" class="btn btn-primary">@lang('Verify')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Regenerate Modal -->
    <div class="modal fade" id="regenerateModal" tabindex="-1" aria-labelledby="regenerateModalLabel" data-bs-backdrop="static" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="regenerateModalLabel">@lang('Re-generate Confirmation')</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{route('user.twoStepRegenerate')}}" method="POST">
                    @csrf
                    <div class="modal-body">
                        @lang("Are you want to Re-generate Authenticator ?")
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">@lang('No')</button>
                        <button class="btn btn-primary" type="submit">@lang('Yes')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@push('script')
    <script>
        function copyFunction() {
            var copyText = document.getElementById("referralURL");
            copyText.select();
            copyText.setSelectionRange(0, 99999);
            /*For mobile devices*/
            document.execCommand("copy");
            Notiflix.Notify.success(`Copied: ${copyText.value}`);
        }
    </script>
@endpush

