
<section class="blog">
<div class="container">
        <div class="common-title">
            <h3>{{ $blog['single']['heading'] }}</h3>
        </div>
        <div class="row">
            @foreach($blog['multiple'] as $blog)
                <div class="col-lg-3 col-md-6">
                <div class="blog-single wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                    <div class="blog-single-image">
                        <a href="{{ route('blog.details', ['slug' => optional($blog->details)->slug]) }}" class="blogViewContent"
                           data-id="{{ $blog->id }}"
                           data-title="{{ optional($blog->details)->title }}"
                           data-category="{{ optional(optional($blog->category)->details)->name }}">
                            <img src="{{ getFile($blog->blog_image_driver, $blog->blog_image) }}" alt="">
                        </a>
                    </div>
                    <div class="blog-single-content">
                        <div class="blog-single-content-subtitle">
                            <h6 class="{{getDynamicClass(optional($blog->category)->id)}}">{{ optional(optional($blog->category)->details)->name }}</h6>
                            <p><i class="fa-light fa-calendar-days"></i> {{ dateTime($blog->created_at) }}</p>
                        </div>
                        <div class="blog-single-content-title">
                            <a href="{{ route('blog.details', ['slug' => optional($blog->details)->slug]) }}" class="blogViewContent"
                               data-id="{{ $blog->id }}"
                               data-title="{{ optional($blog->details)->title }}"
                               data-category="{{ optional(optional($blog->category)->details)->name }}">{{ Str::limit(optional($blog->details)->title, 26,'') }}</a>
                        </div>
                        <div class="blog-single-content-btn">
                            <a href="{{ route('blog.details', ['slug' => optional($blog->details)->slug]) }}" class="blogViewContent"
                               data-id="{{ $blog->id }}"
                               data-title="{{ optional($blog->details)->title }}"
                               data-category="{{ optional(optional($blog->category)->details)->name }}">
                                @lang('Read More')
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<script src="{{ asset($themeTrue . 'js/jquery.min.js') }}"></script>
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
