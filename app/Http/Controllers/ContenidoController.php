<?php

namespace App\Http\Controllers;

use App\Models\Contenido;
use App\Models\Hora;
use App\Models\Materias;
use App\Models\MateriasDeDocentes;
use App\Models\Silabos;
use App\Models\Unidades;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ContenidoController extends Controller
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
        $materia = Materias::all()->where('id', $silabo->materia_id)->first();
        $contenidos = Contenido::all()->where('silabo_id', $silabo->id)->sortBy('fechainicio');
        $ultimo = Contenido::all()->where('silabo_id', $silabo->id)->last();

        $horas = Hora::all()->where('silabo_id', $silabo->id)->first();
        // return $horas;
        return view('pages.admin.silabos.contenido', compact('silabo', 'horas', 'contenidos', 'materia', 'ultimo', 'materiasdedocente'));
    }
    public function asignarhoras(Request $request, $id)
    {
        $silabo = Silabos::findOrFail($id);
        $totalhoras = $request->totalhorasdocencia + $request->totalhoraspractica + $request->totalhorasautonomas;
        $asignarhoras = Hora::create([
            'silabo_id' => $silabo->id,
            'totalhorasdocencia' => $request->totalhorasdocencia,
            'totalhoraspractica' => $request->totalhoraspractica,
            'totalhorasautonomas' => $request->totalhorasautonomas,
            'totalhorassilabo' => $totalhoras,
        ]);
        return redirect()->route('silabos.contenido', $silabo->id);
    }
    public function addcontenido(Request $request, $id)
    {
        $silabo = Silabos::findOrFail($id);
        $contenido = Contenido::all()->where('silabo_id', $silabo->id)->where('fechainicio', $request->fechainicio)->first();
        if ($contenido) {
            $v = Validator::make($request->all(), [
                'fechainicio' => ['required', 'unique:contenidos'],
            ]);
        } else {
            $v = Validator::make($request->all(), [
                'fechainicio' => ['required'],
            ]);
        }
        if ($v->fails()) {
            return redirect()->back()->withInput()->withErrors($v->errors());
        } else {
            $createcontenido = Contenido::create([
                'silabo_id' => $id,
                'fechainicio' => $request->fechainicio,
                'horainicio' => $request->horainicio,
                'horafin' => $request->horafin,
                'tema' => $request->tema,
                'material' => $request->material,
                'horasdocencia' => $request->horasdocencia,
                'horaspractica' => $request->horaspractica,
                'horasautonomas' => $request->horasautonomas,
            ]);
            return redirect()->route('silabos.contenido', $silabo->id);
        }
    }
    public function editcontenido(Request $request, $id)
    {
        if (isset($_POST['delete'])) {
            $contenido = Contenido::findOrFail($id);
            $silabo = Silabos::all()->where('id', $contenido->silabo_id)->first();
            $contenido->delete();
            return redirect()->route('silabos.contenido', $silabo->id)->with('eliminar', 'contenido');
        } elseif (isset($_POST['update'])) {
            $contenido = Contenido::findOrFail($id);
            $contenido->fechainicio = $request->fechainicio;
            $contenido->horainicio = $request->horainicio;
            $contenido->horafin = $request->horafin;
            $contenido->tema = $request->tema;
            $contenido->material = $request->material;
            $contenido->horasdocencia = $request->horasdocencia;
            $contenido->horaspractica = $request->horaspractica;
            $contenido->horasautonomas = $request->horasautonomas;
            $contenido->save();

            $silabo = Silabos::all()->where('id', $contenido->silabo_id)->first();
            return redirect()->route('silabos.contenido', $silabo->id)->with('editar', 'contenido');
        }
    }
    public function editarhoras(Request $request, $idh, $ids)
    {
        $totalhoras = $request->totalhorasdocencia + $request->totalhoraspractica + $request->totalhorasautonomas;
        
        $horas = Hora::findOrFail($idh);
        $horas->totalhorasdocencia = $request->totalhorasdocencia;
        $horas->totalhoraspractica = $request->totalhoraspractica;
        $horas->totalhorasautonomas = $request->totalhorasautonomas;
        $horas->totalhorassilabo = $totalhoras;
        $horas->save();

        $silabo = Silabos::findOrFail($ids);
        return redirect()->route('silabos.contenido', $silabo->id)->with('editado', 'horas');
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
