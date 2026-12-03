<?php

namespace Tests\Feature;

use Illuminate\Auth\Access\AuthorizationException;
use Mockery;
use Modules\AppointmentUser\Livewire\Admin\FeedBack\FeedbackFormCreate;
use Modules\AppointmentUser\Livewire\Admin\FeedBack\FeedbackFormList;
use Modules\User\Entities\User;
use Tests\TestCase;

class FeedbackFormAccessTest extends TestCase
{
    private function signInWithPermissions(array $permissions): void
    {
        $user = Mockery::mock(User::class)->makePartial();
        $user->shouldReceive('hasPermissionTo')->andReturnUsing(
            fn ($permission) => in_array($permission, $permissions, true)
        );
        $user->shouldReceive('checkPermissionTo')->andReturnUsing(
            fn ($permission) => in_array($permission, $permissions, true)
        );
        $this->actingAs($user);
    }

    public function test_panel_access_and_feedback_permission_do_not_allow_form_management(): void
    {
        $this->signInWithPermissions(['ADMIN_ACCESS', 'appointment_user.feedBack']);

        foreach ([FeedbackFormList::class, FeedbackFormCreate::class] as $component) {
            try {
                (new $component)->boot();
                $this->fail('A non-manager must not access feedback forms.');
            } catch (AuthorizationException $exception) {
                $this->assertSame('This action is unauthorized.', $exception->getMessage());
            }
        }
    }

    public function test_manager_is_authorized_for_both_form_components(): void
    {
        $this->signInWithPermissions(['ADMIN_ACCESS', 'SUPER_ADMIN']);

        (new FeedbackFormList)->boot();
        (new FeedbackFormCreate)->boot();

        $this->assertTrue(auth()->user()->can('SUPER_ADMIN'));
    }

    public function test_direct_form_routes_require_manager_permission(): void
    {
        foreach (['admin.appointment.feedback.forms', 'admin.appointment.feedback.create', 'admin.appointment.feedback.edit'] as $name) {
            $route = app('router')->getRoutes()->getByName($name);
            $this->assertNotNull($route);
            $this->assertContains('can:SUPER_ADMIN', $route->gatherMiddleware());
        }
    }
}
