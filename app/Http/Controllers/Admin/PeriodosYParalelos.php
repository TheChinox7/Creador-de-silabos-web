<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MateriasDeDocentes;
use App\Models\Paralelo;
use App\Models\Periodo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class PeriodosYParalelos extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function periodos()
    {
        $periodos = Periodo::all();
        $materiasdedocente = MateriasDeDocentes::all()->where('docente_id', Auth::user()->id)->first();
        return view('pages.admin.periodosyparalelos.periodos', compact('periodos', 'materiasdedocente'));
    }
    public function paralelos()
    {
        $paralelos = Paralelo::all();
        $materiasdedocente = MateriasDeDocentes::all()->where('docente_id', Auth::user()->id)->first();
        return view('pages.admin.periodosyparalelos.paralelos', compact('paralelos', 'materiasdedocente'));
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
    public function nuevoperiodo(Request $request)
    {
        $v = Validator::make($request->all(), [
            'periodo' => ['required', 'string', 'unique:periodos,periodo'],
        ]);
        if ($v->fails()) {
            return redirect()->back()->withInput()->withErrors($v->errors());
        } else {
            $nuevoperiodo = Periodo::create([
                'periodo' => $request->periodo,
                'estado' => "Activo"
            ]);
            return redirect()->route('periodos');
        }
    }
    public function nuevoparalelo(Request $request)
    {
        $v = Validator::make($request->all(), [
            'paralelo' => ['required', 'string', 'unique:paralelos,paralelo'],
        ]);
        if ($v->fails()) {
            return redirect()->back()->withInput()->withErrors($v->errors());
        } else {
            $nuevoparalelo = Paralelo::create([
                'paralelo' => $request->paralelo,
                'estado' => "Activo"
            ]);
            return redirect()->route('paralelos');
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
    public function editperiodo($id)
    {
        $materiasdedocente = MateriasDeDocentes::all()->where('docente_id', Auth::user()->id)->first();
        $periodos = Periodo::all()->where('id', $id);
        return view('pages.admin.periodosyparalelos.edit', compact('periodos', 'materiasdedocente'));
    }
    public function editparalelo($id)
    {
        $materiasdedocente = MateriasDeDocentes::all()->where('docente_id', Auth::user()->id)->first();
        $paralelos = Paralelo::all()->where('id', $id);
        return view('pages.admin.periodosyparalelos.editparalelo', compact('paralelos', 'materiasdedocente'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function updateperiodo(Request $request, $id)
    {
        $periodos = Periodo::findOrFail($id);
        if ($periodos->periodo == $request->periodo) {
            $v = Validator::make($request->all(), [
                'periodo' => ['required', 'string'],
            ]);
            if ($v->fails()) {
                return redirect()->back()->withInput()->withErrors($v->errors());
            } else {
                $periodos->periodo = $request->periodo;
                $periodos->save();
                return redirect()->route('periodos');
            }
        } else {
            $v = Validator::make($request->all(), [
                'periodo' => ['required', 'string', 'unique:periodos,periodo'],
            ]);
            if ($v->fails()) {
                return redirect()->back()->withInput()->withErrors($v->errors());
            } else {
                $periodos->periodo = $request->periodo;
                $periodos->save();
                return redirect()->route('periodos');
            }
        }
    }
    public function updateparalelo(Request $request, $id)
    {
        $paralelos = Paralelo::findOrFail($id);
        if ($paralelos->paralelo == $request->paralelo) {
            $v = Validator::make($request->all(), [
                'paralelo' => ['required', 'string'],
            ]);
            if ($v->fails()) {
                return redirect()->back()->withInput()->withErrors($v->errors());
            } else {
                $paralelos->paralelo = $request->paralelo;
                $paralelos->save();
                return redirect()->route('paralelos');
            }
        } else {
            $v = Validator::make($request->all(), [
                'paralelo' => ['required', 'string', 'unique:paralelos,paralelo'],
            ]);
            if ($v->fails()) {
                return redirect()->back()->withInput()->withErrors($v->errors());
            } else {
                $paralelos->paralelo = $request->paralelo;
                $paralelos->save();
                return redirect()->route('paralelos');
            }
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroyperiodo($id)
    {
        if (isset($_POST['desactivar'])) {
            $periodo = Periodo::find($id);
            $periodo->estado = "Inactivo";
            $periodo->save();
            return redirect()->route('periodos');
        } elseif (isset($_POST['activar'])) {
            $periodo = Periodo::find($id);
            $periodo->estado = "Activo";
            $periodo->save();
            return redirect()->route('periodos');
        }
        
    }
    public function destroyparalelo($id)
    {
        if (isset($_POST['desactivar'])) {
            $paralelo = Paralelo::find($id);
            $paralelo->estado = "Inactivo";
            $paralelo->save();
            return redirect()->route('paralelos');
        } elseif (isset($_POST['activar'])) {
            $paralelo = Paralelo::find($id);
            $paralelo->estado = "Activo";
            $paralelo->save();
            return redirect()->route('paralelos');
        }
    }
}
