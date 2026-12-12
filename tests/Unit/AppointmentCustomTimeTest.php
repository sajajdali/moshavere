<?php

namespace Tests\Unit;

use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Modules\AppointmentUser\app\Models\AppointmentUser;
use Modules\AppointmentUser\Livewire\Admin\AddAppointment\SpecificDayAvailableAppointment;
use Modules\AppointmentUser\Livewire\Admin\AddAppointment\Modal\SpecificDayAppointmentRegistrationModal;
use Modules\User\Entities\User;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class AppointmentCustomTimeTest extends TestCase
{
    private function appointmentComponent(): SpecificDayAvailableAppointment
    {
        $component = new class extends SpecificDayAvailableAppointment
        {
            public function changeAppointmentDate($from, $until)
            {
                return [$from, $until];
            }
        };
        $component->edited = ['status' => true, 'old_app' => new AppointmentUser()];

        return $component;
    }

    public function test_custom_time_uses_the_existing_rescheduling_action(): void
    {
        Gate::shouldReceive('authorize')->once()->with('update', \Mockery::type(AppointmentUser::class));
        $component = $this->appointmentComponent();
        $component->form = ['customStartTime' => '09:17', 'customEndTime' => '09:42'];

        $this->assertSame(['09:17:00', '09:42:00'], $component->changeAppointmentToCustomTime('09:17', '09:42'));
    }

    /** @dataProvider invalidTimes */
    public function test_invalid_times_are_rejected(string $from, string $until, string $field): void
    {
        Gate::shouldReceive('authorize')->once();
        $component = $this->appointmentComponent();
        $component->form = ['customStartTime' => $from, 'customEndTime' => $until];

        try {
            $component->changeAppointmentToCustomTime($from, $until);
            $this->fail('Invalid times must not reschedule an appointment.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey($field, $exception->errors());
        }
    }

    public static function invalidTimes(): array
    {
        return [
            'missing start' => ['', '10:00', 'form.customStartTime'],
            'invalid hour' => ['25:00', '10:00', 'form.customStartTime'],
            'missing end' => ['09:00', '', 'form.customEndTime'],
            'equal times' => ['09:00', '09:00', 'form.customEndTime'],
            'earlier end' => ['09:00', '08:59', 'form.customEndTime'],
        ];
    }

    public function test_custom_time_requires_an_appointment_being_edited(): void
    {
        $component = new SpecificDayAvailableAppointment();

        $this->expectException(HttpException::class);
        $component->changeAppointmentToCustomTime('09:00', '09:30');
    }

    public function test_registration_modal_opens_with_existing_patient_and_empty_times_on_every_open(): void
    {
        Gate::shouldReceive('authorize')->twice();
        $patient = new User(['mobile' => '09123456789']);
        $patient->setRelation('metas', collect());
        $appointment = new AppointmentUser();
        $appointment->setRelation('user', $patient);
        $modal = new SpecificDayAppointmentRegistrationModal();
        $modal->editingAppointment = $appointment;
        $modal->setTime('10:00', '10:30');

        $modal->openCustomAppointmentTime('1406-02-25');

        $this->assertSame(2, $modal->step);
        $this->assertSame($patient, $modal->fetchData['user']);
        $this->assertSame('09123456789', $modal->form['number']);
        $this->assertSame(['from' => '', 'until' => ''], $modal->form['time']);
        $this->assertSame('1406-02-25', $modal->appDate);

        $modal->setTime('11:00', '11:30');
        $modal->dismisModal();
        $modal->openCustomAppointmentTime('1406-02-26');

        $this->assertSame(2, $modal->step);
        $this->assertSame(['from' => '', 'until' => ''], $modal->form['time']);
        $this->assertSame(2, $modal->customTimeOpenCount);
    }

    public function test_edit_submission_does_not_require_a_complete_patient_profile(): void
    {
        Gate::shouldReceive('authorize')->once();
        $modal = new SpecificDayAppointmentRegistrationModal();
        $modal->editingAppointment = new AppointmentUser();
        $modal->step = 2;
        $modal->setTime('09:17', '09:42');

        $modal->numberSet();

        $this->assertSame(2, $modal->step);
        $this->assertNull($modal->form['national_code']);
        $event = \Livewire\store($modal)->get('dispatched')[0]->serialize();
        $this->assertSame('customAppointmentTimeSelected', $event['name']);
        $this->assertSame(['from' => '09:17', 'until' => '09:42'], $event['params']);
        $this->assertArrayHasKey('to', $event);
    }

    public function test_edit_submission_shows_time_errors_in_the_registration_modal(): void
    {
        Gate::shouldReceive('authorize')->once();
        $modal = new SpecificDayAppointmentRegistrationModal();
        $modal->editingAppointment = new AppointmentUser();
        $modal->step = 2;
        $modal->setTime('09:17', '09:00');

        try {
            $modal->numberSet();
            $this->fail('Invalid times must not be submitted.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('form.time.until', $exception->errors());
        }
    }
}
