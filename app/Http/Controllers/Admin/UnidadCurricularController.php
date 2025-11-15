<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MateriasDeDocentes;
use App\Models\UnidadCurricular;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class UnidadCurricularController extends Controller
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
        $unidad = UnidadCurricular::all();
        $materiasdedocente = MateriasDeDocentes::all()->where('docente_id', Auth::user()->id)->first();
        return view('pages.admin.unidad.unidad', compact('unidad', 'materiasdedocente'));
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
        $v = Validator::make($request->all(), [
            'nameunidad' => ['required', 'string', 'unique:unidad_curriculars'],
        ]);
        if ($v->fails()) {
            return redirect()->back()->withInput()->withErrors($v->errors());
        } else {
            $nuevaunidad = UnidadCurricular::create([
                'nameunidad' => $request->nameunidad,
                'estado' => "Activo"
            ]);
            return redirect()->route('unidad');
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
        $unidad = UnidadCurricular::all()->where('id', $id);
        return view('pages.admin.unidad.edit', compact('unidad', 'materiasdedocente'));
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
        $unidad = UnidadCurricular::findOrFail($id);
        $unidad->nameunidad = $request->nameunidad;
        $unidad->save();
        return redirect()->route('unidad');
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
            $unidad = UnidadCurricular::find($id);
            $unidad->estado = "Inactivo";
            $unidad->save();
            return redirect()->route('unidad');
        } elseif (isset($_POST['activar'])) {
            $unidad = UnidadCurricular::find($id);
            $unidad->estado = "Activo";
            $unidad->save();
            return redirect()->route('unidad');
        }
    }
}
