<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class tempLesson extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function course(){
        return $this->belongsTo(Course::class);
    }

    protected function url(): Attribute
    {
        return Attribute::make(
            get: function ($value){
                return [
                    'url' => $value,
                    'path' => !empty($value) ? env('Web_Learning_FILES_URL') . '/videos/post/' . $value : ''
                ];
            }
        );
    }
    
    protected function sourceFile(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => [
                'orginal' => $value,
                'path' => !empty($value) ? env('Web_Learning_FILES_URL') . '/sources/post/' . $value : ''
            ]
        );
    }
    
}
