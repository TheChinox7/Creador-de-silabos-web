<?php

namespace App\Http\Controllers;

use App\Models\Bibliografia;
use App\Models\Hora;
use App\Models\MateriasDeDocentes;
use App\Models\Silabos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use function GuzzleHttp\Promise\all;

class BibliografiaController extends Controller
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
        $bibliografia = Bibliografia::all()->where('silabo_id', $silabo->id)->first();
        $horas = Hora::all()->where('silabo_id', $silabo->id)->first();

        return view('pages.admin.silabos.bibliografias', compact('silabo', 'bibliografia', 'materiasdedocente', 'horas'));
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
        $silabo = Silabos::all()->where('id', $id)->first();
        $bibliografia = Bibliografia::all()->where('silabo_id', $silabo->id)->first();
        if ($bibliografia == null) {
            if (isset($_POST['guardar'])) {
                $bibliografias = Bibliografia::create([
                    'silabo_id' => $silabo->id,
                    'basica' => $request->basica,
                    'complementaria' => $request->complementaria,
                    'webgrafia' => $request->webgrafia,
                ]);
                return redirect()->route('bibliografias.index', $silabo->id);
            }
        } else {
            if (isset($_POST['actualizar'])) {
                $bibliografia = Bibliografia::find($id);
                $bibliografia->basica = $request->basica;
                $bibliografia->complementaria = $request->complementaria;
                $bibliografia->webgrafia = $request->webgrafia;
                $bibliografia->save();
                return redirect()->route('bibliografias.index', $silabo->id);
            }
        }
        // if (isset($_POST['desactivar'])) {
        //     $campos = CamposdeFormacion::find($id);
        //     $campos->estado = "Inactivo";
        //     $campos->save();
        //     return redirect()->route('campos');
        // } elseif (isset($_POST['activar'])) {
        //     $campos = CamposdeFormacion::find($id);
        //     $campos->estado = "Activo";
        //     $campos->save();
        //     return redirect()->route('campos');
        // } elseif (isset($_POST['activar'])) {
        //     $campos = CamposdeFormacion::find($id);
        //     $campos->estado = "Activo";
        //     $campos->save();
        //     return redirect()->route('campos');
        // }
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
