<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FormsController;
use App\Http\Controllers\FaceDetectionController;
use App\Http\Controllers\AssociateFormsController;
use App\Http\Controllers\Api\DonorSendNotificationsController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::group(['middleware' => 'whitelist'], function () {
    Route::middleware('auth:api')->get('/user', function (Request $request) {
        return $request->user();
    });

    Route::post('forms/store', [FormsController::class, 'apiStore'])->name('forms.api_store');
    Route::get('forms/{id}/edit', [FormsController::class, 'apiEdit'])->name('forms.api_edit');
    Route::put('forms/{id}/update', [FormsController::class, 'apiUpdate'])->name('forms.api_update');

    Route::post('forms/submit/{slug}', [\App\Http\Controllers\Front\FormsFrontController::class, 'submit'])->name('front.forms.submit');
    Route::get('forms/get/{slug}', [\App\Http\Controllers\Front\FormsFrontController::class, 'get'])->name('front.forms.get');

    // for approved by QA and CMO after submission of associate forms
    Route::post('/approve', [AssociateFormsController::class, 'approve'])->name('screening.approve');

});

Route::get('sendnotificationtodonors', [DonorSendNotificationsController::class, 'checkDonorsQuestionaries']);
Route::post('facedetectionsuperhero', [FaceDetectionController::class, 'detectFaceSB'])->name('faceDetectionSB');