<?php

namespace App\Http\Controllers;

use App\Models\Estrategias;
use App\Models\Hora;
use App\Models\MateriasDeDocentes;
use App\Models\Recurso;
use App\Models\Silabos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class EstrategiasController extends Controller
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
        $recursos = Recurso::all()->where('silabo_id', $id);
        $estrategias = Estrategias::all()->where('silabo_id', $id);
        $horas = Hora::all()->where('silabo_id', $silabo->id)->first();


        return view('pages.admin.silabos.estrategias', compact('materiasdedocente', 'silabo', 'estrategias', 'recursos', 'horas'));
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
        if (isset($_POST['recursobtn'])) {
            $silabo = Silabos::findOrFail($id);
            $recursoselect = Recurso::all()->where('silabo_id', $id)->where('material', $request->material)->where('recurso', $request->recurso)->first();
            if ($recursoselect) {
                $v = Validator::make($request->all(), [
                    'material' => ['required', 'unique:recursos'],
                    'recurso' => ['required', 'unique:recursos'],
                ]);
            } else {
                $v = Validator::make($request->all(), [
                    'material' => ['required',],
                    'recurso' => ['required'],
                ]);
            }
            if ($v->fails()) {
                return redirect()->back()->withInput()->withErrors($v->errors());
            } else {
                $recurso = Recurso::create([
                    'silabo_id' => $id,
                    'material' => $request->material,
                    'recurso' => $request->recurso,
                ]);
                return redirect()->route('estrategias.store', $silabo->id);
            }
        } elseif (isset($_POST['estrategiabtn'])) {
            $silabo = Silabos::findOrFail($id);
            $estrategia = Estrategias::all()->where('silabo_id', $id)->where('estrategia', $request->estrategia)->where('finalidad', $request->finalidad)->first();
            if ($estrategia) {
                $v = Validator::make($request->all(), [
                    'estrategia' => ['required', 'unique:estrategias'],
                    'finalidad' => ['required', 'unique:estrategias'],
                ]);
            } else {
                $v = Validator::make($request->all(), [
                    'estrategia' => ['required',],
                    'finalidad' => ['required'],
                ]);
            }
            if ($v->fails()) {
                return redirect()->back()->withInput()->withErrors($v->errors());
            } else {
                $nuevaestrategia = Estrategias::create([
                    'silabo_id' => $id,
                    'estrategia' => $request->estrategia,
                    'finalidad' => $request->finalidad,
                ]);
                return redirect()->route('estrategias.index', $silabo->id);
            }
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
    public function destroyrecurso($ids, $id)
    {
        $silabo = Silabos::findOrFail($ids);

        $recurso = Recurso::find($id);
        $recurso->delete();

        return redirect()->route('estrategias.index', $silabo->id);
    }
    public function destroyestrategia($ids, $id)
    {
        $silabo = Silabos::findOrFail($ids);

        $estrategia = Estrategias::find($id);
        $estrategia->delete();

        return redirect()->route('estrategias.index', $silabo->id);
    }
}
