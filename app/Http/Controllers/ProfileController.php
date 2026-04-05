<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        return $this->renderPage('all.profile', [
            'user' => auth()->user(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $payload = $request->validate([
            'username' => ['required', 'string', 'max:50', Rule::unique('users', 'username')->ignore($user->id)],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:120', Rule::unique('users', 'email')->ignore($user->id)],
            'phone_number' => ['nullable', 'string', 'max:30'],
            'profile_picture' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'profile_picture_cropped' => ['nullable', 'string'],
            'remove_profile_picture' => ['nullable', 'boolean'],
            'current_password' => ['nullable', 'string', 'required_with:password', 'current_password'],
            'password' => ['nullable', 'string', 'min:5', 'confirmed', 'required_with:current_password'],
        ]);

        $oldProfilePicture = $user->profile_picture;
        $croppedImagePath = $this->storeCroppedProfilePicture($payload['profile_picture_cropped'] ?? null);
        if ($croppedImagePath) {
            $payload['profile_picture'] = $croppedImagePath;
        } elseif ($request->hasFile('profile_picture')) {
            $payload['profile_picture'] = $request->file('profile_picture')->store('profile-pictures', 'public');
        } elseif ($request->boolean('remove_profile_picture')) {
            $payload['profile_picture'] = null;
        }

        if (array_key_exists('profile_picture', $payload) && $oldProfilePicture && $oldProfilePicture !== $payload['profile_picture']) {
            Storage::disk('public')->delete($oldProfilePicture);
        }

        unset($payload['remove_profile_picture']);
        unset($payload['current_password']);
        unset($payload['profile_picture_cropped']);

        if (! empty($payload['password'])) {
            $payload['password'] = Hash::make($payload['password']);
        } else {
            unset($payload['password']);
        }

        $user->update($payload);

        return back()->with('success', 'Profile berhasil diperbarui.');
    }

    private function storeCroppedProfilePicture(?string $croppedImage): ?string
    {
        if (! $croppedImage || ! str_starts_with($croppedImage, 'data:image/')) {
            return null;
        }

        if (! preg_match('/^data:image\/(png|jpeg|jpg|webp);base64,(.+)$/', $croppedImage, $matches)) {
            return null;
        }

        $extension = strtolower($matches[1]) === 'jpg' ? 'jpeg' : strtolower($matches[1]);
        $decoded = base64_decode($matches[2], true);

        if ($decoded === false || strlen($decoded) > 2 * 1024 * 1024) {
            return null;
        }

        $path = 'profile-pictures/'.Str::uuid().'.'.$extension;
        Storage::disk('public')->put($path, $decoded);

        return $path;
    }
}
