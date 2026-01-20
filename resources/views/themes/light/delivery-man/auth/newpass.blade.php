@extends($theme.'layouts.app')
@section('title','Reset Password')


@section('content')
    <section class="login-section">
        <div class="container h-100">
            <div class="row h-100 justify-content-center">
                <div class="col-lg-6">

                    <div class="form-wrapper d-flex align-items-center h-100">

                        <div class="form-box">
                            <form action="{{ route('deliveryman.password.update') }}" method="post">
                                @csrf
                                @csrf

                                <input type="hidden" name="token" value="{{ $token }}">
                                <input type="hidden" name="email" value="{{ $email }}">

                                <div class="row g-4">
                                    <div class="col-12">
                                        @if (session('status'))
                                            <div class="alert alert-success alert-dismissible fade show w-100 p-1"
                                                 role="alert">
                                                {{ trans(session('status')) }}
                                                <button type="button" class="close" data-dismiss="alert"
                                                        aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                        @endif
                                        <h4>@lang('Reset Password')</h4>
                                    </div>

                                    <div class="input-box col-12">
                                        <input type="password" placeholder="@lang('New password')"
                                               class="form-control @error('password') is-invalid @enderror"
                                               name="password" required autocomplete="new-password">

                                        @error('password')
                                        <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                        @enderror

                                    </div>
                                    <div class="input-box col-12">
                                        <input type="password" placeholder="@lang('Retype password')"
                                               class="form-control @error('password_confirmation') is-invalid @enderror"
                                               name="password_confirmation" required autocomplete="new-password">

                                        @error('password_confirmation')
                                        <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                        @enderror

                                    </div>

                                    <div class="input-box col-12">
                                        <button class="btn-custom"
                                                type="submit">@lang('Update Password')</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
