<!-- about us -->
<section class="about-us">
    <div class="container">
        @foreach(collect($about['multiple'])->toArray() as $item)
            <div class="about-us-top-container mb-3">
                <div class="row">
                    @if($loop->odd)
                        <div class="col-lg-6">
                            <div class="about-us-title">
                                <h6>{{ $item['Sub_title'] }}</h6>
                                <h3>{{ $item['title'] }}</h3>
                            </div>
                            <div class="about-us-content">
                                <p>@lang($item['description'])</p>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="about-us-image">
                                <img src="{{ getFile($item['media']->image->driver, $item['media']->image->path) }}" alt="">
                            </div>
                        </div>
                    @else
                        <div class="col-lg-6">
                            <div class="about-us-image">
                                <img src="{{ getFile($item['media']->image->driver, $item['media']->image->path) }}" alt="">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="about-us-title">
                                <h6>{{ $item['Sub_title'] }}</h6>
                                <h3>{{ $item['title'] }}</h3>
                            </div>
                            <div class="about-us-content">
                                <p>@lang($item['description'])</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach

    </div>
</section>
<!-- about us -->



