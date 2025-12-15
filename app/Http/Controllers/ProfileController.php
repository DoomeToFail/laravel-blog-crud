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
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $validatedData = $request->validated();
        
        // --- ЛОГИКА АВАТАРА: Добавляем путь в массив данных ---
        if ($request->hasFile('avatar')) {
            // Если есть старый аватар, можно его удалить (опционально, но рекомендуется)
            // if ($request->user()->avatar) {
            //     Storage::disk('public')->delete($request->user()->avatar);
            // }
            
            $path = $request->file('avatar')->store('avatars', 'public');
            $validatedData['avatar'] = $path; // Добавляем путь в массив данных
        }
        // -----------------------------------------------------

        $request->user()->fill($validatedData); // Заполняем модель данными (name, email И avatar)

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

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