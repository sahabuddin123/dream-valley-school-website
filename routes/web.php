<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\FontendController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('frontend.pages.home');
// })->name(name: 'home');
Route::get('/', [FontendController::class, 'index'])->name('home');

Route::get('/about', [FontendController::class, 'about'])->name('about');

Route::get('/teachers', [FontendController::class, 'teachers'])->name('teachers');

Route::get('/teacher/{id}', [FontendController::class, 'teacher_single'])->name('teacher-single');

Route::get('/students', [FontendController::class, 'students'])->name('students');

Route::get('/student/{id?}', [FontendController::class, 'student_details'])->name('student-details');

Route::get('/contact', [FontendController::class, 'contact'])->name('contact');

Route::post('/contact', [FontendController::class, 'contact_submit'])->middleware('throttle:public-form')->name('contact.submit');

Route::get('/class-routine', [FontendController::class, 'class_routine'])->name('class-routine');

Route::get('/class-routine/{id}', [FontendController::class, 'class_routine_details'])->name('class-routine-details');

Route::get('/result-school', [FontendController::class, 'academic_result_school'])->name('academic-result-school');

Route::get('/result-college', [FontendController::class, 'academic_result_college'])->name('academic-result-collage');

Route::get('/result-ssc', [FontendController::class, 'board_result_ssc'])->name('board-result-ssc');

Route::get('/result-hsc', [FontendController::class, 'board_result_hsc'])->name('board-result-hsc');

Route::get('/history', [FontendController::class, 'history'])->name('history');

Route::get('/staff', [FontendController::class, 'staff'])->name('staff');

Route::get('/staff/{id}', [FontendController::class, 'staff_details'])->name('staff-details');

Route::get('/governing-body', [FontendController::class, 'governing_body'])->name('governing-body');

Route::get('/message-chairman', [FontendController::class, 'message_chairman'])->name('message-chairman');

Route::get('/message-principle', [FontendController::class, 'message_principle'])->name('message-principle');

Route::get('/calendar-school', [FontendController::class, 'academic_calendar_school'])->name('calendar-school');

Route::get('/calendar-college', [FontendController::class, 'academic_calendar_college'])->name('calendar-college');

Route::get('/online-admissin', [FontendController::class, 'online_admission'])->name('online-admission');

Route::get('/career', [FontendController::class, 'career'])->name('career');
Route::get('/career/{id}', [FontendController::class, 'career_details'])->name('career-details');

// Dynamic CMS pages
Route::get('/page/{slug}', [FontendController::class, 'page'])->name('page.show');

// Note: Job applications stored in JobApplicationController
Route::post('/job-applications', [\App\Http\Controllers\JobApplicationController::class, 'store'])->middleware('throttle:public-form')->name('job-applications.store');

// Admissions (frontend)
Route::get('/admission', [\App\Http\Controllers\AdmissionController::class, 'showForm'])->name('admission');
Route::post('/admission', [\App\Http\Controllers\AdmissionController::class, 'store'])->middleware('throttle:public-form')->name('admission.store');
Route::post('/admission/check-status', [\App\Http\Controllers\AdmissionController::class, 'checkStatus'])->middleware('throttle:public-form')->name('admission.check-status');
// Download printable application form & private photos (time-limited signed URL + throttled)
Route::get('/admission/{reference}/download', [\App\Http\Controllers\AdmissionController::class, 'downloadApplication'])->middleware('throttle:public-form')->name('admission.download');
Route::get('/admission/{reference}/file/{file}', [\App\Http\Controllers\AdmissionController::class, 'serveSignedFile'])->middleware(['signed', 'throttle:public-form'])->name('admission.file');

// Notice
Route::get('notice', [FontendController::class, 'notice'])->name('notice');
// Search Notices
Route::post('notice-search', [FontendController::class, 'notice_search'])->name('notice-search');
// Notice Details Route
Route::get('notice-details/{id}', [FontendController::class, 'notice_details'])->name('notice-details');
// message founder
Route::get('message-founder/{id}', [FontendController::class, 'message_founder'])->name('message-founder');
//event page route
Route::get('events', [FontendController::class, 'events'])->name('events');
//event details route
Route::get('event-details/{id}', [FontendController::class, 'event_details'])->name('event-details');
//Gallery page route
Route::get('gallery', [FontendController::class, 'gallery'])->name('gallery');
// Gallery details route
Route::get('gallery-details/{id}', [FontendController::class, 'gallery_details'])->name('gallery-details');

// Visitor tracking routes
Route::post('/api/visitor/track', [\App\Http\Controllers\VisitorController::class, 'track'])->middleware('throttle:visitor-track')->name('visitor.track');
Route::get('/api/visitor/stats', [\App\Http\Controllers\VisitorController::class, 'getStats'])->middleware('throttle:visitor-track')->name('visitor.stats');

// SEO, AEO, GEO & Meta CAPI PageView routes
Route::get('/sitemap.xml', [\App\Http\Controllers\SeoController::class, 'sitemap'])->name('seo.sitemap');
Route::get('/llms.txt', [\App\Http\Controllers\SeoController::class, 'llms'])->name('seo.llms');
Route::post('/api/meta/capi-pageview', [\App\Http\Controllers\SeoController::class, 'capiPageView'])->middleware('throttle:visitor-track')->name('meta.capi.pageview');

Route::get('/locale/{locale}', [\App\Http\Controllers\LanguageController::class, 'switchLocale'])->name('locale.switch');

// Authentication routes (admin controllers / admin views)
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login'])->middleware('throttle:login')->name('login.post');
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

// Admin routes
if (file_exists(__DIR__ . '/admin.php')) {
    require __DIR__ . '/admin.php';
}

// Media Library routes (Admin - authenticated admin/superadmin only)
Route::prefix('admin/media')->middleware(['web', 'auth', 'role:superadmin,admin'])->group(function () {
    Route::get('/', [MediaController::class, 'index'])->name('admin.media.index');
    Route::get('/folders', [MediaController::class, 'getFolders'])->name('admin.media.folders');
    Route::post('/folder/create', [MediaController::class, 'createFolder'])->name('admin.media.folder.create');
    Route::post('/folder/rename', [MediaController::class, 'renameFolder'])->name('admin.media.folder.rename');
    Route::post('/folder/delete', [MediaController::class, 'deleteFolder'])->name('admin.media.folder.delete');

    Route::get('/files', [MediaController::class, 'getFiles'])->name('admin.media.files');
    Route::post('/file/upload', [MediaController::class, 'uploadFile'])->name('admin.media.file.upload');
    Route::post('/file/upload-url', [MediaController::class, 'uploadFromUrl'])->name('admin.media.file.upload_url');
    Route::post('/file/rename', [MediaController::class, 'renameFile'])->name('admin.media.file.rename');
    Route::post('/file/delete', [MediaController::class, 'deleteFile'])->name('admin.media.file.delete');
    Route::get('/file/download', [MediaController::class, 'downloadFile'])->name('admin.media.file.download');
});
