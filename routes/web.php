<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\OAuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactUsController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CourseListController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\StripeWebhookController;
use App\Http\Controllers\TeamController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

// Healthcheck endpoint for Docker / load balancers
Route::get('health', function () {
    try {
        DB::select('SELECT 1');

        return response()->json([
            'status' => 'ok',
            'app' => config('app.name'),
            'php' => PHP_VERSION,
            'database' => 'connected',
        ]);
    } catch (\Throwable $e) {
        return response()->json([
            'status' => 'error',
            'app' => config('app.name'),
            'php' => PHP_VERSION,
            'database' => 'disconnected',
        ], 503);
    }
})->name('health');

// Public pages
Route::get('/', HomeController::class)->name('home');
Route::get('all', [CourseListController::class, 'all'])->name('courses.all');
Route::get('contactUs', [ContactUsController::class, 'index'])->name('contactUs.index');
Route::post('contactUs', [ContactUsController::class, 'store'])->name('contactUs.store');
Route::view('about', 'about')->name('about');
Route::view('ourteam', 'ourteam')->name('ourteam');
Route::view('levi', 'levi')->name('levi');
Route::view('plans', 'plans')->name('plans');
Route::view('sites', 'sites')->name('sites');

// Guest Email/Password Authentication
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AuthController::class, 'register'])->name('register.store');
});

// OAuth2 (Google & GitHub via Socialite) - supports both guest login/signup and account linking
Route::get('auth/{provider}/redirect', [OAuthController::class, 'redirect'])->name('oauth.redirect');
Route::get('auth/{provider}/callback', [OAuthController::class, 'callback'])->name('oauth.callback');

// Authenticated user panel & protected management routes
Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('dashboard', DashboardController::class)->name('dashboard');
    Route::put('dashboard/password', [AuthController::class, 'updatePassword'])->name('password.update');
    Route::delete('dashboard/oauth', [OAuthController::class, 'unlink'])->name('oauth.unlink');
    Route::get('payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::post('payments/{payment}/refund', [PaymentController::class, 'refund'])->name('payments.refund');

    Route::resource('courses', CourseController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
    Route::resource('categories', CategoryController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
    Route::resource('teams', TeamController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
    Route::post('teams/results', [TeamController::class, 'storeResults'])->name('teams.storeResults');
    Route::resource('players', PlayerController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
    Route::resource('games', GameController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
    Route::resource('results', ResultController::class)->only(['edit', 'update']);
});

// Public catalog & community read routes (registered after /create to avoid wildcard conflicts)
Route::resource('courses', CourseController::class)->only(['index', 'show']);
Route::post('courses/{course}/enroll', [CourseController::class, 'enroll'])->name('courses.enroll');
Route::resource('categories', CategoryController::class)->only(['index', 'show']);
Route::resource('teams', TeamController::class)->only(['index', 'show']);
Route::resource('players', PlayerController::class)->only(['index', 'show']);
Route::resource('games', GameController::class)->only(['index', 'show']);
Route::resource('results', ResultController::class)->only(['index', 'show']);

// Stripe Checkout Simulator & Signed Webhooks
Route::post('checkout/course/{course}', [PaymentController::class, 'startCourseCheckout'])->name('checkout.course');
Route::get('checkout/plan/{plan}', [PaymentController::class, 'startPlanCheckout'])->name('checkout.plan');
Route::get('checkout/{payment}', [PaymentController::class, 'show'])->name('checkout.show');
Route::post('checkout/{payment}/confirm', [PaymentController::class, 'confirm'])->name('checkout.confirm');
Route::post('checkout/{payment}/3ds', [PaymentController::class, 'completeThreeDs'])->name('checkout.3ds');
Route::post('checkout/{payment}/cancel', [PaymentController::class, 'cancel'])->name('checkout.cancel');
Route::get('payments/{payment}/receipt', [PaymentController::class, 'receipt'])->name('payments.receipt');
Route::post('webhooks/stripe', [StripeWebhookController::class, 'handle'])->name('webhooks.stripe');
