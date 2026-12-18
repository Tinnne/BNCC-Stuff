<?php

use App\Http\Controllers\CanteenController;
use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return view('welcome');
});

route::get('/canteen', [CanteenController:: class, 'index'])->name('canteen.index');
route::get('/canteen/create', [CanteenController:: class, 'create'])->name('canteen.create');
route::post('/canteen', [CanteenController:: class, 'store'])->name('canteen.store');
route::get('/canteen/{canteen}/edit', [CanteenController:: class, 'edit'])->name('canteen.edit');
route::put('/canteen/{canteen}/update', [CanteenController:: class, 'update'])->name('canteen.update');
route::delete('/canteen/{canteen}/delete', [CanteenController:: class, 'delete'])->name('canteen.delete');
