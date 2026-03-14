<?php

use App\Http\Controllers\api\ApiController;
use Illuminate\Support\Facades\Route;

Route::controller(ApiController::class)->group(function () {
    Route::get('pages-menu', 'page_menu')->name('page_menu');
    Route::get('slider-banner', 'slider_banner')->name('slider_banner');
    Route::post('page-section', 'page_section')->name('page_section');
    Route::post('section-item', 'section_item')->name('section_item');
    Route::post('page-banner', 'page_banner');
    Route::get('our-story', 'our_story')->name('our_story');
});
