<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\Support\Facades\Config;

class LoginController extends Controller
{
    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        $prev = url()->previous();
        return view('login', compact('prev'));
    }

    public function check_login(Request $request)
    {

        $credentials = $request->validate([
            'name' => ['required'],
            'password' => ['required']
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $userlevel = Auth::user()->level;
            $username = Auth::user()->name;
            $status = Auth::user()->status;
            $fullname = Auth::user()->fullname;
            $iduser = Auth::user()->id;

            $LevelUser = FacadesDB::table('master_level_laravel')
                ->select('nama_level')
                ->where('ID_level', '=', $userlevel)
                ->get();

            foreach ($LevelUser as $level) {
            }
            if (isset($level)) {
                $res = $level->nama_level;
            } else {
                $res = '0';
            }            

            $request->session()->put('LevelUser', $res);
            $request->session()->put('iduser', $iduser);
            // $request->session()->put('location', $lokasi);
            // $request->session()->put('iddept', $deptid);
            $request->session()->put('UserEntry', $username);
            $request->session()->put('fullname', $fullname);
            // $request->session()->put('hostfoto', 'http://192.168.1.25');
            // $request->session()->put('hostbarcode', 'http://192.168.3.25');
            // $request->session()->put('hostserver', 'http://192.168.3.25');
            // $request->session()->put('hostfoto2', 'http://192.168.1.25');

            if ($request->prev && !str_contains($request->prev, "gantipswd")) {
                $prev = $request->prev;
            } else {
                $prev = '/';
            }

            if ($status == "N") {
                return response()->json([
                    'success' => true,
                    'message' => 'NonActive',
                ]);
            }
            else if (strtolower($request->name) == strtolower($request->password)) {
                return response()->json([
                    'success' => true,
                    'message' => 'resetpassword',
                ]);
            }
            else {
                return response()->json([
                    'success' => true,
                    'message' => $prev,
                ]);
            }
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Login Gagal!',
            ]);
        }
    }
}

