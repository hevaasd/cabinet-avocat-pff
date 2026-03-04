<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome'); // resources/views/welcome.blade.php
});

Route::post('/login', [AuthController::class, 'login']);

?>