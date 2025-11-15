<?php

use App\Http\Controllers\Admin\CamposdeformacionController;
use App\Http\Controllers\Admin\CarrerasController;
use App\Http\Controllers\Admin\CiclosController;
use App\Http\Controllers\Admin\MateriasController;
use App\Http\Controllers\Admin\PeriodosController;
use App\Http\Controllers\Admin\PeriodosYParalelos;
use App\Http\Controllers\Admin\PlanDeClaseController;
use App\Http\Controllers\Admin\PrerrequiritosCorrequisitos;
use App\Http\Controllers\Admin\SilabosController;
use App\Http\Controllers\Admin\UnidadCurricularController;
use App\Http\Controllers\Admin\VariosController;
use App\Http\Controllers\BibliografiaController;
use App\Http\Controllers\ContenidoController;
use App\Http\Controllers\EstrategiasController;
use App\Http\Controllers\ResultadosController;
use App\Http\Controllers\Users\AdministradoresController;
use App\Http\Controllers\Users\CordinadoresController;
use App\Http\Controllers\Users\DocentesController;
use App\Http\Controllers\Users\EstudiantesController;
use App\Http\Controllers\Users\UsuariosController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/



Auth::routes();

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

//silabos
Route::get('/silabos', [SilabosController::class, 'index'])->name('silabos');
Route::get('/silabos/new', [SilabosController::class, 'create'])->name('silabos.create');
Route::post('/silabos/new-silabo', [SilabosController::class, 'comprobar'])->name('silabos.comprobar');
Route::post('/silabos/new', [SilabosController::class, 'store'])->name('silabos.store');
Route::post('/silabos/borrar/{silabo}', [SilabosController::class, 'destroy'])->name('silabos.destroy');
//silabo
Route::get('/silabos/editar/{silabo}', [SilabosController::class, 'edit'])->name('silabos.edit');
Route::get('/silabos/estado/{silabo}', [SilabosController::class, 'update'])->name('silabos.update');
//prerequisitos
Route::get('/silabos/prerrequisitos/{silabo}', [PrerrequiritosCorrequisitos::class, 'pre'])->name('silabos.pre');
Route::post('/silabos/prerrequisitos/{silabo}', [PrerrequiritosCorrequisitos::class, 'createpre'])->name('silabos.createpre');
Route::post('/silabos/prerrequisitos/quitar/{silabo}/{pre}', [PrerrequiritosCorrequisitos::class, 'quitarpre'])->name('silabos.quitarpre');
//correquisitos
Route::get('/silabos/correquisitos/{silabo}', [PrerrequiritosCorrequisitos::class, 'co'])->name('silabos.co');
Route::post('/silabos/correquisitos/{silabo}', [PrerrequiritosCorrequisitos::class, 'createco'])->name('silabos.createco');
Route::post('/silabos/correquisitos/quitar/{silabo}/{co}', [PrerrequiritosCorrequisitos::class, 'quitarco'])->name('silabos.quitarco');
//bibliografia
Route::get('/silabos/bibliografia/{silabo}', [BibliografiaController::class, 'index'])->name('bibliografias.index');
Route::post('/silabos/bibliografia/add/{silabo}', [BibliografiaController::class, 'store'])->name('bibliografias.store');
//estrategias
Route::get('/silabos/estrategias/{silabo}', [EstrategiasController::class, 'index'])->name('estrategias.index');
Route::post('/silabos/estrategias/{silabo}', [EstrategiasController::class, 'store'])->name('estrategias.store');
Route::delete('/silabos/recurso/borrar/{silabo}/{id}', [EstrategiasController::class, 'destroyrecurso'])->name('estrategias.destroyrecurso');
Route::delete('/silabos/estrategias/borrar/{silabo}/{id}', [EstrategiasController::class, 'destroyestrategia'])->name('estrategias.destroyestrategia');
//resultados de aprendizaje
Route::get('/silabos/resultados/{silabo}', [ResultadosController::class, 'index'])->name('resultados.index');
Route::post('/silabos/resultados/{silabo}', [ResultadosController::class, 'store'])->name('resultados.store');
Route::delete('/silabos/resultados/{silabo}/{id}', [ResultadosController::class, 'destroy'])->name('resultados.destroy');



