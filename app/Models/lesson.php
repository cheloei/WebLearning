<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class lesson extends Model
{
    protected $guarded = [];
    use HasFactory;

    public function course(){
        return $this->belongsTo(Course::class);
    }

    protected function url(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => [
                    'url' => $value,
                    'path' => !empty($value) ? env('Web_Learning_FILES_URL') . '/videos/post/' . $value : '',
                    'local' => !empty($value) ? 'videos/post/' . $value : ''
                ]
        );
    }
    
    protected function sourceFile(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => [
                'orginal' => $value,
                'path' => !empty($value) ? env('Web_Learning_FILES_URL') . '/sources/post/' . $value : '',
                'local' => !empty($value) ? 'sources/post/' . $value : ''
            ]
        );
    }
}
