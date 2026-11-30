<?php

use App\Http\Controllers\Admin\AppearanceController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\ChatController as AdminChatController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FooterController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\PartnershipController;
use App\Http\Controllers\Admin\PortfolioController as AdminPortfolioController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SlideController;
use App\Http\Controllers\Admin\TeamMemberController as AdminTeamMemberController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\TranslationController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LiveChatController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TeamController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web & Public Routes
|--------------------------------------------------------------------------
*/

// Language Switcher
Route::get('/lang/{locale}', [HomeController::class, 'changeLocale'])->name('locale.switch');

// Frontpage
Route::get('/', [HomeController::class, 'index'])->name('home');

// About
Route::get('/about', [HomeController::class, 'about'])->name('about');

// Services
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('services.show');

// Case Studies / Portfolio
Route::get('/portfolio', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('/portfolio/{slug}', [PortfolioController::class, 'show'])->name('portfolio.show');

// Team
Route::get('/team', [TeamController::class, 'index'])->name('team.index');

// Contact / Consultation Request (Rate limited)
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:10,1')->name('contact.store');

// WhatsApp Direct
Route::get('/chat/whatsapp/{department}', [LiveChatController::class, 'whatsappRedirect'])->name('chat.whatsapp');

// Live Chat API
Route::prefix('api/chat')->name('api.chat.')->group(function () {
    Route::post('/init', [LiveChatController::class, 'init'])->name('init');
    Route::post('/send', [LiveChatController::class, 'send'])->middleware('throttle:30,1')->name('send');
    Route::get('/messages/{token}', [LiveChatController::class, 'getMessages'])->name('messages');
});

/*
|--------------------------------------------------------------------------
| Admin Authentication Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| Admin Protected Panel Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['admin.auth'])->group(function () {
    Route::get('/', [DashboardController::class, 'index']);
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Hero Slides (Slider Revolution Style)
    Route::post('/slides/reorder', [SlideController::class, 'reorder'])->name('slides.reorder');
    Route::resource('slides', SlideController::class);

    // Services
    Route::resource('services', AdminServiceController::class);

    // Portfolio / Case Studies
    Route::resource('portfolio', AdminPortfolioController::class);

    // Clients
    Route::resource('clients', ClientController::class);

    // Partnerships
    Route::resource('partnerships', PartnershipController::class);

    // Team Members
    Route::resource('teams', AdminTeamMemberController::class);

    // Testimonials
    Route::resource('testimonials', TestimonialController::class);

    // Navigation & Menu Management (Main Menu & Submenu CRUD)
    Route::post('/menus/reorder', [MenuController::class, 'reorder'])->name('menus.reorder');
    Route::resource('menus', MenuController::class);

    // Consultation Inquiries (Pesan Masuk CRUD)
    Route::get('/messages', [ContactMessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/create', [ContactMessageController::class, 'create'])->name('messages.create');
    Route::post('/messages', [ContactMessageController::class, 'store'])->name('messages.store');
    Route::get('/messages/{id}', [ContactMessageController::class, 'show'])->name('messages.show');
    Route::get('/messages/{id}/edit', [ContactMessageController::class, 'edit'])->name('messages.edit');
    Route::put('/messages/{id}', [ContactMessageController::class, 'update'])->name('messages.update');
    Route::post('/messages/{id}/status', [ContactMessageController::class, 'updateStatus'])->name('messages.status');
    Route::delete('/messages/{id}', [ContactMessageController::class, 'destroy'])->name('messages.destroy');

    // Live Chat Support
    Route::get('/chat', [AdminChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/{id}', [AdminChatController::class, 'show'])->name('chat.show');
    Route::get('/chat/{id}/messages-poll', [AdminChatController::class, 'pollMessages'])->name('chat.poll-messages');
    Route::post('/chat/{id}/reply', [AdminChatController::class, 'reply'])->name('chat.reply');
    Route::post('/chat/{id}/close', [AdminChatController::class, 'close'])->name('chat.close');

    // System Settings & Appearance
    Route::get('/appearance', [AppearanceController::class, 'index'])->name('appearance.index');
    Route::post('/appearance', [AppearanceController::class, 'update'])->name('appearance.update');
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');

    // Footer Management (CRUD Footer)
    Route::get('/footer', [FooterController::class, 'index'])->name('footer.index');
    Route::post('/footer/settings', [FooterController::class, 'updateSettings'])->name('footer.settings.update');
    Route::post('/footer/links', [FooterController::class, 'storeLink'])->name('footer.links.store');
    Route::put('/footer/links/{id}', [FooterController::class, 'updateLink'])->name('footer.links.update');
    Route::delete('/footer/links/{id}', [FooterController::class, 'destroyLink'])->name('footer.links.destroy');
    Route::post('/footer/sync-services', [FooterController::class, 'syncServices'])->name('footer.sync-services');

    // User Management
    Route::resource('users', UserController::class);

    // Notifications (Notifikasi CRUD)
    Route::get('/notifications-poll', [NotificationController::class, 'poll'])->name('notifications.poll');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::post('/notifications/clear-all', [NotificationController::class, 'clearAll'])->name('notifications.clear-all');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
    Route::resource('notifications', NotificationController::class);

    // Translations & Google Translate
    Route::get('/translations', [TranslationController::class, 'index'])->name('translations.index');
    Route::post('/translations/test', [TranslationController::class, 'testTranslate'])->name('translations.test');
    Route::put('/translations/{id}', [TranslationController::class, 'update'])->name('translations.update');
    Route::delete('/translations/{id}', [TranslationController::class, 'destroy'])->name('translations.destroy');

    // Audit Logs
    Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit.index');
});
