<div class="sidebar bg-dark text-white vh-100 p-3">
    <ul class="nav flex-column">

        <li class="nav-item">
            <a class="nav-link text-white {{ Request::is('beranda') ? 'active bg-primary' : '' }}" href="/beranda">
                <i class="bi bi-house-door-fill me-2"></i> Beranda
            </a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white {{ Request::is('dashboard') ? 'active bg-primary' : '' }}" href="/dashboard">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
          </a>
        </li>

        <li class="border-top my-3"></li>

        {{-- Data Master Collapsible --}}
        <li class="nav-item">
            <a class="nav-link text-white d-flex justify-content-between align-items-center"
               data-bs-toggle="collapse" 
               href="#dataMasterCollapse" 
               role="button"
               aria-expanded="{{ Request::is('pelanggan*') || Request::is('produk*') || Request::is('katagori*') ? 'true' : 'false' }}"
               aria-controls="dataMasterCollapse">
                <span><i class="bi bi-folder-fill me-2"></i> Data Master</span>
                <i class="bi bi-caret-down-fill small"></i>
            </a>

            <div class="collapse ms-3 {{ Request::is('pelanggan*') || Request::is('produk*') || Request::is('katagori*') ? 'show' : '' }}" id="dataMasterCollapse">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link text-white {{ Request::is('pelanggan*') ? 'active bg-primary' : '' }}" href="/pelanggan">
                            <i class="bi bi-person-lines-fill me-2"></i> Pelanggan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white {{ Request::is('produk*') ? 'active bg-primary' : '' }}" href="/produk">
                            <i class="bi bi-box-seam-fill me-2"></i> Produk
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white {{ Request::is('katagori*') ? 'active bg-primary' : '' }}" href="/katagori">
                            <i class="bi bi-tags-fill me-2"></i> Katagori
                        </a>
                    </li>
                </ul>
            </div>
        </li>

        <li class="border-top my-3"></li>

        <li class="nav-item mt-2">
            <a href="#" class="nav-link text-white" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </a>
        </li>

        <form id="logout-form" action="/logout" method="POST" class="d-none">
            @csrf
        </form>

    </ul>
</div>
