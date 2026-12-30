<?php

use App\Http\Controllers\Api\LabRequestController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware('kliniklab.token')->group(function () {
    Route::get('next-patient-code', [LabRequestController::class, 'nextPatientCode']);
    Route::get('lab-requests', [LabRequestController::class, 'index']);
    Route::post('lab-requests', [LabRequestController::class, 'store']);
    Route::get('lab-requests/{request_id}', [LabRequestController::class, 'show']);
    Route::patch('lab-requests/{request_id}/status', [LabRequestController::class, 'updateStatus']);
    Route::post('lab-requests/{request_id}/results', [LabRequestController::class, 'storeResult']);
    Route::get('lab-requests/{request_id}/results', [LabRequestController::class, 'showResult']);
});
