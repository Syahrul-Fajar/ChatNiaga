<footer class="main-footer footer-style-1">
    <div class="container">
        <div class="footer-top">
            <div class="row">
                <div class="col-xl-3 col-lg-4 col-md-4">
                    <div class="footer-widget logo-widget wow fadeInUp" data-wow-delay="300ms" data-wow-duration="1500ms">
                        <div class="logo-widget-inner">
                            <div class="footer-logo">
                                <a href="{{ url('/') }}">
                                    <img src="{{ getFile(basicControl()->admin_dark_mode_logo_driver, basicControl()->admin_dark_mode_logo) }}" alt="logo">
                                </a>
                            </div>
                            <div class="footer-location">
                                <div class="location">
                                    <p>@lang($content->contentDetails[0]->description->about_company)</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-2 col-md-4">
                    <div class="footer-widget link-widget wow fadeInUp" data-wow-delay="400ms" data-wow-duration="1500ms">
                        <h6>@lang('Useful Links')</h6>
                        <ul class="footer-widget-list">
                                @foreach(getFooterMenuData('useful_link') ?? [] as $list)
                                    {!! $list !!}
                                @endforeach
                        </ul>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-3 col-md-4">
                    <div class="footer-widget company-widget wow fadeInUp" data-wow-delay="500ms" data-wow-duration="1500ms">
                        <h6>@lang('Support Links')</h6>
                        <ul class="footer-widget-list">
                                @foreach(getFooterMenuData('support_link') ?? [] as $list)
                                    {!! $list !!}
                                @endforeach
                        </ul>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-3 col-md-4">
                    <div class="footer-widget trade-widget wow fadeInUp" data-wow-delay="500ms" data-wow-duration="1500ms">
                        <div>
                            <h6>@lang('Company Info')</h6>
                            <ul class="footer-widget-list">
                                <li><a href="javascript:void(0)">@lang('Alamat: '.$content->contentDetails[0]->description->address)</a> </li>
                                <li><a href="javascript:void(0)">@lang('Nomor: '.$content->contentDetails[0]->description->phone)</a> </li>
                                <li><a href="javascript:void(0)">@lang('Email: '.$content->contentDetails[0]->description->email)</a> </li>
                            </ul>
                            <div class="social-area">
                                <ul>
                                    <li><a href="{{ $content->contentDetails[0]->description->facebook_link }}"><i class="fa-brands fa-facebook-f"></i></a></li>
                                    <li><a href="{{ $content->contentDetails[0]->description->messenger_link }}"><i class="fa-brands fa-facebook-messenger"></i></a></li>
                                    <li><a href="{{ $content->contentDetails[0]->description->twitter_link }}"><i class="icon-x-twitter"></i></a></li>
                                    <li><a href="{{ $content->contentDetails[0]->description->pinterest_link }}"><i class="fa-brands fa-pinterest-p"></i></a></li>
                                    <li><a href="{{ $content->contentDetails[0]->description->linkedin_in_link }}"><i class="fa-brands fa-linkedin-in"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="copyright-container">
        <div class="container ">
            <div class="footer-copyright">
                <p>{{ $content->contentDetails[0]->description->copyright_date }} <a href="{{ url('/') }}">{{ $content->contentDetails[0]->description->company_name }}</a> {{ $content->contentDetails[0]->description->copyright_text }}</p>
                <div class="bank-card">
                    @if(getFooterMenuData('footer_bottom_link') != null)
                        @php
                            $footerLinks = getFooterMenuData('footer_bottom_link');
                            $count = count($footerLinks);
                        @endphp
                        @foreach($footerLinks as $index => $list)
                            {!! $list !!}
                            @if($index < $count - 1)
                                <span>|</span>
                            @endif
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
</footer>

