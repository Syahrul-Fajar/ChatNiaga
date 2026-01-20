@extends($theme . 'layouts.app')
@section('title',trans('Blogs'))
@section('content')
    <section class="blog-list">
        <div class="container">
            <div class="row">
                <div class="col-lg-9">
                    @forelse($blogs as $blog)
                        <div class="blog-single">
                            <div class="blog-single-image">
                                <a href="{{ route('blog.details', ['slug' => optional($blog->details)->slug]) }}" class="blogViewContent"
                                   data-id="{{ $blog->id }}"
                                   data-title="{{ optional($blog->details)->title }}"
                                   data-category="{{ optional($blog->category)->name }}">
                                    <img src="{{getFile($blog->blog_image_driver, $blog->blog_image)}}" alt="image">
                                </a>
                            </div>
                            <div class="blog-single-content">
                                <div class="blog-single-content-subtitle">
                                    <h6 class="bg-2">@lang(optional(optional($blog->category)->details)->name)</h6>
                                    <p><i class="fa-light fa-calendar-days"></i> {{ dateTime($blog->created_at) }}</p>
                                </div>
                                <div class="blog-single-content-title">
                                    <a href="{{ route('blog.details', ['slug' => optional($blog->details)->slug]) }}" class="blogViewContent"
                                       data-id="{{ $blog->id }}"
                                       data-title="{{ optional($blog->details)->title }}"
                                       data-category="{{ optional(optional($blog->category)->details)->name }}">@lang(optional($blog->details)->title)</a>
                                    <p>{!! \Illuminate\Support\Str::limit(strip_tags(optional($blog->details)->description), 270) !!}</p>
                                </div>
                                <div class="blog-single-content-btn">
                                    <a href="{{ route('blog.details', ['slug' => optional($blog->details)->slug]) }}" class="blogViewContent"
                                       data-id="{{ $blog->id }}"
                                       data-title="{{ optional($blog->details)->title }}"
                                       data-category="{{ optional(optional($blog->category)->details)->name }}">@lang('Read More')</a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center">
                            <img class="w-75" src="{{ asset($themeTrue . 'img/empty.svg') }}" />
                            <h5>@lang('There isn\'t found anything.')</h5>
                        </div>
                    @endforelse

                </div>

                <div class="col-lg-3">
                    <div class="blog-list-right-container">
                        <div class="blog-list-right-form">
                            <form action="{{ route('blog') }}" method="get">
                                <input type="search" name="search" placeholder="@lang('Search here...')" value="{{ request('search') }}">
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
                                        <li>
                                            <a href="{{ route('blog', ['category'=>optional($category->details)->slug]) }}">@lang($category->details->name)</a><p>({{ $category->blog_count }})</p>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        <div class="blog-list-right-content">
                            <div class="blog-list-right-title">
                                <h5>@lang('Recent Post')</h5>
                            </div>
                            <div class="blog-list-right-recent-post">
                                @forelse($recents as $recent)
                                    <div class="recent-post-single">
                                        <div class="recent-post-image">
                                            <img src="{{getFile($recent->blog_image_driver, $recent->blog_image)}}" alt="">
                                        </div>
                                        <div class="recent-post-content">
                                            <p><i class="fa-light fa-calendar-days"></i> {{ dateTime($recent->created_at) }}</p>
                                            <a href="{{ route('blog.details', ['slug' => optional($recent->details)->slug]) }}" class="blogViewContent"
                                               data-id="{{ $recent->id }}"
                                               data-title="{{ optional($recent->details)->title }}"
                                               data-category="{{ optional(optional($recent->category)->details)->name }}">@lang(optional($recent->details)->title)</a>
                                        </div>
                                    </div>
                                @empty
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-12">
                    <div class="paigination">
                        <ul>
                            {{ $blogs->appends($_GET)->links($theme.'partials.pagination') }}
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('script')
    <script>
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

