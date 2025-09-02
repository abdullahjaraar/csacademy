<?php

use App\Http\Controllers\homeController;
use App\Http\Controllers\permissionController;
use App\Http\Controllers\roleController;
use App\Http\Controllers\teacherController;
use App\Http\Controllers\userController;
use App\Http\Controllers\accountSettingController;
use App\Http\Controllers\adminController;
use App\Http\Controllers\commentController;
use App\Http\Controllers\contentController;
use App\Http\Controllers\courseController;
use App\Http\Controllers\enrollmentController;
use App\Http\Controllers\fileController;
// =======================START: front view controllers ======================= //
use App\Http\Controllers\frontview\aboutUsController;
use App\Http\Controllers\frontview\contactUsController;
use App\Http\Controllers\frontview\contentPageController;
use App\Http\Controllers\frontview\Comment;
use App\Http\Controllers\frontview\CommentController as FrontviewCommentController;
use App\Http\Controllers\frontview\indexController;
use App\Http\Controllers\frontview\langController;
use App\Http\Controllers\frontview\learningController;
use App\Http\Controllers\frontview\playListController;
use App\Http\Controllers\frontview\tutorialController;
use App\Http\Controllers\passwordController;
use App\Http\Controllers\profileController;
// =======================END: front view controllers ======================= //
use App\Http\Controllers\quizzeController;
use App\Http\Controllers\sectionController;
use App\Http\Controllers\studentsController;
use App\Http\Controllers\tdashboardController;
use App\Http\Controllers\videoController;
use App\Models\Enrollment;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Middlewares\RoleMiddleware;
use Spatie\Permission\Models\Role;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


/*      START: Admin  routs....         */
Route::middleware('auth', 'role:admin')->group(function () {

    Route::get('/admin/dashboard', [adminController::class, 'index'])->name('admin.dashboard');
    Route::get('/all-teacher', [adminController::class, 'teachers'])->name('admin.all-teacher');
    Route::get('/all-user', [userController::class, 'index'])->name('admin.all-user');
    Route::get('/users/{user}', [userController::class, 'show'])->name('user.show');
    Route::post('/add-user', [userController::class, 'store'])->name('admin.add-user');
    Route::delete('/users/{id}', [userController::class, 'destroy'])->name('admin.delete-user');
    Route::post('/users/{user}/roles', [userController::class, 'assignRole'])->name('admin.users.roles');
    Route::delete('/users/{user}/roles/{role}', [userController::class, 'removeRole'])->name('admin.users.role-delete');
    Route::post('/users/{user}/permissions', [userController::class, 'givePermission'])->name('admin.users.user-permission');
    Route::delete('/users/{user}/permissions/{permission}', [userController::class, 'revokePermission'])->name('admin.users.permission-delete');

    /*      START: role and permission routs....         */

    Route::get('/all-roles', [roleController::class, 'index'])->name('admin.all-role');
    Route::get('/create-role', [roleController::class, 'create'])->name('admin.create-role');
    Route::get('/edit-role/{id}', [roleController::class, 'edit'])->name('admin.edit-role');
    Route::put('/update-role/{id}', [roleController::class, 'update'])->name('admin.update-role');
    Route::post('/create-role', [roleController::class, 'store'])->name('admin.store.role');
    Route::delete('/delete-role/{id}', [roleController::class, 'destroy'])->name('admin.delete.role');
    Route::post('/role/{role}/permissions', [roleController::class, 'givePermission'])->name('admin.role.permission');
    Route::delete('/role/{role}/permissions/{permission}', [roleController::class, 'revokePermission'])->name('admin.role.permission.delete');

    Route::get('/create-permission', [permissionController::class, 'create'])->name('admin.create-permission');
    Route::get('/edit-permission/{id}', [permissionController::class, 'edit'])->name('admin.edit-permission');
    Route::put('/update-permission/{id}', [permissionController::class, 'update'])->name('admin.upadte-permission');
    Route::post('/add-permission', [permissionController::class, 'store'])->name('admin.store-permission');
    Route::delete('/delete-permission/{id}', [permissionController::class, 'destroy'])->name('admin.delete-permission');


    /*      END: role and permission routs....            */
});

/*      END: Admin routs....         */

