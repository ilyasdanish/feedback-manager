<?php

use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotificationsController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\RmaController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\TemplatesController;
use App\Http\Controllers\UsersController;
use Illuminate\Support\Facades\Route;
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
Route::resource('/', HomeController::class)->name('index', 'home');

Route::group([
    'prefix' => 'home',
], function ($router) {
    Route::post('/save-news', [HomeController::class , 'saveNews'])->name('news.save');
    Route::delete('/delete-news/{id}', [HomeController::class , 'deleteNews'])->name('news.delete');

});

Route::group([
    'prefix' => 'templates',
], function ($router) {
    Route::get('/', [TemplatesController::class , 'index'])->name('templates');
    Route::post('/', [TemplatesController::class , 'add'])->name('template.insert');
    Route::get('/add', [TemplatesController::class , 'get'])->name('template.add');
    Route::get('/edit/{id}', [TemplatesController::class , 'edit'])->name('template.edit');
    Route::delete('/{id}', [TemplatesController::class , 'destroy'])->name('template.delete');

    Route::get('/duplicate/{id}', [TemplatesController::class , 'duplicate'])->name('template.duplicate');

    Route::get('/send-notification', [TemplatesController::class , 'fakeNotification'])->name('template.create.send.notification');
});


Route::group([
    'prefix' => 'feedback',
], function ($router) {
    //Route::resource('/', QualityAlertsController::class)->name('products');
    Route::get('/', [FeedbackController::class , 'index'])->name('feedback');
    Route::get('/', [FeedbackController::class , 'index'])->name('feedback.index');
    Route::post('/', [FeedbackController::class , 'save'])->name('feedback.save');
    Route::get('/add', [FeedbackController::class , 'add'])->name('feedback.add');
    Route::get('/edit/{id}', [FeedbackController::class , 'edit'])->name('feedback.edit');
    Route::get('/view/{id}', [FeedbackController::class , 'edit'])->name('feedback.view');
    Route::get('/view/board/{id}', [FeedbackController::class , 'viewReturnToBoard'])->name('feedback.view.return.board');
    Route::delete('/{id}', [FeedbackController::class , 'destroy'])->name('feedback.delete');

    Route::get('/duplicate/{id}', [FeedbackController::class , 'duplicate'])->name('feedback.duplicate');

    Route::get('/categories', [FeedbackController::class, 'categories'])->name('feedback.categories');
    Route::post('/categories', [FeedbackController::class , 'addOrUpdateCategory'])->name('feedback.category.change');
    Route::get('/categories/add', [FeedbackController::class , 'getCategory'])->name('feedback.category.get');
    Route::get('/categories/edit/{id}', [FeedbackController::class , 'editCategory'])->name('feedback.category.edit');
    Route::delete('/categories/{id}', [FeedbackController::class , 'categoryDestroy'])->name('feedback.category.delete');

    Route::post('/comments', [FeedbackController::class , 'saveComments'])->name('feedback.comment.save');

    Route::post('/status', [FeedbackController::class , 'saveStatus'])->name('feedback.status.save');
    Route::post('/status/delete', [FeedbackController::class , 'deleteStatus'])->name('feedback.status.delete');

    Route::get('/board', [FeedbackController::class , 'viewBoard'])->name('feedback.view.board');
    Route::post('/board/update-task-status', [FeedbackController::class , 'updateTaskStatus'])->name('feedback.view.board.update.status');
    Route::post('/board/update-task-user', [FeedbackController::class , 'updateTaskUser'])->name('feedback.view.board.update.user');

    Route::post('/template', [FeedbackController::class , 'getTemplate'])->name('feedback.get.template');

    Route::get('/report/{id}', [FeedbackController::class , 'viewReport'])->name('feedback.view.report');
    Route::get('/generate/report/{id}', [FeedbackController::class , 'printReport'])->name('feedback.view.report.print');

});

Route::group([
    'prefix' => 'rma',
], function ($router) {
    //Route::resource('/', QualityAlertsController::class)->name('products');
    Route::get('/', [RmaController::class , 'index'])->name('rma');
    Route::get('/', [RmaController::class , 'index'])->name('rma.index');
    Route::post('/', [RmaController::class , 'save'])->name('rma.save');
    Route::get('/add', [RmaController::class , 'add'])->name('rma.add');
    Route::get('/edit/{id}', [RmaController::class , 'edit'])->name('rma.edit');
    Route::get('/view/{id}', [RmaController::class , 'edit'])->name('rma.view');
    Route::get('/view/board/{id}', [RmaController::class , 'viewReturnToBoard'])->name('rma.view.return.board');
    Route::delete('/{id}', [RmaController::class , 'destroy'])->name('rma.delete');

    Route::get('/duplicate/{id}', [RmaController::class , 'duplicate'])->name('rma.duplicate');

    Route::get('/categories', [RmaController::class , 'categories'])->name('rma.categories');
    Route::post('/categories', [RmaController::class , 'addOrUpdateCategory'])->name('rma.category.change');
    Route::get('/categories/add', [RmaController::class , 'getCategory'])->name('rma.category.get');
    Route::get('/categories/edit/{id}', [RmaController::class , 'editCategory'])->name('rma.category.edit');
    Route::delete('/categories/{id}', [RmaController::class , 'categoryDestroy'])->name('rma.category.delete');

    Route::post('/comments', [RmaController::class , 'saveComments'])->name('rma.comment.save');

    Route::post('/status', [RmaController::class , 'saveStatus'])->name('rma.status.save');
    Route::post('/status/delete', [RmaController::class , 'deleteStatus'])->name('rma.status.delete');

    Route::get('/board', [RmaController::class , 'viewBoard'])->name('rma.view.board');
    Route::post('/board/update-task-status', [RmaController::class , 'updateTaskStatus'])->name('rma.view.board.update.status');
    Route::post('/board/update-task-user', [RmaController::class , 'updateTaskUser'])->name('rma.view.board.update.user');

    Route::post('/template', [RmaController::class , 'getTemplate'])->name('rma.get.template');

    Route::get('/report/{id}', [RmaController::class , 'viewReport'])->name('rma.view.report');
    Route::get('/generate/report/{id}', [RmaController::class , 'printReport'])->name('rma.view.report.print');

});

