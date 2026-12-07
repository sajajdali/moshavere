(function (root) {
    const megabyte = 1024 * 1024;
    const acceptedTypes = ['image/jpeg', 'image/png', 'image/webp'];

    root.patientMediaUpload = function () {
        return {
            preparing: false,
            uploading: false,
            saving: false,
            ready: false,
            progress: 0,
            preparedCount: 0,
            totalFiles: 0,
            error: '',
            previews: [],

            get busy() {
                return this.preparing || this.uploading || this.saving;
            },

            formatSize(bytes) {
                return bytes >= megabyte
                    ? (bytes / megabyte).toFixed(2) + ' MB'
                    : Math.ceil(bytes / 1024) + ' KB';
            },

            releasePreviews() {
                this.previews.forEach((preview) => URL.revokeObjectURL(preview.url));
                this.previews = [];
            },

            clearSelection() {
                this.releasePreviews();
                this.ready = false;
                this.progress = 0;
                this.error = '';
                this.$refs.filesInput.value = '';
            },

            compressImage(file) {
                if (file.size <= megabyte) return Promise.resolve(file);
                if (typeof root.Compressor !== 'function') {
                    return Promise.reject(new Error('ابزار فشرده‌سازی بارگذاری نشده است؛ صفحه را تازه‌سازی کنید.'));
                }

                return new Promise((resolve, reject) => {
                    new root.Compressor(file, {
                        quality: 0.85,
                        maxWidth: 4096,
                        maxHeight: 4096,
                        checkOrientation: file.size <= 10 * megabyte,
                        mimeType: file.type === 'image/png' ? 'image/webp' : file.type,
                        success(result) {
                            // Never replace an image with a larger compressed output.
                            if (result.size >= file.size) return resolve(file);
                            const extension = { 'image/jpeg': 'jpg', 'image/png': 'png', 'image/webp': 'webp' }[result.type];
                            const name = file.type === result.type ? file.name : file.name.replace(/\.[^.]+$/, '') + '.' + extension;
                            resolve(new File([result], name, { type: result.type, lastModified: file.lastModified }));
                        },
                        error() {
                            reject(new Error('فشرده‌سازی تصویر «' + file.name + '» انجام نشد؛ فایل دیگری انتخاب کنید.'));
                        },
                    });
                });
            },

            async selectFiles(event) {
                if (this.busy) return;
                const files = Array.from(event.target.files || []);
                this.releasePreviews();
                this.ready = false;
                this.error = '';
                this.progress = 0;
                this.preparedCount = 0;
                this.totalFiles = files.length;
                this.$wire.$set('images', [], false);

                if (!files.length) return;
                if (files.length > 10) {
                    this.error = 'در هر بار حداکثر ۱۰ تصویر انتخاب کنید.';
                    this.$refs.filesInput.value = '';
                    return;
                }
                if (files.some((file) => !acceptedTypes.includes(file.type))) {
                    this.error = 'فقط تصاویر JPG، PNG و WebP قابل بارگذاری هستند.';
                    this.$refs.filesInput.value = '';
                    return;
                }

                this.preparing = true;
                try {
                    const processed = [];
                    // Process sequentially to limit memory use with large photos.
                    for (const original of files) {
                        const image = await this.compressImage(original);
                        if (image.size > 10 * megabyte) {
                            throw new Error('حجم تصویر «' + image.name + '» پس از فشرده‌سازی بیشتر از ۱۰ مگابایت است.');
                        }
                        processed.push(image);
                        this.previews.push({
                            name: image.name,
                            url: URL.createObjectURL(image),
                            size: image.size,
                            originalSize: original.size,
                        });
                        this.preparedCount++;
                    }

                    this.preparing = false;
                    this.uploading = true;
                    await new Promise((resolve, reject) => {
                        this.$wire.$uploadMultiple('images', processed, resolve,
                            () => reject(new Error('آپلود تصاویر انجام نشد؛ دوباره فایل‌ها را انتخاب کنید.')),
                            (event) => { this.progress = Math.max(0, Math.min(100, Math.round(event.detail.progress))); },
                            () => reject(new Error('آپلود تصاویر لغو شد.')));
                    });
                    this.progress = 100;
                    this.ready = true;
                } catch (error) {
                    this.error = error.message || 'آماده‌سازی تصاویر انجام نشد؛ دوباره تلاش کنید.';
                } finally {
                    this.preparing = false;
                    this.uploading = false;
                    if (!this.ready) this.$refs.filesInput.value = '';
                }
            },

            async saveImages() {
                if (this.busy || !this.ready) return;
                this.saving = true;
                this.error = '';
                try {
                    await this.$wire.uploadImages();
                    // Only the server's success event clears previews, so validation errors keep them.
                } catch (error) {
                    this.error = 'ذخیره تصاویر انجام نشد؛ دوباره تلاش کنید.';
                } finally {
                    this.saving = false;
                }
            },

            destroy() {
                this.releasePreviews();
            },
        };
    };
})(window);
