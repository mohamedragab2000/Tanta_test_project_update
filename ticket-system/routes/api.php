<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\ProjectController;
use App\Http\Controllers\API\UserController;
use App\Http\Controllers\API\TicketController;
use App\Http\Controllers\API\ReplayController;
use App\Models\User;
use GuzzleHttp\Psr7\Request;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/email/verify/{id}/{hash}', function ($id, $hash) {
    $user = User::find($id);

    if (!$user) {
        return redirect()->to(config('app.frontend_url').'/login?error=user_not_found');
    }

    if (!hash_equals((string) $hash, sha1($user->email))) {
        return redirect()->to(config('app.frontend_url').'/login?error=invalid_hash');
    }

    if ($user->hasVerifiedEmail()) {
        return redirect()->to(config('app.frontend_url').'/login?verified=1');
    }

    $user->markEmailAsVerified();
    event(new Verified($user));

    return redirect()->away(config('app.frontend_url').'/login?verified=1');
})->middleware('signed')->name('verification.verify');

Route::middleware('auth:sanctum')->get('/debug-user', function () {
    return auth()->user();
});
Route::post('/email/verification-notification', function (Request $request) {
    if ($request->user()->hasVerifiedEmail()) {
        return response()->json(['message' => 'Email already verified.']);
    }

    $request->user()->sendEmailVerificationNotification();
    return response()->json(['message' => 'Verification link sent!']);
})->middleware(['auth:sanctum'])->name('verification.send');


  Route::middleware(['auth:sanctum'])->group(function () {


    Route::middleware('client')->group(function () {

        Route::get('/user/projects', [UserController::class, 'getAllUserProject']);
        Route::post('/user/create-project', [ProjectController::class, 'store']);
         Route::get('/user/profile', [UserController::class, 'profile']);
        Route::get('/user/projects/{projectId}/tickets', [TicketController::class, 'projectTickets']);

        Route::post('/user/projects/{projectId}/tickets/create-ticket', [TicketController::class, 'addTicketToProject']);
        Route::get('/user/projects/{projectId}/tickets/{ticketId}/reaplies', [ReplayController::class, 'index']);
        Route::post('/user/projects/{projectId}/tickets/{ticketId}/create-reaply', [ReplayController::class, 'store']);
        });

    Route::middleware('IsSupport')->group(function () {

    });


    Route::apiResource('users', UserController::class);
});
