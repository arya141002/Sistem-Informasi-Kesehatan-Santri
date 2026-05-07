<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return app(AuthController::class)->showLogin();
});

Route::post('/login', [AuthController::class, 'login']);
Route::get('/dashboard', [AuthController::class, 'dashboard'])->middleware('auth');
Route::get('/dashboard-wali', [AuthController::class, 'dashboardWali'])->middleware('auth');
Route::get('/health-service', [AuthController::class, 'healthService'])->middleware('auth');
Route::get('/manajemen-santri', [AuthController::class, 'manajemenSantri'])->middleware('auth');
Route::post('/santri/store', [AuthController::class, 'storeSantri'])->middleware('auth');
Route::get('/api/santri/{id}', [AuthController::class, 'getSantri'])->middleware('auth');
Route::put('/santri/{id}/update', [AuthController::class, 'updateSantri'])->middleware('auth');
Route::delete('/santri/{id}/delete', [AuthController::class, 'deleteSantri'])->middleware('auth');
Route::post('/user/store', [AuthController::class, 'storeUser'])->middleware('auth');
Route::get('/api/user/{id}', [AuthController::class, 'getUser'])->middleware('auth');
Route::post('/user/{id}/update', [AuthController::class, 'updateUser'])->middleware('auth');
Route::delete('/user/{id}/delete', [AuthController::class, 'deleteUser'])->middleware('auth');
Route::get('/user-management', [AuthController::class, 'userManagement'])->middleware('auth');
Route::get('/medical-examinations', [AuthController::class, 'medicalExaminations'])->middleware('auth');
Route::get('/recommendation-letters', [AuthController::class, 'recommendationLetters'])->middleware('auth');
Route::post('/recommendation-letters', [AuthController::class, 'storeRecommendationLetter'])->name('recommendation-letters.store')->middleware('auth');
Route::post('/api/upload-results', [AuthController::class, 'uploadResults'])->middleware('auth');
Route::get('/api/check-upload-limit/{letterId}', [AuthController::class, 'checkUploadLimit'])->middleware('auth');
Route::get('/api/letter/{id}', [AuthController::class, 'getLetter'])->middleware('auth');
Route::get('/download/letter/{id}', [AuthController::class, 'downloadLetterPdf'])->middleware('auth')->name('letter.download');
Route::get('/download/permission/{id}', [AuthController::class, 'downloadSchoolPermissionPdf'])->middleware('auth')->name('permission.download');
Route::get('/health-attachments', [AuthController::class, 'healthAttachments'])->middleware('auth');
Route::delete('/attachment/{id}/delete', [AuthController::class, 'deleteAttachment'])->middleware('auth');
Route::get('/health-certificates', [AuthController::class, 'healthCertificates'])->middleware('auth');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');
