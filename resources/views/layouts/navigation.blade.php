{{-- NAVBAR --}}
<nav id="navbar">
    <div class="nav-container">

        {{-- LOGO --}}
        <a class="navbar-brand-custom" href="{{ url('/') }}">
            <img src="{{ asset('asset/image/1.webp') }}" height="48" width="48" alt="Logo BBIB Singosari">
            <div>
                <div class="brand-title">BBIB Singosari</div>
                <div class="brand-subtitle">Kementerian Pertanian RI</div>
            </div>
        </a>

        {{-- MENU DESKTOP --}}
        <ul class="nb-nav-menu" id="navMenu">
            <li><a class="nb-nav-link {{ Request::is('/') ? 'nb-active' : '' }}" href="{{ url('/') }}">Beranda</a></li>
            <li><a class="nb-nav-link" href="{{ url('/') }}#tentang">Profil</a></li>
            <li><a class="nb-nav-link" href="{{ url('/') }}#katalog">Katalog</a></li>
            <li><a class="nb-nav-link" href="{{ url('/') }}#fasilitas">Info Ternak</a></li>
            <li><a class="nb-nav-link" href="{{ url('/') }}#berita">Layanan</a></li>

            <li class="nb-mobile-auth">
                <hr class="nb-mobile-divider">
                @auth
                    <a class="nb-nav-link" href="{{ route('my.orders') }}">Pesanan Saya</a>
                    <a class="nb-nav-link" href="{{ route('profile.edit') }}">Edit Profil</a>
                    <form action="{{ route('logout') }}" method="POST" style="margin:4px 0">
                        @csrf
                        <button class="nb-btn-logout">Logout</button>
                    </form>
                @else
                    <div class="nb-mobile-auth-row">
                        <a href="{{ route('login') }}" class="nb-btn nb-btn-outline">Login</a>
                        <a href="{{ route('register') }}" class="nb-btn">Register</a>
                    </div>
                @endauth
            </li>
        </ul>

        {{-- KANAN --}}
        <div class="nb-right">

            <a href="{{ route('cart.index') }}" class="nb-btn-cart" aria-label="Keranjang">
                <i class="bi bi-cart3"></i>
                @if(($cartCount ?? 0) > 0)
                    <span class="nb-cart-badge">{{ $cartCount }}</span>
                @endif
            </a>

            @auth
                <div class="nb-dropdown" id="nbUserDropdown">
                    <button class="nb-btn-user" id="nbDropdownBtn">
                        <i class="bi bi-person-circle"></i>
                        <span class="nb-user-name">{{ Auth::user()->name }}</span>
                        <i class="bi bi-chevron-down nb-chevron"></i>
                    </button>
                    <ul class="nb-dropdown-menu" id="nbDropdownMenu">
                        <li>
                            <a class="nb-dropdown-item" href="{{ route('my.orders') }}">
                                <i class="bi bi-bag-check"></i> Pesanan Saya
                            </a>
                        </li>
                        <li>
                            <a class="nb-dropdown-item" href="{{ route('profile.edit') }}">
                                <i class="bi bi-person"></i> Edit Profil
                            </a>
                        </li>
                        <li><hr class="nb-dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button class="nb-dropdown-item nb-danger">
                                    <i class="bi bi-box-arrow-right"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            @else
                <div class="nb-auth-btns">
                    <a href="{{ route('login') }}" class="nb-btn nb-btn-outline">Login</a>
                    <a href="{{ route('register') }}" class="nb-btn">Register</a>
                </div>
            @endauth

            <button class="nb-hamburger" id="nbHamburger" aria-label="Buka menu" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>

        </div>
    </div>
</nav>

<script>
// SCROLL EFFECT
window.addEventListener('scroll', () => {
    document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 60);
    const btn = document.getElementById('backToTop');
    if (btn) btn.classList.toggle('show', window.scrollY > 400);
});

// HAMBURGER
const nbHam  = document.getElementById('nbHamburger');
const nbMenu = document.getElementById('navMenu');

nbHam.addEventListener('click', () => {
    const isOpen = nbMenu.classList.toggle('nb-open');
    nbHam.classList.toggle('nb-open', isOpen);
    nbHam.setAttribute('aria-expanded', isOpen);
});

document.addEventListener('click', e => {
    if (!nbHam.contains(e.target) && !nbMenu.contains(e.target)) {
        nbMenu.classList.remove('nb-open');
        nbHam.classList.remove('nb-open');
        nbHam.setAttribute('aria-expanded', false);
    }
});

