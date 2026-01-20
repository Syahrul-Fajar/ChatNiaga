<?php

use App\Http\Controllers\API\BankAccountController;
use App\Http\Controllers\API\BlogController;
use App\Http\Controllers\API\CheckoutController;
use App\Http\Controllers\API\DeliveryManAuthController;
use App\Http\Controllers\API\DeliveryManDashboardController;
use App\Http\Controllers\API\DeliveryManOrderController;
use App\Http\Controllers\API\DeliveryManProfileController;
use App\Http\Controllers\API\DepositController;
use App\Http\Controllers\API\FrontendProductController;
use App\Http\Controllers\API\HomeController;
use App\Http\Controllers\API\NotificationPermissionController;
use App\Http\Controllers\API\OrderListController;
use App\Http\Controllers\API\PaymentController;
use App\Http\Controllers\API\PayoutController;
use App\Http\Controllers\API\ProductController;
use App\Http\Controllers\API\ReviewRatingController;
use App\Http\Controllers\API\SocialiteController;
use App\Http\Controllers\API\SupportTicketController;
use App\Http\Controllers\API\TwoStepSecurityController;
use App\Http\Controllers\API\UserAuthController;
use App\Http\Controllers\API\UserProfileController;
use App\Http\Controllers\API\VerificationController;
use App\Http\Controllers\API\WishListController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\PayoutLogController;


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/payout/{code}', [PayoutLogController::class, 'payout'])->name('payout');

//user authentication
Route::post('/register', [UserAuthController::class, 'register']);
Route::post('/login', [UserAuthController::class, 'login']);
Route::post('logout', [UserAuthController::class, 'logout'])->middleware('auth:sanctum');
Route::post('/password-reset/email', [UserAuthController::class, 'getEmailForResetPassword']);
Route::post('/password-reset/code', [UserAuthController::class, 'getCodeForResetPassword']);
Route::post('/password-reset', [UserAuthController::class, 'passwordReset']);

