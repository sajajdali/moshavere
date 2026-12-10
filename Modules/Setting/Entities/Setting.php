<?php

namespace Modules\Setting\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Setting\Enum\SettingKeyEnum;

/**
 * Modules\Setting\Entities\Setting
 *
 * @property int $id
 * @property SettingKeyEnum $setting_key
 * @property string|null $setting_value
 * @method static \Illuminate\Database\Eloquent\Builder|Setting newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Setting newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Setting query()
 * @method static \Illuminate\Database\Eloquent\Builder|Setting whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Setting whereSettingKey($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Setting whereSettingValue($value)
 * @mixin \Eloquent
 */
class Setting extends Model
{
    public const CACHE_NAME = 'jesmino_setting_cache';

    protected $guarded = ['id'];

    public $timestamps = false;

    protected $casts = [
        'setting_key' => SettingKeyEnum::class,
    ];

    public static function getSettingSections(): ?array
    {
        return config('setting.setting');
    }

    public static function publicPageEnabled(string $page): bool
    {
        $key = match ($page) {
            'about' => SettingKeyEnum::DISABLE_ABOUT_US_PAGE,
            'contact' => SettingKeyEnum::DISABLE_CONTACT_US_PAGE,
        };

        return ! filter_var(setting($key), FILTER_VALIDATE_BOOL);
    }

    public static function setVal(int $key, $value): void
    {
        $settingMetaKey = SettingKeyEnum::tryFrom($key);
        if ($settingMetaKey !== null) {
            $insertValue = $value;
            self::updateOrCreate(
                ['setting_key' => $settingMetaKey],
                ['setting_value' => $insertValue]
            );
        }
    }

    public static function reBuild(): void
    {
        if (! app()->environment('local')) {
            cache()->forget(self::CACHE_NAME);
            $cacheItem = [];
            foreach (self::all() as $setting) {
                if ($setting->setting_key->isSupportCache()) {
                    $cacheItem[$setting->setting_key->value] = $setting->setting_value;
                }
            }
            cache()->put(self::CACHE_NAME, $cacheItem);
        }
    }

    public static function getOriginalVal(int $key)
    {
        $settingMetaKey = SettingKeyEnum::tryFrom($key);
        if ($settingMetaKey !== null) {
            return Setting::whereSettingKey($settingMetaKey)->value('setting_value');
        }

        return null;
    }

    public static function v(SettingKeyEnum $keyEnum)
    {
        return self::getVal($keyEnum->value);
    }

    public static function getVal(int $key)
    {
        $settingMetaKey = SettingKeyEnum::tryFrom($key);
        $returnValue = null;
        if ($settingMetaKey !== null) {
            $returnValue = Setting::getOriginalVal($key);
        }

        return $returnValue;
    }
    public static function getSettingByArray($enums)
    {
        return self::whereIn('setting_key', $enums)
            ->select('setting_key', 'setting_value')
            ->get();
    }

    // value from collection
    public static function vc($collection, $v)
    {
        return $collection->firstWhere('setting_key', $v)?->setting_value;
    }
    // boolean value from collection
    public static function vcBool($collection, $v):bool
    {
        return (bool) $collection->firstWhere('setting_key', $v)?->setting_value;
    }
}
