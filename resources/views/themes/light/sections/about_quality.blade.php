<!-- about-quality -->
<section class="about-quality">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="common-title">
                    <h3>@lang($about_quality['single']['title'])</h3>
                </div>
            </div>
        </div>
        <div class="row">
            @foreach($about_quality['multiple'] as $item)
                <div class="col-lg-3 col-md-6">
                <div class="about-quality-single">
                    <div class="about-quality-single-inner">
                        <div class="about-quality-single-icon">
                            <img src="{{ getFile($item['media']->image->driver, $item['media']->image->path) }}" alt="icon">
                        </div>
                        <div class="about-quality-single-content">
                            <h5>@lang($item['title'])</h5>
                            <p>@lang($item['sub_title'])</p>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
<!-- about-quality -->
