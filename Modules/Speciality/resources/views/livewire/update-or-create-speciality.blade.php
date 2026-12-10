<div>
    <div class="page-header">
        <div>
            <h1 class="page-title">افزودن تخصص</h1>
        </div>
        <div class="ms-auto pageheader-btn">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">افزودن تخصص</li>
                <li class="breadcrumb-item active" aria-current="page"><a href="javascript:void(0);">تخصص ها</a></li>
            </ol>
        </div>
    </div>
    @if (isset($message))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <span class="alert-inner--text">{{ $message }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">×</span>
            </button>
        </div>
    @endif
    <div class="row row-sm">
        <div class="card box-shadow-0">
            <div class="card-header border-bottom">
                <h3 class="card-title">افزودن تخصص جدید</h3>
                @if (isset($speciality) && $speciality->exists)
                    <a href="{{ url($speciality->pagePath()) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary ms-auto">مشاهده صفحه تخصص</a>
                @endif
            </div>
            <div class="card-body">
                <p class="text-muted">برای اضافه کردن تخصص، نام تخصص را وارد کرده و روی گزینه ی ذخیره کلیک کنید..</p>
                <form wire:submit='createSpeciality' class="form-horizontal">
                    <div class="row mt-5 mb-3">
                        <label for="specialityName" class="col-md-3 form-label">نام تخصص:</label>
                        <div class="col-md-9">
                            <input class="form-control mb-1  @error('specialityTitle') is-invalid @enderror"
                                id="specialityName" wire:model='specialityTitle' placeholder="نام تخصص را وارد کنید"
                                type="text">
                            @error('specialityTitle')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="row mt-4 mb-3">
                        <label for="specialityDescription" class="col-md-3 form-label">توضیحات صفحه تخصص:</label>
                        <div class="col-md-9">
                            <div wire:ignore>
                                <div id="specialityDescription" class="speciality-description-editor"></div>
                                <p id="specialityEditorMessage" class="text-muted mt-2" role="status" aria-live="polite"></p>
                            </div>
                            <p class="text-muted">برای درج تصویر در میان متن، روی آیکون تصویر کلیک کنید. فرمت JPG، PNG یا WebP تا حجم ۴ مگابایت.</p>
                            @error('description') <span class="text-danger">{{ $message }}</span> @enderror
                            @error('descriptionImageUpload') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="row mt-4 mb-3">
                        <label for="specialityCover" class="col-md-3 form-label">تصویر اصلی تخصص:</label>
                        <div class="col-md-9">
                            <input id="specialityCover" type="file" wire:model="coverUpload" accept="image/jpeg,image/png,image/webp" class="form-control">
                            @error('coverUpload') <span class="text-danger">{{ $message }}</span> @enderror
                            @if ($coverImage)
                                <img src="{{ assetStorage($coverImage) }}" alt="تصویر تخصص" class="img-thumbnail mt-2" style="max-height:160px">
                                <button type="button" wire:click="removeCover" class="btn btn-sm btn-outline-danger">حذف تصویر</button>
                            @endif
                        </div>
                    </div>
                    <div class="row mt-4 mb-3">
                        <label for="specialityGallery" class="col-md-3 form-label">گالری تصاویر:</label>
                        <div class="col-md-9">
                            <input id="specialityGallery" type="file" wire:model="galleryUploads" multiple accept="image/jpeg,image/png,image/webp" class="form-control">
                            <p class="text-muted">حداکثر ۱۲ تصویر؛ فرمت JPG، PNG یا WebP و حداکثر حجم هر تصویر ۴ مگابایت.</p>
                            @error('galleryUploads') <span class="text-danger">{{ $message }}</span> @enderror
                            @error('galleryUploads.*') <span class="text-danger">{{ $message }}</span> @enderror
                            <div class="d-flex flex-wrap gap-2 mt-2">
                                @foreach ($gallery as $index => $image)
                                    <div wire:key="speciality-image-{{ md5($image) }}">
                                        <img src="{{ assetStorage($image) }}" alt="تصویر گالری تخصص" class="img-thumbnail" style="height:100px">
                                        <button type="button" wire:click="removeGalleryImage({{ $index }})" class="btn btn-sm btn-outline-danger">حذف</button>
                                    </div>
                                @endforeach
                            </div>
                            <span wire:loading wire:target="coverUpload,galleryUploads">در حال بارگذاری تصاویر…</span>
                        </div>
                    </div>
                    <div class="row mt-4 mb-3">
                        <label for="priority" class="col-md-3 form-label">ترتیب نمایش:</label>
                        <div class="col-md-9">
                            <input class="form-control mb-1  @error('priority') is-invalid @enderror" id="priority"
                                wire:model='priority' type="number">
                            @error('priority')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                            <p class="text-muted">تخصص ها به ترتب شماره گذاری نمایش داده میشوند.</p>
                        </div>
                    </div>
                    <details class="speciality-seo-settings border p-3 mt-4" x-data
                        @if ($errors->hasAny(['slug', 'seo.*', 'seoImageUpload'])) open @endif>
                        <summary class="fs-5">تنظیمات سئو و اشتراک‌گذاری</summary>
                        <div class="mt-3">
                        <p class="text-muted">تکمیل این فیلدها اختیاری است؛ در صورت خالی بودن، از نام، توضیحات و تصویر اصلی تخصص استفاده می‌شود.</p>
                        <div class="mb-3">
                            <label for="specialitySlug" class="form-label">نامک آدرس صفحه</label>
                            <input id="specialitySlug" wire:model="slug" class="form-control" maxlength="180" placeholder="رشد-و-توسعه-فردی">
                            <small class="text-muted">حروف فارسی یا انگلیسی و عدد مجازند؛ به‌جای فاصله خط تیره بگذارید. لینک‌های قبلی به آدرس جدید هدایت می‌شوند.</small>
                            @error('slug') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="seoTitle" class="form-label">عنوان سئو</label>
                            <input id="seoTitle" wire:model="seo.title" class="form-control" maxlength="255" x-on:input="$refs.titleCount.textContent = $el.value.length">
                            <small class="text-muted"><span x-ref="titleCount">{{ mb_strlen($seo['title'] ?? '') }}</span> نویسه؛ پیشنهاد نگارشی: حدود ۵۰ تا ۶۰ نویسه و عنوان مشخص برای همین تخصص.</small>
                            @error('seo.title') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="seoDescription" class="form-label">توضیحات متا</label>
                            <textarea id="seoDescription" wire:model="seo.description" class="form-control" rows="3" maxlength="500" x-on:input="$refs.descriptionCount.textContent = $el.value.length"></textarea>
                            <small class="text-muted"><span x-ref="descriptionCount">{{ mb_strlen($seo['description'] ?? '') }}</span> نویسه؛ پیشنهاد نگارشی: حدود ۱۴۰ تا ۱۶۰ نویسه. خلاصه‌ای دقیق از تخصص و خدمات بنویسید؛ نمایش نهایی در گوگل ممکن است متفاوت باشد.</small>
                            @error('seo.description') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="seoImageAlt" class="form-label">متن جایگزین تصویر اصلی و تصویر اشتراک‌گذاری</label>
                            <input id="seoImageAlt" wire:model="seo.image_alt" class="form-control" maxlength="255" placeholder="توصیف کوتاه محتوای تصویر">
                            @error('seo.image_alt') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="seoOgTitle" class="form-label">عنوان هنگام اشتراک‌گذاری</label>
                            <input id="seoOgTitle" wire:model="seo.og_title" class="form-control" maxlength="255">
                            @error('seo.og_title') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="seoOgDescription" class="form-label">توضیحات هنگام اشتراک‌گذاری</label>
                            <textarea id="seoOgDescription" wire:model="seo.og_description" class="form-control" rows="2" maxlength="500"></textarea>
                            @error('seo.og_description') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="seoImageUpload" class="form-label">تصویر اشتراک‌گذاری</label>
                            <input id="seoImageUpload" type="file" wire:model="seoImageUpload" accept="image/jpeg,image/png,image/webp" class="form-control">
                            <small class="text-muted">تصویر افقی با ابعاد پیشنهادی ۱۲۰۰ × ۶۳۰ پیکسل، حداکثر ۴ مگابایت. در صورت خالی بودن از تصویر اصلی استفاده می‌شود.</small>
                            @error('seoImageUpload') <div class="text-danger">{{ $message }}</div> @enderror
                            @if ($seoImage)
                                <div class="mt-2">
                                    <img src="{{ assetStorage($seoImage) }}" alt="تصویر اشتراک‌گذاری" class="img-thumbnail" style="max-height:140px">
                                    <button type="button" wire:click="removeSeoImage" class="btn btn-sm btn-outline-danger">حذف</button>
                                </div>
                            @endif
                            <span wire:loading wire:target="seoImageUpload">در حال بارگذاری…</span>
                        </div>
                        <details class="mt-3" @if ($errors->has('seo.canonical')) open @endif>
                            <summary>تنظیمات پیشرفته سئو</summary>
                            <div class="mt-3">
                                <label for="seoCanonical" class="form-label">آدرس اصلی (Canonical)</label>
                                <input id="seoCanonical" wire:model="seo.canonical" type="url" dir="ltr" class="form-control" maxlength="2048" placeholder="https://example.com/speciality/…">
                                <small class="text-muted">معمولاً خالی بگذارید تا آدرس همین صفحه ثبت شود. فقط اگر محتوای اصلی در آدرس دیگری است آن را تغییر دهید.</small>
                                @error('seo.canonical') <div class="text-danger">{{ $message }}</div> @enderror
                            </div>
                            <label class="d-block mt-3">
                                <input type="checkbox" wire:model="seo.noindex"> درخواست عدم نمایش این صفحه در نتایج جست‌وجو (noindex)
                            </label>
                            @error('seo.noindex') <div class="text-danger">{{ $message }}</div> @enderror
                        </details>
                        </div>
                    </details>
                    <div class="form-group mt-5">
                        <div class="checkbox">
                            <div class="custom-checkbox custom-control">
                                <input type="checkbox" wire:model='status' data-checkboxes="mygroup"
                                    class="custom-control-input" checked id="checkbox">
                                <label for="checkbox" class="custom-control-label">فعال</label>
                            </div>
                        </div>
                    </div>
                    @if (!empty($doctors))
                        <div class="row mt-5">
                            <h4>اختصاص این تخصص به پزشکان</h4>
                            <hr style="opacity: 0.9">
                            <div class="row">
                                <h5>لیست پزشکان</h5>
                                <p class="text-muted my-1">لطفا پزشکانی که مایل هستید این تخصص را داشته باشند انتخاب
                                    کنید</p>
                                @foreach ($doctors as $key => $doctorList)
                                    <div class="col-md-6">
                                        <div class="form-group mt-2">
                                            <div class="checkbox">
                                                <div class="custom-checkbox custom-control">
                                                    <input type="checkbox" wire:model='doctor.{{ $doctorList->id }}'
                                                        @if (array_key_exists($doctorList->id, $doctor) && $doctor[$doctorList->id] == 'true') checked @endif
                                                        data-checkboxes="mygroup" class="custom-control-input"
                                                        id="checkbox-{{ $key }}">
                                                    <label for="checkbox-{{ $key }}"
                                                        class="custom-control-label">{{ $doctorList->full_name }}</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        @else
                        
                    @endif
                    <div class="row">
                        <div class="form-group mt-3  d-flex justify-content-end">
                            <div>
                                <button type="submit" class="btn btn-success" wire:loading.attr="disabled">
                                    <span wire:loading.remove>ذخیره</span>
                                    <div wire:loading class="spinner-border spinner-border-sm text-light"
                                        role="status">
                                    </div>
                                </button>
                                <a type="button" href="{{ route('admin.speciality.index') }}"
                                    class="btn btn-secondary">بازگشت</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/quill/1.3.6/quill.snow.min.css">
    <style>
        .speciality-seo-settings { border-radius: 8px; }
        .speciality-seo-settings > summary { cursor: pointer; }
        .speciality-description-editor { min-height: 320px; background: white; }
        .speciality-description-editor .ql-editor { min-height: 320px; direction: rtl; text-align: right; font-size: 14px; line-height: 2; }
        .speciality-description-editor .ql-editor img { max-width: 100%; height: auto; }
        .ql-toolbar.ql-snow { direction: ltr; }
    </style>
@endpush
@push('scripts')
    <script src="{{ admin_asset('plugins/quill/quill.min.js') }}"></script>
    <script>
        $(document).ready(function () {
            const container = document.getElementById('specialityDescription');
            if (!container || container.classList.contains('ql-container')) return;
            const component = @this;
            const message = document.getElementById('specialityEditorMessage');
            const form = container.closest('form');
            let uploading = false;
            const editor = new Quill(container, {
                theme: 'snow',
                placeholder: 'توضیحات تخصص را بنویسید…',
                modules: { toolbar: [
                    [{ header: [2, 3, 4, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ list: 'ordered' }, { list: 'bullet' }],
                    ['blockquote', 'link', 'image'],
                    [{ align: [] }],
                    ['clean'],
                ] },
            });
            editor.clipboard.dangerouslyPasteHTML(@json(isset($speciality) ? $speciality->descriptionHtml() : ''), 'silent');
            editor.on('text-change', () => {
                const hasContent = editor.getText().trim() || editor.root.querySelector('img');
                component.set('description', hasContent ? editor.root.innerHTML : '', false);
            });
            // Images are uploaded as files, keeping base64 data out of the description.
            async function insertImage(file) {
                if (uploading || !file) return;
                if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > 4 * 1024 * 1024) {
                    message.textContent = 'تصویر باید JPG، PNG یا WebP و حداکثر ۴ مگابایت باشد.';
                    return;
                }
                const range = editor.getSelection(true);
                uploading = true;
                form.querySelector('button[type="submit"]').disabled = true;
                message.textContent = 'در حال بارگذاری تصویر…';
                try {
                    await new Promise((resolve, reject) => component.upload('descriptionImageUpload', file, resolve, reject));
                    const url = await component.call('storeDescriptionImage');
                    if (!url) throw new Error('Image upload failed');
                    const index = Math.min(range?.index ?? editor.getLength() - 1, editor.getLength() - 1);
                    editor.insertEmbed(index, 'image', url, 'user');
                    editor.setSelection(index + 1, 0, 'silent');
                    message.textContent = 'تصویر درج شد. برای ثبت تغییرات، ذخیره را بزنید.';
                } catch (error) {
                    message.textContent = 'بارگذاری تصویر انجام نشد. دوباره تلاش کنید.';
                } finally {
                    uploading = false;
                    form.querySelector('button[type="submit"]').disabled = false;
                }
            }
            editor.getModule('toolbar').addHandler('image', () => {
                const input = document.createElement('input');
                input.type = 'file';
                input.accept = 'image/jpeg,image/png,image/webp';
                input.onchange = () => insertImage(input.files[0]);
                input.click();
            });
            editor.root.addEventListener('paste', (event) => {
                const file = Array.from(event.clipboardData?.files ?? []).find((item) => item.type.startsWith('image/'));
                if (!file) return;
                event.preventDefault();
                event.stopImmediatePropagation();
                insertImage(file);
            }, true);
            form.addEventListener('submit', (event) => {
                if (!uploading) return;
                event.preventDefault();
                event.stopImmediatePropagation();
            }, true);
        });
    </script>
@endpush
