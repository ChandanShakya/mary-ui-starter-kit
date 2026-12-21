<?php

use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Feature flag
$emailVerification = config('mary.features.email_verification', true);
$adminPanel = config('mary.features.admin_panel', true);

// Landing page - accessible to all
Route::livewire('/', 'landing')->name('landing');

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::livewire('/login', 'auth.login')->name('login');
    Route::livewire('/register', 'auth.register')->name('register');
    Route::livewire('/forgot-password', 'auth.forgot-password')->name('password.request');
    Route::livewire('/reset-password/{token}', 'auth.reset-password')->name('password.reset');
});

// Email verification route (conditionally enabled)
if ($emailVerification) {
    Route::get('/email/verify/{id}/{hash}', function (
        Request $request,
        $id,
        $hash,
    ) {
        $user = User::findOrFail($id);

        if (! hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
            throw new AuthorizationException();
        }

        if ($user->hasVerifiedEmail()) {
            return redirect('/');
        }

        $user->markEmailAsVerified();
        $user->previously_verified = true;
        $user->save();

        if (! Auth::check()) {
            $message = $user->previously_verified
                ? 'Welcome back! Your new email address has been verified.'
                : 'Email verification completed successfully!';
            Auth::login($user);
        } else {
            $message = $user->previously_verified
                ? "New Email address has been verified for {$user->name}."
                : "Email verification completed successfully for {$user->name}.";
        }

        $user->sendEmailVerificationNotification();

        return redirect('/')->with('verified', $message);
    })
            ->middleware(['signed', 'throttle:6,1'])
            ->name('verification.verify');
}

// Email verification routes (conditionally enabled)
if ($emailVerification) {
    Route::middleware('auth')->group(function () {
        Route::livewire('/email/verify', 'auth.verify-email')->name('verification.notice');
    });
}

// Routes that require authentication but not email verification
Route::middleware('auth')->group(function () {
    Route::livewire('/profile', 'profile')->name('profile');
    Route::livewire('/dashboard', 'dashboard')
        ->name('dashboard')
        ->middleware('permission:access dashboard');
    Route::livewire('/logout', 'auth.logout')->name('logout');
});

// Protected routes requiring email verification (conditionally enabled)
if ($emailVerification) {
    Route::middleware(['auth', 'verified'])->group(function () use ($adminPanel) {
        // Admin routes (conditionally enabled)
        if ($adminPanel) {
            Route::middleware('role:admin')
                ->prefix('admin')
                ->name('admin.')
                ->group(function () {
                    Route::livewire('/users', 'admin.users.index')->name('users.index');
                    Route::livewire('/roles', 'admin.roles.index')->name('roles.index');
                    Route::livewire('/permissions', 'admin.permissions.index')->name('permissions.index');
                });
        }
    });
}