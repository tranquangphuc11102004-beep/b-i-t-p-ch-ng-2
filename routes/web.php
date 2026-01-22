<?php  // <--- BẠN ĐANG THIẾU DÒNG QUAN TRỌNG NÀY

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;

Route::controller(PortfolioController::class)->group(function () {
    Route::get('/', 'index')->name('home');
    Route::get('/projects', 'projects')->name('projects');
    Route::get('/contact', 'contact')->name('contact');
});
