<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserCourseAssets extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function course(){
        return $this->belongsTo(Course::class);
    }

    protected function paymented(): Attribute
    {
        return Attribute::make(
            get: function ($value){
                $text = null;
                switch($value){
                    case 0 :
                        $text = 'جدید';
                    break;
                    case 1 :
                        $text = 'به حساب مدرس دوره واریز شد';
                    break;
                }
                return [
                    'orginal' => $value,
                    'text' => $text
                ];
            }
        );
    }
}
