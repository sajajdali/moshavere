<?php

namespace Tests\Feature;

use Illuminate\Http\Request;
use Modules\Api\Http\Controllers\Tenant\TenantAppController;
use Modules\Front\Http\Controllers\NewAppController;
use Modules\Setting\Entities\Setting;
use Modules\Setting\Enum\SettingKeyEnum;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class PublicPageVisibilityTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'page_visibility', 'database.connections.page_visibility' => [
            'driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '',
        ]]);
        (require base_path('Modules/Setting/Database/Migrations/tenant/2022_11_30_062449_create_settings_table.php'))->up();
        (require base_path('Modules/Front/Database/Migrations/tenant/2024_06_05_110546_create_faqs_table.php'))->up();
        app()->instance(\Stancl\Tenancy\Contracts\Tenant::class, new \App\Models\Tenant(['id' => 'page-test']));
    }

    private function assertNotFound(callable $callback): void
    {
        try {
            $callback();
            $this->fail('Disabled page was accessible');
        } catch (HttpException $exception) {
            $this->assertSame(404, $exception->getStatusCode());
        }
    }

    public function test_existing_pages_remain_enabled_until_explicitly_disabled(): void
    {
        $this->assertTrue(Setting::publicPageEnabled('about'));
        $this->assertTrue(Setting::publicPageEnabled('contact'));
        $api = app(TenantAppController::class);
        $this->assertSame(200, $api->aboutUs()->getStatusCode());
        $this->assertSame(200, $api->contactUs()->getStatusCode());
    }

    public function test_pages_can_be_disabled_independently_and_reenabled(): void
    {
        $api = app(TenantAppController::class);
        Setting::setVal(SettingKeyEnum::DISABLE_ABOUT_US_PAGE->value, true);
        $this->assertFalse(Setting::publicPageEnabled('about'));
        $this->assertTrue(Setting::publicPageEnabled('contact'));
        $this->assertNotFound(fn () => $api->aboutUs());
        $this->assertSame(200, $api->contactUs()->getStatusCode());
        Setting::setVal(SettingKeyEnum::DISABLE_ABOUT_US_PAGE->value, false);
        Setting::setVal(SettingKeyEnum::DISABLE_CONTACT_US_PAGE->value, true);
        $this->assertSame(200, $api->aboutUs()->getStatusCode());
        $this->assertNotFound(fn () => $api->contactUs());
        $this->assertNotFound(fn () => $api->sendContactMessage(Request::create('/contact-us', 'POST')));
        Setting::setVal(SettingKeyEnum::DISABLE_CONTACT_US_PAGE->value, false);
        $this->assertSame(200, $api->contactUs()->getStatusCode());
    }

    public function test_disabled_direct_urls_are_blocked_before_bootstrap(): void
    {
        $api = \Mockery::mock(TenantAppController::class);
        $api->shouldNotReceive('bootstrap');
        foreach ([
            ['front.aboutUs', SettingKeyEnum::DISABLE_ABOUT_US_PAGE],
            ['front.contactUs', SettingKeyEnum::DISABLE_CONTACT_US_PAGE],
        ] as [$name, $key]) {
            Setting::setVal($key->value, true);
            $route = (new \Illuminate\Routing\Route('GET', '/', []))->name($name)->bind(request());
            request()->setRouteResolver(fn () => $route);
            $this->assertNotFound(fn () => (new NewAppController)($api));
        }
    }

    public function test_navigation_flags_follow_the_saved_settings(): void
    {
        Setting::setVal(SettingKeyEnum::DISABLE_CONTACT_US_PAGE->value, true);
        $method = new \ReflectionMethod(TenantAppController::class, 'siteInfo');
        $site = $method->invoke(app(TenantAppController::class));
        $this->assertTrue($site['aboutPageEnabled']);
        $this->assertFalse($site['contactPageEnabled']);
        Setting::setVal(SettingKeyEnum::DISABLE_CONTACT_US_PAGE->value, false);
        $this->assertTrue($method->invoke(app(TenantAppController::class))['contactPageEnabled']);
    }

    public function test_legacy_pages_and_contact_submission_also_respect_visibility(): void
    {
        Setting::setVal(SettingKeyEnum::DISABLE_ABOUT_US_PAGE->value, true);
        Setting::setVal(SettingKeyEnum::DISABLE_CONTACT_US_PAGE->value, true);
        $this->assertNotFound(fn () => (new \Modules\Front\Livewire\AboutUs\AboutUsLiveWire)->mount());
        $contact = new \Modules\Front\Livewire\ContactUs\ContactUsLivewire;
        $this->assertNotFound(fn () => $contact->mount());
        $this->assertNotFound(fn () => $contact->sendSupportMessage());
    }
}
