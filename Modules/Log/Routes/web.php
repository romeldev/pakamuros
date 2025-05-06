<?php

Route::prefix('log')->group(function() {
    Route::get('/', 'LogController@index');
    Route::get('/metrics', 'MetricsController@index');
    Route::get('/metrics/test', 'MetricsController@test');

    Route::prefix('queue-monitor')->group(function () {
        Route::get('', '\romanzipp\QueueMonitor\Controllers\ShowQueueMonitorController')->name('queue-monitor::index');
        if (config('queue-monitor.ui.allow_deletion')) {
            Route::delete('monitors/{monitor}', '\romanzipp\QueueMonitor\Controllers\DeleteMonitorController')->name('queue-monitor::destroy');
        }
        if (config('queue-monitor.ui.allow_purge')) {
            Route::delete('purge', '\romanzipp\QueueMonitor\Controllers\PurgeMonitorsController')->name('queue-monitor::purge');
        }
    });
});
