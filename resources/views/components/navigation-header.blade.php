    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark d-flex align-items-center">
            <!-- Sidebar Toggle-->
            <button class="btn btn-link btn-sm order-0 me-2" id="sidebarToggle"><i class="fas fa-bars"></i></button>
            <!-- Navbar Brand-->
            <a class="navbar-brand ps-3" href="{{ route('panel') }}" target="_blank">DataFact Sistema de Gestión</a>
            <form class="d-none d-md-inline-block form-inline me-0 me-md-3 my-2 my-md-0">
            </form>
            <!-- Navbar-->
            <ul class="navbar-nav ms-auto me-3 me-lg-4">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="{{ route('profile.index')}}">Configurar Perfil</a></li>
<!--                        <li><a class="dropdown-item" href="#!">Registro de actividad</a></li>-->
                        <li><hr class="dropdown-divider" /></li>
                        <li><a class="dropdown-item" href="{{ route('logout')}}">Cerrar sesión</a></li>
                    </ul>
                </li>
            </ul>
        </nav>
