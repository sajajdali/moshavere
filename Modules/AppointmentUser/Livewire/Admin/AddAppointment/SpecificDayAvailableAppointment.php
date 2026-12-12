<?php

namespace Modules\AppointmentUser\Livewire\Admin\AddAppointment;

use App\Event;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\Attributes\On;
use Modules\User\Entities\User;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Renderless;
use Illuminate\Support\Facades\Cache;
use Hekmatinasser\Verta\Facades\Verta;
use Modules\Place\app\Models\Place;
use Modules\Service\app\Models\Service;
use Modules\Setting\Enum\SettingKeyEnum;
use Modules\AppointmentUser\app\Models\AppointmentUser;
use Modules\AppointmentUser\Traits\OprationButtonsTrait;
use Modules\AppointmentUser\Enum\AppointmentUserTypeEnum;
use Modules\AppointmentUser\Enum\AppointmentUserStatusEnum;
use Modules\AppointmentSetting\app\Models\AppointmentSetting;
use Modules\AppointmentUser\app\Notifications\AppointmentSmsNotification;
use Modules\AppointmentUser\Livewire\Admin\AddAppointment\Modal\SpecificDayAppointmentRegistrationModal;

class SpecificDayAvailableAppointment extends Component
{
    use OprationButtonsTrait;
    //this propery shouldNOT exist in the final product
    public $tempMessage = null;
    public array $fetchData = ['showRegisterModal' => 'false'];
    public array $form = [];
    public array $edited = ['status' => false];
    public function updated($property)
    {
        if ($property == 'form.changeDate') {
            return $this->loadDifferentDayDetail();
        }
    }
    // only dispatches browser/child events: re-rendering this (heavy) page for it is wasted time
    #[Renderless]
    public function dateHasBeenChange()
    {
        $this->dispatch('dateHasBeenChange', newDate: verta($this->fetchData['selectedDate'])->format('Y-m-d'))->to(SpecificDayAppointmentRegistrationModal::class);
        $this->dispatch('urlDateChange', newDate: verta($this->fetchData['selectedDate'])->format('Y-m-d'));
    }
    public function loadDifferentDayDetail()
    {
        // if date has been change , this functio would be call
        // the input may be cleared (or half typed) by the user: keep the current date instead of failing
        $changeDate = trim((string) ($this->form['changeDate'] ?? ''));
        if ($changeDate === '') {
            $this->form['changeDate'] = verta($this->fetchData['selectedDate'])->format('Y/m/d');
            return;
        }
        try {
            $selectedDate = Verta::parse($changeDate)->tocarbon();
        } catch (\Throwable $e) {
            $this->form['changeDate'] = verta($this->fetchData['selectedDate'])->format('Y/m/d');
            return;
        }
        $this->fetchData['selectedDate']      =  $selectedDate;
        $this->RecreatelistOfAppointment();
        $this->dispatch('loadJs', true);
        $this->dateHasBeenChange();
    }
    public function previousDay()
    {
        $this->moveToScheduledDay(-1);
    }
    public function nextDay()
    {
        $this->moveToScheduledDay(1);
    }
    public function today()
    {
        $this->fetchData['selectedDate'] = Carbon::today();
        $this->RecreatelistOfAppointment();
        $this->dateHasBeenChange();
    }
    private function moveToScheduledDay(int $direction): void
    {
        $date = app('AppointmentUserService')->adjacentScheduledDay(
            $this->fetchData['appointmentSetting'], $this->fetchData['selectedDate'], $direction
        );
        if (!$date) {
            $this->fetchData['navigationMessage'] = 'روز دیگری با تنظیمات حضور فعال در این جهت یافت نشد.';
            return;
        }
        $this->fetchData['selectedDate'] = $date;
        $this->RecreatelistOfAppointment();
        $this->dateHasBeenChange();
    }
    public function RecreatelistOfAppointment()
    {
        unset($this->fetchData['navigationMessage']);
        $this->form['changeDate'] = verta($this->fetchData['selectedDate'])->format('Y/m/d');
        $app = $this->fetchData['appointmentSetting'];
        // only the selected day is shown, so only that day is generated (not the following 60 days)
        $details = [
            'specialDay' => $this->fetchData['selectedDate']->toDateString(),
            'expand_slots' => true,
            // a general setting has no service/place of its own: the page's ones find the booked appointments
            'service_id' => ($this->fetchData['service'] ?? null)?->id,
            'place_id' => $this->fetchData['place'] ?? null,
        ];
        if (isset($this->fetchData['segment_time'])) {
            $details['segment_time'] = $this->fetchData['segment_time'];
        }
        $newListTimes = app('AppointmentUserService')
            ->listAppointments($app, $details);
        $this->fetchData['listOfAppointment'] =  $this->listOfAppointment($newListTimes);
        unset($this->fetchData['showingAppointmentIndex']);
        foreach ($this->fetchData['listOfAppointment'] as $index => $avaiableTimes) {
            if ($avaiableTimes['date'] == $this->fetchData['selectedDate']->format('Y-m-d')) {
                $this->fetchData['showingAppointmentIndex'] = $index;
            }
        }
    }
    #[Computed]
    public function ShowListOfAppointmentForSpecificDay()
    {
        foreach ($this->fetchData['listOfAppointment'] as $index => $avaiableTimes) {
            if ($avaiableTimes['date'] == $this->fetchData['selectedDate']->format('Y-m-d')) {
                $this->fetchData['showingAppointmentIndex'] = $index;
                return $avaiableTimes['times'];
            }
        }
        unset($this->fetchData['showingAppointmentIndex']);
        return [];
    }
    private function listOfAppointment($listOfAppointment)
    {
        $firstTwoEmpty = [];
        $report = $listOfAppointment['report'];
        $mainDaActive = $report['min_day_active'];
        $isDay   = Carbon::now()->format('Y-m-d');
        $result = [];
        $temPResult = [];
        $reservedAppBeforeCacheCreate = null;
        $reservedAppPlaced = false;
        $showShortTimes = (bool) data_get($this->fetchData['appointmentSetting']->detail, AppointmentSetting::SHOW_SHORT_TIMES . '.status', false);
        if (isset($this->fetchData['reserve_app_till_cache_create'])) {
            $reservedAppBeforeCacheCreate = $this->fetchData['reserve_app_till_cache_create'];
        }
        if (isset($listOfAppointment['data'])) {
            foreach ($listOfAppointment['data'] as $yeay => $day) {
                foreach ($day as $month => $appointments) {
                    foreach ($appointments as $day => $appointment) {
                        $dayNumber = $appointment['day_number_gmt'];
                        // the reserved appointment may already be part of the list (it is read live)
                        if ($reservedAppBeforeCacheCreate && in_array($reservedAppBeforeCacheCreate->id, array_column($appointment['times'], 'appointment_user_id'))) {
                            $reservedAppPlaced = true;
                        }
                        foreach ($appointment['times'] as $time) {
                            if ($time['status']) {
                                // Increment the counter
                                $temPResult[] = [
                                    'status' => true,
                                    'time_stamp' => $time['timestamp'],
                                    'from' => $time['from'],
                                    'until' => $time['until'],
                                    'gap' => isset($time['gap']) ? true : false,
                                ];

                                // check for existing app before cache generate
                                // (only once: with several empty places per slot the timestamp repeats)
                                if (! is_null($reservedAppBeforeCacheCreate) && ! $reservedAppPlaced) {
                                    if ($reservedAppBeforeCacheCreate->date_visit->timestamp == $time['timestamp']) {
                                        $reservedAppPlaced = true;
                                        $temPResult[] = [
                                            'status' => false,
                                            'from' => $time['from'],
                                            'until' => $time['until'],
                                            'appointment_user_id' => $reservedAppBeforeCacheCreate->id,
                                            'gap' => isset($time['gap']) ? true : false,
                                        ];
                                    }
                                }
                                // If two matches are found, break out of the loop
                            } else {
                                // a free time shorter than the visit time is hidden unless the setting allows it
                                if (isset($time['gap']) && ! $showShortTimes) {
                                    continue;
                                }
                                $temPResult[] = [
                                    'status' => false,
                                    'from' => $time['from'],
                                    'until' => $time['until'],
                                    'appointment_user_id' => isset($time['appointment_user_id']) ? $time['appointment_user_id'] : null,
                                    'gap' => isset($time['gap']) ? true : false,
                                ];
                            }
                        }
                        if (empty($temPResult)) {
                            continue;
                        } else {
                            if (isset($temPResult)) {
                                $result[] = [
                                    'date' => $dayNumber,
                                    'times' => $temPResult,
                                    'is_active' => $isDay == $dayNumber,
                                ];
                            }
                        }
                        unset($temPResult);
                    }
                }
            }
        }
        return $result;
    }

