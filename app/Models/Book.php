<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Book extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected function user_id()
    {
        return $this->hasOne(User::class);
    }

    protected function category(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => [
                'name' => Category::find($value)->name,
                'id' => $value
            ]
        );
    }

    public function comments(){
        return $this->hasMany(Comments::class);
    }

    protected function poster(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => [
                'orginal' => $value,
                'path' => !empty($value) ? env('Web_Learning_FILES_URL') . '/images/book/' . $value : ''
            ]
        );
    }

    protected function pdf(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => [
                'orginal' => $value,
                'path' => !empty($value) ? env('Web_Learning_FILES_URL') . '/books/' . $value : '',
            ]
        );
    }

    protected function language(): Attribute
    {
        return Attribute::make(
            get: function ($value){
                $text = null;
                switch($value){
                    case 1 :
                        $text = 'فارسی';
                        break;
                    case 2 :
                        $text = 'انگلیسی';
                        break;
                }
                return [
                    'orginal' => $value,
                    'text' => $text
                ];
            }
        );
    }

    protected function level(): Attribute
    {
        return Attribute::make(
            get: function ($value){
                if($value == 1){
                    return 'مقدماتی' ;
                }else if($value == 2){
                    return 'متوسط' ;
                }else if($value == 3){
                    return 'پیشرفته' ;
                }
            }
        );
    }
}
