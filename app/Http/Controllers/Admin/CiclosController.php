<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ciclos;
use App\Models\MateriasDeDocentes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class CiclosController extends Controller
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
        $ciclos = Ciclos::all()->sortByDesc('created_at');
        return view('pages.admin.ciclos.ciclos', compact('ciclos', 'materiasdedocente'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $materiasdedocente = MateriasDeDocentes::all()->where('docente_id', Auth::user()->id)->first();
        return view('pages.admin.ciclos.nuevo', compact('materiasdedocente'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $v = Validator::make($request->all(), [
            'fechainicio' => ['required', 'string', 'unique:ciclos,fechainicio'],
            'fechafin' => ['required', 'string', 'unique:ciclos,fechafin'],
        ]);
        if ($v->fails()) {
            return redirect()->back()->withInput()->withErrors($v->errors());
        } else {
            $nuevociclo = Ciclos::create([
                'fechainicio' => $request->fechainicio,
                'fechafin' => $request->fechafin,
                'estado' => "Activo"
            ]);
            return redirect()->route('ciclos');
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
        $materiasdedocente = MateriasDeDocentes::all()->where('docente_id', Auth::user()->id)->first();
        $ciclos = Ciclos::all()->where('id', $id);
        return view('pages.admin.ciclos.edit', compact('ciclos', 'materiasdedocente'));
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
        $ciclos = Ciclos::findOrFail($id);

        if ($ciclos->fechainicio == $request->fechainicio) {
            if ($ciclos->fechafin == $request->fechafin) {
                $v = Validator::make($request->all(), [
                    'fechainicio' => ['required', 'string'],
                    'fechafin' => ['required', 'string'],
                ]);
            } else {
                $v = Validator::make($request->all(), [
                    'fechainicio' => ['required', 'string'],
                    'fechafin' => ['required', 'string', 'unique:ciclos,fechafin'],
                ]);
            }
        } else {
            if ($ciclos->fechafin == $request->fechafin) {
                $v = Validator::make($request->all(), [
                    'fechainicio' => ['required', 'string', 'unique:ciclos,fechainicio'],
                    'fechafin' => ['required', 'string'],
                ]);
            } else {
                $v = Validator::make($request->all(), [
                    'fechainicio' => ['required', 'string', 'unique:ciclos,fechainicio'],
                    'fechafin' => ['required', 'string', 'unique:ciclos,fechafin'],
                ]);
            }
        }
        if ($v->fails()) {
            return redirect()->back()->withInput()->withErrors($v->errors());
        } else {
            $ciclos->fechainicio = $request->fechainicio;
            $ciclos->fechafin = $request->fechafin;
            $ciclos->save();
            return redirect()->route('ciclos');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (isset($_POST['desactivar'])) {
            $ciclos = Ciclos::findOrFail($id);
            $ciclos->estado = "Inactivo";
            $ciclos->save();
            return redirect()->route('ciclos');
        } elseif (isset($_POST['activar'])) {
            $ciclos = Ciclos::findOrFail($id);
            $ciclos->estado = "Activo";
            $ciclos->save();
            return redirect()->route('ciclos');
        }

    }
}
