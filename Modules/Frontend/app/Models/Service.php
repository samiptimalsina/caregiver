<?php

namespace Modules\Frontend\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Service extends Model
{
    protected $fillable = [
        'slug',
        'icon',
        'cover_image',
        'show_on_homepage',
        'status',
    ];

    public function translation(): HasOne
    {
        return $this->hasOne(ServiceTranslation::class)->where('lang_code', getSessionLanguage());
    }

    public function translations(): HasMany
    {
        return $this->hasMany(ServiceTranslation::class);
    }

    public function getTranslation(string $code): ?ServiceTranslation
    {
        return $this->translations()->where('lang_code', $code)->first();
    }
}
