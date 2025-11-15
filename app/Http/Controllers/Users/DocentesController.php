<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Models\ImagenesPerfil;
use App\Models\Materias;
use App\Models\MateriasDeDocentes;
use App\Models\PerfilImagen;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Str;

use function PHPUnit\Framework\isEmpty;

class DocentesController extends Controller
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
        $rol = Role::all()->where('id', '3')->first();
        $roles = DB::table('model_has_roles')->where('role_id', $rol->id)->get();
        $usuarios = User::all()->sortByDesc('created_at')->where('estado', 'Activo');
        return view('pages.admin.usuarios.docentes.docentes', compact('usuarios', 'roles', 'materiasdedocente'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $materiasdedocente = MateriasDeDocentes::all()->where('docente_id', Auth::user()->id)->first();
        return view('pages.admin.usuarios.docentes.nuevo', compact('materiasdedocente'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $imagenperfil = $request->file('file');
        $v = Validator::make($request->all(), [
            'name' => ['required', 'string'],
            'lastname' => ['required', 'string'],
            'document' => ['required', 'unique:users,document', 'string', 'min:10', 'max:10'],
            'telefono' => ['required', 'string', 'min:10', 'max:10'],
            'email' => ['required', 'unique:users,email', 'string'],
            'password' => ['required', 'string', 'min:8'],
        ]);
        if ($v->fails()) {
            return redirect()->back()->withInput()->withErrors($v->errors());
        } else {
            if ($request->hasFile('file')) {
                $nuevodocente = User::create([
                    'name' => $request->name,
                    'lastname' => $request->lastname,
                    'document' => $request->document,
                    'tituloacademico' => $request->tituloacademico,
                    'telefono' => $request->telefono,
                    'email' => $request->email,
                    'password' => Hash::make($request->password),
                    'estado' => "Activo",
                ])->assignRole('Docente');
                $docente = User::all()->where('document', $request->document)->first();

                $nombre = Str::slug(time() . " " . $imagenperfil->getClientOriginalName()) . '.' . $imagenperfil->getClientOriginalExtension();
                $ruta = public_path() . '/imagenes/docentes/' . $docente->id . '/';
                $imagenperfil->move($ruta, $nombre);
                PerfilImagen::create([
                    'id_user' => $docente->id,
                    'url' => '/imagenes/docentes/' . $docente->id . '/' . $nombre,
                ]);
                return redirect()->route('editardocente', $docente->id)->with('guardado', 'ok');
            } else {
                $nuevodocente = User::create([
                    'name' => $request->name,
                    'lastname' => $request->lastname,
                    'document' => $request->document,
                    'tituloacademico' => $request->tituloacademico,
                    'telefono' => $request->telefono,
                    'email' => $request->email,
                    'password' => Hash::make($request->password),
                    'estado' => "Activo",
                ])->assignRole('Docente');
                $docente = User::all()->where('document', $request->document)->first();

                return redirect()->route('editardocente', $docente->id)->with('guardado', 'ok');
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
        $materiasdedocente = MateriasDeDocentes::all()->where('docente_id', Auth::user()->id)->first();
        $usuarios = User::all()->where('id', $id);
        $imagenes = PerfilImagen::all()->where('id_user', $id);
        return view('pages.admin.usuarios.docentes.edit', compact('usuarios', 'imagenes', 'materiasdedocente'));
    }

    public function materias($id)
    {
        $materiasdedocente = MateriasDeDocentes::all()->where('docente_id', Auth::user()->id)->first();
        $usuarios = User::all()->where('id', $id);
        $materias = Materias::all();
        $materiasasignadas = MateriasDeDocentes::all();
        return view('pages.admin.usuarios.docentes.materias', compact('usuarios', 'materias', 'materiasasignadas', 'materiasdedocente'));
    }

    public function materiasupdate(Request $request, $id)
    {
        $materia = Materias::all()->where('id', $request->materia_id)->first();
        $usuario = User::all()->where('id', $id)->first();
        $materiasdedocente = MateriasDeDocentes::all()->where('docente_id', $usuario->id)->where('materia_id', $materia->id)->first();
        if ($materiasdedocente) {
            $v = Validator::make($request->all(), [
                'materia_id' => ['required', 'unique:materias_de_docentes'],
            ]);
        } else {
            $v = Validator::make($request->all(), [
                'materia_id' => ['required'],
            ]);
        }
        if ($v->fails()) {
            return redirect()->back()->withInput()->withErrors($v->errors());
        } else {
            $materiasupdate = MateriasDeDocentes::create([
                'docente_id' => $usuario->id,
                'materia_id' => $request->materia_id,
            ]);
            return redirect()->route('editarmateriasdocente', $usuario->id);
        }
        
    }
    public function materiasdelete($mid, $uid)
    {
        $materia = MateriasDeDocentes::find($mid);
        $materia->delete();
        $usuarios = User::all()->where('id', $uid)->first();
        return redirect()->route('editarmateriasdocente', $usuarios->id);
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

        $docente = User::all()->where('id', $id)->first();


        if ($request->hasFile('file')) {
            $imagenperfil = $request->file('file');
            if ($docente->document == $request->document) {
                if ($docente->email == $request->email) {
                    if (empty($request->password)) {
                        $v = Validator::make($request->all(), [
                            'name' => ['required', 'string'],
                            'lastname' => ['required', 'string'],
                            'document' => ['required', 'string', 'min:10', 'max:10'],
                            'telefono' => ['required', 'string', 'min:10', 'max:10'],
                            'email' => ['required', 'string'],
                        ]);
                    } else {
                        $v = Validator::make($request->all(), [
                            'name' => ['required', 'string'],
                            'lastname' => ['required', 'string'],
                            'document' => ['required', 'string', 'min:10', 'max:10'],
                            'telefono' => ['required', 'string', 'min:10', 'max:10'],
                            'email' => ['required', 'string'],
                            'password' => ['min:8'],
                        ]);
                    }
                    if ($v->fails()) {
                        return redirect()->back()->withInput()->withErrors($v->errors());
                    } else {
                        $ediciondocente = User::findOrFail($id);
                        $ediciondocente->name = $request->name;
                        $ediciondocente->lastname = $request->lastname;
                        $ediciondocente->document = $request->document;
                        $ediciondocente->tituloacademico = $request->tituloacademico;
                        $ediciondocente->telefono = $request->telefono;
                        $ediciondocente->email = $request->email;
                        if (empty($request->password)) {
                        } else {
                            $ediciondocente->password = Hash::make($request->password);
                        }
                        $ediciondocente->save();

                        $docente = User::all()->where('id', $id)->first();
                        $nombre = Str::slug(time() . " " . $imagenperfil->getClientOriginalName()) . '.' . $imagenperfil->getClientOriginalExtension();
                        $ruta = public_path() . '/imagenes/docentes/' . $docente->id . '/';
                        $imagenperfil->move($ruta, $nombre);

                        $imagen = PerfilImagen::all()->where('id_user', $id)->first();
                        if ($imagen == null) {
                            PerfilImagen::create([
                                'id_user' => $docente->id,
                                'url' => '/imagenes/docentes/' . $docente->id . '/' . $nombre,
                            ]);
                        } else {
                            $edicionimagen = PerfilImagen::findOrFail($imagen->id);
                            $edicionimagen->url = '/imagenes/docentes/' . $docente->id . '/' . $nombre;
                            $edicionimagen->save();
                        }


                        return redirect()->route('editardocente', $docente->id)->with('editado', 'ok');
                    }
                } else {
                    if (empty($request->password)) {
                        $v = Validator::make($request->all(), [
                            'name' => ['required', 'string'],
                            'lastname' => ['required', 'string'],
                            'document' => ['required', 'string', 'min:10', 'max:10'],
                            'telefono' => ['required', 'string', 'min:10', 'max:10'],
                            'email' => ['required', 'unique:users,email', 'string'],
                        ]);
                    } else {
                        $v = Validator::make($request->all(), [
                            'name' => ['required', 'string'],
                            'lastname' => ['required', 'string'],
                            'document' => ['required', 'string', 'min:10', 'max:10'],
                            'telefono' => ['required', 'string', 'min:10', 'max:10'],
                            'email' => ['required', 'unique:users,email', 'string'],
                            'password' => ['min:8'],
                        ]);
                    }
                    if ($v->fails()) {
                        return redirect()->back()->withInput()->withErrors($v->errors());
                    } else {
                        $ediciondocente = User::findOrFail($id);
                        $ediciondocente->name = $request->name;
                        $ediciondocente->lastname = $request->lastname;
                        $ediciondocente->document = $request->document;
                        $ediciondocente->tituloacademico = $request->tituloacademico;
                        $ediciondocente->telefono = $request->telefono;
                        $ediciondocente->email = $request->email;
                        if (empty($request->password)) {
                        } else {
                            $ediciondocente->password = Hash::make($request->password);
                        }
                        $ediciondocente->save();

                        $docente = User::all()->where('id', $id)->first();
                        $nombre = Str::slug(time() . " " . $imagenperfil->getClientOriginalName()) . '.' . $imagenperfil->getClientOriginalExtension();
                        $ruta = public_path() . '/imagenes/docentes/' . $docente->id . '/';
                        $imagenperfil->move($ruta, $nombre);

                        $imagen = PerfilImagen::all()->where('id_user', $id)->first();
                        if ($imagen == null) {
                            PerfilImagen::create([
                                'id_user' => $docente->id,
                                'url' => '/imagenes/docentes/' . $docente->id . '/' . $nombre,
                            ]);
                        } else {
                            $edicionimagen = PerfilImagen::findOrFail($imagen->id);
                            $edicionimagen->url = '/imagenes/docentes/' . $docente->id . '/' . $nombre;
                            $edicionimagen->save();
                        }

                        return redirect()->route('editardocente', $docente->id)->with('editado', 'ok');
                    }
                }
            } else {
                if ($docente->email == $request->email) {
                    if (empty($request->password)) {
                        $v = Validator::make($request->all(), [
                            'name' => ['required', 'string'],
                            'lastname' => ['required', 'string'],
                            'document' => ['required', 'unique:users,document', 'string', 'min:10', 'max:10'],
                            'telefono' => ['required', 'string', 'min:10', 'max:10'],
                            'email' => ['required', 'string'],
                        ]);
                    } else {
                        $v = Validator::make($request->all(), [
                            'name' => ['required', 'string'],
                            'lastname' => ['required', 'string'],
                            'document' => ['required', 'unique:users,document', 'string', 'min:10', 'max:10'],
                            'telefono' => ['required', 'string', 'min:10', 'max:10'],
                            'email' => ['required', 'string'],
                            'password' => ['min:8'],
                        ]);
                    }

                    if ($v->fails()) {
                        return redirect()->back()->withInput()->withErrors($v->errors());
                    } else {
                        $ediciondocente = User::findOrFail($id);
                        $ediciondocente->name = $request->name;
                        $ediciondocente->lastname = $request->lastname;
                        $ediciondocente->document = $request->document;
                        $ediciondocente->tituloacademico = $request->tituloacademico;
                        $ediciondocente->telefono = $request->telefono;
                        $ediciondocente->email = $request->email;
                        if (empty($request->password)) {
                        } else {
                            $ediciondocente->password = Hash::make($request->password);
                        }
                        $ediciondocente->save();

                        $docente = User::all()->where('id', $id)->first();
                        $nombre = Str::slug(time() . " " . $imagenperfil->getClientOriginalName()) . '.' . $imagenperfil->getClientOriginalExtension();
                        $ruta = public_path() . '/imagenes/docentes/' . $docente->id . '/';
                        $imagenperfil->move($ruta, $nombre);

                        $imagen = PerfilImagen::all()->where('id_user', $id)->first();
                        if ($imagen == null) {
                            PerfilImagen::create([
                                'id_user' => $docente->id,
                                'url' => '/imagenes/docentes/' . $docente->id . '/' . $nombre,
                            ]);
                        } else {
                            $edicionimagen = PerfilImagen::findOrFail($imagen->id);
                            $edicionimagen->url = '/imagenes/docentes/' . $docente->id . '/' . $nombre;
                            $edicionimagen->save();
                        }

                        return redirect()->route('editardocente', $docente->id)->with('editado', 'ok');
                    }
                } else {
                    if (empty($request->password)) {
                        $v = Validator::make($request->all(), [
                            'name' => ['required', 'string'],
                            'lastname' => ['required', 'string'],
                            'document' => ['required', 'unique:users,document', 'string', 'min:10', 'max:10'],
                            'telefono' => ['required', 'string', 'min:10', 'max:10'],
                            'email' => ['required', 'unique:users,email', 'string'],
                        ]);
                    } else {
                        $v = Validator::make($request->all(), [
                            'name' => ['required', 'string'],
                            'lastname' => ['required', 'string'],
                            'document' => ['required', 'unique:users,document', 'string', 'min:10', 'max:10'],
                            'telefono' => ['required', 'string', 'min:10', 'max:10'],
                            'email' => ['required', 'unique:users,email', 'string'],
                            'password' => ['min:8'],
                        ]);
                    }

                    if ($v->fails()) {
                        return redirect()->back()->withInput()->withErrors($v->errors());
                    } else {
                        $ediciondocente = User::findOrFail($id);
                        $ediciondocente->name = $request->name;
                        $ediciondocente->lastname = $request->lastname;
                        $ediciondocente->document = $request->document;
                        $ediciondocente->tituloacademico = $request->tituloacademico;
                        $ediciondocente->telefono = $request->telefono;
                        $ediciondocente->email = $request->email;
                        if (empty($request->password)) {
                        } else {
                            $ediciondocente->password = Hash::make($request->password);
                        }
                        $ediciondocente->save();

                        $docente = User::all()->where('id', $id)->first();
                        $nombre = Str::slug(time() . " " . $imagenperfil->getClientOriginalName()) . '.' . $imagenperfil->getClientOriginalExtension();
                        $ruta = public_path() . '/imagenes/docentes/' . $docente->id . '/';
                        $imagenperfil->move($ruta, $nombre);

                        $imagen = PerfilImagen::all()->where('id_user', $id)->first();
                        if ($imagen == null) {
                            PerfilImagen::create([
                                'id_user' => $docente->id,
                                'url' => '/imagenes/docentes/' . $docente->id . '/' . $nombre,
                            ]);
                        } else {
                            $edicionimagen = PerfilImagen::findOrFail($imagen->id);
                            $edicionimagen->url = '/imagenes/docentes/' . $docente->id . '/' . $nombre;
                            $edicionimagen->save();
                        }

                        return redirect()->route('editardocente', $docente->id)->with('editado', 'ok');
                    }
                }
            }
        } else {
            if ($docente->document == $request->document) {
                if ($docente->email == $request->email) {
                    if (empty($request->password)) {
                        $v = Validator::make($request->all(), [
                            'name' => ['required', 'string'],
                            'lastname' => ['required', 'string'],
                            'document' => ['required', 'string', 'min:10', 'max:10'],
                            'telefono' => ['required', 'string', 'min:10', 'max:10'],
                            'email' => ['required', 'string'],
                        ]);
                    } else {
                        $v = Validator::make($request->all(), [
                            'name' => ['required', 'string'],
                            'lastname' => ['required', 'string'],
                            'document' => ['required', 'string', 'min:10', 'max:10'],
                            'telefono' => ['required', 'string', 'min:10', 'max:10'],
                            'email' => ['required', 'string'],
                            'password' => ['min:8'],
                        ]);
                    }
                    if ($v->fails()) {
                        return redirect()->back()->withInput()->withErrors($v->errors());
                    } else {
                        $ediciondocente = User::findOrFail($id);
                        $ediciondocente->name = $request->name;
                        $ediciondocente->lastname = $request->lastname;
                        $ediciondocente->document = $request->document;
                        $ediciondocente->tituloacademico = $request->tituloacademico;
                        $ediciondocente->telefono = $request->telefono;
                        $ediciondocente->email = $request->email;
                        if (empty($request->password)) {
                        } else {
                            $ediciondocente->password = Hash::make($request->password);
                        }
                        $ediciondocente->save();

                        $docente = User::all()->where('id', $id)->first();

                        return redirect()->route('editardocente', $docente->id)->with('editado', 'ok');
                    }
                } else {
                    if (empty($request->password)) {
                        $v = Validator::make($request->all(), [
                            'name' => ['required', 'string'],
                            'lastname' => ['required', 'string'],
                            'document' => ['required', 'string', 'min:10', 'max:10'],
                            'telefono' => ['required', 'string', 'min:10', 'max:10'],
                            'email' => ['required', 'unique:users,email', 'string'],
                        ]);
                    } else {
                        $v = Validator::make($request->all(), [
                            'name' => ['required', 'string'],
                            'lastname' => ['required', 'string'],
                            'document' => ['required', 'string', 'min:10', 'max:10'],
                            'telefono' => ['required', 'string', 'min:10', 'max:10'],
                            'email' => ['required', 'unique:users,email', 'string'],
                            'password' => ['min:8'],
                        ]);
                    }
                    if ($v->fails()) {
                        return redirect()->back()->withInput()->withErrors($v->errors());
                    } else {
                        $ediciondocente = User::findOrFail($id);
                        $ediciondocente->name = $request->name;
                        $ediciondocente->lastname = $request->lastname;
                        $ediciondocente->document = $request->document;
                        $ediciondocente->tituloacademico = $request->tituloacademico;
                        $ediciondocente->telefono = $request->telefono;
                        $ediciondocente->email = $request->email;
                        if (empty($request->password)) {
                        } else {
                            $ediciondocente->password = Hash::make($request->password);
                        }
                        $ediciondocente->save();

                        $docente = User::all()->where('id', $id)->first();

                        return redirect()->route('editardocente', $docente->id)->with('editado', 'ok');
                    }
                }
            } else {
                if ($docente->email == $request->email) {
                    if (empty($request->password)) {
                        $v = Validator::make($request->all(), [
                            'name' => ['required', 'string'],
                            'lastname' => ['required', 'string'],
                            'document' => ['required', 'unique:users,document', 'string', 'min:10'],
                            'telefono' => ['required', 'string', 'min:10', 'max:10'],
                            'email' => ['required', 'string'],
                        ]);
                    } else {
                        $v = Validator::make($request->all(), [
                            'name' => ['required', 'string'],
                            'lastname' => ['required', 'string'],
                            'document' => ['required', 'unique:users,document', 'string', 'min:10', 'max:10'],
                            'telefono' => ['required', 'string', 'min:10', 'max:10'],
                            'email' => ['required', 'string'],
                            'password' => ['min:8'],
                        ]);
                    }

                    if ($v->fails()) {
                        return redirect()->back()->withInput()->withErrors($v->errors());
                    } else {
                        $ediciondocente = User::findOrFail($id);
                        $ediciondocente->name = $request->name;
                        $ediciondocente->lastname = $request->lastname;
                        $ediciondocente->document = $request->document;
                        $ediciondocente->tituloacademico = $request->tituloacademico;
                        $ediciondocente->telefono = $request->telefono;
                        $ediciondocente->email = $request->email;
                        if (empty($request->password)) {
                        } else {
                            $ediciondocente->password = Hash::make($request->password);
                        }
                        $ediciondocente->save();

                        $docente = User::all()->where('id', $id)->first();

                        return redirect()->route('editardocente', $docente->id)->with('editado', 'ok');
                    }
                } else {
                    if (empty($request->password)) {
                        $v = Validator::make($request->all(), [
                            'name' => ['required', 'string'],
                            'lastname' => ['required', 'string'],
                            'document' => ['required', 'unique:users,document', 'string', 'min:10', 'max:10'],
                            'telefono' => ['required', 'string', 'min:10', 'max:10'],
                            'email' => ['required', 'unique:users,email', 'string'],
                        ]);
                    } else {
                        $v = Validator::make($request->all(), [
                            'name' => ['required', 'string'],
                            'lastname' => ['required', 'string'],
                            'document' => ['required', 'unique:users,document', 'string', 'min:10', 'max:10'],
                            'telefono' => ['required', 'string', 'min:10', 'max:10'],
                            'email' => ['required', 'unique:users,email', 'string'],
                            'password' => ['min:8'],
                        ]);
                    }

                    if ($v->fails()) {
                        return redirect()->back()->withInput()->withErrors($v->errors());
                    } else {
                        $ediciondocente = User::findOrFail($id);
                        $ediciondocente->name = $request->name;
                        $ediciondocente->lastname = $request->lastname;
                        $ediciondocente->document = $request->document;
                        $ediciondocente->tituloacademico = $request->tituloacademico;
                        $ediciondocente->telefono = $request->telefono;
                        $ediciondocente->email = $request->email;
                        if (empty($request->password)) {
                        } else {
                            $ediciondocente->password = Hash::make($request->password);
                        }
                        $ediciondocente->save();

                        $docente = User::all()->where('id', $id)->first();

                        return redirect()->route('editardocente', $docente->id)->with('editado', 'ok');
                    }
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
    public function cambioestado($id)
    {
        if (isset($_POST['activo'])) {
            $Usuario = User::find($id);
            $Usuario->estado = "Inactivo";
            $Usuario->save();
            return back();
            //return redirect()->route('docentes')->with('eliminar', 'ok');
        } elseif (isset($_POST['inactivo'])) {
            $Usuario = User::find($id);
            $Usuario->estado = "Activo";
            $Usuario->save();
            return back();
            //return redirect()->route('docentes')->with('eliminar', 'ok');
        }
    }
}
