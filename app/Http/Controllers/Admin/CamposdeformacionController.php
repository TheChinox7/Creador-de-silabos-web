<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CamposdeFormacion;
use App\Models\MateriasDeDocentes;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class CamposdeformacionController extends Controller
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
        $campos = CamposdeFormacion::all();
        return view('pages.admin.campos.campos', compact('campos', 'materiasdedocente'));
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
            'nameformation' => ['required', 'string', 'unique:camposde_formacions'],
        ]);
        if ($v->fails()) {
            return redirect()->back()->withInput()->withErrors($v->errors());
        } else {
            $nuevocampo = CamposdeFormacion::create([
                'nameformation' => $request->nameformation,
                'estado' => "Activo"
            ]);
            return redirect()->route('campos');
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
        $campo = CamposdeFormacion::all()->where('id', $id)->first();
        return view('pages.admin.campos.edit', compact('campo', 'materiasdedocente'));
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
        $campos = CamposdeFormacion::findOrFail($id);
        $campos->nameformation = $request->nameformation;
        $campos->save();
        return redirect()->route('campos');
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
            $campos = CamposdeFormacion::find($id);
            $campos->estado = "Inactivo";
            $campos->save();
            return redirect()->route('campos');
        } elseif (isset($_POST['activar'])) {
            $campos = CamposdeFormacion::find($id);
            $campos->estado = "Activo";
            $campos->save();
            return redirect()->route('campos');
        }
    }
}