    #[On('docHasChange')]
    public function RebiuldCacheDataWithDoctorId($appId, $serviceId = null, $placeId = null, $segmentItemId = null)
    {
        $app = AppointmentSetting::find($appId);
        if (! $app) {
            return;
        }

        $service = Service::find($serviceId) ?? $app->service;
        $parameters = [
            'serviceId' => $service?->id,
            'placeId' => $placeId ?? $app->place_id,
            'appId' => $app->id,
            'date' => verta($this->fetchData['selectedDate'])->format('Y-m-d'),
        ];
        // the sub-sections belong to the newly chosen doctor/section, not to the page we are leaving
        if (! empty($segmentItemId)) {
            $parameters['segmentItemId'] = $segmentItemId;
        }

        return redirect()->route('admin.appointment.add.specificday', $parameters);
    }
    #[Renderless]
    public function passTimeToRegisterAppointmentModal($from, $until)
    {
        $this->dispatch('dateHasBeenChange', newDate: verta($this->fetchData['selectedDate'])->format('Y-m-d'))->to(SpecificDayAppointmentRegistrationModal::class);
        $this->dispatch('time', from: $from, until: $until);
        $this->dispatch('lunchRegisterModal', true);
    }
    public function lunchAppModal()
    {
        $this->fetchData['showRegisterModal'] = 'true';
    }
    public function changeAppointmentType($appId)
    {
        $appUser = AppointmentUser::find($appId);
        $appUser->update([
            'type' => AppointmentUserTypeEnum::BETWEEN_PATIENTS,
        ]);
        $appointmentSetting = AppointmentSetting::find($this->fetchData['appId']);
        // generate cache
        $appointmentSetting->runGenerateCacheJob(specialDayConvert($appUser->date_visit));

        return redirect()->route(
            'admin.appointment.add.specificday',
            [
                'serviceId' => $this->fetchData['service']->id,
                'placeId' => $this->fetchData['place'],
                'appId'         =>   $this->fetchData['appId'],
                'date'          => verta($this->fetchData['selectedDate'])->format('Y-m-d'),
            ]
        )->with('success', 'وضعیت نوبت با موفقیت تغییر پیدا کرد');
    }
    public function editAppointment($id)
    {
        $app = AppointmentUser::find($id);
        return redirect()->route(
            'admin.appointment.add.specificday',
            [
                'serviceId' => $this->fetchData['service']->id,
                'placeId' => $this->fetchData['place'],
                'appId'         =>   $this->fetchData['appId'],
                'date'          => verta($this->fetchData['selectedDate'])->format('Y-m-d'),
                'tracking_code' => $app->tracking_code
            ]
        );
    }
    // opration button functions
    #[On('confirm_swal')]
    public function swal_confirm($action, $model)
    {
        return match ($action) {
            'GroupCancel'      => $this->cancelSelectedApp(),
            'changeType'       => $this->changeType($model),
            'cancelWithSms'    => $this->cancelAppointment($model, true),
            'cancelWithOutSms' => $this->cancelAppointment($model, false),
            'delete'           => $this->cancelAndDeleteApp($model),
            'resendPaymentSms' => $this->resendPaymentSms($model),
            default => '',
        };
    }

