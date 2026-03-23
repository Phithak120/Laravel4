<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MemberController extends Controller
{
    function index()
    {
        return "<h1>Member Page</h1>";
    }

    function all()
    {
        // แก้ไขให้ตรงกับสไลด์หน้า 5: Retrieving All Rows From A Table
        $data['result'] = DB::table('members')->get();
        return view('member_all', $data);
    }

    function show($id)
    {
        // แก้ไขให้ตรงกับสไลด์หน้า 8: Select (2) แบบมีเงื่อนไข where
        $data['result'] = DB::table('members')->where('id', $id)->get();
        return view('member_show', $data);
    }

    function insert()
    {
        return view('member_insert');
    }

    function insert2(Request $request)
    {
        $firstname = $request->input('firstname');
        $lastname = $request->input('lastname');
        $address = $request->input('address');

        // แก้ไขให้ตรงกับสไลด์หน้า 13: Insert Statement
        DB::table('members')->insert([
            'firstname' => $firstname,
            'lastname' => $lastname,
            'address' => $address
        ]);

        return redirect('/member/all');
    }

    function update($id)
    {
        // ดึงข้อมูลเดิมมาแสดงในฟอร์มแก้ไข (ใช้รูปแบบเดียวกับ show)
        $data['result'] = DB::table('members')->where('id', $id)->get();
        return view('member_update', $data);
    }

    function update2(Request $request)
    {
        $firstname = $request->input('firstname');
        $lastname = $request->input('lastname');
        $address = $request->input('address');
        $id = $request->input('id');

        // แก้ไขให้ตรงกับสไลด์หน้า 14: Update Statement
        DB::table('members')->where('id', $id)->update([
            'firstname' => $firstname,
            'lastname' => $lastname,
            'address' => $address
        ]);

        return redirect('/member/all');
    }

    function delete($id)
    {
        // แก้ไขให้ตรงกับสไลด์หน้า 15: Delete Statement
        DB::table('members')->where('id', $id)->delete();
        return redirect('/member/all');
    }
}