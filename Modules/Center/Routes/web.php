<?php

use Illuminate\Support\Facades\Route;
use romanzipp\QueueMonitor\Controllers\ShowQueueMonitorController;
use romanzipp\QueueMonitor\Controllers\DeleteMonitorController;
use romanzipp\QueueMonitor\Controllers\PurgeMonitorsController;

Route::prefix('queue-monitor')->group(function () {
    Route::get('/', [ShowQueueMonitorController::class, '__invoke'])->name('queue-monitor::index');

    if (config('queue-monitor.ui.allow_deletion')) {
        Route::delete('monitors/{monitor}', [DeleteMonitorController::class, '__invoke'])->name('queue-monitor::destroy');
    }

    if (config('queue-monitor.ui.allow_purge')) {
        Route::delete('purge', [PurgeMonitorsController::class, '__invoke'])->name('queue-monitor::purge');
    }
});
