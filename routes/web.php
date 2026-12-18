<?php

use App\Livewire\Admin\Categories;
use App\Livewire\Admin\ChangePassword;
use App\Livewire\Admin\Login;
use App\Livewire\Admin\ProductDetails;
use App\Livewire\Admin\ProductForm;
use App\Livewire\Admin\Products;
use App\Livewire\Admin\Profile;
use App\Livewire\Admin\SliderDetails;
use App\Livewire\Admin\Sliders;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', Login::class)->name('login');

    Route::middleware('auth:admin')->group(function () {
        Route::view('/', 'admin.dashboard')->name('dashboard');
        Route::get('profile', Profile::class)->name('profile');
        Route::get('change-password', ChangePassword::class)->name('password');
        Route::get('categories', Categories::class)->name('categories');
        Route::get('sliders', Sliders::class)->name('sliders');
        Route::get('sliders/{sliderId}', SliderDetails::class)->whereNumber('sliderId')->name('sliders.show');
        Route::get('products', Products::class)->name('products');
        Route::get('products/create', ProductForm::class)->name('products.create');
        Route::get('products/{productId}/edit', ProductForm::class)->whereNumber('productId')->name('products.edit');
        Route::get('products/{productId}', ProductDetails::class)->whereNumber('productId')->name('products.show');
    });
});
