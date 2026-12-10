<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use Modules\Api\Http\Controllers\Tenant\TenantAppController;
use Modules\Speciality\app\Models\Speciality;
use Modules\Speciality\Livewire\UpdateOrCreateSpeciality;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class SpecialityPageTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'speciality_test', 'database.connections.speciality_test' => [
            'driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '',
        ]]);
        Gate::before(fn (?\Modules\User\Entities\User $user) => true);
        (require base_path('Modules/Speciality/database/migrations/tenant/2024_01_30_152626_create_specialites_table.php'))->up();
        (require base_path('Modules/Speciality/database/migrations/tenant/2026_12_10_000001_add_page_content_to_specialities.php'))->up();
        (require base_path('Modules/Speciality/database/migrations/tenant/2026_12_10_000002_add_seo_to_specialities.php'))->up();
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('guard_name');
        });
        Schema::create('users', fn (Blueprint $table) => $table->id());
        Schema::create('model_has_roles', function (Blueprint $table) {
            $table->integer('role_id');
            $table->integer('model_id');
            $table->string('model_type');
        });
        Schema::create('user_metas', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->string('meta_key');
            $table->text('meta_value')->nullable();
        });
        Schema::create('speciality_user', function (Blueprint $table) {
            $table->integer('speciality_id');
            $table->integer('user_id');
        });
        \Illuminate\Support\Facades\DB::table('roles')->insert(['id' => 3, 'name' => 'doctor', 'guard_name' => 'web']);
    }

    public function test_admin_can_create_and_edit_page_content(): void
    {
        $editor = new UpdateOrCreateSpeciality;
        $editor->mount();
        $editor->specialityTitle = 'رشد و توسعه فردی';
        $editor->priority = 1;
        $editor->status = true;
        $editor->description = "توضیح تخصص\nخط دوم";
        $editor->createSpeciality();
        $speciality = Speciality::firstOrFail();
        $this->assertSame("توضیح تخصص\nخط دوم", $speciality->description);
        $speciality->update(['cover_image' => 'specialities/cover.jpg', 'gallery' => ['specialities/one.jpg']]);

        // mount normally obtains the speciality from the route.
        request()->setRouteResolver(fn () => tap(new \Illuminate\Routing\Route('GET', '/', []), fn ($route) => $route->bind(request())->setParameter('speciality', $speciality)));
        $editor = new UpdateOrCreateSpeciality;
        $editor->mount();
        $this->assertSame("توضیح تخصص\nخط دوم", $editor->description);
        $editor->removeCover();
        $editor->removeGalleryImage(0);
        $editor->description = 'متن جدید';
        $editor->createSpeciality();
        $this->assertSame('متن جدید', $speciality->fresh()->description);
        $this->assertNull($speciality->fresh()->cover_image);
        $this->assertSame([], $speciality->fresh()->gallery);
    }

    public function test_non_image_upload_is_rejected(): void
    {
        $editor = new UpdateOrCreateSpeciality;
        $editor->mount();
        $editor->specialityTitle = 'Test';
        $editor->priority = 1;
        $editor->coverUpload = UploadedFile::fake()->create('document.pdf', 10, 'application/pdf');
        try {
            $editor->createSpeciality();
            $this->fail('Non-image upload was accepted');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('coverUpload', $exception->errors());
            $this->assertSame(0, Speciality::count());
        }
    }

    public function test_images_are_stored_and_existing_gallery_is_preserved(): void
    {
        \Illuminate\Support\Facades\Storage::fake('tenant');
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a9X0AAAAASUVORK5CYII=');
        $editor = new UpdateOrCreateSpeciality;
        $editor->mount();
        $editor->specialityTitle = 'Images';
        $editor->priority = 1;
        $editor->gallery = ['specialities/existing.png'];
        $editor->coverUpload = UploadedFile::fake()->createWithContent('cover.png', $png);
        $editor->galleryUploads = [UploadedFile::fake()->createWithContent('gallery.png', $png)];
        $editor->createSpeciality();
        $speciality = Speciality::firstOrFail();
        $this->assertCount(2, $speciality->gallery);
        $this->assertSame('specialities/existing.png', $speciality->gallery[0]);
        \Illuminate\Support\Facades\Storage::disk('tenant')->assertExists($speciality->cover_image);
        \Illuminate\Support\Facades\Storage::disk('tenant')->assertExists($speciality->gallery[1]);
    }

    public function test_inactive_speciality_is_not_public(): void
    {
        $speciality = Speciality::create(['title' => 'Hidden', 'active' => 0, 'priority' => 1]);
        $this->expectException(HttpException::class);
        $this->expectExceptionCode(0);
        app(TenantAppController::class)->specialityPage($speciality);
    }

    public function test_rich_description_preserves_images_and_removes_unsafe_html(): void
    {
        $editor = new UpdateOrCreateSpeciality;
        $editor->mount();
        $editor->specialityTitle = 'Rich text';
        $editor->priority = 1;
        $editor->status = true;
        $editor->description = '<h2>عنوان</h2><p class="ql-align-center"><strong>متن</strong></p>'
            .'<p><img src="https://example.com/photo.jpg" onerror="alert(1)"></p>'
            .'<script>alert(2)</script><a href="javascript:alert(3)">لینک</a>';
        $editor->createSpeciality();
        $speciality = Speciality::firstOrFail();
        $page = app(TenantAppController::class)->specialityPage($speciality)->getData(true);
        $html = $page['speciality']['description_html'];
        $this->assertStringContainsString('<h2>عنوان</h2>', $html);
        $this->assertStringContainsString('<strong>متن</strong>', $html);
        $this->assertStringContainsString('https://example.com/photo.jpg', $html);
        $this->assertStringNotContainsString('onerror', $html);
        $this->assertStringNotContainsString('<script', $html);
        $this->assertStringNotContainsString('javascript:', $html);
        $this->assertStringNotContainsString('<', $page['speciality']['description']);
        $speciality->update(['description' => '<p><img src="/storage/photo.jpg"></p>']);
        $this->assertStringContainsString('<img', $speciality->descriptionHtml());
    }

    public function test_editor_image_upload_returns_a_stored_image_url(): void
    {
        \Illuminate\Support\Facades\Storage::fake('tenant');
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a9X0AAAAASUVORK5CYII=');
        $editor = new UpdateOrCreateSpeciality;
        $editor->descriptionImageUpload = UploadedFile::fake()->createWithContent('inline.png', $png);
        $url = $editor->storeDescriptionImage();
        $path = explode('/storage/', $url, 2)[1];
        \Illuminate\Support\Facades\Storage::disk('tenant')->assertExists($path);
        $this->assertNull($editor->descriptionImageUpload);
        $editor->descriptionImageUpload = UploadedFile::fake()->create('file.pdf', 10, 'application/pdf');
        $this->expectException(ValidationException::class);
        $editor->storeDescriptionImage();
    }

    public function test_public_index_only_lists_active_specialities_in_priority_order(): void
    {
        Speciality::create(['title' => 'Hidden', 'active' => 0, 'priority' => 0]);
        Speciality::create(['title' => 'Second', 'active' => 1, 'priority' => 2]);
        $first = Speciality::create(['title' => 'First', 'active' => 1, 'priority' => 1, 'description' => 'About']);
        $controller = app(TenantAppController::class);
        $items = $controller->specialitiesIndex()->getData(true)['specialities'];
        $this->assertSame(['First', 'Second'], array_column($items, 'title'));
        $page = $controller->specialityPage($first)->getData(true);
        $this->assertSame('About', $page['speciality']['description']);
        $this->assertSame([], $page['doctors']);
        $this->assertSame([], $page['speciality']['gallery']);
    }

    public function test_seo_fields_are_saved_loaded_and_exposed_with_defaults(): void
    {
        $editor = new UpdateOrCreateSpeciality;
        $editor->mount();
        $editor->specialityTitle = 'رشد فردی';
        $editor->priority = 1;
        $editor->status = true;
        $editor->slug = 'رشد-فردی';
        $editor->seo = [
            'title' => 'عنوان اختصاصی', 'description' => 'توضیحات متا',
            'noindex' => true, 'og_title' => 'عنوان شبکه اجتماعی',
            'canonical' => 'https://example.com/original', 'image_alt' => 'توضیح تصویر',
            'image' => 'untrusted-client-path.jpg',
        ];
        $editor->createSpeciality();
        $speciality = Speciality::firstOrFail();
        $seo = $speciality->pageSeo();
        $this->assertSame('عنوان اختصاصی', $seo['title']);
        $this->assertSame('توضیحات متا', $seo['description']);
        $this->assertSame('noindex, follow', $seo['robots']);
        $this->assertSame('https://example.com/original', $seo['canonical']);
        $this->assertSame('عنوان شبکه اجتماعی', $seo['og_title']);
        $this->assertNull($seo['image']);
        $this->assertStringContainsString(rawurlencode('رشد-فردی'), $speciality->pagePath());
        request()->setRouteResolver(fn () => tap(new \Illuminate\Routing\Route('GET', '/', []), fn ($route) => $route->bind(request())->setParameter('speciality', $speciality)));
        $editor = new UpdateOrCreateSpeciality;
        $editor->mount();
        $this->assertSame('رشد-فردی', $editor->slug);
        $this->assertSame('عنوان اختصاصی', $editor->seo['title']);
        $speciality->update(['seo' => [], 'cover_image' => 'cover.jpg', 'description' => '<p>متن معرفی</p>']);
        $seo = $speciality->pageSeo();
        $this->assertSame('متن معرفی', $seo['description']);
        $this->assertSame(url($speciality->pagePath()), $seo['canonical']);
        $this->assertSame('index, follow, max-image-preview:large', $seo['robots']);
        $this->assertStringEndsWith('/storage/cover.jpg', $seo['image']);
    }

    public function test_duplicate_slug_and_unsafe_canonical_are_rejected(): void
    {
        Speciality::create(['title' => 'Existing', 'active' => 1, 'priority' => 1, 'slug' => 'existing']);
        $editor = new UpdateOrCreateSpeciality;
        $editor->specialityTitle = 'New';
        $editor->priority = 2;
        $editor->slug = 'existing';
        $editor->seo = ['canonical' => 'javascript:alert(1)'];
        try {
            $editor->createSpeciality();
            $this->fail('Invalid SEO was accepted');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('slug', $exception->errors());
            $this->assertArrayHasKey('seo.canonical', $exception->errors());
        }
    }

    public function test_initial_html_has_seo_and_old_urls_redirect_to_slug(): void
    {
        $speciality = Speciality::create([
            'title' => 'Speciality', 'active' => 1, 'priority' => 1, 'slug' => 'personal-growth',
            'seo' => ['title' => 'SEO title', 'description' => 'SEO description', 'noindex' => true],
        ]);
        $route = (new \Illuminate\Routing\Route('GET', '/', []))->name('front.specialities.show')->bind(request());
        $route->setParameter('speciality', $speciality->id);
        request()->setRouteResolver(fn () => $route);
        $api = \Mockery::mock(TenantAppController::class);
        $api->shouldReceive('bootstrap')->twice()->andReturn(response()->json([]));
        $controller = new \Modules\Front\Http\Controllers\NewAppController;
        $redirect = $controller($api);
        $this->assertSame(301, $redirect->getStatusCode());
        $this->assertSame(url($speciality->pagePath()), $redirect->getTargetUrl());
        $route->setParameter('slug', 'personal-growth');
        $html = $controller($api)->render();
        $this->assertStringContainsString('<title>SEO title</title>', $html);
        $this->assertStringContainsString('name="description" content="SEO description"', $html);
        $this->assertStringContainsString('name="robots" content="noindex, follow"', $html);
        $this->assertStringContainsString('rel="canonical"', $html);
        $this->assertStringContainsString('property="og:title" content="SEO title"', $html);
        $this->assertStringContainsString('application/ld+json', $html);
        $route->setParameter('speciality', $speciality);
        $this->assertStringContainsString('<title>SEO title</title>', $controller($api)->render());
    }
}