//plan de clase
Route::get('/plan/{silabo}', [PlanDeClaseController::class, 'index'])->name('plan.index');
Route::get('/plan/generar/{silabo}', [PlanDeClaseController::class, 'create'])->name('plan.create');
Route::get('/plan/edit/{silabo}/{plan}', [PlanDeClaseController::class, 'edit'])->name('plan.edit');
Route::post('/plan/guardar/{silabo}/{plan}', [PlanDeClaseController::class, 'update'])->name('plan.update');
Route::post('/plan/add/{tema}/{plan}', [PlanDeClaseController::class, 'add'])->name('plan.add');
Route::get('/plan/delete/{idtp}', [PlanDeClaseController::class, 'delete'])->name('plan.delete');
Route::get('/plan/imprimir/{silabo}', [PlanDeClaseController::class, 'print'])->name('plan.print');




Route::get('/silabos/contenido/{silabo}', [ContenidoController::class, 'index'])->name('silabos.contenido');
Route::post('/silabos/contenido/{silabo}', [ContenidoController::class, 'asignarhoras'])->name('silabos.asignarhoras');
Route::post('/silabos/contenido/new/{silabo}', [ContenidoController::class, 'addcontenido'])->name('silabos.addcontenido');
Route::post('/silabos/contenido/edit/{contenido}', [ContenidoController::class, 'editcontenido'])->name('silabos.editcontenido');
Route::post('/silabos/contenido/editunidad/{hora}/{silabo}', [ContenidoController::class, 'editarhoras'])->name('silabos.editarhoras');

Route::get('/silabos/imprimir/{silabo}', [SilabosController::class, 'print'])->name('silabos.print');

//RUTAS GENERALES
//estudiantes
Route::get('/estudiantes', [EstudiantesController::class, 'index'])->name('estudiantes');


Route::get('/usuarios', [EstudiantesController::class, 'usuarios'])->name('usuariosinactivos');
// Route::post('/ciclos/new', [CiclosController::class, 'store'])->name('nuevocicloguardado');
// Route::get('/ciclos/{ciclo}', [CiclosController::class, 'edit'])->name('editarciclo');
// Route::post('/ciclos/{ciclo}', [CiclosController::class, 'update'])->name('editarcicloguardado');
// Route::delete('/ciclos/borrar/{ciclo}', [CiclosController::class, 'destroy'])->name('borrarciclo');

//docentes
Route::get('/docentes', [DocentesController::class, 'index'])->name('docentes');
Route::get('/docentes/new', [DocentesController::class, 'create'])->name('nuevodocente');
Route::post('/docentes/new', [DocentesController::class, 'store'])->name('nuevodocenteguardado');
Route::get('/docentes/{docente}', [DocentesController::class, 'edit'])->name('editardocente');
Route::post('/docentes/editar/{docente}', [DocentesController::class, 'update'])->name('editardocenteguardado');
Route::post('/docentes/cambiar/{docente}', [DocentesController::class, 'cambioestado'])->name('editarestado');

Route::get('/docentes/materias/{docente}', [DocentesController::class, 'materias'])->name('editarmateriasdocente');
Route::post('/docentes/materias/{docente}', [DocentesController::class, 'materiasupdate'])->name('materiasupdate');
Route::post('/docentes/materias/borrar/{materia}/{docente}', [DocentesController::class, 'materiasdelete'])->name('materiasdelete');


//cordinadores
Route::get('/cordinadores', [CordinadoresController::class, 'index'])->name('cordinadores');
Route::get('/cordinadores/new', [CordinadoresController::class, 'create'])->name('nuevocordinador');
Route::post('/cordinadores/new/{docente}', [CordinadoresController::class, 'store'])->name('nuevocordinadorguardado');
Route::delete('/cordinadores/borrar/{docente}', [CordinadoresController::class, 'destroy'])->name('borrarcordinador');

