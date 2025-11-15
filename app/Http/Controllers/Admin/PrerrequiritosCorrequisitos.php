<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Corequisitos;
use App\Models\Hora;
use App\Models\Materias;
use App\Models\MateriasDeDocentes;
use App\Models\Prerequisitos;
use App\Models\Silabos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class PrerrequiritosCorrequisitos extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function pre($id)
    {
        $silabo = Silabos::all()->where('id', $id)->first();
        $materiasilabo = Materias::all()->where('id', $silabo->materia_id)->first();
        $materiasdedocente = MateriasDeDocentes::all()->where('docente_id', Auth::user()->id)->first();

        $materias = Materias::all()->where('carrera_id', $materiasilabo->carrera_id);
        $prerrequisitos = Prerequisitos::all()->where('silabo_id', $silabo->id);
        $horas = Hora::all()->where('silabo_id', $silabo->id)->first();

        return view('pages.admin.silabos.prerrequisitos', compact('silabo', 'materiasilabo', 'materias', 'prerrequisitos', 'materiasdedocente', 'horas'));
    }
    public function createpre(Request $request, $id)
    {
        $prerrequisitos = Prerequisitos::all()->where('silabo_id', $id)->where('materia_id', $request->materia_id)->first();
        if ($prerrequisitos) {
            $v = Validator::make($request->all(), [
                'materia_id' => ['required', 'unique:prerequisitos'],
            ]);
        } else {
            $v = Validator::make($request->all(), [
                'materia_id' => ['required',],
            ]);
        }
        if ($v->fails()) {
            return redirect()->back()->withInput()->withErrors($v->errors());
        } else {
            $silabo = Silabos::findOrFail($id);
            $createpre = Prerequisitos::create([
                'silabo_id' => $silabo->id,
                'materia_id' => $request->materia_id,
            ]);
            return redirect()->route('silabos.pre', $silabo->id);
        }
    }
    public function quitarpre($ids, $idp)
    {
        $silabo = Silabos::all()->where('id', $ids)->first();
        $materia = Materias::all()->where('id', $silabo->id)->first();
        // $prerequisito = Prerequisitos::all()->where('materia_id', $materia->id)->first();

        $pre = Prerequisitos::find($idp);
        $pre->delete();
        return redirect()->route('silabos.pre', $silabo->id);
    }
    ///////////////////////
    public function co($id)
    {
        $silabo = Silabos::all()->where('id', $id)->first();
        $materiasilabo = Materias::all()->where('id', $silabo->materia_id)->first();

        $materiasdedocente = MateriasDeDocentes::all()->where('docente_id', Auth::user()->id)->first();
        $horas = Hora::all()->where('silabo_id', $silabo->id)->first();

        $materia = Materias::all()->where('id', $silabo->materia_id)->first();
        $materias = Materias::all()->where('carrera_id', $materia->carrera_id);
        $correquisitos = Corequisitos::all()->where('silabo_id', $silabo->id);
        $materiasdedocente = MateriasDeDocentes::all()->where('docente_id', Auth::user()->id)->first();
        return view('pages.admin.silabos.correquisitos', compact('silabo', 'materias', 'materiasilabo', 'correquisitos', 'materiasdedocente', 'horas'));
    }
    public function createco(Request $request, $id)
    {
        $correquisitos = Corequisitos::all()->where('silabo_id', $id)->where('materia_id', $request->materia_id)->first();
        if ($correquisitos) {
            $v = Validator::make($request->all(), [
                'materia_id' => ['required', 'unique:corequisitos'],
            ]);
        } else {
            $v = Validator::make($request->all(), [
                'materia_id' => ['required',],
            ]);
        }
        if ($v->fails()) {
            return redirect()->back()->withInput()->withErrors($v->errors());
        } else {
            $silabo = Silabos::findOrFail($id);
            $createco = Corequisitos::create([
                'silabo_id' => $silabo->id,
                'materia_id' => $request->materia_id,
            ]);
            return redirect()->route('silabos.co', $silabo->id);
        }
    }
    public function quitarco($ids, $idc)
    {
        $silabo = Silabos::all()->where('id', $ids)->first();
        $materia = Materias::all()->where('id', $silabo->id)->first();
        // $correquisito = Corequisitos::all()->where('materia_id', $materia->id)->first();

        $pre = Corequisitos::find($idc);
        $pre->delete();
        return redirect()->route('silabos.co', $silabo->id);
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
