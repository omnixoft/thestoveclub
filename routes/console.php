<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\Subscription;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


Artisan::command('subscriptions:check', function () {
    Subscription::autoExpireSubscriptions();
    $this->info('Subscriptions checked and updated!');
})->describe('Check and update subscription statuses');
