<?php

namespace App\Models;

use App\Models\Category;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Course extends Model
{
    use HasFactory;
    protected $guarded = [];

    protected function teacher()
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
    protected function target(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => [
                'list' => explode("\n", $value),
                'text' => $value
            ]
        );
    }
    protected function required(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => [
                'list' => explode("\n", $value),
                'text' => $value
            ]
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

    public function lessons(){
        return $this->hasMany(lesson::class);
    }

    public function tempLessons(){
        return $this->hasMany(tempLesson::class);
    }

    public function comments(){
        return $this->hasMany(Comments::class);
    }

    public function students(){
        return $this->hasMany(UserCourseAssets::class);
    }

    protected function poster(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => [
                'orginal' => $value,
                'path' => !empty($value) ? env('Web_Learning_FILES_URL') . '/images/post/' . $value : ''
            ]
        );
    }

    protected function newPoster(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => [
                'orginal' => $value,
                'path' => !empty($value) ? env('Web_Learning_FILES_URL') . '/images/post/' . $value : ''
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

    protected function newCategory(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => [
                'name' => Category::find($value)->name,
                'id' => $value
            ]
        );
    }
    protected function newTarget(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => [
                'list' => explode("\n", $value),
                'text' => $value
            ]
        );
    }
    protected function newRequired(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => [
                'list' => explode("\n", $value),
                'text' => $value
            ]
        );
    }


    protected function newLevel(): Attribute
    {
        return Attribute::make(
            get: function ($value){
                $text = null;
                if($value == 1){
                    $text = 'مقدماتی' ;
                }else if($value == 2){
                    $text = 'متوسط' ;
                }else if($value == 3){
                    $text = 'پیشرفته' ;
                }
                return [
                    'orginal' =>  $value ,
                    'text' => $text
                ];
            }
        );
    }

    protected function newLanguage(): Attribute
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
}