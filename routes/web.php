<?php

use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\TicketAttachmentController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;


Route::view('/', 'landing')->name('home');
// Connexion avec Google
Route::get('/auth/google',[GoogleAuthController::class,'redirect'])
    ->name('auth.google');

Route::get('/auth/callback', [GoogleAuthController::class,'callback'])
    ->name('auth.google.callback');

Route::middleware(['auth', 'verified'])->group(function () {


 Route::get('dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

 Route::resource('tickets', TicketController::class);

Route::post('tickets/{ticket}/comments', [CommentController::class, 'store'])
    ->name('tickets.comments.store');

Route::post('tickets/{ticket}/attachments', [TicketAttachmentController::class, 'store'])
    ->name('tickets.attachments.store');
Route::get('tickets/{ticket}/attachments/{attachment}', [TicketAttachmentController::class, 'download'])
    ->name('tickets.attachments.download');

Route::get('notifications', [NotificationController::class, 'index'])
    ->name('notifications.index');
Route::get('notifications/{notification}', [NotificationController::class, 'open'])
    ->name('notifications.open');
Route::patch('notifications/read-all', [NotificationController::class, 'markAllRead'])
    ->name('notifications.read-all');
Route::delete('notifications/{notification}',[NotificationController::class, 'destroy'])
    ->name('notifications.destroy');

    require __DIR__.'/settings.php';
});
