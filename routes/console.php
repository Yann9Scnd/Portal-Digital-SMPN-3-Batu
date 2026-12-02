<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('estiba:backup daily')
    ->dailyAt('02:00')
    ->timezone('Asia/Jakarta');

Schedule::command('estiba:backup monthly')
    ->monthlyOn(1, '03:00')
    ->timezone('Asia/Jakarta');
