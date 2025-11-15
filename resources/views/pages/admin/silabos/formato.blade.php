<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Syllabus de {{ $materiasilabo->namemateria }}</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            border: 2px solid black;
        }

        .titulo {
            background-color: #9BB2D4
        }

        /**
                Establezca los márgenes de la página en 0, por lo que el pie de página y el encabezado
                puede ser de altura y anchura completas.
             **/
        @page {
            margin: 0cm 0cm;
        }

        /** Defina ahora los márgenes reales de cada página en el PDF **/
        body {
            margin-top: 3cm;
            margin-left: 2cm;
            margin-right: 2cm;
            margin-bottom: 2cm;
        }

        /** Definir las reglas del encabezado **/
        header {
            position: fixed;
            top: 0cm;
            left: 0cm;
            right: 0cm;
            height: 3cm;
        }

        /** Definir las reglas del pie de página **/
        footer {
            position: fixed;
            bottom: 0cm;
            left: 0cm;
            right: 0cm;
            height: 2cm;
        }
    </style>
</head>

<body>
    <!-- Defina bloques de encabezado y pie de página antes de su contenido -->
    <header>
        <img src="{{ asset($carrera->urlbanner) }}" alt="" width="100%" height="100%">
    </header>
    <footer>
        <img src="{{ asset('images/fotter.png') }}" width="100%" height="100%">
    </footer>
    <!-- Envuelva el contenido de su PDF dentro de una etiqueta principal -->
    <main>
        <p align=center style="text-transform: uppercase;">
            <strong>{{ $carrera->namecarrera }}</strong>
        </p>
        <p align=center>
            <strong style="text-transform: uppercase;">SYLLABUS DE {{ $materiasilabo->namemateria }}</strong>
        </p>

        <table style="text-transform: capitalize;">
            <thead>
                <tr>
                    <td align='center' colspan=6 class="titulo"><b>1. INFORMACIÓN GENERAL DE LA ASIGNATURA</b></td>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><b>Carrera</b></td>
                    <td colspan=2>{{ $carrera->namecarrera }}</td>
                    <td><b>Nombre asignatura:</b></td>
                    <td colspan=2>{{ $materiasilabo->namemateria }}</td>
                </tr>
                <tr>
                    <td><b>Campo de Formación</b></td>
                    <td colspan=2>{{ $campo->nameformation }}</td>
                    <td><b>Unidad de Organización Curricular</b></td>
                    <td colspan=2>{{ $unidadcurricular->nameunidad }}</td>
                </tr>
                <tr>
                    <td><b>Período académico</b></td>
                    <td>{{ $periodo->periodo }}</td>
                    <td><b>Paralelo</b></td>
                    <td style="text-transform: uppercase;">{{ $paralelo->paralelo }}</td>
                    <td><b>Código de la asignatura:</b></td>
                    <td style="text-transform: none;">{{ $materiasilabo->codigomateria }}</td>
                </tr>
                <tr>
                    <td><b>Modalidad</b></td>
                    <td colspan=2>{{ $modalidad->namemodalidad }}</td>
                    <td><b>Nombre del Docente</b></td>
                    <td colspan=2>{{ $usuario->tituloacademico }}. {{ $usuario->name }}
                        {{ $usuario->lastname }}</td>
                </tr>
                <tr>
                    <td><b>Jornada</b></td>
                    <td colspan=2>{{ $jornada->namejornada }}</td>
                    <td><b>Email:</b></td>
                    <td style="text-transform: none;" colspan=2><a style="text-decoration: none; color:black;"
                            href="mailto:{{ $usuario->email }}">{{ $usuario->email }}</a></td>
                </tr>
                <tr>
                    <td><b>Ciclo Académico</b></td>
                    <td colspan=2>{{ $fecha = date('F Y', strtotime($cicloacademico->fechainicio)) }} -
                        {{ $fecha = date('F Y', strtotime($cicloacademico->fechafin)) }}</td>
                    <td><b>N° Celular</b></td>
                    <td colspan=2><a style="text-decoration: none; color:black;"
                            href="tel:+593{{ $usuario->telefono }}">{{ $usuario->telefono }}</a></td>
                </tr>
                <tr>
                    <td colspan=3><b>Distribución de horas en las actividades de aprendizaje</b></td>
                    <td><b>N° total horas asignatura</b></td>
                    <td colspan=2>{{ $materiasilabo->horastotales }}</td>
                </tr>
                <tr>
                    <td><b>Docencia</b></td>
                    <td>{{ $horas->totalhorasdocencia }}</td>
                    <td><b>Práctica</b></td>
                    <td>{{ $horas->totalhoraspractica }}</td>
                    <td><b>Trabajo Autónomo</b></td>
                    <td>{{ $horas->totalhorasautonomas }}</td>
                </tr>
            </tbody>
        </table>
        <table>
            <thead>
                <tr>
                    <td align='center' colspan=4 class="titulo"><b>2. PRERREQUISITOS Y CORREQUISITOS</b></td>
                </tr>
            </thead>
            <tbody>
                <tr style="background-color: #DEEDF2;">
                    <td colspan=2><b>Prerrequisitos de la asignatura</b></td>
                    <td colspan=2><b>Correquisitos de la asignatura</b></td>
                </tr>
                <tr style="background-color: #FAEADB;">
                    <td><b>Asignatura</b></td>
                    <td><b>Código</b></td>
                    <td><b>Asignatura</b></td>
                    <td><b>Código</b></td>
                </tr>
                @if (count($prerequisitos) < 1)
                    <tr>
                        <td> </td>
                        <td> </td>
                        @foreach ($correquisitos as $correquisito)
                            @foreach ($materias as $materia)
                                @if ($correquisito->materia_id == $materia->id)
                                    <td>{{ $materia->namemateria }}</td>
                                    <td>{{ $materia->codigomateria }}</td>
                                @endif
                            @endforeach
                        @endforeach
                    </tr>
                @else
                    @if (count($correquisitos) < 1)
                        @foreach ($prerequisitos as $prerequisito)
                            @foreach ($materias as $materia)
                                @if ($prerequisito->materia_id == $materia->id)
                                    <td>{{ $materia->namemateria }}</td>
                                    <td>{{ $materia->codigomateria }}</td>
                                @endif
                            @endforeach
                        @endforeach
                        <td> </td>
                        <td> </td>
                    @else
                        @foreach ($prerequisitos as $prerequisito)
                            @foreach ($materias as $materia)
                                @if ($prerequisito->materia_id == $materia->id)
                                    <td>{{ $materia->namemateria }}</td>
                                    <td>{{ $materia->codigomateria }}</td>
                                @endif
                            @endforeach
                        @endforeach
                        @foreach ($correquisitos as $correquisito)
                            @foreach ($materias as $materia)
                                @if ($correquisito->materia_id == $materia->id)
                                    <td>{{ $materia->namemateria }}</td>
                                    <td>{{ $materia->codigomateria }}</td>
                                @endif
                            @endforeach
                        @endforeach
                    @endif

                @endif
                {{-- <tr>
                    @foreach ($prerequisitos as $prerequisito)
                        @foreach ($materias as $materia)
                            @if ($prerequisito->materia_id == $materia->id)
                                <td>{{ $materia->namemateria }}</td>
                                <td>{{ $materia->codigomateria }}</td>
                            @endif
                        @endforeach
                    @endforeach
                    @foreach ($correquisitos as $correquisito)
                        @foreach ($materias as $materia)
                            @if ($correquisito->materia_id == $materia->id)
                                <td>{{ $materia->namemateria }}</td>
                                <td>{{ $materia->codigomateria }}</td>
                            @endif
                        @endforeach
                    @endforeach
                </tr> --}}
            </tbody>
        </table>
        <table>
            <thead>
                <tr>
                    <td align='center' class="titulo"><b>3. DESCRIPCIÓN DE LA ASIGNATURA</b></td>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <p style="text-align: justify; margin-top: 0%;">{!! $materiasilabo->descripcionmateria !!}</p>
                    </td>
                </tr>
            </tbody>
        </table>
        <table>
            <thead>
                <tr>
                    <td align='center' class="titulo"><b>4. OBJETIVO GENERAL</b></td>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <p style="text-align: justify; margin-top: 0%;">{!! $materiasilabo->objetivosmateria !!}</p>
                    </td>
                </tr>
            </tbody>
        </table>
        <table>
            <thead>
                <tr>
                    <td align='center' class="titulo"><b>5. RESULTADOS DE APRENDIZAJE DE LA ASIGNATURA </b>(Para
                        alcanzar los resultados de aprendizaje del Perfil de Egreso de la Carrera)</td>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <p style="text-align: justify; margin-top: 0%;">{!! $materiasilabo->resultadosmateria !!}</p>
                    </td>
                </tr>
            </tbody>
        </table>
        <table>
            <thead>
                <tr>
                    <td align='center' colspan=10 class="titulo"><b>6. CONTENIDOS DE LA ASIGNATURA</b></td>
                </tr>
            </thead>
            <thead class="titulo">
                <tr>
                    <td align='center' rowspan=2><b>Día y Fecha</b> </td>
                    <td align='center' colspan=2><b>Hora</b> </td>
                    <td align='center' rowspan=2><b>TEMA / SUBTEMAS</b> </td>
                    <td align='center' rowspan=2><b>Materiales, Recurso u Objetos de Apoyo</b> </td>
                    <td align='center' colspan=4><b>Hora</b> </td>
                    <td align='center' rowspan=2><b>%<br>Avance</b> </td>
                </tr>
                <tr>
                    <td align='center'><b>Inicia</b> </td>
                    <td align='center'><b>Termina</b> </td>
                    <td align='center'><b>Doc</b> </td>
                    <td align='center'><b>Prac</b> </td>
                    <td align='center'><b>Aut</b> </td>
                    <td align='center'><b>Acu</b> </td>
                </tr>
            </thead>
            @php
                $valor = 0;
                $avance = 0;
                $totaldocencia = 0;
                $totalpractica = 0;
                $totalautonoma = 0;
                $totalacumulado = 0;
                $totalavance = 0;
            @endphp
            <tbody>
                @foreach ($contenidos as $contenido)
                    <tr>
                        <td align='center'>
                            {{ $contenido->fechainicio }}
                        </td>
                        <td align='center'>
                            {{ $contenido->horainicio }}
                        </td>
                        <td align='center'>
                            {{ $contenido->horafin }}
                        </td>
                        <td align='justify'>
                            {{ $contenido->tema }}
                        </td>
                        <td align='justify'>
                            {{ $contenido->material }}
                        </td>
                        <td align='center'>
                            {{ $contenido->horasdocencia }}
                        </td>
                        <td align='center'>
                            {{ $contenido->horaspractica }}
                        </td>
                        <td align='center'>
                            {{ $contenido->horasautonomas }}
                        </td>
                        <td align='center'>
                            {{ $valor = $valor + ($contenido->horasautonomas + $contenido->horaspractica + $contenido->horasdocencia) }}
                        </td>
                        <td align='center'>
                            {{ $avance = number_format(($valor / $materiasilabo->horastotales) * 100, 0, ',', '.') . '%' }}
                        </td>

                    </tr>
                    @php
                        $totaldocencia = $totaldocencia + $contenido->horasdocencia;
                        $totalpractica = $totalpractica + $contenido->horaspractica;
                        $totalautonoma = $totalautonoma + $contenido->horasautonomas;
                        $totalacumulado = $totalacumulado + $valor;
                        $totalavance = $totalavance + $valor / $materiasilabo->horastotales;
                    @endphp
                @endforeach
                <tr>
                    <td align='left' colspan=5><b>TOTAL</b></td>
                    <td align='center'><b>{{ $totaldocencia }}</b> </td>
                    <td align='center'><b>{{ $totalpractica }}</b> </td>
                    <td align='center'><b>{{ $totalautonoma }}</b> </td>
                    <td align='center'><b>{{ $totalacumulado }}</b> </td>
                    <td align='center'><b>{{ number_format($totalavance * 100, 0, ',', '.') . '%' }}</b> </td>
                </tr>
            </tbody>
        </table>
        <p>
            <b><i><span style='font-family: "Calibri",sans-serif;'>Doc.:</span></i></b><i>Docencia &nbsp; &nbsp;
                <b><i><span style='font-family: "Calibri",sans-serif;'>Pra.:</span></i></b><i>Práctica &nbsp; &nbsp;
                    <b><i><span style='font-family: "Calibri",sans-serif;'>Aut.:</span></i></b><i>Autónomo &nbsp; &nbsp;
                        <b><i><span style='font-family: "Calibri",sans-serif;'>Acu.:</span></i></b><i>Acumulados &nbsp;
                            &nbsp;

        </p>
        <table>
            <thead>
                <tr>
                    <td align='center' colspan=10 class="titulo"><b>7. ESTRATEGIAS METODOLÓGICAS</b></td>
                </tr>
            </thead>
            <thead>
                <tr>
                    <td align='center' colspan=5><b>Estrategias Metodológicas</b> </td>
                    <td align='center' colspan=5><b>Finalidad</b> </td>
                </tr>
            </thead>
            <tbody>
                @if ($estrategias != null)
                    @foreach ($estrategias as $estrategia)
                        <tr>
                            <td align='center' colspan=5>
                                {{ $estrategia->estrategia }}
                            </td>
                            <td align='center' colspan=5>
                                {{ $estrategia->finalidad }}
                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
            <thead>
                <tr>
                    <td align='center' colspan=10><b>LOS RECURSOS DIDÁCTICOS</b </td>
                </tr>
            <tbody>
                @if ($recursos != null)
                    @foreach ($recursos as $recurso)
                        <tr>
                            <td align='center' colspan=4><b>
                                    {{ $recurso->material }}</b>
                            </td>
                            <td align='center' colspan=6>
                                {{ $recurso->recurso }}
                            </td>
                        </tr>
                    @endforeach
                @endif

            </tbody>
        </table>
        <table>
            <thead>
                <tr>
                    <td align='center' colspan=3 class="titulo"><b>8. RELACIÓN DE LA ASIGNATURA CON LOS RESULTADOS DE
                            APRENDIZAJE DEL PERFIL DE EGRESO DE LA CARRERA</b></td>
                </tr>
            </thead>
            <thead style="background-color: #DEEDF2;">
                <tr>
                    <td align='center' rowspan=2><b>Resultados de Aprendizaje de la asignatura</b </td>
                    <td align='center'><b>Resultados de Aprendizaje del Perfil de Egreso de la Carrera</b </td>
                    <td align='center'><b>Contribución</b </td>
                </tr>
                <tr>
                    <td align='center'><b>(Con los que contribuye la carrera)</b </td>
                    <td align='center'><b>(Alta - Media - Baja)</b </td>
                </tr>
            </thead>
            <tbody>
                @if ($resultados != null)
                    @foreach ($resultados as $resultado)
                        <tr>
                            <td align='justify'>
                                {{ $resultado->resultadoaprendizaje }}
                            </td>
                            <td align='justify'>
                                {{ $resultado->resultadoperfil }}
                            </td>
                            <td align='justify'>
                                {{ $resultado->contribucion }}
                            </td>
                        </tr>
                    @endforeach
                @endif

            </tbody>
        </table>
        <table>
            <thead>
                <tr>
                    <td align='center' colspan=6 class="titulo"><b>9. EVALUACIÓN DEL ESTUDIANTE POR RESULTADOS DE
                            APRENDIZAJE</b></td>
                </tr>
            </thead>
            <thead>
                <tr>
                    <td style="background-color: #DEEDF2;" align='center' colspan=2 rowspan=2><b>PARCIAL</b </td>
                    <td style="background-color: #DEEDF2;" align='center' colspan=4><b>COMPONENTES DE EVALUACIÓN</b
                            </td>
                </tr>
                <tr>
                    <td align='center'><b>GFA</b </td>
                    <td align='center'><b>GAPA</b </td>
                    <td align='center'><b>AV</b </td>
                    <td align='center'><b>TOTAL</b </td>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td align='center' colspan=2>
                        PRIMER PARCIAL
                    </td>
                    <td align='center'>
                        3.0
                    </td>
                    <td align='center'>
                        3.5
                    </td>
                    <td align='center'>
                        3.5
                    </td>
                    <td align='center'>
                        10
                    </td>
                </tr>
                <tr>
                    <td align='center' colspan=2>
                        SEGUNDO PARCIAL
                    </td>
                    <td align='center'>
                        3.0
                    </td>
                    <td align='center'>
                        3.5
                    </td>
                    <td align='center'>
                        3.5
                    </td>
                    <td align='center'>
                        10
                    </td>
                </tr>
                <tr>
                    <td align='right' colspan=5>
                        <b>PROMEDIO FINAL</b>
                    </td>
                    <td align='center'>
                        10
                    </td>
                </tr>
                <tr>
                    <td align='right' colspan=5>
                        <b>NOTA DE RECUPERACIÓN</b>
                    </td>
                    <td align='center'>
                        *
                    </td>
                </tr>
                <tr>
                    <td align='right' colspan=5>
                        <b>CALIFICACIÓN FINAL</b>
                    </td>
                    <td align='center'>
                        10
                    </td>
                </tr>
                <tr>
                    <td align='center' colspan=6>
                        <b>GFA:</b>Gestión Formativa en el Aula &nbsp; &nbsp; &nbsp;
                        <b>GAPA:</b>Gestión de Aprendizaje Práctico y Autónomo &nbsp; &nbsp; &nbsp;
                        <b>AV:</b>Acreditación y Validación
                    </td>
                </tr>
                <tr>
                    <td align='justify' colspan=6>
                        Para la acreditación de una asignatura deberá tener un mínimo de 7 puntos sobre 10 y un registro
                        de asistencia del 75% del total de horas de la asignatura en docencia y práctica.
                    </td>
                </tr>
                <tr>
                    <td align='justify' colspan=6>
                        *Los estudiantes podrán optar por la prueba de recuperación cuando el promedio de los parciales
                        no obtuvo la calificación mínima requerida (siete) bajo las siguientes condiciones: </td>
                </tr>
                <tr>
                    <td align='justify' colspan=6>
                        1. Acreditar un promedio final de calificación de la evaluación formativa y sumativa entre 4.00
                        y 6.99; </td>
                </tr>
                <tr>
                    <td align='justify' colspan=6>
                        2. Haber obtenido el porcentaje mínimo requerido de asistencia del 75%. </td>
                </tr>
                <tr>
                    <td align='justify' colspan=6>
                        3. La calificación obtenida en el examen de recuperación se registrará en el acta de
                        calificaciones finales. </td>
                </tr>
                <tr>
                    <td align='justify' colspan=6>
                        Para aprobar una asignatura a través del examen de recuperación, se debe obtener una nota
                        promedio igual o mayor a siete (7):
                    </td>
                </tr>
                <tr>
                    <td align='center' colspan=3>
                        <b>Nota promedio final</b>
                    </td>
                    <td align='center' colspan=3>
                        <b> Nota mínima examen de recuperación</b>
                    </td>
                </tr>
                <tr>
                    <td align='center' colspan=3>
                        De 6.00 a 6.99 8.00
                    </td>
                    <td align='center' colspan=3>
                        De 6.00 a 6.99 8.00
                    </td>
                </tr>
                <tr>
                    <td align='center' colspan=3>
                        De 5.00 a 5.99 9.00
                    </td>
                    <td align='center' colspan=3>
                        De 5.00 a 5.99 9.00
                    </td>
                </tr>
                <tr>
                    <td align='center' colspan=3>
                        De 4.00 a 4.99 10.00
                    </td>
                    <td align='center' colspan=3>
                        De 4.00 a 4.99 10.00
                    </td>
                </tr>
            </tbody>
        </table>
        <table>
            <thead>
                <tr>
                    <td align='center' class="titulo"><b>10. BIBLIOGRAFÍA:</b></td>
                </tr>
            </thead>
            <thead>
                <tr>
                    <td style="background-color: #DEEDF2;" align='center'><b>Básica:</b> </td>
                </tr>
            </thead>
            <tbody>
                @if ($bibliografia != null)
                    <tr>
                        <td align='justify'>{!! $bibliografia->basica !!} </td>
                    </tr>
                @else
                    <tr>
                        <td align='justify'> </td>
                    </tr>
                @endif
            </tbody>
            <thead>
                <tr>
                    <td style="background-color: #DEEDF2;" align='center'><b>Complementaria:</b> </td>
                </tr>
            </thead>
            <tbody>
                @if ($bibliografia != null)
                    <tr>
                        <td align='justify'>{!! $bibliografia->complementaria !!} </td>
                    </tr>
                @else
                    <tr>
                        <td align='justify'> </td>
                    </tr>
                @endif
            </tbody>
            <thead>
                <tr>
                    <td style="background-color: #DEEDF2;" align='center'><b>Webgrafía:</b> </td>
                </tr>
            </thead>
            <tbody>
                @if ($bibliografia != null)
                    <tr>
                        <td align='justify'>{!! $bibliografia->webgrafia !!} </td>
                    </tr>
                @else
                    <tr>
                        <td align='justify'> </td>
                    </tr>
                @endif
            </tbody>
        </table>
        <table>
            <thead>
                <tr>
                    <td align='center' colspan=2 class="titulo"><b>11. ELABORACIÓN, REVISIÓN Y APROBACIÓN</b></td>
                </tr>
            </thead>
            <thead>
                <tr>
                    <td style="background-color: #DEEDF2;" align='center'><b>Docente</b </td>
                    <td style="background-color: #DEEDF2;" align='center'><b>Coordinador de la carrera</b </td>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td align='center' style="padding-top: 100px">

                    </td>
                    <td align='center' style="padding-top: 100px">

                    </td>
                </tr>
                <tr>
                    <td align='center'>
                        {{ $usuario->tituloacademico }}. {{ $usuario->name }}
                        {{ $usuario->lastname }}
                    </td>
                    <td align='center'>
                        @if ($usuariocordinador)
                            {{ $usuariocordinador->tituloacademico }}. {{ $usuariocordinador->name }}
                            {{ $usuariocordinador->lastname }}
                        @else
                        @endif
                    </td>
                </tr>
                <tr>
                    <td align='center'>
                        FECHA: {{ date('d-m-Y') }}
                    </td>
                    <td align='center'>
                        FECHA: {{ date('d-m-Y') }}
                    </td>
                </tr>
            </tbody>
        </table>
    </main>
</body>

</html>