// DROPDOWN USER
const nbDropBtn  = document.getElementById('nbDropdownBtn');
const nbDropMenu = document.getElementById('nbDropdownMenu');

if (nbDropBtn && nbDropMenu) {
    nbDropBtn.addEventListener('click', e => {
        e.stopPropagation();
        const isOpen = nbDropMenu.classList.toggle('nb-show');
        nbDropBtn.querySelector('.nb-chevron').style.transform = isOpen ? 'rotate(180deg)' : '';
    });

    document.addEventListener('click', e => {
        const wrapper = document.getElementById('nbUserDropdown');
        if (wrapper && !wrapper.contains(e.target)) {
            nbDropMenu.classList.remove('nb-show');
            nbDropBtn.querySelector('.nb-chevron').style.transform = '';
        }
    });
}

// ===== ACTIVE SECTION =====
const sections = document.querySelectorAll('section[id]');
const nbLinks  = document.querySelectorAll('.nb-nav-link');

window.addEventListener('scroll', () => {
    let current = '';
    sections.forEach(sec => {
        const top    = window.scrollY;
        const offset = sec.offsetTop - 150;
        if (top >= offset && top < offset + sec.offsetHeight) current = sec.id;
    });
    nbLinks.forEach(link => {
        link.classList.remove('nb-active');
        if (link.getAttribute('href') === '#' + current) link.classList.add('nb-active');
    });
});
</script>

<style>
    
/* NAVBAR */
#navbar {
    position: fixed;
    top: 0; left: 0; right: 0;
    height: 72px;
    background: #fff;
    z-index: 9999;
    border-bottom: 0.5px solid #e8e8e8;
    transition: box-shadow .3s;
}
#navbar.scrolled { box-shadow: 0 4px 24px rgba(0,0,0,.07); }

.nav-container {
    max-width: 1280px;
    margin: 0 auto;
    height: 100%;
    padding: 0 24px;
    display: flex;
    align-items: center;
    justify-content: space-between; /* ← tambah ini */
    gap: 16px;
}

