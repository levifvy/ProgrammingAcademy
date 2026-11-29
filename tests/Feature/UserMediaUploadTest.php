<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\UserImage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UserMediaUploadTest extends TestCase
{
    use RefreshDatabase;

    private function fakePng(string $name = 'photo.png'): UploadedFile
    {
        // Minimal valid 1x1 transparent PNG binary
        $png = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+X2Z0AAAAASUVORK5CYII='
        );

        return UploadedFile::fake()->createWithContent($name, $png);
    }

    public function test_guests_are_redirected_from_user_media_endpoints(): void
    {
        $user = User::factory()->create();
        $image = UserImage::create([
            'user_id' => $user->id,
            'title' => 'Sample',
            'path' => 'user-images/' . $user->id . '/sample.png',
            'original_name' => 'sample.png',
            'mime_type' => 'image/png',
            'size_bytes' => 68,
        ]);

        $this->post(route('dashboard.avatar.update'))->assertRedirect(route('login'));
        $this->delete(route('dashboard.avatar.destroy'))->assertRedirect(route('login'));
        $this->post(route('dashboard.images.store'))->assertRedirect(route('login'));
        $this->post(route('dashboard.images.avatar', $image))->assertRedirect(route('login'));
        $this->delete(route('dashboard.images.destroy', $image))->assertRedirect(route('login'));
    }

    public function test_common_user_and_admin_can_upload_replace_and_delete_avatar(): void
    {
        Storage::fake('public');

        $student = User::factory()->create();
        $admin = User::factory()->admin()->create();

        // Student uploads first avatar
        $this->actingAs($student)
            ->post(route('dashboard.avatar.update'), [
                'avatar' => $this->fakePng('avatar1.png'),
            ])
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('success');

        $firstPath = $student->fresh()->avatar;
        $this->assertNotNull($firstPath);
        Storage::disk('public')->assertExists($firstPath);

        // Dashboard renders the avatar URL
        $this->actingAs($student->fresh())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee($student->fresh()->avatarUrl());

        // Student replaces avatar -> previous local file is deleted
        $this->actingAs($student->fresh())
            ->post(route('dashboard.avatar.update'), [
                'avatar' => $this->fakePng('avatar2.png'),
            ])
            ->assertRedirect(route('dashboard'));

        $secondPath = $student->fresh()->avatar;
        $this->assertNotSame($firstPath, $secondPath);
        Storage::disk('public')->assertMissing($firstPath);
        Storage::disk('public')->assertExists($secondPath);

        // Student deletes avatar
        $this->actingAs($student->fresh())
            ->delete(route('dashboard.avatar.destroy'))
            ->assertRedirect(route('dashboard'));

        $this->assertNull($student->fresh()->avatar);
        Storage::disk('public')->assertMissing($secondPath);

        // Admin can also upload their own avatar
        $this->actingAs($admin)
            ->post(route('dashboard.avatar.update'), [
                'avatar' => $this->fakePng('admin-avatar.png'),
            ])
            ->assertRedirect(route('dashboard'));

        $this->assertNotNull($admin->fresh()->avatar);
        Storage::disk('public')->assertExists($admin->fresh()->avatar);
    }

    public function test_user_can_upload_gallery_images_use_as_avatar_and_delete_own_images(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();

        // Upload gallery image without setting as avatar
        $this->actingAs($user)
            ->post(route('dashboard.images.store'), [
                'image' => $this->fakePng('diagram.png'),
                'title' => 'Arquitectura Transformer',
            ])
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('success');

        $image = UserImage::where('user_id', $user->id)->firstOrFail();
        $this->assertSame('Arquitectura Transformer', $image->title);
        Storage::disk('public')->assertExists($image->path);
        $this->assertNull($user->fresh()->avatar);

        // Dashboard shows uploaded image
        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Arquitectura Transformer')
            ->assertSee($image->url());

        // Upload another image with use_as_avatar=1
        $this->actingAs($user)
            ->post(route('dashboard.images.store'), [
                'image' => $this->fakePng('profile-pic.png'),
                'title' => 'Foto Conferencia',
                'use_as_avatar' => '1',
            ])
            ->assertRedirect(route('dashboard'));

        $secondImage = UserImage::where('user_id', $user->id)->where('title', 'Foto Conferencia')->firstOrFail();
        Storage::disk('public')->assertExists($secondImage->path);
        $this->assertNotNull($user->fresh()->avatar);
        Storage::disk('public')->assertExists($user->fresh()->avatar);

        // Promote first image as avatar via setAsAvatar
        $oldAvatar = $user->fresh()->avatar;
        $this->actingAs($user->fresh())
            ->post(route('dashboard.images.avatar', $image))
            ->assertRedirect(route('dashboard'));

        $newAvatar = $user->fresh()->avatar;
        $this->assertNotSame($oldAvatar, $newAvatar);
        Storage::disk('public')->assertMissing($oldAvatar);
        Storage::disk('public')->assertExists($newAvatar);

        // Delete first gallery image; avatar copy remains intact
        $this->actingAs($user->fresh())
            ->delete(route('dashboard.images.destroy', $image))
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseMissing('user_images', ['id' => $image->id]);
        Storage::disk('public')->assertMissing($image->path);
        Storage::disk('public')->assertExists($newAvatar);
    }

    public function test_users_cannot_modify_or_delete_other_users_images_and_non_images_are_rejected(): void
    {
        Storage::fake('public');

        $owner = User::factory()->create();
        $stranger = User::factory()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($owner)
            ->post(route('dashboard.images.store'), [
                'image' => $this->fakePng('private.png'),
                'title' => 'Imagen Privada',
            ])
            ->assertRedirect(route('dashboard'));

        $image = UserImage::where('user_id', $owner->id)->firstOrFail();

        // Stranger cannot use as avatar or delete
        $this->actingAs($stranger)
            ->post(route('dashboard.images.avatar', $image))
            ->assertForbidden();

        $this->actingAs($stranger)
            ->delete(route('dashboard.images.destroy', $image))
            ->assertForbidden();

        $this->assertDatabaseHas('user_images', ['id' => $image->id]);

        // Non-image upload is rejected
        $this->actingAs($owner)
            ->post(route('dashboard.images.store'), [
                'image' => UploadedFile::fake()->create('notes.txt', 10, 'text/plain'),
            ])
            ->assertSessionHasErrors('image');

        $this->actingAs($owner)
            ->post(route('dashboard.avatar.update'), [
                'avatar' => UploadedFile::fake()->create('document.pdf', 10, 'application/pdf'),
            ])
            ->assertSessionHasErrors('avatar');

        // Admin can moderate and delete another user's image
        $this->actingAs($admin)
            ->delete(route('dashboard.images.destroy', $image))
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseMissing('user_images', ['id' => $image->id]);
        Storage::disk('public')->assertMissing($image->path);
    }
}
