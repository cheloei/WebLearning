<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('dbQuery {type} {query}', function ($type, $query) {
    switch($type){
        case 'select' :
            $resault = DB::select($query);
            var_dump($resault); 
        break;
        case 'update' :
            $resault = DB::update($query);
            echo $resault;
        break;
        case 'insert' :
            $resault = DB::insert($query);
            echo $resault;
        break;
        case 'delete' :
            $resault = DB::delete($query);
            echo $resault;
        break;
        default :
            echo "Type must be select/update/insert/delete";
        break;
    }
})->purpose('send a custom query to database');