Route::group([
    'prefix' => 'support',
], function ($router) {
    //Route::resource('/', QualityAlertsController::class)->name('products');
    Route::get('/', [SupportController::class , 'index'])->name('support');
    Route::get('/', [SupportController::class , 'index'])->name('support.index');
    Route::post('/', [SupportController::class , 'save'])->name('support.save');
    Route::get('/add', [SupportController::class , 'add'])->name('support.add');
    Route::get('/edit/{id}', [SupportController::class , 'edit'])->name('support.edit');
    Route::get('/view/{id}', [SupportController::class , 'edit'])->name('support.view');
    Route::get('/view/board/{id}', [SupportController::class , 'viewReturnToBoard'])->name('support.view.return.board');
    Route::delete('/{id}', [SupportController::class , 'destroy'])->name('support.delete');

    Route::get('/duplicate/{id}', [SupportController::class , 'duplicate'])->name('support.duplicate');

    Route::get('/categories', [SupportController::class , 'categories'])->name('support.categories');
    Route::post('/categories', [SupportController::class , 'addOrUpdateCategory'])->name('support.category.change');
    Route::get('/categories/add', [SupportController::class , 'getCategory'])->name('support.category.get');
    Route::get('/categories/edit/{id}', [SupportController::class , 'editCategory'])->name('support.category.edit');
    Route::delete('/categories/{id}', [SupportController::class , 'categoryDestroy'])->name('support.category.delete');

    Route::post('/comments', [SupportController::class , 'saveComments'])->name('support.comment.save');

    Route::post('/status', [SupportController::class , 'saveStatus'])->name('support.status.save');
    Route::post('/status/delete', [SupportController::class , 'deleteStatus'])->name('support.status.delete');

    Route::get('/board', [SupportController::class , 'viewBoard'])->name('support.view.board');
    Route::post('/board/update-task-status', [SupportController::class , 'updateTaskStatus'])->name('support.view.board.update.status');
    Route::post('/board/update-task-user', [SupportController::class , 'updateTaskUser'])->name('support.view.board.update.user');

    Route::post('/template', [SupportController::class , 'getTemplate'])->name('support.get.template');

    Route::get('/report/{id}', [SupportController::class , 'viewReport'])->name('support.view.report');
    Route::get('/generate/report/{id}', [SupportController::class , 'printReport'])->name('support.view.report.print');

});


Route::group([
    'prefix' => 'users',
], function ($router) {
    Route::get('/', [UsersController::class , 'index'])->name('users');
    Route::get('/sync', [UsersController::class , 'add'])->name('user.insert');
    Route::post('/update', [UsersController::class , 'changeResources'])->name('user.update');
});

Route::group([
    'prefix' => 'notifications',
], function ($router) {
    Route::get('/', [NotificationsController::class , 'index'])->name('notifications');
    Route::get('/latest', [NotificationsController::class , 'getUnreadNotificationsWithCount'])->name('notifications.latest');
    Route::get('/{id}', [NotificationsController::class , 'show'])->name('notifications.view');
});

Route::group([
    'prefix' => 'reports',
], function ($router) {
    Route::get('/', [ReportsController::class , 'index'])->name('reports');
    Route::get('/generate-pdf', [ReportsController::class, 'generatePDF'])->name('reports.generate.pdf');
});

//Route::middleware('azure')->group(function () {
//    Route::resource('/', ProductsController::class);
//});

Route::get('login',array('as'=>'login',function(){
    return view('login');
}));

Route::get('/login/azure', '\App\Http\Middleware\AppAzure@azure')
    ->name('azure.login');
Route::get('/login', '\App\Http\Middleware\AppAzure@azure')
    ->name('login');
Route::get('/login/azurecallback', '\App\Http\Middleware\AppAzure@azurecallback')
    ->name('azure.callback');
Route::get('/logout/azure', '\App\Http\Middleware\AppAzure@azurelogout')
    ->name('azure.logout');