Route::middleware('auth:sanctum')->group(function ()  {
    Route::get('twostep-security', [TwoStepSecurityController::class, 'twoStepSecurity']);
    Route::post('twoStep-enable', [TwoStepSecurityController::class, 'twoStepEnable']);
    Route::post('twoStep-disable', [TwoStepSecurityController::class, 'twoStepDisable']);

    Route::get('check', [VerificationController::class, 'check']);
    Route::get('resend-code', [VerificationController::class, 'resendCode']);
    Route::post('mail-verify', [VerificationController::class, 'mailVerify']);
    Route::post('sms-verify', [VerificationController::class, 'smsVerify']);
    Route::post('twoFA-Verify', [VerificationController::class, 'twoFAverify']);

    Route::get('/edit-profile', [UserProfileController::class, 'editProfile']);
    Route::post('/update-profile', [UserProfileController::class, 'updateProfile']);
    Route::post('/update-password', [UserProfileController::class, 'updatePassword']);
    Route::get('get-kyc', [UserProfileController::class, 'getKycVerification']);
    Route::post('kyc/submit', [UserProfileController::class, 'kycVerificationSubmit']);
    Route::get('kyc-submit/list', [UserProfileController::class, 'kycVerificationSubmitList']);

    Route::get('/support-tickets', [SupportTicketController::class, 'index']);
    Route::post('/support-ticket/create', [SupportTicketController::class, 'ticketCreate']);
    Route::get('/support-ticket/view/{ticket}', [SupportTicketController::class, 'ticketView']);
    Route::post('/support-ticket/reply/{ticket}', [SupportTicketController::class, 'ticketReply']);
    Route::post('/support-ticket/reply/{ticket}', [SupportTicketController::class, 'ticketReply']);
    Route::post('/support-ticket/closed/{ticket}', [SupportTicketController::class, 'ticketClose']);


    Route::get('/dashboard', [HomeController::class, 'dashboard']);
    Route::get('/gateways', [HomeController::class, 'gateways']);

    Route::get('/payment-log', [DepositController::class, 'paymentLog']);
    Route::get('payment-supported-currency', [DepositController::class, 'supportedCurrency']);
    Route::post('payment-request', [DepositController::class, 'paymentRequest']);
    Route::get('deposit-check-convert-amount', [DepositController::class, 'checkConvertAmount']);

    Route::get('payment-process/{trx_id}', [PaymentController::class, 'depositConfirm']);
    Route::post('addFundConfirm/{trx_id}', [PaymentController::class, 'fromSubmit']);
    Route::get('manual-payments', [PaymentController::class, 'manualPayments']);

    Route::post('/card-payment', [PaymentController::class, 'cardPayment']);
    Route::post('/payment-done', [PaymentController::class, 'paymentDone']);
    Route::post('/payment-webview', [PaymentController::class, 'paymentWebview']);
    Route::get('payment/view/{deposit_id}', [PaymentController::class, 'paymentView'])->name('paymentView');

    Route::group(['middleware' => ['checkVendor']], function () {
        Route::get('/payout-log', [PayoutController::class, 'payoutLog']);
        Route::get('payout-methods', [PayoutController::class, 'payoutMethods']);
        Route::get('payout-supported-currency', [PayoutController::class, 'payoutSupportedCurrency']);
        Route::get('payout-check-amount', [PayoutController::class, 'checkAmount']);
        Route::post('payout-bank-list', [PayoutController::class, 'getBankList']);
        Route::post('payout-bank-form', [PayoutController::class, 'getBankForm']);
        Route::post('payout-request', [PayoutController::class, 'payoutRequest']);
        Route::match(['get', 'post'], 'payout-confirm/{trx_id}', [PayoutController::class, 'confirmPayout']);
        Route::post('payout-confirm/flutterwave/{trx_id}', [PayoutController::class, 'flutterwavePayout']);
        Route::post('payout-confirm/paystack/{trx_id}', [PayoutController::class, 'paystackPayout']);

        //Product Manage Route
        Route::group(['prefix' => 'products'], function () {
            Route::get('product-list', [ProductController::class, 'index']);
            Route::post('store', [ProductController::class, 'store']);
            Route::get('edit/{slug?}/{id}', [ProductController::class, 'edit']);
            Route::post('update/{id}', [ProductController::class, 'update']);
            Route::delete('delete/{id}', [ProductController::class, 'destroy']);
        });

        Route::get('/seller/product/orders', [OrderListController::class, 'sellerOrderList']);
        Route::get('/seller/product/order-details/{order_number}', [OrderListController::class, 'sellerOrderDetails']);

    });


    Route::get('/wish-list', [WishListController::class, 'wishList']);
    Route::post('/wish-list/add', [WishListController::class, 'wishListAdd']);
    Route::delete('/wishlist-destroy/{id}', [WishListController::class, 'wishListDestroy']);

    Route::get('/order-list', [OrderListController::class, 'orderList']);
    Route::get('/order-details/{order_number}', [OrderListController::class, 'orderDetails']);

    Route::get('/order_tracking/{order_number}', [OrderListController::class, 'orderTracking']);

    Route::get('/notification-permission', [NotificationPermissionController::class, 'notificationPermission']);
    Route::post('/notification-permission/update', [NotificationPermissionController::class, 'notificationPermissionUpdate']);
    Route::get('/pusher-config', [NotificationPermissionController::class, 'pusherConfig']);

    // Frontend
    Route::post('add-review', [ReviewRatingController::class, 'addReviewRating']);


    Route::post('get-shipping-charge', [CheckoutController::class, 'getShippingCharges']);
    Route::post('check-validate-coupon', [CheckoutController::class, 'checkValidateCoupon']);
    Route::get('get-shipping-information', [CheckoutController::class, 'getShippingInformation']);
    Route::post('update-shipping-information', [CheckoutController::class, 'updateShippingInformation']);
    Route::post('store-shipping-details', [CheckoutController::class, 'storeShippingDetails']);

//    Route::get('checkout/customer-information', [CheckoutController::class, 'index']);
    Route::get('checkout/product-payment/{order_number}', [CheckoutController::class, 'productPaymentPage']);

    Route::get('/product/details/{slug?}/{id?}', [FrontendProductController::class, 'productDetailsView']);

    Route::delete('delete-account/{id}', [HomeController::class, 'deleteAccount']);

});


Route::get('app-config', [CheckoutController::class, 'appConfig']);
Route::get('checkout/product-payment/order-confirmation/{product_purchase_info_id}', [CheckoutController::class, 'orderConfirmationPage']);



Route::get('/categories', [HomeController::class, 'categories']);
Route::get('/categories-with-active-subcategories', [HomeController::class, 'categoriesWithActiveSubcategories']);
Route::get('/subcategories', [HomeController::class, 'subcategories']);
Route::get('/get-subcategories-of-category', [HomeController::class, 'getSubcategory']);
Route::get('/attributes', [HomeController::class, 'attributes']);
Route::post('/subscribe', [HomeController::class, 'subscribe']);
Route::get('/feature-products', [HomeController::class, 'featureProducts']);
Route::get('/best-selling-products', [HomeController::class, 'bestSellingProducts']);
Route::get('/latest-collection-products', [HomeController::class, 'latestCollectionProducts']);
Route::post('/contact-send-message', [HomeController::class, 'contactSendMessage']);

Route::get('all-review-show', [ReviewRatingController::class, 'allReviewRatingShow']);

//Product
Route::get('/products', [FrontendProductController::class, 'productList']);

Route::get('/product-filter', [FrontendProductController::class, 'productFilter']);
Route::get('product-sorting/{value?}', [FrontendProductController::class, 'productSorting']);
Route::get('product/quick-cart-view', [FrontendProductController::class, 'productQuickCartView']);
Route::post('find-product-with-variants', [FrontendProductController::class, 'findProductDataWithVariants']);
Route::get('get-products/{categoryName}/{categoryId}/{subcategoryName?}/{subcategoryId?}', [FrontendProductController::class, 'getProductsWithSubcategory']);

Route::get('product-search', [FrontendProductController::class, 'productSearch']);

Route::get('socialite-config', [SocialiteController::class, 'config']);
Route::post('social-login', [SocialiteController::class, 'socialiteLogin']);
