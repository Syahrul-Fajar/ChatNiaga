<?php

use App\Http\Controllers\Auth\LoginController as UserLoginController;
use App\Http\Controllers\DeliveryMan\AuthController;
use App\Http\Controllers\DeliveryMan\BankAccountController;
use App\Http\Controllers\DeliveryMan\DeliveryManController;
use App\Http\Controllers\DeliveryMan\OrderController;
use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\OrderTrackingController;
use App\Http\Controllers\Frontend\ReviewRatingController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\SocialiteController;
use App\Http\Controllers\User\AnalyticsController;
use App\Http\Controllers\User\CustomerController;
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\User\DepositController;
use App\Http\Controllers\User\MyOrderListController;
use App\Http\Controllers\User\MyWishListController;
use App\Http\Controllers\User\notificationPermissionController;
use App\Http\Controllers\User\PayoutController;
use App\Http\Controllers\ManualRecaptchaController;
use App\Http\Controllers\khaltiPaymentController;
use App\Http\Controllers\User\PosController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InAppNotificationController;
use App\Http\Controllers\User\SupportTicketController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\User\VerificationController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Frontend\FrontendProductController;
use App\Http\Controllers\API\PaymentController as ApiPayment;
use App\Http\Controllers\ChatbotController;
use App\Services\ChatbotDatabaseService;


Route::get('clear', function () {
    Illuminate\Support\Facades\Artisan::call('optimize:clear');
    if (url()->previous() !== url()->current()) {
        return back()->with('success', 'Cache Clear Successfully');
    }
    return redirect('/')->with('success', 'Cache Clear Successfully');
})->name('clear');


Route::get('instruction/page', function () {
    return view('instruction-page');
})->name('instructionPage');

Route::get('payment/view/{deposit_id}', [ApiPayment::class, 'paymentView'])->name('paymentView');

$basicControl = basicControl();

Route::get('maintenance-mode', function () {
    if (!basicControl()->is_maintenance_mode) {
        return redirect(route('page'));
    }
    $data['maintenanceMode'] = \App\Models\MaintenanceMode::first();
    return view(template() . 'maintenance', $data);
})->name('maintenance');

Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset')->middleware('guest');
Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.reset.update');

