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
            $request->session()->put('UserEntry', $username);
            $request->session()->put('fullname', $fullname);

            if ($res == "Supplier") {
                $company_name = "Cinyie Jewellry Equipment Indonesia PT";
                $logo = "favicon_supplier.png";
                // Supplier default ke bahasa Mandarin saat login
                $request->session()->put('locale', 'zh');
            }else{
                $company_name = "PT. Lestari Mulia Sentosa";
                $logo = "favicon.png";
            }
            $request->session()->put('Company', $company_name);
            $request->session()->put('Logo', $logo);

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

