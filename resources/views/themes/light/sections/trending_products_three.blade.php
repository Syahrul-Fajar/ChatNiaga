
<section class="trending-electronics">
    <div class="container">
        <div class="common-title">
            <h3>@lang($trending_products_three['single']['title'])</h3>
        </div>
        <div class="quote-tab">
            <!--Start Quote Tab Button-->
            <div class="quote-tab__button">
                <ul class="tabs-button-box">
                    <li data-tab="#quote1" class="tab-btn-item">
                        <div class="quote-tab__button-inner">
                            <h6>@lang('Featured')</h6>
                        </div>
                    </li>
                    <li data-tab="#quote2" class="tab-btn-item active-btn-item">
                        <div class="quote-tab__button-inner">
                            <h6>@lang('New Arrival')</h6>
                        </div>
                    </li>
                    <li data-tab="#quote3" class="tab-btn-item">
                        <div class="quote-tab__button-inner">
                            <h6>@lang('Best Seller')</h6>
                        </div>
                    </li>
                </ul>
            </div>
            <!--End Quote Tab Button-->

            <!--Start Tabs Content Box-->
            <div class="tabs-content-box wow fadeInUp"  data-wow-delay="100ms">

                <!--Start Tab1-->
                @include($theme .'sections.partials.home_three.feature_product')
                <!--End Tab1-->

                <!--Start Tab2-->
                @include($theme .'sections.partials.home_three.latest_collection')
                <!--End Tab2-->

                <!--Start Tab3-->
                @include($theme .'sections.partials.home_three.best_selling')
                <!--End Tab3-->

            </div>
            <!--End Tabs Content Box-->

        </div>
    </div>
</section>

<script src="{{ asset($themeTrue . 'js/jquery.min.js') }}"></script>
<script>
    $(document).on('click', '.productViewContent', function (){
        let id = $(this).data('id');
        let title = $(this).data('title');
        let price = $(this).data('price');
        let category = $(this).data('category');
        fbq('track', 'ViewContent', {
            content_name: title,
            content_category: category,
            content_ids: [id],
            content_type: 'product',
            value: price,
            currency: @json(basicControl()->base_currency),
        });
    })
</script>

