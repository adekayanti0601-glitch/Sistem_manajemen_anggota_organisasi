<?php

use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\Route;

// Agar saat buka localhost:8000 langsung diarahkan ke daftar anggota
Route::get('/', function () {
    return redirect()->route('members.index');
});

// Ini akan otomatis membuat route GET untuk tampil data dan POST untuk simpan data
Route::resource('members', MemberController::class);