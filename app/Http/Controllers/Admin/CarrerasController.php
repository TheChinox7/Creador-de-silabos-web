<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CamposdeFormacion;
use App\Models\Carreras;
use App\Models\MateriasDeDocentes;
use App\Models\Modalidades;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class CarrerasController extends Controller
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
        $carreras = Carreras::all();
        $campos = CamposdeFormacion::all();
        $modalidades = Modalidades::all();
        $materiasdedocente = MateriasDeDocentes::all()->where('docente_id', Auth::user()->id)->first();
        return view('pages.admin.carreras.carreras', compact('carreras', 'campos', 'modalidades', 'materiasdedocente'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $materiasdedocente = MateriasDeDocentes::all()->where('docente_id', Auth::user()->id)->first();
        $campos = CamposdeFormacion::all()->where('estado', 'Activo');
        $modalidades = Modalidades::all()->where('estado', 'Activo');
        return view('pages.admin.carreras.nuevo', compact('campos', 'modalidades', 'materiasdedocente'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $imagenbanner = $request->file('urlbanner');
        $v = Validator::make($request->all(), [
            'namecarrera' => ['required', 'string', 'unique:carreras'],
            'modalidad_id' => ['required'],
            'semanasdeclasecarrera' => ['required'],
            'urlbanner' => ['required'],
            'semanasdeclasecarrera' => ['required'],
        ]);
        if ($v->fails()) {
            return redirect()->back()->withInput()->withErrors($v->errors());
        } else {
            $carrera = Carreras::create([
                'namecarrera' => $request->namecarrera,
                'modalidad_id' => $request->modalidad_id,
                'semanasdeclasecarrera' => $request->semanasdeclasecarrera,
                'estado' => "Activo"
            ]);
            $carrera = Carreras::all()->where('namecarrera', $request->namecarrera)->first();
            $nombre = Str::slug(time() . " " . $imagenbanner->getClientOriginalName()) . '.' . $imagenbanner->getClientOriginalExtension();
            $ruta = public_path() . '/imagenes/carrera/' . $carrera->id . '/';
            $imagenbanner->move($ruta, $nombre);

            $carrera->urlbanner = '/imagenes/carrera/' . $carrera->id . '/' . $nombre;
            $carrera->save();
            return redirect()->route('carreras');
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
        $carreras = Carreras::all()->where('id', $id);
        $campos = CamposdeFormacion::all()->where('estado', 'Activo');
        $modalidades = Modalidades::all()->where('estado', 'Activo');
        return view('pages.admin.carreras.edit', compact('carreras', 'campos', 'modalidades', 'materiasdedocente'));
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
        $carreraconsulta = Carreras::all()->where('id', $id)->first();

        if ($carreraconsulta->namecarrera == $request->namecarrera) {
            $v = Validator::make($request->all(), [
                'namecarrera' => ['required', 'string'],
                'modalidad_id' => ['required'],
                'semanasdeclasecarrera' => ['required'],
            ]);
        } else {
            $v = Validator::make($request->all(), [
                'namecarrera' => ['required', 'string', 'unique:carreras'],
                'modalidad_id' => ['required'],
                'semanasdeclasecarrera' => ['required'],
            ]);
        }
        if ($v->fails()) {
            return redirect()->back()->withInput()->withErrors($v->errors());
        } else {
            if ($request->hasFile('urlbanner')) {
                $imagenbanner = $request->file('urlbanner');
                $carrera = Carreras::findOrFail($id);
                $carrera->namecarrera = $request->namecarrera;
                $carrera->modalidad_id = $request->modalidad_id;
                $carrera->semanasdeclasecarrera = $request->semanasdeclasecarrera;

                $carreraselect = Carreras::findOrFail($id);
                $nombre = Str::slug(time() . " " . $imagenbanner->getClientOriginalName()) . '.' . $imagenbanner->getClientOriginalExtension();
                $ruta = public_path() . '/imagenes/carrera/' . $carreraselect->id . '/';
                $imagenbanner->move($ruta, $nombre);

                $carrera->urlbanner = '/imagenes/carrera/' . $carrera->id . '/' . $nombre;
                $carrera->save();
                return redirect()->route('carreras');
            } else {
                $carrera = Carreras::findOrFail($id);
                $carrera->namecarrera = $request->namecarrera;
                $carrera->modalidad_id = $request->modalidad_id;
                $carrera->semanasdeclasecarrera = $request->semanasdeclasecarrera;
                $carrera->save();
                return redirect()->route('carreras');
            }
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
            $carrera = Carreras::find($id);
            $carrera->estado = "Inactivo";
            $carrera->save();
            return redirect()->route('carreras');
        } elseif (isset($_POST['activar'])) {
            $carrera = Carreras::find($id);
            $carrera->estado = "Activo";
            $carrera->save();
            return redirect()->route('carreras');
        }
    }
}
