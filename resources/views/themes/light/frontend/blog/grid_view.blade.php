@extends($theme . 'layouts.app')
@section('title',trans('Blog'))
@section('content')
    <section class="blog-grid">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="blog-button-group filter-button-group">
                        <button class="active" data-filter="*">@lang('All')</button>
                        @foreach($categories as $category)
                            <button data-filter=".{{ $category->id }}">@lang(optional($category->details)->name)</button>
                        @endforeach

                    </div>
                </div>
            </div>
            <div class="blog-grid-container">
                <div class="row listing-row">
                    @foreach($blogs as $blog)
                        <div class="col-lg-3 col-md-6 grid-item {{ $blog->category_id }}">
                            <div class="blog-single">
                                <div class="blog-single-image">
                                    <a href="{{ route('blog.details', ['slug' => $blog->details->slug]) }}" class="blogViewContent"
                                       data-id="{{ $blog->id }}"
                                       data-title="{{ optional($blog->details)->title }}"
                                       data-category="{{ optional(optional($blog->category)->details)->name }}">
                                        <img src="{{getFile($blog->blog_image_driver, $blog->blog_image)}}" alt="image">
                                    </a>
                                </div>
                                <div class="blog-single-content">
                                    <div class="blog-single-content-subtitle">
                                        <h6 class="bg-2">@lang(optional(optional($blog->category)->details)->name)</h6>
                                        <p><i class="fa-light fa-calendar-days"></i> {{ dateTime($blog->created_at) }}</p>
                                    </div>
                                    <div class="blog-single-content-title">
                                        <a href="{{ route('blog.details', ['slug' => $blog->details->slug]) }}" class="blogViewContent"
                                           data-id="{{ $blog->id }}"
                                           data-title="{{ optional($blog->details)->title }}"
                                           data-category="{{ optional(optional($blog->category)->details)->name }}">
                                            {!! \Illuminate\Support\Str::limit(strip_tags(optional($blog->details)->title), 25) !!}
                                        </a>
                                    </div>
                                    <div class="blog-single-content-btn">
                                        <a href="{{ route('blog.details', ['slug' => $blog->details->slug]) }}" class="blogViewContent"
                                           data-id="{{ $blog->id }}"
                                           data-title="{{ optional($blog->details)->title }}"
                                           data-category="{{ optional(optional($blog->category)->details)->name }}">@lang('Read More')</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection

@push('js-lib')
    <script src="{{ asset($themeTrue . 'js/isotope.js') }}"></script>
@endpush

@push('script')
    <script>
        $(document).ready(function(){
            if($('.blog-grid').length){
                var $grid = $('.listing-row').isotope({
                    itemSelector: '.grid-item',
                    percentPosition: true,
                    masonry: {
                        columnWidth: '.grid-item'
                    }
                });

                // filter items on button click
                $('.filter-button-group').on('click', 'button', function() {
                    var filterValue = $(this).attr('data-filter');
                    let a = $grid.isotope({ filter: filterValue });
                });

                // active class
                $('.filter-button-group button').on('click', function(event){
                    $(this).siblings('.active').removeClass('active');
                    $(this).addClass('active');
                    event.preventDefault();
                });
            }
        });

        $(document).on('click', '.blogViewContent', function (){
            let id = $(this).data('id');
            let title = $(this).data('title');
            let category = $(this).data('category');
            fbq('track', 'ViewContent', {
            content_name: title,
            content_category: category,
            content_ids: [id],
            content_type: 'blog',
            });
        })
    </script>
@endpush

