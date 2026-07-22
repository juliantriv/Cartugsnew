<nav class="navbar navbar-expand-lg navbar-dark navbar-cartugs">

    <div class="container">


        <a class="navbar-brand logo-cartugs"
           href="{{ route('admin.dashboard') }}">

            🚛 CARTUG´S

        </a>


        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#adminMenu">

            <span class="navbar-toggler-icon"></span>

        </button>



        <div class="collapse navbar-collapse"
             id="adminMenu">


            <ul class="navbar-nav ms-auto">


                <li class="nav-item">

                    <a class="nav-link"
                       href="{{ route('admin.dashboard') }}">

                        Dashboard

                    </a>

                </li>



                <li class="nav-item">

                    <form method="POST"
                          action="{{ route('logout') }}">

                        @csrf

                        <button class="btn btn-link nav-link">

                            Cerrar sesión

                        </button>

                    </form>

                </li>


            </ul>


        </div>


    </div>

</nav>