<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected function poster(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => [
                'orginal' => $value,
                'path' => !empty($value) ? env('Web_Learning_FILES_URL') . '/images/category/' . $value : ''
            ]
        );
    }
    public function courses(){
        return $this->hasMany(Course::class, 'category');
    }
}
