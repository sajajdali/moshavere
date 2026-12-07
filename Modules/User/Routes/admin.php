<?php


//user routes
Route::get('user', \Modules\User\Livewire\Admin\User\UserList::class)->name('user.index')->can('viewAny', \Modules\User\Entities\User::class);
Route::get('user/doctors', \Modules\User\Livewire\Admin\User\DoctorList::class)->name('user.doctors')->can('viewAny', \Modules\User\Entities\User::class);
Route::get('doctor-service-management', \Modules\User\Livewire\Admin\User\DoctorServiceManagement::class)->name('doctor-service-management')->can('viewAny', \Modules\User\Entities\User::class);
Route::get('user/create', \Modules\User\Livewire\Admin\User\UserCreateOrUpdate::class)->name('user.create')->can('create', \Modules\User\Entities\User::class);
Route::get('user/import-patients', \Modules\User\Livewire\Admin\User\ImportPatients::class)->name('user.import-patients')->can('create', \Modules\User\Entities\User::class);
Route::get('user/add-patient',\Modules\User\Livewire\Admin\User\AddPatient::class)->name('user.add-patient')->can('create', \Modules\User\Entities\User::class);
Route::get('user/report/{user}', \Modules\User\Livewire\Admin\User\UserActivityReport::class)
    ->name('user.report')
    ->can('viewReport', 'user');
Route::get('user/edit/{user}', \Modules\User\Livewire\Admin\User\UserCreateOrUpdate::class)->name('user.edit');//access should check in liviwire component edit part
Route::get('user/documents/{user}', \Modules\User\Livewire\Admin\User\UserDocument\Index::class)
    ->name('user.document')
    ->can('user.documentte');
// doctor profile info
Route::get('user/documents/{user}/media/{media}', \Modules\User\Http\Controllers\PatientMediaController::class)
    ->name('user.media.show')->can('user.documentte');

Route::get('user/doctor/info/{user}', \Modules\User\Livewire\Admin\User\DoctorInfo\UpdateOrCreate::class)->name('doctor.info')->can('viewAny', \Modules\User\Entities\User::class);
Route::get('user/doctor/gallery/{user}', \Modules\User\Livewire\Admin\User\DoctorGallery\UpdateOrCreate::class)->name('doctor.gallery')->can('viewAny', \Modules\User\Entities\User::class);

//oprator routes
Route::get('user/oprator/timesetting/{user}', Modules\User\Livewire\Admin\User\Oprator\OpratorTimeSetting::class)->name('oprator.timesetting')->can('viewAny', \Modules\User\Entities\User::class);


//role routes
Route::get('role', \Modules\User\Livewire\Admin\Role\RoleList::class)->name('role.index')->can('viewAny', \Spatie\Permission\Models\Role::class);
Route::get('role/create', \Modules\User\Livewire\Admin\Role\RoleCreateOrUpdate::class)->name('role.create')->can('create', \Spatie\Permission\Models\Role::class);
Route::get('role/edit/{role}', \Modules\User\Livewire\Admin\Role\RoleCreateOrUpdate::class)->name('role.edit');//access should check in liviwire component edit part
