<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bibliografia;
use App\Models\CamposdeFormacion;
use App\Models\Carreras;
use App\Models\Ciclos;
use App\Models\Contenido;
use App\Models\Corequisitos;
use App\Models\Estrategias;
use App\Models\Hora;
use App\Models\Jornadas;
use App\Models\Materias;
use App\Models\MateriasDeDocentes;
use App\Models\Modalidades;
use App\Models\Paralelo;
use App\Models\Periodo;
use App\Models\Periodos;
use App\Models\PeriodosParalelos;
use App\Models\PeriodosPorMateria;
use App\Models\PlanDeClase;
use App\Models\Prerequisitos;
use App\Models\Recurso;
use App\Models\Resultado;
use App\Models\Silabos;
use App\Models\UnidadCurricular;
use App\Models\User;
use Dompdf\Dompdf;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use PDF;
use Spatie\Permission\Models\Role;

class SilabosController extends Controller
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
        $silabos = Silabos::all()->where('usuario_id', Auth::user()->id)->sortByDesc('created_at');
        $ciclos = Ciclos::all();
        $materiasdedocentes = MateriasDeDocentes::all()->where('docente_id', Auth::user()->id);
        $materias = Materias::all();

        $periodosgeneral = PeriodosPorMateria::all();
        $periodosyparalelos = PeriodosParalelos::all();
        $periodos = Periodo::all();
        $paralelos = Paralelo::all();
        // $periodos = PeriodosPorMateria::all()->where('id', $silabo->periodo_id)->first();
        // $periodoyparalelo = PeriodosParalelos::all()->where('id', $periodos->periodosyparalelos_id)->first();
        // $periodo = Periodo::all()->where('id', $periodoyparalelo->periodo_id)->first();
        // $paralelo = Paralelo::all()->where('id', $periodoyparalelo->paralelo_id)->first();
        return view('pages.admin.silabos.silabos', compact('silabos', 'ciclos', 'materiasdedocentes', 'materias', 'periodosgeneral', 'periodosyparalelos', 'periodos', 'paralelos', 'materiasdedocente'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $ciclos = Ciclos::all()->where('estado', 'Activo')->sortByDesc('created_at');
        $materiasdedocentes = MateriasDeDocentes::all()->where('docente_id', Auth::user()->id);
        $materias = Materias::all();

        $periodosacedemicos = DB::table('periodos_paralelos')->get();
        $periodos = Periodo::all();
        $paralelos = Paralelo::all();

        $materiasdedocente = MateriasDeDocentes::all()->where('docente_id', Auth::user()->id)->first();

        return view('pages.admin.silabos.nuevo', compact('ciclos', 'materiasdedocentes', 'materias', 'periodosacedemicos', 'periodos', 'paralelos', 'materiasdedocente'));
    }
    public function comprobar(Request $request)
    {
        $materias = Materias::all()->where('id', $request->materia_id)->first();
        $ciclos = Ciclos::all()->where('id', $request->ciclo_id)->first();

        $periodosacedemicos = PeriodosPorMateria::all()->where('materia_id', $materias->id);
        $periodosyparalelos = PeriodosParalelos::all();
        $periodos = Periodo::all();
        $paralelos = Paralelo::all();
        $silabos = Silabos::all();

        $jornadas = Jornadas::all()->where('estado', 'Activo');

        $materiasdedocente = MateriasDeDocentes::all()->where('docente_id', Auth::user()->id)->first();

        return view('pages.admin.silabos.nuevo2', compact('ciclos', 'periodosyparalelos', 'materias', 'periodosacedemicos', 'periodos', 'paralelos', 'jornadas', 'materiasdedocente', 'silabos'));
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // return $request;
        $silabos = Silabos::all()->where('ciclo_id', $request->ciclo_id)->where('materia_id', $request->materia_id)->where('periodo_id', $request->periodo_id)->where('diasalasemana', $request->diasalasemana)->first();
        if ($silabos) {
            $v = Validator::make($request->all(), [
                'ciclo_id' => ['required', 'unique:silabos'],
                'materia_id' => ['required', 'unique:silabos'],
                'periodo_id' => ['required', 'unique:silabos'],
                'diasalasemana' => ['required'],
            ]);
        } else {
            $v = Validator::make($request->all(), [
                'ciclo_id' => ['required'],
                'materia_id' => ['required'],
                'periodo_id' => ['required'],
                'diasalasemana' => ['required'],
            ]);
        }

        if ($v->fails()) {
            return redirect()->back()->withInput()->withErrors($v->errors());
        } else {
            $nuevosilabo = Silabos::create([
                'ciclo_id' => $request->ciclo_id,
                'usuario_id' => Auth::user()->id,
                'periodo_id' => $request->periodo_id,
                'jornada_id' => $request->jornada_id,
                'materia_id' => $request->materia_id,
                'diasalasemana' => $request->diasalasemana,
                'estado' => 'No',
            ]);
            $silabo = Silabos::all()->where('ciclo_id', $request->ciclo_id)->where('materia_id', $request->materia_id)->where('periodo_id', $request->periodo_id)->where('diasalasemana', $request->diasalasemana)->first();
            return redirect()->route('silabos.edit', $silabo->id);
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
        $silabo = Silabos::all()->where('id', $id)->first();
        $materia = Materias::all()->where('id', $silabo->materia_id)->first();
        $carrera = Carreras::all()->where('id', $materia->carrera_id)->first();
        $campo = CamposdeFormacion::all()->where('id', $materia->campo_id)->first();
        $ciclos = Ciclos::all()->sortByDesc('created_at');
        $materiasdedocentes = MateriasDeDocentes::all()->where('docente_id', Auth::user()->id);
        $materias = Materias::all();

        $periodos = PeriodosPorMateria::all()->where('id', $silabo->periodo_id)->first();
        $periodoyparalelo = PeriodosParalelos::all()->where('id', $periodos->periodosyparalelos_id)->first();
        $periodo = Periodo::all()->where('id', $periodoyparalelo->periodo_id)->first();
        $paralelo = Paralelo::all()->where('id', $periodoyparalelo->paralelo_id)->first();
        $jornada = Jornadas::all()->where('id', $silabo->jornada_id)->first();
        $horas = Hora::all()->where('silabo_id', $silabo->id)->first();


        $materiasdedocente = MateriasDeDocentes::all()->where('docente_id', Auth::user()->id)->first();

        return view('pages.admin.silabos.edit', compact('carrera', 'materia', 'campo', 'silabo', 'ciclos', 'materiasdedocentes', 'materias', 'periodo', 'paralelo', 'materiasdedocente', 'jornada', 'horas'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update($id)
    {
        $silabos = Silabos::findOrFail($id);
        $silabos->estado = 'Si';
        $silabos->save();
        return redirect()->route('plan.create', $silabos->id);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $silabo = Silabos::findOrFail($id);
        $prerequisitos = Prerequisitos::all()->where('silabo_id', $silabo->id);
        foreach ($prerequisitos as $prerequisito) {
            DB::table('prerequisitos')->where('silabo_id', $silabo->id)->delete();
        }
        $correquisitos = Corequisitos::all()->where('silabo_id', $silabo->id);
        foreach ($correquisitos as $correquisito) {
            DB::table('corequisitos')->where('silabo_id', $silabo->id)->delete();
        }
        $horas = Hora::all()->where('silabo_id', $silabo->id);
        foreach ($horas as $hora) {
            DB::table('horas')->where('silabo_id', $silabo->id)->delete();
        }
        $contenidos = Contenido::all()->where('silabo_id', $silabo->id)->sortBy('fechainicio');
        foreach ($contenidos as $contenido) {
            DB::table('contenidos')->where('silabo_id', $silabo->id)->delete();
        }
        $bibliografias = Bibliografia::all()->where('silabo_id', $silabo->id);
        foreach ($bibliografias as $bibliografia) {
            DB::table('bibliografias')->where('silabo_id', $silabo->id)->delete();
        }
        $estrategias = Estrategias::all()->where('silabo_id', $id);
        foreach ($estrategias as $estrategia) {
            DB::table('estrategias')->where('silabo_id', $silabo->id)->delete();
        }
        $recursos = Recurso::all()->where('silabo_id', $id);
        foreach ($recursos as $recurso) {
            DB::table('recursos')->where('silabo_id', $silabo->id)->delete();
        }
        $resultados = Resultado::all()->where('silabo_id', $id);
        foreach ($resultados as $resultados) {
            DB::table('resultados')->where('silabo_id', $silabo->id)->delete();
        }
        $planes = PlanDeClase::all()->where('silabo_id', $id);
        foreach ($planes as $plan) {
            DB::table('plan_de_clases')->where('silabo_id', $silabo->id)->delete();
        }
        DB::table('silabos')->where('id', $silabo->id)->delete();
        return redirect()->route('silabos');
    }


    public function print($id)
    {
        $silabo = Silabos::all()->where('id', $id)->first();
        $materiasilabo = Materias::all()->where('id', $silabo->materia_id)->first();
        $carrera = Carreras::all()->where('id', $materiasilabo->carrera_id)->first();
        $campo = CamposdeFormacion::all()->where('id', $materiasilabo->campo_id)->first();
        $modalidad = Modalidades::all()->where('id', $carrera->modalidad_id)->first();
        $jornada = Jornadas::all()->where('id', $silabo->jornada_id)->first();

        $materiadedocente = MateriasDeDocentes::all()->where('materia_id', $materiasilabo->id)->first();
        $usuario = User::all()->where('id', $materiadedocente->docente_id)->first();

        $unidadcurricular = UnidadCurricular::all()->where('id', $materiasilabo->unidad_id)->first();

        $cicloacademico = Ciclos::all()->where('id', $silabo->ciclo_id)->first();

        $contenidos = Contenido::all()->where('silabo_id', $silabo->id)->sortBy('fechainicio');
        $horas = Hora::all()->where('silabo_id', $silabo->id)->first();


        $materias = Materias::all();
        $prerequisitos = Prerequisitos::all()->where('silabo_id', $silabo->id);
        $correquisitos = Corequisitos::all()->where('silabo_id', $silabo->id);

        $periodos = PeriodosPorMateria::all()->where('id', $silabo->periodo_id)->first();
        $periodoyparalelo = PeriodosParalelos::all()->where('id', $periodos->periodosyparalelos_id)->first();
        $periodo = Periodo::all()->where('id', $periodoyparalelo->periodo_id)->first();
        $paralelo = Paralelo::all()->where('id', $periodoyparalelo->paralelo_id)->first();

        $bibliografia = Bibliografia::all()->where('silabo_id', $silabo->id)->first();

        $estrategias = Estrategias::all()->where('silabo_id', $id);
        $recursos = Recurso::all()->where('silabo_id', $id);
        $resultados = Resultado::all()->where('silabo_id', $id);

        $rol = Role::all()->where('id', '2')->first();
        $roles = DB::table('model_has_roles')->where('role_id', 2)->first();
        $usuariocordinador = User::all()->where('id', $roles->model_id)->first();

        // return [$usuariocordinador];
        return \PDF::setOptions(['isHtml5ParserEnabled' => TRUE, 'isRemoteEnabled' => TRUE])->loadView('pages.admin.silabos.formato', compact('silabo', 'materiasilabo', 'carrera', 'campo', 'modalidad', 'usuario', 'unidadcurricular', 'cicloacademico', 'contenidos', 'periodo', 'paralelo', 'horas', 'materias', 'prerequisitos', 'correquisitos', 'bibliografia', 'estrategias', 'resultados', 'jornada', 'recursos', 'usuariocordinador'))
            ->setPaper('a4', 'landscape')
            ->stream('Silabo.pdf');
    }
}
