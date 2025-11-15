<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jornadas;
use App\Models\MateriasDeDocentes;
use App\Models\Modalidades;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class VariosController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function modalidades()
    {
        $modalidad = Modalidades::all();
        $materiasdedocente = MateriasDeDocentes::all()->where('docente_id', Auth::user()->id)->first();
        return view('pages.admin.varios.varios', compact('modalidad', 'materiasdedocente'));
    }
    public function jornadas()
    {
        $jornada = Jornadas::all();
        $materiasdedocente = MateriasDeDocentes::all()->where('docente_id', Auth::user()->id)->first();
        return view('pages.admin.varios.varios', compact('jornada', 'materiasdedocente'));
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
    public function storemodalidades(Request $request)
    {
        $v = Validator::make($request->all(), [
            'namemodalidad' => ['required', 'string', 'unique:modalidades'],
        ]);
        if ($v->fails()) {
            return redirect()->back()->withInput()->withErrors($v->errors());
        } else {
            $nuevaunidad = Modalidades::create([
                'namemodalidad' => $request->namemodalidad,
                'estado' => "Activo"
            ]);
            return redirect()->route('modalidades');
        }
        
    }
    
    public function storejornadas(Request $request)
    {
        $v = Validator::make($request->all(), [
            'namejornada' => ['required', 'string', 'unique:jornadas'],
        ]);
        if ($v->fails()) {
            return redirect()->back()->withInput()->withErrors($v->errors());
        } else {
            $nuevaunidad = Jornadas::create([
                'namejornada' => $request->namejornada,
                'estado' => "Activo"
            ]);
            return redirect()->route('jornadas');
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
    public function editmodalidad($id)
    {
        $materiasdedocente = MateriasDeDocentes::all()->where('docente_id', Auth::user()->id)->first();
        $modalidades = Modalidades::all()->where('id', $id);
        return view('pages.admin.varios.edit', compact('modalidades', 'materiasdedocente'));
    }
    public function editjornada($id)
    {
        $materiasdedocente = MateriasDeDocentes::all()->where('docente_id', Auth::user()->id)->first();
        $jornadas = Jornadas::all()->where('id', $id);
        return view('pages.admin.varios.edit', compact('jornadas', 'materiasdedocente'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function updatemodalidad(Request $request, $id)
    {
        $modalidad = Modalidades::findOrFail($id);
        $modalidad->namemodalidad = $request->namemodalidad;
        $modalidad->save();
        return redirect()->route('modalidades');
    }
    public function updatejornada(Request $request, $id)
    {
        $jornada = Jornadas::findOrFail($id);
        $jornada->namejornada = $request->namejornada;
        $jornada->save();
        return redirect()->route('jornadas');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroymodalidades($id)
    {
        if (isset($_POST['desactivar'])) {
            $modalidad = Modalidades::find($id);
            $modalidad->estado = "Inactivo";
            $modalidad->save();
            return redirect()->route('modalidades');
        } elseif (isset($_POST['activar'])) {
            $modalidad = Modalidades::find($id);
            $modalidad->estado = "Activo";
            $modalidad->save();
            return redirect()->route('modalidades');
        }
    }
    public function destroyjornadas($id)
    {
        if (isset($_POST['desactivar'])) {
            $jornada = Jornadas::find($id);
            $jornada->estado = "Inactivo";
            $jornada->save();
            return redirect()->route('jornadas');
        } elseif (isset($_POST['activar'])) {
            $jornada = Jornadas::find($id);
            $jornada->estado = "Activo";
            $jornada->save();
            return redirect()->route('jornadas');
        }
    }
}
