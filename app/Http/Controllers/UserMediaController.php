<?php

namespace App\Http\Controllers;

use App\Models\Player;
use App\Models\User;
use App\Models\UserImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UserMediaController extends Controller
{
    public function updateAvatar(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpeg,jpg,png,webp,gif', 'max:4096'],
        ]);

        $user = $request->user();

        $this->deleteLocalAvatarIfPresent($user);

        $path = $validated['avatar']->store("avatars/{$user->id}", 'public');
        $user->update(['avatar' => $path]);
        $this->ensureStudentDirectoryProfile($user);

        return redirect()
            ->route('dashboard')
            ->with('success', __('Foto de perfil actualizada correctamente.'));
    }

    public function destroyAvatar(Request $request): RedirectResponse
    {
        $user = $request->user();

        $this->deleteLocalAvatarIfPresent($user);
        $user->update(['avatar' => null]);

        return redirect()
            ->route('dashboard')
            ->with('success', __('Foto de perfil eliminada correctamente.'));
    }

    public function storeImage(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'image' => ['required', 'image', 'mimes:jpeg,jpg,png,webp,gif', 'max:5120'],
            'title' => ['nullable', 'string', 'max:120'],
            'use_as_avatar' => ['nullable', 'boolean'],
        ]);

        $user = $request->user();
        $file = $validated['image'];
        $path = $file->store("user-images/{$user->id}", 'public');

        $rawTitle = trim((string) ($validated['title'] ?? ''));
        $originalName = $file->getClientOriginalName();
        $fallbackTitle = pathinfo($originalName, PATHINFO_FILENAME) ?: __('Imagen personal');

        $userImage = UserImage::create([
            'user_id' => $user->id,
            'title' => $rawTitle !== '' ? $rawTitle : Str::limit($fallbackTitle, 120, ''),
            'path' => $path,
            'original_name' => $originalName,
            'mime_type' => $file->getClientMimeType(),
            'size_bytes' => (int) ($file->getSize() ?? 0),
        ]);

        if ($request->boolean('use_as_avatar')) {
            $this->copyGalleryImageToAvatar($user, $userImage);
        }

        $this->ensureStudentDirectoryProfile($user);

        return redirect()
            ->route('dashboard')
            ->with('success', __('Imagen subida correctamente a tu galería personal.'));
    }

    public function setAsAvatar(Request $request, UserImage $userImage): RedirectResponse
    {
        $user = $request->user();

        abort_unless($userImage->user_id === $user->id, 403);

        $this->copyGalleryImageToAvatar($user, $userImage);

        return redirect()
            ->route('dashboard')
            ->with('success', __('Imagen establecida como tu foto de perfil.'));
    }

    public function destroyImage(Request $request, UserImage $userImage): RedirectResponse
    {
        $user = $request->user();

        abort_unless($userImage->user_id === $user->id || $user->isAdmin(), 403);

        if (Storage::disk('public')->exists($userImage->path)) {
            Storage::disk('public')->delete($userImage->path);
        }

        $userImage->delete();

        return redirect()
            ->route('dashboard')
            ->with('success', __('Imagen eliminada de tu galería.'));
    }

    private function deleteLocalAvatarIfPresent(User $user): void
    {
        if ($user->hasLocalAvatar() && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }
    }

    private function copyGalleryImageToAvatar(User $user, UserImage $userImage): void
    {
        $disk = Storage::disk('public');

        if (! $disk->exists($userImage->path)) {
            return;
        }

        $extension = pathinfo($userImage->path, PATHINFO_EXTENSION) ?: 'png';
        $avatarPath = "avatars/{$user->id}/avatar-" . Str::uuid()->toString() . ".{$extension}";

        $this->deleteLocalAvatarIfPresent($user);
        $disk->copy($userImage->path, $avatarPath);
        $user->update(['avatar' => $avatarPath]);
    }

    private function ensureStudentDirectoryProfile(User $user): void
    {
        if (Player::where('email', $user->email)->exists()) {
            return;
        }

        $parts = preg_split('/\s+/', trim($user->name), 2) ?: [];
        $firstName = $parts[0] ?? $user->name;
        $lastName = $parts[1] ?? 'Tensor';

        Player::create([
            'name' => $firstName,
            'last_name' => $lastName,
            'email' => $user->email,
            'age' => 24,
            'position' => 'student',
            'nif' => 'TA-USR-' . $user->id,
        ]);
    }
}
