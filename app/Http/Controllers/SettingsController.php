<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\UserActivity;

class SettingsController extends Controller
{
    // ------------------------------
    //  MAIN SETTINGS DASHBOARD
    // ------------------------------
    public function index()
    {
        $user = Auth::user();
        $blockedUsers = $user->blockedUsers()->latest()->get();
        $activities = $user->activities()->latest()->paginate(5, ['*'], 'activityPage'); // optional

        return view('settings.index', compact('user', 'blockedUsers', 'activities'));
    }

    // ------------------------------
    //  PRIVACY PAGE (Standalone)
    // ------------------------------
    public function privacy()
    {
        $user = Auth::user();
        return view('settings.Privacy', compact('user'));
    }

    // ------------------------------
    //  UPDATE PRIVACY (via POST/PATCH)
    // ------------------------------
    public function updatePrivacy(Request $request)
    {
        $request->validate([
            'is_private' => 'required|boolean',
        ]);

        $user = Auth::user();
        $user->is_private = $request->is_private;
        $user->save();

        $this->logActivity('privacy_change', 'Account privacy set to ' . ($user->is_private ? 'private' : 'public'));

        return back()->with('success', 'Privacy setting updated.');
    }

    // ------------------------------
    //  THEME PAGE (if separate)
    // ------------------------------
    public function themePage()
    {
        return view('settings.theme');
    }

    // ------------------------------
    //  UPDATE THEME (AJAX / direct)
    // ------------------------------
    public function updateTheme(Request $request)
    {
        $request->validate([
            'theme' => 'required|in:dark,light',
        ]);

        $user = Auth::user();
        $user->theme = $request->theme;
        $user->save();

        // If it's an AJAX call, return JSON
        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Theme changed to ' . ucfirst($request->theme) . ' mode.');
    }

    // ------------------------------
    //  PASSWORD PAGE
    // ------------------------------
    public function passwordPage()
    {
        return view('settings.password');
    }

    // ------------------------------
    //  CHANGE PASSWORD
    // ------------------------------
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        $this->logActivity('password_change', 'Password updated');

        return back()->with('success', 'Password updated successfully.');
    }

    // ------------------------------
    //  BLOCKED USERS LIST PAGE
    // ------------------------------
    public function blockedUsers()
    {
        $blocked = Auth::user()->blockedUsers;
        return view('settings.blocked', compact('blocked'));
    }

    // ------------------------------
    //  BLOCK A USER
    // ------------------------------
    public function blockUser(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $userToBlock = User::findOrFail($request->user_id);

        if ($userToBlock->id === Auth::id()) {
            return back()->with('error', 'You cannot block yourself.');
        }

        Auth::user()->blockedUsers()->syncWithoutDetaching([$userToBlock->id]);

        $this->logActivity('block_user', 'Blocked user: ' . $userToBlock->username);

        return back()->with('success', 'User blocked.');
    }

    // ------------------------------
    //  UNBLOCK A USER (direct)
    // ------------------------------
    public function unblockUser(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        Auth::user()->blockedUsers()->detach($request->user_id);

        $unblockedUser = User::find($request->user_id);
        $this->logActivity('unblock_user', 'Unblocked user: ' . ($unblockedUser->username ?? 'Unknown'));

        return back()->with('success', 'User unblocked.');
    }

    // ------------------------------
    //  CONFIRM UNBLOCK PAGE (optional)
    // ------------------------------
    public function confirmUnblock($id)
    {
        $user = User::findOrFail($id);
        return view('settings.unblock', compact('user'));
    }

    // ------------------------------
    //  ACTIVITY LOG PAGE
    // ------------------------------
    public function activities()
    {
        $activities = Auth::user()->activities()->latest()->paginate(20);
        return view('settings.activities', compact('activities'));
    }

    // ------------------------------
    //  EDIT PROFILE (redirect)
    // ------------------------------
    public function editProfile()
    {
        return redirect()->route('Profile.edit');
    }

    // ------------------------------
    //  HELPER: Log user activity
    // ------------------------------
    protected function logActivity($type, $description = null)
    {
        if (!class_exists(UserActivity::class)) {
            return;
        }

        UserActivity::create([
            'user_id' => Auth::id(),
            'type' => $type,
            'description' => $description,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
