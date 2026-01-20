@extends('admin.layouts.app')
@section('page_title', __('Blog Styles'))
@section('content')
    <div class="content container-fluid" id="blogStyles">
        <div class="page-header">
            <div class="row align-items-end">
                <div class="col-sm">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb breadcrumb-no-gutter">
                            <li class="breadcrumb-item"><a class="breadcrumb-link"
                                                           href="javascript:void(0)">@lang('Dashboard')</a></li>
                            <li class="breadcrumb-item"
                                aria-current="page">@lang("Manage Blog")</li>
                            <li class="breadcrumb-item active"
                                aria-current="page">@lang("Blog Styles")</li>
                        </ol>
                    </nav>
                    <h1 class="page-header-title">@lang("Blog Styles")</h1>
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
                        <input type="radio" class="form-check-input" name="blog_style" value="blog_list_view" id="formControlRadioReverseEg1" @checked(basicControl()->blog_style == 'blog_list_view')>
                         <img class="img-fluid w-100 BlogListLayoutHeight" src="{{asset($themeTrue.'img/blog_style/blog_list_view.jpg')}}"
                              alt="Image Description">
                      </span>
                            </label>
                        </div>
                        <div class="text-center">
                            <h5 class="mb-0 bg-warning p-3">@lang('Blog List View')</h5>
                        </div>
                        <!-- End Card -->
                    </div>

                    <div class="col-sm-6 col-lg-4 mb-3 mb-lg-5">
                        <!-- Card -->
                        <label class="form-control" for="formControlRadioReverseEg2">
                      <span class="form-check">
                        <input type="radio" class="form-check-input" name="blog_style" value="blog_grid_view" id="formControlRadioReverseEg2" @checked(basicControl()->blog_style == 'blog_grid_view')>
                         <img class="img-fluid w-100 BlogListLayoutHeight" src="{{asset($themeTrue.'img/blog_style/blog_grid_view.jpg')}}"
                              alt="Image Description">
                      </span>
                        </label>
                        <div class="text-center">
                            <h5 class="mb-0 bg-warning p-3">@lang('Blog Grid View')</h5>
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
                    Notiflix.Block.standard('#blogStyles');
                    var radioValue = $(this).val();
                    selectBlogStyle(radioValue)
                }
            });
            async function selectBlogStyle(val) {
                let url = "{{ route('admin.select.blog.style', ['val' => ':val']) }}";
                url = url.replace(':val', val);
                await axios.get(url)
                    .then(function (res) {
                        Notiflix.Block.remove('#blogStyles');
                    })
                    .catch(function (error) {

                    });
            }
        });
    </script>
@endpush
