<?php

use App\Console\Commands\MakeServiceCommand;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('make:service{}', function(){
    app(MakeServiceCommand::class)->handle();
});