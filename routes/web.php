<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\MemberAccessController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\MissionController;
use App\Http\Controllers\MissionParticipationController;
use App\Http\Controllers\AdminAccessController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MissionGroupingController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/member-access', [MemberAccessController::class, 'show'])->name('member-access.show');
    Route::get('/member-access/change-contact', [MemberAccessController::class, 'changeContact'])->name('member-access.change-contact');
    Route::post('/member-access/code', [MemberAccessController::class, 'requestCode'])->middleware('throttle:100,2')->name('member-access.request');
    Route::post('/member-access/verify', [MemberAccessController::class, 'verifyCode'])->middleware('throttle:10,1')->name('member-access.verify');
    Route::view('/member-access/help', 'auth.assistance')->name('member-access.help');
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->middleware('throttle:5,1')->name('register.store');
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
    Route::get('/forgot-password', [PasswordResetController::class, 'show'])->name('password.request');
    Route::post('/forgot-password/code', [PasswordResetController::class, 'requestCode'])->middleware('throttle:10,2')->name('password.code');
    Route::post('/forgot-password/verify', [PasswordResetController::class, 'verifyCode'])->middleware('throttle:10,2')->name('password.verify');
    Route::put('/forgot-password', [PasswordResetController::class, 'updatePassword'])->middleware('throttle:5,2')->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/missions', [MissionParticipationController::class, 'index'])->name('member.missions.index');
    Route::get('/missions/{mission}/register', [MissionParticipationController::class, 'create'])->name('member.missions.register');
    Route::post('/missions/{mission}/register', [MissionParticipationController::class, 'store'])->name('member.missions.store');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/password', [ProfileController::class, 'editPassword'])->name('profile.password.edit');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Member communications
    Route::get('/my-communications', [AdminAccessController::class, 'myCommunications'])
        ->name('member.communications.index');

    Route::get('/my-communications/{communication}', [AdminAccessController::class, 'showMyCommunication'])
        ->name('member.communications.show');

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

 // Mission administration
Route::middleware('permission:MANAGE MISSIONS')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/missions', [MissionController::class, 'index'])->name('missions.index');
    Route::get('/missions/create', [MissionController::class, 'create'])->name('missions.create');
    Route::post('/missions', [MissionController::class, 'store'])->name('missions.store');
    Route::patch('/missions/{mission}/activation', [MissionController::class, 'toggleActivation'])->name('missions.activation');

    // Mission grouping management
    Route::get('/mission-groupings', [MissionGroupingController::class, 'index'])->name('mission-groupings.index');
    Route::get('/mission-groupings/create', [MissionGroupingController::class, 'create'])->name('mission-groupings.create');
    Route::post('/mission-groupings/generate', [MissionGroupingController::class, 'generate'])->name('mission-groupings.generate');
    Route::get('/mission-groupings/{round}', [MissionGroupingController::class, 'show'])->name('mission-groupings.show');
    Route::patch('/mission-groupings/{round}/publish', [MissionGroupingController::class, 'publish'])->name('mission-groupings.publish');
    Route::delete('/mission-groupings/{round}', [MissionGroupingController::class, 'destroy'])->name('mission-groupings.destroy');

    Route::get('/missions/{mission}/registrations', [MissionController::class, 'registrations'])->name('missions.registrations');
});

    // User administration
    Route::middleware('permission:MANAGE USERS')->prefix('admin/access')->name('admin.access.')->group(function () {
        Route::get('/', [AdminAccessController::class, 'index'])->name('index');
        Route::get('/members', [AdminAccessController::class, 'members'])->name('members.index');
        Route::patch('/members/{user}/roles', [AdminAccessController::class, 'updateMemberRoles'])->name('members.roles.update');

        Route::get('/permissions', [AdminAccessController::class, 'permissions'])->name('permissions.index');
        Route::post('/roles', [AdminAccessController::class, 'storeRole'])->name('roles.store');
        Route::get('/roles/{role}/permissions', [AdminAccessController::class, 'editRolePermissions'])->name('roles.permissions.edit');
        Route::patch('/roles/{role}/permissions', [AdminAccessController::class, 'updateRolePermissions'])->name('roles.permissions.update');
        Route::patch('/roles/{role}', [AdminAccessController::class, 'updateRole'])->name('roles.update');
        Route::delete('/roles/{role}', [AdminAccessController::class, 'destroyRole'])->name('roles.destroy');

        Route::post('/permissions', [AdminAccessController::class, 'storePermission'])->name('permissions.store');
        Route::patch('/permissions/{permission}', [AdminAccessController::class, 'updatePermission'])->name('permissions.update');
        Route::delete('/permissions/{permission}', [AdminAccessController::class, 'destroyPermission'])->name('permissions.destroy');

        Route::get('/members/create', [AdminAccessController::class, 'createMember'])->name('members.create');
        Route::post('/members', [AdminAccessController::class, 'storeMember'])->name('members.store');
        Route::post('/members/lookup', [AdminAccessController::class, 'lookupMember'])->name('members.lookup');
        // Admin communications
        Route::get('/communications', [AdminAccessController::class, 'communications'])->name('communications.index');
        Route::get('/communications/{communication}', [AdminAccessController::class, 'showAdminCommunication'])->name('communications.show');
        // Send a custom SMS or email to a member
        Route::post('/members/{user}/messages',[AdminAccessController::class, 'sendMemberMessage'])->name('members.messages.send');
        // Generate and send a member password-reset link
        Route::post('/members/{user}/password-reset',[AdminAccessController::class, 'sendMemberPasswordReset'])->name('members.password-reset');

        Route::get('/members/{user}/missions/register', [MissionParticipationController::class, 'adminCreate'])->name('members.missions.create');
        Route::get('/members/{user}/missions/{mission}/register', [MissionParticipationController::class, 'adminForm'])->name('members.missions.form');
        Route::post('/members/{user}/missions/{mission}/register', [MissionParticipationController::class, 'adminStore'])->name('members.missions.store');

    });
});