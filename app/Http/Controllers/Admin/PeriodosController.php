<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MateriasDeDocentes;
use App\Models\Paralelo;
use App\Models\Periodo;
use App\Models\Periodos;
use App\Models\PeriodosParalelos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PeriodosController extends Controller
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
        $periodosacedemicos = DB::table('periodos_paralelos')->get();
        $periodos = Periodo::all();
        $paralelos = Paralelo::all();
        $materiasdedocente = MateriasDeDocentes::all()->where('docente_id', Auth::user()->id)->first();
        return view('pages.admin.periodos.periodos', compact('periodosacedemicos', 'periodos', 'paralelos', 'materiasdedocente'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $materiasdedocente = MateriasDeDocentes::all()->where('docente_id', Auth::user()->id)->first();
        $periodos = Periodo::all()->where('estado', 'Activo');
        $paralelos = Paralelo::all()->where('estado', 'Activo');
        return view('pages.admin.periodos.nuevo', compact('periodos', 'paralelos', 'materiasdedocente'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $periodos = PeriodosParalelos::all()->where('periodo_id', $request->periodo_id)->where('paralelo_id', $request->paralelo_id)->first();

        // $periodos = PeriodosParalelos::all()->where('periodo_id', $request->periodo_id)->where('paralelo_id', $request->paralelo_id)->first();
        // $paralelos = PeriodosParalelos::all()->where('paralelo_id', $request->paralelo_id)->first();
        // if ($periodos) {
        //     return 'hola uno';
        // } else {
        //     return 'hola';
        // }
        if ($periodos) {
            $v = Validator::make($request->all(), [
                'periodo_id' => ['required', 'string', 'unique:periodos_paralelos,periodo_id'],
                'paralelo_id' => ['required', 'string', 'unique:periodos_paralelos,paralelo_id'],
            ]);
        } else {
            $v = Validator::make($request->all(), [
                'periodo_id' => ['required', 'string'],
                'paralelo_id' => ['required', 'string'],
            ]);
        }

        if ($v->fails()) {
            return redirect()->back()->withInput()->withErrors($v->errors());
        } else {
            $nuevoperiodoacademico = PeriodosParalelos::create([
                'periodo_id' => $request->periodo_id,
                'paralelo_id' => $request->paralelo_id,
                'estado' => "Activo",
            ]);
            return redirect()->route('periodosacademicos');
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
        //$periodos = Periodos::findOrFail($id);
        $periodos = Periodo::all();
        $paralelos = Paralelo::all();
        $periodos = PeriodosParalelos::all()->where('id', $id);
        return view('pages.admin.periodos.edit', compact('periodos', 'materiasdedocente', 'periodos', 'paralelos'));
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
        $periodos = PeriodosParalelos::findOrFail($id);
        $periodos->periodo = $request->periodo;
        $periodos->paralelo = $request->paralelo;
        $periodos->save();
        return redirect()->route('periodos');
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
            $periodo = PeriodosParalelos::find($id);
            $periodo->estado = "Inactivo";
            $periodo->save();
            return redirect()->route('periodosacademicos');
        } elseif (isset($_POST['activar'])) {
            $periodo = PeriodosParalelos::find($id);
            $periodo->estado = "Activo";
            $periodo->save();
            return redirect()->route('periodosacademicos');
        }
    }
}
