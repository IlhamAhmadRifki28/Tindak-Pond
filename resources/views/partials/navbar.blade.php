<nav class="navbar navbar-dark bg-dark fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="/beranda">Tindak Pond</a>

        <ul class="navbar-nav ms-auto me-3">
            @auth
                <li class="nav-item">
                    <a class="nav-link text-white" href="#" role="button">
                        Selamat Datang, {{ auth()->user()->nama }}
                    </a>
                    
                </li>
            @endauth
        </ul>
    </div>
</nav>