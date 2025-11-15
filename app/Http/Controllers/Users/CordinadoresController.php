<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Models\MateriasDeDocentes;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class CordinadoresController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except('logout');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $materiasdedocente = MateriasDeDocentes::all()->where('docente_id', Auth::user()->id)->first();
        $rol = Role::all()->where('id', '2')->first();
        $roles = DB::table('model_has_roles')->where('role_id', $rol->id)->get();
        $usuarios = User::all()->sortByDesc('created_at');

        return view('pages.admin.usuarios.cordinadores.cordinadores', compact('usuarios', 'roles', 'materiasdedocente'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $materiasdedocente = MateriasDeDocentes::all()->where('docente_id', Auth::user()->id)->first();
        $roles = DB::table('model_has_roles')->where('role_id', 3)->get();
        $rolCord = DB::table('model_has_roles')->where('role_id', 2)->get();
        $usuarios = User::all()->sortByDesc('created_at');
        return view('pages.admin.usuarios.cordinadores.nuevo', compact('usuarios', 'roles', 'rolCord', 'materiasdedocente'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store($id)
    {
        $roles = DB::table('model_has_roles')->where('role_id', 2)->where('model_id', $id)->get();
        if (count($roles) >= 1) {
            return back()->with('guardado', 'no');
        } else {
            DB::table('model_has_roles')->insert(
                ['model_id' => $id, 'model_type' => "App\Models\User", 'role_id' => 2]
            );
            return redirect()->route('cordinadores')->with('guardado', 'ok');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update($id)
    {
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $usuario = User::all()->where('id', $id)->first();
        $rol = Role::all()->where('id', '2')->first();
        DB::table('model_has_roles')->where('role_id', $rol->id)->where('model_id', $id)->delete();
        return redirect()->route('cordinadores')->with('eliminar', 'ok');
    }
}
