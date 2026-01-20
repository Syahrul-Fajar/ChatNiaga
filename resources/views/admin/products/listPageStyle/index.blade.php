@extends('admin.layouts.app')
@section('page_title', __('Product List Layout'))
@section('content')
    <div class="content container-fluid" id="productListPageStyle">
        <div class="page-header">
            <div class="row align-items-end">
                <div class="col-sm">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb breadcrumb-no-gutter">
                            <li class="breadcrumb-item"><a class="breadcrumb-link"
                                                           href="javascript:void(0)">@lang('Dashboard')</a></li>
                            <li class="breadcrumb-item active"
                                aria-current="page">@lang("Product List Layout")</li>
                        </ol>
                    </nav>
                    <h1 class="page-header-title">@lang("Product List Layout")</h1>
                </div>
            </div>
        </div>
        <div class="row d-flex justify-content-center">
            <div class="col-10">
                <div class="row d-flex">
                    <div class="col-sm-6 col-lg-4 mb-3 mb-lg-5">
                        <div class="select-theme">
                            <label class="form-control" for="formControlRadioReverseEg1">
                      <span class="form-check">
                        <input type="radio" class="form-check-input" name="productListPageStyle" value="style_1" id="formControlRadioReverseEg1" @checked(basicControl()->product_list_page_style == 'style_1')>
                         <img class="img-fluid w-100 ProductListLayoutHeight" src="{{ asset($themeTrue.'img/product_list_page_style/style_01.jpg') }}"
                              alt="Image Description">
                      </span>
                            </label>
                        </div>
                        <div class="text-center">
                            <h5 class="mb-0 bg-warning p-3">@lang('Product Style 01')</h5>
                        </div>
                    </div>

                    <div class="col-sm-6 col-lg-4 mb-3 mb-lg-5">
                        <label class="form-control" for="formControlRadioReverseEg2">
                      <span class="form-check">
                        <input type="radio" class="form-check-input" name="productListPageStyle" value="style_2" id="formControlRadioReverseEg2" @checked(basicControl()->product_list_page_style == 'style_2')>
                         <img class="img-fluid w-100 ProductListLayoutHeight" src="{{ asset($themeTrue.'img/product_list_page_style/style_02.jpg') }}"
                              alt="Image Description">
                      </span>
                        </label>
                        <div class="text-center">
                            <h5 class="mb-0 bg-warning p-3">@lang('Product Style 02')</h5>
                        </div>
                    </div>

                    <div class="col-sm-6 col-lg-4 mb-3 mb-lg-5">
                        <label class="form-control" for="formControlRadioReverseEg3">
                      <span class="form-check">
                        <input type="radio" class="form-check-input" name="productListPageStyle" value="style_3" id="formControlRadioReverseEg3" @checked(basicControl()->product_list_page_style == 'style_3')>
                         <img class="img-fluid w-100 ProductListLayoutHeight" src="{{ asset($themeTrue.'img/product_list_page_style/style_03.jpg') }}"
                              alt="Image Description">
                      </span>
                        </label>
                        <div class="text-center">
                            <h5 class="mb-0 bg-warning p-3">@lang('Product Style 03')</h5>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection


@push('script')
    <script>
        $(document).ready(function() {
            // Assuming you want to trigger an event when the radio button is changed
            $('.form-check-input').on('change', function() {
                if ($(this).prop('checked')) {
                    Notiflix.Block.standard('#productListPageStyle');
                    var radioValue = $(this).val();
                    selectHomeStyle(radioValue)
                }
            });
            async function selectHomeStyle(val) {
                let url = "{{ route('admin.select.product.list.page.styles', ['val' => ':val']) }}";
                url = url.replace(':val', val);
                await axios.get(url)
                    .then(function (res) {
                        Notiflix.Block.remove('#productListPageStyle');
                    })
                    .catch(function (error) {

                    });
            }
        });
    </script>
@endpush
