<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\DB; // เพิ่มการเรียกใช้ DB Facade แก้ Error เส้นแดง

Route::get('/', function () {
    return view('welcome');
});

// เส้นทางสำหรับจัดการข้อมูลสมาชิก
Route::get('/member', [MemberController::class, 'index']);
Route::get('/member/all', [MemberController::class, 'all']);
Route::get('/member/show/{id}', [MemberController::class, 'show']);
Route::get('/member/insert', [MemberController::class, 'insert']);
Route::post('/member/insert2', [MemberController::class, 'insert2']);
Route::get('/member/update/{id}', [MemberController::class, 'update']);
Route::post('/member/update2', [MemberController::class, 'update2']);
Route::get('/member/delete/{id}', [MemberController::class, 'delete']);