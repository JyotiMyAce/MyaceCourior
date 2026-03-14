<?php

use App\Http\Controllers\admin\AboutController;
use App\Http\Controllers\admin\AuthController;
use App\Http\Controllers\admin\BannerController;
use App\Http\Controllers\admin\BlogController;
use App\Http\Controllers\admin\CategoryController;
use App\Http\Controllers\admin\CommonsectiondataController;
use App\Http\Controllers\admin\HomeController;
use App\Http\Controllers\admin\PageController;
use App\Http\Controllers\admin\PolicyController;
use App\Http\Controllers\admin\SectionController;
use App\Http\Controllers\admin\ServiceController;
use App\Http\Middleware\PreventBackHistory;
use App\Models\CommonsectionData;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->group(function () {

    // Guest routes (unauthenticated admin)
    Route::middleware(['guest:admin', PreventBackHistory::class])->group(function () {
        Route::controller(AuthController::class)->group(function () {
            Route::get('/', 'index')->name('admin.login.form');
            Route::post('/login', 'login')->name('admin.login');
        });
    });

    // Authenticated admin routes
    Route::middleware(['auth:admin', PreventBackHistory::class])->group(function () {
        Route::controller(AuthController::class)->group(function () {
            Route::get('/logout', 'logout')->name('admin.logout');
        });
        Route::controller(HomeController::class)->group(function () {
            Route::get('/dashboard', 'index')->name('admin.dashboard');
        });
        Route::prefix('pages')->group(function () {
            Route::controller(PageController::class)->group(function () {
                Route::get('/', 'index')->name('pages');
                Route::post('insert', 'save_page')->name('save_page');
                Route::post('status', 'page_status')->name('page_status');
                Route::post('edit', 'edit_page')->name('edit_page');
                Route::post('delete', 'delete_page')->name('delete_page');
                Route::get('page-banner', 'page_banner')->name('page_banner');
                Route::post('insert-page-banner', 'insert_page_banner')->name('insert_page_banner');
                Route::post('edit-page-banner', 'edit_page_banner')->name('edit_page_banner');
                Route::post('delete-page-banner', 'delete_page_banner')->name('delete_page_banner');
            });
        });
        Route::prefix('home')->group(function () {
            Route::prefix('banner')->group(function () {
                Route::controller(BannerController::class)->group(function () {
                    Route::get('/', 'index')->name('admin.banner');
                    Route::post('insert', 'save_banner')->name('admin.banner.insert');
                    Route::post('status', 'status_banner')->name('admin.banner.status');
                    Route::post('edit', 'edit_banner')->name('admin.banner.edit');
                    Route::post('delete', 'delete_banner')->name('admin.banner.delete');
                });
            });
            Route::prefix('section')->group(function () {
                Route::controller(SectionController::class)->group(function () {
                    Route::get('/', 'index')->name('home.section');
                    Route::post('insert', 'save_section')->name('home.section.save');
                    // Route::post('status', 'status_section')->name('home.section.status');
                    Route::post('edit', 'edit_section')->name('home.section.edit');
                    Route::post('delete', 'delete_section')->name('home.section.delete');
                });
            });
            Route::prefix('common-section')->group(function () {
                Route::controller(CommonsectiondataController::class)->group(function () {
                    Route::get('/', 'index')->name('home.common.section');
                    Route::get('get-section', 'get_section')->name('home.common.get_section');
                    Route::post('insert', 'save_common_section')->name('home.common.section.save');
                    // Route::post('status', 'status_common_section')->name('home.common.section.status');
                    Route::post('edit', 'edit_common_section')->name('home.common.section.edit');
                    Route::post('delete', 'delete_common_section')->name('home.common.section.delete');
                });
            });
        });

        Route::prefix('about')->group(function () {
            Route::prefix('our-story')->group(function () {
                Route::controller(AboutController::class)->group(function () {
                    Route::get('/', 'index')->name('about.our_story');
                    Route::post('insert', 'save_story')->name('save_story');
                });
            });
            Route::controller(AboutController::class)->group(function () {
                Route::get('about-us', 'about_us')->name('about.about_us');
                Route::get('add-about-us', 'add_about_us')->name('about.add_about_us');
                Route::post('save-about-us', 'save_about_us')->name('about.save_about_us');
                Route::post('about-status-update', 'about_status_update')->name('about.about_status_update');
                Route::get('edit-about-us/{id}', 'edit_about_us')->name('about.edit_about_us');
                Route::post('delete-about-us', 'delete_about_us')->name('about.delete_about_us');
                Route::get('vision-mission-value', 'vision_mission_value')->name('about.vision_mission_value');
                Route::post('save-vision-mission-value', 'save_vision_mission_value')->name('about.save_vision_mission_value');
                Route::post('edit-vision-mission-value', 'edit_vision_mission_value')->name('about.edit_vision_mission_value');
                Route::get('our-team', 'our_team')->name('about.our_team');
                Route::get('add-team', 'add_team')->name('about.add_team');
                Route::post('save-team', 'save_team')->name('about.save_team');
                Route::get('edit-team/{id}', 'edit_team')->name('about.edit_team');
                Route::post('team-status', 'team_status')->name('about.team_status');
                Route::post('team-delete', 'team_delete')->name('about.team_delete');
            });
        });
        Route::prefix('usps')->group(function () {
            Route::controller(ServiceController::class)->group(function () {
                Route::post('edit', 'edit_usps')->name('edit_usps');
                Route::post('delete', 'delete_usps')->name('delete_usps');
            });
        });
        Route::prefix('customer-review')->group(function () {
            Route::controller(CommonsectiondataController::class)->group(function () {
                Route::post('edit', 'edit_review')->name('edit_review');
                Route::post('delete', 'delete_review')->name('delete_review');
            });
        });

        Route::prefix('faq')->group(function () {
            Route::controller(CommonsectiondataController::class)->group(function () {
                Route::post('edit', 'edit_faq')->name('edit_faq');
                Route::post('delete', 'delete_faq')->name('delete_faq');
            });
        });

        Route::prefix('domestic-courier-services')->group(function () {
            Route::controller(SectionController::class)->group(function () {
                Route::get('/', 'index')->name('domestic.section');
                Route::post('insert', 'save_section')->name('domestic.section.save');
            });
            Route::prefix('common-section')->group(function () {
                Route::controller(CommonsectiondataController::class)->group(function () {
                    Route::get('/', 'index')->name('domestic.common.section');
                    Route::get('get-section', 'get_section')->name('domestic.common.get_section');
                    Route::post('insert', 'save_common_section')->name('domestic.common.section.save');
                });
            });
            Route::prefix('usps')->group(function () {
                Route::controller(ServiceController::class)->group(function () {
                    Route::get('/', 'usps_list')->name('domestic.usps_list');
                    Route::post('insert', 'save_usps')->name('domestic.save_usps');
                });
            });
            Route::prefix('customer-review')->group(function () {
                Route::controller(CommonsectiondataController::class)->group(function () {
                    Route::get('/', 'review_list')->name('domestic.review_list');
                    Route::post('insert', 'save_review')->name('domestic.save_review');
                });
            });
            Route::prefix('faq')->group(function () {
                Route::controller(CommonsectiondataController::class)->group(function () {
                    Route::get('/', 'faq_list')->name('domestic.faq_list');
                    Route::post('insert', 'save_faq')->name('domestic.save_faq');
                });
            });
        });
        Route::prefix('international-courier-services')->group(function () {
            Route::controller(SectionController::class)->group(function () {
                Route::get('/', 'index')->name('international.section');
                Route::post('insert', 'save_section')->name('international.section.save');
            });
            Route::prefix('common-section')->group(function () {
                Route::controller(CommonsectiondataController::class)->group(function () {
                    Route::get('/', 'index')->name('international.common.section');
                    Route::get('get-section', 'get_section')->name('international.common.get_section');
                    Route::post('insert', 'save_common_section')->name('international.common.section.save');
                });
            });
            Route::prefix('usps')->group(function () {
                Route::controller(ServiceController::class)->group(function () {
                    Route::get('/', 'usps_list')->name('international.usps_list');
                    Route::post('insert', 'save_usps')->name('international.save_usps');
                });
            });
            Route::prefix('customer-review')->group(function () {
                Route::controller(CommonsectiondataController::class)->group(function () {
                    Route::get('/', 'review_list')->name('international.review_list');
                    Route::post('insert', 'save_review')->name('international.save_review');
                });
            });
            Route::prefix('faq')->group(function () {
                Route::controller(CommonsectiondataController::class)->group(function () {
                    Route::get('/', 'faq_list')->name('international.faq_list');
                    Route::post('insert', 'save_faq')->name('international.save_faq');
                });
            });
        });
        Route::prefix('d2c-courier-services')->group(function () {
            Route::controller(SectionController::class)->group(function () {
                Route::get('/', 'index')->name('d2c.section');
                Route::post('insert', 'save_section')->name('d2c.section.save');
            });
            Route::prefix('common-section')->group(function () {
                Route::controller(CommonsectiondataController::class)->group(function () {
                    Route::get('/', 'index')->name('d2c.common.section');
                    Route::get('get-section', 'get_section')->name('d2c.common.get_section');
                    Route::post('insert', 'save_common_section')->name('d2c.common.section.save');
                });
            });
            Route::prefix('usps')->group(function () {
                Route::controller(ServiceController::class)->group(function () {
                    Route::get('/', 'usps_list')->name('d2c.usps_list');
                    Route::post('insert', 'save_usps')->name('d2c.save_usps');
                });
            });
            Route::prefix('customer-review')->group(function () {
                Route::controller(CommonsectiondataController::class)->group(function () {
                    Route::get('/', 'review_list')->name('d2c.review_list');
                    Route::post('insert', 'save_review')->name('d2c.save_review');
                });
            });
            Route::prefix('faq')->group(function () {
                Route::controller(CommonsectiondataController::class)->group(function () {
                    Route::get('/', 'faq_list')->name('d2c.faq_list');
                    Route::post('insert', 'save_faq')->name('d2c.save_faq');
                });
            });
        });
        Route::prefix('courier-franchise')->group(function () {
            Route::controller(SectionController::class)->group(function () {
                Route::get('/', 'index')->name('franchise.section');
                Route::post('insert', 'save_section')->name('franchise.section.save');
            });
            Route::prefix('common-section')->group(function () {
                Route::controller(CommonsectiondataController::class)->group(function () {
                    Route::get('/', 'index')->name('franchise.common.section');
                    Route::get('get-section', 'get_section')->name('franchise.common.get_section');
                    Route::post('insert', 'save_common_section')->name('franchise.common.section.save');
                });
            });
            Route::prefix('customer-review')->group(function () {
                Route::controller(CommonsectiondataController::class)->group(function () {
                    Route::get('/', 'review_list')->name('franchise.review_list');
                    Route::post('insert', 'save_review')->name('franchise.save_review');
                });
            });
            Route::prefix('faq')->group(function () {
                Route::controller(CommonsectiondataController::class)->group(function () {
                    Route::get('/', 'faq_list')->name('franchise.faq_list');
                    Route::post('insert', 'save_faq')->name('franchise.save_faq');
                });
            });
        });
        Route::prefix('b2b-courier-services')->group(function () {
            Route::controller(BlogController::class)->group(function () {
                Route::get('/', 'index')->name('b2b.blog_list');
                Route::post('update-blog-heading', 'update_blog_heading')->name('update_blog_heading');
                Route::get('blog', 'blog')->name('b2b.blog');
                Route::post('add-blog', 'add_blog')->name('b2b.add_blog');
                Route::get('edit-blog/{id}', 'edit_blog')->name('b2b.edit_blog');
                Route::post('status-blog', 'status_blog')->name('b2b.status_blog');
                Route::post('delete-blog', 'delete_blog')->name('b2b.delete_blog');
            });
            Route::prefix('usps')->group(function () {
                Route::controller(ServiceController::class)->group(function () {
                    Route::get('/', 'usps_list')->name('b2b.usps_list');
                    Route::post('insert', 'save_usps')->name('b2b.save_usps');
                });
            });
        });

        Route::prefix('policy')->group(function (){
            Route::controller(PolicyController::class)->group(function(){
                Route::get('/','index')->name('policy.list');
                Route::get('/add','add')->name('policy.add');
                Route::post('/save','save')->name('policy.save');
                Route::get('/edit/{id}','edit')->name('policy.edit');
                Route::post('/update-status','update_status')->name('policy.update_status');
                Route::post('/delete','delete')->name('policy.delete');
            });
        });
    });
});
// test