//administradores
Route::get('/administradores', [AdministradoresController::class, 'index'])->name('administradores');
Route::get('/administradores/new', [AdministradoresController::class, 'create'])->name('nuevoadministrador');
Route::post('/administradores/new/{administrador}', [AdministradoresController::class, 'store'])->name('nuevoadministradorguardado');
Route::delete('/administradores/borrar/{administrador}', [AdministradoresController::class, 'destroy'])->name('borraradministrador');


//RUTAS DE CONFIGURACION
//ciclos academicos
Route::get('/ciclos', [CiclosController::class, 'index'])->name('ciclos');
Route::get('/ciclos/new', [CiclosController::class, 'create'])->name('nuevociclo');
Route::post('/ciclos/new', [CiclosController::class, 'store'])->name('nuevocicloguardado');
Route::get('/ciclos/{ciclo}', [CiclosController::class, 'edit'])->name('editarciclo');
Route::post('/ciclos/{ciclo}', [CiclosController::class, 'update'])->name('editarcicloguardado');
Route::delete('/ciclos/borrar/{ciclo}', [CiclosController::class, 'destroy'])->name('borrarciclo');

//periodos
Route::get('/periodos', [PeriodosYParalelos::class, 'periodos'])->name('periodos');
Route::post('/periodos/new', [PeriodosYParalelos::class, 'nuevoperiodo'])->name('nuevoperiodoguardado');
Route::get('/periodos/{periodo}', [PeriodosYParalelos::class, 'editperiodo'])->name('editarperiodo');
Route::post('/periodos/{periodo}', [PeriodosYParalelos::class, 'updateperiodo'])->name('editarperiodoguardado');
Route::delete('/periodos/borrar/{periodo}', [PeriodosYParalelos::class, 'destroyperiodo'])->name('borrarperiodo');

//paralelo
Route::get('/paralelos', [PeriodosYParalelos::class, 'paralelos'])->name('paralelos');
Route::post('/paralelos/new', [PeriodosYParalelos::class, 'nuevoparalelo'])->name('nuevoparaleloguardado');
Route::get('/paralelos/{paralelo}', [PeriodosYParalelos::class, 'editparalelo'])->name('editarparalelo');
Route::post('/paralelos/{paralelo}', [PeriodosYParalelos::class, 'updateparalelo'])->name('editarparaleloguardado');
Route::delete('/paralelos/borrar/{paralelo}', [PeriodosYParalelos::class, 'destroyparalelo'])->name('borrarparalelo');

//periodos academicos
Route::get('/periodosacademicos', [PeriodosController::class, 'index'])->name('periodosacademicos');
Route::get('/periodosacademicos/new', [PeriodosController::class, 'create'])->name('nuevoperiodoacademico');
Route::post('/periodosacademicos/new', [PeriodosController::class, 'store'])->name('nuevoperiodoacademicoguardado');
Route::get('/periodosacademicos/{periodo}', [PeriodosController::class, 'edit'])->name('editarperiodoacademico');
Route::post('/periodosacademicos/{periodo}', [PeriodosController::class, 'update'])->name('editarperiodoacademicoguardado');
Route::delete('/periodosacademicos/borrar/{periodo}', [PeriodosController::class, 'destroy'])->name('borrarperiodoacademico');

//campos de formacion
Route::get('/campos', [CamposdeformacionController::class, 'index'])->name('campos');
Route::post('/campos/new', [CamposdeformacionController::class, 'store'])->name('nuevocampoguardado');
Route::get('/campos/editar/{campo}', [CamposdeformacionController::class, 'edit'])->name('editarcampo');
Route::post('/campos/{campo}', [CamposdeformacionController::class, 'update'])->name('editarcampoguardado');
Route::delete('/campos/borrar/{campo}', [CamposdeformacionController::class, 'destroy'])->name('borrarcampo');

