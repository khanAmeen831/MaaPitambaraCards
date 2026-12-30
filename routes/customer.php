<?php

use App\Livewire\Customer\Career;
use App\Livewire\Customer\Catalog;
use App\Livewire\Customer\Contact;
use App\Livewire\Customer\Home;
use App\Livewire\Customer\Page;
use App\Livewire\Customer\ProductDetails;
use App\Livewire\Customer\Quote;
use Illuminate\Support\Facades\Route;

Route::name('customer.')->group(function () {
    Route::get('/', Home::class)->name('home');
    Route::get('/catalog', Catalog::class)->name('catalog');
    Route::get('/categories/{categoryId}', Catalog::class)->whereNumber('categoryId')->name('categories.show');
    Route::get('/categories/{categoryId}/subcategories/{subcategoryId}', Catalog::class)->whereNumber(['categoryId', 'subcategoryId'])->name('subcategories.show');
    Route::get('/products/{productId}', ProductDetails::class)->whereNumber('productId')->name('products.show');
    Route::get('/about', Page::class)->defaults('page', 'about')->name('about');
    Route::get('/customers', Page::class)->defaults('page', 'customers')->name('customers');
    Route::get('/disclaimer', Page::class)->defaults('page', 'disclaimer')->name('disclaimer');
    Route::get('/terms-and-conditions', Page::class)->defaults('page', 'terms')->name('terms');
    Route::get('/privacy-policy', Page::class)->defaults('page', 'privacy')->name('privacy');
    Route::get('/refund-cancellation-policy', Page::class)->defaults('page', 'refund')->name('refund');
    Route::get('/shipping-delivery-policy', Page::class)->defaults('page', 'shipping')->name('shipping');
    Route::get('/services/id-cards', Page::class)->defaults('page', 'services-id')->name('services.id');
    Route::get('/services/stationery', Page::class)->defaults('page', 'services-stationery')->name('services.stationery');
    Route::get('/services/promotional-gifts', Page::class)->defaults('page', 'services-promo')->name('services.promo');
    Route::get('/contact', Contact::class)->name('contact');
    Route::get('/careers', Career::class)->name('career');
    Route::get('/quote', Quote::class)->name('quote');
});
