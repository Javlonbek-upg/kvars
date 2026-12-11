<?php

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

Artisan::command('admin:hash {password}', function (string $password) {
    $this->line("ADMIN_PASSWORD_HASH='".password_hash($password, PASSWORD_DEFAULT)."'");
    $this->comment('Put this line into .env, then open /admin/leads (user: ADMIN_USER, default "admin").');
})->purpose('Make the password hash for /admin/leads');