//unidad curricular
Route::get('/unidad', [UnidadCurricularController::class, 'index'])->name('unidad');
Route::post('/unidad/new', [UnidadCurricularController::class, 'store'])->name('nuevaunidad');
Route::get('/unidad/{unidad}', [UnidadCurricularController::class, 'edit'])->name('editarunidad');
Route::post('/unidad/{unidad}', [UnidadCurricularController::class, 'update'])->name('editarunidadguardada');
Route::delete('/unidad/borrar/{unidad}', [UnidadCurricularController::class, 'destroy'])->name('borrarunidad');

//modalidades
Route::get('/modalidades', [VariosController::class, 'modalidades'])->name('modalidades');
Route::post('/modalidades/new', [VariosController::class, 'storemodalidades'])->name('nuevamodalidad');
Route::get('/modalidades/{modalidad}', [VariosController::class, 'editmodalidad'])->name('editarmodalidad');
Route::post('/modalidades/{modalidad}', [VariosController::class, 'updatemodalidad'])->name('editarmodalidadguardada');
Route::delete('/modalidades/borrar/{modalidad}', [VariosController::class, 'destroymodalidades'])->name('borrarmodalidad');

//jornadas
Route::get('/jornadas', [VariosController::class, 'jornadas'])->name('jornadas');
Route::post('/jornadas/new', [VariosController::class, 'storejornadas'])->name('nuevajornada');
Route::get('/jornadas/{jornada}', [VariosController::class, 'editjornada'])->name('editarjornada');
Route::post('/jornadas/{jornada}', [VariosController::class, 'updatejornada'])->name('editarjornadaguardada');
Route::delete('/jornadas/borrar/{jornada}', [VariosController::class, 'destroyjornadas'])->name('borrarjornada');

//carreras
Route::get('/carreras', [CarrerasController::class, 'index'])->name('carreras');
Route::get('/carreras/new', [CarrerasController::class, 'create'])->name('nuevacarrera');
Route::post('/carreras/new', [CarrerasController::class, 'store'])->name('nuevacarreraguardada');
Route::get('/carreras/{carrera}', [CarrerasController::class, 'edit'])->name('editarcarrera');
Route::post('/carreras/{carrera}', [CarrerasController::class, 'update'])->name('editarcarreraguardada');
Route::delete('/carreras/borrar/{carrera}', [CarrerasController::class, 'destroy'])->name('borrarcarrera');

//materias
Route::get('/materias', [MateriasController::class, 'index'])->name('materias');
Route::get('/materias/new', [MateriasController::class, 'create'])->name('nuevamateria');
Route::post('/materias/new', [MateriasController::class, 'store'])->name('nuevamateriaguardada');
Route::get('/materias/{carrera}', [MateriasController::class, 'materiasporcarrera'])->name('materiasporcarrera');
Route::get('/materias/editar/{materia}', [MateriasController::class, 'edit'])->name('editarmateria');
Route::get('/materias/periodos/{materia}', [MateriasController::class, 'periodos'])->name('periodosmateria');
Route::post('/materias/periodos/{materia}', [MateriasController::class, 'periodosup'])->name('periodosupmateria');
Route::delete('/materias/borrar/{periodo}/{materia}', [MateriasController::class, 'periododestroy'])->name('periododestroy');
Route::post('/materias/editar/{materia}', [MateriasController::class, 'update'])->name('editarmateriaguardada');
Route::delete('/materias/borrar/{materia}', [MateriasController::class, 'destroy'])->name('borrarmateria');


//Rutas de perfil
Route::get('/perfil/{id}', [UsuariosController::class, 'index'])->name('perfil');
route::post('perfil/update/{user}',[UsuariosController::class, 'update'])->name('updateperfil');
Route::get('/perfil/password/{id}', [UsuariosController::class, 'password'])->name('password');

//Route::get('/perfil/{id}', [App\Http\Controllers\UserController::class, 'index'])->name('perfil');
//Route::get('/perfil/password/{id}', [App\Http\Controllers\UserController::class, 'password'])->name('password');
