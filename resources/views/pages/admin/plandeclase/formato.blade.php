<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Plan de Clase</title>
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
    <header>
        <img src="{{ asset('images/logoplan.png') }}" alt="" width="100%" height="100%">
        <p><img src="{{ url($carrera->urlbanner) }}" alt="" width="100%" height="100%"></p>
    </header>
    <footer>
        <img src="{{ asset('images/image002.png') }}" width="100%" height="100%">
    </footer>
    <main>
        <div style="background-color: #1E2839; widht: 100%; height:60px;"></div>


        <div class="WordSection1">
            <p
                style="margin-top:2px;margin-right:0cm;margin-bottom:
            0cm;margin-left:39.45pt;margin-bottom:.0001pt">
                <b><span lang="ES"
                        style="font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif">Carrera&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        :
                    </span></b><span lang="ES"
                    style="font-size:12.0pt;font-family:&quot;Times New Roman; text-transform:capitalize;">{{ $carrera->namecarrera }}</span>
            </p>

            <p
                style="margin-top:1.1pt;margin-right:0cm;margin-bottom:0cm;
            margin-left:39.45pt;margin-bottom:.0001pt">
                <b><span lang="ES"
                        style="font-size:
            12.0pt;font-family:&quot;Times New Roman&quot;,serif">Período&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        :<span style="letter-spacing:-.2pt"> </span></span></b><span lang="ES"
                    style="font-size:
            12.0pt;font-family:&quot;Times New Roman; text-transform:capitalize;">{{ $periodo->periodo }}</span>
            </p>
            <p
                style="margin-top:1.1pt;margin-right:0cm;margin-bottom:0cm;
            margin-left:39.45pt;margin-bottom:.0001pt">
                <b><span lang="ES"
                        style="font-size:
            12.0pt;font-family:&quot;Times New Roman&quot;,serif">Paralelo&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        :<span style="letter-spacing:-.2pt"> </span></span></b><span lang="ES"
                    style="font-size:
            12.0pt;font-family:&quot;Times New Roman; text-transform:capitalize;">{{ $paralelo->paralelo }}</span>
            </p>

            <p class="MsoNormal"
                style="margin-top:.3pt;margin-right:1.1pt;margin-bottom:
            0cm;margin-left:39.45pt;margin-bottom:.0001pt">
                <b><span lang="ES" style="font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif">Ciclo
                        Académico: </span></b><span lang="ES"
                    style="font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif; text-transform:capitalize;">{{ $fecha = date('F Y', strtotime($cicloacademico->fechainicio)) }}
                    -
                    {{ $fecha = date('F Y', strtotime($cicloacademico->fechafin)) }}</span>
            </p>

            <p class="MsoNormal"
                style="margin-top:.3pt;margin-right:1.1pt;margin-bottom:
            0cm;margin-left:39.45pt;margin-bottom:.0001pt">
                <b><span lang="ES" style="font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif">Docente
                        Responsable:
                    </span></b><span lang="ES"
                    style="font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif; text-transform:capitalize;">{{ $usuario->tituloacademico }}.
                    {{ $usuario->name }}
                    {{ $usuario->lastname }}</span>
            </p>

            <p class="MsoNormal"
                style="margin-top:.3pt;margin-right:1.1pt;margin-bottom:
            0cm;margin-left:39.45pt;margin-bottom:.0001pt">
                <b><span lang="ES" style="font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif">Correo
                        Electrónico: </span></b><span lang="ES"><a href="mailto:{{ $usuario->email }}"><span
                            style="font-size:12.0pt;
            font-family:&quot;Times New Roman&quot;,serif">{{ $usuario->email }}</span></a></span>
            </p>
            <div style="background-color: #1E2839; widht: 100%; height:60px;"></div>



            <table class="TableNormal" border="1" cellspacing="0" cellpadding="0"
                style="margin-left:
             5.9pt;border-collapse:collapse;border:none">
                <tbody>
                    <tr style="height:17.3pt">
                        <td width="200" colspan="3" valign="top"
                            style="width:149.95pt;border:solid black 1.0pt;
              padding:0cm 0cm 0cm 0cm;height:17.3pt">
                            <p class="TableParagraph"
                                style="margin-top:1.75pt;margin-right:0cm;margin-bottom:
              0cm;margin-left:5.5pt;margin-bottom:.0001pt">
                                <b><span lang="ES"
                                        style="font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif">Código
                                        Institucional</span></b>
                            </p>
                        </td>
                        <td width="419" colspan="7" valign="top"
                            style="width:313.9pt;border:solid black 1.0pt;
              border-left:none;padding:0cm 0cm 0cm 0cm;height:17.3pt">
                            <p class="TableParagraph"
                                style="margin-top:1.55pt;margin-right:0cm;margin-bottom:
              0cm;margin-left:5.6pt;margin-bottom:.0001pt">
                                <span lang="ES"
                                    style="font-size:
              12.0pt;font-family:&quot;Times New Roman&quot;,serif">2079</span>
                            </p>
                        </td>
                    </tr>
                    <tr style="height:17.3pt">
                        <td width="200" colspan="3" valign="top"
                            style="width:149.95pt;border:solid black 1.0pt;
              border-top:none;padding:0cm 0cm 0cm 0cm;height:17.3pt">
                            <p class="TableParagraph"
                                style="margin-top:1.75pt;margin-right:0cm;margin-bottom:
              0cm;margin-left:5.5pt;margin-bottom:.0001pt">
                                <b><span lang="ES"
                                        style="font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif">Asignatura</span></b>
                            </p>
                        </td>
                        <td width="419" colspan="7" valign="top"
                            style="width:313.9pt;border-top:none;
              border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;
              padding:0cm 0cm 0cm 0cm;height:17.3pt">
                            <p class="TableParagraph"
                                style="margin-top:1.55pt;margin-right:0cm;margin-bottom:
              0cm;margin-left:5.6pt;margin-bottom:.0001pt">
                                <span
                                    style="font-size:12.0pt;
              font-family:&quot;Times New Roman&quot;,serif">{{ $materiasilabo->namemateria }}</span>
                            </p>
                        </td>
                    </tr>
                    <tr style="height:17.05pt">
                        <td width="200" colspan="3" valign="top"
                            style="width:149.95pt;border:solid black 1.0pt;
              border-top:none;padding:0cm 0cm 0cm 0cm;height:17.05pt">
                            <p class="TableParagraph"
                                style="margin-top:1.75pt;margin-right:0cm;margin-bottom:
              0cm;margin-left:5.5pt;margin-bottom:.0001pt">
                                <b><span lang="ES"
                                        style="font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif">Código
                                        de la
                                        Asignatura</span></b>
                            </p>
                        </td>
                        <td width="419" colspan="7" valign="top"
                            style="width:313.9pt;border-top:none;
              border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;
              padding:0cm 0cm 0cm 0cm;height:17.05pt">
                            <p class="TableParagraph"
                                style="margin-top:1.5pt;margin-right:0cm;margin-bottom:
              0cm;margin-left:5.6pt;margin-bottom:.0001pt">
                                <span
                                    style="font-size:12.0pt;
              font-family:&quot;Times New Roman&quot;,serif">{{ $materiasilabo->codigomateria }}
                                </span>
                            </p>
                        </td>
                    </tr>
                    <tr style="height:27.9pt">
                        <td width="118" valign="top"
                            style="width:88.4pt;border:solid black 1.0pt;
              border-top:none;padding:0cm 0cm 0cm 0cm;height:27.9pt">
                            <p class="TableParagraph"
                                style="margin-top:.1pt;margin-right:22.7pt;
              margin-bottom:0cm;margin-left:5.5pt;margin-bottom:.0001pt;line-height:13.8pt">
                                <b><span lang="ES"
                                        style="font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif">Horas de
                                        la asignatura</span></b>
                            </p>
                        </td>
                        <td width="60" valign="top"
                            style="width:45.0pt;border-top:none;border-left:none;
              border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;padding:0cm 0cm 0cm 0cm;
              height:27.9pt">
                            <p class="TableParagraph"
                                style="margin-top:6.7pt;margin-right:0cm;margin-bottom:
              0cm;margin-left:5.75pt;margin-bottom:.0001pt">
                                <b><span lang="ES"
                                        style="font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif">Total</span></b>
                            </p>
                        </td>
                        <td width="49" colspan="2" valign="top"
                            style="width:36.7pt;border-top:none;
              border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;
              padding:0cm 0cm 0cm 0cm;height:27.9pt">
                            <p class="TableParagraph"
                                style="margin-top:6.55pt;margin-right:0cm;margin-bottom:
              0cm;margin-left:12.8pt;margin-bottom:.0001pt">
                                <span lang="ES"
                                    style="font-size:
              12.0pt;font-family:&quot;Times New Roman&quot;,serif">{{ $materiasilabo->horastotales }}</span>
                            </p>
                        </td>
                        <td width="102" valign="top"
                            style="width:76.35pt;border-top:none;border-left:
              none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;
              padding:0cm 0cm 0cm 0cm;height:27.9pt">
                            <p class="TableParagraph"
                                style="margin-top:.1pt;margin-right:0cm;margin-bottom:
              0cm;margin-left:5.9pt;margin-bottom:.0001pt;line-height:13.8pt">
                                <b><span lang="ES"
                                        style="font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif">Componente
                                        Docente</span></b>
                            </p>
                        </td>
                        <td width="37" valign="top"
                            style="width:27.75pt;border-top:none;border-left:
              none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;
              padding:0cm 0cm 0cm 0cm;height:27.9pt">
                            <p class="TableParagraph"
                                style="margin-top:6.55pt;margin-right:0cm;margin-bottom:
              0cm;margin-left:8.6pt;margin-bottom:.0001pt">
                                <span lang="ES"
                                    style="font-size:
              12.0pt;font-family:&quot;Times New Roman&quot;,serif">{{ $horas->totalhorasdocencia }}</span>
                            </p>
                        </td>
                        <td width="102" valign="top"
                            style="width:76.15pt;border-top:none;border-left:
              none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;
              padding:0cm 0cm 0cm 0cm;height:27.9pt">
                            <p class="TableParagraph"
                                style="margin-top:.1pt;margin-right:0cm;margin-bottom:
              0cm;margin-left:6.25pt;margin-bottom:.0001pt;line-height:13.8pt">
                                <b><span lang="ES"
                                        style="font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif">Componente
                                        práctico</span></b>
                            </p>
                        </td>
                        <td width="34"
                            style="width:25.75pt;border-top:none;border-left:none;
              border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;padding:0cm 0cm 0cm 0cm;
              height:27.9pt">
                            <p class="TableParagraph" align="center" style="margin-left:0cm;text-align:center"><span
                                    lang="ES"
                                    style="font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif">{{ $horas->totalhoraspractica }}</span>
                            </p>
                        </td>
                        <td width="87" valign="top"
                            style="width:65.0pt;border-top:none;border-left:none;
              border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;padding:0cm 0cm 0cm 0cm;
              height:27.9pt">
                            <p class="TableParagraph"
                                style="margin-top:6.7pt;margin-right:0cm;margin-bottom:
              0cm;margin-left:6.55pt;margin-bottom:.0001pt">
                                <b><span lang="ES"
                                        style="font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif">Autónomo</span></b>
                            </p>
                        </td>
                        <td width="30" valign="top"
                            style="width:22.75pt;border-top:none;border-left:
              none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;
              padding:0cm 0cm 0cm 0cm;height:27.9pt">
                            <p class="TableParagraph"
                                style="margin-top:6.55pt;margin-right:0cm;margin-bottom:
              0cm;margin-left:6.35pt;margin-bottom:.0001pt">
                                <span lang="ES"
                                    style="font-size:
              12.0pt;font-family:&quot;Times New Roman&quot;,serif">{{ $horas->totalhorasautonomas }}</span>
                            </p>
                        </td>
                    </tr>
                    <tr height="0">
                        <td width="118" style="border:none"></td>
                        <td width="60" style="border:none"></td>
                        <td width="22" style="border:none"></td>
                        <td width="27" style="border:none"></td>
                        <td width="102" style="border:none"></td>
                        <td width="37" style="border:none"></td>
                        <td width="102" style="border:none"></td>
                        <td width="34" style="border:none"></td>
                        <td width="87" style="border:none"></td>
                        <td width="30" style="border:none"></td>
                    </tr>
                </tbody>
            </table>

            <p class="MsoNormal" style="margin-top:.1pt"><span lang="ES"
                    style="font-size:12.0pt;
            font-family:&quot;Times New Roman&quot;,serif">&nbsp;</span>
            </p>

            <table class="TableNormal" border="1" cellspacing="0" cellpadding="0"
                style="margin-left:
             5.9pt;border-collapse:collapse;border:none">
                <tbody>
                    <tr style="height:13.65pt">
                        <td width="321" colspan="2" valign="top"
                            style="width:241.05pt;border:solid black 1.0pt;
              padding:0cm 0cm 0cm 0cm;height:13.65pt">
                            <p class="TableParagraph" align="center"
                                style="margin-top:0cm;margin-right:83.05pt;
              margin-bottom:0cm;margin-left:83.45pt;margin-bottom:.0001pt;text-align:center;
              line-height:12.7pt">
                                <b><span lang="ES"
                                        style="font-size:12.0pt;font-family:
              &quot;Times New Roman&quot;,serif">Pre-requisitos</span></b>
                            </p>
                        </td>
                        <td width="291" colspan="2" valign="top"
                            style="width:218.25pt;border:solid black 1.0pt;
              border-left:none;padding:0cm 0cm 0cm 0cm;height:13.65pt">
                            <p class="TableParagraph" align="center"
                                style="margin-top:0cm;margin-right:73.4pt;
              margin-bottom:0cm;margin-left:73.65pt;margin-bottom:.0001pt;text-align:center;
              line-height:12.7pt">
                                <b><span lang="ES"
                                        style="font-size:12.0pt;font-family:
              &quot;Times New Roman&quot;,serif">Co-requisitos</span></b>
                            </p>
                        </td>
                    </tr>
                    <tr style="height:13.9pt">
                        <td width="234" valign="top"
                            style="width:175.85pt;border:solid black 1.0pt;
              border-top:none;padding:0cm 0cm 0cm 0cm;height:13.9pt">
                            <p class="TableParagraph" style="margin-left:5.5pt;line-height:12.9pt"><b><span
                                        lang="ES"
                                        style="font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif">Asignatura</span></b>
                            </p>
                        </td>
                        <td width="87" valign="top"
                            style="width:65.2pt;border-top:none;border-left:none;
              border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;padding:0cm 0cm 0cm 0cm;
              height:13.9pt">
                            <p class="TableParagraph" style="margin-left:15.75pt;line-height:12.9pt"><b><span
                                        lang="ES"
                                        style="font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif">Código</span></b>
                            </p>
                        </td>
                        <td width="212" valign="top"
                            style="width:159.25pt;border-top:none;border-left:
              none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;
              padding:0cm 0cm 0cm 0cm;height:13.9pt">
                            <p class="TableParagraph" style="line-height:12.9pt"><b><span lang="ES"
                                        style="font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif">Asignatura</span></b>
                            </p>
                        </td>
                        <td width="79" valign="top"
                            style="width:59.0pt;border-top:none;border-left:none;
              border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;padding:0cm 0cm 0cm 0cm;
              height:13.9pt">
                            <p class="TableParagraph" style="margin-left:12.75pt;line-height:12.9pt"><b><span
                                        lang="ES"
                                        style="font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif">Código</span></b>
                            </p>
                        </td>
                    </tr>
                    <tr style="height:13.7pt">
                        <td width="234" valign="top"
                            style="width:175.85pt;border:solid black 1.0pt;
              border-top:none;padding:0cm 0cm 0cm 0cm;height:13.7pt">
                            <p class="TableParagraph" style="margin-left:0cm"><span lang="ES"
                                    style="font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif">&nbsp;</span>
                            </p>
                        </td>
                        <td width="87" valign="top"
                            style="width:65.2pt;border-top:none;border-left:none;
              border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;padding:0cm 0cm 0cm 0cm;
              height:13.7pt">
                            <p class="TableParagraph" style="margin-left:0cm"><span lang="ES"
                                    style="font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif">&nbsp;</span>
                            </p>
                        </td>
                        <td width="212" valign="top"
                            style="width:159.25pt;border-top:none;border-left:
              none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;
              padding:0cm 0cm 0cm 0cm;height:13.7pt">
                            <p class="TableParagraph" style="margin-left:0cm"><span lang="ES"
                                    style="font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif">&nbsp;</span>
                            </p>
                        </td>
                        <td width="79" valign="top"
                            style="width:59.0pt;border-top:none;border-left:none;
              border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;padding:0cm 0cm 0cm 0cm;
              height:13.7pt">
                            <p class="TableParagraph" style="margin-left:0cm"><span lang="ES"
                                    style="font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif">&nbsp;</span>
                            </p>
                        </td>
                    </tr>
                </tbody>
            </table>

            <p class="MsoNormal"><span lang="ES"
                    style="font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif">&nbsp;</span></p>

            <p class="MsoNormal" style="margin-top:.15pt"><span lang="ES"
                    style="font-size:
            12.0pt;font-family:&quot;Times New Roman&quot;,serif">&nbsp;</span>
            </p>

            {{-- <h1 align="center"
                style="margin-top:5.0pt;margin-right:197.8pt;margin-bottom:
            0cm;margin-left:197.85pt;margin-bottom:.0001pt;text-align:center">
                <span lang="ES" style="font-size:12.0pt">Tena – 2022</span>
            </h1> --}}

        </div>
        <div class="">

            <table width="100%" border="1" cellspacing="0" cellpadding="0" style="">
                <tbody>
                    <tr style="height:25.25pt">
                        <td width="36" valign="top"
                            style="width:26.65pt;border:solid black 1.0pt;
              background:#DAEDF3;padding:0cm 0cm 0cm 0cm;height:25.25pt">
                            <p class="TableParagraph"
                                style="margin-top:6.35pt;margin-right:0cm;margin-bottom:
              0cm;margin-left:7.75pt;margin-bottom:.0001pt">
                                <b><span lang="ES" style="color:black">N°</span></b>
                            </p>
                        </td>
                        <td width="28" valign="top"
                            style="width:21.2pt;border:solid black 1.0pt;
              border-left:none;padding:0cm 0cm 0cm 0cm;height:25.25pt">
                            <p class="TableParagraph" align="center"
                                style="margin-top:6.35pt;margin-right:
              0cm;margin-bottom:0cm;margin-left:.4pt;margin-bottom:.0001pt;text-align:center">
                                <span lang="ES" style="font-family:&quot;Arial MT&quot;,sans-serif">1</span>
                            </p>
                        </td>
                        <td width="66" valign="top"
                            style="width:49.65pt;border:solid black 1.0pt;
              border-left:none;background:#DAEDF3;padding:0cm 0cm 0cm 0cm;height:25.25pt">
                            <p class="TableParagraph"
                                style="margin-top:6.35pt;margin-right:0cm;margin-bottom:
              0cm;margin-left:5.75pt;margin-bottom:.0001pt">
                                <b><span lang="ES" style="color:black;letter-spacing:-.05pt">AVANCE</span></b>
                            </p>
                        </td>
                        <td width="57" valign="top"
                            style="width:42.55pt;border:solid black 1.0pt;
              border-left:none;padding:0cm 0cm 0cm 0cm;height:25.25pt">
                            <p class="TableParagraph"
                                style="margin-top:0cm;margin-right:12.9pt;margin-bottom:
              0cm;margin-left:15.4pt;margin-bottom:.0001pt;text-indent:.7pt;line-height:
              12.7pt">
                                <span lang="ES" style="font-family:&quot;Arial MT&quot;,sans-serif">8h<span
                                        style="letter-spacing:-2.65pt"> </span></span><span lang="ES"
                                    style="font-family:
              &quot;Arial MT&quot;,sans-serif">4%</span>
                            </p>
                        </td>
                        <td width="104" colspan="2" valign="top"
                            style="width:77.75pt;border:solid black 1.0pt;
              border-left:none;background:#DAEDF3;padding:0cm 0cm 0cm 0cm;height:25.25pt">
                            <p class="TableParagraph"
                                style="margin-top:6.35pt;margin-right:0cm;margin-bottom:
              0cm;margin-left:6.6pt;margin-bottom:.0001pt">
                                <b><span lang="ES" style="color:black">FECHA<span style="letter-spacing:.5pt">
                                        </span>DESDE</span></b>
                            </p>
                        </td>
                        <td width="76" valign="top"
                            style="width:56.65pt;border:solid black 1.0pt;
              border-left:none;padding:0cm 0cm 0cm 0cm;height:25.25pt">
                            <p class="TableParagraph"
                                style="margin-top:6.35pt;margin-right:0cm;margin-bottom:
              0cm;margin-left:6.0pt;margin-bottom:.0001pt">
                                <span lang="ES"
                                    style="font-family:
              &quot;Arial MT&quot;,sans-serif">14/06/2021</span>
                            </p>
                        </td>
                        <td width="104" colspan="2" valign="top"
                            style="width:77.65pt;border:solid black 1.0pt;
              border-left:none;background:#DAEDF3;padding:0cm 0cm 0cm 0cm;height:25.25pt">
                            <p class="TableParagraph"
                                style="margin-top:6.35pt;margin-right:0cm;margin-bottom:
              0cm;margin-left:6.85pt;margin-bottom:.0001pt">
                                <b><span lang="ES" style="color:black">FECHA<span style="letter-spacing:.5pt">
                                        </span>HASTA</span></b>
                            </p>
                        </td>
                        <td width="77" colspan="2" valign="top"
                            style="width:57.5pt;border:solid black 1.0pt;
              border-left:none;padding:0cm 0cm 0cm 0cm;height:25.25pt">
                            <p class="TableParagraph"
                                style="margin-top:6.35pt;margin-right:0cm;margin-bottom:
              0cm;margin-left:6.85pt;margin-bottom:.0001pt">
                                <span lang="ES"
                                    style="font-family:
              &quot;Arial MT&quot;,sans-serif">17/06/2021</span>
                            </p>
                        </td>
                        <td width="65" valign="top"
                            style="width:48.45pt;border:solid black 1.0pt;
              border-left:none;background:#DAEDF3;padding:0cm 0cm 0cm 0cm;height:25.25pt">
                            <p class="TableParagraph"
                                style="margin-top:6.35pt;margin-right:0cm;margin-bottom:
              0cm;margin-left:9.35pt;margin-bottom:.0001pt">
                                <b><span lang="ES" style="color:black">H.<span style="letter-spacing:.3pt">
                                        </span>DOC</span></b>
                            </p>
                        </td>
                        <td width="28" valign="top"
                            style="width:21.2pt;border:solid black 1.0pt;
              border-left:none;padding:0cm 0cm 0cm 0cm;height:25.25pt">
                            <p class="TableParagraph"
                                style="margin-top:6.35pt;margin-right:0cm;margin-bottom:
              0cm;margin-left:9.15pt;margin-bottom:.0001pt">
                                <span lang="ES"
                                    style="font-family:
              &quot;Arial MT&quot;,sans-serif">5</span>
                            </p>
                        </td>
                        <td width="56" valign="top"
                            style="width:42.3pt;border:solid black 1.0pt;
              border-left:none;background:#DAEDF3;padding:0cm 0cm 0cm 0cm;height:25.25pt">
                            <p class="TableParagraph"
                                style="margin-top:6.35pt;margin-right:0cm;margin-bottom:
              0cm;margin-left:10.25pt;margin-bottom:.0001pt">
                                <b><span lang="ES" style="color:black">H.<span style="letter-spacing:.2pt">
                                        </span>PR</span></b>
                            </p>
                        </td>
                        <td width="29" valign="top"
                            style="width:22.1pt;border:solid black 1.0pt;
              border-left:none;padding:0cm 0cm 0cm 0cm;height:25.25pt">
                            <p class="TableParagraph"
                                style="margin-top:6.35pt;margin-right:0cm;margin-bottom:
              0cm;margin-left:10.95pt;margin-bottom:.0001pt">
                                <span lang="ES" style="font-family:&quot;Arial MT&quot;,sans-serif">1</span>
                            </p>
                        </td>
                        <td width="55" valign="top"
                            style="width:41.3pt;border:solid black 1.0pt;
              border-left:none;background:#DAEDF3;padding:0cm 0cm 0cm 0cm;height:25.25pt">
                            <p class="TableParagraph"
                                style="margin-top:6.35pt;margin-right:0cm;margin-bottom:
              0cm;margin-left:11.05pt;margin-bottom:.0001pt">
                                <b><span lang="ES" style="color:black">H.<span style="letter-spacing:.2pt">
                                        </span>AU</span></b>
                            </p>
                        </td>
                        <td width="26" valign="top"
                            style="width:19.85pt;border:solid black 1.0pt;
              border-left:none;padding:0cm 0cm 0cm 0cm;height:25.25pt">
                            <p class="TableParagraph"
                                style="margin-top:6.35pt;margin-right:0cm;margin-bottom:
              0cm;margin-left:9.1pt;margin-bottom:.0001pt">
                                <span lang="ES"
                                    style="font-family:
              &quot;Arial MT&quot;,sans-serif">2</span>
                            </p>
                        </td>
                        <td width="150" valign="top"
                            style="width:112.35pt;border:solid black 1.0pt;
              border-left:none;background:#DAEDF3;padding:0cm 0cm 0cm 0cm;height:25.25pt">
                            <p class="TableParagraph"
                                style="margin-top:6.35pt;margin-right:0cm;margin-bottom:
              0cm;margin-left:8.6pt;margin-bottom:.0001pt">
                                <b><span lang="ES" style="color:black">TOTAL<span style="letter-spacing:.35pt">
                                        </span>DOC<span style="letter-spacing:.35pt"> </span>+<span
                                            style="letter-spacing:.35pt"> </span>PR<span style="letter-spacing:.35pt">
                                        </span>+<span style="letter-spacing:.35pt"> </span>AU</span></b>
                            </p>
                        </td>
                        <td width="28" valign="top"
                            style="width:20.7pt;border:solid black 1.0pt;
              border-left:none;padding:0cm 0cm 0cm 0cm;height:25.25pt">
                            <p class="TableParagraph"
                                style="margin-top:6.35pt;margin-right:0cm;margin-bottom:
              0cm;margin-left:10.0pt;margin-bottom:.0001pt">
                                <span lang="ES"
                                    style="font-family:
              &quot;Arial MT&quot;,sans-serif">8</span>
                            </p>
                        </td>
                    </tr>
                    <tr style="height:39.0pt">
                        <td width="469" colspan="9" valign="top"
                            style="width:352.1pt;border:solid black 1.0pt;
              border-top:none;padding:0cm 0cm 0cm 0cm;height:39.0pt">
                            <p class="TableParagraph" style="margin-top:6.25pt"><b><span lang="ES"
                                        style="font-size:12.0pt">TÍTULO<span style="letter-spacing:.85pt">
                                        </span>DE<span style="letter-spacing:.85pt"> </span>LA<span
                                            style="letter-spacing:.85pt"> </span>UNIDAD/CAPITULO</span></b></p>
                        </td>
                        <td width="514" colspan="10" valign="top"
                            style="width:385.75pt;border-top:none;
              border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;
              padding:0cm 0cm 0cm 0cm;height:39.0pt">
                            <p class="TableParagraph" style="margin-left:6.0pt;line-height:12.5pt"><b><span
                                        lang="ES">RESULTADO<span style="letter-spacing:.8pt"> </span>DE<span
                                            style="letter-spacing:.75pt"> </span>APRENDIZAJE.</span></b></p>
                            <p class="TableParagraph" style="margin-left:6.0pt;line-height:13.75pt"><span
                                    lang="ES"
                                    style="font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif">Conoce<span
                                        style="letter-spacing:-.15pt"> </span>las<span style="letter-spacing:-.05pt">
                                    </span>clases fundamentales.</span></p>
                            <p class="TableParagraph" style="margin-left:6.0pt;line-height:11.75pt"><span
                                    lang="ES" style="font-family:&quot;Times New Roman&quot;,serif">Maneja<span
                                        style="letter-spacing:-.2pt"> </span>excepciones<span
                                        style="letter-spacing:
              -.1pt"> </span>de<span
                                        style="letter-spacing:.05pt"> </span>programa<span
                                        style="letter-spacing:-.1pt"> </span>visual Basic.</span></p>
                        </td>
                    </tr>
                    <tr style="height:26.0pt">
                        <td width="984" colspan="19" valign="top"
                            style="width:737.85pt;border:solid black 1.0pt;
              border-top:none;padding:0cm 0cm 0cm 0cm;height:26.0pt">
                            <p class="TableParagraph" style="line-height:12.6pt"><b><span
                                        lang="ES">OBJETIVOS:</span></b></p>
                            <p class="TableParagraph"
                                style="margin-left:66.45pt;text-indent:-18.05pt;
              line-height:12.4pt">
                                <span lang="ES" style="font-family:Symbol">·<span
                                        style="font:7.0pt &quot;Times New Roman&quot;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    </span></span><span lang="ES"
                                    style="font-family:&quot;Times New Roman&quot;,serif">Socializar<span
                                        style="letter-spacing:-.15pt"> </span>todos<span
                                        style="letter-spacing:-.15pt">
                                    </span>los<span style="letter-spacing:-.15pt"> </span>instrumentos<span
                                        style="letter-spacing:-.15pt"> </span>y<span style="letter-spacing:-.05pt">
                                    </span>sistema<span style="letter-spacing:-.05pt"> </span>de<span
                                        style="letter-spacing:-.15pt"> </span>evaluación<span
                                        style="letter-spacing:-.05pt"> </span>para<span style="letter-spacing:-.05pt">
                                    </span>el período</span>
                            </p>
                        </td>
                    </tr>
                    <tr style="height:12.6pt">
                        <td width="984" colspan="19" valign="top"
                            style="width:737.85pt;border:solid black 1.0pt;
              border-top:none;background:#DAEDF3;padding:0cm 0cm 0cm 0cm;height:12.6pt">
                            <p class="TableParagraph" align="center"
                                style="margin-top:0cm;margin-right:165.05pt;
              margin-bottom:0cm;margin-left:167.6pt;margin-bottom:.0001pt;text-align:center;
              line-height:11.6pt">
                                <b><span lang="ES" style="color:black">PROCESO<span
                                            style="letter-spacing:.75pt"> </span>DIDÁCTICO</span></b>
                            </p>
                        </td>
                    </tr>
                    <tr style="height:12.65pt">
                        <td width="394" colspan="8" valign="top"
                            style="width:295.45pt;border:solid black 1.0pt;
              border-top:none;background:#DAEDF3;padding:0cm 0cm 0cm 0cm;height:12.65pt">
                            <p class="TableParagraph" align="center"
                                style="margin-top:0cm;margin-right:94.2pt;
              margin-bottom:0cm;margin-left:95.05pt;margin-bottom:.0001pt;text-align:center;
              line-height:11.7pt">
                                <b><span lang="ES" style="color:black">CONTENIDOS/TEMAS</span></b>
                            </p>
                        </td>
                        <td width="331" colspan="7" valign="top"
                            style="width:248.2pt;border-top:none;
              border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;
              background:#DAEDF3;padding:0cm 0cm 0cm 0cm;height:12.65pt">
                            <p class="TableParagraph" style="margin-left:50.75pt;line-height:11.7pt"><b><span
                                        lang="ES" style="color:black">ESTRATEGIAS<span
                                            style="letter-spacing:1.2pt"> </span>METODOLÓGICAS</span></b></p>
                        </td>
                        <td width="259" colspan="4" valign="top"
                            style="width:194.2pt;border-top:none;
              border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;
              background:#DAEDF3;padding:0cm 0cm 0cm 0cm;height:12.65pt">
                            <p class="TableParagraph" style="margin-left:8.15pt;line-height:11.7pt"><b><span
                                        lang="ES" style="color:black">RECURSOS/<span
                                            style="letter-spacing:.75pt"> </span>OBJETOS<span
                                            style="letter-spacing:.8pt"> </span>DE<span style="letter-spacing:.8pt">
                                        </span>APRENDIZAJE</span></b></p>
                        </td>
                    </tr>
                    <tr style="height:51.9pt">
                        <td width="394" colspan="8" valign="top"
                            style="width:295.45pt;border:solid black 1.0pt;
              border-top:none;padding:0cm 0cm 0cm 0cm;height:51.9pt">
                            <p class="TableParagraph"><span lang="ES"
                                    style="font-size:12.0pt;font-family:
              &quot;Arial MT&quot;,sans-serif">Socialización
                                    del syllabus<span style="letter-spacing:
              .05pt"> </span>Indicaciones
                                    generales,<span style="letter-spacing:.05pt"> </span>calificaciones,<span
                                        style="letter-spacing:-2.55pt"> </span></span><span lang="ES"
                                    style="font-size:
              12.0pt;font-family:&quot;Arial MT&quot;,sans-serif">trabajos<span
                                        style="letter-spacing:
              -.3pt"> </span>en<span
                                        style="letter-spacing:-.2pt"> </span>clase<span style="letter-spacing:-.25pt">
                                    </span>autónomos</span></p>
                            <p class="TableParagraph"><b><span lang="ES"
                                        style="font-size:12.0pt">Diagnóstico<span style="letter-spacing:.75pt">
                                        </span>y<span style="letter-spacing:.85pt"> </span>Nivelación</span></b></p>
                        </td>
                        <td width="331" colspan="7" valign="top"
                            style="width:248.2pt;border-top:none;
              border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;
              padding:0cm 0cm 0cm 0cm;height:51.9pt">
                            <p class="TableParagraph"
                                style="margin-top:.05pt;margin-right:48.25pt;
              margin-bottom:0cm;margin-left:23.9pt;margin-bottom:.0001pt;text-indent:-18.0pt;
              line-height:98%">
                                <span lang="ES" style="font-family:Symbol">·<span
                                        style="font:7.0pt &quot;Times New Roman&quot;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    </span></span><span lang="ES"
                                    style="font-family:&quot;Arial MT&quot;,sans-serif">Socialización<span
                                        style="letter-spacing:.55pt"> </span>de<span style="letter-spacing:.75pt">
                                    </span>instrumentos<span style="letter-spacing:.5pt"> </span>curriculares<span
                                        style="letter-spacing:
              .8pt"> </span>y<span
                                        style="letter-spacing:-2.3pt"> </span></span><span lang="ES"
                                    style="font-family:&quot;Arial MT&quot;,sans-serif">Evaluación</span>
                            </p>
                            <p class="TableParagraph"
                                style="margin-left:23.9pt;text-indent:-18.05pt;
              line-height:13.4pt"><span
                                    lang="ES" style="font-family:Symbol">·<span
                                        style="font:7.0pt &quot;Times New Roman&quot;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    </span></span><span lang="ES"
                                    style="font-family:&quot;Arial MT&quot;,sans-serif">Presentación<span
                                        style="letter-spacing:.6pt"> </span>de<span style="letter-spacing:.65pt">
                                    </span>contenidos</span></p>
                        </td>
                        <td width="259" colspan="4" valign="top"
                            style="width:194.2pt;border-top:none;
              border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;
              padding:0cm 0cm 0cm 0cm;height:51.9pt">
                            <p class="TableParagraph"
                                style="margin-left:23.8pt;text-indent:-18.05pt;
              line-height:13.35pt">
                                <span lang="ES" style="font-family:Symbol">·<span
                                        style="font:7.0pt &quot;Times New Roman&quot;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    </span></span><span lang="ES"
                                    style="font-family:&quot;Arial MT&quot;,sans-serif">Sílabo<span
                                        style="letter-spacing:.45pt"> </span>de<span style="letter-spacing:.45pt">
                                    </span>Asignatura</span>
                            </p>
                            <p class="TableParagraph"
                                style="margin-left:23.8pt;text-indent:-18.05pt;
              line-height:13.4pt"><span
                                    lang="ES" style="font-family:Symbol">·<span
                                        style="font:7.0pt &quot;Times New Roman&quot;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    </span></span><span lang="ES"
                                    style="font-family:&quot;Arial MT&quot;,sans-serif">Diapositivas</span></p>
                        </td>
                    </tr>
                    <tr style="height:27.7pt">
                        <td width="984" colspan="19" valign="top"
                            style="width:737.85pt;border:solid black 1.0pt;
              border-top:none;padding:0cm 0cm 0cm 0cm;height:27.7pt">
                            <p class="TableParagraph" style="line-height:12.6pt"><b><span
                                        lang="ES">EVALUACIÓN</span></b></p>
                            <p class="TableParagraph" style="line-height:12.6pt"><b><span
                                        lang="ES">Técnica:<span style="letter-spacing:.55pt">
                                        </span></span></b><span lang="ES"
                                    style="font-family:&quot;Arial MT&quot;,sans-serif">Situación<span
                                        style="letter-spacing:
              .5pt"> </span>Orales<span
                                        style="letter-spacing:.45pt"> </span>de<span style="letter-spacing:.45pt">
                                    </span>Evaluación&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                </span><b><span lang="ES">Instrumento:<span style="letter-spacing:.7pt">
                                        </span></span></b><span lang="ES"
                                    style="font-family:&quot;Arial MT&quot;,sans-serif">Diálogo</span></p>
                        </td>
                    </tr>
                    <tr style="height:12.55pt">
                        <td width="984" colspan="19" valign="top"
                            style="width:737.85pt;border:solid black 1.0pt;
              border-top:none;background:#DAEDF3;padding:0cm 0cm 0cm 0cm;height:12.55pt">
                            <p class="TableParagraph" align="center"
                                style="margin-top:0cm;margin-right:165.1pt;
              margin-bottom:0cm;margin-left:167.6pt;margin-bottom:.0001pt;text-align:center;
              line-height:11.6pt">
                                <b><span lang="ES" style="color:black">COMPONENTE<span
                                            style="letter-spacing:.8pt"> </span>DE<span style="letter-spacing:.85pt">
                                        </span>APRENDIZAJE<span style="letter-spacing:.85pt"> </span>AUTÓNOMO<span
                                            style="letter-spacing:
              1.0pt"> </span>/<span
                                            style="letter-spacing:.9pt"> </span>ACTIVIDADES<span
                                            style="letter-spacing:.85pt"> </span>PREVIAS<span
                                            style="letter-spacing:.85pt">
                                        </span>SIGUIENTE<span style="letter-spacing:.95pt"> </span>SEMANA</span></b>
                            </p>
                        </td>
                    </tr>
                    <tr style="height:12.55pt">
                        <td width="187" colspan="4" valign="top"
                            style="width:140.05pt;border:solid black 1.0pt;
              border-top:none;background:#DAEDF3;padding:0cm 0cm 0cm 0cm;height:12.55pt">
                            <p class="TableParagraph" style="line-height:11.6pt"><b><span lang="ES"
                                        style="color:black">ACTIVIDAD<span style="letter-spacing:.75pt">
                                        </span>INDIVIDUAL</span></b></p>
                        </td>
                        <td width="75" valign="top"
                            style="width:56.6pt;border-top:none;border-left:none;
              border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;padding:0cm 0cm 0cm 0cm;
              height:12.55pt">
                            <p class="TableParagraph" align="center"
                                style="margin-left:.55pt;text-align:
              center;line-height:11.6pt"><span
                                    lang="ES" style="font-family:&quot;Arial MT&quot;,sans-serif">X</span></p>
                        </td>
                        <td width="463" colspan="10" rowspan="4" valign="top"
                            style="width:347.0pt;
              border-top:none;border-left:none;border-bottom:solid black 1.0pt;border-right:
              solid black 1.0pt;padding:0cm 0cm 0cm 0cm;height:12.55pt">
                            <p class="TableParagraph" style="margin-left:5.45pt;line-height:12.6pt"><b><span
                                        lang="ES">Metodología/Indicaciones</span></b></p>
                            <p class="TableParagraph" style="margin-left:5.45pt;line-height:13.4pt"><span
                                    lang="ES"
                                    style="font-family:&quot;Calibri&quot;,sans-serif">Nivelación</span></p>
                        </td>
                        <td width="259" colspan="4" rowspan="4" valign="top"
                            style="width:194.2pt;border-top:
              none;border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;
              padding:0cm 0cm 0cm 0cm;height:12.55pt">
                            <p class="TableParagraph" style="margin-left:5.75pt"><b><span
                                        lang="ES">Producto<span style="letter-spacing:.25pt">
                                        </span>entregable<span style="letter-spacing:
              .3pt">
                                        </span>por<span style="letter-spacing:.15pt"> </span>el<span
                                            style="letter-spacing:.2pt"> </span>estudiante<span
                                            style="letter-spacing:
              .05pt"> </span></span></b><span
                                    lang="ES"
                                    style="font-family:&quot;Arial MT&quot;,sans-serif">Actualización<span
                                        style="letter-spacing:.55pt"> </span>de<span style="letter-spacing:.55pt">
                                    </span>la<span style="letter-spacing:.55pt"> </span>asignatura<span
                                        style="letter-spacing:
              .4pt"> </span>y<span
                                        style="letter-spacing:.5pt"> </span>determinar<span
                                        style="letter-spacing:.55pt"> </span>un<span style="letter-spacing:-2.3pt">
                                    </span></span><span lang="ES"
                                    style="font-family:&quot;Arial MT&quot;,sans-serif">punto<span
                                        style="letter-spacing:-.15pt"> </span>de<span style="letter-spacing:-.3pt">
                                    </span>partida.</span></p>
                        </td>
                    </tr>
                    <tr style="height:12.7pt">
                        <td width="187" colspan="4" valign="top"
                            style="width:140.05pt;border:solid black 1.0pt;
              border-top:none;background:#DAEDF3;padding:0cm 0cm 0cm 0cm;height:12.7pt">
                            <p class="TableParagraph" style="line-height:11.7pt"><b><span lang="ES"
                                        style="color:black">ACTIVIDAD<span style="letter-spacing:1.0pt">
                                        </span>COLABORATIVA</span></b></p>
                        </td>
                        <td width="75" valign="top"
                            style="width:56.6pt;border-top:none;border-left:none;
              border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;padding:0cm 0cm 0cm 0cm;
              height:12.7pt">
                            <p class="TableParagraph" style="margin-left:0cm"><span lang="ES"
                                    style="font-size:9.0pt;font-family:&quot;Times New Roman&quot;,serif">&nbsp;</span>
                            </p>
                        </td>
                    </tr>
                    <tr style="height:12.55pt">
                        <td width="187" colspan="4" valign="top"
                            style="width:140.05pt;border:solid black 1.0pt;
              border-top:none;background:#DAEDF3;padding:0cm 0cm 0cm 0cm;height:12.55pt">
                            <p class="TableParagraph" style="line-height:11.6pt"><b><span lang="ES"
                                        style="color:black">TIEMPO<span style="letter-spacing:.65pt"> </span>DE<span
                                            style="letter-spacing:.65pt"> </span>DEDICACIÓN</span></b></p>
                        </td>
                        <td width="75" valign="top"
                            style="width:56.6pt;border-top:none;border-left:none;
              border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;padding:0cm 0cm 0cm 0cm;
              height:12.55pt">
                            <p class="TableParagraph" align="center"
                                style="margin-top:0cm;margin-right:1.95pt;
              margin-bottom:0cm;margin-left:2.45pt;margin-bottom:.0001pt;text-align:center;
              line-height:11.6pt">
                                <span lang="ES" style="font-family:&quot;Arial MT&quot;,sans-serif">4<span
                                        style="letter-spacing:.25pt"> </span>horas</span>
                            </p>
                        </td>
                    </tr>
                    <tr style="height:12.55pt">
                        <td width="187" colspan="4" valign="top"
                            style="width:140.05pt;border:solid black 1.0pt;
              border-top:none;background:#DAEDF3;padding:0cm 0cm 0cm 0cm;height:12.55pt">
                            <p class="TableParagraph" style="line-height:11.6pt"><b><span lang="ES"
                                        style="color:black">FECHA<span style="letter-spacing:.65pt"> </span>DE<span
                                            style="letter-spacing:.7pt"> </span>PRESENTACIÓN</span></b></p>
                        </td>
                        <td width="75" valign="top"
                            style="width:56.6pt;border-top:none;border-left:none;
              border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;padding:0cm 0cm 0cm 0cm;
              height:12.55pt">
                            <p class="TableParagraph" align="center"
                                style="margin-top:0cm;margin-right:1.9pt;
              margin-bottom:0cm;margin-left:2.55pt;margin-bottom:.0001pt;text-align:center;
              line-height:11.6pt">
                                <span lang="ES"
                                    style="font-family:&quot;Arial MT&quot;,sans-serif">14/06/2021</span>
                            </p>
                        </td>
                    </tr>
                    <tr style="height:36.7pt">
                        <td width="488" colspan="10" valign="top"
                            style="width:366.15pt;border:solid black 1.0pt;
              border-top:none;padding:0cm 0cm 0cm 0cm;height:36.7pt">
                            <p class="TableParagraph" style="margin-top:.05pt;line-height:9.2pt"><b><span
                                        lang="ES" style="font-size:8.0pt">BIBLIOGRAFÍA</span></b></p>
                            <p class="TableParagraph"
                                style="margin-top:0cm;margin-right:6.85pt;margin-bottom:
              0cm;margin-left:41.4pt;margin-bottom:.0001pt;text-indent:-18.0pt;line-height:
              13.4pt">
                                <span lang="ES" style="font-family:Symbol">·<span
                                        style="font:7.0pt &quot;Times New Roman&quot;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    </span></span><span lang="ES"
                                    style="font-family:&quot;Calibri&quot;,sans-serif">Torres
                                    Remon, A. (2012). <i>Programación Orientada a Objetos con Visual<span
                                            style="letter-spacing:-2.35pt"> </span>Basic<span
                                            style="letter-spacing:-.05pt">
                                        </span>2012. </i>Lima,<span style="letter-spacing:-.1pt"> </span>Perú:<span
                                        style="letter-spacing:-.1pt"> </span>MACRO E.I.R.L.</span>
                            </p>
                        </td>
                        <td width="496" colspan="9" valign="top"
                            style="width:371.7pt;border-top:none;
              border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;
              padding:0cm 0cm 0cm 0cm;height:36.7pt">
                            <p class="TableParagraph"
                                style="margin-top:.05pt;margin-right:0cm;margin-bottom:
              0cm;margin-left:6.0pt;margin-bottom:.0001pt">
                                <b><span lang="ES" style="font-size:8.0pt">WEB<span style="letter-spacing:.2pt">
                                        </span>GRAFÍA</span></b>
                            </p>
                        </td>
                    </tr>
                    <tr style="height:50.5pt">
                        <td width="488" colspan="10" valign="top"
                            style="width:366.15pt;border:solid black 1.0pt;
              border-top:none;padding:0cm 0cm 0cm 0cm;height:50.5pt">
                            <p class="TableParagraph" style="margin-left:0cm"><b><span lang="ES"
                                        style="font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif">&nbsp;</span></b>
                            </p>
                            <p class="TableParagraph"
                                style="margin-top:.45pt;margin-right:0cm;margin-bottom:
              0cm;margin-left:0cm;margin-bottom:.0001pt">
                                <b><span lang="ES"
                                        style="font-size:
              9.5pt;font-family:&quot;Times New Roman&quot;,serif">&nbsp;</span></b>
                            </p>
                            <p class="TableParagraph" align="center"
                                style="margin-top:0cm;margin-right:134.05pt;
              margin-bottom:0cm;margin-left:135.2pt;margin-bottom:.0001pt;text-align:center;
              line-height:12.65pt">
                                <span lang="ES" style="font-family:&quot;Arial MT&quot;,sans-serif">Ing.<span
                                        style="letter-spacing:.35pt"> </span>Juan<span style="letter-spacing:.4pt">
                                    </span>Espín<span style="letter-spacing:.3pt"> </span>M.,<span
                                        style="letter-spacing:.3pt"> </span>Mg.</span>
                            </p>
                            <p class="TableParagraph" align="center"
                                style="margin-top:0cm;margin-right:134.0pt;
              margin-bottom:0cm;margin-left:135.2pt;margin-bottom:.0001pt;text-align:center;
              line-height:11.7pt">
                                <b><span lang="ES">DOCENTE</span></b>
                            </p>
                        </td>
                        <td width="496" colspan="9" valign="top"
                            style="width:371.7pt;border-top:none;
              border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;
              padding:0cm 0cm 0cm 0cm;height:50.5pt">
                            <p class="TableParagraph"
                                style="margin-top:.05pt;margin-right:0cm;margin-bottom:
              0cm;margin-left:0cm;margin-bottom:.0001pt">
                                <b><span lang="ES"
                                        style="font-size:
              1.0pt;font-family:&quot;Times New Roman&quot;,serif">&nbsp;</span></b>
                            </p>
                            <p class="TableParagraph" style="margin-left:123.3pt"><span lang="ES"
                                    style="font-size:10.0pt;font-family:&quot;Times New Roman&quot;,serif">&nbsp;</span>
                            </p>
                            <p class="TableParagraph" style="margin-left:123.3pt"><span lang="ES"
                                    style="font-size:10.0pt;font-family:&quot;Times New Roman&quot;,serif">&nbsp;</span>
                            </p>
                            <p class="TableParagraph" align="center"
                                style="margin-top:0cm;margin-right:118.95pt;
              margin-bottom:0cm;margin-left:122.1pt;margin-bottom:.0001pt;text-align:center;
              line-height:11.05pt">
                                <b><span lang="ES">REPRESENTANTE<span
                                            style="letter-spacing:
              .75pt"> </span>DE<span
                                            style="letter-spacing:.75pt"> </span>CURSO</span></b>
                            </p>
                        </td>
                    </tr>
                    <tr height="0">
                        <td width="36" style="border:none"></td>
                        <td width="28" style="border:none"></td>
                        <td width="66" style="border:none"></td>
                        <td width="57" style="border:none"></td>
                        <td width="75" style="border:none"></td>
                        <td width="27" style="border:none"></td>
                        <td width="76" style="border:none"></td>
                        <td width="28" style="border:none"></td>
                        <td width="57" style="border:none"></td>
                        <td width="19" style="border:none"></td>
                        <td width="58" style="border:none"></td>
                        <td width="65" style="border:none"></td>
                        <td width="28" style="border:none"></td>
                        <td width="56" style="border:none"></td>
                        <td width="29" style="border:none"></td>
                        <td width="55" style="border:none"></td>
                        <td width="26" style="border:none"></td>
                        <td width="122" style="border:none"></td>
                        <td width="28" style="border:none"></td>
                    </tr>
                </tbody>
            </table>

            <p class="MsoBodyText"><span lang="ES">&nbsp;</span></p>

        </div>
    </main>

</body>

</html>