    //opration button functions
    private function redirectToPage($msg)
    {
        return redirect()->route(
            'admin.appointment.add.specificday',
            [
                'serviceId' => $this->fetchData['service']->id,
                'placeId' => $this->fetchData['place'],
                'appId' => $this->fetchData['appId'],
                'segmentItemId' => $this->fetchData['segment'],
                'date' => verta($this->fetchData['selectedDate'])->format('Y-m-d')
            ]
        )->with('success', $msg);
    }
    // opration button functions

    // when tracking_code is exist in url
    #[Renderless]
    public function openCustomAppointmentTime()
    {
        abort_unless($this->edited['status'] && isset($this->edited['old_app']), 403);
        $this->authorize('update', $this->edited['old_app']);
        $this->dispatch('openCustomAppointmentTime', newDate: verta($this->fetchData['selectedDate'])->format('Y-m-d'))
            ->to(SpecificDayAppointmentRegistrationModal::class);
    }

    #[On('customAppointmentTimeSelected')]
    public function changeAppointmentToCustomTime($from, $until)
    {
        abort_unless($this->edited['status'] && isset($this->edited['old_app']), 403);
        $this->authorize('update', $this->edited['old_app']);
        $this->form['customStartTime'] = $from;
        $this->form['customEndTime'] = $until;

        $validated = $this->validate([
            'form.customStartTime' => ['required', 'date_format:H:i'],
            'form.customEndTime' => ['required', 'date_format:H:i', 'after:form.customStartTime'],
        ], [
            'form.customStartTime.required' => 'ساعت شروع را وارد کنید.',
            'form.customStartTime.date_format' => 'ساعت شروع معتبر نیست.',
            'form.customEndTime.required' => 'ساعت پایان را وارد کنید.',
            'form.customEndTime.date_format' => 'ساعت پایان معتبر نیست.',
            'form.customEndTime.after' => 'ساعت پایان باید بعد از ساعت شروع باشد.',
        ]);

        return $this->changeAppointmentDate(
            $validated['form']['customStartTime'] . ':00',
            $validated['form']['customEndTime'] . ':00',
        );
    }

