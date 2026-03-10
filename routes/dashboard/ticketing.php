<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketingController;
use App\Http\Controllers\TicketingInboxController;

Route::prefix('ticketing')->name('ticketing.')->group(function () {
    Route::get('/', [TicketingController::class, 'index'])->name('index');
    Route::post('/', [TicketingController::class, 'store'])->name('store');

    Route::prefix('inbox')->name('inbox.')->group(function () {
        Route::get('/', [TicketingInboxController::class, 'index'])->name('index');
        Route::get('/{ticket}/edit', [TicketingInboxController::class, 'edit'])->name('edit');
        Route::put('/{ticketing}', [TicketingInboxController::class, 'update'])->name('update');
    });

    Route::get('/{ticket}', [TicketingController::class, 'show'])->name('show');
    Route::delete('/{ticketing}', [TicketingController::class, 'destroy'])->name('destroy');
});
