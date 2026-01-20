@extends('admin.layouts.app')
@section('page_title',__('Product Create'))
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
                    <h1 class="page-header-title">@lang("Product Create")</h1>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.product.store') }}" method="post" enctype="multipart/form-data">
            <div class="row">
                @csrf
                <input type="hidden" name="variantsComObj" id="getVariantsComObjInput" value="">
                <div class="col-lg-8">
                    <div class="card mb-3 mb-lg-5">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4 class="card-header-title">@lang('Product information')</h4>
                            <a href="{{ route('admin.product.list') }}" class="btn btn-primary" id="clearLocalStorageData">@lang("Product List")</a>
                        </div>
                        <div class="card-body">
                            <div class="mb-4">
                                <label for="productNameLabel" class="form-label">@lang('Title')
                                    <i class="bi-question-circle text-body ms-1"
                                       data-bs-toggle="tooltip" data-bs-placement="top" title="Products are the goods or services you sell."></i></label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" id="title" placeholder="Product Title"
                                       aria-label="Shirt, t-shirts, etc." value="{{ old('title') }}">
                                @error('title')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <label class="form-label">@lang('Description')</label>
                            <textarea class="form-control @error('description') is-invalid @enderror"
                                      name="description" id="description"
                                      rows="20">{{ old('description') }}</textarea>
                            @error('description')
                            <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <!-- Body -->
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
                                                   value="{{ old('price') }}"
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
                                                   value="{{ old('compare_price') }}"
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
                                                   value="{{ old("cost_per_item") }}"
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
                                                   name="shipping_charge" placeholder="0" value="{{ old("shipping_charge") }}"
                                                   id="shipping_charge" onkeyup="this.value = this.value.replace (/^\.|[^\d\.]/g, '')"/>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="input-box ">
                                            <label for="">@lang('Tax Charge')</label>
                                            <input type="text" class="form-control" name="tax"
                                                   placeholder="0" value="{{ old('tax') }}"
                                                   id="tax" onkeyup="this.value = this.value.replace (/^\.|[^\d\.]/g, '')">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="input-box">
                                            <label for="">@lang('Vat Charge')</label>
                                            <input type="text" class="form-control" name="vat"
                                                   placeholder="0" value="{{ old('vat') }}"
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

                        <div id="generate-variant-options">
                            {{--variant type with values are render here--}}
                        </div>

                        <div class="card-footer">
                            <button type="button" class="js-create-field btn btn-sm btn-ghost-secondary" id="addNewOption">
                                <i class="bi-plus"></i> @lang('Add variant')
                            </button>
                        </div>

                        <div id="createdOptionValue">
                            {{--variant combination are render here--}}
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                <!-- Card -->
                <div class="card mb-3 mb-lg-5">
                    <!-- Header -->
                    <div class="card-header">
                        <h4 class="card-header-title">@lang('Others')</h4>
                    </div>
                    <div class="card-body">
                        <div class="mb-4">
                            <label for="statusLabel" class="form-label">@lang('Status')</label>
                            <div class="tom-select-custom">
                                <select class="form-select js-select" name="status">
                                    <option value="1">@lang('Publish')</option>
                                    <option value="0">@lang('Draft')</option>
                                </select>
                                @error('status')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-header-title">@lang('Organization')</h4>
                    </div>

                    <div class="card-body">
                        <div class="mb-4">
                            <label for="vendorLabel" class="form-label">@lang('Vendor')</label>
                            <div class="tom-select-custom">
                                <select class="js-select form-select @error('vendor_id') is-invalid @enderror"
                                        name="vendor_id">
                                    <option value="">@lang('Select a Vendor')</option>
                                    @foreach($vendors as $vendor)
                                        <option value="{{ $vendor->id }}">@lang($vendor->username)</option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="categoryLabel" class="form-label">@lang('Category')</label>
                            <div class="tom-select-custom">
                                <select class="js-select form-select @error('category_id') is-invalid @enderror"
                                        id="categorySelect" name="category_id">
                                    <option value="">@lang('Select a category')</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">@lang($category->name)</option>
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
                                <select class="form-select subCategorySelect" id="subcategorySelect" name="subcategory_id">
                                    <option value="">@lang('Select a subcategory')</option>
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
        <div class="modal fade" id="combinationModals" tabindex="-1" aria-labelledby="exampleModalLabel2"
             aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel2"></h1>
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
                                        <span class="validationMessage"></span>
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
                        <button type="button" class="done" id="updateCombinationObjSpecificByVariantsName">@lang('Done')</button>
                    </div>
                </div>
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
            renderVariantFromLocalStorage();

            HSCore.components.HSTomSelect.init('.js-select')

            //get variantsComObj from local storage into hidden input field
            $('#getVariantsComObjInput').val(localStorage.getItem('variantsComObj') || []);

            //for summernote
            $('#description').summernote({
                height: 150,
                callbacks: {
                    onBlurCodeview: function () {
                        let codeviewHtml = $(this).siblings('div.note-editor').find('.note-codable').val();
                        $(this).val(codeviewHtml);
                    }
                }
            });

            //get getSubcategory
            $('#categorySelect').on('change', function () {
                $('select[name="subcategory_id"]').html('');
                var category_id = $('#categorySelect').find(":selected").val();
                $.ajax({
                    url: "{{ route('admin.product.getSubcategory') }}",
                    type: "get",
                    data: {
                        category_id: category_id,
                    },
                    success: function (res) {
                        var response = res.data;
                        $.each(response, function (key, value) {
                            $('select[name="subcategory_id"]').append('<option value=" ' + value.id + '">' + value.details.name + '</option>');
                        })
                    },
                });
            })

            //for Cost per item
            updateCostAndProfit('#price', '#costPerItem', '#profit', '#margin')

            //for multiple image upload
            $('.input-images').imageUploader();

            // Remove Option values single input field
            $(document).on("click", ".removeNewInputOption", function () {
                $(this).parent().remove();
            });

            // Remove variant with option name and Option values input field
            $("#generate-variant-options").on("click", ".remove-option", function () {
                $(this).parent().parent().parent().remove();
            });

            // Remove variant with option name and Option values from local storage
            $("#generate-variant-options").on("click", ".remove-option-from-local-storage", function () {
                var $optionName = $(this).closest('.variant-option').find('select[name="option_name[]"]').val();
                var $optionValues = $(this).closest('.variant-option').find('.add_field').map(function () {
                    return $(this).val();
                }).get();
                var storedData = JSON.parse(localStorage.getItem('variantsItem')) || [];
                var newData = storedData.filter(function (item) {
                    return !(item[$optionName] && item[$optionName].every(function (value) {
                        return $optionValues.includes(value.varient_name);
                    }));
                });
                localStorage.setItem('variantsItem', JSON.stringify(newData));
                $(this).closest('.variant-option').remove();
                renderVariantFromLocalStorage()

                var newVariantsComObj = createHTMLCombinationObj(null, newData);
                localStorage.setItem('variantsComObj', JSON.stringify(newVariantsComObj));
                $('#getVariantsComObjInput').val(JSON.stringify(localStorage.getItem('variantsComObj') || []));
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
            $("#generate-variant-options").append(newVariant);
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

        // Handle click event for the "done-button"
        $(document).on('click', '.done-button', function () {
            let $variantType = $(this).closest('.variant-input').find('option:selected').val();
            let $price = $("#price").val();
            var nonEmptyValues = [];

            $(this).closest('.variant-input').find('.add_field').each(function () {
                var value = $(this).val().trim().toLowerCase();
                if (value !== "" && nonEmptyValues.indexOf(value) === -1) {
                    nonEmptyValues.push(value);
                }
            });
            const newVariants = nonEmptyValues.map(function (item, index) {
                return {
                    varient_type: $variantType,
                    varient_name: item,
                    price: $price ?? 0,
                };
            });

            let Variants = {};
            Variants[$variantType] = newVariants;
            var newArr = JSON.parse(localStorage.getItem('variantsItem')) ?? [];
            var isUnique = !newArr.some(function (item) {
                return JSON.stringify(item).toLowerCase() === JSON.stringify(Variants).toLowerCase();
            });
            var keyExists = false;

            if (isUnique) {
                var sortedNewArr = newArr.map(function (item, key) {
                    if (Object.keys(item) == $variantType) {
                        keyExists = true;
                        item = Variants;
                    }
                    return item;
                });
                if (!keyExists) {
                    sortedNewArr.push(Variants);
                }
                localStorage.setItem('variantsItem', JSON.stringify(sortedNewArr));
            }
            $(this).parent().parent().remove();
            renderVariantFromLocalStorage();

            //get variantsComObj from local storage into hidden input field
            $('#getVariantsComObjInput').val(localStorage.getItem('variantsComObj') || []);
        });


        // generated variant option edit form and append it to the container
        $(document).on('click', '#generated-variant-options-edit', function () {
            let storedVariants = JSON.parse(localStorage.getItem('variantsItem')) || [];
            let variantType = $(this).closest('.variants-option-box').find('h5').text();
            let $parentElement = $(this).parent().parent().parent();
            let selectedVariants = storedVariants.find(item => Object.keys(item) == variantType);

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


        // Event handler for clicking on a combination edit button
        $(document).on('click', '.combination-modal', function () {
            var combinationDetails = [];
            var variantName = '';

            $(this).closest('.variants').find('.variants-name').each(function () {
                combinationDetails.push($(this).text().trim());
                variantName += $(this).text().trim();
            });
            updateModalContent(combinationDetails);
            $('#combinationModals').modal('show');
        });

        // Event handler for clicking on a updateCombinationObjSpecificByVariantsName done button
        $(document).on('click', '#updateCombinationObjSpecificByVariantsName', function () {
            let variantName = $('#combinationModals').data('variantName');
            let modalPrice = $('#modalPrice').val();
            let modalComparePrice = $('#modalComparePrice').val();
            let modalCostPerItem = $('#modalCostPerItem').val();
            let modalProfit = $('#modalProfit').val();
            let modalMargin = $('#modalMargin').val();
            let modalQty = $('#modalQty').val();

            let newVariantsComObj = JSON.parse(localStorage.getItem('variantsComObj')) || [];
            let variantIndex = newVariantsComObj.findIndex(variant => variant.variant_name === variantName);
            if (variantIndex !== -1) {
                // Update the specific variant
                newVariantsComObj[variantIndex].price = modalPrice;
                newVariantsComObj[variantIndex].compare_price = modalComparePrice;
                newVariantsComObj[variantIndex].cost_per_item = modalCostPerItem;
                newVariantsComObj[variantIndex].profit = modalProfit;
                newVariantsComObj[variantIndex].margin = modalMargin;
                newVariantsComObj[variantIndex].qty = modalQty;

                // Hide the modal
                $('#combinationModals').modal('hide');

            }
            // Update localStorage
            localStorage.setItem('variantsComObj', JSON.stringify(newVariantsComObj));
            // Set the value of the hidden input
            $('#getVariantsComObjInput').val(localStorage.getItem('variantsComObj'));

            let variantPrice = $(`.variants-name:contains('${variantName}')`).closest('.variants').find('.variants-prize p');
            let variantQty = $(`.variants-name:contains('${variantName}')`).closest('.variants').find('.variants-location p');
            variantPrice.text(`${modalPrice ? modalPrice +` ${currencySymbol}` : `0 ${currencySymbol}`}`);
            variantQty.text(`${modalQty ? modalQty +' Qty available' : '0 Qty available'}`);

            $('.validation-message').remove();
            function removeValidationMessages() {
                $('.validation-message').fadeOut('fast', function () {
                    $(this).remove();
                });
            }
            if (!modalPrice) {
                $('.validationMessage').after('<span class="validation-message text-danger mt-0">Please enter Price.</span>');
                setTimeout(removeValidationMessages, 10000);
                return;
            }

        });




        //-------------------------functions-------------------------//

        function renderVariantFromLocalStorage() {
            $('#generate-variant-options').html('');
            var newAraaar = JSON.parse(localStorage.getItem('variantsItem')) ?? [];
            var combinations = createCombinations(newAraaar)
            $('#createdOptionValue').html('');

            var $createHTMLCombinationArr = []
            combinations.forEach(combination => {
                let htmlCode = createHTMLCombination(combination);
                let makeComObj = {
                    price: 0,
                    compare_price: 0,
                    qty: 0,
                    cost_per_item: 0,
                    profit: 0,
                    margin: 0,
                }
                makeComObj.variants = {};

                let makeComObj_variant_name = ``;
                Object.keys(combination).forEach((key, index, array) => {
                    makeComObj_variant_name += `${combination[key] || ""}`;
                    if (index < array.length - 1) {
                        makeComObj_variant_name += ' / ';
                    }
                    makeComObj.variants[key] = combination[key];
                });
                makeComObj.variant_name = makeComObj_variant_name;

                let combOjb = createHTMLCombinationObj(combination);
                $createHTMLCombinationArr.push(combOjb)

                localStorage.setItem('variantsComObj', JSON.stringify($createHTMLCombinationArr));
                $('#createdOptionValue').append(htmlCode);
            });

            let $html = ``;

            newAraaar.map(function (item, outerIndex) {
                $html += `<div class="variants-option variants-listed p-3 mt-2">
                                            <div class="variants-option-box d-flex align-items-center justify-content-between" id="variants-option-box-edit">
                                                <div class="variant-icon d-flex align-items-center">
                                                    <div class="variants-button me-3">
                                                        <button type="button"><i class="fa-solid fa-braille"></i></button>
                                                    </div>
                                                    <div class="variants-color">
                                                        <h5>${Object.keys(item)}</h5> <div class="d-flex flex-wrap">`;

                Object.values(item).forEach(function (innerArray) {
                    innerArray.forEach(function (subItem) {
                        $html += `<span>${subItem.varient_name}</span>`;
                    });
                });
                $html += `</div>
                        </div>
                    </div>
                        <div class="variants-edit-btn">
                            <button type="button" id="generated-variant-options-edit">edit</button>
                        </div>
                    </div>
                </div>`;
            })
            $('#generate-variant-options').append($html);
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


        // Function to create a matrix from the given data
        function createCombinations(data) {
            const combinations = [];
            data.forEach(category => {
                const key = Object.keys(category)[0];
                const variants = category[key];
                if (combinations.length === 0) {
                    combinations.push(...variants.map(variant => ({[key]: variant.varient_name})));
                } else {
                    const newCombinations = [];
                    combinations.forEach(combination => {
                        variants.forEach(variant => {
                            newCombinations.push({...combination, [key]: variant.varient_name});
                        });
                    });
                    combinations.length = 0;
                    combinations.push(...newCombinations);
                }
            });
            return combinations;
        }



        // Function to create HTML code for a single combination
        function createHTMLCombination(combination) {
            const combinationObj = JSON.stringify(combination);
            let combinationName = ''
            let htmlCode = '';

            Object.keys(combination).forEach((key, index, array) => {
                combinationName += combination[key];
                if (index < array.length - 1) {
                    combinationName += ' / ';
                }
            });

            htmlCode += `<div class="variants">
                            <div class="variants-box d-flex flex-wrap align-items-center justify-content-between">
                                <div class="variants-check">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                                    </div>
                                </div>
                                <div class="variant-content d-flex align-items-center">
                                    <div class="variants-name">${combinationName}</div>
                                </div>
                                <div class="variants-details">
                                    <div class="variants-prize">
                                        <p>0 ${currencySymbol}</p>
                                    </div>
                                    <div class="variants-location">
                                        <p>0 Qty available</p>
                                    </div>
                                </div>
                                <div class="variants-details">
                                    <button type='button' class="combination-modal" data-all-variant="${combinationObj}" data-toggle="modal" data-target="#combinationModals">Edit</button>
                                </div>
                            </div>
                        </div>`;
            return htmlCode;
        }


        // Function to create HTML combination object
        function createHTMLCombinationObj(combination, makeComObj = null) {
            if (makeComObj == null) {
                let makeComObj = {
                    price: 0,
                    compare_price: 0,
                    qty: 0,
                    cost_per_item: 0,
                    profit: 0,
                    margin: 0,
                }
                makeComObj.variants = {};

                let makeComObj_variant_name = ``;
                Object.keys(combination).forEach((key, index, array) => {
                    makeComObj_variant_name += `${combination[key] || ""}`;
                    if (index < array.length - 1) {
                        makeComObj_variant_name += ' / ';
                    }
                    makeComObj.variants[key] = combination[key];
                });
                makeComObj.variant_name = makeComObj_variant_name;

                return makeComObj;
            }

            return makeComObj;
        }


        // Function to update modal content with combination details
        function updateModalContent(combinationDetails) {
            let priceValue = $('#price').val();
            $('#exampleModalLabel2').text(`Edit Variant : ${combinationDetails.join('/')}`);
            $('#combinationModals').data('variantName', combinationDetails.join(''));

            let variantsComObj = JSON.parse(localStorage.getItem('variantsComObj')) || [];
            let variantName = $('#combinationModals').data('variantName');
            let variantToUpdate = variantsComObj.find(function (variant) {
                return variant.variant_name === variantName;
            });
            if (variantToUpdate) {
                $('#modalPrice').val(variantToUpdate.price);
                $('#modalComparePrice').val(variantToUpdate.compare_price);
                $('#modalCostPerItem').val(variantToUpdate.cost_per_item);
                $('#modalProfit').val(variantToUpdate.profit);
                $('#modalMargin').val(variantToUpdate.margin);
                $('#modalQty').val(variantToUpdate.qty);
            }
            //for Cost per item
            updateCostAndProfit('#modalPrice', '#modalCostPerItem', '#modalProfit', '#modalMargin')
        }


    </script>
@endpush



