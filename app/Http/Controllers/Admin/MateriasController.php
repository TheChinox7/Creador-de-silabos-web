<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CamposdeFormacion;
use App\Models\Carreras;
use App\Models\Jornadas;
use App\Models\Materias;
use App\Models\MateriasDeDocentes;
use App\Models\Paralelo;
use App\Models\Periodo;
use App\Models\Periodos;
use App\Models\PeriodosParalelos;
use App\Models\PeriodosPorMateria;
use App\Models\UnidadCurricular;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ViewErrorBag;

class MateriasController extends Controller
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
        $materias = Materias::all();
        $carreras = Carreras::all()->where('estado', 'Activo');
        $campos = CamposdeFormacion::all();
        return view('pages.admin.materias.materias', compact('materias', 'carreras', 'campos', 'materiasdedocente'));
    }
    public function materiasporcarrera($id)
    {
        $carreraselect = Carreras::all()->where('id', $id)->first();
        $materias = Materias::all()->where('carrera_id', $id);
        $carreras = Carreras::all()->where('estado', 'Activo');
        $materiasdedocente = MateriasDeDocentes::all()->where('docente_id', Auth::user()->id)->first();
        $campos = CamposdeFormacion::all();
        return view('pages.admin.materias.singlecarrera', compact('materias', 'carreras', 'carreraselect', 'materiasdedocente', 'campos'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $materiasdedocente = MateriasDeDocentes::all()->where('docente_id', Auth::user()->id)->first();
        $carreras = Carreras::all()->where('estado', 'Activo');
        $unidades = UnidadCurricular::all()->where('estado', 'Activo');
        $campos = CamposdeFormacion::all()->where('estado', 'Activo');
        $jornadas = Jornadas::all()->where('estado', 'Activo');
        return view('pages.admin.materias.nuevo', compact('carreras', 'unidades', 'campos', 'jornadas', 'materiasdedocente'));
        // return $paralelosingle;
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
            'namemateria' => ['required', 'string', 'unique:materias'],
            'carrera_id' => ['required'],
            'campo_id' => ['required'],
            'unidad_id' => ['required'],
            'codigomateria' => ['required', 'unique:materias'],
            'horastotales' => ['required'],
            'descripcionmateria' => ['required'],
            'objetivosmateria' => ['required'],
            'resultadosmateria' => ['required'],
        ]);
        if ($v->fails()) {
            return redirect()->back()->withInput()->withErrors($v->errors());
        } else {
            $materia = Materias::create([
                'namemateria' => $request->namemateria,
                'carrera_id' => $request->carrera_id,
                'campo_id' => $request->campo_id,
                'unidad_id' => $request->unidad_id,
                'codigomateria' => $request->codigomateria,
                'horastotales' => $request->horastotales,
                'descripcionmateria' => $request->descripcionmateria,
                'objetivosmateria' => $request->objetivosmateria,
                'resultadosmateria' => $request->resultadosmateria,
                'estado' => "Activo"
            ]);
            $materia = Materias::all()->where('namemateria', $request->namemateria)->first();
            return redirect()->route('editarmateria', $materia->id);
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
        $materia = Materias::all()->where('id', $id)->first();
        $carreras = Carreras::all();
        $unidades = UnidadCurricular::all();
        $camposelect = CamposdeFormacion::all()->where('id', $materia->campo_id)->first();
        $campos = CamposdeFormacion::all();
        $jornadas = Jornadas::all();
        return view('pages.admin.materias.edit', compact('materia', 'carreras', 'unidades', 'camposelect', 'campos', 'jornadas', 'materiasdedocente'));
    }
    public function periodos($id)
    {
        $materiasdedocente = MateriasDeDocentes::all()->where('docente_id', Auth::user()->id)->first();
        $materia = Materias::findOrFail($id);
        $periodosacedemicos = PeriodosParalelos::all()->where('estado', 'Activo');
        $periodos = Periodo::all();
        $paralelos = Paralelo::all();

        $periodospormaterias = PeriodosPorMateria::all()->where('materia_id', $id);
        $periodospormateriaselect = PeriodosPorMateria::all()->where('materia_id', $materia->id);

        return view('pages.admin.materias.periodos', compact('materia', 'periodosacedemicos', 'periodos', 'paralelos', 'periodospormaterias', 'periodospormateriaselect', 'materiasdedocente'));
    }
    public function periodosup(Request $request, $id)
    {
        $materia = Materias::all()->where('id', $id)->first();
        $periodospormaterias = PeriodosPorMateria::all()->where('periodosyparalelos_id', $request->periodosyparalelos_id)->where('materia_id', $materia->id)->first();
        if ($periodospormaterias) {
            $v = Validator::make($request->all(), [
                'periodosyparalelos_id' => ['required', 'unique:periodos_por_materias'],
            ]);
        } else {
            $v = Validator::make($request->all(), [
                'periodosyparalelos_id' => ['required'],
            ]);
        }

        if ($v->fails()) {
            return redirect()->back()->withInput()->withErrors($v->errors());
        } else {
            $materias = PeriodosPorMateria::create([
                'periodosyparalelos_id' => $request->periodosyparalelos_id,
                'materia_id' => $materia->id,
            ]);
            return redirect()->route('periodosmateria', $materia->id);
        }
    }
    public function periododestroy($idp, $idm)
    {
        $materia = Materias::all()->where('id', $idm)->first();
        $periodospormaterias = PeriodosPorMateria::find($idp);
        $periodospormaterias->delete();
        return redirect()->route('periodosmateria', $materia->id);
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
        $materia = Materias::findOrFail($id);
        if ($request->namemateria == $materia->namemateria) {
            if ($request->codigomateria == $materia->codigomateria) {
                $v = Validator::make($request->all(), [
                    'namemateria' => ['required', 'string'],
                    'carrera_id' => ['required'],
                    'campo_id' => ['required'],
                    'unidad_id' => ['required'],
                    'codigomateria' => ['required'],
                    'horastotales' => ['required'],
                    'descripcionmateria' => ['required'],
                    'objetivosmateria' => ['required'],
                    'resultadosmateria' => ['required'],
                ]);
                if ($v->fails()) {
                    return redirect()->back()->withInput()->withErrors($v->errors());
                } else {
                    $materia->namemateria = $request->namemateria;
                    $materia->carrera_id = $request->carrera_id;
                    $materia->campo_id = $request->campo_id;
                    $materia->unidad_id = $request->unidad_id;
                    $materia->codigomateria = $request->codigomateria;
                    $materia->horastotales = $request->horastotales;
                    $materia->descripcionmateria = $request->descripcionmateria;
                    $materia->objetivosmateria = $request->objetivosmateria;
                    $materia->resultadosmateria = $request->resultadosmateria;
                    $materia->save();
                    return redirect()->route('editarmateria', $materia->id);
                }
            } else {
                $v = Validator::make($request->all(), [
                    'namemateria' => ['required', 'string'],
                    'carrera_id' => ['required'],
                    'campo_id' => ['required'],
                    'unidad_id' => ['required'],
                    'codigomateria' => ['required', 'unique:materias'],
                    'horastotales' => ['required'],
                    'descripcionmateria' => ['required'],
                    'objetivosmateria' => ['required'],
                    'resultadosmateria' => ['required'],
                ]);
                if ($v->fails()) {
                    return redirect()->back()->withInput()->withErrors($v->errors());
                } else {
                    $materia->namemateria = $request->namemateria;
                    $materia->carrera_id = $request->carrera_id;
                    $materia->campo_id = $request->campo_id;
                    $materia->unidad_id = $request->unidad_id;
                    $materia->codigomateria = $request->codigomateria;
                    $materia->horastotales = $request->horastotales;
                    $materia->descripcionmateria = $request->descripcionmateria;
                    $materia->objetivosmateria = $request->objetivosmateria;
                    $materia->resultadosmateria = $request->resultadosmateria;
                    $materia->save();
                    return redirect()->route('editarmateria', $materia->id);
                }
            }
        } else {
            if ($request->codigomateria == $materia->codigomateria) {
                $v = Validator::make($request->all(), [
                    'namemateria' => ['required', 'string', 'unique:materias'],
                    'carrera_id' => ['required'],
                    'campo_id' => ['required'],
                    'unidad_id' => ['required'],
                    'codigomateria' => ['required'],
                    'horastotales' => ['required'],
                    'descripcionmateria' => ['required'],
                    'objetivosmateria' => ['required'],
                    'resultadosmateria' => ['required'],
                ]);
                if ($v->fails()) {
                    return redirect()->back()->withInput()->withErrors($v->errors());
                } else {
                    $materia->namemateria = $request->namemateria;
                    $materia->carrera_id = $request->carrera_id;
                    $materia->campo_id = $request->campo_id;
                    $materia->unidad_id = $request->unidad_id;
                    $materia->codigomateria = $request->codigomateria;
                    $materia->horastotales = $request->horastotales;
                    $materia->descripcionmateria = $request->descripcionmateria;
                    $materia->objetivosmateria = $request->objetivosmateria;
                    $materia->resultadosmateria = $request->resultadosmateria;
                    $materia->save();
                    return redirect()->route('editarmateria', $materia->id);
                }
            } else {
                $v = Validator::make($request->all(), [
                    'namemateria' => ['required', 'string', 'unique:materias'],
                    'carrera_id' => ['required'],
                    'campo_id' => ['required'],
                    'unidad_id' => ['required'],
                    'codigomateria' => ['required', 'unique:materias'],
                    'horastotales' => ['required'],
                    'descripcionmateria' => ['required'],
                    'objetivosmateria' => ['required'],
                    'resultadosmateria' => ['required'],
                ]);
                if ($v->fails()) {
                    return redirect()->back()->withInput()->withErrors($v->errors());
                } else {
                    $materia->namemateria = $request->namemateria;
                    $materia->carrera_id = $request->carrera_id;
                    $materia->campo_id = $request->campo_id;
                    $materia->unidad_id = $request->unidad_id;
                    $materia->codigomateria = $request->codigomateria;
                    $materia->horastotales = $request->horastotales;
                    $materia->descripcionmateria = $request->descripcionmateria;
                    $materia->objetivosmateria = $request->objetivosmateria;
                    $materia->resultadosmateria = $request->resultadosmateria;
                    $materia->save();
                    return redirect()->route('editarmateria', $materia->id);
                }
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
            $materia = Materias::findOrFail($id);
            $materia->estado = "Inactivo";
            $materia->save();
            return redirect()->route('materias');
        } elseif (isset($_POST['activar'])) {
            $materia = Materias::findOrFail($id);
            $materia->estado = "Activo";
            $materia->save();
            return redirect()->route('materias');
        }
    }
}
