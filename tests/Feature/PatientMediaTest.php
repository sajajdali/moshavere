<?php

namespace Tests\Feature;

use App\Models\Media;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Modules\User\Entities\User;
use Modules\User\Http\Controllers\PatientMediaController;
use Modules\User\Livewire\Admin\User\UserDocument\Index;
use Modules\User\Support\PatientMediaGallery;
use Tests\TestCase;

class PatientMediaTest extends TestCase
{
    private bool $canEdit = true;

    private bool $canView = true;

    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'patient_media_test', 'database.connections.patient_media_test' => [
            'driver' => 'sqlite', 'database' => ':memory:', 'prefix' => 'shw_', 'foreign_key_constraints' => true,
        ]]);
        Gate::before(fn (?User $user, string $ability) => $ability === 'user.documentte' ? $this->canView : $this->canEdit);
        Storage::fake('local');
        Schema::create('users', fn (Blueprint $table) => $table->id());
        DB::table('users')->insert([['id' => 1], ['id' => 2]]);
        Schema::create('user_metas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('meta_key');
            $table->text('meta_value');
        });
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->softDeletes();
        });
        Schema::create('appointment_users', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('service_id')->nullable();
            $table->date('date_visit')->nullable();
            $table->softDeletes();
        });
        DB::table('appointment_users')->insert([
            ['id' => 10, 'user_id' => 1], ['id' => 20, 'user_id' => 2],
        ]);
        (require base_path('Modules/User/Database/Migrations/tenant/2026_12_05_120000_create_media_tables.php'))->up();
    }

    private function patient(int $id = 1): User
    {
        $user = new User;
        $user->id = $id;
        $user->exists = true;

        return $user;
    }

    private function editor(): Index
    {
        $editor = new Index;
        $editor->user = $this->patient();
        $editor->images = [UploadedFile::fake()->image('brain-map.jpg')];

        return $editor;
    }

    public function test_uploads_multiple_private_images_with_optional_appointment(): void
    {
        $editor = $this->editor();
        $editor->images[] = UploadedFile::fake()->image('second.png');
        $editor->appointmentUserId = 10;
        $editor->mediaTitle = 'Brain map';
        $editor->uploadImages();

        $this->assertSame(2, $this->patient()->media()->count());
        $this->assertSame(4, DB::table('mediables')->count());
        foreach (Media::all() as $image) {
            Storage::disk('local')->assertExists($image->path);
            $this->assertSame('Brain map', $image->title);
            $this->assertSame(10, $image->appointments()->first()->id);
        }
        $this->assertSame([], $editor->images);
    }

    public function test_upload_without_appointment_and_delete_removes_file_and_links(): void
    {
        $editor = $this->editor();
        $editor->uploadImages();
        $image = Media::firstOrFail();
        $this->assertSame(0, $image->appointments()->count());
        $editor->deleteMedia($image->id);
        Storage::disk('local')->assertMissing($image->path);
        $this->assertSame(0, Media::count());
        $this->assertSame(0, DB::table('mediables')->count());
    }

    public function test_rejects_another_patients_appointment_before_storing_files(): void
    {
        $editor = $this->editor();
        $editor->appointmentUserId = 20;
        try {
            $editor->uploadImages();
            $this->fail('Another patient appointment was accepted.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('appointmentUserId', $exception->errors());
        }
        $this->assertSame(0, Media::count());
        $this->assertSame([], Storage::disk('local')->allFiles());
    }

    public function test_rejects_non_images_and_oversized_images(): void
    {
        foreach ([UploadedFile::fake()->create('file.pdf', 10, 'application/pdf'),
            UploadedFile::fake()->image('large.jpg')->size(10241)] as $file) {
            $editor = $this->editor();
            $editor->images = [$file];
            try {
                $editor->uploadImages();
                $this->fail('Invalid file was accepted.');
            } catch (ValidationException $exception) {
                $this->assertArrayHasKey('images.0', $exception->errors());
            }
        }
        $this->assertSame(0, Media::count());
    }

    public function test_viewing_an_image_requires_the_correct_patient(): void
    {
        $this->editor()->uploadImages();
        $image = Media::firstOrFail();
        $controller = new PatientMediaController;
        $response = $controller($this->patient(), $image->id);
        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame('image/jpeg', $response->headers->get('Content-Type'));
        $this->expectException(ModelNotFoundException::class);
        $controller($this->patient(2), $image->id);
    }

    public function test_mutations_require_patient_edit_permission(): void
    {
        $this->canEdit = false;
        $this->expectException(AuthorizationException::class);
        $this->editor()->uploadImages();
    }

    public function test_deletion_is_scoped_to_the_current_patient(): void
    {
        $this->editor()->uploadImages();
        $other = $this->editor();
        $other->user = $this->patient(2);
        $this->expectException(ModelNotFoundException::class);
        $other->deleteMedia(Media::firstOrFail()->id);
    }

    public function test_viewing_an_image_requires_document_permission(): void
    {
        $this->editor()->uploadImages();
        $this->canView = false;
        $this->expectException(AuthorizationException::class);
        (new PatientMediaController)($this->patient(), Media::firstOrFail()->id);
    }

    public function test_gallery_link_preselects_the_patients_appointment(): void
    {
        request()->query->set('appointment_user_id', '10');
        $editor = new Index;
        $editor->mount(1);
        $this->assertSame(10, $editor->appointmentUserId);

        $editor->images = [UploadedFile::fake()->image('selected.jpg')];
        $editor->uploadImages();
        $this->assertSame(10, $editor->appointmentUserId);
        $this->assertSame(10, Media::firstOrFail()->appointments()->first()->id);
    }

    public function test_gallery_link_cannot_preselect_another_patients_appointment(): void
    {
        request()->query->set('appointment_user_id', '20');
        $this->expectException(ValidationException::class);
        (new Index)->mount(1);
    }

    public function test_gallery_separates_appointments_and_general_images_and_keeps_them_sorted(): void
    {
        $editor = $this->editor();
        $editor->appointmentUserId = 10;
        $editor->uploadImages();
        $firstAppointmentImage = Media::latest('id')->first()->id;

        $this->editor()->uploadImages();
        $generalImage = Media::latest('id')->first()->id;

        $editor = $this->editor();
        $editor->appointmentUserId = 10;
        $editor->uploadImages();
        $secondAppointmentImage = Media::latest('id')->first()->id;

        DB::table('appointment_users')->insert(['id' => 11, 'user_id' => 1]);
        $editor = $this->editor();
        $editor->appointmentUserId = 11;
        $editor->uploadImages();

        $otherPatient = $this->editor();
        $otherPatient->user = $this->patient(2);
        $otherPatient->uploadImages();

        $page = PatientMediaGallery::paginate($this->patient());
        $groups = PatientMediaGallery::groups($page->getCollection());
        $this->assertSame(4, $page->total());
        $this->assertSame(['appointment-11', 'appointment-10', 'general'], $groups->keys()->all());
        $this->assertSame([$secondAppointmentImage, $firstAppointmentImage], $groups['appointment-10']['images']->pluck('id')->all());
        $this->assertSame([$generalImage], $groups['general']['images']->pluck('id')->all());
        $this->assertNull($groups['general']['appointment']);
    }
}
