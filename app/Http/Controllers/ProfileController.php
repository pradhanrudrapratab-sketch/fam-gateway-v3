<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->fill($request->validated());

        // Firebase owns authentication and email verification in Phase 2.
        $user->email = $request->user()->email;

        if ($request->hasFile('avatar')) {
            $image = $request->file('avatar');
            $mimeType = $image->getMimeType();
            
            // Extra security check to ensure it's a valid image mime type
            if (!in_array($mimeType, ['image/jpeg', 'image/png', 'image/webp'])) {
                return back()->withErrors(['avatar' => 'Invalid image format.']);
            }
            
            $base64 = 'data:' . $mimeType . ';base64,' . base64_encode(file_get_contents($image->getPathname()));
            $user->avatar = $base64;
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
