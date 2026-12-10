<?php

namespace Modules\Front\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\Api\Http\Controllers\Tenant\TenantAppController;
use Modules\Speciality\app\Models\Speciality;
use Modules\Speciality\Enum\SpecialityStatusEnum;

/**
 * صفحه پایه اپ جدید (React).
 * تمام مسیرهای سمت کاربر به این صفحه می رسند و مسیریابی در سمت مرورگر انجام می شود.
 */
class NewAppController extends Controller
{
    public function __invoke(TenantAppController $api)
    {
        if (request()->routeIs('front.aboutUs')) {
            abort_unless(\Modules\Setting\Entities\Setting::publicPageEnabled('about'), 404);
        }
        if (request()->routeIs('front.contactUs')) {
            abort_unless(\Modules\Setting\Entities\Setting::publicPageEnabled('contact'), 404);
        }
        $seo = null;
        if (request()->routeIs('front.specialities.show')) {
            $speciality = request()->route('speciality');
            if (! $speciality instanceof Speciality) {
                $speciality = Speciality::findOrFail($speciality);
            }
            abort_unless($speciality->active === SpecialityStatusEnum::ACTIVE, 404);
            if ((string) request()->route('slug') !== (string) $speciality->slug) {
                return redirect(url($speciality->pagePath()), 301);
            }
            $seo = $speciality->pageSeo();
        }
        // همان داده ای که endpoint بوت استرپ می دهد، تا اپ بدون درخواست اضافه بالا بیاید
        $bootstrap = $api->bootstrap()->getData(true);

        return view('front::newapp.shell', ['bootstrap' => $bootstrap, 'seo' => $seo]);
    }
}
