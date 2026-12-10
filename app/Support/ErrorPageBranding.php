<?php

namespace App\Support;

use Modules\Setting\Enum\SettingKeyEnum;

class ErrorPageBranding
{
    public static function resolve(): array
    {
        // Error pages must still render when the settings database is unavailable.
        $name = config('app.name') ?: 'مجموعه';
        $logo = asset('images/error-brand-logo.webp');
        try {
            $name = setting(SettingKeyEnum::SITE_TITLE) ?: $name;
            $path = setting(SettingKeyEnum::NEW_TPL_CLINIC_LOGO) ?: setting(SettingKeyEnum::SITE_LOGO_URL);
            if ($path && is_file(public_path('storage/'.$path))) {
                $logo = assetStorage($path);
            }
        } catch (\Throwable) {
            // Keep the text brand when resolving tenant settings fails.
        }

        return ['name' => $name, 'logo' => $logo];
    }
}
