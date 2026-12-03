<?php

use App\Models\Pesan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/kontak', function () {
    return view('kontak');
});
Route::get('/proyek', function () {
    return view('proyek');
});
Route::get('/skill', function () {
    return view('skill');
});
Route::get('/pendidikan', function () {
    return view('pendidikan');
});
Route::get('/pribadi', function () {
    return view('pribadi');
});
Route::get('/gallery', function () {
    return view('gallery');
});
Route::get('/main', function () {
    return view('main');
});

Route::post('/kontak', function (Request $request) {
    $data = $request->validate([
        'nama' => 'required',
        'email' => 'required|email',
        'pesan' => 'required',
    ]);
    Pesan::create($data);
    return redirect('/#kontak')->with('sukses', 'Pesan terkirim!');
});