<?php

namespace Tests\Feature;

use App\Exceptions\Handler;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Modules\Setting\Entities\Setting;
use Modules\Setting\Enum\SettingKeyEnum;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class BrandedErrorPagesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'error_pages', 'database.connections.error_pages' => [
            'driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '',
        ]]);
        (require base_path('Modules/Setting/Database/Migrations/tenant/2022_11_30_062449_create_settings_table.php'))->up();
        app()->instance(\Stancl\Tenancy\Contracts\Tenant::class, new \App\Models\Tenant(['id' => 'errors-test']));
        Setting::setVal(SettingKeyEnum::SITE_TITLE->value, 'سیمین روان');
        Setting::setVal(SettingKeyEnum::SITE_LOGO_URL->value, 'errors-test/logo.png');
    }

    public function test_missing_page_and_missing_model_render_branded_404(): void
    {
        foreach ([new HttpException(404), new ModelNotFoundException] as $exception) {
            $response = app(Handler::class)->render(Request::create('/missing'), $exception);
            $this->assertSame(404, $response->getStatusCode());
            $html = $response->getContent();
            $this->assertStringContainsString('سیمین روان', $html);
            $this->assertStringContainsString('/images/error-brand-logo.webp', $html);
            $this->assertStringContainsString('۴۰۴', $html);
            $this->assertStringContainsString('noindex, follow', $html);
            $this->assertStringContainsString('بازگشت به صفحه اصلی', $html);
        }
    }

    public function test_unexpected_server_failure_renders_500_without_internal_details(): void
    {
        config(['app.debug' => true]);
        $response = app(Handler::class)->render(Request::create('/'), new \RuntimeException('private database details'));
        $this->assertSame(500, $response->getStatusCode());
        $html = $response->getContent();
        $this->assertStringContainsString('۵۰۰', $html);
        $this->assertStringContainsString('/images/error-brand-logo.webp', $html);
        $this->assertStringContainsString('تلاش دوباره', $html);
        $this->assertStringNotContainsString('private database details', $html);
    }

    public function test_error_page_survives_missing_settings_and_preserves_http_headers(): void
    {
        Schema::drop('settings');
        $response = app(Handler::class)->render(Request::create('/'), new HttpException(503, '', null, ['Retry-After' => '60']));
        $this->assertSame(503, $response->getStatusCode());
        $this->assertSame('60', $response->headers->get('Retry-After'));
        $this->assertStringContainsString('۵۰۰', $response->getContent());
    }

    public function test_api_errors_still_return_json(): void
    {
        config(['app.debug' => false]);
        $request = Request::create('/api/missing', 'GET', [], [], [], ['HTTP_ACCEPT' => 'application/json']);
        $response = app(Handler::class)->render($request, new HttpException(404));
        $this->assertSame(404, $response->getStatusCode());
        $this->assertStringContainsString('application/json', $response->headers->get('Content-Type'));
        $this->assertStringNotContainsString('<html', $response->getContent());
    }
}
