@extends('admin.layouts.app')
@section('page_title', __('Facebook Pixel Settings'))
@section('content')
    <div class="content container-fluid">
        <div class="page-header">
            <div class="row align-items-end">
                <div class="col-sm mb-2 mb-sm-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb breadcrumb-no-gutter">
                            <li class="breadcrumb-item">
                                <a class="breadcrumb-link" href="{{ route('admin.dashboard')  }}">@lang('Dashboard')</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">@lang('Settings')</li>
                            <li class="breadcrumb-item active"
                                aria-current="page">@lang('Facebook Pixel Settings')</li>
                        </ol>
                    </nav>
                    <h1 class="page-header-title">@lang('Facebook Pixel Settings')</h1>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-3">
                @include('admin.control_panel.components.sidebar', ['settings' => config('generalsettings.settings'), 'suffix' => 'Settings'])
            </div>
            <div class="col-lg-6 seo-setting">
                <div class="d-grid gap-3 gap-lg-5">
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title h4">@lang('Facebook Pixel Settings')</h2>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.facebook_pixel_setup.update') }}" method="post" enctype="multipart/form-data">
                                @csrf

                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <div class="row align-items-center">
                                            <div class="col">
                                                <h5 class="mb-0">@lang('Status')</h5>
                                                <span
                                                    class="d-block fs-6 text-body">@lang('Enable or Disable Facebook Pixel')</span>
                                            </div>
                                            <div class="col-auto">
                                                <label class="row form-check form-switch mb-3" for="facebook_pixel">
                                                <span class="col-4 col-sm-3 text-end">
                                                     <input type='hidden' value='0' name='facebook_pixel'>
                                                     <input
                                                         class="form-check-input @error('facebook_pixel') is-invalid @enderror"
                                                         type="checkbox" name="facebook_pixel"
                                                         id="facebook_pixel"
                                                         value="1" {{($basicControl->facebook_pixel == 1) ? 'checked' : ''}}>
                                                </span>
                                                    @error('facebook_pixel')
                                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                                    @enderror
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mb-4 mt-5">
                                    <label for="facebook_access_token"
                                           class="col-sm-4 col-form-label form-label">@lang("FACEBOOK ACCESS TOKEN")<i
                                            class="bi-question-circle text-body ms-1" data-bs-toggle="tooltip"
                                            data-bs-placement="top"
                                            aria-label="@lang("Facebook Access Token.")"
                                            data-bs-original-title="@lang("Facebook Access Token.")"></i></label>
                                    <div class="col-sm-8">
                                        <input type="text"
                                               class="form-control  @error('facebook_access_token') is-invalid @enderror"
                                               name="facebook_access_token" id="facebook_access_token"
                                               autocomplete="off"
                                               placeholder="facebook_access_token"
                                               aria-label="facebook_access_token"
                                               value="{{ old('facebook_access_token',  env('FACEBOOK_ACCESS_TOKEN')) }}">
                                        @error('facebook_access_token')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-4 mt-5">
                                    <label for="facebook_pixel_id"
                                           class="col-sm-4 col-form-label form-label">@lang("FACEBOOK PIXEL ID")<i
                                            class="bi-question-circle text-body ms-1" data-bs-toggle="tooltip"
                                            data-bs-placement="top"
                                            aria-label="@lang("Facebook Pixel ID.")"
                                            data-bs-original-title="@lang("Facebook Pixel ID.")"></i></label>
                                    <div class="col-sm-8">
                                        <input type="text"
                                               class="form-control  @error('facebook_pixel_id') is-invalid @enderror"
                                               name="facebook_pixel_id" id="facebook_pixel_id"
                                               autocomplete="off"
                                               placeholder="facebook_pixel_id"
                                               aria-label="facebook_pixel_id"
                                               value="{{ old('facebook_pixel_id',  env('FACEBOOK_PIXEL_ID')) }}">
                                        @error('facebook_pixel_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end mt-4">
                                    <button type="submit" class="btn btn-primary">@lang('Save changes')</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('css-lib')
    <link rel="stylesheet" href="{{ asset('assets/admin/css/tom-select.bootstrap5.css') }}">
@endpush

@push('js-lib')
    <script src="{{ asset('assets/admin/js/tom-select.complete.min.js') }}"></script>
@endpush

@push('script')
    <script>
        'use strict';
        (function () {
            HSCore.components.HSTomSelect.init('.js-select')
        })();
    </script>
@endpush



