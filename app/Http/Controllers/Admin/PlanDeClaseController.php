<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Carreras;
use App\Models\Ciclos;
use App\Models\Contenido;
use App\Models\Hora;
use App\Models\Materias;
use App\Models\MateriasDeDocentes;
use App\Models\Paralelo;
use App\Models\Periodo;
use App\Models\PeriodosParalelos;
use App\Models\PeriodosPorMateria;
use App\Models\PlanDeClase;
use App\Models\Resultado;
use App\Models\Silabos;
use App\Models\TemasDePlan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PlanDeClaseController extends Controller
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
    public function index($id)
    {
        $materiasdedocente = MateriasDeDocentes::all()->where('docente_id', Auth::user()->id)->first();
        $silabo = Silabos::all()->where('id', $id)->first();
        $planes = PlanDeClase::all()->where('silabo_id', $silabo->id);
        $plan = PlanDeClase::all()->where('silabo_id', $silabo->id)->first();
        $usuario = User::all()->where('id', $materiasdedocente->docente_id)->first();
        $horas = Hora::all()->where('silabo_id', $silabo->id)->first();


        $materia = Materias::all()->where('id', $silabo->materia_id)->first();
        $carrera = Carreras::all()->where('id', $materia->carrera_id)->first();

        $periodos = PeriodosPorMateria::all()->where('id', $silabo->periodo_id)->first();
        $periodoyparalelo = PeriodosParalelos::all()->where('id', $periodos->periodosyparalelos_id)->first();
        $periodo = Periodo::all()->where('id', $periodoyparalelo->periodo_id)->first();
        $paralelo = Paralelo::all()->where('id', $periodoyparalelo->paralelo_id)->first();

        $ciclos = Ciclos::all()->sortByDesc('created_at');

        $materias = Materias::all();
        return view('pages.admin.plandeclase.plan', compact('materiasdedocente', 'silabo', 'planes', 'plan', 'materia', 'carrera', 'periodo', 'paralelo', 'ciclos', 'usuario', 'horas'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($id)
    {
        $silabo = Silabos::all()->where('id', $id)->first();
        $materia = Materias::all()->where('id', $silabo->materia_id)->first();
        $carrera = Carreras::all()->where('id', $materia->carrera_id)->first();
        $numero_plan = 1;
        for ($i = 0; $i < $carrera->semanasdeclasecarrera; $i++) {
            $nuevosilabo = PlanDeClase::create([
                'silabo_id' => $id,
                'numero_plan' => $numero_plan++,
            ]);
        }
        return redirect()->route('silabos.edit', $silabo->id);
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
    public function edit($id, $idp)
    {
        $materiasdedocente = MateriasDeDocentes::all()->where('docente_id', Auth::user()->id)->first();
        $silabo = Silabos::all()->where('id', $id)->first();
        $planes = PlanDeClase::all()->where('silabo_id', $silabo->id);
        $plan = PlanDeClase::all()->where('id', $idp)->first();
        $contenidos = Contenido::all()->where('silabo_id', $silabo->id)->sortBy('fechainicio');
        $resultados = Resultado::all()->where('silabo_id', $silabo->id);
        $temasdeplan = TemasDePlan::all()->where('plan_id', $plan->id);
        return view('pages.admin.plandeclase.edit', compact('materiasdedocente', 'silabo', 'planes', 'plan', 'contenidos', 'resultados', 'temasdeplan'));
    }
    public function addcont($idc, $id, $idp,)
    {
        $materiasdedocente = MateriasDeDocentes::all()->where('docente_id', Auth::user()->id)->first();
        $silabo = Silabos::all()->where('id', $id)->first();
        $planes = PlanDeClase::all()->where('silabo_id', $silabo->id);
        $plan = PlanDeClase::all()->where('id', $idp)->first();
        $contenidos = Contenido::all()->where('silabo_id', $silabo->id)->sortBy('fechainicio');
        $resultados = Resultado::all()->where('silabo_id', $silabo->id);
        return view('pages.admin.plandeclase.edit', compact('materiasdedocente', 'silabo', 'planes', 'plan', 'contenidos', 'resultados'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id, $idp,)
    {
        $silabo = Silabos::all()->where('id', $id)->first();
        // $plandeclase = PlanDeClase::all()->where('id', $idp)->first();
        $plandeclase = PlanDeClase::findOrFail($idp);
        $plandeclase->fechadesde_plan = $request->fechadesde_plan;
        $plandeclase->fechahasta_plan = $request->fechahasta_plan;
        $plandeclase->titulouni_plan = $request->titulouni_plan;
        $plandeclase->resultados_plan = $request->resultados_plan;
        $plandeclase->objetivos_plan = $request->objetivos_plan;
        $plandeclase->tecnica_plan = $request->tecnica_plan;
        $plandeclase->instrumento_plan = $request->instrumento_plan;
        $plandeclase->save();
        return back();
    }
    public function add($idt, $idp)
    {
        $plan = PlanDeClase::all()->where('id', $idp)->first();
        $temas = Contenido::all()->where('id', $idt)->first();
        $nuevotema = TemasDePlan::create([
            'contenido_id' => $plan->id,
            'plan_id' => $temas->id,
        ]);

        return back();
    }
    public function delete($idtp)
    {
        DB::table('temas_de_plans')->where('id', $idtp)->delete();
        return back();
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
    public function print($id)
    {
        $materiasdedocente = MateriasDeDocentes::all()->where('docente_id', Auth::user()->id)->first();
        $silabo = Silabos::all()->where('id', $id)->first();
        $planes = PlanDeClase::all()->where('silabo_id', $silabo->id);
        $plan = PlanDeClase::all()->where('silabo_id', $silabo->id)->first();
        $usuario = User::all()->where('id', $materiasdedocente->docente_id)->first();
        $horas = Hora::all()->where('silabo_id', $silabo->id)->first();
        $materiasilabo = Materias::all()->where('id', $silabo->materia_id)->first();


        $materia = Materias::all()->where('id', $silabo->materia_id)->first();
        $carrera = Carreras::all()->where('id', $materia->carrera_id)->first();

        $periodos = PeriodosPorMateria::all()->where('id', $silabo->periodo_id)->first();
        $periodoyparalelo = PeriodosParalelos::all()->where('id', $periodos->periodosyparalelos_id)->first();
        $periodo = Periodo::all()->where('id', $periodoyparalelo->periodo_id)->first();
        $paralelo = Paralelo::all()->where('id', $periodoyparalelo->paralelo_id)->first();

        $cicloacademico = Ciclos::all()->where('id', $silabo->ciclo_id)->first();

        $materias = Materias::all();
        $contenidos = Contenido::all()->where('silabo_id', $silabo->id)->sortBy('fechainicio');


        return \PDF::loadView('pages.admin.plandeclase.formato', compact('materiasilabo', 'materiasdedocente', 'silabo', 'planes', 'plan', 'materia', 'carrera', 'periodo', 'paralelo', 'cicloacademico', 'usuario', 'horas', 'contenidos'))
            ->setPaper('a4', 'landscape')
            ->stream('PlanDeClase.pdf');
    }
}
