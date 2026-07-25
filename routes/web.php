<?php

use App\Livewire\Admin\Auth\Login as AdminLogin;
use App\Livewire\Storefront\Home;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\PaymentWebhookController;
use App\Livewire\Storefront\CheckoutCallback;
use App\Livewire\Storefront\Auth\Login as CustomerLogin;
use App\Livewire\Storefront\Auth\Register;
use App\Livewire\Storefront\Auth\VerifyEmail;
use App\Livewire\Storefront\Auth\ForgotPassword;
use App\Livewire\Storefront\Auth\ResetPassword;
use App\Livewire\Storefront\Account\Profile;
use App\Livewire\Storefront\Account\OrderHistory;
use App\Livewire\Storefront\Account\OrderDetail;

use Illuminate\Support\Facades\Route;

Route::get('/', Home::class)->name('home');

Route::get('/shop', \App\Livewire\Storefront\Shop::class)->name('shop');

Route::get('/cart', \App\Livewire\Storefront\CartPage::class)->name('cart');

Route::get('/product/{slug}', \App\Livewire\Storefront\ProductDetail::class)->name('product.show');

Route::get('/checkout', \App\Livewire\Storefront\CheckoutPage::class)->name('checkout');

Route::get('/checkout/callback/{gateway}', CheckoutCallback::class)->name('checkout.callback');

Route::post('/webhooks/paystack', [PaymentWebhookController::class, 'paystack'])->name('webhooks.paystack');
Route::post('/webhooks/flutterwave', [PaymentWebhookController::class, 'flutterwave'])->name('webhooks.flutterwave');

Route::middleware('guest')->group(function () {
    Route::get('/login', CustomerLogin::class)->name('login');
    Route::get('/register', Register::class)->name('register');
    Route::get('/forgot-password', ForgotPassword::class)->name('password.request');
});

Route::get('/verify-email', VerifyEmail::class)->name('verify-email');
Route::get('/reset-password', ResetPassword::class)->name('password.reset');

Route::middleware('auth')->group(function () {
    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect()->route('login');
    })->name('logout');

    Route::get('/account', Profile::class)->name('account');
    Route::get('/account/orders', OrderHistory::class)->name('account.orders');
    Route::get('/account/orders/{orderNumber}', OrderDetail::class)->name('account.orders.show');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', AdminLogin::class)->name('login')->middleware('guest');
    Route::get('/forgot-password', \App\Livewire\Admin\Auth\ForgotPassword::class)->name('password.request')->middleware('guest');
    Route::get('/reset-password', \App\Livewire\Admin\Auth\ResetPassword::class)->name('password.reset')->middleware('guest');

    Route::middleware(['auth', 'staff'])->group(function () {
        Route::get('/dashboard', \App\Livewire\Admin\Dashboard::class)->name('dashboard');

        Route::get('/categories', \App\Livewire\Admin\Categories\Index::class)->name('categories.index');

        Route::get('/option-groups', \App\Livewire\Admin\OptionGroups\Index::class)->name('option-groups.index');

        Route::get('/products', \App\Livewire\Admin\Products\Index::class)->name('products.index');
        Route::get('/products/create', \App\Livewire\Admin\Products\Form::class)->name('products.create');
        Route::get('/products/{product}/edit', \App\Livewire\Admin\Products\Form::class)->name('products.edit');

        Route::get('/shipping', \App\Livewire\Admin\ShippingZones\Index::class)->name('shipping.index');

        Route::get('/coupons', \App\Livewire\Admin\Coupons\Index::class)->name('coupons.index');

        Route::get('/weight-tiers', \App\Livewire\Admin\WeightTiers\Index::class)->name('weight-tiers.index');

        Route::post('/logout', function () {
            Auth::logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();
            return redirect()->route('admin.login');
        })->name('logout');
    });
});