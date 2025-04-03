<?php

Route::prefix('sis/v2')->group(function() {
    Route::post('packages', 'PackageController@store');
    Route::delete('packages/{package}', 'PackageController@destroy');
    Route::post('packages/{package}/send', 'PackageController@send');
    Route::post('packages/{package}/check', 'PackageController@check');
});
