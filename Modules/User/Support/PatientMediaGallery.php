<?php

namespace Modules\User\Support;

use App\Models\Media;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Modules\AppointmentUser\app\Models\AppointmentUser;
use Modules\User\Entities\User;

class PatientMediaGallery
{
    public static function paginate(User $patient): LengthAwarePaginator
    {
        // Keep appointment images together while preserving bounded image pagination.
        $appointmentGroup = DB::table('mediables as appointment_media')
            ->select('appointment_media.mediable_id')
            ->whereColumn('appointment_media.media_id', 'media.id')
            ->where('appointment_media.mediable_type', (new AppointmentUser)->getMorphClass())
            ->orderByDesc('appointment_media.mediable_id')->limit(1);

        return $patient->media()->where('collection', 'patient_images')
            ->select('media.*')->selectSub($appointmentGroup, 'appointment_group_id')
            ->with(['uploader', 'appointments' => fn ($query) => $query->withTrashed()->with('service')])
            ->orderByDesc('appointment_group_id')->orderByDesc('media.id')
            ->paginate(12, ['media.*'], 'media_page');
    }

    public static function groups(Collection $images): Collection
    {
        return $images->flatMap(function (Media $image) {
            $appointments = $image->appointments->isEmpty() ? collect([null]) : $image->appointments;

            return $appointments->map(fn ($appointment) => [
                'key' => $appointment ? 'appointment-'.$appointment->id : 'general',
                'appointment' => $appointment,
                'image' => $image,
            ]);
        })->groupBy('key')->map(fn (Collection $items) => [
            'appointment' => $items->first()['appointment'],
            'images' => $items->pluck('image'),
        ]);
    }
}
