<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Hafta 10: Zamanlanmış Bakım Görevleri (Sunucu crontab: * * * * * cd /var/www/alsepete && php artisan schedule:run >> /dev/null 2>&1)
Schedule::command('queue:prune-batches --hours=48')->daily();
Schedule::command('model:prune')->daily();
