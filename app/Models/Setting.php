<?php

namespace App\Models;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Schema;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'group',
        'value',
        'is_encrypted',
    ];

    protected function casts(): array
    {
        return [
            'is_encrypted' => 'boolean',
        ];
    }

    public static function getValue(string $key, mixed $default = null): mixed
    {
        if (! Schema::hasTable('settings')) {
            return $default;
        }

        $record = Cache::remember("setting:{$key}", 300, function () use ($key) {
            return static::query()->where('key', $key)->first();
        });

        if (! $record || $record->value === null) {
            return $default;
        }

        if ($record->is_encrypted) {
            try {
                return Crypt::decryptString($record->value);
            } catch (DecryptException) {
                return $default;
            }
        }

        return $record->value;
    }

    public static function setValue(string $key, mixed $value, string $group = 'general', bool $encrypt = false): self
    {
        $stored = $value === null ? null : (string) $value;

        if ($encrypt && $stored !== null && $stored !== '') {
            $stored = Crypt::encryptString($stored);
        }

        $setting = static::query()->updateOrCreate(
            ['key' => $key],
            [
                'group' => $group,
                'value' => $stored,
                'is_encrypted' => $encrypt,
            ]
        );

        Cache::forget("setting:{$key}");

        return $setting;
    }

    public static function getGroup(string $group): array
    {
        if (! Schema::hasTable('settings')) {
            return [];
        }

        return static::query()
            ->where('group', $group)
            ->get()
            ->mapWithKeys(function (self $item) {
                $val = $item->value;
                if ($item->is_encrypted && $val !== null) {
                    try {
                        $val = Crypt::decryptString($val);
                    } catch (DecryptException) {
                        $val = null;
                    }
                }

                return [$item->key => $val];
            })
            ->all();
    }
}
