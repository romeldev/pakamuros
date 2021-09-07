<?php

Route::group(['prefix' => 'laboratorio'], function () {
    Route::get('reporte/last-eight-week', 'ReportsController@lastEightWeekReport');
});
