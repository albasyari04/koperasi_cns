<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'type',
        'description',
        'group',
        'order',
        'options',
        'is_public',
    ];

    protected $casts = [
        'options' => 'array',
        'is_public' => 'boolean',
    ];

    // Helper Methods
    public static function getValue($key, $default = null)
    {
        $pengaturan = static::where('key', $key)->first();
        
        if (!$pengaturan) {
            return $default;
        }

        return static::castValue($pengaturan->value, $pengaturan->type);
    }

    public static function setValue($key, $value)
    {
        $pengaturan = static::firstOrNew(['key' => $key]);
        $pengaturan->value = $value;
        $pengaturan->save();

        return $pengaturan;
    }

    protected static function castValue($value, $type)
    {
        switch ($type) {
            case 'integer':
                return (int) $value;
            case 'float':
                return (float) $value;
            case 'boolean':
                return (bool) $value;
            case 'array':
                return json_decode($value, true);
            default:
                return $value;
        }
    }

    // Scopes
    public function scopeByGroup($query, $group)
    {
        return $query->where('group', $group)->orderBy('order');
    }

    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }
}