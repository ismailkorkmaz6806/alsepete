<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\SellerManagementController;
use App\Http\Controllers\CategoryShowController;
use App\Http\Controllers\CompareController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\LoyaltyPointController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderTrackingController;
use App\Http\Controllers\ProductShowController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReturnController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\Seller\OrderController as SellerOrderController;
use App\Http\Controllers\Seller\ProductController;
use App\Http\Controllers\Seller\QuestionController as SellerQuestionController;
use App\Http\Controllers\Seller\ReportController as SellerReportController;
use App\Http\Controllers\Seller\ReturnController as SellerReturnController;
use App\Http\Controllers\SellerApplicationController;
use App\Http\Controllers\StoreShowController;
use App\Livewire\AddressManager;
use App\Livewire\CartPage;
use App\Livewire\CheckoutPage;
use App\Livewire\FavoritesPage;
use App\Livewire\MiniGamesHub;
use App\Models\ProductQuestion;
use App\Services\MarketplaceCacheService;
use App\Services\RecentlyViewedService;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // Hafta 9: Ana sayfa blokları ve kategori ağacı Cache üzerinden çekilir
    $categories = MarketplaceCacheService::getCategoryTree();
    $bestsellers = MarketplaceCacheService::getHomeBestsellers();
    $newArrivals = MarketplaceCacheService::getHomeNewArrivals();
    $banners = MarketplaceCacheService::getHomeBanners();
    $flashDeals = MarketplaceCacheService::getHomeFlashDeals();
    $recentlyViewed = RecentlyViewedService::getProducts(null, 4);

    return view('welcome', compact('categories', 'bestsellers', 'newArrivals', 'banners', 'flashDeals', 'recentlyViewed'));
})->name('home');

// Hafta 3 & Hafta 4 SEO Uyumlu Rotalar
Route::get('/urun/{slug}', [ProductShowController::class, 'show'])->name('products.show');
Route::get('/kategori/{slug}', [CategoryShowController::class, 'show'])->name('categories.show');
Route::get('/arama', [SearchController::class, 'index'])->name('search');
Route::get('/magaza/{slug}', [StoreShowController::class, 'show'])->name('stores.show');
Route::view('/yardim', 'help.index')->name('help');
Route::view('/hakkimizda', 'pages.about')->name('about');
Route::view('/iletisim', 'pages.contact')->name('contact');
Route::view('/gizlilik-politikasi', 'pages.privacy')->name('privacy');
Route::view('/mesafeli-satis-sozlesmesi', 'pages.distance-sales')->name('distance-sales');

// Ürün Karşılaştırma
Route::get('/karsilastir', [CompareController::class, 'index'])->name('compare.index');
Route::delete('/karsilastir/{productId}', [CompareController::class, 'remove'])->name('compare.remove');
Route::delete('/karsilastir', [CompareController::class, 'clear'])->name('compare.clear');

// Görsel Sipariş & Kargo Takip (Girişsiz sorgulama)
Route::get('/siparis-takip', [OrderTrackingController::class, 'index'])->name('orders.track');

// Oyun & Ödül Merkezi (Kazı Kazan, Sepete Yakala, Hafıza Kartları)
Route::get('/oyunlar', MiniGamesHub::class)->name('games.index');

// Hafta 5 & 6: Sepet, Checkout, Favoriler, Adres Defteri ve Siparişler
Route::get('/sepet', CartPage::class)->name('cart.index');

