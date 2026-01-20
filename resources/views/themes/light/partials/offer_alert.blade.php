
<div class="header-top">
    <div class="container">
        <div class="header-top-inner">
            <div class="social-area">
                <ul>
                    <li><a href="{{ $footerContent->contentDetails[0]->description->facebook_link }}"><i class="fa-brands fa-facebook-f"></i></a></li>
                    <li><a href="{{ $footerContent->contentDetails[0]->description->twitter_link }}"><i class="icon-x-twitter"></i></a></li>
                    <li><a href="{{ $footerContent->contentDetails[0]->description->pinterest_link }}"><i class="fa-brands fa-pinterest-p"></i></a></li>
                    <li><a href="{{ $footerContent->contentDetails[0]->description->linkedin_in_link }}"><i class="fa-brands fa-linkedin-in"></i></a></li>
                </ul>
            </div>
            <div class="header-top-coupon">
                <p class="mb-0">{{ $content->contentDetails[0]->description->title }} <span href="javascript:void(0);">@lang($content->contentDetails[0]->description->sub_title)</span></p>
            </div>
            <div class="header-top-end">
                <i class="fa-light fa-globe"></i>
                <div class="language">
                    <select class="mr_selectpicker nice-select" name="make" id="languageChange">
                        @foreach($languages as $language)
                            <option value="{{ $language->short_name }}"
                                    data-route = {{ route('language', $language->short_name) }}
                                    {{ session()->get('lang') == $language->short_name ? 'selected' : '' }}>@lang($language->name)</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>
</div>



@push('script')
    <script>
        $(document).on('change', '#languageChange', function (e) {
            e.preventDefault();
            let route = $(this).find('option:selected').data('route');


            $.ajax({
                url: route,
                type: 'get',
                async: false,
                success: function (response) {
                    location.reload();
                }
            });

        });
    </script>
@endpush

