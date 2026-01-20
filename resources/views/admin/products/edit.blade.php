@extends('admin.layouts.app')
@section('page_title',__('Product Edit'))
@section('content')
    <style>
        .image-uploader{
            border: none;
        }
    </style>

    <div class="content container-fluid">
        <div class="page-header">
            <div class="row align-items-end">
                <div class="col-sm mb-2 mb-sm-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb breadcrumb-no-gutter">
                            <li class="breadcrumb-item"><a class="breadcrumb-link" href="javascript:void(0)">@lang("Dashboard")</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">@lang("Product Setting")</li>
                            <li class="breadcrumb-item active" aria-current="page">@lang("Products")</li>
                        </ol>
                    </nav>
                    <h1 class="page-header-title">@lang("Product Edit")</h1>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.product.update',$product->id) }}" method="post" enctype="multipart/form-data">
            <div class="row">
                @csrf
                <input type="hidden" name="updatedVariantsComObj" id="getUpdatedVariantsComObjInput">
                <div class="col-lg-8">
                    <div class="card mb-3 mb-lg-5">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4 class="card-header-title">@lang('Product information')</h4>
                            <div>
                                <a class="btn btn-outline-success btn-sm" href="javascript:void(0)" data-bs-toggle="modal"
                                   data-bs-target="#actionModal">
                                    <i class="bi-gear"></i> @lang('Action')
                                </a>
                            <a href="{{ route('admin.product.list') }}" class="btn btn-primary btn-sm" id="clearLocalStorageData">@lang("Product List")</a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="mb-4">
                                <label for="productNameLabel" class="form-label">@lang('Title')
                                    <i class="bi-question-circle text-body ms-1"
                                       data-bs-toggle="tooltip" data-bs-placement="top" title="Products are the goods or services you sell."></i></label>
                                <input type="text" class="form-control" name="title" id="title" placeholder="Product Title"
                                       aria-label="Shirt, t-shirts, etc." value="{!! $product->title !!}">
                            </div>

                            <div class="pb-3 firstShowSlug">
                                <label for="permalinkLabel" class="form-label fw-bold">@lang("Permalink:")</label>
                                <div class="d-inline-block">
                                    <span class="default-slug">{{ url('/').'/'.$product->vendor->username.'/'.'product/' }}
                                        <span id="editable-post-name">{{ $product->slug }}</span>
                                    </span>
                                    <span id="edit-slug-buttons">
                                               <button class="btn btn-white btn-sm ms-1" id="change_slug" type="button">Edit</button>
                                           </span>
                                </div>
                                @error("slug")
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <div class="laterShowSlug d-none pb-3">
                                    <label for="permalinkLabel" class="form-label fw-bold">@lang("Permalink:")</label>
                                    <div class="d-inline-flex">
                                        <div class="default-slug d-flex justify-content-end align-items-center">
                                            <span class="ps-3">{{ url('/').'/'.$product->vendor->username.'/'.'product/' }}</span>
                                            <input type="text" class="form-control" name="slug" id="newSlug" style="width: 500px"
                                                   value="{{ $product->slug }}" placeholder="@lang("Slug")">
                                        </div>
                                        <button class="save btn btn-white btn-sm ms-1" id="btn-ok"
                                                type="button">
                                            @lang("OK")
                                        </button>
                                        <button class="cancel btn btn-white btn-sm ms-1" id="btn-cancel"
                                                type="button">
                                            @lang("Cancel")
                                        </button>
                                    </div>
                                </div>
                                @error("slug")
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                                <span class="newSlug"></span>
                            </div>



                            <label class="form-label">@lang('Description')</label>
                            <textarea class="form-control @error('description') is-invalid @enderror"
                                      name="description" id="description"
                                      rows="20">{{ $product->description }}</textarea>
                            @error('description')
                            <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="card mb-3 mb-lg-5">
                        <div class="card-box">
                            <div class="card-header bg-white">
                                <h5 class="card-header-title mb-0">@lang('Media')</h5>
                            </div>
                            <div class="input-field">
                                <div class="input-images @error('image') is-invalid @enderror" id="image" name="image[]"></div>
                                @error('image')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="card mb-3 mb-lg-5">
                        <div class="card-box mb-3 mb-lg-3">
                            <div class="card-header bg-white">
                                <h5 class="card-header-title mb-0">@lang('Product Pricing')</h5>
                            </div>
                            <div class="card-body ">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <div class="input-box  ">
                                            <label for="">@lang('Price')</label>
                                            <input type="text"
                                                   class="form-control @error('price') is-invalid @enderror"
                                                   name="price" placeholder="0.00"
                                                   value="{{ $product->price }}"
                                                   id="price" autocomplete="off" onkeyup="this.value = this.value.replace (/^\.|[^\d\.]/g, '')"/>
                                            @error('price')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="input-box ">
                                            <label for="">@lang('Compare Price (optional)')</label>
                                            <input type="text"
                                                   class="form-control @error('compare_price') is-invalid @enderror"
                                                   name="compare_price" placeholder="0.00"
                                                   value="{{ $product->compare_price }}"
                                                   autocomplete="off" onkeyup="this.value = this.value.replace (/^\.|[^\d\.]/g, '')"/>
                                            @error('compare_price')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="input-box ">
                                            <label for="">@lang('Cost per item')</label>
                                            <input type="text"
                                                   class="form-control @error('cost_per_item') is-invalid @enderror"
                                                   name="cost_per_item" placeholder="0.00"
                                                   value="{{ $product->cost_per_item }}"
                                                   id="costPerItem" onkeyup="this.value = this.value.replace (/^\.|[^\d\.]/g, '')"/>
                                            @error('cost_per_item')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="input-box ">
                                            <label for="">@lang('Profit')</label>
                                            <input type="text" class="form-control" name="profit"
                                                   placeholder="--"
                                                   id="profit"
                                                   value="" onkeyup="this.value = this.value.replace (/^\.|[^\d\.]/g, '')">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="input-box">
                                            <label for="">@lang('Margin')</label>
                                            <input type="text" class="form-control" name="margin"
                                                   placeholder="--"
                                                   autocomplete="off" id="margin"
                                                   value="" onkeyup="this.value = this.value.replace (/^\.|[^\d\.]/g, '')">
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-md-4">
                                        <div class="input-box ">
                                            <label for="">@lang('Shipping Charge')</label>
                                            <input type="text"
                                                   class="form-control"
                                                   name="shipping_charge" placeholder="0" value="{{ $product->shipping_charge }}"
                                                   id="shipping_charge" onkeyup="this.value = this.value.replace (/^\.|[^\d\.]/g, '')"/>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="input-box ">
                                            <label for="">@lang('Tax Charge')</label>
                                            <input type="text" class="form-control" name="tax"
                                                   placeholder="0" value="{{ $product->tax }}"
                                                   id="tax" onkeyup="this.value = this.value.replace (/^\.|[^\d\.]/g, '')">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="input-box">
                                            <label for="">@lang('Vat Charge')</label>
                                            <input type="text" class="form-control" name="vat"
                                                   placeholder="0" value="{{ $product->vat }}"
                                                   autocomplete="off" id="vat" onkeyup="this.value = this.value.replace (/^\.|[^\d\.]/g, '')">
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- Card -->
                    <div class="js-add-field card mb-3 mb-lg-5">
                        <div class="card-header card-header-content-sm-between">
                            <h4 class="card-header-title mb-2 mb-sm-0">@lang('Product Variants')</h4>
                        </div>

                        <div id="edit-generate-variant-options">
                            {{--variant type with values are render here--}}
                        </div>

                        <div class="card-footer">
                            <button type="button" class="js-create-field btn btn-sm btn-ghost-secondary" id="addNewOption">
                                <i class="bi-plus"></i> @lang('Add variant')
                            </button>
                        </div>

                        <div id="editCreatedOptionValue">
                            {{--variant combination are render here--}}
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card mb-3 mb-lg-5">
                        <div class="card-header">
                            <h4 class="card-header-title">@lang('Others')</h4>
                        </div>
                        <div class="card-body">
                            <div class="mb-4">
                                <label for="statusLabel" class="form-label">@lang('Status')</label>
                                <div class="tom-select-custom">
                                    <select class="form-select js-select" name="status">
                                        <option value="1" {{ ( $product->status == 1) ? 'selected' : '' }}>
                                            @lang('Publish')
                                        </option>
                                        <option value="0" {{ ( $product->status == 0) ? 'selected' : '' }}>
                                            @lang('Draft')
                                        </option>
                                    </select>
                                    @error('status')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                <div class="card">
                    <!-- Header -->
                    <div class="card-header">
                        <h4 class="card-header-title">@lang('Organization')</h4>
                    </div>
                    <div class="card-body">
                        <div class="mb-4">
                            <label for="vendorLabel" class="form-label">@lang('Vendor')</label>
                            <input type="hidden" class="form-control" name="vendor_id"
                                   value="{{ $product->vendor_id }}">
                            <input type="text" class="form-control"
                                   value="{{ $product->vendor->firstname . ' ' . $product->vendor->lastname ?? '' }}" disabled>
                        </div>
                        <div class="mb-4">
                            <label for="categoryLabel" class="form-label">@lang('Category')</label>
                            <div class="tom-select-custom">
                                <select class="js-select form-select @error('category_id') is-invalid @enderror"
                                        id="categorySelect" name="category_id"
                                        data-categoryid="{{ $product->category_id }}"
                                        data-subcategoryid="{{ $product->subcategory_id }}">
                                    <option value="">@lang('Select a category')</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ ( $product->category_id == $category->id) ? 'selected' : '' }}>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="subcategorySelect" class="form-label">@lang('Subcategory')</label>
                            <div class="tom-select-custom">
                                <select class="form-select subCategorySelect" id="subcategorySelect" name="subcategory_id"
                                        data-subcategoryid="{{ $product->subcategory_id }}">
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

                <div class="mb-4">
                    <button type="submit" class="btn btn-primary submit_btn">@lang('Save changes')</button>
                </div>
            </div>
        </form>
    </div>

    {{--combinationModalShow --}}
    <div class="edit-variants">
        <div class="modal fade" id="combinationModalShow" tabindex="-1" aria-labelledby="ModalLabelEdit"
             aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="ModalLabelEdit"></h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="variants-prize">
                            <div class="row">
                                <div class="col-lg-6 col-md-12">
                                    <div class="price-box">
                                        <span class="price">@lang('Price')</span>
                                        <div class="input-group mb-3">
                                            <input type="text" class="form-control" id="modalPrice" placeholder="0.00">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-12">
                                    <div class="price-box">
                                        <span class="price">@lang('Compare Price')</span>
                                        <div class="input-group mb-3">
                                            <input type="text" class="form-control" id="modalComparePrice" placeholder="0.00">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-4 col-md-12">
                                    <div class="price-box">
                                        <span class="price">@lang('Cost per item')</span>
                                        <div class="input-group mb-3">
                                            <input type="text" class="form-control" id="modalCostPerItem"
                                                   placeholder="0.00">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-12">
                                    <div class="price-box">
                                        <span class="price">@lang('Profit')</span>
                                        <div class="input-group mb-3">
                                            <input type="text" class="form-control" id="modalProfit" placeholder="--">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-12">
                                    <div class="price-box">
                                        <span class="price">@lang('Margin')</span>
                                        <div class="input-group mb-3">
                                            <input type="text" class="form-control" id="modalMargin" placeholder="--">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12 col-md-12">
                                    <div class="price-box">
                                        <span>@lang('SKU (Stock Keeping Unit)')</span>
                                        <div class="input-group mb-3">
                                            <input type="text" class="form-control" id="modalQty">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <p>@lang('Save the product to edit more variant details.')</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="cencle" data-bs-dismiss="modal">@lang('Close')</button>
                        <button type="button" class="done"

                                data-current-variant-name=""
                                id="updateCombinationObjSpecificByVariantName">@lang('Done')</button>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Action Modal -->
    <div class="modal fade" id="actionModal" tabindex="-1" role="dialog" aria-labelledby="actionModalLabel" data-bs-backdrop="static"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title" id="actionModalLabel"><i
                            class="fa-light fa-square-check"></i> @lang('Set the view to display content where the selected product is shown')</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="" method="post">
                    @csrf
                    <div class="modal-body">
                         @if(config('demo.IS_CONTENT_FIXED') == true)
                            <div class="mb-4">
                                <label for="statusLabel" class="form-label">@lang('Select Style')</label>
                                <div class="tom-select-custom">
                                    <select class="form-select js-select" name="home_style" id="homeStyle">
                                        <option value="home-1" selected>@lang('Home Style One')</option>
                                        <option value="home-2">@lang('Home Style Two')</option>
                                        <option value="home-3">@lang('Home Style Three')</option>
                                    </select>
                                    @error('home_style')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        <div class="mb-4">
                            <label for="statusLabel" class="form-label">@lang('Chose Section')</label>
                            <div class="sectionDiv">
                                <div class="form-check form-check-inline">
                                    <input type="checkbox" id="inFeatured" class="form-check-input" name="in_featured" {{ $product->in_featured == 1 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="inFeatured">@lang('In Featured')</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input type="checkbox" id="inNewArrival" class="form-check-input" name="in_new_arrival" {{ $product->in_new_arrival == 1 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="inNewArrival">@lang('In New Arrival')</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input type="checkbox" id="inBestSelling" class="form-check-input" name="in_best_selling" {{ $product->in_best_selling == 1 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="inBestSelling">@lang('In Best Selling')</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input type="checkbox" id="inSpecial" class="form-check-input" name="in_special" {{ $product->in_special == 1 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="inSpecial">@lang('In Special')</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input type="checkbox" id="inTrending" class="form-check-input" name="in_trending" {{ $product->in_trending == 1 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="inTrending">@lang('In Trending')</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input type="checkbox" id="inWeekDeal" class="form-check-input" name="in_week_deal" {{ $product->in_week_deal == 1 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="inWeekDeal">@lang('In Week Deal')</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-white" data-bs-dismiss="modal">@lang('Close')</button>
                        <button type="button" class="btn btn-primary setProductItem">@lang('Confirm')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection




@push('css-lib')
    <link rel="stylesheet" href="{{ asset('assets/admin/css/summernote-bs5.min.css') }}">
    <link rel="stylesheet" href="{{ asset($themeTrue . 'css/image-uploader.css') }}"/>
    <link rel="stylesheet" href="{{ asset('assets/admin/css/tom-select.bootstrap5.css') }}">
@endpush


@push('js-lib')
    <script src="{{ asset('assets/admin/js/summernote-bs5.min.js') }}"></script>
    <script src="{{ asset("assets/admin/js/hs-file.min.js") }}"></script>
    <script src="{{ asset($themeTrue . 'js/image-uploader.js') }}"></script>
    <script src="{{ asset('assets/admin/js/tom-select.complete.min.js') }}"></script>
@endpush

@push('script')
    <script>
        var currencySymbol = '{{ basicControl()->base_currency }}';

        $(document).ready(function () {
            getSubCategory();
            renderVariantFromLocalStorage();
            renderVariantCombinationObjFromLocalStorage();
            updateVariantPricesAndQtyFromLocalStorage();
            // console.log(JSON.parse(localStorage.getItem('updatedVariantsComObj')));
            // console.log(JSON.parse(localStorage.getItem('editableVariantItem')));

            HSCore.components.HSTomSelect.init('.js-select')

            //get updatedVariantsComObj from local storage into hidden input field
            $('#getUpdatedVariantsComObjInput').val(localStorage.getItem('updatedVariantsComObj') || []);

            //for summernote
            $('#description').summernote({
                height: 250,
                callbacks: {
                    onBlurCodeview: function () {
                        let codeviewHtml = $(this).siblings('div.note-editor').find('.note-codable').val();
                        $(this).val(codeviewHtml);
                    }
                }
            });

            $('#categorySelect').on('change', function () {
                getSubCategory();
            })

            //for Cost per item
            updateCostAndProfit('#price', '#costPerItem', '#profit', '#margin')

            //for show multiple images
            let image = @json($images);
            let newImg = @json($newImage);
            let preloaded = [];
            image.forEach(function(value, index) {
                preloaded.push({
                    id: newImg[index],
                    src: value,
                });
            });

            //for multiple image upload
            $('.input-images').imageUploader({
                preloaded: preloaded,
                imagesInputName:'images',
                preloadedInputName:'image',
            });


            // Remove Option values single input field
            $(document).on("click", ".removeNewInputOption", function () {
                let $variantInput = $(this).closest('.variant-input');
                let variantType = $variantInput.find('select[name="option_name[]"]').val();
                removeVariantFromLocalStorage(variantType);
                $(this).parent().remove();
            });

            // Remove variant with option name and Option values input field
            $("#edit-generate-variant-options").on("click", ".remove-option", function () {
                $(this).parent().parent().parent().remove();
            });

            // clear all data of local storage
            $(document).on('click', '#clearAllLocalStorage, #clearLocalStorageData', function () {
                localStorage.clear();
            });



            var slug = "{{ $product->slug }}";
            $(document).on("click", "#change_slug", function () {
                $('#newSlug').val(slug)
                $('.firstShowSlug').addClass('d-none');
                $('.laterShowSlug').removeClass('d-none');
            });
            $(document).on("click", "#btn-ok", function () {
                let newSlug = $('#newSlug').val();
                $('#editable-post-name').text(newSlug);
                $('.laterShowSlug').addClass('d-none');
                $('.firstShowSlug').removeClass('d-none');

                let productId = "{{ $product->id }}";


                $.ajax({
                    url: "{{ route('admin.product.slug.update') }}",
                    type: "POST",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        productId,
                        newSlug
                    },
                    success: function (response) {
                        if (response.errors) {
                            $('.firstShowSlug').addClass('d-none');
                            $('.laterShowSlug').removeClass('d-none');
                            for (let item in response.errors) {
                                $('.newSlug').removeClass('text-success');
                                $('.newSlug').addClass('text-danger');
                                $('.newSlug').text(response.errors[item][0])
                            }
                            setTimeout(function () {
                                $('.newSlug').text('')
                            }, 3000)
                            return 0;
                        }
                        $('.newSlug').text('')
                        slug = response.slug
                    },
                    error: function (error) {
                    }
                });
            });
            $(document).on("click", "#btn-cancel", function () {
                $('.laterShowSlug').addClass('d-none');
                $('.firstShowSlug').removeClass('d-none');
            });


            $(document).on('click', '.setProductItem', function (e) {
                e.preventDefault();
                let productId = '{{ $product->id }}';
                let strIds = [productId];
                let homeStyle = $('#homeStyle').val();
                let inFeatured = $('#inFeatured').prop('checked') ? 1 : 0;
                let inNewArrival = $('#inNewArrival').prop('checked') ? 1 : 0;
                let inBestSelling = $('#inBestSelling').prop('checked') ? 1 : 0;
                let inSpecial = $('#inSpecial').prop('checked') ? 1 : 0;
                let inTrending = $('#inTrending').prop('checked') ? 1 : 0;
                let inWeekDeal = $('#inWeekDeal').prop('checked') ? 1 : 0;

                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{ route('admin.product.setToHome') }}",
                    data: {strIds: strIds, homeStyle: homeStyle, inFeatured: inFeatured, inNewArrival: inNewArrival, inBestSelling: inBestSelling, inSpecial: inSpecial, inTrending: inTrending, inWeekDeal: inWeekDeal,},
                    datatType: 'json',
                    type: "post",
                    success: function (data) {
                        location.reload();
                    },
                });
            });

        });


        // dynamic variant option form insert
        $(document).on("click", "#addNewOption", function () {
            var newVariant = `<div class="variant-input">
                                    <div class="card-body variant-option" style="border-bottom:1px solid #d1cccc">
                                        <div class="mb-2">
                                            <label for="">Option name</label>
                                            <div class="mb-2 d-flex">
                                                <select class="form-select" name="option_name[]">
                                                    <!-- Add options dynamically using a loop -->
                                                    @foreach($attributes as $attribute)
                                                        <option value="{{ $attribute->name }}">{{ $attribute->name }}</option>
                                                    @endforeach
                                                </select>
                                                <a href="javascript:void(0)" class="text-danger remove-option p-2"><i class="fa-regular fa-trash-can deleteIcon" aria-hidden="true"></i></a>
                                            </div>
                                        </div>
                                        <div class="mb-2" id="newField">
                                            <label for="">Option values</label>
                                            <div class="mb-2 d-flex">
                                                <input type="text" class="form-control add_field" name="option_values[]" placeholder="">
                                                <i class="fa-regular fa-trash-can mx-2 mt-2 deleteIcon" aria-hidden="true"></i>
                                            </div>
                                        </div>
                                    </div>
                                    </div>`;
            $("#edit-generate-variant-options").append(newVariant);
        });

        // Create a new input field and append it to the container
        $(document).on('keyup', ".add_field", function (e) {
            let inputValue = $(this).val();
            var $variantInputs = $(this).closest('.variant-input').find('.add_field');
            var lastInputValue = $variantInputs.last().val();

            if (inputValue.length !== 0 && lastInputValue.length !== 0) {
                let markup = `<div class="mb-2 d-flex">
                                    <input type="text" class="form-control add_field" name="option_values[]" placeholder="">
                                    <button class=" btn-sm removeNewInputOption p-2"><i class="fa-regular fa-trash-can deleteIcon" aria-hidden="true"></i></button>
                                </div>`;
                var $newField = $(markup);

                $(this).closest('.variant-input').find(".variant-option").append($newField);
                $(this).closest('.variant-input').find(".done-button").remove();

                var $doneButton = $('<button type="button" class="done-button">Done</button>');
                $(this).closest('.variant-input').find(".variant-option").append($doneButton);
            }
        });


        // generated variant option edit form and append it to the container
        $(document).on('click', '#generated-variant-option-edit', function () {
            let editableVariantItem = JSON.parse(localStorage.getItem('editableVariantItem'));
            let variantType = $(this).closest('.variants-option-box').find('h5').text();
            let $parentElement = $(this).parent().parent().parent();
            let selectedVariants = editableVariantItem.find(item => Object.keys(item)[0] === variantType);

            if (selectedVariants) {
                let $html = ``;
                $html += `<div class="variant-input">
                                <div class="card-body variant-option" style="border-bottom:1px solid #d1cccc">
                                    <div class="mb-2">
                                        <label for="">Option name</label>
                                        <div class="mb-2 d-flex">
                                            <select class="form-select" name="option_name[]">
                                                <option value="${variantType}">${variantType}</option>
                                            </select>
                                            <button class=" btn-sm remove-option-from-local-storage p-2" type="button"><i class="fa-regular fa-trash-can deleteIcon" aria-hidden="true"></i></button>
                                        </div>
                                    </div>
                                    <div class="mb-2" id="newField">
                                         <label for="">Option values</label>`

                selectedVariants[variantType].forEach(variant => {
                    $html += `<div class="mb-2 d-flex">
                                             <input type="text" class="form-control add_field" name="option_values[]" value="${variant.varient_name}" placeholder="">
                                             <button class=" btn-sm removeNewInputOption p-2"><i class="fa-regular fa-trash-can deleteIcon" aria-hidden="true"></i></button>
                                         </div>`;
                });

                $html += `<div class="mb-2 d-flex">
                                            <input type="text" class="form-control add_field" name="option_values[]" placeholder="">
                                            <button class=" btn-sm removeNewInputOption p-2"><i class="fa-regular fa-trash-can deleteIcon" aria-hidden="true"></i></button>
                                          </div>
                                          <button type="button" class="done-button">Done</button>
                                      </div>
                                    </div>
                                </div>`;
                $parentElement.after($html);
            }
            $parentElement.remove();
        });


        // Handle click event for the "done-button"
        $(document).on('click', '.done-button', function () {
            let $variantInput = $(this).closest('.variant-input');
            let variantType = $variantInput.find('select[name="option_name[]"]').val();
            let variantValues = [];

            $variantInput.find('input[name="option_values[]"]').each(function () {
                let value = $(this).val().trim();
                if (value !== "") {
                    variantValues.push({
                        "varient_type": variantType,
                        "varient_name": value
                    });
                }
            });

            // removeVariantFromLocalStorage(variantType);
            updateLocalStorage(variantType, variantValues);
            $variantInput.remove();
            renderVariantFromLocalStorage();
            renderVariantCombinationObjFromLocalStorage();
            // Set the value of the hidden input
            $('#getUpdatedVariantsComObjInput').val(localStorage.getItem('updatedVariantsComObj'));
        });


        // Handle click event for Remove variant with option name and Option values from local storage
        $(document).on('click', '.remove-option-from-local-storage', function () {
            let $variantBox = $(this).closest('.variant-input');
            let variantType = $variantBox.find('select[name="option_name[]"]').val();

            removeVariantFromLocalStorage(variantType);
            $variantBox.remove();
            renderVariantFromLocalStorage();
            renderVariantCombinationObjFromLocalStorage();
            // Set the value of the hidden input
            $('#getUpdatedVariantsComObjInput').val(localStorage.getItem('updatedVariantsComObj'));
        });


        // Event handler for clicking on each combination edit button
        $(document).on('click', '.combination-modal-edit', function () {
            let localStorageData = JSON.parse(localStorage.getItem('updatedVariantsComObj')) || [];
            let variants = $(this).data('all-variant');
            let variantsName = variants.variants_name;
            // send current variantName in a data attribute of the update button
            $('#updateCombinationObjSpecificByVariantName').data('current-variant-name', variantsName);
            let price = variants.price;
            let compare_price = variants.compare_price;
            let cost_per_item = variants.cost_per_item;
            let profit = variants.profit;
            let margin = variants.margin;
            let qty = variants.qty;

            let matchingData = localStorageData.find(function (item) {
                return item.variants_name === variantsName;
            });
            if (matchingData) {
                $('#ModalLabelEdit').text('Edit Variant : ' + variantsName);
                $('#modalPrice').val(matchingData.price);
                $('#modalComparePrice').val(matchingData.compare_price);
                $('#modalCostPerItem').val(matchingData.cost_per_item);
                $('#modalProfit').val(matchingData.profit);
                $('#modalMargin').val(matchingData.margin);
                $('#modalQty').val(matchingData.qty);
            }else {
                $('#ModalLabelEdit').text('Edit Variant : ' + variantsName);
                $('#modalPrice').val(price);
                $('#modalComparePrice').val(compare_price);
                $('#modalCostPerItem').val(cost_per_item);
                $('#modalProfit').val(profit);
                $('#modalMargin').val(margin);
                $('#modalQty').val(qty);
            }
            $('#combinationModalShow').modal('show');
            updateCostAndProfit('#modalPrice', '#modalCostPerItem', '#modalProfit', '#modalMargin')

        });


        // Event handler for clicking on a updateCombinationObjSpecificByVariantName done button
        $(document).on('click', '#updateCombinationObjSpecificByVariantName', function () {
            let variantName = $(this).data('current-variant-name');
            let modalPrice = $('#modalPrice').val();
            let modalComparePrice = $('#modalComparePrice').val();
            let modalCostPerItem = $('#modalCostPerItem').val();
            let modalProfit = $('#modalProfit').val();
            let modalMargin = $('#modalMargin').val();
            let modalQty = $('#modalQty').val();
            let newUpdatedVariantsComObj = JSON.parse(localStorage.getItem('updatedVariantsComObj')) || [];

            let findSpecificVariantNameToUpdate = newUpdatedVariantsComObj.findIndex(function (variant) {
                return variant.variants_name === variantName;
            });
            if (findSpecificVariantNameToUpdate !== -1) {
                newUpdatedVariantsComObj[findSpecificVariantNameToUpdate].price = modalPrice;
                newUpdatedVariantsComObj[findSpecificVariantNameToUpdate].compare_price = modalComparePrice;
                newUpdatedVariantsComObj[findSpecificVariantNameToUpdate].cost_per_item = modalCostPerItem;
                newUpdatedVariantsComObj[findSpecificVariantNameToUpdate].profit = modalProfit;
                newUpdatedVariantsComObj[findSpecificVariantNameToUpdate].margin = modalMargin;
                newUpdatedVariantsComObj[findSpecificVariantNameToUpdate].qty = modalQty;
            }
            localStorage.setItem('updatedVariantsComObj', JSON.stringify(newUpdatedVariantsComObj));
            // Set the value of the hidden input
            $('#getUpdatedVariantsComObjInput').val(JSON.stringify(newUpdatedVariantsComObj));
            $('#combinationModalShow').modal('hide');
            updateVariantPricesAndQtyFromLocalStorage();

        });


        //-------------------------functions-------------------------//

        function renderVariantFromLocalStorage() {
            let $editGenerateVariantOptions = $('#edit-generate-variant-options');
            let editableVariantItem = JSON.parse(localStorage.getItem('editableVariantItem'));
            $editGenerateVariantOptions.empty();
            if (editableVariantItem !== null) {
                editableVariantItem.forEach(function (variant) {
                    let variantType = Object.keys(variant)[0];
                    let variantValues = variant[variantType];
                    let $html = ``;

                    $html += `<div class="variants-option variants-listed p-3 mt-2">
                                                    <div class="variants-option-box d-flex align-items-center justify-content-between" id="variants-option-box-edit">
                                                        <div class="variant-icon d-flex align-items-center">
                                                            <div class="variants-button me-3">
                                                                <button><i class="fa-solid fa-braille"></i></button>
                                                            </div>
                                                            <div class="variants-color">
                                                                <h5>${variantType}</h5>
                                                                <div class="d-flex flex-wrap">`
                    variantValues.forEach(function (value) {
                        $html += `<span>${value.varient_name}</span>`
                    });

                    $html += `</div>
                                                            </div>
                                                        </div>
                                                        <div class="variants-edit-btn">
                                                            <button type="button" id="generated-variant-option-edit">@lang('edit')</button>
                                                        </div>
                                                    </div>
                                                </div>`
                    $editGenerateVariantOptions.append($html);
                });
            }
        }


        function renderVariantCombinationObjFromLocalStorage() {
            let updatedVariantsComObj = JSON.parse(localStorage.getItem('updatedVariantsComObj')) || [];
            let $editCreatedOptionValue = $('#editCreatedOptionValue');
            $editCreatedOptionValue.empty();
            let variantHtml = '';
            updatedVariantsComObj.forEach(function (variant) {
                let variants = JSON.stringify(variant);
                let variantName = variant.variants_name;
                let price = variant.price + ` ${currencySymbol}`;
                let qty = variant.qty + ' Qty available';

                variantHtml = `<div class="variants">
                                        <div class="variants-box d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="variants-check">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                                                </div>
                                            </div>
                                            <div class="variant-content d-flex align-items-center">
                                                <div class="variants-name">${variantName}</div>
                                            </div>
                                            <div class="variants-details">
                                                <div class="variants-prize">
                                                    <p class"mb-0">${price}</p>
                                                </div>
                                                <div class="variants-location">
                                                    <p id="updateQty">${qty}</p>
                                                </div>
                                            </div>
                                            <div class="variants-details">
                                                <button type='button' class="combination-modal-edit"
                                                    data-toggle="modal" data-all-variant='${variants}'
                                                    data-variants-name="${variantName}"
                                                    data-target="#combinationModalShow">@lang('Edit')</button>
                                            </div>
                                        </div>
                                   </div>`;
                $editCreatedOptionValue.append(variantHtml);

                // if editableVariantItem is empty
                let editableVariantItem = JSON.parse(localStorage.getItem('editableVariantItem')) || [];
                if (editableVariantItem.length === 0) {
                    $('#editCreatedOptionValue').empty();
                }
            });
        }


        // Function to get selected Subcategory
        function getSubCategory() {
            $('select[name="subcategory_id"]').html('');
            var category_id = $('#categorySelect').find(":selected").val();
            let subcategory_id = $('#categorySelect').data('subcategoryid');
            $.ajax({
                url: "{{ route('admin.product.getSubcategory') }}",
                type: "get",
                data: {
                    category_id: category_id,
                },
                success: function (res) {
                    var response = res.data;
                    $.each(response, function (key, value) {
                        $('.subCategorySelect').append(`<option value="${value.id}" ${value.id === subcategory_id ? 'selected' : ''}>${value.details.name}</option>`)
                    })
                    if (!subcategory_id) {
                        $('.subCategorySelect').prepend(`<option value="" selected disabled>@lang('Select Sub Category')</option>`)
                    }
                },
            });
        }


        // Function to update cost, profit, and margin
        function updateCostAndProfit(priceInput, costPerItemInput, profitOutput, marginOutput) {
            $(priceInput + ', ' + costPerItemInput).on('input', function () {
                var price = parseFloat($(priceInput).val()) || 0;
                var costPerItem = parseFloat($(costPerItemInput).val()) || 0;
                if (price !== 0 && costPerItem !== 0) {
                    var profitResult = price - costPerItem;
                    $(profitOutput).val(profitResult.toFixed(2));
                    var marginResult = (profitResult / price) * 100;
                    $(marginOutput).val(isFinite(marginResult) ? marginResult.toFixed(1) : 0);
                } else {
                    $(profitOutput + ', ' + marginOutput).val('');
                }
            });
        }

        // Function to update variant prices based on local storage when combination modal is closed
        function updateVariantPricesAndQtyFromLocalStorage() {
            let localStorageData = JSON.parse(localStorage.getItem('updatedVariantsComObj')) || [];

            $('.variants').each(function () {
                let variantName = $(this).find('.variants-name').text().trim();
                let matchingData = localStorageData.find(function (item) {
                    return item.variants_name === variantName;
                });
                if (matchingData) {
                    let priceElement = $(this).find('.variants-prize p');
                    let qtyElement = $(this).find('.variants-location p');
                    priceElement.text(matchingData.price + ` ${currencySymbol}`);
                    qtyElement.text(matchingData.qty + ' Qty available');
                }
            });
        }


        // Function to update local storage with specific variantType
        function updateLocalStorage(variantType, variantValues) {
            let editableVariantItem = JSON.parse(localStorage.getItem('editableVariantItem')) || [];
            let existingVariant = editableVariantItem.find(item => Object.keys(item)[0] === variantType);

            if (existingVariant) {
                existingVariant[variantType] = makeValuesUnique(existingVariant[variantType], variantValues);
            } else {
                let newVariantValues = makeValuesUnique([], variantValues);
                let newVariant = {
                    [variantType]: newVariantValues
                };
                editableVariantItem.push(newVariant);
            }
            updateCombinationObject(editableVariantItem);
            localStorage.setItem('editableVariantItem', JSON.stringify(editableVariantItem));
        }


        // Function to remove Duplicate Entries from local storage with specific variantType
        function makeValuesUnique(existingValues, newValues) {
            let allValues = existingValues.concat(newValues);
            let uniqueValues = allValues.filter((value, index, self) =>
                    index === self.findIndex(v =>
                        v.varient_name.localeCompare(value.varient_name, undefined, { sensitivity: 'base' }) === 0
                    )
            );
            return uniqueValues;
        }


        // Remove variant with option name and Option values from local storage
        function removeVariantFromLocalStorage(variantType) {
            let editableVariantItem = JSON.parse(localStorage.getItem('editableVariantItem')) || [];
            editableVariantItem = editableVariantItem.filter(item => Object.keys(item)[0] !== variantType);
            localStorage.setItem('editableVariantItem', JSON.stringify(editableVariantItem));
            updateCombinationObject(editableVariantItem);
        }


        // Function to update combination object based on editableVariantItem
        function updateCombinationObject(editableVariantItem) {
            let combinationObject = [];
            generateCombinations(editableVariantItem, 0, {}, combinationObject);
            localStorage.setItem('updatedVariantsComObj', JSON.stringify(combinationObject));
        }


        // Recursive function to generate all combinations
        function generateCombinations(editableVariantItem, index, currentCombination, combinationObject) {
            // console.log(combinationObject)
            if (index === editableVariantItem.length) {
                let variantsName = generateVariantsName(currentCombination);
                let getMatchingValue = getMatchingVariantsNameFromHiddenInput(variantsName);
                if (getMatchingValue) {
                    combinationObject.push({
                        variants_name: getMatchingValue.variants_name || null,
                        variants: currentCombination || null,
                        price: getMatchingValue.price || 0,
                        compare_price: getMatchingValue.compare_price || 0,
                        qty: getMatchingValue.qty || 0,
                        cost_per_item: getMatchingValue.cost_per_item || 0,
                        profit: getMatchingValue.profit || 0,
                        margin: getMatchingValue.margin || 0
                    });
                } else {
                    combinationObject.push({
                        variants_name: variantsName || null,
                        variants: currentCombination || null,
                        price: 0,
                        compare_price: 0,
                        qty: 0,
                        cost_per_item: 0,
                        profit: 0,
                        margin: 0
                    });
                }
                return;
            }
            let variantType = Object.keys(editableVariantItem[index])[0];
            let variantValues = editableVariantItem[index][variantType];
            variantValues.forEach(value => {
                let updatedCombination = { ...currentCombination };
                updatedCombination[variantType] = value.varient_name;
                generateCombinations(editableVariantItem, index + 1, updatedCombination, combinationObject);
            });
        }

        // Function to generate variants_name from a combination
        function generateVariantsName(combination) {
            return Object.values(combination).join(" / ");
        }

        // Function to get Matching VariantsName From Hidden Input field
        function getMatchingVariantsNameFromHiddenInput(variantsName) {
            let updatedVariantsComObjString = $('#getUpdatedVariantsComObjInput').val();

            // Parse the JSON string to an object
            let updatedVariantsComObj = JSON.parse(updatedVariantsComObjString);

            // Find the matching input based on variants_name
            return updatedVariantsComObj.find(input => input.variants_name === variantsName);
        }

    </script>
@endpush



