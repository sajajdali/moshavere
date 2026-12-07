<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Modules\AppointmentUser\app\Models\AppointmentUser;
use Modules\User\Entities\User;

class Media extends Model
{
    protected $guarded = ['id'];

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function users(): MorphToMany
    {
        return $this->morphedByMany(User::class, 'mediable')->withTimestamps();
    }

    public function appointments(): MorphToMany
    {
        return $this->morphedByMany(AppointmentUser::class, 'mediable')->withTimestamps();
    }
}
