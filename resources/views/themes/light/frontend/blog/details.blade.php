@extends($theme . 'layouts.app')
@section('title',trans('Blog-Details'))
@section('content')
    <!-- blog-details-start -->
    <section class="blog-details">
        <div class="container">
            <div class="row">
                <div class="col-lg-9">
                    <div class="blog-details-left-container">
                        <div class="blog-details-title">
                            <h3>@lang(optional($blog->details)->title)</h3>
                        </div>
                        <div class="blog-details-info">
                            <p><i class="fa-light fa-user"></i> @lang('by Admin')</p>
                            <p><i class="fa-light fa-calendar-days"></i> {{ dateTime(optional($blog->details)->created_at) }}</p>
                        </div>
                        <div class="blog-details-image">
                            <img class="fill-available" src="{{getFile($blog->blog_image_driver, $blog->blog_image)}}" alt="image">
                        </div>
                        <div class="blog-details-article">
                            <p>{!! optional($blog->details)->description !!}</p>
                        </div>
                        <div class="blog-details-tag">
                            <div class="social-area">
                                <ul id="shareBlock">
                                    <li>@lang('Share now : ') </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3">
                    <div class="blog-list-right-container">
                        <div class="blog-list-right-form">
                            <form action="{{ route('blog') }}" method="get">
                                <input type="search" name="search" placeholder="@lang('Search here...')">
                                <button type="submit"><i class="fa fa-search"></i></button>
                            </form>
                        </div>
                        <div class="blog-list-right-content">
                            <div class="blog-list-right-title">
                                <h5>@lang('Categories')</h5>
                            </div>
                            <div class="blog-list-right-categori-list">
                                <ul>
                                    @foreach($categories as $category)
                                        <li><a href="{{ route('blog', ['category'=>$category->details->slug]) }}">@lang($category->details->name)</a><p>({{ $category->blog_count }})</p></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        <div class="blog-list-right-content">
                            <div class="blog-list-right-title">
                                <h5>@lang('Recent Post')</h5>
                            </div>
                            <div class="blog-list-right-recent-post">
                                @foreach($recents as $recent)
                                    <div class="recent-post-single">
                                        <div class="recent-post-image">
                                            <img src="{{ getFile($recent->blog_image_driver, $recent->blog_image) }}" alt="">
                                        </div>
                                        <div class="recent-post-content">
                                            <p><i class="fa-light fa-calendar-days"></i> {{ dateTime($recent->created_at) }}</p>
                                            <a href="{{ route('blog.details', ['slug' => $recent->details->slug]) }}" class="blogViewContent"
                                               data-id="{{ $recent->id }}"
                                               data-title="{{ optional($recent->details)->title }}"
                                               data-category="{{ optional(optional($recent->category)->details)->name }}">@lang(optional($recent->details)->title)</a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- blog-details-end -->
@endsection

@push('script')
    <script>
        $("#shareBlock").socialSharingPlugin({
            urlShare: window.location.href,
            description: $("meta[name=description]").attr("content"),
            title: $("title").text(),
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

