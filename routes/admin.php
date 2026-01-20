<?php

use App\Http\Controllers\Admin\Auth\ForgotPasswordController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\Auth\ResetPasswordController;
use App\Http\Controllers\Admin\BasicControlController;
use App\Http\Controllers\Admin\BlogCategoryController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\CustomerManageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DeliveryManController;
use App\Http\Controllers\Admin\EmailConfigController;
use App\Http\Controllers\Admin\FirebaseConfigController;
use App\Http\Controllers\Admin\HomeStyleController;
use App\Http\Controllers\Admin\KycController;
use App\Http\Controllers\Admin\LanguageController;
use App\Http\Controllers\Admin\LogoController;
use App\Http\Controllers\Admin\ManageMenuController;
use App\Http\Controllers\Admin\ManualGatewayController;
use App\Http\Controllers\Admin\PaymentLogController;
use App\Http\Controllers\Admin\PaymentMethodController;
use App\Http\Controllers\Admin\PayoutLogController;
use App\Http\Controllers\Admin\PayoutMethodController;
use App\Http\Controllers\Admin\FacebookPixelSetupController;
use App\Http\Controllers\Admin\PluginController;
use App\Http\Controllers\Admin\PusherConfigController;
use App\Http\Controllers\Admin\SmsConfigController;
use App\Http\Controllers\Admin\SocialiteController;
use App\Http\Controllers\Admin\StorageController;
use App\Http\Controllers\Admin\SubscriberController;
use App\Http\Controllers\Admin\SupportTicketController;
use App\Http\Controllers\Admin\TransactionLogController;
use App\Http\Controllers\Admin\TranslateAPISettingController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\Admin\VendorManageController;
use App\Http\Controllers\InAppNotificationController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminProfileSettingController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\MaintenanceModeController;
use App\Http\Controllers\Admin\NotificationTemplateController;
use App\Http\Controllers\Admin\product\{CategoriesController,
    CouponController,
    OrderController,
    ProductController,
    RefundController,
    SubcategoriesController,
    VariantAttributeController};

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('queue-work', function () {
    return Illuminate\Support\Facades\Artisan::call('queue:work', ['--stop-when-empty' => true]);
})->name('queue.work');

Route::get('schedule-run', function () {
    return Illuminate\Support\Facades\Artisan::call('schedule:run');
})->name('schedule:run');



