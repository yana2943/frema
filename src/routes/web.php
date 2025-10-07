<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MypageController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use App\Http\Controllers\Auth\CustomRegisteredUserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::middleware(['web'])->group(function () {
    Route::get('/', [ItemController::class, 'index'])->name('home');
    Route::post('/register', [CustomRegisteredUserController::class, 'store'])
        ->middleware(['guest'])
        ->name('register');
    Route::get('/item/{item}', [ItemController::class, 'show'])->name('item.show');
    Route::post('/item/{item}/favorite', [ItemController::class, 'favorite'])->name('item.favorite');
    Route::post('/item/{item}/comment', [CommentController::class, 'store'])->name('item.comment');

    Route::middleware('auth')->group(function () {
        Route::get('/email/verify', [AuthController::class, 'showVerifyEmail'])
            ->name('verification.notice');

        Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
            $request->fulfill();
            return redirect()->route('profile.edit');
        })->middleware(['auth', 'signed'])->name('verification.verify');

        Route::post('/email/verification-notification', function (Request $request) {
            $request->user()->sendEmailVerificationNotification();
            return back()->with('message', '認証メールを再送しました。');
        })->middleware(['throttle:6,1'])->name('verification.send');
    });

    Route::middleware(['auth', 'profile'])->group(function () {
        Route::get('/purchase/{item}', [PurchaseController::class, 'create'])->name('purchase.create');
        Route::post('/purchase/{item}', [PurchaseController::class, 'store'])->name('purchase.store');
        Route::get('/purchase/success/{item}', [PurchaseController::class, 'success'])->name('purchase.success');
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::post('/profile', [ProfileController::class, 'storeOrUpdate'])->name('profile.storeOrUpdate');
        Route::get('/address', [ProfileController::class, 'editAddress'])->name('address.edit');
        Route::post('/address', [ProfileController::class, 'updateAddress'])->name('address.update');
        Route::get('/mypage', [App\Http\Controllers\MypageController::class, 'index'])->middleware('profile')->name('mypage');
        Route::get('/sell', [ItemController::class, 'create'])->name('item.create');
        Route::post('/sell', [ItemController::class, 'store'])->name('item.store');
        Route::post('/item/{item}/comment', [ItemController::class, 'storeComment'])->name('item.comment');
    });
});