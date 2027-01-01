<?php

use App\Http\Controllers\Admin\QuoteInquiryAttachmentController;
use App\Http\Controllers\School\StudentPhotoController;
use App\Livewire\Admin\AboutSettings;
use App\Livewire\Admin\Careers;
use App\Livewire\Admin\Categories;
use App\Livewire\Admin\ChangePassword;
use App\Livewire\Admin\ContactInquiries;
use App\Livewire\Admin\ContactSettings;
use App\Livewire\Admin\DisclaimerSettings;
use App\Livewire\Admin\LegalSettings;
use App\Livewire\Admin\Login;
use App\Livewire\Admin\OurCustomers;
use App\Livewire\Admin\ProductDetails;
use App\Livewire\Admin\ProductForm;
use App\Livewire\Admin\Products;
use App\Livewire\Admin\Profile;
use App\Livewire\Admin\QuoteInquiries;
use App\Livewire\Admin\SliderDetails;
use App\Livewire\Admin\Sliders;
use App\Livewire\Admin\Testimonials;
use App\Livewire\Admin\WhyChooseUs;
use App\Livewire\School\Dashboard as SchoolDashboard;
use App\Livewire\School\Login as SchoolLogin;
use Illuminate\Support\Facades\Route;

require __DIR__.'/customer.php';

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', Login::class)->name('login');

    Route::middleware('auth:admin')->group(function () {
        Route::view('/', 'admin.dashboard')->name('dashboard');
        Route::get('profile', Profile::class)->name('profile');
        Route::get('change-password', ChangePassword::class)->name('password');
        Route::get('categories', Categories::class)->name('categories');
        Route::get('sliders', Sliders::class)->name('sliders');
        Route::get('sliders/{sliderId}', SliderDetails::class)->whereNumber('sliderId')->name('sliders.show');
        Route::get('why-choose-us', WhyChooseUs::class)->name('why-choose-us');
        Route::get('testimonials', Testimonials::class)->name('testimonials');
        Route::get('our-customers', OurCustomers::class)->name('our-customers');
        Route::get('careers', Careers::class)->name('careers');
        Route::get('contact-inquiries', ContactInquiries::class)->name('contact-inquiries');
        Route::get('quote-inquiries', QuoteInquiries::class)->name('quote-inquiries');
        Route::get('quote-inquiries/{inquiryId}/attachment', QuoteInquiryAttachmentController::class)
            ->whereNumber('inquiryId')
            ->name('quote-inquiries.attachment');
        Route::get('settings/about', AboutSettings::class)->name('settings.about');
        Route::get('settings/contact', ContactSettings::class)->name('settings.contact');
        Route::get('settings/disclaimer', DisclaimerSettings::class)->name('settings.disclaimer');
        Route::get('settings/legal', LegalSettings::class)->name('settings.legal');
        Route::get('settings/refund-cancellation-policy', LegalSettings::class)->defaults('policy', 'refund')->name('settings.refund');
        Route::get('settings/shipping-delivery-policy', LegalSettings::class)->defaults('policy', 'shipping')->name('settings.shipping');
        Route::get('products', Products::class)->name('products');
        Route::get('products/create', ProductForm::class)->name('products.create');
        Route::get('products/{productId}/edit', ProductForm::class)->whereNumber('productId')->name('products.edit');
        Route::get('products/{productId}', ProductDetails::class)->whereNumber('productId')->name('products.show');
    });

});

Route::prefix('school')->name('school.')->group(function () {
    Route::get('login', SchoolLogin::class)->name('login');
    Route::middleware('auth:school')->group(function () {
        Route::get('students/{student}/photo', StudentPhotoController::class)
            ->whereNumber('student')
            ->name('students.photo');
        Route::get('dashboard', SchoolDashboard::class)->name('dashboard');
    });
});