/* BRAND */
.navbar-brand-custom {
  display: flex;
  align-items: center;
  gap: 10px;
  text-decoration: none;
  flex-shrink: 0;
}
.brand-title {
  font-family: 'Playfair Display', serif;
  font-size: .95rem;
  font-weight: 700;
  color: #111;
  line-height: 1.2;
}
.brand-subtitle { font-size: .7rem; color: #999; }

/* MENU */
.nb-nav-menu {
  display: flex;
  align-items: center;
  list-style: none;
  gap: 2px;
  margin: 0 auto;
  padding: 0;
}

.nb-nav-link {
  display: block;
  padding: 7px 14px;
  border-radius: 8px;
  text-decoration: none !important;
  color: #333 !important;
  font-size: 1.2rem;
  font-weight: 500;
  transition: background .15s, color .15s;
  white-space: nowrap;
}
.nb-nav-link:hover { 
  background: #f4f4f4; 
  color: #111 !important; 
}

.nb-nav-link.nb-active { 
  background: #198754 !important; 
  color: #fff !important; }

/* KANAN */
.nb-right {
  display: flex;
  align-items: center;
  gap: 8px;
  flex-shrink: 0;
  margin-left: auto; /* ← dorong ke kanan */
}

/* CART */
.nb-btn-cart {
  position: relative;
  width: 38px; height: 38px;
  border-radius: 10px;
  background: #198754;
  color: #fff !important;
  border: none;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 17px;
  text-decoration: none;
  transition: background .15s;
}
.nb-btn-cart:hover { 
  background: #157347; 
}

.nb-cart-badge {
  position: absolute;
  top: -5px; right: -5px;
  min-width: 18px; height: 18px;
  padding: 0 4px;
  border-radius: 50px;
  background: #dc3545;
  color: #fff;
  font-size: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 600;
  border: 2px solid #fff;
}

/* AUTH BUTTONS */
.nb-auth-btns { 
  display: flex; 
  align-items: 
  center; gap: 6px; }

.nb-btn {
  padding: 7px 16px;
  border-radius: 8px;
  background: #198754;
  color: #fff !important;
  border: none;
  cursor: pointer;
  font-size: .83rem;
  font-weight: 500;
  text-decoration: none !important;
  transition: background .15s;
  display: inline-flex;
  align-items: center;
}
.nb-btn:hover { 
  background: #157347; 
  color: #fff !important; 
}

.nb-btn.nb-btn-outline {
  background: transparent;
  border: 1.5px solid #198754;
  color: #198754 !important;
}
.nb-btn.nb-btn-outline:hover { 
  background: #f0faf5; 
}

/* DROPDOWN USER */
.nb-dropdown { 
  position: relative; 
}

.nb-btn-user {
  display: flex;
  align-items: center;
  gap: 6px;
  padding: 7px 12px;
  border-radius: 8px;
  border: 1.5px solid #ddd;
  background: #fff;
  cursor: pointer;
  font-size: .83rem;
  font-weight: 500;
  color: #333;
  transition: border-color .15s;
}
.nb-btn-user:hover { 
  border-color: #198754; 
}

.nb-chevron {
  font-size: 11px;
  transition: transform .2s;
}

.nb-user-name {
  max-width: 110px;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.nb-dropdown-menu {
  display: none;
  position: absolute;
  right: 0;
  top: calc(100% + 8px);
  background: #fff;
  border: 0.5px solid #e0e0e0;
  border-radius: 12px;
  min-width: 190px;
  padding: 6px;
  box-shadow: 0 8px 32px rgba(0,0,0,.1);
  list-style: none;
  z-index: 10000;
  margin: 0;
}
.nb-dropdown-menu.nb-show { 
  display: block; 
}

.nb-dropdown-item {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 8px 10px;
  border-radius: 8px;
  text-decoration: none !important;
  color: #333 !important;
  font-size: .86rem;
  background: none;
  border: none;
  width: 100%;
  text-align: left;
  cursor: pointer;
  transition: background .15s;
}
.nb-dropdown-item:hover { 
  background: #f4f4f4; 
}

.nb-dropdown-item.nb-danger { 
  color: #dc3545 !important; 
}

.nb-dropdown-item.nb-danger:hover { 
  background: #fff5f5; 
}

.nb-dropdown-item i { 
  font-size: 15px; flex-shrink: 0; 
}

.nb-dropdown-divider {
  border: none;
  border-top: .5px solid #eee;
  margin: 4px 0;
}

/* HAMBURGER */
.nb-hamburger {
  display: none;
  flex-direction: column;
  gap: 5px;
  cursor: pointer;
  padding: 8px;
  border: none;
  background: none;
  border-radius: 8px;
  transition: background .15s;
}
.nb-hamburger:hover { 
  background: #f4f4f4; 
}

.nb-hamburger span {
  display: block;
  width: 22px; height: 2px;
  background: #333;
  border-radius: 2px;
  transition: transform .3s, opacity .3s;
}
.nb-hamburger.nb-open span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
.nb-hamburger.nb-open span:nth-child(2) { opacity: 0; }
.nb-hamburger.nb-open span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }

/* MOBILE AUTH */
.nb-mobile-auth { 
  display: none; 
}

.nb-mobile-divider { 
  border: none; 
  border-top: .5px solid #eee; 
  margin: 8px 0; }

.nb-mobile-auth-row { 
  display: flex; 
  gap: 8px; 
  flex-wrap: wrap; 
  padding: 4px 0; 
}

.nb-btn-logout {
  width: 100%;
  padding: 9px 14px;
  border-radius: 8px;
  border: 1.5px solid #dc3545;
  background: none;
  color: #dc3545;
  font-size: .88rem;
  font-weight: 500;
  cursor: pointer;
  text-align: left;
  transition: background .15s;
}
.nb-btn-logout:hover { 
  background: #fff5f5; 
}

/* RESPONSIVE */
@media (max-width: 900px) {
  .nb-nav-menu {
    display: none;
    position: fixed;
    top: 72px;
    left: 0; right: 0;
    background: #fff;
    flex-direction: column;
    align-items: stretch;
    padding: 12px 16px 20px;
    border-bottom: .5px solid #e8e8e8;
    box-shadow: 0 8px 24px rgba(0,0,0,.08);
    gap: 2px;
    overflow-y: auto;
    max-height: calc(100vh - 72px);
    z-index: 9998;
  }
  .nb-nav-menu.nb-open { display: flex; }
  .nb-mobile-auth { display: block; }
  .nb-auth-btns { display: none; }
  .nb-hamburger { display: flex; }
  .nb-user-name { display: none; }
}

@media (max-width: 480px) {
  .nav-container { padding: 0 16px; }
  .brand-subtitle { display: none; }
}
</style>