    public function changeAppointmentDate($from, $until)
    {
        $fromArray = explode(':', $from);
        // Update the date
        $updateData = [
            'date_visit' => $this->fetchData['selectedDate']->setTime($fromArray[0], $fromArray[1], $fromArray[2])->todatetimestring(),
            'start_time' => $from,
            'end_time' => $until,
            'status' => AppointmentUserStatusEnum::STATUS_SUCCESSFUL,
        ];
        // Check if the type needs to be updated
        if ($this->edited['old_app']->type == AppointmentUserTypeEnum::BETWEEN_PATIENTS) {
            $updateData['type'] = AppointmentUserTypeEnum::MAIN__APPOINTMENT;
        }

        // Update the appointment
        $this->edited['old_app']->update($updateData);
        $smsTemplate = setting(SettingKeyEnum::SMS_APPOINTMENT_TIME_UPDATE);
        if (isset($smsTemplate)) {
            $this->edited['old_app']->notify(new AppointmentSmsNotification($smsTemplate));
        }
        $parameters = [
            'serviceId' => $this->fetchData['service']->id,
            'placeId' => $this->fetchData['place'],
            'appId' =>  $this->fetchData['appId'],
            'date' => verta($this->fetchData['selectedDate'])->format('Y-m-d')
        ];
        if (isset($this->edited['old_app']->details[AppointmentUser::DETAIL_SEGMENTS])) {
            $segmentsIds =  implode(',', array_column($this->edited['old_app']->details[AppointmentUser::DETAIL_SEGMENTS], 'id'));
            $parameters['segmentItemId'] = $segmentsIds;
        }
        return redirect()->route(
            'admin.appointment.add.specificday',
            $parameters
        )->with('success', 'نوبت با موفقیت تغییر کرد');
    }
    public function mount()
    {
        $app = AppointmentSetting::find(request()->route('appId'));
        $this->fetchData['service'] = Service::find(request()->route('serviceId'));
        $place = request()->route('placeId');
        $this->fetchData['place'] = (int) ($place instanceof Place ? $place->getKey() : $place);
        $segmentItemId   =  request()->get('segmentItemId', null);
        $this->fetchData['doc'] = $app->user;
        $this->fetchData['appId'] = $app->id;
        $this->fetchData['appointmentSetting'] = $app;

        // fill the app till cache created
        if (request()->has('storedApp')) {
            $apid = request()->get('storedApp', null);
            if (! is_null($apid)) {
                $this->fetchData['reserve_app_till_cache_create'] = AppointmentUser::find($apid);
            }
        }
        if (!empty(request()->route('date'))) {
            $this->fetchData['selectedDate']  = Verta::parse(request()->route('date'))->toCarbon();
        } else {
            return redirect()->back()->with('error', 'لطفا مجدد تاریخ را انتخاب کنید');
        }
        $this->fetchData['segment'] = null;
        if ($app->segments()->exists()) {
            if ($segmentItemId != null) {
                $this->fetchData['segment']  = $segmentItemId;
                $segmentItemId = explode(',', $segmentItemId);
                $segments =  $app->segments->first()->items->whereIn('id', $segmentItemId);
                if (count($segments) > 1) {
                    $this->fetchData['segment_time'] = 0;
                    foreach ($segments as $eachSegTime) {
                        $this->fetchData['segment_time'] += $eachSegTime->time;
                    }
                } else {
                    $this->fetchData['segment_time'] = $segments->first()->time;
                }
            } else {
                return redirect()->route('admin.appointment_user.addApp')->with('error', 'زیر بخش انتخاب  نشده است');
            }
        }
        if ((request()->has('time'))) {
            $this->fetchData['time'] =  Carbon::createFromTimestamp(request()->get('time'))->toTimeString();
            $this->lunchAppModal();
            //lunch modal
        } else {
            $this->fetchData['time'] = null;
        }
        $this->RecreatelistOfAppointment();
        // if user want to change the date of specific apppointment
        if (request()->has('tracking_code')) {
            $this->edited['status'] = true;
            $this->edited['old_app'] = AppointmentUser::firstWhere('tracking_code', request()->get('tracking_code'));
        }

        if (request()->has('serviceId')) {
            $this->fetchData['service'] = Service::find(request()->get('serviceId'));
        }
        if (User::doctors()->count() >  1 || Service::count() > 1) {
            $this->fetchData['showChangeServiceBtn'] = true;
        } else {
            $this->fetchData['showChangeServiceBtn'] = false;
        }
        $this->fetchData['secretary_send_payment_link'] = filter_var(setting(\Modules\Setting\Enum\SettingKeyEnum::SECREYERY_SEND_LINK_FOR_APPOINTMENT), FILTER_VALIDATE_BOOL);
    }
    public function render()
    {

        return view('appointmentuser::livewire.admin.add-appointment.specific-day-available-appointment');
    }
}
