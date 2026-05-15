<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\DB as FacadesDB;

class SettingController extends Controller{
    public function index(){
        return view('Setting.Setting', ['title' => 'setting']);
    }

    public function gantipswd()
    {
        return view('Setting.gantipswd', ['title' => 'setting']);
    }

    public function gantipswdspn(Request $request, $id){
        $passwordbaru = $request->passwordbaru;
        $tglfull = date('Y-m-d h:i:s');

        $credentials = $request->validate([
            'name' => ['required'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $link = User::find($id);
            $link->Password = Hash::make($passwordbaru);
            $link->Remarks = 'Password di Perbarui Oleh: ' . $request->name;
            $link->save();

            if ($link) {
                return response()->json([
                    'success' => true,
                    'message' => 'Register Berhasil!!',
                ]);
            }
        } else {
            return response()->json([
                'success' => true,
                'message' => 'pswsalah',
            ]);
        }
    }

    // !!------------------------------------ User ------------------------------------
    public function User(Request $request)
    {
        $settings = User::from('users as a')
            ->LeftJoin('master_level_laravel as c', 'c.Id_Level', '=', 'a.level')
            ->select('a.id', 'a.name', 'a.level', 'a.status', 'c.Nama_level')
            ->get();

        $levels = FacadesDB::select(
            " SELECT
                Id_Level,
                Nama_level
            FROM
                master_level_laravel
            WHERE
                `Status` = 'A'
                AND Id_Level <> '1'
                AND Id_Level <> '2'
                ORDER BY Nama_level
            ",
        );            
        return view('Setting.user', compact('settings','levels'));
    }

    public function UserCreat(Request $request)
    {
        $name = $request->Name;
        $level = $request->level;
        $status = $request->status;
        $username = Auth::User()->name;
        $password = strtolower($name);
        // dd($name, '|', $level,'|', $password, $status);
        $link = User::create([
            'name' => $name,
            'level' => $level,
            'status' => $status,
            'Remarks' => 'Di buat Oleh: ' . $username,
            'password' => Hash::make($password),
        ]);
        return Response::json($link);
    }

    public function UserEdit($link_id)
    {
        $link = User::find($link_id);
        // $super=['name'=> $link->name, 'id'=> $link->id, 'su'=> 'baru'];
        // dd($super);
        return Response::json($link);
    }

    public function UserUpdate(Request $request, $link_user)
    {
        $username = Auth::User()->name;
        // dd($request);
        $link = User::find($link_user);
        $link->Name = $request->Name;
        $link->level = $request->level;
        $link->status = $request->status;
        $link->Remarks = 'Di Perbarui Oleh: ' . $username;
        $link->save();

        if ($link) {
            return response()->json(
                [
                    'success' => true,
                    'title' => 'Register Berhasil!!',
                    'message' => 'Register Berhasil!!',
                ],
                201,
            );
        }
    }

    public function UserUpdatePSW(Request $request)
    {
        // dd($request->id);
        $username = Auth::User()->name;
        $password = strtolower($request->Name);

        // dd($request);
        $link = User::find($request->id);
        $link->Password = Hash::make($password);
        $link->Remarks = 'Password di Reset Oleh: ' . $username;
        $link->save();

        if ($link) {
            return response()->json(
                [
                    'success' => true,
                    'title' => 'Register Berhasil!!',
                    'message' => 'Register Berhasil!!',
                ],
                201,
            );
        }
    }
}
