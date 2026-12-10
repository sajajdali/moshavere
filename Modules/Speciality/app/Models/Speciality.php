<?php

namespace Modules\Speciality\app\Models;

use App\Enum\ActiveEnum;
use Illuminate\Database\Eloquent\Model;
use Modules\Speciality\Enum\SpecialityStatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\User\Entities\User;

class Speciality extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $guarded = ['id'];
    protected $casts = ['active' => SpecialityStatusEnum::class, 'gallery' => 'array', 'seo' => 'array'];

    public function pagePath(): string
    {
        return '/speciality/'.$this->id.($this->slug ? '/'.rawurlencode($this->slug) : '');
    }

    public function pageSeo(): array
    {
        $seo = $this->seo ?? [];
        $title = $seo['title'] ?? null;
        $title = $title ?: $this->title.' | درمانگران و دریافت نوبت';
        $description = ($seo['description'] ?? null) ?: \Illuminate\Support\Str::limit($this->descriptionText(), 160, '');
        $description = $description ?: 'معرفی درمانگران '.$this->title.' و دریافت نوبت';
        $url = url($this->pagePath());
        $image = ($seo['image'] ?? null) ?: $this->cover_image;

        return [
            'title' => $title,
            'description' => $description,
            'canonical' => ($seo['canonical'] ?? null) ?: $url,
            'robots' => !empty($seo['noindex']) ? 'noindex, follow' : 'index, follow, max-image-preview:large',
            'og_title' => ($seo['og_title'] ?? null) ?: $title,
            'og_description' => ($seo['og_description'] ?? null) ?: $description,
            'image' => $image ? assetStorage($image) : null,
            'image_alt' => ($seo['image_alt'] ?? null) ?: $this->title,
            'url' => $url,
            'structured_data' => [
                '@context' => 'https://schema.org',
                '@graph' => [
                    ['@type' => 'CollectionPage', '@id' => $url.'#page', 'url' => $url, 'name' => $title, 'description' => $description, 'inLanguage' => 'fa-IR'],
                    ['@type' => 'BreadcrumbList', 'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'صفحه اصلی', 'item' => url('/')],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'تخصص‌ها', 'item' => url('/specialities')],
                        ['@type' => 'ListItem', 'position' => 3, 'name' => $this->title, 'item' => $url],
                    ]],
                ],
            ],
        ];
    }

    public static function sanitizeDescription(?string $html): ?string
    {
        if (trim((string) $html) === '') return null;
        if ($html === strip_tags($html)) return $html;
        $config = \HTMLPurifier_Config::createDefault();
        $config->set('Cache.DefinitionImpl', null);
        $config->set('HTML.Allowed', 'h2[class],h3[class],h4[class],p[class],br,strong,b,em,i,u,s,ul,ol,li[class],a[href|title|target|rel],blockquote[class],img[src|alt|width|height]');
        $config->set('Attr.AllowedClasses', ['ql-align-right', 'ql-align-center', 'ql-align-justify', 'ql-direction-rtl', 'ql-indent-1', 'ql-indent-2', 'ql-indent-3']);
        $config->set('Attr.AllowedFrameTargets', ['_blank']);
        $config->set('URI.AllowedSchemes', ['http' => true, 'https' => true, 'mailto' => true, 'tel' => true]);
        return trim((new \HTMLPurifier($config))->purify($html)) ?: null;
    }

    public function descriptionHtml(): ?string
    {
        $raw = (string) $this->description;
        if ($raw === strip_tags($raw)) return $raw === '' ? null : '<p>'.nl2br(e($raw), false).'</p>';
        return self::sanitizeDescription($raw);
    }

    public function descriptionText(): string
    {
        $html = preg_replace('#<(br|/p|/h[1-6]|/li|/blockquote)\s*/?>#i', ' ', (string) $this->descriptionHtml());
        return trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
    }

    public function scopeFilterStatus($query,SpecialityStatusEnum $status){
        return $query->whereActive($status);
    }

    public function user() {
        return $this->belongsToMany(User::class,'speciality_user');
    }


    public static function maxOrder(): int
    {
        return self::max('priority') + 1;
    }
}
