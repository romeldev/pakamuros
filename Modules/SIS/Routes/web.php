<?php

Route::prefix('sis/v2')->group(function() {
    Route::get('packages', 'PackageController@index');
    Route::post('packages', 'PackageController@store');
    Route::post('packages/search-fuas', 'PackageController@searchFuas');
    Route::get('packages/{id}', 'PackageController@show');
    Route::put('packages/{id}', 'PackageController@update');
    Route::delete('packages/{id}', 'PackageController@destroy');
    Route::post('packages/{id}/download', 'PackageController@download');
    Route::post('packages/{id}/send', 'PackageController@send');
    Route::get('packages/{id}/info', 'PackageController@info');
    Route::post('packages/{id}/check', 'PackageController@check');

    Route::get('monitor/fuas-enviados', 'MonitorController@index');
});