/*      =============================================================         */

/*      START: user setting routs....         */
Route::middleware('auth')->group( function () {

    // Route::get('/setting', [accountSettingController::class, 'index'])->name('user.account-setting');
    Route::get('/setting', [accountSettingController::class, 'create'])->name('user.account-setting');
    Route::get('/user/{id}/account-setting', [accountSettingController::class, 'edit'])->name('user.edit-settings');
    Route::put('/user/{id}/account-setting', [accountSettingController::class, 'update'])->name('user.update-settings');

});

/*      END: user setting routs....         */

/*      BEGAIN: courses routs....         */
Route::middleware('auth', 'role:admin|teacher')->group(function () {

Route::get('/my-courses', [courseController::class, 'index'])->name('user.my-courses')->middleware('role:admin|teacher');
Route::get('/add-course', [courseController::class, 'create'])->name('user.add-course')->middleware('role:admin|teacher');
Route::post('/add-course', [courseController::class, 'store'])->name('user.add-course')->middleware('role:admin|teacher');
Route::get('/edit-course/{id}', [courseController::class, 'edit'])->name('user.edit-course')->middleware('role:admin|teacher');
Route::put('/update-course/{id}', [courseController::class, 'update'])->name('user.update-course')->middleware('role:admin|teacher');
Route::any('/delete-course/{id}', [courseController::class, 'destroy'])->name('user.delete-course')->middleware('role:admin|teacher');


Route::get('/course/all-section/{id}', [sectionController::class, 'index'])->name('user.section.index');
Route::get('/course/add-section', [sectionController::class, 'create'])->name('user.add-section');
Route::post('/course/add-section', [sectionController::class, 'store'])->name('user.add-section');
Route::get('/course/{id}/all-section', [sectionController::class, 'show'])->name('user.all-section');
Route::get('/course/edit-course-section/{id}', [sectionController::class, 'edit'])->name('user.edit-section');
Route::put('/course/update-course-section/{id}', [sectionController::class, 'update'])->name('user.update-section');
Route::delete('/course/delete-section/{id}', [sectionController::class, 'destroy'])->name('user.delete-section');

Route::get('/course/{id}/all-videos', [videoController::class, 'index'])->name('user.all-video');
Route::get('/course/add-video', [videoController::class, 'create'])->name('user.add-video');
Route::post('/course/add-video', [videoController::class, 'store'])->name('user.add-video');
Route::get('/course/edit-video/{id}', [videoController::class, 'edit'])->name('user.edit-video');
Route::put('/course/edit-video/{id}', [videoController::class, 'update'])->name('user.update-video');
Route::delete('/course/delete-video/{id}', [videoController::class, 'destroy'])->name('user.delete-video');

Route::get('/course/{id}/all-files', [fileController::class, 'index'])->name('user.all-files');
Route::get('/course/add-course.file', [fileController::class, 'create'])->name('user.add-file');
Route::post('/course/add-course.file', [fileController::class, 'store'])->name('user.add-file');
Route::get('/course/edit-file/{id}', [fileController::class, 'edit'])->name('user.edit-file');
Route::put('/course/edit-file/{id}', [fileController::class, 'update'])->name('user.update-file');
Route::delete('/course/delete-file/{id}', [fileController::class, 'destroy'])->name('user.delete-file');

/*      END: courses routs....         */

/*      BEGIAN: Contents routs....         */
Route::get('/all-contents', [contentController::class, 'index'])->name('all.contents');
Route::get('/add-contents', [contentController::class, 'create'])->name('add.contents');
Route::post('/add-contents', [contentController::class, 'store'])->name('add.contents');
Route::get('/edit-contents/{id}', [contentController::class, 'edit'])->name('edit.contents');
Route::put('/update-contents/{id}', [contentController::class, 'update'])->name('update.contents');
Route::delete('/delete-contents/{id}', [contentController::class, 'destroy'])->name('delete.contents');

/*      END: Contents routs....         */
/*      BEGIAN: Quizzes routs....         */
Route::get('user/all-question', [quizzeController::class, 'index'])->name('user.all-question');
Route::get('user/add-question', [quizzeController::class, 'create'])->name('user.add-question');
Route::post('user/add-question', [quizzeController::class, 'store'])->name('user.add-question');
Route::get('question/{qId}/edit-answers/{id}', [quizzeController::class,'edit'])->name('user.edit-question');
Route::put('question/{qId}/update-answers/{id}', [quizzeController::class,'update'])->name('user.update-question');
Route::delete('question/{qId}/delete-answers/{id}', [quizzeController::class,'destroy'])->name('user.delete-question');

/*      END: Quizzes routs....         */
});


