<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Title -->
    <title>@yield('title')</title>

    <!-- Custom fonts for this template-->
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <script src="https://cdn.ckeditor.com/ckeditor5/35.0.1/classic/ckeditor.js"></script>

    <!-- Fonts -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"
        integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Styles -->
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/datatables/datatables-bs4/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet">

    <style>
        #userDropdown {
            transition: all 300ms;
        }

        #userDropdown:hover {
            transform: scale(1.05);
        }
    </style>

    @yield('style')




</head>

<body id="page-top">
    <div id="wrapper">
        <!-- Scroll to Top Button-->
        <a class="scroll-to-top rounded" href="#page-top">
            <i class="fas fa-angle-up"></i>
        </a>

        <!-- Nav Slide-->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center bg-white"
                href="{{ route('home') }}">
                <img src="https://www.itstena.edu.ec/img/itstena.png" style="width: 100%;" alt="logo">
            </a>

            <hr class="sidebar-divider my-0">

            <li class="nav-item active">
                <a class="nav-link" href="{{ route('home') }}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>

            @can('docente')
                @if ($materiasdedocente == null)
                @else
                    <hr class="sidebar-divider">
                    <div class="sidebar-heading text-white">
                        Personal
                    </div>
                    <li class="nav-item">
                        <a class="nav-link collapsed" href="{{ route('silabos') }}">
                            <i class="fas fa-fw fa-folder"></i>
                            <span>MIS SYLLABUS</span>
                        </a>
                        {{-- <div id="collapseSilabos" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                        <div class="bg-white py-2 collapse-inner rounded">
                            <h6 class="collapse-header">MIS SYLLABUS:</h6>
                            <a class="collapse-item" href="{{ route('silabos') }}"><i class="fa-solid fa-file-lines"></i>
                                Ver Syllabus</a>
                            <a class="collapse-item" href="{{ route('silabos.create') }}"><i class="fa-solid fa-file-circle-plus"></i> Nuevo
                                Syllabus</a>
                        </div>
                    </div> --}}
                    </li>
                    {{-- <li class="nav-item">
                    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseMaterias"
                        aria-expanded="true" aria-controls="collapseMaterias">
                        <i class="fas fa-fw fa-folder"></i>
                        <span>MIS ASIGNATURAS</span>
                    </a>
                    <div id="collapseMaterias" class="collapse" aria-labelledby="headingTwo"
                        data-parent="#accordionSidebar">
                        <div class="bg-white py-2 collapse-inner rounded">
                            <h6 class="collapse-header">MIS ASIGNATURAS:</h6>
                            <a class="collapse-item" href="{{ route('silabos') }}"><i class="fa-solid fa-file-lines"></i>
                                Ver Syllabus</a>
                            <a class="collapse-item" href="cards.html"><i class="fa-solid fa-file-circle-plus"></i> Nuevo
                                Syllabus</a>
                        </div>
                    </div>
                </li> --}}
                @endif

            @endcan

            @can('cordinador')
                <hr class="sidebar-divider">
                <div class="sidebar-heading text-white">
                    General
                </div>
                <li class="nav-item">
                    <a class="nav-link collapsed" href="#" data-toggle="collapse"
                        data-target="#collapseUsuariosGeneral" aria-expanded="true" aria-controls="collapseUsuariosGeneral">
                        <i class="fas fa-fw fa-folder"></i>
                        <span>USUARIOS</span>
                    </a>
                    <div id="collapseUsuariosGeneral" class="collapse" aria-labelledby="headingTwo"
                        data-parent="#accordionSidebar">
                        <div class="bg-white py-2 collapse-inner rounded">
                            <h6 class="collapse-header">USUARIOS:</h6>
                            <a class="collapse-item" href="{{ route('docentes') }}"><i class="fa-solid fa-file-lines"></i>
                                Docentes</a>
                            @can('accesofull')
                                <a class="collapse-item" href="{{ route('cordinadores') }}"><i
                                        class="fa-solid fa-file-lines"></i>
                                    Coordinadores</a>
                                <a class="collapse-item" href="{{ route('administradores') }}"><i
                                        class="fa-solid fa-file-lines"></i>
                                    Administradores</a>
                            @endcan
                            <a class="collapse-item" href="{{ route('usuariosinactivos') }}"><i
                                    class="fa-solid fa-file-lines"></i>
                                Usuarios inactivos</a>


                        </div>
                    </div>
                </li>
            @endcan

            @can('accesofull')
                <hr class="sidebar-divider">
                <div class="sidebar-heading text-white">
                    Administración
                </div>

                <li class="nav-item">
                    <a class="nav-link collapsed" href="#" data-toggle="collapse"
                        data-target="#collapsePeriodosGeneral" aria-expanded="true" aria-controls="collapsePeriodosGeneral">
                        <i class="fas fa-fw fa-folder"></i>
                        <span>ADMINISTRACIÓN</span>
                    </a>
                    <div id="collapsePeriodosGeneral" class="collapse" aria-labelledby="headingTwo"
                        data-parent="#accordionSidebar">
                        <div class="bg-white py-2 collapse-inner rounded">
                            <h6 class="collapse-header"></h6>
                            <a class="collapse-item" href="{{ route('ciclos') }}"><i class="fa-solid fa-file-lines"></i>
                                Ciclo Académico</a>
                            <a class="collapse-item" href="{{ route('periodos') }}"><i class="fa-solid fa-file-lines"></i>
                                Períodos</a>
                            <a class="collapse-item" href="{{ route('paralelos') }}"><i
                                    class="fa-solid fa-file-lines"></i>
                                Paralelos</a>
                            <a class="collapse-item" href="{{ route('periodosacademicos') }}"><i
                                    class="fa-solid fa-file-lines"></i> Períodos Académicos</a>
                            <a class="collapse-item" href="{{ route('campos') }}"><i class="fa-solid fa-file-lines"></i>
                                Campos De Formación</a>
                            <a class="collapse-item" href="{{ route('unidad') }}"><i class="fa-solid fa-file-lines"></i>
                                Unidad Curricular</a>
                            <a class="collapse-item" href="{{ route('modalidades') }}"><i
                                    class="fa-solid fa-file-lines"></i>
                                Modalidades</a>
                            <a class="collapse-item" href="{{ route('jornadas') }}"><i
                                    class="fa-solid fa-file-lines"></i>
                                Jornadas</a>
                        </div>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('carreras') }}">
                        <i class="fas fa-fw fa-folder"></i>
                        <span>CARRERAS</span>
                    </a>
                    {{-- <div id="collapseCarrerasGeneral" class="collapse" aria-labelledby="headingTwo"
                        data-parent="#accordionSidebar">
                        <div class="bg-white py-2 collapse-inner rounded">
                            <h6 class="collapse-header">CARRERAS:</h6>
                            <a class="collapse-item" href="{{ route('carreras') }}"><i
                                    class="fa-solid fa-file-lines"></i> Ver Carreras</a>
                            <a class="collapse-item" href="{{ route('nuevacarrera') }}"><i
                                    class="fa-solid fa-file-circle-plus"></i> Nueva
                                Carrera</a>
                        </div>
                    </div> --}}
                </li>
                <li class="nav-item">
                    {{-- <a class="nav-link collapsed" href="#" data-toggle="collapse"
                        data-target="#collapseMateriasGeneral" aria-expanded="true"
                        aria-controls="collapseMateriasGeneral">
                        <i class="fas fa-fw fa-folder"></i>
                        <span>ASIGNATURAS</span>
                    </a> --}}
                    <a class="nav-link" href="{{ route('materias') }}">
                        <i class="fas fa-fw fa-folder"></i>
                        <span>ASIGNATURAS</span>
                    </a>
                    {{-- <div id="collapseMateriasGeneral" class="collapse" aria-labelledby="headingTwo"
                        data-parent="#accordionSidebar">
                        <div class="bg-white py-2 collapse-inner rounded">
                            <h6 class="collapse-header">ASIGNATURAS:</h6>
                            <a class="collapse-item" href="{{ route('materias') }}"><i
                                    class="fa-solid fa-file-lines"></i>
                                Ver Asignaturas</a>
                            <a class="collapse-item" href="{{ route('nuevamateria') }}"><i
                                    class="fa-solid fa-file-circle-plus"></i> Nueva
                                Asignatura</a>
                        </div>
                    </div> --}}
                </li>
                <li class="nav-item">
                    {{-- <a class="nav-link collapsed" href="#" data-toggle="collapse"
                        data-target="#collapseSilabosGeneral" aria-expanded="true"
                        aria-controls="collapseSilabosGeneral">
                        <i class="fas fa-fw fa-folder"></i>
                        <span>SYLLABUS</span>
                    </a> --}}
                    {{-- <a class="nav-link" href="{{ route('silabos') }}">
                        <i class="fas fa-fw fa-folder"></i>
                        <span>SYLLABUS</span>
                    </a> --}}
                    {{-- <div id="collapseSilabosGeneral" class="collapse" aria-labelledby="headingTwo"
                        data-parent="#accordionSidebar">
                        <div class="bg-white py-2 collapse-inner rounded">
                            <h6 class="collapse-header">SYLLABUS:</h6>
                            <a class="collapse-item" href="{{ route('silabos') }}"><i
                                    class="fa-solid fa-file-lines"></i> Ver Syllabus</a>
                        </div>
                    </div> --}}
                </li>
            @endcan




            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item dropdown no-arrow d-sm-none">
                            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
                                aria-labelledby="searchDropdown">
                                <form class="form-inline mr-auto w-100 navbar-search">
                                    <div class="input-group">
                                        <input type="text" class="form-control bg-light border-0 small"
                                            placeholder="Search for..." aria-label="Search"
                                            aria-describedby="basic-addon2">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="button">
                                                <i class="fas fa-search fa-sm"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </li>



                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-lg-inline text-gray-600 small"
                                    style="text-transform: uppercase;">{{ Auth::user()->name }}
                                    {{ Auth::user()->lastname }}</span>
                                <img class="img-profile rounded-circle"
                                    src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/59/User-avatar.svg/1024px-User-avatar.svg.png">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="{{ route('perfil', Auth::user()->id) }}">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Mi Perfil
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item text-danger" href="#" data-toggle="modal"
                                    data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2"></i>
                                    Logout
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                @yield('content')

                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Instituto Superior Tecnológico Tena
                            <script>
                                document.write(new Date().getFullYear());
                            </script>
                        </span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Quieres Salir?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Selecciona "Confirmar" para cerrar tu session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a href="{{ route('logout') }}" class="btn btn-primary"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Confirmar</a>
                    <form id="logout-form" class="d-none" action="{{ route('logout') }}" method="post">
                        @csrf
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>

    <!-- Custom scripts for all pages-->
    <script src="{{ asset('js/sb-admin-2.min.js') }}"></script>

    <!-- Page level plugins -->
    <script src="{{ asset('vendor/chart.js/Chart.min.js') }}"></script>

    <!-- Page level custom scripts -->
    <script src="{{ asset('js/demo/chart-area-demo.js') }}"></script>
    <script src="{{ asset('js/demo/chart-pie-demo.js') }}"></script>

    <script src="{{ asset('vendor/datatables/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('vendor/datatables/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>

    <script src="{{ asset('js/demo/datatables-demo.js') }}"></script>

    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @yield('scripts')

</body>

</html>
