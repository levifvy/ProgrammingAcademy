<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Payment;
use App\Models\Player;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class CourseAccessAndDirectoryTest extends TestCase
{
    use RefreshDatabase;

    private function fakePng(string $name = 'student-shot.png'): UploadedFile
    {
        $png = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+X2Z0AAAAASUVORK5CYII='
        );

        return UploadedFile::fake()->createWithContent($name, $png);
    }

    public function test_unsubscribed_guests_and_common_users_only_see_course_references_and_are_blocked_from_full_content(): void
    {
        $this->seed(DatabaseSeeder::class);

        $course = Course::where('slug', 'deep-learning-desde-cero-con-pytorch')->firstOrFail();
        $unsubscribedUser = User::where('email', 'estudiante@tensoracademy.ai')->firstOrFail();

        // Guest sees references (cover image, summary/outcomes) but NOT detailed content, video iframe, or lab resources
        $this->get(route('courses.show', $course))
            ->assertOk()
            ->assertSee($course->imageUrl())
            ->assertSee('Solo Referencias')
            ->assertSee('Activa un plan de pago para acceder a las lecciones, vídeo y notebooks')
            ->assertDontSee('Lecciones y Desarrollo Técnico')
            ->assertDontSee($course->video_url)
            ->assertDontSee("{$course->slug}-01.ipynb");

        $this->get(route('courses.content', $course))->assertRedirect(route('login'));

        // Unsubscribed common user sees references only and gets 403 on courses.content
        $this->actingAs($unsubscribedUser)
            ->get(route('courses.show', $course))
            ->assertOk()
            ->assertSee('Solo Referencias')
            ->assertDontSee('Lecciones y Desarrollo Técnico')
            ->assertDontSee($course->video_url)
            ->assertDontSee("{$course->slug}-01.ipynb");

        $this->actingAs($unsubscribedUser)
            ->get(route('courses.content', $course))
            ->assertForbidden();
    }

    public function test_global_paid_plan_and_admin_unlock_all_course_content_and_refund_revokes_access(): void
    {
        $this->seed(DatabaseSeeder::class);

        $course = Course::where('slug', 'deep-learning-desde-cero-con-pytorch')->firstOrFail();
        $otherCourse = Course::where('slug', 'ingenieria-llms-rag-fine-tuning-lora')->firstOrFail();
        $proStudent = User::where('email', 'pro@tensoracademy.ai')->firstOrFail();
        $admin = User::where('email', 'admin@tensoracademy.ai')->firstOrFail();

        // Pro annual subscriber sees full content on all courses
        $this->actingAs($proStudent)
            ->get(route('courses.show', $course))
            ->assertOk()
            ->assertSee('Plan Pro Anual Activo')
            ->assertSee('Lecciones y Desarrollo Técnico')
            ->assertSee($course->video_url)
            ->assertSee("{$course->slug}-01.ipynb");

        $this->actingAs($proStudent)
            ->get(route('courses.content', $otherCourse))
            ->assertOk()
            ->assertSee($otherCourse->name)
            ->assertSee("{$otherCourse->slug}-01.ipynb");

        // Admin always has full access
        $this->actingAs($admin)
            ->get(route('courses.content', $course))
            ->assertOk()
            ->assertSee('Acceso Administrador');

        // Refunding the global payment immediately revokes access
        $payment = Payment::where('user_id', $proStudent->id)->firstOrFail();
        $payment->update(['status' => 'refunded']);

        $this->actingAs($proStudent->fresh())
            ->get(route('courses.content', $course))
            ->assertForbidden();

        $this->actingAs($proStudent->fresh())
            ->get(route('courses.show', $course))
            ->assertOk()
            ->assertSee('Solo Referencias')
            ->assertDontSee($course->video_url);
    }

    public function test_single_course_payment_unlocks_only_purchased_course(): void
    {
        $this->seed(DatabaseSeeder::class);

        $buyer = User::factory()->create();
        $purchasedCourse = Course::firstOrFail();
        $lockedCourse = Course::where('id', '!=', $purchasedCourse->id)->firstOrFail();

        Payment::create([
            'uuid' => Str::uuid()->toString(),
            'user_id' => $buyer->id,
            'course_id' => $purchasedCourse->id,
            'customer_name' => $buyer->name,
            'customer_email' => $buyer->email,
            'plan' => 'single',
            'item_name' => $purchasedCourse->name,
            'amount_cents' => (int) round($purchasedCourse->price * 100),
            'currency' => 'eur',
            'status' => 'succeeded',
            'stripe_mode' => 'simulator',
            'paid_at' => now(),
        ]);

        // Purchased course is unlocked
        $this->actingAs($buyer)
            ->get(route('courses.content', $purchasedCourse))
            ->assertOk()
            ->assertSee('Curso Adquirido')
            ->assertSee("{$purchasedCourse->slug}-01.ipynb");

        // Another course remains restricted to references
        $this->actingAs($buyer)
            ->get(route('courses.content', $lockedCourse))
            ->assertForbidden();

        $this->actingAs($buyer)
            ->get(route('courses.show', $lockedCourse))
            ->assertOk()
            ->assertSee('Solo Referencias')
            ->assertDontSee($lockedCourse->video_url);
    }

    public function test_student_directory_displays_student_thumbnails_and_user_uploaded_images_and_courses_show_covers(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $lucia = Player::where('nif', 'TA-2026-001')->firstOrFail();

        // Directory shows realistic portraits and expandable thumbnails on click
        $this->get(route('players.index'))
            ->assertOk()
            ->assertSee('img/students/lucia.jpg')
            ->assertSee('img/students/mateo.jpg')
            ->assertSee('Galería de Miniaturas');

        $this->get(route('players.show', $lucia))
            ->assertOk()
            ->assertSee('img/students/lucia.jpg')
            ->assertSee('Galería de Imágenes del Estudiante');

        // A user uploading an image in dashboard appears in the student directory with their thumbnail
        $newStudent = User::factory()->create([
            'name' => 'Elena Gómez',
            'email' => 'elena.gomez@tensoracademy.ai',
        ]);

        $this->actingAs($newStudent)
            ->post(route('dashboard.images.store'), [
                'image' => $this->fakePng('elena-project.png'),
                'title' => 'Proyecto Detección YOLO',
                'use_as_avatar' => '1',
            ])
            ->assertRedirect(route('dashboard'));

        $this->get(route('players.index'))
            ->assertOk()
            ->assertSee('Elena Gómez')
            ->assertSee('Proyecto Detección YOLO');

        // Courses index renders realistic course cover images
        $this->get(route('courses.index'))
            ->assertOk()
            ->assertSee('img/courses/machine-learning.jpg')
            ->assertSee('img/courses/deep-learning.jpg')
            ->assertSee('img/courses/nlp-llms.jpg');
    }
}
