<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top" id="navbar">
    <div class="container">
        <!-- BRAND -->
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ url('/') }}">
            <img src="{{ asset('asset/image/1.webp') }}" height="52" width="52" alt="Logo BBIB Singosari">
             <div class="brand-text">
                <div class="brand-title">
                    BBIB Singosari
                </div>
                <div class="brand-subtitle">
                    Kementerian Pertanian RI
                </div>
            </div>
        </a>

        <!-- TOGGLER -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- MENU -->
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-1">
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" href="{{ url('/') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/') }}#tentang">Profil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/') }}#katalog">Katalog</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/') }}#fasilitas">Info Ternak</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/') }}#berita">Layanan</a>
                </li>
            </ul>

            <!-- RIGHT BUTTON -->
            <div class="d-flex gap-2 align-items-center">
                <a href="{{ route('cart.index') }}" class="btn btn-cart position-relative">
                    <i class="bi bi-cart3"></i>
                    <span class="cart-badge">{{ $cartCount ?? 0 }}</span>
                </a>

                @auth
                {{-- DROPDOWN USER --}}
                <div class="dropdown">
                    <button class="btn btn-outline-dark btn-sm dropdown-toggle d-flex align-items-center gap-1" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle"></i>
                        {{ Auth::user()->name }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="{{ route('my.orders') }}">
                                <i class="bi bi-bag-check me-2"></i>Pesanan Saya
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                <i class="bi bi-person me-2"></i>Edit Profil
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
                @endauth

                @guest
                <a href="{{ url('/login') }}" class="btn btn-login text-white btn-sm">Login</a>
                <a href="{{ url('/register') }}" class="btn btn-login text-white btn-sm">Register</a>
                @endguest
            </div>
        </div>
    </div>
</nav>

<!-- SCRIPT FIXED -->
<script>
const navbar = document.getElementById('navbar');
const navLinks = document.querySelectorAll('.nav-link');

/* SCROLL EFFECT */
window.addEventListener('scroll', () => {

    // navbar shadow effect
    if (window.scrollY > 80) {
        navbar.classList.add('scroll-nav-active');
    } else {
        navbar.classList.remove('scroll-nav-active');
    }

    // back to top button (optional)
    const btn = document.getElementById('backToTop');
    if (btn) {
        btn.classList.toggle('show', window.scrollY > 400);
    }
});


/* ACTIVE MENU FIX (SECTION BASED) */
const sections = document.querySelectorAll('section[id]');

window.addEventListener('scroll', () => {

    let current = '';

    sections.forEach(sec => {
        const top = window.scrollY;
        const offset = sec.offsetTop - 150;
        const height = sec.offsetHeight;

        if (top >= offset && top < offset + height) {
            current = sec.getAttribute('id');
        }
    });

    navLinks.forEach(link => {
        link.classList.remove('active');

        const href = link.getAttribute('href');

        if (href === '#' + current) {
            link.classList.add('active');
        }
    });

});
</script>

