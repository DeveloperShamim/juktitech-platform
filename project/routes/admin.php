<?php

use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\Auth\PasswordController;
use App\Http\Controllers\Admin\CampaignApplicationController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\CustomRequestController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\FeaturedProjectController;
use App\Http\Controllers\Admin\HomepageController;
use App\Http\Controllers\Admin\InboxController;
use App\Http\Controllers\Admin\InstallationController;
use App\Http\Controllers\Admin\IntegrationController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\PricingController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TechStackController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin panel (English only)
|--------------------------------------------------------------------------
| Loaded from bootstrap/app.php with the "web" middleware, the /admin prefix
| and "admin." route names. There is no public registration route.
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware(['auth', 'admin.active'])->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    // Every admin can change their own password and login email.
    Route::get('account/password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('account/password', [PasswordController::class, 'update'])->middleware('throttle:6,1')->name('password.update');
    Route::put('account/email', [PasswordController::class, 'updateEmail'])->middleware('throttle:6,1')->name('account.email.update');

    Route::get('/', DashboardController::class)->middleware('can:dashboard.view')->name('dashboard');

    // Orders
    Route::middleware('can:orders.manage')->group(function () {
        Route::get('orders/create', [OrderController::class, 'create'])->name('orders.create');
        Route::post('orders', [OrderController::class, 'store'])->name('orders.store');
        Route::put('orders/{order}', [OrderController::class, 'update'])->name('orders.update');
    });
    Route::middleware('can:orders.view')->group(function () {
        Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    });
    Route::middleware('can:orders.delete')->group(function () {
        Route::delete('orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');
    });

    // Customers
    Route::middleware('can:customers.manage')->group(function () {
        Route::get('customers/create', [CustomerController::class, 'create'])->name('customers.create');
        Route::post('customers', [CustomerController::class, 'store'])->name('customers.store');
        Route::get('customers/{customer}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
        Route::put('customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');
    });
    Route::middleware('can:customers.view')->group(function () {
        Route::get('customers', [CustomerController::class, 'index'])->name('customers.index');
        Route::get('customers/{customer}', [CustomerController::class, 'show'])->name('customers.show');
    });

    // Payments
    Route::middleware('can:payments.record')->group(function () {
        Route::get('payments/create', [PaymentController::class, 'create'])->name('payments.create');
        Route::post('payments', [PaymentController::class, 'store'])->name('payments.store');
    });
    Route::middleware('can:payments.view')->group(function () {
        Route::get('payments', [PaymentController::class, 'index'])->name('payments.index');
    });
    Route::middleware('can:payments.verify')->group(function () {
        Route::put('payments/{payment}/verify', [PaymentController::class, 'verify'])->name('payments.verify');
        Route::put('payments/{payment}/reject', [PaymentController::class, 'reject'])->name('payments.reject');
    });

    // Installations
    Route::middleware('can:delivery.view')->group(function () {
        Route::get('installations', [InstallationController::class, 'index'])->name('installations.index');
        Route::get('installations/{installation}', [InstallationController::class, 'show'])->name('installations.show');
    });
    Route::middleware('can:delivery.manage')->group(function () {
        Route::put('installations/{installation}', [InstallationController::class, 'update'])->name('installations.update');
    });

    // Customizations (Custom Requests)
    Route::middleware('can:delivery.manage')->group(function () {
        Route::get('customizations/create', [CustomRequestController::class, 'create'])->name('customizations.create');
        Route::post('customizations', [CustomRequestController::class, 'store'])->name('customizations.store');
        Route::put('customizations/{customization}', [CustomRequestController::class, 'update'])->name('customizations.update');
    });
    Route::middleware('can:delivery.view')->group(function () {
        Route::get('customizations', [CustomRequestController::class, 'index'])->name('customizations.index');
        Route::get('customizations/{customization}', [CustomRequestController::class, 'show'])->name('customizations.show');
    });

    // Products
    Route::middleware('can:products.view')->group(function () {
        Route::get('products', [ProductController::class, 'index'])->name('products.index');
    });
    Route::middleware('can:products.manage')->group(function () {
        Route::get('products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('products', [ProductController::class, 'store'])->name('products.store');
        Route::get('products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    });

    // Pricing
    Route::middleware('can:pricing.view')->group(function () {
        Route::get('pricing', [PricingController::class, 'index'])->name('pricing.index');
    });
    Route::middleware('can:pricing.manage')->group(function () {
        Route::get('pricing/{package}/edit', [PricingController::class, 'edit'])->name('pricing.edit');
        Route::put('pricing/{package}', [PricingController::class, 'update'])->name('pricing.update');
    });

    // Content: Services, Portfolio, FAQs
    Route::middleware('can:content.manage')->group(function () {
        Route::resource('services', ServiceController::class)->except(['show']);
        Route::resource('portfolio', PortfolioController::class)->except(['show']);
        Route::resource('faqs', FaqController::class)->except(['show']);

        // Homepage (agency redesign): project cards, tools strip and section text
        Route::resource('featured-projects', FeaturedProjectController::class)->except(['show']);
        Route::resource('tech-stack', TechStackController::class)->except(['show']);
        Route::get('homepage', [HomepageController::class, 'edit'])->name('homepage.edit');
        Route::put('homepage', [HomepageController::class, 'update'])->name('homepage.update');
    });

    // Campaign Applications
    Route::middleware('can:applications.view')->group(function () {
        Route::get('campaign', [CampaignApplicationController::class, 'index'])->name('campaign.index');
        Route::get('campaign/{application}', [CampaignApplicationController::class, 'show'])->name('campaign.show');
    });
    Route::middleware('can:applications.manage')->group(function () {
        Route::put('campaign/{application}', [CampaignApplicationController::class, 'update'])->name('campaign.update');
    });
    Route::middleware('can:applications.delete')->group(function () {
        Route::delete('campaign/{application}', [CampaignApplicationController::class, 'destroy'])->name('campaign.destroy');
    });

    // Contact Messages
    Route::middleware('can:messages.view')->group(function () {
        Route::get('messages', [ContactMessageController::class, 'index'])->name('messages.index');
        Route::get('messages/{message}', [ContactMessageController::class, 'show'])->name('messages.show');
    });
    Route::middleware('can:messages.manage')->group(function () {
        Route::put('messages/{message}', [ContactMessageController::class, 'update'])->name('messages.update');
    });
    Route::middleware('can:messages.delete')->group(function () {
        Route::delete('messages/{message}', [ContactMessageController::class, 'destroy'])->name('messages.destroy');
    });

    // Email inbox (info@ mailbox over IMAP/SMTP)
    Route::middleware('can:settings.manage')->group(function () {
        Route::get('inbox/settings', [InboxController::class, 'settings'])->name('inbox.settings');
        Route::put('inbox/settings', [InboxController::class, 'updateSettings'])->name('inbox.settings.update');
    });
    Route::middleware('can:messages.manage')->group(function () {
        Route::get('inbox/compose', [InboxController::class, 'compose'])->name('inbox.compose');
        Route::post('inbox/send', [InboxController::class, 'send'])->name('inbox.send');
        Route::post('inbox/{folder}/{uid}/unread', [InboxController::class, 'markUnread'])->whereIn('folder', ['inbox', 'sent', 'junk', 'trash'])->whereNumber('uid')->name('inbox.unread');
    });
    Route::middleware('can:messages.delete')->group(function () {
        Route::delete('inbox/{folder}/{uid}', [InboxController::class, 'destroy'])->whereIn('folder', ['inbox', 'sent', 'junk', 'trash'])->whereNumber('uid')->name('inbox.destroy');
    });
    Route::middleware('can:messages.view')->group(function () {
        Route::get('inbox', [InboxController::class, 'index'])->name('inbox.index');
        Route::get('inbox/{folder}/{uid}', [InboxController::class, 'show'])->whereIn('folder', ['inbox', 'sent', 'junk', 'trash'])->whereNumber('uid')->name('inbox.show');
        Route::get('inbox/{folder}/{uid}/attachments/{index}', [InboxController::class, 'attachment'])->whereIn('folder', ['inbox', 'sent', 'junk', 'trash'])->whereNumber('uid')->whereNumber('index')->name('inbox.attachment');
    });

    // Settings & Tracking Integrations
    Route::middleware('can:settings.view')->group(function () {
        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::get('integrations', [IntegrationController::class, 'index'])->name('integrations.index');
    });
    Route::middleware('can:settings.manage')->group(function () {
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
        Route::put('integrations', [IntegrationController::class, 'update'])->name('integrations.update');
        Route::post('integrations/test-meta', [IntegrationController::class, 'testMetaCapi'])->name('integrations.test-meta');
        Route::post('integrations/check-gtm', [IntegrationController::class, 'checkGtm'])->name('integrations.check-gtm');
    });
    // Employees: staff profiles, logins and roles
    Route::middleware('can:users.manage')->group(function () {
        Route::get('employees', [EmployeeController::class, 'index'])->name('employees.index');
        Route::get('employees/create', [EmployeeController::class, 'create'])->name('employees.create');
        Route::post('employees', [EmployeeController::class, 'store'])->name('employees.store');
        Route::get('employees/{employee}', [EmployeeController::class, 'show'])->name('employees.show');
        Route::get('employees/{employee}/edit', [EmployeeController::class, 'edit'])->name('employees.edit');
        Route::put('employees/{employee}', [EmployeeController::class, 'update'])->name('employees.update');
        Route::put('employees/{employee}/password', [EmployeeController::class, 'updatePassword'])->middleware('throttle:10,1')->name('employees.password');
        Route::delete('employees/{employee}', [EmployeeController::class, 'destroy'])->name('employees.destroy');
        Route::post('employees/{employee}/restore', [EmployeeController::class, 'restore'])->whereNumber('employee')->name('employees.restore');
    });
    Route::middleware('can:roles.manage')->group(function () {
        Route::get('roles', [RoleController::class, 'index'])->name('roles.index');
        Route::get('roles/create', [RoleController::class, 'create'])->name('roles.create');
        Route::post('roles', [RoleController::class, 'store'])->name('roles.store');
        Route::get('roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit');
        Route::put('roles/{role}', [RoleController::class, 'update'])->name('roles.update');
        Route::delete('roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');
    });
});
