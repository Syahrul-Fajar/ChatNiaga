@extends('admin.layouts.app')
@section('page_title', __('Product Details Layout'))
@section('content')
    <div class="content container-fluid" id="productDetailsPageStyle">
        <div class="page-header">
            <div class="row align-items-end">
                <div class="col-sm">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb breadcrumb-no-gutter">
                            <li class="breadcrumb-item"><a class="breadcrumb-link"
                                                           href="javascript:void(0)">@lang('Dashboard')</a></li>
                            <li class="breadcrumb-item active"
                                aria-current="page">@lang("Product Details Layout")</li>
                        </ol>
                    </nav>
                    <h1 class="page-header-title">@lang("Product Details Layout")</h1>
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
                        <input type="radio" class="form-check-input" name="productDetailsPageStyle" value="style_1" id="formControlRadioReverseEg1" @checked(basicControl()->product_details_page_style == 'style_1')>
                         <img class="img-fluid w-100" src="{{ asset($themeTrue.'img/product_details_page_style/style_01.jpg') }}"
                              alt="Image Description">
                      </span>
                            </label>
                        </div>
                        <div class="text-center">
                            <h5 class="mb-0 bg-warning p-3">@lang('Product Details 01')</h5>
                        </div>
                        <!-- End Card -->
                    </div>

                    <div class="col-sm-6 col-lg-4 mb-3 mb-lg-5">
                        <!-- Card -->
                        <label class="form-control" for="formControlRadioReverseEg2">
                      <span class="form-check">
                        <input type="radio" class="form-check-input" name="productDetailsPageStyle" value="style_2" id="formControlRadioReverseEg2" @checked(basicControl()->product_details_page_style=='style_2')>
                         <img class="img-fluid w-100" src="{{ asset($themeTrue.'img/product_details_page_style/style_02.jpg') }}"
                              alt="Image Description">
                      </span>
                        </label>
                        <div class="text-center">
                            <h5 class="mb-0 bg-warning p-3">@lang('Product Details 02')</h5>
                        </div>
                        <!-- End Card -->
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
                    Notiflix.Block.standard('#productDetailsPageStyle');
                    var radioValue = $(this).val();
                    selectHomeStyle(radioValue)
                }
            });
            async function selectHomeStyle(val) {
                let url = "{{ route('admin.select.product.details.page.styles', ['val' => ':val']) }}";
                url = url.replace(':val', val);
                await axios.get(url)
                    .then(function (res) {
                        Notiflix.Block.remove('#productDetailsPageStyle');
                    })
                    .catch(function (error) {

                    });
            }
        });
    </script>
@endpush
