
<!-- Navbar Vertical -->
<aside class="js-navbar-vertical-aside navbar navbar-vertical-aside navbar-vertical navbar-vertical-fixed navbar-expand-xl navbar-light bg-white navbar-bordered navbar-vertical-aside-initialized">
    <div class="navbar-vertical-container">
        <div class="navbar-vertical-footer-offset">
            <!-- Logo -->
            <a class="navbar-brand" href="javascript:void(0)" aria-label="{{ basicControl()->site_title }}">
                <img class="navbar-brand-logo navbar-brand-logo-auto"
                     src="{{ getFile(basicControl()->logo_driver, basicControl()->logo) }}"
                     alt="{{ basicControl()->site_title }} Logo">
                <img class="navbar-brand-logo-mini"
                     src="{{ getFile(basicControl()->favicon_driver, basicControl()->favicon, true) }}"
                     alt="{{ basicControl()->site_title }} Logo"
                     data-hs-theme-appearance="default">
            </a>
            <!-- End Logo -->

            <!-- Navbar Vertical Toggle -->
            <button type="button" class="js-navbar-vertical-aside-toggle-invoker navbar-aside-toggler">
                <i class="bi-arrow-bar-left navbar-toggler-short-align"
                   data-bs-template='<div class="tooltip d-none d-md-block" role="tooltip"><div class="arrow"></div><div class="tooltip-inner"></div></div>'
                   data-bs-toggle="tooltip"
                   data-bs-placement="right"
                   title="Collapse">
                </i>
                <i
                    class="bi-arrow-bar-right navbar-toggler-full-align"
                    data-bs-template='<div class="tooltip d-none d-md-block" role="tooltip"><div class="arrow"></div><div class="tooltip-inner"></div></div>'
                    data-bs-toggle="tooltip"
                    data-bs-placement="right"
                    title="Expand"
                ></i>
            </button>
            <!-- End Navbar Vertical Toggle -->

            <!-- Content -->
            <div class="navbar-vertical-content">
                <div id="navbarVerticalMenu" class="nav nav-pills nav-vertical card-navbar-nav">
                    <div class="nav-item">
                        <a class="nav-link {{ menuActive(['deliveryman.dashboard']) }}"
                           href="{{ route('deliveryman.dashboard') }}">
                            <i class="bi-house-door nav-icon"></i>
                            <span class="nav-link-title">@lang("Dashboard")</span>
                        </a>
                    </div>


                    <span class="dropdown-header mt-4"> @lang("Orders")</span>
                    <div class="nav-item">
                        <a class="nav-link {{ menuActive(['deliveryman.availableOrders']) }}"
                           href="{{ route('deliveryman.availableOrders') }}" data-placement="left">
                            <i class="bi bi-basket nav-icon"></i>
                            <span class="nav-link-title">@lang("Available For PeekUp")</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a class="nav-link {{ menuActive(['deliveryman.peekup.orders']) }}"
                           href="{{ route('deliveryman.peekup.orders') }}" data-placement="left">
                            <i class="bi bi-basket nav-icon"></i>
                            <span class="nav-link-title">@lang("PeekUp Orders")</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a class="nav-link {{ menuActive(['deliveryman.delivered.orders']) }}"
                           href="{{ route('deliveryman.delivered.orders') }}" data-placement="left">
                            <i class="bi bi-basket nav-icon"></i>
                            <span class="nav-link-title">@lang("Delivered Orders")</span>
                        </a>
                    </div>

                    <small class="bi-three-dots nav-subtitle-replacer"></small>
                    <div class="nav-item">
                        <a class="nav-link dropdown-toggle {{ menuActive(['deliveryman.payout','deliveryman.payout.index'], 3) }}"
                           href="#navbarVerticalTicketMenu"
                           role="button"
                           data-bs-toggle="collapse"
                           data-bs-target="#navbarVerticalTicketMenu"
                           aria-expanded="false"
                           aria-controls="navbarVerticalTicketMenu">
                            <i class="bi bi-cash-stack nav-icon"></i>
                            <span class="nav-link-title">@lang("Payout")</span>
                        </a>
                        <div id="navbarVerticalTicketMenu"
                             class="nav-collapse collapse {{ menuActive(['deliveryman.payout','deliveryman.payout.index'], 2) }}"
                             data-bs-parent="#navbarVerticalTicketMenu">
                            <a class="nav-link {{ menuActive(['deliveryman.payout']) }}"
                               href="{{ route('deliveryman.payout') }}">@lang("Payout")
                            </a>
                            <a class="nav-link {{ menuActive(['deliveryman.payout.index']) }}"
                               href="{{ route('deliveryman.payout.index') }}">@lang("Payout List")</a>
                        </div>
                    </div>
                </div>

                <div class="navbar-vertical-footer">
                    <ul class="navbar-vertical-footer-list">
                        <li class="navbar-vertical-footer-list-item">
                            <span class="dropdown-header pe-0">@lang('Delivery Panel')</span>
                        </li>
                        <li class="navbar-vertical-footer-list-item">
                            <div class="dropdown dropup">
                                <button type="button" class="btn btn-ghost-secondary btn-icon rounded-circle"
                                        id="selectThemeDropdown" data-bs-toggle="dropdown" aria-expanded="false"
                                        data-bs-dropdown-animation></button>
                                <div class="dropdown-menu navbar-dropdown-menu navbar-dropdown-menu-borderless"
                                     aria-labelledby="selectThemeDropdown">
                                    <a class="dropdown-item" href="javascript:void(0)" data-icon="bi-moon-stars"
                                       data-value="auto">
                                        <i class="bi-moon-stars me-2"></i>
                                        <span class="text-truncate"
                                              title="Auto (system default)">@lang("Default")</span>
                                    </a>
                                    <a class="dropdown-item" href="javascript:void(0)" data-icon="bi-brightness-high"
                                       data-value="default">
                                        <i class="bi-brightness-high me-2"></i>
                                        <span class="text-truncate"
                                              title="Default (light mode)">@lang("Light Mode")</span>
                                    </a>
                                    <a class="dropdown-item active" href="javascript:void(0)" data-icon="bi-moon"
                                       data-value="dark">
                                        <i class="bi-moon me-2"></i>
                                        <span class="text-truncate" title="Dark">@lang("Dark Mode")</span>
                                    </a>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</aside>





