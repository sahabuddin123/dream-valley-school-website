<?php

use Illuminate\Support\Facades\Route;

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['web', 'auth', 'role:superadmin,admin'])
    ->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\HomeController::class, 'index'])->name('dashboard');
        
        // Visitor statistics
        Route::get('visitor-stats', [\App\Http\Controllers\Admin\VisitorStatsController::class, 'index'])->name('visitor-stats.index');
        
        // Notice management routes (accessible to all authenticated users)
        Route::get('notices/{notice}/download', [\App\Http\Controllers\Admin\NoticeController::class, 'download'])->name('notices.download');
        Route::resource('notices', \App\Http\Controllers\Admin\NoticeController::class);
        
        // Slider management routes
        Route::resource('sliders', \App\Http\Controllers\Admin\SliderController::class);
        
        // Founder management routes
        Route::resource('founders', \App\Http\Controllers\Admin\FounderController::class);
        
        // Teacher management routes
        Route::resource('teachers', \App\Http\Controllers\Admin\TeacherController::class);

        // Event category and event management routes
        Route::resource('event-categories', \App\Http\Controllers\Admin\EventCategoryController::class);
        Route::resource('events', \App\Http\Controllers\Admin\EventController::class);
        
        // Photo gallery and albums
        Route::resource('galleries', \App\Http\Controllers\Admin\GalleryController::class);
        Route::resource('albums', \App\Http\Controllers\Admin\AlbumController::class);
        // Video gallery
        Route::resource('videos', \App\Http\Controllers\Admin\VideoController::class);
        Route::post('albums/{album}/toggle-active', [\App\Http\Controllers\Admin\AlbumController::class, 'toggleActive'])->name('albums.toggleActive');

        
        
        // Career management
        Route::resource('career-jobs', \App\Http\Controllers\Admin\CareerJobController::class);
        Route::resource('job-applications', \App\Http\Controllers\Admin\JobApplicationController::class);
        Route::post('job-applications/{jobApplication}/approve', [\App\Http\Controllers\Admin\JobApplicationController::class, 'approve'])->name('job-applications.approve');
        Route::post('job-applications/{jobApplication}/reject', [\App\Http\Controllers\Admin\JobApplicationController::class, 'reject'])->name('job-applications.reject');
        Route::post('job-applications/{jobApplication}/schedule-interview', [\App\Http\Controllers\Admin\JobApplicationController::class, 'scheduleInterview'])->name('job-applications.schedule-interview');
        
        // Admissions
        Route::resource('admissions', \App\Http\Controllers\Admin\AdmissionController::class)->only(['index','show','destroy','edit','update']);
        Route::get('admissions/{admission}/download/{file}', [\App\Http\Controllers\Admin\AdmissionController::class, 'downloadFile'])->name('admissions.download');
        Route::get('admissions/{admission}/file/{file}', [\App\Http\Controllers\Admin\AdmissionController::class, 'viewFile'])->name('admissions.file');
        Route::get('admissions/{admission}/pdf', [\App\Http\Controllers\Admin\AdmissionController::class, 'generatePdf'])->name('admissions.pdf');
        Route::get('job-applications/{jobApplication}/download-resume', [\App\Http\Controllers\Admin\JobApplicationController::class, 'downloadResume'])->name('job-applications.download-resume');

        // Admission status changes
        Route::post('admissions/{admission}/accept', [\App\Http\Controllers\Admin\AdmissionController::class, 'accept'])->name('admissions.accept');
        Route::post('admissions/{admission}/reject', [\App\Http\Controllers\Admin\AdmissionController::class, 'reject'])->name('admissions.reject');
        
        // Admin-only routes
        Route::middleware('role:superadmin,admin')->group(function () {
            // User management routes
            Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
            
            // Role management routes
            Route::resource('roles', \App\Http\Controllers\Admin\RoleController::class);
            
            // Permission management routes - custom routes first before resource
            Route::get('permissions/assign-to-roles', [\App\Http\Controllers\Admin\PermissionController::class, 'assignToRoles'])->name('permissions.assign');
            Route::post('permissions/update-role-permissions', [\App\Http\Controllers\Admin\PermissionController::class, 'updateRolePermissions'])->name('permissions.updateRolePermissions');
            Route::resource('permissions', \App\Http\Controllers\Admin\PermissionController::class);

            // Application settings
            Route::get('settings', [\App\Http\Controllers\Admin\SettingsController::class, 'edit'])->name('settings.edit');
            Route::put('settings', [\App\Http\Controllers\Admin\SettingsController::class, 'update'])->name('settings.update');
            Route::post('settings/test-meta-capi', [\App\Http\Controllers\Admin\SettingsController::class, 'testMetaCapi'])->name('settings.test-meta-capi');

                // CMS Pages
                Route::resource('pages', \App\Http\Controllers\Admin\PageController::class);
                Route::post('pages/upload-image', [\App\Http\Controllers\Admin\PageController::class, 'uploadImage'])->name('pages.upload_image');

                // Class Routine management
                Route::resource('class-routines', \App\Http\Controllers\Admin\ClassRoutineController::class);

                // Academic Calendar (DB-driven Holidays + linked Academic Events)
                Route::put('academic-holidays/settings', [\App\Http\Controllers\Admin\AcademicHolidayController::class, 'updateSettings'])->name('academic-holidays.settings');
                Route::resource('academic-holidays', \App\Http\Controllers\Admin\AcademicHolidayController::class)->except(['show']);

                // Simple File Manager for CKEditor
                Route::get('file-manager', [\App\Http\Controllers\Admin\FileManagerController::class, 'index'])->name('filemanager.index');
                Route::post('file-manager/upload', [\App\Http\Controllers\Admin\FileManagerController::class, 'upload'])->name('filemanager.upload');
                Route::post('file-manager/delete', [\App\Http\Controllers\Admin\FileManagerController::class, 'delete'])->name('filemanager.delete');
                Route::get('file-manager/browse', [\App\Http\Controllers\Admin\FileManagerController::class, 'browse'])->name('filemanager.browse');
                // Simple managed single-page editors
                Route::get('pages/history/edit', [\App\Http\Controllers\Admin\HistoryPageController::class, 'edit'])->name('history.edit');
                Route::put('pages/history', [\App\Http\Controllers\Admin\HistoryPageController::class, 'update'])->name('history.update');

                Route::get('pages/governing/edit', [\App\Http\Controllers\Admin\GoverningBodyPageController::class, 'edit'])->name('governing.edit');
                Route::put('pages/governing', [\App\Http\Controllers\Admin\GoverningBodyPageController::class, 'update'])->name('governing.update');

                Route::get('pages/class-routine/edit', [\App\Http\Controllers\Admin\ClassRoutinePageController::class, 'edit'])->name('classroutine.edit');
                Route::put('pages/class-routine', [\App\Http\Controllers\Admin\ClassRoutinePageController::class, 'update'])->name('classroutine.update');

                Route::get('pages/board-result-ssc/edit', [\App\Http\Controllers\Admin\BoardResultSscPageController::class, 'edit'])->name('boardresult.edit');
                Route::put('pages/board-result-ssc', [\App\Http\Controllers\Admin\BoardResultSscPageController::class, 'update'])->name('boardresult.update');

                Route::get('pages/academic-calendar-school/edit', [\App\Http\Controllers\Admin\AcademicCalendarSchoolPageController::class, 'edit'])->name('academiccalendar.edit');
                Route::put('pages/academic-calendar-school', [\App\Http\Controllers\Admin\AcademicCalendarSchoolPageController::class, 'update'])->name('academiccalendar.update');
        });
    });
