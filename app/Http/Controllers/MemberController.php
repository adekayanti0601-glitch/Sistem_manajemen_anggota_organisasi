<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MemberController extends Controller
{
    public function index()
    {
        // Mengambil data menggunakan Query Builder
        $members = DB::table('members')->get();
        return view('members.index', compact('members'));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        DB::table('members')->insert([
            'nim' => $request->nim,
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'divisi' => $request->divisi,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return redirect()->route('members.index');
    }

    public function edit($id)
    {
        $member = DB::table('members')->where('id', $id)->first();
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, $id)
    {
        DB::table('members')->where('id', $id)->update([
            'nim' => $request->nim,
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'divisi' => $request->divisi,
            'updated_at' => now(),
        ]);
        return redirect()->route('members.index');
    }

    public function destroy($id)
    {
        DB::table('members')->where('id', $id)->delete();
        return redirect()->route('members.index');
    }
}