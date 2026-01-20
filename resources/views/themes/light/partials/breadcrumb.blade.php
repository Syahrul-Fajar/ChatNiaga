
@if(isset($pageSeo) && $pageSeo['breadcrumb_image'])
    <section class="common-banner">
        <div class="bg-layer" style="background: url({{ @$pageSeo['breadcrumb_image'] }});"></div>
        <div class="container">
            <div class="common-banner-content">
                <div class="common-banner-content-inner">
                    <h2>@lang($pageSeo['page_title'])</h2>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{url('/')}}">@lang('Home')</a></li>
                        @if(isset($pageSeo['sub_title']))
                            <li class="breadcrumb-item hover">
                                <a href="{{ @$pageSeo['sub_title_url'] }}">@lang(@$pageSeo['sub_title'])</a>
                            </li>
                        @endif
                        @if(isset($pageSeo['categoryName']))
                            <li class="breadcrumb-item hover">
                                <a href="#">@lang(@$pageSeo['categoryName'])</a>
                            </li>
                        @endif
                        @if(isset($pageSeo['subcategoryName']))
                            <li class="breadcrumb-item hover">
                                <a href="#">@lang(@$pageSeo['subcategoryName'])</a>
                            </li>
                        @endif
                        <li class="breadcrumb-item active">@lang($pageSeo['page_title'])</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
@endif


