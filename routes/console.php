<?php

use Illuminate\Support\Facades\Schedule;

// Jadwal Backup Database Otomatis Harian pukul 02:00 WITA (Cocok untuk Cron Job cPanel)
Schedule::command('backup:clean')->daily()->at('01:30');
Schedule::command('backup:run --only-db --disable-notifications')->daily()->at('02:00');
