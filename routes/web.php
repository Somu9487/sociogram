<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AuthController,
    FeedController,
    PostController,
    CommentController,
    ProfileController,
    FollowController,
    ExploreController,
    StoryController,
    ChatController,
    NotificationController,
    SettingsController
};

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ========== GUEST ROUTES (Auth) ==========
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// ========== AUTHENTICATED ROUTES ==========
Route::middleware('auth')->group(function () {

    // Logout (available for authenticated users)
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Feed (homepage)
    Route::get('/', [FeedController::class, 'index'])->name('feed');

    Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('feed');

    // ----- POSTS (prefixed with /p to avoid wildcard conflicts) -----
    Route::prefix('p')->group(function () {

        // Create
        Route::get('/create', [PostController::class, 'create'])->name('Post.create');
        Route::post('/create', [PostController::class, 'store'])->name('Post.store');

        // Show
        Route::get('/{post}', [PostController::class, 'show'])->name('Post.show');

        // Edit / Update
        Route::get('/{post}/edit', [PostController::class, 'edit'])->name('Post.edit');
        Route::put('/{post}', [PostController::class, 'update'])->name('Post.update');

        // Delete
        Route::get('/{post}/delete', [PostController::class, 'deleteConfirm'])->name('Post.delete');
        Route::delete('/{post}', [PostController::class, 'destroy'])->name('Post.destroy');

        // Like
        Route::post('/{post}/like', [PostController::class, 'like'])->name('Post.like');
        Route::delete('/{post}/like', [PostController::class, 'unlike'])->name('Post.unlike');

        // Bookmark & Archive
        Route::post('/{post}/bookmark', [PostController::class, 'bookmark'])->name('Post.bookmark');
        Route::post('/{post}/archive', [PostController::class, 'archive'])->name('Post.archive');
        Route::post('/{post}/unarchive', [PostController::class, 'unarchive'])->name('Post.unarchive');
        Route::get('/{post}/unarchive/confirm', [PostController::class, 'confirmUnarchive'])->name('Post.unarchive.confirm');
    });

    // Archive index (separate, still under /archive - but careful with username)
    Route::get('/archive', [PostController::class, 'archiveIndex'])->name('archive.index');

    // Media deletion
    Route::delete('/media/{media}', [PostController::class, 'deleteMedia'])->name('Post.media.delete');

    // ----- COMMENTS -----
    Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store')->middleware('auth');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy')->middleware('auth');

    // ----- PROFILE EDIT (Account Settings) -----
    Route::get('/account/edit', [AuthController::class, 'editProfile'])->name('Profile.edit');
    Route::put('/account/edit', [AuthController::class, 'updateProfile'])->name('Profile.update');
    Route::get('/saved', [ProfileController::class, 'saved'])->name('Profile.saved');
    Route::get('/profile/{user?}', [App\Http\Controllers\ProfileController::class, 'show'])
     ->name('Profile.show');

    // ----- FOLLOW SYSTEM (one clear set) -----
    Route::post('/follow/{user}', [FollowController::class, 'store'])->name('follow.store');
    Route::delete('/follow/{user}', [FollowController::class, 'destroy'])->name('follow.destroy');

    // ----- EXPLORE & SEARCH -----
    Route::get('/explore', [ExploreController::class, 'index'])->name('explore');
    Route::get('/search', [ExploreController::class, 'search'])->name('search');
    Route::get('/search/users', [ExploreController::class, 'searchUsers'])->name('search.users');

    // ----- STORIES -----
    Route::post('/stories', [StoryController::class, 'store'])->name('story.store');
    Route::post('/stories/{story}/view', [StoryController::class, 'view'])->name('story.view');
    Route::delete('/stories/{story}', [StoryController::class, 'destroy'])->name('story.destroy');

    // ----- CHAT / DIRECT MESSAGES -----
    Route::prefix('direct')->group(function () {
        Route::get('/inbox', [ChatController::class, 'index'])->name('chat.index');
        Route::post('/start', [ChatController::class, 'start'])->name('chat.start');
        Route::get('/t/{conversation}', [ChatController::class, 'show'])->name('chat.show');
        Route::post('/t/{conversation}/send', [ChatController::class, 'send'])->name('chat.send');
    });

    // ----- NOTIFICATIONS -----
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');

    // ----- SETTINGS (corrected prefix) -----
    Route::prefix('settings')->group(function () {
        Route::get('/', [SettingsController::class, 'index'])->name('settings.index');   // was /settings/settings earlier
        Route::get('/privacy', [SettingsController::class, 'privacy'])->name('settings.privacy');
        Route::patch('/privacy', [SettingsController::class, 'updatePrivacy'])->name('settings.updatePrivacy');
        Route::patch('/theme', [SettingsController::class, 'updateTheme'])->name('settings.updateTheme');
        Route::get('/password', [SettingsController::class, 'passwordPage'])->name('settings.password');
        Route::post('/password', [SettingsController::class, 'changePassword'])->name('settings.changePassword');
        Route::get('/blocked', [SettingsController::class, 'blockedUsers'])->name('settings.blocked');
        Route::post('/block', [SettingsController::class, 'blockUser'])->name('settings.blockUser');
        Route::delete('/unblock', [SettingsController::class, 'unblockUser'])->name('settings.unblockUser');
        Route::get('/activities', [SettingsController::class, 'activities'])->name('settings.activities');
        Route::get('/edit-profile', [SettingsController::class, 'editProfile'])->name('settings.editProfile');
    });

    // ----- DYNAMIC USERNAME ROUTES (MUST BE LAST) -----
    Route::get('/{username}', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/{username}/followers', [ProfileController::class, 'followers'])->name('profile.followers');
    Route::get('/{username}/following', [ProfileController::class, 'following'])->name('profile.following');
});
