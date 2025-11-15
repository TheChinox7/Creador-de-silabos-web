<?php

namespace App\Http\Controllers;

use App\Models\Hora;
use App\Models\MateriasDeDocentes;
use App\Models\Resultado;
use App\Models\Silabos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ResultadosController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($id)
    {
        $materiasdedocente = MateriasDeDocentes::all()->where('docente_id', Auth::user()->id)->first();
        $silabo = Silabos::all()->where('id', $id)->first();
        $resultados = Resultado::all()->where('silabo_id', $id);
        $horas = Hora::all()->where('silabo_id', $silabo->id)->first();


        return view('pages.admin.silabos.resultados', compact('materiasdedocente', 'silabo', 'resultados', 'horas'));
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
    public function store(Request $request, $id)
    {
        $silabo = Silabos::findOrFail($id);
        $resultados = Resultado::all()->where('silabo_id', $id)->where('resultadoaprendizaje', $request->resultadoaprendizaje)->where('resultadoperfil', $request->recresultadoperfilurso)->where('contribucion', $request->contribucion)->first();
        if ($resultados) {
            $v = Validator::make($request->all(), [
                'resultadoaprendizaje' => ['required', 'unique:resultados'],
                'resultadoperfil' => ['required', 'unique:resultados'],
                'contribucion' => ['required', 'unique:resultados'],
            ]);
        } else {
            $v = Validator::make($request->all(), [
                'resultadoaprendizaje' => ['required',],
                'resultadoperfil' => ['required'],
                'contribucion' => ['required'],
            ]);
        }
        if ($v->fails()) {
            return redirect()->back()->withInput()->withErrors($v->errors());
        } else {
            $resultado = Resultado::create([
                'silabo_id' => $id,
                'resultadoaprendizaje' => $request->resultadoaprendizaje,
                'resultadoperfil' => $request->resultadoperfil,
                'contribucion' => $request->contribucion,
            ]);
            return redirect()->route('resultados.index', $silabo->id);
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
    public function destroy($ids, $id)
    {
        $silabo = Silabos::findOrFail($ids);

        $resultado = Resultado::find($id);
        $resultado->delete();

        return redirect()->route('resultados.index', $silabo->id);
    }
}