Route::get('/course/{id}', [courseController::class, 'show'])->name('user.course');
Route::get('/course/section/{id}', [courseController::class, 'courseContenet'])->name('user.section-content');

/*      BEGIN: user routs....         */
Route::get('/all-students', [studentsController::class, 'index'])->name('user.all-student')->middleware('auth','role:admin|teacher');
Route::get('/all-courses', [enrollmentController::class, 'index'])->name('user.all-courses')->middleware('auth','role:admin');
Route::post('/course-enrollment/{id}', [enrollmentController::class, 'store'])->name('user.course-enrollment');


/*      END: user routs....         */
// dashboard routes
Route::get('teacher/dashboard', [tdashboardController::class, 'index'])->name('admin.teacher-dashboard')->middleware('auth','role:teacher');
Route::get('user/dashboard', [studentsController::class, 'dashboard'])->name('student.dashboard');





// =========================START OF: Front wiews routes ================================ //

Route::get('/', [indexController::class, 'index'])->name('frontview.index');

Route::get('/about-us', [aboutUsController::class, 'index'])->name('about-us.index');

Route::get('/contact-us', [contactUsController::class, 'index'])->name('contact-us.index');

Route::get('/video-course-main-page', [tutorialController::class, 'index'])->name('tutorial.index');
Route::get('/video-all-courses', [tutorialController::class, 'allvideo'])->name('all-videos.courses');

Route::get('/course/{id}/play-list', [playListController::class, 'index'])->name('playlist');
Route::get('/course/{id}/watch-video/{tId}', [playListController::class, 'watchvideo'])->name('watch-videos')->middleware('auth');

Route::middleware('auth')->group(function () {

    Route::post('comment/{id}', [FrontviewCommentController::class, 'store'])->name('comment');
    Route::get('/edit-comment/{id}', [FrontviewCommentController::class, 'edit'])->name('edit.comment');
    Route::put('/update-comment/{id}', [FrontviewCommentController::class, 'update'])->name('update.comment');
    Route::delete('/delete-comment/{id}', [FrontviewCommentController::class, 'destroy'])->name('delete.comment'); 

    // ====================== change Password Route ==================//
    
    Route::get('update/password', [passwordController::class, 'create'])->name('update.password');
    Route::post('update/password', [passwordController::class, 'changePassword'])->name('change.password');

    // =========================END OF: Front wiews routes ================================ //
});


// Route::get('/video/play-list', [playListController::class, 'video'])->name('video.playlist');


Route::group(['prefix' => 'content-course'], function () {


    Route::get('/main-page/{name?}', [contentPageController::class, 'index'])->name('content-course-main.index');
    Route::get('/child/{id?}', [contentPageController::class, 'child'])->name('child');

    // Route::get('/child/{title?}', [contentPageController::class, 'search'])->name('search');
});


Route::get('/complete/courses', [learningController::class, 'complete'])->name('user.complete_courses');

Route::get('/my-learning', [learningController::class, 'index'])->name('user.learning')->middleware('auth');
Route::get('/user-history', [learningController::class, 'history'])->name('user.history');


Route::post('/user/{tId}/enrollment/{cId}', [enrollmentController::class, 'enroll'])->name('enrollment')->middleware('auth');



Route::post('/locale', [langController::class, 'index'])->name('language');




Route::get('/user/{id}', [userController::class, 'enrol']);


Route::get('/dashboard', function () {

    $userRole = Auth::user()->roles->value('name');
    if($userRole == 'teacher'){
        return redirect(route('admin.teacher-dashboard'));
    } elseif ($userRole == 'admin') {
        # code...
        return redirect(route('admin.dashboard'));
    } else {
        return redirect(route('student.dashboard'));
        // return redirect()->back();
    }
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__ . '/auth.php';
