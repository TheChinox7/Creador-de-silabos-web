<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Models\MateriasDeDocentes;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class EstudiantesController extends Controller
{
    // hola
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
        $rol = Role::all()->where('id', '4')->first();
        $roles = DB::table('model_has_roles')->where('role_id', $rol->id)->get();
        $usuarios = User::all()->sortByDesc('created_at')->where('estado', 'Activo');
        $materiasdedocente = MateriasDeDocentes::all()->where('docente_id', Auth::user()->id)->first();
        return view('pages.admin.usuarios.estudiantes.estudiantes', compact('usuarios', 'roles', 'materiasdedocente'));
    }
    public function usuarios()
    {
        // $rol = Role::all()->where('id', '4')->first();
        // $roles = DB::table('model_has_roles')->where('role_id', $rol->id)->get();
        $usuarios = User::all()->sortByDesc('created_at')->where('estado', 'Inactivo');
        $modelroles = DB::table('model_has_roles')->get();
        $roles = Role::all();
        $materiasdedocente = MateriasDeDocentes::all()->where('docente_id', Auth::user()->id)->first();
        return view('pages.admin.usuarios.inactivos.usuarios', compact('usuarios', 'roles', 'modelroles', 'materiasdedocente'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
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
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
