<!-- newsletter -->

<section class="newsletter">
    <div class="newsletter-shape">
        <img src="{{ asset($themeTrue.'img/shape/news-letter.svg') }}" alt="">
    </div>
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="newsletter-title">
                    <h3>@lang($news_letter['single']['title'])</h3>
                    <p>@lang($news_letter['single']['sub_title'])</p>
                </div>
            </div>
            <div class="col-lg-6 d-flex align-items-center justify-content-end">
                <div class="newsletter-form">
                    <form action="{{ route('subscribe') }}" method="post">
                        @csrf
                        <input type="email" name="email" class="newsletter-mail subscribeValue" placeholder="Enter your email..." required>
                        <button type="submit" id="button-addon2" class="SubscribeTrack btn-1">@lang('subscribe')</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- newsletter -->

<script src="{{ asset($themeTrue . 'js/jquery.min.js') }}"></script>
<script>
    $(document).on('click', '.SubscribeTrack', function (){
        let value = $('.subscribeValue').val();
        fbq('track', 'Subscribe', {
            content_value: value,
            content_type: 'subscribe',
        });
    })
</script>
