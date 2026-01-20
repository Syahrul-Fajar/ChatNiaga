@extends($theme.'layouts.deliveryman')
@section('title',trans('Dashboard'))
@section('content')
    <div class="content container-fluid dashboard-height">
        <div id="firebase-app">
            <div class="shadow p-3 mb-5 alert-soft-blue mb-4 mb-lg-7" role="alert"
                 v-if="notificationPermission == 'default' && !is_notification_skipped" v-cloak>
                <div class="alert-box d-flex flex-wrap align-items-center">
                    <div class="flex-shrink-0">
                        <img class="avatar avatar-xl"
                             src="{{ asset('assets/admin/img/oc-megaphone-light.svg') }}"
                             alt="Image Description" data-hs-theme-appearance="default">
                        <img class="avatar avatar-xl"
                             src="{{ asset('assets/admin/img/oc-megaphone-light.svg') }}"
                             alt="Image Description" data-hs-theme-appearance="dark">
                    </div>

                    <div class="flex-grow-1 ms-3">
                        <h3 class="alert-heading mb-1">@lang("Attention!")</h3>
                        <div class="d-flex align-items-center">
                            <p class="mb-0"> @lang('Do not miss any single important notification! Allow your
                        browser to get instant push notification.')</p>
                            <button id="allow-notification" class="btn btn-sm btn-primary mx-2"><i
                                    class="fa fa-check-circle"></i> @lang('Allow me')</button>
                        </div>
                    </div>
                    <button type="button" class="btnClose"
                            @click.prevent="skipNotification" data-bs-dismiss="alert"
                            aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            <div class="alert alert-soft-blue mb-4 mb-lg-7" role="alert"
                 v-if="notificationPermission == 'denied' && !is_notification_skipped" v-cloak>
                <div class="d-flex align-items-center mt-4">
                    <div class="flex-shrink-0">
                        <img class="avatar avatar-xl"
                             src="{{ asset('assets/admin/img/oc-megaphone-light.svg') }}"
                             alt="Image Description" data-hs-theme-appearance="default">
                        <img class="avatar avatar-xl"
                             src="{{ asset('assets/admin/img/oc-megaphone-light.svg') }}"
                             alt="Image Description" data-hs-theme-appearance="dark">
                    </div>

                    <div class="flex-grow-1 ms-3">
                        <h3 class="alert-heading mb-1">@lang("Attention!")</h3>
                        <div class="d-flex align-items-center">
                            <p class="mb-0"> @lang("Please allow your browser to get instant push notification.
                        Allow it from
                        notification setting..")</p>
                        </div>
                    </div>
                    <button type="button" class="btnClose" @click.prevent="skipNotification" data-bs-dismiss="alert"
                            aria-label="Close"></button>
                    <i class="fas fa-times"></i>
                </div>
            </div>
        </div>

        <!-- card boxes -->
        <div class="card card-body mb-3 mb-lg-5">
            <div class="row col-lg-divider gx-lg-6">
                <div class="col-lg-3">
                    <div class="d-flex">
                        <div class="flex-grow-1">
                            <h6 class="card-subtitle mb-3">@lang('Your Available Balance')</h6>
                            <h3 class="card-title">{{ currencyPosition($balance) }}</h3>
                        </div>
                        <span class="icon icon-soft-secondary icon-sm icon-circle ms-3">
                            <i class="bi-shop"></i>
                        </span>
                    </div>
                </div>

                <div class="col-lg-3">
                    <div class="d-flex">
                        <div class="flex-grow-1">
                            <h6 class="card-subtitle mb-3">@lang('Last Payout Balance')</h6>
                            <h3 class="card-title">{{ currencyPosition($last_payout) }}</h3>
                        </div>
                        <span class="icon icon-soft-secondary icon-sm icon-circle ms-3">
                            <i class="bi-layout-text-window-reverse"></i>
                      </span>
                    </div>
                </div>

                <div class="col-lg-3">
                    <div class="d-flex">
                        <div class="flex-grow-1">
                            <h6 class="card-subtitle mb-3">@lang('This month order')</h6>
                            <h3 class="card-title">{{ $this_month_order }}</h3>
                        </div>
                        <span class="icon icon-soft-secondary icon-sm icon-circle ms-3">
                            <i class="bi-shop"></i>
                      </span>
                    </div>
                </div>

                <div class="col-lg-3">
                    <div class="d-flex">
                        <div class="flex-grow-1">
                            <h6 class="card-subtitle mb-3">@lang('This Month Earning')</h6>
                            <h3 class="card-title">{{ currencyPosition($this_month_earning) }}</h3>
                        </div>
                        <span class="icon icon-soft-secondary icon-sm icon-circle ms-3">
                <i class="bi-layout-text-window-reverse"></i>
              </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-body mb-3 mb-lg-5">
            <div class="row col-lg-divider gx-lg-6">
                <div class="col-lg-3">
                    <div class="d-flex">
                        <div class="flex-grow-1">
                            <h6 class="card-subtitle mb-3">@lang('Total Orders completed')</h6>
                            <h3 class="card-title">{{ $total_delivered_order }}</h3>
                        </div>
                        <span class="icon icon-soft-secondary icon-sm icon-circle ms-3">
                <i class="bi-shop"></i>
              </span>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="d-flex">
                        <div class="flex-grow-1">
                            <h6 class="card-subtitle mb-3">@lang('Total Earned')</h6>
                            <h3 class="card-title">{{ currencyPosition($total_earned) }}</h3>
                        </div>
                        <span class="icon icon-soft-secondary icon-sm icon-circle ms-3">
                <i class="bi-layout-text-window-reverse"></i>
              </span>
                    </div>
                </div>

                <div class="col-lg-3">
                    <div class="d-flex">
                        <div class="flex-grow-1">
                            <h6 class="card-subtitle mb-3">@lang('Total Collection of orders')</h6>
                            <h3 class="card-title">{{ currencyPosition($product_amount_collection) }}</h3>
                        </div>
                        <span class="icon icon-soft-secondary icon-sm icon-circle ms-3">
                <i class="bi-shop"></i>
              </span>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="d-flex">
                        <div class="flex-grow-1">
                            <h6 class="card-subtitle mb-3">@lang('Submit payment for the collection of orders to the administrator.')</h6>
                            <h3 class="card-title">{{ currencyPosition($product_amount_collection) }}</h3>
                        </div>
                        <span class="icon icon-soft-secondary icon-sm icon-circle ms-3">
                <i class="bi-shop"></i>
              </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@if($firebaseNotify)
    @push('script')
        <script type="module">

            import {initializeApp} from "https://www.gstatic.com/firebasejs/9.17.1/firebase-app.js";
            import {
                getMessaging,
                getToken,
                onMessage
            } from "https://www.gstatic.com/firebasejs/9.17.1/firebase-messaging.js";

            const firebaseConfig = {
                apiKey: "{{$firebaseNotify['apiKey']}}",
                authDomain: "{{$firebaseNotify['authDomain']}}",
                projectId: "{{$firebaseNotify['projectId']}}",
                storageBucket: "{{$firebaseNotify['storageBucket']}}",
                messagingSenderId: "{{$firebaseNotify['messagingSenderId']}}",
                appId: "{{$firebaseNotify['appId']}}",
                measurementId: "{{$firebaseNotify['measurementId']}}"
            };

            const app = initializeApp(firebaseConfig);
            const messaging = getMessaging(app);
            if ('serviceWorker' in navigator) {
                navigator.serviceWorker.register('{{ getProjectDirectory() }}' + `/firebase-messaging-sw.js`, {scope: './'}).then(function (registration) {
                        requestPermissionAndGenerateToken(registration);
                    }
                ).catch(function (error) {
                });
            } else {
            }

            onMessage(messaging, (payload) => {
                if (payload.data.foreground || parseInt(payload.data.foreground) == 1) {
                    const title = payload.notification.title;
                    const options = {
                        body: payload.notification.body,
                        icon: payload.notification.icon,
                    };
                    new Notification(title, options);
                }
            });

            function requestPermissionAndGenerateToken(registration) {
                document.addEventListener("click", function (event) {
                    if (event.target.id == 'allow-notification') {
                        Notification.requestPermission().then((permission) => {
                            if (permission === 'granted') {
                                getToken(messaging, {
                                    serviceWorkerRegistration: registration,
                                    vapidKey: "{{$firebaseNotify['vapidKey']}}"
                                })
                                    .then((token) => {
                                        $.ajax({
                                            url: "{{ route('user.save.token') }}",
                                            method: "post",
                                            data: {
                                                token: token,
                                            },
                                            success: function (res) {
                                            }
                                        });
                                        window.newApp.notificationPermission = 'granted';
                                    });
                            } else {
                                window.newApp.notificationPermission = 'denied';
                            }
                        });
                    }
                });
            }
        </script>
        <script>
            window.newApp = new Vue({
                el: "#firebase-app",
                data: {
                    user_foreground: '',
                    user_background: '',
                    notificationPermission: Notification.permission,
                    is_notification_skipped: sessionStorage.getItem('is_notification_skipped') == '1'
                },
                mounted() {
                    sessionStorage.clear();
                    this.user_foreground = "{{$firebaseNotify['user_foreground']}}";
                    this.user_background = "{{$firebaseNotify['user_background']}}";
                },
                methods: {
                    skipNotification() {
                        sessionStorage.setItem('is_notification_skipped', '1')
                        this.is_notification_skipped = true;
                    }
                }
            });
        </script>
    @endpush
@endif

