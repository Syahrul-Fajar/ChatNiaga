
<!-- Navbar Vertical -->
<aside
    class="js-navbar-vertical-aside navbar navbar-vertical-aside navbar-vertical navbar-vertical-fixed navbar-expand-xl {{in_array(session()->get('themeMode'), [null, 'auto'] )?  'navbar-dark bg-dark navbar-vertical-aside-initialized' : 'navbar-light bg-white'}}">
    <div class="navbar-vertical-container">
        <div class="navbar-vertical-footer-offset">
            <!-- Logo -->
            <a class="navbar-brand" href="{{ url('/') }}" aria-label="{{ basicControl()->site_title }}">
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
                        <a class="nav-link {{ menuActive(['user.dashboard']) }}"
                           href="{{ route('user.dashboard') }}">
                            <i class="bi-house-door nav-icon"></i>
                            <span class="nav-link-title">@lang("Dashboard")</span>
                        </a>
                    </div>

                    @if(Auth::user()->customer_type == 1)
                        <div class="nav-item">
                            <a class="nav-link {{ menuActive(['user.analytics']) }}"
                               href="{{ route('user.analytics') }}" data-placement="left">
                                <i class="bi bi-card-list nav-icon"></i>
                                <span class="nav-link-title">@lang("Analytics")</span>
                            </a>
                        </div>
                    @endif

                    @if(Auth::user()->customer_type == 0)
                        <span class="dropdown-header mt-2"> @lang("Transactions")</span>
                        <div class="nav-item">
                            <a class="nav-link {{ menuActive(['user.payment.log']) }}"
                               href="{{ route('user.payment.log') }}">
                                <i class="bi bi-cash nav-icon"></i>
                                <span class="nav-link-title">@lang("Payment Log")</span>
                            </a>
                        </div>
                    @endif

                    @if(Auth::user()->customer_type == 1)
                        <span class="dropdown-header mt-2"> @lang("Product Setting")</span>
                        <div class="nav-item">
                            <a class="nav-link {{ menuActive(['user.products.list','user.products.create','user.products.edit','user.products.seo']) }}" id="clearAllLocalStorage"
                               href="{{ route('user.products.list') }}" data-placement="left">
                                <i class="fa-light fa-list nav-icon"></i>
                                <span class="nav-link-title">@lang("Products")</span>
                            </a>
                        </div>
                        <div class="nav-item">
                            <a class="nav-link {{ menuActive(['user.products.outOfStock']) }}"
                               href="{{ route('user.products.outOfStock') }}" data-placement="left">
                                <i class="fa-light fa-cubes nav-icon"></i>
                                <span class="nav-link-title">@lang("Out of Stock")</span>
                            </a>
                        </div>
                        <div class="nav-item">
                            <a class="nav-link {{ menuActive(['user.product.order', 'user.product.order.single.view']) }}"
                               href="{{ route('user.product.order') }}" data-placement="left">
                                <i class="bi-cart3 nav-icon"></i>
                                <span class="nav-link-title">@lang("Online Orders")</span>
                            </a>
                        </div>

                        <span class="dropdown-header mt-2"> @lang("POS Manage")</span>
                        <div class="nav-item">
                            <a class="nav-link {{ menuActive(['user.pos']) }}"
                               href="{{ route('user.pos') }}" data-placement="left">
                                <i class="bi-cart3 nav-icon"></i>
                                <span class="nav-link-title">@lang("POS")</span>
                            </a>
                        </div>

                        <div class="nav-item">
                            <a class="nav-link {{ menuActive(['user.pos.order']) }}"
                               href="{{ route('user.pos.order') }}" data-placement="left">
                                <i class="bi-cart3 nav-icon"></i>
                                <span class="nav-link-title">@lang("POS Orders")</span>
                            </a>
                        </div>

                        <span class="dropdown-header mt-2"> @lang("Customers")</span>
                        <div class="nav-item">
                            <a class="nav-link {{ menuActive(['user.customer.list']) }}"
                               href="{{ route('user.customer.list') }}" data-placement="left">
                                <i class="bi-people nav-icon"></i>
                                <span class="nav-link-title">@lang("Customers")</span>
                            </a>
                        </div>
                    @endif

                    <span class="dropdown-header mt-2"> @lang("Orders")</span>
                    <div class="nav-item">
                        <a class="nav-link {{ menuActive(['user.order.list', 'user.order.single.view']) }}"
                           href="{{ route('user.order.list') }}" data-placement="left">
                            <i class="bi bi-cart3 nav-icon"></i>
                            <span class="nav-link-title">@lang("My Order List")</span>
                        </a>
                    </div>

                    <span class="dropdown-header mt-2"> @lang("Payout Manage")</span>
                    <small class="bi-three-dots nav-subtitle-replacer"></small>
                    <div class="nav-item">
                        <a class="nav-link dropdown-toggle {{ menuActive(['user.payout','user.payout.index'], 3) }}"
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
                             class="nav-collapse collapse {{ menuActive(['user.payout','user.payout.index'], 2) }}"
                             data-bs-parent="#navbarVerticalTicketMenu">
                            <a class="nav-link {{ menuActive(['user.payout']) }}"
                               href="{{ route('user.payout') }}">@lang("Payout")
                            </a>
                            <a class="nav-link {{ menuActive(['user.payout.index']) }}"
                               href="{{ route('user.payout.index') }}">@lang("Payout List")</a>
                        </div>
                    </div>

                    <span class="dropdown-header mt-2"> @lang("Ticket Panel")</span>
                    <small class="bi-three-dots nav-subtitle-replacer"></small>
                    <div class="nav-item">
                        <a class="nav-link {{ menuActive(['user.ticket.list', 'user.ticket.create', 'user.ticket.view']) }}"
                           href="{{ route('user.ticket.list') }}" data-placement="left">
                            <i class="fa-light fa-headset nav-icon"></i>
                            <span class="nav-link-title">@lang("Support Tickets")</span>
                        </a>
                    </div>

                    <span class="dropdown-header mt-2"> @lang("Setting")</span>
                    <small class="bi-three-dots nav-subtitle-replacer"></small>
                    <div class="nav-item">
                        <a class="nav-link {{ menuActive(['user.twostep.security']) }}"
                           href="{{ route('user.twostep.security') }}" data-placement="left">
                            <i class="bi bi-lock nav-icon"></i>
                            <span class="nav-link-title">@lang("2FA Security")</span>
                        </a>
                    </div>

                    <small class="bi-three-dots nav-subtitle-replacer"></small>
                    <div class="nav-item">
                        <a class="nav-link {{ menuActive(['user.notification.permission']) }}"
                           href="{{ route('user.notification.permission') }}" data-placement="left">
                            <i class="bi bi-bell nav-icon"></i>
                            <span class="nav-link-title">@lang("Notification Settings")</span>
                        </a>
                    </div>

                </div>


                <div class="navbar-vertical-footer">
                    <ul class="navbar-vertical-footer-list">
                        <li class="navbar-vertical-footer-list-item">
                            <span class="dropdown-header p-0">{{ Auth::user()->customer_type == 1 ? 'Vendor Panel' : 'Customer Panel' }}</span>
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