Route::group(['prefix' => $basicControl->admin_prefix ??'admin', 'as' => 'admin.'], function () {

    Route::get('/themeMode/{themeType?}', function ($themeType = 'true') {
        session()->put('themeMode', $themeType);
        return $themeType;
    })->name('themeMode');

    /*== Authentication Routes ==*/
    Route::get('/', [LoginController::class, 'showLoginForm'])->name('login')->middleware('guest:admin');
    Route::post('login', [LoginController::class, 'login'])->name('login.submit');
    Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request')
        ->middleware('guest:admin');
    Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])
        ->name('password.reset')->middleware('guest:admin');
    Route::post('password/reset', [ResetPasswordController::class, 'reset'])
        ->name('admin.password.reset.update');


    Route::middleware(['auth:admin','demo'])->group(function () {
        Route::get('profile', [AdminProfileSettingController::class, 'profile'])->name('profile');
        Route::put('profile', [AdminProfileSettingController::class, 'profileUpdate'])->name('profile.update');
        Route::put('password', [AdminProfileSettingController::class, 'passwordUpdate'])->name('password.update');
        Route::post('notification-permission', [AdminProfileSettingController::class, 'notificationPermission'])->name('notification.permission');


        Route::post('logout', [LoginController::class, 'logout'])->name('logout');
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('save-token', [DashboardController::class, 'saveToken'])->name('save.token');

        Route::get('monthly-deposit-withdraw', [DashboardController::class, 'monthlyDepositWithdraw'])->name('monthly.deposit.withdraw');
        Route::get('dashboard/chartUserRecords', [DashboardController::class, 'chartUserRecords'])->name('chartUserRecords');
        Route::get('dashboard/chartTicketRecords', [DashboardController::class, 'chartTicketRecords'])->name('chartTicketRecords');
        Route::get('dashboard/chartKycRecords', [DashboardController::class, 'chartKycRecords'])->name('chartKycRecords');
        Route::get('dashboard/chartTransactionRecords', [DashboardController::class, 'chartTransactionRecords'])->name('chartTransactionRecords');
        Route::get('dashboard/chartLoginHistory', [DashboardController::class, 'chartLoginHistory'])->name('chartLoginHistory');

        Route::get('dashboard/sales-revenue-history', [DashboardController::class, 'getSalesRevenueHistory'])->name('get.salesRevenueHistory');
        Route::get('dashboard/total-sales-history', [DashboardController::class, 'totalSalesHistory'])->name('get.totalSalesHistory');
        Route::get('dashboard/total-orders-history', [DashboardController::class, 'totalOrdersHistory'])->name('get.totalOrdersHistory');
        Route::get('dashboard/refunded-history', [DashboardController::class, 'refundedHistory'])->name('get.refundedHistory');
        Route::get('dashboard/visitors-history', [DashboardController::class, 'visitorsHistory'])->name('get.visitorsHistory');

        /*== Control Panel ==*/
        Route::get('settings/{settings?}', [BasicControlController::class, 'index'])->name('settings');
        Route::get('basic-control', [BasicControlController::class, 'basicControl'])->name('basic.control');
        Route::post('basic-control-update', [BasicControlController::class, 'basicControlUpdate'])->name('basic.control.update');
        Route::post('basic-control-activity-update', [BasicControlController::class, 'basicControlActivityUpdate'])->name('basic.control.activity.update');
        Route::get('currency-exchange-api-config', [BasicControlController::class, 'currencyExchangeApiConfig'])->name('currency.exchange.api.config');
        Route::post('currency-exchange-api-config/update', [BasicControlController::class, 'currencyExchangeApiConfigUpdate'])->name('currency.exchange.api.config.update');

        /* ===== ADMIN SOCIALITE ===== */
        Route::get('socialite', [SocialiteController::class, 'index'])->name('socialite.index');
        Route::match(['get', 'post'], 'google-config', [SocialiteController::class, 'googleConfig'])->name('google.control');
        Route::match(['get', 'post'], 'facebook-config', [SocialiteController::class, 'facebookConfig'])->name('facebook.control');
        Route::match(['get', 'post'], 'github-config', [SocialiteController::class, 'githubConfig'])->name('github.control');

        /* ===== ADMIN SOCIALITE ===== */
        Route::get('facebook-pixel-setup', [FacebookPixelSetupController::class, 'index'])->name('facebook_pixel_setup.index');
        Route::post('facebook-pixel-setup/update', [FacebookPixelSetupController::class, 'update'])->name('facebook_pixel_setup.update');

        /* ===== STORAGE ===== */
        Route::get('storage', [StorageController::class, 'index'])->name('storage.index');
        Route::any('storage/edit/{id}', [StorageController::class, 'edit'])->name('storage.edit');
        Route::any('storage/update/{id}', [StorageController::class, 'update'])->name('storage.update');
        Route::post('storage/set-default/{id}', [StorageController::class, 'setDefault'])->name('storage.setDefault');

        /* ===== Maintenance Mode ===== */
        Route::get('maintenance-mode', [MaintenanceModeController::class, 'index'])->name('maintenance.index');
        Route::post('maintenance-mode/update', [MaintenanceModeController::class, 'maintenanceModeUpdate'])->name('maintenance.mode.update');

        /* ===== LOGO, FAVICON UPDATE ===== */
        Route::get('logo-setting', [LogoController::class, 'logoSetting'])->name('logo.settings');
        Route::post('logo-update', [LogoController::class, 'logoUpdate'])->name('logo.update');


        /* ===== FIREBASE CONFIG ===== */
        Route::get('firebase-config', [FirebaseConfigController::class, 'firebaseConfig'])->name('firebase.config');
        Route::post('firebase-config-update', [FirebaseConfigController::class, 'firebaseConfigUpdate'])->name('firebase.config.update');

        /* ===== PUSHER CONFIG ===== */
        Route::get('pusher-config', [PusherConfigController::class, 'pusherConfig'])->name('pusher.config');
        Route::post('pusher-config-update', [PusherConfigController::class, 'pusherConfigUpdate'])->name('pusher.config.update');

        /* ===== EMAIL CONFIG ===== */
        Route::get('email-controls', [EmailConfigController::class, 'emailControls'])->name('email.control');
        Route::get('email-config/edit/{method}', [EmailConfigController::class, 'emailConfigEdit'])->name('email.config.edit');
        Route::post('email-config/update/{method}', [EmailConfigController::class, 'emailConfigUpdate'])->name('email.config.update');
        Route::post('email-config/set-as-default/{method}', [EmailConfigController::class, 'emailSetAsDefault'])->name('email.set.default');
        Route::post('test.email', [EmailConfigController::class, 'testEmail'])->name('test.email');


        /* Notification Templates Routes */
        Route::match(['get', 'post'], 'default-template', [NotificationTemplateController::class, 'defaultTemplate'])->name('email.template.default');
        Route::get('email-templates', [NotificationTemplateController::class, 'emailTemplates'])->name('email.templates');
        Route::get('email-template/edit/{id}', [NotificationTemplateController::class, 'editEmailTemplate'])->name('email.template.edit');
        Route::put('email-template/{id?}/{language_id}', [NotificationTemplateController::class, 'updateEmailTemplate'])->name('email.template.update');
        Route::get('sms-templates', [NotificationTemplateController::class, 'smsTemplates'])->name('sms.templates');
        Route::get('sms-template/edit/{id}', [NotificationTemplateController::class, 'editSmsTemplate'])->name('sms.template.edit');
        Route::put('sms-template/{id?}/{language_id}', [NotificationTemplateController::class, 'updateSmsTemplate'])->name('sms.template.update');
        Route::get('in-app-notification-templates', [NotificationTemplateController::class, 'inAppNotificationTemplates'])
            ->name('in.app.notification.templates');
        Route::get('in-app-notification-template/edit/{id}', [NotificationTemplateController::class, 'editInAppNotificationTemplate'])
            ->name('in.app.notification.template.edit');
        Route::put('in-app-notification-template/{id?}/{language_id}', [NotificationTemplateController::class, 'updateInAppNotificationTemplate'])
            ->name('in.app.notification.template.update');
        Route::get('push-notification-templates', [NotificationTemplateController::class, 'pushNotificationTemplates'])->name('push.notification.templates');
        Route::get('push-notification-template/edit/{id}', [NotificationTemplateController::class, 'editPushNotificationTemplate'])->name('push.notification.template.edit');
        Route::put('push-notification-template/{id?}/{language_id}', [NotificationTemplateController::class, 'updatePushNotificationTemplate'])->name('push.notification.template.update');


        /* ===== EMAIL CONFIG ===== */
        Route::get('sms-configuration', [SmsConfigController::class, 'index'])->name('sms.controls');
        Route::get('sms-config-edit/{method}', [SmsConfigController::class, 'smsConfigEdit'])->name('sms.config.edit');
        Route::post('sms-config-update/{method}', [SmsConfigController::class, 'smsConfigUpdate'])->name('sms.config.update');
        Route::post('sms-method-update/{method}', [SmsConfigController::class, 'manualSmsMethodUpdate'])->name('manual.sms.method.update');
        Route::post('sms-config/set-as-default/{method}', [SmsConfigController::class, 'smsSetAsDefault'])->name('sms.set.default');

        /* ===== PLUGIN CONFIG ===== */
        Route::get('plugin', [PluginController::class, 'pluginConfig'])->name('plugin.config');
        Route::get('plugin/tawk', [PluginController::class, 'tawkConfiguration'])->name('tawk.configuration');
        Route::post('plugin/tawk/Configuration/update', [PluginController::class, 'tawkConfigurationUpdate'])->name('tawk.configuration.update');
        Route::get('plugin/fb-messenger-configuration', [PluginController::class, 'fbMessengerConfiguration'])->name('fb.messenger.configuration');
        Route::post('plugin/fb-messenger-configuration/update', [PluginController::class, 'fbMessengerConfigurationUpdate'])->name('fb.messenger.configuration.update');
        Route::get('plugin/google-recaptcha', [PluginController::class, 'googleRecaptchaConfiguration'])->name('google.recaptcha.configuration');
        Route::post('plugin/google-recaptcha/update', [PluginController::class, 'googleRecaptchaConfigurationUpdate'])->name('google.recaptcha.Configuration.update');
        Route::get('plugin/google-analytics', [PluginController::class, 'googleAnalyticsConfiguration'])->name('google.analytics.configuration');
        Route::post('plugin/google-analytics', [PluginController::class, 'googleAnalyticsConfigurationUpdate'])->name('google.analytics.configuration.update');
        Route::get('plugin/manual-recaptcha', [PluginController::class, 'manualRecaptcha'])->name('manual.recaptcha');
        Route::post('plugin/manual-recaptcha/update', [PluginController::class, 'manualRecaptchaUpdate'])->name('manual.recaptcha.update');
        Route::post('plugin/active-recaptcha', [PluginController::class, 'activeRecaptcha'])->name('active.recaptcha');

        /* ===== ADMIN GOOGLE API SETTING ===== */
        Route::get('translate-api-setting', [TranslateAPISettingController::class, 'translateAPISetting'])->name('translate.api.setting');
        Route::get('translate-api-config/edit/{method}', [TranslateAPISettingController::class, 'translateAPISettingEdit'])->name('translate.api.config.edit');
        Route::post('translate-api-setting/update/{method}', [TranslateAPISettingController::class, 'translateAPISettingUpdate'])->name('translate.api.setting.update');
        Route::post('translate-api-setting/set-as-default/{method}', [TranslateAPISettingController::class, 'translateSetAsDefault'])->name('translate.set.default');


        /* ===== ADMIN LANGUAGE SETTINGS ===== */
        Route::get('languages', [LanguageController::class, 'index'])->name('language.index');
        Route::get('language/create', [LanguageController::class, 'create'])->name('language.create');
        Route::post('language/store', [LanguageController::class, 'store'])->name('language.store');
        Route::get('language/edit{id}', [LanguageController::class, 'edit'])->name('language.edit');
        Route::put('language/update/{id}', [LanguageController::class, 'update'])->name('language.update');
        Route::delete('language-delete/{id}', [LanguageController::class, 'destroy'])->name('language.delete');
        Route::put('change-language-status/{id}', [LanguageController::class, 'changeStatus'])->name('change.language.status');


        Route::get('{short_name}/keywords', [LanguageController::class, 'keywords'])->name('language.keywords');
        Route::post('language-keyword/{short_name}', [LanguageController::class, 'addKeyword'])->name('add.language.keyword');
        Route::put('language-keyword/{short_name}/{key}', [LanguageController::class, 'updateKeyword'])->name('update.language.keyword');
        Route::delete('language-keyword/{short_name}/{key}', [LanguageController::class, 'deleteKeyword'])->name('delete.language.keyword');
        Route::post('language-import-json', [LanguageController::class, 'importJson'])->name('language.import.json');
        Route::put('update-key/{language}', [LanguageController::class, 'updateKey'])->name('language.update.key');
        Route::post('language/keyword/translate', [LanguageController::class, 'singleKeywordTranslate'])->name('single.keyword.translate');
        Route::post('language/all-keyword/translate/{shortName}', [LanguageController::class, 'allKeywordTranslate'])->name('all.keyword.translate');


        /* ===== ADMIN SUPPORT TICKET ===== */
        Route::get('tickets/{status?}', [SupportTicketController::class, 'tickets'])->name('ticket');
        Route::get('tickets-search/{status}', [SupportTicketController::class, 'ticketSearch'])->name('ticket.search');
        Route::get('tickets-view/{id}', [SupportTicketController::class, 'ticketView'])->name('ticket.view');
        Route::put('ticket-reply/{id}', [SupportTicketController::class, 'ticketReplySend'])->name('ticket.reply');
        Route::get('ticket-download/{ticket}', [SupportTicketController::class, 'ticketDownload'])->name('ticket.download');
        Route::post('ticket-closed/{id}', [SupportTicketController::class, 'ticketClosed'])->name('ticket.closed');
        Route::post('ticket-delete', [SupportTicketController::class, 'ticketDelete'])->name('ticket.delete');



        /* ===== InAppNotificationController SETTINGS ===== */
        Route::get('push-notification-show', [InAppNotificationController::class, 'showByAdmin'])->name('push.notification.show');
        Route::get('push.notification.readAll', [InAppNotificationController::class, 'readAllByAdmin'])->name('push.notification.readAll');
        Route::get('push-notification-readAt/{id}', [InAppNotificationController::class, 'readAt'])->name('push.notification.readAt');

        /* PAYMENT METHOD MANAGE BY ADMIN*/
        Route::get('payment-methods', [PaymentMethodController::class, 'index'])->name('payment.methods');
        Route::get('edit-payment-methods/{id}', [PaymentMethodController::class, 'edit'])->name('edit.payment.methods');
        Route::put('update-payment-methods/{id}', [PaymentMethodController::class, 'update'])->name('update.payment.methods');
        Route::post('sort-payment-methods', [PaymentMethodController::class, 'sortPaymentMethods'])->name('sort.payment.methods');
        Route::post('payment-methods/deactivate', [PaymentMethodController::class, 'deactivate'])->name('payment.methods.deactivate');


        /*=* MANUAL METHOD MANAGE BY ADMIN *=*/
        Route::get('payment-methods/manual', [ManualGatewayController::class, 'index'])->name('deposit.manual.index');
        Route::get('payment-methods/manual/create', [ManualGatewayController::class, 'create'])->name('deposit.manual.create');
        Route::post('payment-methods/manual/store', [ManualGatewayController::class, 'store'])->name('deposit.manual.store');
        Route::get('payment-methods/manual/edit/{id}', [ManualGatewayController::class, 'edit'])->name('deposit.manual.edit');
        Route::put('payment-methods/manual/update/{id}', [ManualGatewayController::class, 'update'])->name('deposit.manual.update');

        /*= PAYOUT METHOD MANAGE BY ADMIN =*/
        Route::get('withdraw-methods/list', [PayoutMethodController::class, 'index'])->name('payout.method.list');
        Route::get('withdraw-methods/create', [PayoutMethodController::class, 'create'])->name('payout.method.create');
        Route::post('withdraw-methods/store', [PayoutMethodController::class, 'store'])->name('payout.method.store');
        Route::get('withdraw-methods/manual/edit/{id}', [PayoutMethodController::class, 'manualEdit'])->name('payout.manual.method.edit');
        Route::get('withdraw-methods/edit/{id}', [PayoutMethodController::class, 'edit'])->name('payout.method.edit');
        Route::put('withdraw-methods/update/{id}', [PayoutMethodController::class, 'update'])->name('payout.method.update');
        Route::post('withdraw-methods/auto-update/{id}', [PayoutMethodController::class, 'autoUpdate'])->name('payout.method.auto.update');
        Route::post('withdraw-methods/active-deactivate', [PayoutMethodController::class, 'activeDeactivate'])->name('payout.active.deactivate');
        Route::get('withdraw-methods/days/setting', [PayoutMethodController::class, 'withdrawDays'])->name('payout.withdraw.days');
        Route::post('withdraw-methods/days/setting', [PayoutMethodController::class, 'withdrawDaysUpdate'])->name('withdrawal.days.update');
        Route::match(['get', 'post'], 'currency-exchange-api-config', [BasicControlController::class, 'currencyExchangeApiConfig'])->name('currency.exchange.api.config');

        /*= MANAGE KYC =*/
        Route::get('kyc-setting/list', [KycController::class, 'index'])->name('kyc.form.list');
        Route::get('kyc-setting/create', [KycController::class, 'create'])->name('kyc.create');
        Route::post('manage-kyc/store', [KycController::class, 'store'])->name('kyc.store');
        Route::get('manage-kyc/edit/{id}', [KycController::class, 'edit'])->name('kyc.edit');
        Route::post('manage-kyc/update/{id}', [KycController::class, 'update'])->name('kyc.update');
        Route::get('kyc/{status?}', [KycController::class, 'userKycList'])->name('kyc.list');
        Route::get('kyc/search/{status?}', [KycController::class, 'userKycSearch'])->name('kyc.search');
        Route::get('kyc/view/{id}', [KycController::class, 'view'])->name('kyc.view');
        Route::post('user/kyc/action/{id}', [KycController::class, 'action'])->name('kyc.action');
        Route::get('user/kyc-search', [KycController::class, 'searchKyc'])->name('userKyc.search');

        /*= Frontend Manage =*/

        /* ====== Manage Home Style =====*/
        Route::get('home-styles',[HomeStyleController::class,'index'])->name('home.styles');
        Route::get('select/home/style/{val}',[HomeStyleController::class,'selectHomeStyle'])->name('select.home.style');

        Route::get('product-list-page-styles',[ProductController::class,'productListPageStyle'])->name('product.list.page.styles');
        Route::get('select/product-list-page/style/{val}',[ProductController::class,'selectProductListPageStyle'])->name('select.product.list.page.styles');

        Route::get('product-details-page-styles',[ProductController::class,'productDetailsPageStyle'])->name('product.details.page.styles');
        Route::get('select/product-details-page/style/{val}',[ProductController::class,'selectProductDetailsPageStyle'])->name('select.product.details.page.styles');

        Route::get('frontend/pages/{theme}', [PageController::class, 'index'])->name('page.index');
        Route::get('frontend/create-page/{theme}', [PageController::class, 'create'])->name('create.page');
        Route::post('frontend/create-page/store/{theme}', [PageController::class, 'store'])->name('create.page.store');
        Route::get('frontend/edit-page/{id}/{theme}/{language?}', [PageController::class, 'edit'])->name('edit.page');
        Route::post('frontend/update-page/{id}/{theme}', [PageController::class, 'update'])->name('update.page');
        Route::delete('frontend/page/delete/{id}', [PageController::class, 'delete'])->name('page.delete');
        Route::post('frontend/page/update-slug', [PageController::class, 'updateSlug'])->name('update.slug');
        Route::get('frontend/page/seo/{id}', [PageController::class, 'pageSEO'])->name('page.seo');
        Route::post('frontend/page/seo/update/{id}', [PageController::class, 'pageSeoUpdate'])->name('page.seo.update');
        Route::get('edit/static/page/{id}/{theme}/{language}',[PageController::class,'editStaticPage'])->name('edit.static.page');
        Route::post('update/static/page/{id}/{theme}',[PageController::class ,'updateStaticPage'])->name('update.static.page');

        Route::get('frontend/manage-menu', [ManageMenuController::class, 'manageMenu'])->name('manage.menu');
        Route::post('frontend/header-menu-item/store', [ManageMenuController::class, 'headerMenuItemStore'])->name('header.menu.item.store');
        Route::post('frontend/footer-menu-item/store', [ManageMenuController::class, 'footerMenuItemStore'])->name('footer.menu.item.store');
        Route::post('frontend/manage-menu/add-custom-link', [ManageMenuController::class, 'addCustomLink'])->name('add.custom.link');
        Route::get('frontend/manage-menu/edit-custom-link/{pageId}', [ManageMenuController::class, 'editCustomLink'])->name('edit.custom.link');
        Route::post('frontend/manage-menu/update-custom-link/{pageId}', [ManageMenuController::class, 'updateCustomLink'])->name('update.custom.link');
        Route::delete('frontend/manage-menu/delete-custom-link/{pageId}', [ManageMenuController::class, 'deleteCustomLink'])->name('delete.custom.link');
        Route::get('frontend/manage-menu/get-custom-link-data', [ManageMenuController::class, 'getCustomLinkData'])->name('get.custom.link');

        Route::get('frontend/contents/{name}', [ContentController::class, 'index'])->name('manage.content');
        Route::post('frontend/contents/store/{name}/{language}', [ContentController::class, 'store'])->name('content.store');
        Route::get('frontend/contents/item/{name}', [ContentController::class, 'manageContentMultiple'])->name('manage.content.multiple');
        Route::post('frontend/contents/item/store/{name}/{language}', [ContentController::class, 'manageContentMultipleStore'])->name('content.multiple.store');
        Route::get('frontend/contents/item/edit/{name}/{id}', [ContentController::class, 'multipleContentItemEdit'])->name('content.item.edit');
        Route::post('frontend/contents/item/update/{name}/{id}/{language}', [ContentController::class, 'multipleContentItemUpdate'])->name('multiple.content.item.update');
        Route::delete('frontend/contents/delete/{id}', [ContentController::class, 'ContentDelete'])->name('content.item.delete');

        /*====Manage Users ====*/
        Route::get('login/as/user/{id}', [UsersController::class, 'loginAsUser'])->name('login.as.user');
        Route::post('block-profile/{id}', [UsersController::class, 'blockProfile'])->name('block.profile');
        Route::get('users', [UsersController::class, 'index'])->name('users');
        Route::get('users/search', [UsersController::class, 'search'])->name('users.search');
        Route::post('users-delete-multiple', [UsersController::class, 'deleteMultiple'])->name('user.delete.multiple');
        Route::get('user/edit/{id}', [UsersController::class, 'userEdit'])->name('user.edit');
        Route::post('user/update/{id}', [UsersController::class, 'userUpdate'])->name('user.update');
        Route::post('user/email/{id}', [UsersController::class, 'EmailUpdate'])->name('user.email.update');
        Route::post('user/username/{id}', [UsersController::class, 'usernameUpdate'])->name('user.username.update');
        Route::post('user/update-balance/{id}', [UsersController::class, 'updateBalanceUpdate'])->name('user.update.balance');
        Route::post('user/password/{id}', [UsersController::class, 'passwordUpdate'])->name('user.password.update');
        Route::post('user/preferences/{id}', [UsersController::class, 'preferencesUpdate'])->name('user.preferences.update');
        Route::post('user/two-fa-security/{id}', [UsersController::class, 'userTwoFaUpdate'])->name('user.twoFa.update');
        Route::post('user/balance-update/{id}', [UsersController::class, 'userBalanceUpdate'])->name('user-balance-update');

        Route::get('user/send-email/{id}', [UsersController::class, 'sendEmail'])->name('send.email');
        Route::post('user/send-email/{id?}', [UsersController::class, 'sendMailUser'])->name('user.email.send');
        Route::get('mail-all-user', [UsersController::class, 'mailAllUser'])->name('mail.all.user');

        Route::get('user/kyc/{id}', [UsersController::class, 'userKyc'])->name('user.kyc.list');
        Route::get('user/kyc/search/{id}', [UsersController::class, 'KycSearch'])->name('user.kyc.search');

        Route::get('user/transaction/{id}', [UsersController::class, 'transaction'])->name('user.transaction');
        Route::get('user/transaction/search/{id}', [UsersController::class, 'userTransactionSearch'])->name('user.transaction.search');

        Route::get('user/payment/{id}', [UsersController::class, 'payment'])->name('user.payment');
        Route::get('user/payment/search/{id}', [UsersController::class, 'userPaymentSearch'])->name('user.payment.search');

        Route::get('user/withdraw/{id}', [UsersController::class, 'payout'])->name('user.payout');
        Route::get('user/withdraw/search/{id}', [UsersController::class, 'userPayoutSearch'])->name('user.payout.search');

        Route::get('/email-send', [UsersController::class, 'emailToUsers'])->name('email-send');
        Route::post('/email-send', [UsersController::class, 'sendEmailToUsers'])->name('email-send.store');
        Route::post('user/change-account-type/{id}', [UsersController::class, 'userChangeAccountType'])->name('user.change.account.type');
        Route::delete('user/delete/{id}', [UsersController::class, 'userDelete'])->name('user.delete');

        Route::get('users/add', [UsersController::class, 'userAdd'])->name('users.add');
        Route::post('users/store', [UsersController::class, 'userStore'])->name('user.store');
        Route::get('users/added-successfully/{id}', [UsersController::class, 'userCreateSuccessMessage'])
            ->name('user.create.success.message');
        Route::get('user/view-profile/{id}', [UsersController::class, 'userViewProfile'])->name('user.view.profile');


        /* ====== Transaction Log =====*/
        Route::get('transaction', [TransactionLogController::class, 'transaction'])->name('transaction');
        Route::get('transaction/search', [TransactionLogController::class, 'transactionSearch'])->name('transaction.search');

        /* ====== Payment Log =====*/
        Route::get('payment/log', [PaymentLogController::class, 'index'])->name('payment.log');
        Route::get('payment/search', [PaymentLogController::class, 'search'])->name('payment.search');
        Route::get('payment/pending', [PaymentLogController::class, 'pending'])->name('payment.pending');
        Route::get('payment/pending/request', [PaymentLogController::class, 'paymentRequest'])->name('payment.request');
        Route::put('payment/action/{id}', [PaymentLogController::class, 'action'])->name('payment.action');

        /* ====== Payout Log =====*/
        Route::get('withdraw/log', [PayoutLogController::class, 'index'])->name('payout.log');
        Route::get('withdraw/search', [PayoutLogController::class, 'search'])->name('payout.search');
        Route::get('withdraw/pending', [PayoutLogController::class, 'pending'])->name('payout.pending');
        Route::put('withdraw/action/{id}', [PayoutLogController::class, 'action'])->name('payout.action');


        //Product
        Route::get('product/list', [ProductController::class, 'index'])->name('product.list');
        Route::get('product/search', [ProductController::class, 'productSearch'])->name('product.search');
        Route::get('product/create', [ProductController::class, 'productCreate'])->name('product.create');
        Route::post('product/store', [ProductController::class, 'productStore'])->name('product.store');
        Route::get('product/edit/{id}', [ProductController::class, 'productEdit'])->name('product.edit');
        Route::post('product/update/{id}', [ProductController::class, 'productUpdate'])->name('product.update');
        Route::get('product/seo-page/{id}', [ProductController::class, 'productSeo'])->name('product.seo');
        Route::post('product/seo-update/{id}', [ProductController::class, 'productSeoUpdate'])->name('product.seo.Update');
        Route::delete('product/delete/{id}', [ProductController::class, 'productDestroy'])->name('product.destroy');
        Route::post('product/delete-multiple', [ProductController::class, 'productDestroyMultiple'])->name('product.destroy.multiple');
        Route::post('product/publish-multiple', [ProductController::class, 'productPublishMultiple'])->name('product.publish.multiple');
        Route::post('product/unpublish-multiple', [ProductController::class, 'productUnpublishMultiple'])->name('product.unpublish.multiple');
        Route::post('product/set-to-home', [ProductController::class, 'setToHome'])->name('product.setToHome');
        Route::post('product/slug-update', [ProductController::class, 'productSlugUpdate'])->name('product.slug.update');

        Route::get('get-subcategory', [ProductController::class, 'getSubcategory'])->name('product.getSubcategory');

        //Product Categories CRUD
        Route::get('product/categories', [CategoriesController::class, 'index'])->name('product_categories');
        Route::get('product/categories/search', [CategoriesController::class, 'categoriesSearch'])->name('product_categories.search');
        Route::get('product/categories/create', [CategoriesController::class, 'create'])->name('product_categories.create');
        Route::post('product/categories/store', [CategoriesController::class, 'store'])->name('product_categories.store');
        Route::get('product/categories/edit/{id}', [CategoriesController::class, 'edit'])->name('product_categories.edit');
        Route::post('product/categories/update/{id}', [CategoriesController::class, 'update'])->name('product_categories.update');
        Route::delete('product/categories/delete/{id}', [CategoriesController::class, 'destroy'])->name('product_categories.destroy');
        Route::post('product/categories/delete-multiple', [CategoriesController::class, 'destroyMultiple'])->name('product_categories.destroy.multiple');
        Route::post('product/categories/set-to-home', [CategoriesController::class, 'setToHome'])->name('product_categories.setToHome');

        //Product Sub Categories CRUD
        Route::get('product/subcategories', [SubcategoriesController::class, 'index'])->name('product_subcategories');
        Route::get('product/subcategories/search', [SubcategoriesController::class, 'subCategoriesSearch'])->name('product_subcategories.search');
        Route::get('product/subcategories/create', [SubcategoriesController::class, 'create'])->name('product_subcategories.create');
        Route::post('product/subcategories/store', [SubcategoriesController::class, 'store'])->name('product_subcategories.store');
        Route::get('product/subcategories/edit/{id}', [SubcategoriesController::class, 'edit'])->name('product_subcategories.edit');
        Route::post('product/subcategories/update/{id}', [SubcategoriesController::class, 'update'])->name('product_subcategories.update');
        Route::delete('product/subcategories/delete/{id}', [SubcategoriesController::class, 'destroy'])->name('product_subcategories.destroy');

        //Product Attributes CRUD
        Route::get('product/variant-attributes', [VariantAttributeController::class, 'index'])->name('product_attributes');
        Route::get('product/variant-attributes/search', [VariantAttributeController::class, 'attributesSearch'])->name('product_attributes.search');
        Route::get('product/variant-attributes/create', [VariantAttributeController::class, 'create'])->name('product_attributes.create');
        Route::post('product/variant-attributes/store', [VariantAttributeController::class, 'store'])->name('product_attributes.store');
        Route::get('product/variant-attributes/edit/{id}', [VariantAttributeController::class, 'edit'])->name('product_attributes.edit');
        Route::post('product/variant-attributes/update/{id}', [VariantAttributeController::class, 'update'])->name('product_attributes.update');
        Route::delete('product/variant-attributes/delete/{id}', [VariantAttributeController::class, 'destroy'])->name('product_attributes.destroy');

        //Product Coupon CRUD
        Route::get('product/coupon', [CouponController::class, 'index'])->name('product.coupon');
        Route::get('product/coupon/search', [CouponController::class, 'couponSearch'])->name('product.coupon.search');
        Route::get('product/coupon/create', [CouponController::class, 'create'])->name('product.coupon.create');
        Route::post('product/coupon/store', [CouponController::class, 'store'])->name('product.coupon.store');
        Route::get('product/coupon/edit/{id}', [CouponController::class, 'edit'])->name('product.coupon.edit');
        Route::post('product/coupon/update/{id}', [CouponController::class, 'update'])->name('product.coupon.update');
        Route::delete('product/coupon/delete/{id}', [CouponController::class, 'destroy'])->name('product.coupon.destroy');

        //Product Order Manage
        Route::get('product/orders', [OrderController::class, 'index'])->name('product.order.list');
        Route::get('product/orders/search', [OrderController::class, 'orderSearch'])->name('product.order.search');

        Route::match(['get', 'post'],'product/{userName}/before-orders', [OrderController::class, 'userBeforeOrders'])->name('product.user.before.orders');
        Route::get('product/{userName}/before-orders-search', [OrderController::class, 'userBeforeOrdersSearch'])->name('product.user.before.orders.search');

        Route::get('product/order-details/{order_number}', [OrderController::class, 'orderDetails'])->name('product.order.details.view');
        Route::post('product/order-stage-change/{id}', [OrderController::class, 'OrderStageChange'])->name('product.order.stage.change');
        Route::post('product/order-details-delete', [OrderController::class, 'orderItemDelete'])->name('product.orders.delete');
        Route::get('product/order-invoice/{order_number}', [OrderController::class, 'orderInvoice'])->name('product.order.invoice');

        //Product Order Manage
        Route::get('refunds', [RefundController::class, 'refundOrders'])->name('refund.orders');
        Route::get('refund/search', [RefundController::class, 'refundOrderSearch'])->name('refund.order.search');
        Route::get('refund/order-details/{order_number}', [RefundController::class, 'refundOrderDetails'])->name('refund.order.details.view');

        //Product delivery Man
        Route::get('delivery-man/list', [DeliveryManController::class, 'index'])->name('delivery.men');
        Route::get('delivery-man/search', [DeliveryManController::class, 'delivaryManSearch'])->name('delivery.men.search');
        Route::get('delivery-man/create', [DeliveryManController::class, 'create'])->name('delivery.men.create');
        Route::post('delivery-man/store', [DeliveryManController::class, 'store'])->name('delivery.men.store');
        Route::get('delivery-man/edit/{id}', [DeliveryManController::class, 'edit'])->name('delivery.men.edit');
        Route::post('delivery-man/update/{id}', [DeliveryManController::class, 'update'])->name('delivery.men.update');
        Route::delete('delivery-man/delete/{id}', [DeliveryManController::class, 'destroy'])->name('delivery.men.destroy');
        Route::post('delivery-man/get-collection/{id}', [DeliveryManController::class, 'getCollection'])->name('delivery.men.getCollection');

        Route::get('login/as/delivery-man/{id}', [DeliveryManController::class, 'loginAsDeliveryMan'])->name('login.as.delivery.man');



        //Vendor Manage
        Route::get('vendor-list', [VendorManageController::class, 'index'])->name('vendor.list');
        Route::get('vendor-list/search', [VendorManageController::class, 'vendorSearch'])->name('vendor.search');

        //Customer Manage
        Route::get('customer-list', [CustomerManageController::class, 'index'])->name('customer.list');
        Route::get('customer-list/search', [CustomerManageController::class, 'customerSearch'])->name('customer.search');

        // Blog Category
        Route::get('blog-category/list', [BlogCategoryController::class, 'list'])->name('blog.category.list');
        Route::get('blog-category/create', [BlogCategoryController::class, 'create'])->name('blog.category.create');
        Route::post('blog-category/store', [BlogCategoryController::class, 'store'])->name('blog.category.store');
        Route::get('blog-category/edit/{id}/{language}', [BlogCategoryController::class, 'edit'])->name('blog.category.edit');
        Route::post('blog-category/update/{id}/{language}', [BlogCategoryController::class, 'update'])->name('blog.category.update');
        Route::get('blog-category/delete/{id}', [BlogCategoryController::class, 'delete'])->name('blog.category.delete');

        Route::get('blog/list', [BlogController::class, 'list'])->name('blog.list');
        Route::get('blog/search/list', [BlogController::class, 'search'])->name('blog.search');
        Route::get('blog/create', [BlogController::class, 'create'])->name('blog.create');
        Route::post('blog/store', [BlogController::class, 'store'])->name('blog.store');
        Route::get('blog/edit/{id}/{language?}', [BlogController::class, 'edit'])->name('blog.edit');
        Route::post('blog/update/{id}/{language?}', [BlogController::class, 'update'])->name('blog.update');
        Route::get('blog/delete/{id}', [BlogController::class, 'delete'])->name('blog.delete');
        Route::get('blog/seo/{id}', [BlogController::class, 'seo'])->name('blog.seo');
        Route::post('blog/seo/update/{id}', [BlogController::class, 'seoUpdate'])->name('blog.seo.update');
        Route::post('blogs/slug/update', [BlogController::class, 'slugUpdate'])->name('slug.update');



        // blog style change
        Route::get('blog-styles',[BlogController::class,'blogStyles'])->name('blog.styles');
        Route::get('select/blog/style/{val}',[BlogController::class,'selectBlogStyle'])->name('select.blog.style');

        // subscriber
        Route::get('subscriber', [SubscriberController::class, 'index'])->name('subscriber');
        Route::get('subscriber-search', [SubscriberController::class, 'subscriberSearch'])->name('subscriber.search');
        Route::delete('subscriber/remove/{id}', [SubscriberController::class, 'remove'])->name('subscriber.remove');
        Route::get('subscriber/send-email/{id}', [SubscriberController::class, 'sendEmailForm'])->name('subscriber.sendEmailForm');
        Route::post('subscriber/send-email/{id}', [SubscriberController::class, 'sendEmail'])->name('subscriber.sendEmail');

        // Chatbot Revenue (Dummy)
        Route::get('chatbot-revenue', [App\Http\Controllers\Admin\ChatbotSubscriptionAdminController::class, 'index'])->name('chatbot.revenue');
        
        // Transaction Revenue (Dummy)
        Route::get('transaction-revenue', [App\Http\Controllers\Admin\TransactionRevenueController::class, 'index'])->name('transaction.revenue');




    });

});


