<?php

use App\Http\Controllers\WebController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [WebController::class, 'home'])->name('home');
Route::get('/about', [WebController::class, 'about'])->name('about');
Route::get('/contacts', [WebController::class, 'contacts'])->name('contacts');
Route::get('/articles', [WebController::class, 'articles'])->name('articles');
Route::get('/articles/{slug}', [WebController::class, 'article'])->name('articles.show');
Route::get('/promotions', [WebController::class, 'promotions'])->name('promotions');
Route::get('/reviews', [WebController::class, 'reviews'])->name('reviews');
Route::post('/reviews', [WebController::class, 'storeReview'])->name('reviews.store');
Route::get('/faq', [WebController::class, 'faq'])->name('faq');
Route::get('/sitemap.xml', [WebController::class, 'sitemap'])->name('sitemap');

Route::get('/catalog', [WebController::class, 'catalog'])->name('catalog');
Route::get('/catalog/{slug}', [WebController::class, 'product'])->name('product.show');

Route::get('/cart', [WebController::class, 'cart'])->name('cart');
Route::post('/cart/add/{id}', [WebController::class, 'cartAdd'])->name('cart.add');
Route::patch('/cart/{id}', [WebController::class, 'cartUpdate'])->name('cart.update');
Route::delete('/cart/{id}', [WebController::class, 'cartRemove'])->name('cart.remove');

Route::middleware('auth')->group(function () {
    Route::get('/checkout', [WebController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [WebController::class, 'orderSave'])->name('checkout.store');

    Route::get('/profile', [WebController::class, 'profile'])->name('profile');
    Route::post('/profile', [WebController::class, 'profileSave'])->name('profile.update');
    Route::get('/profile/orders', [WebController::class, 'myOrders'])->name('profile.orders');
    Route::delete('/profile/orders/{id}', [WebController::class, 'orderCancel'])->name('profile.orders.cancel');
});

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [WebController::class, 'admin'])->name('dashboard');

    Route::get('/products', [WebController::class, 'adminProducts'])->name('products');
    Route::get('/products/create', [WebController::class, 'adminProductAdd'])->name('products.create');
    Route::post('/products', [WebController::class, 'adminProductCreate'])->name('products.store');
    Route::get('/products/{id}/edit', [WebController::class, 'adminProductEdit'])->name('products.edit');
    Route::post('/products/{id}', [WebController::class, 'adminProductSave'])->name('products.update');
    Route::delete('/products/{id}', [WebController::class, 'adminProductDelete'])->name('products.destroy');

    Route::get('/categories', [WebController::class, 'adminCategories'])->name('categories');
    Route::post('/categories', [WebController::class, 'adminCategoryCreate'])->name('categories.store');
    Route::post('/categories/{id}', [WebController::class, 'adminCategorySave'])->name('categories.update');
    Route::delete('/categories/{id}', [WebController::class, 'adminCategoryDelete'])->name('categories.destroy');

    Route::get('/orders', [WebController::class, 'adminOrders'])->name('orders');
    Route::get('/orders/{id}', [WebController::class, 'adminOrder'])->name('orders.show');
    Route::post('/orders/{id}/status', [WebController::class, 'adminOrderStatus'])->name('orders.status');

    Route::get('/articles', [WebController::class, 'adminArticles'])->name('articles');
    Route::get('/articles/create', [WebController::class, 'adminArticleAdd'])->name('articles.create');
    Route::post('/articles', [WebController::class, 'adminArticleCreate'])->name('articles.store');
    Route::get('/articles/{id}/edit', [WebController::class, 'adminArticleEdit'])->name('articles.edit');
    Route::post('/articles/{id}', [WebController::class, 'adminArticleSave'])->name('articles.update');
    Route::delete('/articles/{id}', [WebController::class, 'adminArticleDelete'])->name('articles.destroy');

    Route::get('/promotions', [WebController::class, 'adminPromotions'])->name('promotions');
    Route::get('/promotions/create', [WebController::class, 'adminPromotionAdd'])->name('promotions.create');
    Route::post('/promotions', [WebController::class, 'adminPromotionCreate'])->name('promotions.store');
    Route::get('/promotions/{id}/edit', [WebController::class, 'adminPromotionEdit'])->name('promotions.edit');
    Route::post('/promotions/{id}', [WebController::class, 'adminPromotionSave'])->name('promotions.update');
    Route::delete('/promotions/{id}', [WebController::class, 'adminPromotionDelete'])->name('promotions.destroy');

    Route::get('/reviews', [WebController::class, 'adminReviews'])->name('reviews');
    Route::post('/reviews/{id}/approve', [WebController::class, 'adminReviewStatus'])->name('reviews.approve');
    Route::delete('/reviews/{id}', [WebController::class, 'adminReviewDelete'])->name('reviews.destroy');

    Route::get('/faq', [WebController::class, 'adminFaq'])->name('faq');
    Route::post('/faq', [WebController::class, 'adminFaqCreate'])->name('faq.store');
    Route::post('/faq/{id}', [WebController::class, 'adminFaqSave'])->name('faq.update');
    Route::delete('/faq/{id}', [WebController::class, 'adminFaqDelete'])->name('faq.destroy');

    Route::get('/settings', [WebController::class, 'adminSettings'])->name('settings');
    Route::post('/settings', [WebController::class, 'adminSettingsSave'])->name('settings.update');
});

Auth::routes();
Route::get('/home', function () {
    return redirect()->route('profile');
})->name('laravel.home');