Route::group(['middleware' => ['maintenanceMode']], function () use ($basicControl) {
    Route::group(['middleware' => ['guest']], function () {
        Route::get('/login', [UserLoginController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [UserLoginController::class, 'login'])->name('login.submit');
    });


    Route::prefix('delivery-panel')->middleware(['guest'])->name('deliveryman.')->group(function () {
        Route::get('/login', [DeliveryManController::class, 'login'])->name('login');
        Route::post('/login', [DeliveryManController::class, 'attempLogin']);
        Route::get('/password/reset', [AuthController::class, 'showLinkRequestForm'])->name('password.request');
        Route::post('/password/email', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');
        Route::get('/password/reset/{token}/{email}', [AuthController::class, 'showResetForm'])->name('password.reset');
        Route::post('/password/reset', [AuthController::class, 'submitResetPasswordForm'])->name('password.update');

    });


    Route::group(['middleware' => ['auth:deliveryman'], 'prefix' => 'delivery-panel', 'as' => 'deliveryman.'], function () {
        Route::get('/dashboard', [DeliveryManController::class, 'dashboard'])->name('dashboard');
        Route::get('/profile', [DeliveryManController::class, 'profile'])->name('profile');
        Route::post('/logout', [DeliveryManController::class, 'logout'])->name('logout');
        Route::post('/profile-update', [DeliveryManController::class, 'profileUpdate'])->name('profile.update');
        Route::post('/profile-update/image', [DeliveryManController::class, 'profileUpdateImage'])->name('profile.update.image');
        Route::post('/profile-update/password', [DeliveryManController::class, 'profileUpdatePassword'])->name('profile.update.password');
        Route::get('/available-orders', [OrderController::class, 'availableOrder'])->name('availableOrders');
        Route::get('/available-orders-search', [OrderController::class, 'availableOrderSearch'])->name('availableOrdersSearch');
        Route::post('/order-details', [OrderController::class, 'orderDetails'])->name('orderDetails');
        Route::post('/peekup', [OrderController::class, 'peekup'])->name('peekup');
        Route::get('/peekup-orders', [OrderController::class, 'peekupOrders'])->name('peekup.orders');
        Route::get('/peekup-orders-search', [OrderController::class, 'peekupOrdersSearch'])->name('peekup.orders.search');
        Route::post('/peekup-otp-send', [OrderController::class, 'peekupOtpSend'])->name('peekup.otp.send');
        Route::post('/peekup-orders-shipped', [OrderController::class, 'peekupOrdersShipped'])->name('shipped');
        Route::get('/delivered-orders', [OrderController::class, 'deliveredOrders'])->name('delivered.orders');
        Route::get('/delivered-orders-search', [OrderController::class, 'deliveredOrdersSearch'])->name('delivered.orders.search');

        Route::get('payout-list', [BankAccountController::class, 'index'])->name('payout.index');
        Route::get('payout-search', [BankAccountController::class, 'payoutSearch'])->name('payout.search');

        Route::get('/payout', [BankAccountController::class, 'payout'])->name('payout');
        Route::get('payout-supported-currency', [BankAccountController::class, 'payoutSupportedCurrency'])->name('payout.supported.currency');
        Route::get('payout-check-amount', [BankAccountController::class, 'checkAmount'])->name('payout.checkAmount');
        Route::post('request-payout', [BankAccountController::class, 'payoutRequest'])->name('payout.request');

        Route::match(['get', 'post'], 'confirm-payout/{trx_id}', [BankAccountController::class, 'confirmPayout'])->name('payout.confirm');
        Route::post('confirm-payout/flutterwave/{trx_id}', [BankAccountController::class, 'flutterwavePayout'])->name('payout.flutterwave');
        Route::post('confirm-payout/paystack/{trx_id}', [BankAccountController::class, 'paystackPayout'])->name('payout.paystack');
        //        Route::get('payout-check-limit', [BankAccountController::class, 'checkLimit'])->name('payout.checkLimit');
        Route::post('payout-bank-form', [BankAccountController::class, 'getBankForm'])->name('payout.getBankForm');
        Route::post('payout-bank-list', [BankAccountController::class, 'getBankList'])->name('payout.getBankList');

        /* ===== Push Notification ===== */
        Route::get('push-notification-show', [InAppNotificationController::class, 'forDeliveryManShow'])->name('push.notification.show');
        Route::get('push.notification.readAll', [InAppNotificationController::class, 'forDeliveryManReadAll'])->name('push.notification.readAll');
        Route::get('push-notification-readAt/{id}', [InAppNotificationController::class, 'readAt'])->name('push.notification.readAt');

    });


    Route::group(['middleware' => ['auth'], 'prefix' => 'user', 'as' => 'user.'], function () {
        Route::get('check', [VerificationController::class, 'check'])->name('check');
        Route::get('resend_code', [VerificationController::class, 'resendCode'])->name('resendCode');
        Route::post('mail-verify', [VerificationController::class, 'mailVerify'])->name('mailVerify');
        Route::post('sms-verify', [VerificationController::class, 'smsVerify'])->name('smsVerify');
        Route::post('twoFA-Verify', [VerificationController::class, 'twoFAverify'])->name('twoFA-Verify');

        Route::middleware('userCheck')->group(function () {
            Route::get('dashboard', [HomeController::class, 'index'])->name('dashboard');
            Route::get('profile', [HomeController::class, 'profile'])->name('profile');
            Route::post('profile-update', [HomeController::class, 'profileUpdate'])->name('profile.update');
            Route::post('profile-update/image', [HomeController::class, 'profileUpdateImage'])->name('profile.update.image');
            Route::post('update/password', [HomeController::class, 'updatePassword'])->name('updatePassword');
            Route::post('save-token', [HomeController::class, 'saveToken'])->name('save.token');
            Route::delete('delete-account/{id}', [HomeController::class, 'deleteAccount'])->name('delete.account');

            Route::post('kyc/submit', [HomeController::class, 'kycVerificationSubmit'])->name('kyc.verification.submit');

            Route::get('twostep-security', [HomeController::class, 'twoStepSecurity'])->name('twostep.security');
            Route::post('twoStep-enable', [HomeController::class, 'twoStepEnable'])->name('twoStepEnable');
            Route::post('twoStep-disable', [HomeController::class, 'twoStepDisable'])->name('twoStepDisable');
            Route::post('twoStep/re-generate', [HomeController::class, 'twoStepRegenerate'])->name('twoStepRegenerate');

            Route::get('payment-log', [HomeController::class, 'customerPaymentLog'])->name('payment.log');
            Route::get('payment-log-search', [HomeController::class, 'customerPaymentLogSearch'])->name('payment.log.search');

            Route::get('dashboard/transaction-history', [HomeController::class, 'transactionHistory'])->name('get.transactionHistory');
            Route::get('dashboard/visitors-history', [HomeController::class, 'visitorsHistory'])->name('get.visitorsHistory');

            //Fund Route
            Route::get('add-fund', [HomeController::class, 'addFund'])->name('add.fund');
            Route::get('funds', [HomeController::class, 'fund'])->name('fund.index');
            Route::get('funds-search', [HomeController::class, 'fundSearch'])->name('fund.search');

            Route::middleware('checkVendor')->group(function () {
                Route::get('transaction-list', [HomeController::class, 'index'])->name('transaction');
                Route::get('transaction-search', [HomeController::class, 'search'])->name('transaction.search');

                Route::get('dashboard/sales-revenue-history', [HomeController::class, 'salesRevenueHistory'])->name('get.salesRevenueHistory');
                Route::get('dashboard/top-countries-history', [HomeController::class, 'topCountriesHistory'])->name('get.topCountriesHistory');
                Route::get('dashboard/total-sales-history', [HomeController::class, 'totalSalesHistory'])->name('get.totalSalesHistory');
                Route::get('dashboard/total-orders-history', [HomeController::class, 'totalOrdersHistory'])->name('get.totalOrdersHistory');

                //Product Manage Route
                Route::group(['prefix' => 'products', 'as' => 'products.'], function () {
                    Route::get('/', [ProductController::class, 'index'])->name('list');
                    Route::get('search', [ProductController::class, 'productSearch'])->name('search');
                    Route::get('create', [ProductController::class, 'create'])->name('create');
                    Route::post('store', [ProductController::class, 'store'])->name('store');
                    Route::get('edit/{slug?}/{id}', [ProductController::class, 'edit'])->name('edit');
                    Route::post('update/{id}', [ProductController::class, 'update'])->name('update');
                    Route::delete('delete/{id}', [ProductController::class, 'destroy'])->name('destroy');
                    Route::post('delete-multiple', [ProductController::class, 'multipleDelete'])->name('multiple.delete');
                    Route::post('publish-multiple', [ProductController::class, 'multiplePublish'])->name('multiple.publish');
                    Route::post('unpublish-multiple', [ProductController::class, 'multipleUnpublish'])->name('multiple.unpublish');
                    Route::post('slug-update', [ProductController::class, 'slugUpdate'])->name('slug.update');

                    Route::get('seo-page/{id}', [ProductController::class, 'productSeo'])->name('seo');
                    Route::post('seo-update/{id}', [ProductController::class, 'productSeoUpdate'])->name('seo.Update');

                    Route::get('/out-of-stock', [ProductController::class, 'outOfStock'])->name('outOfStock');
                    Route::get('out-of-stock-search', [ProductController::class, 'outOfStockSearch'])->name('outOfStockSearch');

                    Route::get('get-subcategory', [ProductController::class, 'getSubcategory'])->name('getSubcategory');

                });

                //Product order route
                Route::get('product/online-orders', [MyOrderListController::class, 'sellerOrderList'])->name('product.order');
                Route::get('product/online-orders-search', [MyOrderListController::class, 'sellerOrderSearch'])->name('product.order.search');
                Route::get('product/online-order-details/{order_number}', [MyOrderListController::class, 'sellerSingleOrderViewPage'])->name('product.order.single.view');
                Route::match(['get', 'post'], 'product/{userName}/before-orders', [MyOrderListController::class, 'userBeforeOrders'])->name('product.before.orders');
                Route::get('product/{userName}/before-orders-search', [MyOrderListController::class, 'userBeforeOrdersSearch'])->name('product.before.orders.search');

                //pos route
                Route::get('/pos', [PosController::class, 'pos'])->name('pos');
                Route::get('/pos-search', [PosController::class, 'posSearch'])->name('pos.search');
                Route::get('/pos-quick-cart-view', [PosController::class, 'posQuickCartView'])->name('pos.quick.cart.view');
                Route::post('/pos/add-new-customer', [PosController::class, 'addNewCustomer'])->name('pos.add.new.customer');
                Route::post('/pos-checkout', [PosController::class, 'posCheckout'])->name('pos.checkout');
                Route::get('/pos/order', [PosController::class, 'posOrder'])->name('pos.order');
                Route::get('/pos/order-search', [PosController::class, 'posOrderSearch'])->name('pos.order.search');

                //Customer Route
                Route::get('customers', [CustomerController::class, 'customers'])->name('customer.list');
                Route::get('customers-search', [CustomerController::class, 'customersSearch'])->name('customer.search');

                Route::get('analytics', [AnalyticsController::class, 'index'])->name('analytics');
                Route::get('analytics/average-order-value', [AnalyticsController::class, 'averageOrderValue'])->name('get.averageOrderValue');

            });

            /* PAYMENT REQUEST BY USER */
            Route::get('payout-list', [PayoutController::class, 'index'])->name('payout.index');
            Route::get('payout-search', [PayoutController::class, 'payoutSearch'])->name('payout.search');

            Route::get('payout', [PayoutController::class, 'payout'])->name('payout');
            Route::get('payout-supported-currency', [PayoutController::class, 'payoutSupportedCurrency'])->name('payout.supported.currency');
            Route::get('payout-check-amount', [PayoutController::class, 'checkAmount'])->name('payout.checkAmount');
            Route::post('payout-request', [PayoutController::class, 'payoutRequest'])->name('payout.request');

            Route::match(['get', 'post'], 'confirm-payout/{trx_id}', [PayoutController::class, 'confirmPayout'])->name('payout.confirm');
            Route::post('confirm-payout/flutterwave/{trx_id}', [PayoutController::class, 'flutterwavePayout'])->name('payout.flutterwave');
            Route::post('confirm-payout/paystack/{trx_id}', [PayoutController::class, 'paystackPayout'])->name('payout.paystack');
            Route::get('payout-check-limit', [PayoutController::class, 'checkLimit'])->name('payout.checkLimit');
            Route::post('payout-bank-form', [PayoutController::class, 'getBankForm'])->name('payout.getBankForm');
            Route::post('payout-bank-list', [PayoutController::class, 'getBankList'])->name('payout.getBankList');

            /* ===== Push Notification ===== */
            Route::get('push-notification-show', [InAppNotificationController::class, 'show'])->name('push.notification.show');
            Route::get('push.notification.readAll', [InAppNotificationController::class, 'readAll'])->name('push.notification.readAll');
            Route::get('push-notification-readAt/{id}', [InAppNotificationController::class, 'readAt'])->name('push.notification.readAt');

            Route::group(['prefix' => 'ticket', 'as' => 'ticket.'], function () {
                Route::get('/', [SupportTicketController::class, 'index'])->name('list');
                Route::get('/search', [SupportTicketController::class, 'ticketSearch'])->name('search');
                Route::get('/create', [SupportTicketController::class, 'create'])->name('create');
                Route::post('/create', [SupportTicketController::class, 'store'])->name('store');
                Route::get('/view/{ticket}', [SupportTicketController::class, 'ticketView'])->name('view');
                Route::put('/reply/{ticket}', [SupportTicketController::class, 'reply'])->name('reply');
                Route::get('/download/{ticket}', [SupportTicketController::class, 'download'])->name('download');
                Route::post('/ticket-closed/{id}', [SupportTicketController::class, 'ticketClosed'])->name('closed');
            });

        });

        // checkout
        Route::post('get-shipping-information', [CheckoutController::class, 'getShippingInformation'])->name('get.shipping.information');
        Route::post('update-shipping-information', [CheckoutController::class, 'updateShippingInformation'])->name('update.shipping.information');


        //order
        Route::get('order-list', [MyOrderListController::class, 'orderList'])->name('order.list');
        Route::get('order-list-search', [MyOrderListController::class, 'orderListSearch'])->name('order.list.search');
        Route::get('order-details/{order_number}', [MyOrderListController::class, 'singleOrderViewPage'])->name('order.single.view');

        Route::post('add-review', [ReviewRatingController::class, 'addReviewRating'])->name('add.review.rating');

        Route::get('notification-permission', [notificationPermissionController::class, 'notificationPermission'])->name('notification.permission');
        Route::post('notification-permission/update', [notificationPermissionController::class, 'notificationPermissionUpdate'])->name('notification.permission.update');

        // Chatbot Subscription (Protected by Auth is handled by parent group 'middleware' => ['auth'])
        Route::get('chatbot/subscription', [App\Http\Controllers\ChatbotSubscriptionController::class, 'index'])->name('chatbot.subscription');
        Route::post('chatbot/subscribe', [App\Http\Controllers\ChatbotSubscriptionController::class, 'subscribe'])->name('chatbot.subscribe.process');

    });


    Route::get('my-wish-list', [MyWishListController::class, 'wishList'])->name('wish.list');
    Route::delete('wishlist/{id}', [MyWishListController::class, 'wishListDestroy'])->name('wishlist.destroy');

    Route::get('/order_tracking', [OrderTrackingController::class, 'orderTracking'])->name('order_tracking');

    Route::get('checkout/order-confirmation/{product_purchase_info_id?}', [CheckoutController::class, 'orderConfirmationPage'])->name('order.confirmation');

    // checkout
    Route::get('checkout/customer-information', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('get-shipping-charge', [CheckoutController::class, 'getShippingCharges'])->name('get.shipping.charge');
    Route::post('check-validate-coupon', [CheckoutController::class, 'checkValidateCoupon'])->name('validate.coupon');
    Route::post('store-shipping-details', [CheckoutController::class, 'storeShippingDetails'])->name('store.shipping.details');
    Route::get('checkout/product-payment/{order_number}', [CheckoutController::class, 'productPaymentPage'])->name('product.payment.page');

    Route::post('wishlist/add', [MyWishListController::class, 'addToWishList'])->name('wishList.add');

    Route::get('cart-list', [CartController::class, 'cartList'])->name('cart.list');
    Route::post('add-to-cart', [CartController::class, 'addToCart'])->name('cart.store');
    Route::post('get-cart-data', [CartController::class, 'getCartData'])->name('get.cart.data');
    Route::post('update-cart', [CartController::class, 'updateCart'])->name('cart.update');
    Route::post('remove', [CartController::class, 'removeCart'])->name('cart.remove');
    Route::post('clear-cart-item', [CartController::class, 'clearAllCart'])->name('cart.clear');

    Route::get('all-review-show', [ReviewRatingController::class, 'allReviewRatingShow'])->name('review.rating.show');


    Route::get('/captcha', [ManualRecaptchaController::class, 'reCaptCha'])->name('captcha');

    /* Manage User Deposit */
    Route::get('supported-currency', [DepositController::class, 'supportedCurrency'])->name('supported.currency');
    Route::post('payment-request', [DepositController::class, 'paymentRequest'])->name('payment.request');
    Route::get('deposit-check-amount', [DepositController::class, 'checkAmount'])->name('deposit.checkAmount');
    Route::get('deposit-check-convert-amount', [DepositController::class, 'checkConvertAmount'])->name('deposit.checkConvertAmount');

    Route::get('payment-process/{trx_id}', [PaymentController::class, 'depositConfirm'])->name('payment.process');
    Route::post('addFundConfirm/{trx_id}', [PaymentController::class, 'fromSubmit'])->name('addFund.fromSubmit');
    Route::match(['get', 'post'], 'success', [PaymentController::class, 'success'])->name('success');
    Route::match(['get', 'post'], 'failed', [PaymentController::class, 'failed'])->name('failed');
    Route::match(['get', 'post'], 'payment/{code}/{trx?}/{type?}', [PaymentController::class, 'gatewayIpn'])->name('ipn');

    Route::post('khalti/payment/verify/{trx}', [khaltiPaymentController::class, 'verifyPayment'])->name('khalti.verifyPayment');
    Route::post('khalti/payment/store', [khaltiPaymentController::class, 'storePayment'])->name('khalti.storePayment');

    Auth::routes();


    Route::get('products', [FrontendProductController::class, 'productList'])->name('products');
    Route::post('load-products', [FrontendProductController::class, 'loadProductList'])->name('load.products');
    Route::get('/{vendor}/product/{slug}', [FrontendProductController::class, 'productDetailsView'])->name('productDetailsView');

    Route::get('product/quick-cart-view', [FrontendProductController::class, 'productQuickCartView'])->name('product.quick.cart.view');
    Route::post('find-product-with-variants', [FrontendProductController::class, 'findProductDataWithVariants'])->name('product.find');

    Route::get('product-search', [FrontendProductController::class, 'productSearch'])->name('product.search');

    Route::post('contact-send-message', [FrontendProductController::class, 'contactSendMessage'])->name('contact.send.message');
    Route::post('get-spin-coupon-data', [FrontendProductController::class, 'getSpinCouponData'])->name('getSpinCoupon');

    Route::get('latest-arrivals-item/{categoryName}/{categoryId}', [FrontendProductController::class, 'latestArrivalsProducts'])->name('latest.arrivals.products');
    Route::get('best-sellers-item/{categoryName}/{categoryId}', [FrontendProductController::class, 'bestSellersProducts'])->name('best.sellers.products');
    Route::get('not-expensive-item/{categoryName}/{categoryId}', [FrontendProductController::class, 'notExpensiveProducts'])->name('not.expensive.products');
    Route::get('expensive-item/{categoryName}/{categoryId}', [FrontendProductController::class, 'ExpensiveProducts'])->name('expensive.products');


    //blog
    Route::get('blogs', [BlogController::class, 'blogList'])->name('blog');
    Route::get('blog-details/{slug}', [BlogController::class, 'blogDetails'])->name('blog.details');
    //subscribe
    Route::post('subscribe', [FrontendController::class, 'subscribe'])->name('subscribe');

    //chatbot
    Route::get('/', [ChatbotController::class, 'chatPage'])->name('ai-chat');
    Route::post('chatbot/chat', [ChatbotController::class, 'chat'])->name('chatbot.chat');
    Route::post('chatbot/clear', [ChatbotController::class, 'clearChat'])->name('chatbot.clear');
    Route::post('chatbot/tts', [ChatbotController::class, 'textToSpeech'])->name('chatbot.tts');
    Route::get('chatbot/voices', [ChatbotController::class, 'getVoices'])->name('chatbot.voices');
    Route::post('chatbot/stt', [ChatbotController::class, 'speechToText'])->name('chatbot.stt');

    // Test route for database service
    Route::get('test-db', function () {
        $service = app(ChatbotDatabaseService::class);
        $result = $service->processQuery('produk terlaris');
        return response()->json(['result' => $result]);
    });

    Route::get('language/{code?}', [FrontendController::class, 'language'])->name('language');


    //Social Login
    Route::get('auth/{socialite}', [SocialiteController::class, 'socialiteLogin'])->name('socialiteLogin');
    Route::get('auth/callback/{socialite}', [SocialiteController::class, 'socialiteCallback'])->name('socialiteCallback');

    /*= Frontend Manage Controller =*/
    Route::get("/{slug?}", [FrontendController::class, 'page'])->name('page')->middleware('track.visitors');
});


