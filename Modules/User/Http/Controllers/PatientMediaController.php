<?php

namespace Modules\User\Http\Controllers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Modules\User\Entities\User;

class PatientMediaController
{
    public function __invoke(User $user, int $media)
    {
        Gate::authorize('user.documentte');
        $image = $user->media()->where('collection', 'patient_images')->findOrFail($media);
        abort_unless(Storage::disk($image->disk)->exists($image->path), 404);

        return Storage::disk($image->disk)->response($image->path, null, [
            'Content-Type' => $image->mime_type,
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