Route::middleware('auth')->group(function () {
    Route::get('/checkout', CheckoutPage::class)->name('checkout');
    Route::get('/favorilerim', FavoritesPage::class)->name('favorites.index');
    Route::get('/hesabim/puanlarim', [LoyaltyPointController::class, 'index'])->name('points.index');
    Route::get('/hesabim/adresler', AddressManager::class)->name('addresses.index');
    Route::get('/hesabim/siparisler', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/hesabim/siparisler/{order_number}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/hesabim/siparisler/{order_number}/fatura', [InvoiceController::class, 'customerInvoice'])->name('orders.invoice');
    Route::get('/siparisler', [OrderController::class, 'index']);
    Route::get('/siparisler/{order_number}', [OrderController::class, 'show']);

    // Hafta 7: Bildirimler
    Route::get('/bildirimler', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/bildirimler/hepsini-oku', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
    Route::get('/bildirimler/{id}', [NotificationController::class, 'show'])->name('notifications.show');

    // Hafta 7: 14 Günlük İade Talebi
    Route::get('/siparisler/iade/{orderItem}', [ReturnController::class, 'create'])->name('returns.create');
    Route::post('/siparisler/iade/{orderItem}', [ReturnController::class, 'store'])->name('returns.store');

    // Hafta 7: Doğrulanmış Alıcı Yorumu
    Route::get('/siparisler/degerlendir/{orderItem}', [ReviewController::class, 'create'])->name('reviews.create');
    Route::post('/siparisler/degerlendir/{orderItem}', [ReviewController::class, 'store'])->name('reviews.store');
});

// Satıcı Ol Başvuru Rotaları
Route::middleware('auth')->group(function () {
    Route::get('/satici-ol', [SellerApplicationController::class, 'create'])->name('seller.apply');
    Route::post('/satici-ol', [SellerApplicationController::class, 'store'])->name('seller.apply.store');
});

Route::get('/dil/{locale}', function (string $locale) {
    if (in_array($locale, ['tr', 'en'])) {
        session(['locale' => $locale]);
        cookie()->queue(cookie('locale', $locale, 60 * 24 * 30));
    }

    return redirect()->back(fallback: route('home'));
})->name('locale.switch');

Route::get('/dashboard', function () {
    $user = auth()->user();
    $myQuestions = ProductQuestion::with(['product.category', 'seller'])
        ->where('user_id', $user->id)
        ->latest()
        ->get();

    return view('dashboard', compact('user', 'myQuestions'));
})->middleware(['auth', 'verified'])->name('dashboard');

// Admin Paneli Rotalari
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::resource('categories', CategoryController::class)->except(['show']);

    // Hafta 4: Satıcı Başvuruları & Yönetimi
    Route::get('/saticilar', [SellerManagementController::class, 'index'])->name('sellers.index');
    Route::post('/saticilar/{seller}/onayla', [SellerManagementController::class, 'approve'])->name('sellers.approve');
    Route::post('/saticilar/{seller}/reddet', [SellerManagementController::class, 'reject'])->name('sellers.reject');

    // Hafta 8: Admin Sipariş Excel/CSV Çıktısı
    Route::get('/siparisler/export', [AdminReportController::class, 'exportOrders'])->name('orders.export');
});

// Satici Paneli Rotalari
Route::middleware(['auth', 'seller.approved'])->prefix('satici')->name('seller.')->group(function () {
    Route::get('/', function () {
        return view('seller.dashboard');
    })->name('dashboard');

    // Hafta 4: Ürün Yönetimi (CRUD, Hızlı Stok, Aktif/Pasif)
    Route::get('/urunler', [ProductController::class, 'index'])->name('products.index');
    Route::get('/urunler/yeni', [ProductController::class, 'create'])->name('products.create');
    Route::post('/urunler', [ProductController::class, 'store'])->name('products.store');
    Route::get('/urunler/{product}/duzenle', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/urunler/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/urunler/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    Route::patch('/urunler/{product}/stok', [ProductController::class, 'updateStock'])->name('products.stock');
    Route::patch('/urunler/{product}/durum', [ProductController::class, 'toggleStatus'])->name('products.status');

    // Bonus 2: Satıcı Soru & Cevap Yönetimi
    Route::get('/sorular', [SellerQuestionController::class, 'index'])->name('questions.index');
    Route::put('/sorular/{question}', [SellerQuestionController::class, 'update'])->name('questions.update');

    // Hafta 7 & 8: Satıcı Sipariş, Kargo & Excel/CSV Export
    Route::get('/siparisler', [SellerOrderController::class, 'index'])->name('orders.index');
    Route::get('/siparisler/export', [SellerReportController::class, 'exportOrders'])->name('orders.export');
    Route::get('/siparisler/{subOrder}', [SellerOrderController::class, 'show'])->name('orders.show');
    Route::get('/siparisler/{subOrder}/fatura', [InvoiceController::class, 'sellerInvoice'])->name('orders.invoice');
    Route::patch('/siparisler/{subOrder}/durum', [SellerOrderController::class, 'updateStatus'])->name('orders.status');

    // Hafta 7: Satıcı İade Talebi Yönetimi
    Route::get('/iadeler', [SellerReturnController::class, 'index'])->name('returns.index');
    Route::patch('/iadeler/{return}', [SellerReturnController::class, 'update'])->name('returns.update');

    // Hafta 8: Satıcı Hakediş & Komisyon Raporları
    Route::get('/raporlar', [SellerReportController::class, 'index'])->name('reports.index');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
