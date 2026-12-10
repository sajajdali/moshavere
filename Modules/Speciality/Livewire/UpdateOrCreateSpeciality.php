<?php

namespace Modules\Speciality\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Locked;
use Modules\User\Entities\User;
use Spatie\Permission\Models\Role;
use Modules\Speciality\app\Models\Speciality;
use Modules\Speciality\app\Models\SpecialityUser;
use Modules\Speciality\Enum\SpecialityStatusEnum;

class UpdateOrCreateSpeciality extends Component
{
    use WithFileUploads;

    public $description;
    public ?string $slug = null;
    public array $seo = [];
    public $seoImageUpload;
    #[Locked]
    public ?string $seoImage = null;

    public function removeSeoImage(): void
    {
        $this->seoImage = null;
        $this->seoImageUpload = null;
    }
    public $coverUpload;
    public $descriptionImageUpload;

    public function storeDescriptionImage(): string
    {
        $this->authorize(isset($this->speciality) ? 'update' : 'create', $this->speciality ?? Speciality::class);
        $this->validate(['descriptionImageUpload' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096']);
        $path = $this->descriptionImageUpload->store(tenant('id').'/specialities/content', 'tenant');
        $this->descriptionImageUpload = null;
        return assetStorage($path);
    }
    public array $galleryUploads = [];
    #[Locked]
    public ?string $coverImage = null;
    #[Locked]
    public array $gallery = [];

    public function removeCover(): void
    {
        $this->coverImage = null;
        $this->coverUpload = null;
    }

    public function removeGalleryImage(int $index): void
    {
        unset($this->gallery[$index]);
        $this->gallery = array_values($this->gallery);
    }

    public $specialityTitle;
    public $priority;
    public $status = true;
    public $message;
    public $doctors;
    public array $doctor = [];

    #[Locked]
    public Speciality $speciality;

    public function rules(): array
    {
        return [
            'specialityTitle' => 'required|string|max:255',
            'priority' => 'required|integer',
            'description' => 'nullable|string|max:50000',
            'slug' => ['nullable', 'string', 'max:180', 'regex:/^[\pL\pN]+(?:-[\pL\pN]+)*$/u', \Illuminate\Validation\Rule::unique('specialities', 'slug')->ignore($this->speciality->id ?? null)],
            'seo.title' => 'nullable|string|max:255',
            'seo.description' => 'nullable|string|max:500',
            'seo.canonical' => 'nullable|url:http,https|max:2048',
            'seo.noindex' => 'nullable|boolean',
            'seo.og_title' => 'nullable|string|max:255',
            'seo.og_description' => 'nullable|string|max:500',
            'seo.image_alt' => 'nullable|string|max:255',
            'seoImageUpload' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'coverUpload' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'galleryUploads' => 'array|max:12',
            'galleryUploads.*' => 'image|mimes:jpg,jpeg,png,webp|max:4096',
        ];
    }

    public function createSpeciality()
    {
        $this->authorize(isset($this->speciality) ? 'update' : 'create', $this->speciality ?? Speciality::class);
        $this->validate();
        $this->description = Speciality::sanitizeDescription($this->description);
        if (count($this->gallery) + count($this->galleryUploads) > 12) {
            $this->addError('galleryUploads', 'حداکثر ۱۲ تصویر برای گالری قابل ذخیره است.');
            return;
        }
        $directory = tenant('id').'/specialities';
        if ($this->seoImageUpload) {
            $this->seoImage = $this->seoImageUpload->store($directory.'/seo', 'tenant');
        }
        $seo = collect($this->seo)->only(['title', 'description', 'canonical', 'noindex', 'og_title', 'og_description', 'image_alt'])
            ->map(fn ($value, $key) => $key === 'noindex' ? (bool) $value : (trim(strip_tags((string) $value)) ?: null))->all();
        $seo['image'] = $this->seoImage;
        if ($this->coverUpload) {
            $this->coverImage = $this->coverUpload->store($directory, 'tenant');
        }
        foreach ($this->galleryUploads as $image) {
            $this->gallery[] = $image->store($directory, 'tenant');
        }
        if ($this->status) {
            $status =   SpecialityStatusEnum::ACTIVE;
        } else {
            $status =   SpecialityStatusEnum::DEACTIVE;
        }
        if (isset($this->speciality)) {
            $this->speciality->update([
                'title' => $this->specialityTitle,
                'active' => $status,
                'priority' => $this->priority,
                'description' => $this->description,
                'cover_image' => $this->coverImage,
                'gallery' => $this->gallery,
                'slug' => $this->slug ?: null,
                'seo' => $seo,
            ]);
            $this->message = 'تخصص با موفقیت ویرایش شد';
        } else {
            $this->speciality = Speciality::create([
                'title' => $this->specialityTitle,
                'active' => $status,
                'priority' => $this->priority,
                'description' => $this->description,
                'cover_image' => $this->coverImage,
                'gallery' => $this->gallery,
                'slug' => $this->slug ?: null,
                'seo' => $seo,
            ]);
            $this->message = 'تخصص با موفقیت اضافه شد';
        }
        if (isset($this->doctor)) {
            $syncArr = [];
            foreach ($this->doctor as $userId => $value) {
                //check if check box checked
                if ($value) {
                    $syncArr[] = $userId;
                }
            }
            $this->speciality->user()->sync($syncArr);
        }
        $this->doctor = [];
        $this->specialityTitle = null;
        $this->priority + 1;
        return redirect(route('admin.speciality.index'))->with('success', 'تغییرات با موفقیت ذخیره شد');
    }

    public function mount()
    {
        $this->priority =  Speciality::maxOrder();
        $seciality = request()->route('speciality');
        if ($seciality instanceof Speciality) {
            $this->speciality = $seciality;
            $this->specialityTitle  = $this->speciality->title;
            $this->description = $this->speciality->description;
            $this->slug = $this->speciality->slug;
            $this->seo = collect($this->speciality->seo ?? [])->except('image')->all();
            $this->seoImage = $this->speciality->seo['image'] ?? null;
            $this->coverImage = $this->speciality->cover_image;
            $this->gallery = $this->speciality->gallery ?? [];
            $this->priority  = $this->speciality->priority;
            $this->status = $this->speciality->active === SpecialityStatusEnum::ACTIVE;
            $doctorThatHasThisSpeciality = $seciality->user()->get();
            if ($doctorThatHasThisSpeciality->isNotEmpty()) {
                foreach ($doctorThatHasThisSpeciality as $value) {
                    $this->doctor[$value->id] = 'true';
                }
            }
        } else {
            $this->status = false;
        }
        $this->doctors = User::doctors();
    }
    public function render()
    {

        return view('speciality::livewire.update-or-create-speciality');
    }
}
