<!-- Navbar Vertical -->
<aside
    class="js-navbar-vertical-aside navbar navbar-vertical-aside navbar-vertical navbar-vertical-fixed navbar-expand-xl {{in_array(session()->get('themeMode'), [null, 'auto'] )?  'navbar-dark bg-dark navbar-vertical-aside-initialized' : 'navbar-light bg-white'}}">
    <div class="navbar-vertical-container">
        <div class="navbar-vertical-footer-offset">
            <!-- Logo -->
            <a class="navbar-brand" href="{{ route('admin.dashboard') }}" aria-label="{{ $basicControl->site_title }}">
                <img class="navbar-brand-logo navbar-brand-logo-auto"
                     src="{{ getFile(in_array(session()->get('themeMode'),['auto',null])?$basicControl->admin_dark_mode_logo_driver : $basicControl->admin_logo_driver, in_array(session()->get('themeMode'),['auto',null])?$basicControl->admin_dark_mode_logo:$basicControl->admin_logo, true) }}"
                     alt="{{ $basicControl->site_title }} Logo"
                     data-hs-theme-appearance="default">

                <img class="navbar-brand-logo"
                     src="{{ getFile($basicControl->admin_dark_mode_logo_driver, $basicControl->admin_dark_mode_logo, true) }}"
                     alt="{{ $basicControl->site_title }} Logo"
                     data-hs-theme-appearance="dark">

                <img class="navbar-brand-logo-mini"
                     src="{{ getFile($basicControl->favicon_driver, $basicControl->favicon, true) }}"
                     alt="{{ $basicControl->site_title }} Logo"
                     data-hs-theme-appearance="default">
                <img class="navbar-brand-logo-mini"
                     src="{{ getFile($basicControl->favicon_driver, $basicControl->favicon, true) }}"
                     alt="Logo"
                     data-hs-theme-appearance="dark">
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

            <!-- Content -->
            <div class="navbar-vertical-content">
                <div id="navbarVerticalMenu" class="nav nav-pills nav-vertical card-navbar-nav">


                    <div class="nav-item">
                        <a class="nav-link {{ menuActive(['admin.dashboard']) }}"
                           href="{{ route('admin.dashboard') }}">
                            <i class="bi-house-door nav-icon"></i>
                            <span class="nav-link-title">@lang("Dashboard")</span>
                        </a>
                    </div>


                    {{--Manage-Product Menu Start--}}
                    <span class="dropdown-header mt-2"> @lang("Product Setting")</span>
                    <small class="bi-three-dots nav-subtitle-replacer"></small>
                    <div class="nav-item">
                        <a class="nav-link dropdown-toggle {{ menuActive(['admin.product.list', 'admin.product.create','admin.product.edit', 'admin.product_categories', 'admin.product_subcategories', 'admin.product_attributes', 'admin.product.coupon'], 3) }}"
                           href="#navbarVerticalManageCategoriesMenu"
                           role="button"
                           data-bs-toggle="collapse"
                           data-bs-target="#navbarVerticalManageCategoriesMenu"
                           aria-expanded="false"
                           aria-controls="navbarVerticalManageCategoriesMenu">
                            <i class="fa-light fa-list nav-icon"></i>
                            <span class="nav-link-title">@lang("Product Setting")</span>
                        </a>
                        <div id="navbarVerticalManageCategoriesMenu"
                             class="nav-collapse collapse {{ menuActive(['admin.product.list', 'admin.product.create','admin.product.edit', 'admin.product_categories', 'admin.product_categories.create','admin.product_categories.edit', 'admin.product_subcategories', 'admin.product_subcategories.create','admin.product_subcategories.edit', 'admin.product_attributes', 'admin.product_attributes.create','admin.product_attributes.edit', 'admin.product.coupon', 'admin.product.coupon.create', 'admin.product.coupon.edit'], 2) }}"
                             data-bs-parent="#navbarVerticalManageCategoriesMenu">

                            <a class="nav-link {{ menuActive(['admin.product.list', 'admin.product.create', 'admin.product.edit']) }}" id="clearAllLocalStorage"
                               href="{{ route('admin.product.list') }}">@lang("Products")
                            </a>

                            <a class="nav-link {{ menuActive(['admin.product_categories', 'admin.product_categories.create', 'admin.product_categories.edit']) }}"
                               href="{{ route('admin.product_categories') }}">@lang("Categories")
                            </a>

                            <a class="nav-link {{ menuActive(['admin.product_subcategories' , 'admin.product_subcategories.create', 'admin.product_subcategories.edit']) }}"
                               href="{{ route('admin.product_subcategories') }}">@lang("Sub Categories")
                            </a>

                            <a class="nav-link {{ menuActive(['admin.product_attributes' , 'admin.product_attributes.create', 'admin.product_attributes.edit']) }}"
                               href="{{ route('admin.product_attributes') }}">@lang("Variant Attributes")
                            </a>

                            <a class="nav-link {{ menuActive(['admin.product.coupon' , 'admin.product.coupon.create', 'admin.product.coupon.edit']) }}"
                               href="{{ route('admin.product.coupon') }}">@lang("Coupons")
                            </a>
                        </div>
                    </div>

                    {{--Manage-Order Menu Start--}}
                    <span class="dropdown-header mt-2"> @lang("Manage Orders")</span>
                    <small class="bi-three-dots nav-subtitle-replacer"></small>
                    <div class="nav-item">
                        <a class="nav-link dropdown-toggle {{ menuActive(['admin.product.order.list', 'admin.product.order.details.view', 'admin.product.order.invoice', 'admin.refund.orders'], 3) }}"
                           href="#navbarVerticalManageRefundMenu"
                           role="button"
                           data-bs-toggle="collapse"
                           data-bs-target="#navbarVerticalManageRefundMenu"
                           aria-expanded="false"
                           aria-controls="navbarVerticalManageRefundMenu">
                            <i class="fa-light fa-list nav-icon"></i>
                            <span class="nav-link-title">@lang("Manage Orders")</span>
                        </a>
                        <div id="navbarVerticalManageRefundMenu"
                             class="nav-collapse collapse {{ menuActive(['admin.product.order.list', 'admin.product.order.details.view', 'admin.refund.orders', 'admin.refund.order.details.view', 'admin.product.order.invoice'], 2) }}"
                             data-bs-parent="#navbarVerticalManageRefundMenu">
                            <a class="nav-link {{ menuActive(['admin.product.order.list', 'admin.product.order.details.view', 'admin.product.order.invoice']) }}"
                               href="{{ route('admin.product.order.list') }}">@lang("Orders")
                            </a>
                            <a class="nav-link {{ menuActive(['admin.refund.orders', 'admin.refund.order.details.view']) }}"
                               href="{{ route('admin.refund.orders') }}">@lang("Refunds")
                            </a>
                        </div>
                    </div>

                    <span class="dropdown-header mt-2">@lang('Transactions')</span>
                    <small class="bi-three-dots nav-subtitle-replacer"></small>
                    <div class="nav-item">
                        <a class="nav-link {{ menuActive(['admin.transaction']) }}"
                           href="{{ route('admin.transaction') }}" data-placement="left">
                            <i class="bi bi-send nav-icon"></i>
                            <span class="nav-link-title">@lang("Transaction")</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a class="nav-link {{ menuActive(['admin.payout.log']) }}"
                           href="{{ route('admin.payout.log') }}" data-placement="left">
                            <i class="bi bi-wallet2 nav-icon "></i>
                            <span class="nav-link-title">@lang("Withdraw Log")</span>
                        </a>
                    </div>

                    <div class="nav-item">
                        <a class="nav-link {{ menuActive(['admin.payment.log']) }}"
                           href="{{ route('admin.payment.log') }}" data-placement="left">
                            <i class="bi bi-credit-card-2-front nav-icon"></i>
                            <span class="nav-link-title">@lang("Payment Log")</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a class="nav-link {{ menuActive(['admin.payment.pending']) }}"
                           href="{{ route('admin.payment.pending') }}" data-placement="left">
                            <i class="bi bi-cash nav-icon"></i>
                            <span class="nav-link-title">@lang("Payment Request")</span>
                        </a>
                    </div>

                    <span class="dropdown-header mt-2"> @lang("Ticket Panel")</span>
                    <small class="bi-three-dots nav-subtitle-replacer"></small>
                    <div class="nav-item">
                        <a class="nav-link dropdown-toggle {{ menuActive(['admin.ticket', 'admin.ticket.search', 'admin.ticket.view'], 3) }}"
                           href="#navbarVerticalTicketMenu"
                           role="button"
                           data-bs-toggle="collapse"
                           data-bs-target="#navbarVerticalTicketMenu"
                           aria-expanded="false"
                           aria-controls="navbarVerticalTicketMenu">
                            <i class="fa-light fa-headset nav-icon"></i>
                            <span class="nav-link-title">@lang("Support Ticket")</span>
                        </a>
                        <div id="navbarVerticalTicketMenu"
                             class="nav-collapse collapse {{ menuActive(['admin.ticket','admin.ticket.search', 'admin.ticket.view'], 2) }}"
                             data-bs-parent="#navbarVerticalTicketMenu">
                            <a class="nav-link {{ request()->is('admin/tickets/all') ? 'active' : '' }}"
                               href="{{ route('admin.ticket', 'all') }}">@lang("All Tickets")
                            </a>
                            <a class="nav-link {{ request()->is('admin/tickets/answered') ? 'active' : '' }}"
                               href="{{ route('admin.ticket', 'answered') }}">@lang("Answered Ticket")</a>
                            <a class="nav-link {{ request()->is('admin/tickets/replied') ? 'active' : '' }}"
                               href="{{ route('admin.ticket', 'replied') }}">@lang("Replied Ticket")</a>
                            <a class="nav-link {{ request()->is('admin/tickets/closed') ? 'active' : '' }}"
                               href="{{ route('admin.ticket', 'closed') }}">@lang("Closed Ticket")</a>
                        </div>
                    </div>


                    <span class="dropdown-header mt-2">@lang('Subscriber')</span>
                    <small class="bi-three-dots nav-subtitle-replacer"></small>
                    <div class="nav-item">
                        <a class="nav-link {{ menuActive(['admin.subscriber', 'admin.subscriber.sendEmailForm']) }}"
                           href="{{ route('admin.subscriber') }}" data-placement="left">
                            <i class="bi bi-bell nav-icon"></i>
                            <span class="nav-link-title">@lang("Subscriber List")</span>
                        </a>
                    </div>


                    <div class="nav-item">
                        <a class="nav-link {{ menuActive(['admin.chatbot.revenue']) }}"
                           href="{{ route('admin.chatbot.revenue') }}" data-placement="left">
                            <i class="bi bi-graph-up-arrow nav-icon"></i>
                            <span class="nav-link-title">@lang("ChatNiaga Revenue")</span>
                        </a>
                    </div>

                    <div class="nav-item">
                        <a class="nav-link {{ menuActive(['admin.transaction.revenue']) }}"
                           href="{{ route('admin.transaction.revenue') }}" data-placement="left">
                            <i class="bi bi-cash-stack nav-icon"></i>
                            <span class="nav-link-title">@lang("Transaction Revenue")</span>
                        </a>
                    </div>

                    <span class="dropdown-header mt-2"> @lang('Kyc Management')</span>
                    <small class="bi-three-dots nav-subtitle-replacer"></small>
                    <div class="nav-item">
                        <a class="nav-link {{ menuActive(['admin.kyc.form.list','admin.kyc.edit','admin.kyc.create']) }}"
                           href="{{ route('admin.kyc.form.list') }}" data-placement="left">
                            <i class="bi-stickies nav-icon"></i>
                            <span class="nav-link-title">@lang('KYC Setting')</span>
                        </a>
                    </div>

                    <div class="nav-item" {{ menuActive(['admin.kyc.list*','admin.kyc.view'], 3) }}>
                        <a class="nav-link dropdown-toggle collapsed" href="#navbarVerticalKycRequestMenu"
                           role="button"
                           data-bs-toggle="collapse" data-bs-target="#navbarVerticalKycRequestMenu"
                           aria-expanded="false"
                           aria-controls="navbarVerticalKycRequestMenu">
                            <i class="bi bi-person-lines-fill nav-icon"></i>
                            <span class="nav-link-title">@lang("KYC Request")</span>
                        </a>
                        <div id="navbarVerticalKycRequestMenu"
                             class="nav-collapse collapse {{ menuActive(['admin.kyc.list*','admin.kyc.view'], 2) }}"
                             data-bs-parent="#navbarVerticalKycRequestMenu">
                            <a class="nav-link {{ Request::is('admin/kyc/pending') ? 'active' : '' }}"
                               href="{{ route('admin.kyc.list', 'pending') }}">
                                @lang('Pending KYC')
                            </a>
                            <a class="nav-link {{ Request::is('admin/kyc/approve') ? 'active' : '' }}"
                               href="{{ route('admin.kyc.list', 'approve') }}">
                                @lang('Approved KYC')
                            </a>
                            <a class="nav-link {{ Request::is('admin/kyc/rejected') ? 'active' : '' }}"
                               href="{{ route('admin.kyc.list', 'rejected') }}">
                                @lang('Rejected KYC')
                            </a>
                        </div>
                    </div>

                    <span class="dropdown-header mt-2"> @lang("User Panel")</span>
                    <small class="bi-three-dots nav-subtitle-replacer"></small>

                    <div class="nav-item">
                        <a class="nav-link dropdown-toggle {{ menuActive(['admin.users'], 3) }}"
                           href="#navbarVerticalUserPanelMenu"
                           role="button"
                           data-bs-toggle="collapse"
                           data-bs-target="#navbarVerticalUserPanelMenu"
                           aria-expanded="false"
                           aria-controls="navbarVerticalUserPanelMenu">
                            <i class="bi-people nav-icon"></i>
                            <span class="nav-link-title">@lang('User Management')</span>
                        </a>
                        <div id="navbarVerticalUserPanelMenu"
                             class="nav-collapse collapse {{ menuActive(['admin.mail.all.user','admin.users','admin.users.add','admin.user.edit',
                                                                        'admin.user.view.profile','admin.user.transaction','admin.user.payment',
                                                                        'admin.user.payout','admin.user.kyc.list','admin.send.email','admin.vendor.list','admin.customer.list',
                                                                        'admin.delivery.men','admin.delivery.men.create','admin.delivery.men.edit'], 2) }}"
                             data-bs-parent="#navbarVerticalUserPanelMenu">
                            <a class="nav-link {{ menuActive(['admin.users']) }}" href="{{ route('admin.users') }}">
                                @lang('All User')
                            </a>
                            <a class="nav-link {{ menuActive(['admin.customer.list']) }}" href="{{ route('admin.customer.list') }}">
                                @lang('Customers')
                            </a>
                            <a class="nav-link {{ menuActive(['admin.vendor.list']) }}" href="{{ route('admin.vendor.list') }}">
                                @lang('Vendors')
                            </a>
                            <a class="nav-link {{ menuActive(['admin.delivery.men','admin.delivery.men.create','admin.delivery.men.edit']) }}" href="{{ route('admin.delivery.men') }}">
                                @lang('Delivery Men')
                            </a>
                            <a class="nav-link {{ menuActive(['admin.mail.all.user']) }}"
                               href="{{ route("admin.mail.all.user") }}">@lang('Mail To Users')</a>
                        </div>
                    </div>

                    <span class="dropdown-header mt-2"> @lang('SETTINGS PANEL')</span>
                    <small class="bi-three-dots nav-subtitle-replacer"></small>
                    <div class="nav-item">
                        <a class="nav-link {{ menuActive(controlPanelRoutes()) }}"
                           href="{{ route('admin.settings') }}" data-placement="left">
                            <i class="bi bi-gear nav-icon"></i>
                            <span class="nav-link-title">@lang('Control Panel')</span>
                        </a>
                    </div>

                    <div
                        class="nav-item {{ menuActive(['admin.payment.methods', 'admin.edit.payment.methods', 'admin.deposit.manual.index', 'admin.deposit.manual.create', 'admin.deposit.manual.edit'], 3) }}">
                        <a class="nav-link dropdown-toggle"
                           href="#navbarVerticalGatewayMenu"
                           role="button"
                           data-bs-toggle="collapse"
                           data-bs-target="#navbarVerticalGatewayMenu"
                           aria-expanded="false"
                           aria-controls="navbarVerticalGatewayMenu">
                            <i class="bi-briefcase nav-icon"></i>
                            <span class="nav-link-title">@lang('Payment Setting')</span>
                        </a>
                        <div id="navbarVerticalGatewayMenu"
                             class="nav-collapse collapse {{ menuActive(['admin.payment.methods', 'admin.edit.payment.methods', 'admin.deposit.manual.index', 'admin.deposit.manual.create', 'admin.deposit.manual.edit'], 2) }}"
                             data-bs-parent="#navbarVerticalGatewayMenu">
                            <a class="nav-link {{ menuActive(['admin.payment.methods', 'admin.edit.payment.methods',]) }}"
                               href="{{ route('admin.payment.methods') }}">@lang('Payment Gateway')</a>
                            <a class="nav-link {{ menuActive([ 'admin.deposit.manual.index', 'admin.deposit.manual.create', 'admin.deposit.manual.edit']) }}"
                               href="{{ route('admin.deposit.manual.index') }}">@lang('Manual Gateway')</a>
                        </div>
                    </div>
                    <div class="nav-item">
                        <a class="nav-link dropdown-toggle {{ menuActive(['admin.payout.method.list','admin.payout.method.create','admin.manual.method.edit','admin.payout.method.edit','admin.payout.withdraw.days'], 3) }}"
                           href="#navbarVerticalWithdrawMenu"
                           role="button"
                           data-bs-toggle="collapse"
                           data-bs-target="#navbarVerticalWithdrawMenu"
                           aria-expanded="false"
                           aria-controls="navbarVerticalWithdrawMenu">
                            <i class="bi bi-wallet2 nav-icon"></i>
                            <span class="nav-link-title">@lang('Withdraw Setting')</span>
                        </a>

                        <div id="navbarVerticalWithdrawMenu"
                             class="nav-collapse collapse {{ menuActive(['admin.payout.method.list','admin.payout.method.create','admin.manual.method.edit','admin.payout.method.edit','admin.payout.withdraw.days'], 2) }}"
                             data-bs-parent="#navbarVerticalWithdrawMenu">
                            <a class="nav-link {{ menuActive(['admin.payout.method.list','admin.payout.method.create','admin.manual.method.edit','admin.payout.method.edit']) }}"
                               href="{{ route('admin.payout.method.list') }}">@lang('Withdraw Method')</a>

                            <a class="nav-link  {{ menuActive(['admin.payout.withdraw.days']) }}"
                               href="{{ route("admin.payout.withdraw.days") }}">@lang('Withdrawal Days Setup')</a>
                        </div>
                    </div>


                    <!--- Theme Setting-->


                    <!--- start Theme Setting-->
                    <span class="dropdown-header mt-2">@lang("Themes Settings")</span>
                    <small class="bi-three-dots nav-subtitle-replacer"></small>
                    <div id="navbarVerticalThemeMenu">

                        <div class="nav-item">
                            <a class="nav-link dropdown-toggle {{ menuActive(['admin.home.styles', 'admin.product.list.page.styles', 'admin.product.details.page.styles', 'admin.blog.styles'], 3) }}"
                               href="#navbarVerticalLayoutStyleMenu"
                               role="button"
                               data-bs-toggle="collapse"
                               data-bs-target="#navbarVerticalLayoutStyleMenu"
                               aria-expanded="false"
                               aria-controls="navbarVerticalLayoutStyleMenu">
                                <i class="fa-light fa-list nav-icon"></i>
                                <span class="nav-link-title">@lang("Layout Style")</span>
                            </a>
                            <div id="navbarVerticalLayoutStyleMenu"
                                 class="nav-collapse collapse {{ menuActive(['admin.home.styles', 'admin.product.list.page.styles', 'admin.product.details.page.styles', 'admin.blog.styles'], 2) }}"
                                 data-bs-parent="#navbarVerticalLayoutStyleMenu">

                                <a class="nav-link {{ menuActive(['admin.home.styles']) }}"
                                   href="{{ route('admin.home.styles') }}">@lang('Home Styles')</a>

                                <a class="nav-link {{ menuActive(['admin.product.list.page.styles']) }}"
                                   href="{{ route('admin.product.list.page.styles') }}">@lang('Product List Layout')</a>

                                <a class="nav-link {{ menuActive(['admin.product.details.page.styles']) }}"
                                   href="{{ route('admin.product.details.page.styles') }}">@lang('Product Details Layout')</a>

                                <a class="nav-link {{ menuActive(['admin.blog.styles']) }}"
                                   href="{{ route('admin.blog.styles') }}">@lang('Blog Styles')</a>
                            </div>
                        </div>


                        <div class="nav-item">
                            <a class="nav-link {{ menuActive(['admin.page.index','admin.create.page','admin.edit.page']) }}"
                               href="{{ route('admin.page.index', basicControl()->theme) }}"
                               data-placement="left">
                                <i class="fa-light fa-list nav-icon"></i>
                                <span class="nav-link-title">@lang('Pages')</span>
                            </a>
                        </div>

                        <div class="nav-item">
                            <a class="nav-link {{ menuActive(['admin.manage.menu']) }}"
                               href="{{ route('admin.manage.menu') }}" data-placement="left">
                                <i class="bi-folder2-open nav-icon"></i>
                                <span class="nav-link-title">@lang('Manage Menu')</span>
                            </a>
                        </div>
                    </div>

                    @php
                        $segments = request()->segments();
                        $last  = end($segments);
                    @endphp
                    <div class="nav-item">
                        <a class="nav-link dropdown-toggle {{ menuActive(['admin.manage.content', 'admin.manage.content.multiple', 'admin.content.item.edit*'], 3) }}"
                           href="#navbarVerticalContentsMenu"
                           role="button" data-bs-toggle="collapse"
                           data-bs-target="#navbarVerticalContentsMenu" aria-expanded="false"
                           aria-controls="navbarVerticalContentsMenu">
                            <i class="fa-light fa-section nav-icon"></i>
                            <span class="nav-link-title">@lang('Manage Content')</span>
                        </a>
                        <div id="navbarVerticalContentsMenu"
                             class="content-manage nav-collapse collapse {{ menuActive(['admin.manage.content', 'admin.manage.content.multiple', 'admin.content.item.edit*'], 2) }}"
                             data-bs-parent="#navbarVerticalContentsMenu">

                            @foreach(array_diff(array_keys(config('contents')), ['message','content_media']) as $name)
                                @php
                                    $contentImage = config('contents.' . $name . '.preview');
                                @endphp
                                <div class="contentAll d-flex justify-content-between">
                                    <a class="nav-link text-wrap w-100 me-2 contentTitle {{($last == $name) ? 'active' : '' }}"
                                       href="{{ route('admin.manage.content', $name) }}">@lang(stringToTitle($name))</a>
                                    <button class="btn btn-white btn-sm sidebarContentImage contentImage" data-image="{{ json_encode($contentImage) }}"
                                            data-bs-toggle="tooltip" title="Section Style">
                                        <i class="fa-regular fa-eye"></i>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    @foreach(collect(config('generalsettings.settings')) as $key => $setting)
                        <div class="nav-item d-none">
                            <a class="nav-link  {{ isMenuActive($setting['route']) }}"
                               href="{{ getRoute($setting['route'], $setting['route_segment'] ?? null) }}">
                                <i class="{{$setting['icon']}} nav-icon"></i>
                                <span class="nav-link-title">{{ __(getTitle($key.' '.'Settings')) }}</span>
                            </a>
                        </div>
                    @endforeach

                    <div class="nav-item">
                        <a class="nav-link dropdown-toggle {{ menuActive(['admin.blog-category.index', 'admin.blog-category.create','admin.blog-category.edit', 'admin.blogs.index', 'admin.blogs.create','admin.blogs.edit*'], 3) }}"
                           href="#navbarVerticalManageBlogMenu"
                           role="button"
                           data-bs-toggle="collapse"
                           data-bs-target="#navbarVerticalManageBlogMenu"
                           aria-expanded="false"
                           aria-controls="navbarVerticalManageBlogMenu">
                            <i class="fa-light fa-list nav-icon"></i>
                            <span class="nav-link-title">@lang("Manage Blog")</span>
                        </a>
                        <div id="navbarVerticalManageBlogMenu"
                             class="nav-collapse collapse {{ menuActive(['admin.blog.category.list','admin.blog.category.search', 'admin.blog.category.create','admin.blog.category.edit', 'admin.blog.list','admin.blog.search', 'admin.blog.create','admin.blog.edit*','admin.blog.seo'], 2) }}"
                             data-bs-parent="#navbarVerticalManageBlogMenu">
                            <a class="nav-link {{ menuActive(['admin.blog.category.list', 'admin.blog.category.search', 'admin.blog.category.create','admin.blog.category.edit']) }}"
                               href="{{ route('admin.blog.category.list') }}">@lang("Blog Category")
                            </a>
                            <a class="nav-link {{ menuActive(['admin.blog.list','admin.blog.search', 'admin.blog.create','admin.blog.edit*','admin.blog.seo']) }}"
                               href="{{ route('admin.blog.list') }}">@lang('Blog')</a>
                        </div>
                    </div>
                    <!--- End Theme Setting-->

                    <div class="nav-item">
                        <a class="nav-link"
                           href="{{ route('clear') }}" data-placement="left">
                            <i class="bi bi-radioactive nav-icon"></i>
                            <span class="nav-link-title">@lang('Clear Cache')</span>
                        </a>
                    </div>

                </div>

                <div class="navbar-vertical-footer">
                    <ul class="navbar-vertical-footer-list">
                        <li class="navbar-vertical-footer-list-item">
                            <span class="dropdown-header">@lang('Version 1.0')</span>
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


@push('script')
    <script>
        'use strict';
        $('.sidebarContentImage').on('click', function() {
            const baseUrl = "{{ asset('') }}";
            var imageData = $(this).data('image');

            let items = Object.keys(imageData).map(function(key) {
                return {
                    src: baseUrl + imageData[key],
                    type: 'image',
                    title: key
                };
            });
            $.magnificPopup.open({
                items: items,
                gallery: {
                    enabled: true
                },
                type: 'image',
                image: {
                    titleSrc: function(item) {
                        return `<div class="mfp-title-overlay"><h5>${item.title || 'Image Title'}</h5></div>`;
                    }
                }
            });
        });
    </script>
@endpush
