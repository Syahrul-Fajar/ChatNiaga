
@extends('admin.layouts.app')
@section('page_title', __('Delivery Man Edit'))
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
                            <li class="breadcrumb-item active" aria-current="page">
                                <a class="breadcrumb-link" href="{{ route('admin.delivery.men') }}">
                                    @lang('Delivery Man List')
                                </a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">@lang('Edit')</li>
                        </ol>
                    </nav>
                    <h1 class="page-header-title">@lang('Edit Form')</h1>
                </div>
            </div>
        </div>

        <div class="row d-flex justify-content-center">
            <div class="col-lg-8">
                <div class="d-grid gap-3 gap-lg-5">
                    <div class="card pb-3">
                        <div class="card-header d-flex justify-content-between">
                            <h4 class="card-title m-0">@lang('Delivery Man Information')</h4>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.delivery.men.update', $deliveryMen->id) }}" method="post"
                                  enctype="multipart/form-data">
                                @csrf
                                <div class="row mb-4 d-flex align-items-center">
                                    <div class="col-md-12 mb-2">
                                        <label for="name" class="form-label">@lang('Full Name')</label>
                                        <input type="text" class="form-control  @error('name') is-invalid @enderror"
                                               name="name" id="name" placeholder="Name" aria-label="name"
                                               autocomplete="off"
                                               value="{{ $deliveryMen->name }}">
                                        @error('name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-12 mb-2">
                                        <label for="username" class="form-label">@lang('Username')</label>
                                        <input type="text" class="form-control  @error('username') is-invalid @enderror"
                                               name="username" id="username" placeholder="username" aria-label="username"
                                               autocomplete="off"
                                               value="{{ $deliveryMen->username }}">
                                        @error('username')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-12 mb-2">
                                        <label for="email" class="form-label">@lang('E-mail')</label>
                                        <input type="email" class="form-control  @error('email') is-invalid @enderror"
                                               name="email" id="email" placeholder="email" aria-label="email"
                                               autocomplete="off"
                                               value="{{ $deliveryMen->email }}">
                                        @error('username')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-12 mb-2">
                                        <label for="phone" class="form-label">@lang('Phone')</label>
                                        <input type="tel" class="form-control  @error('phone') is-invalid @enderror"
                                               name="phone" id="phone" placeholder="phone" aria-label="phone"
                                               autocomplete="off"
                                               value="{{ $deliveryMen->phone }}">
                                        @error('username')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-12 mb-2">
                                        <label for="password" class="form-label">@lang('Password')</label>
                                        <input type="password" class="form-control  @error('password') is-invalid @enderror"
                                               name="password" id="password" placeholder="password" aria-label="password"
                                               autocomplete="off">
                                        @error('password')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label for="status" class="form-label">@lang("Status")</label>
                                        <div class="tom-select-custom">
                                            <select class="js-select form-select" autocomplete="off" name="status">
                                                <option value="1" {{ $deliveryMen->status == 1 ? 'selected' : '' }}>@lang('Active')</option>
                                                <option value="0" {{ $deliveryMen->status == 0 ? 'selected' : '' }}>@lang('In Active')</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end mt-4">
                                    <button type="submit"
                                            class="btn btn-primary submit_btn">@lang('Save changes')</button>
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
        $(document).ready(function () {

            HSCore.components.HSTomSelect.init('.js-select', {
                maxOptions: 250
            })

        })
    </script>
@endpush



