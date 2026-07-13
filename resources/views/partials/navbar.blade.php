<style>
.custom-navbar{
    background:#ffffff;
    border-bottom:1px solid #e5e7eb;
    box-shadow:0 2px 12px rgba(0,0,0,.05);

    height:72px;
    min-height:72px;
    padding:0 1rem !important;

    position:sticky;
    top:0;
    z-index:1030;
}

.navbar-brand{
    display:flex;
    align-items:center;
    gap:.75rem;
    text-decoration:none;
    flex-shrink:0;
}

.brand-logo{
    width:65px;
    height:65px;
    object-fit:contain;
}

.brand-text{
    line-height:1.1;
}

.brand-title{
    font-size:1.4rem;
    font-weight:800;
    color:#0f172a;
    margin:0;
}

.brand-subtitle{
    font-size:.85rem;
    color:#64748b;
    margin:0;
}

.navbar-nav{
    gap:.35rem;
}

.nav-link{
    color:#475569 !important;
    font-weight:600;
    padding:.55rem .85rem !important;
    border-radius:10px;
    transition:.2s;
    white-space:nowrap;
    font-size:14px;
}

.nav-link:hover{
    background:#f1f5f9;
    color:#2563eb !important;
}

.nav-link.active{
    background:#eff6ff;
    color:#2563eb !important;
}

.user-box{
    display:flex;
    align-items:center;
    gap:.75rem;

    height:48px;

    padding:.4rem .85rem;
    border:1px solid #e2e8f0;
    border-radius:14px;
    background:#fff;
}

.user-avatar{
    width:38px;
    height:38px;
    border-radius:50%;
    background:linear-gradient(135deg,#2563eb,#3b82f6);
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:700;
    font-size:14px;
}

.user-name{
    font-size:.95rem;
    font-weight:700;
    color:#0f172a;
    line-height:1;
}

.user-role{
    font-size:.78rem;
    color:#64748b;
}

.main-menu{
    margin-left:0;
    margin-right:0;
}

.right-menu{
    /* margin-left:0; */
    flex-shrink:0;
}

.navbar-collapse{
    display:flex;
    align-items:center;
}

.dropdown-menu{
    border:none;
    border-radius:14px;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
}

.dropdown-item{
    padding:.65rem 1rem;
}

@media(max-width:991px){
    .navbar-collapse{
        margin-top:1rem;
    }

    .user-box{
        margin-top:.75rem;
    }

    .navbar,
    .custom-navbar,
    .navbar-expand-lg{
        min-height:72px !important;
        height:72px !important;
    }

    .navbar-collapse{
        align-items:center;
        height:100%;
    }
}
</style>

<nav class="navbar navbar-expand-lg custom-navbar">
    <div class="container-fluid">

        <a href="{{ route('dashboard') }}" class="navbar-brand">

            <img src="{{ asset('images/LogoJRP_nobg.png') }}"
                 alt="JRP Logo"
                 class="brand-logo">

            <div class="brand-text">
                <div class="brand-title">
                    JRP Premi
                </div>
                <div class="brand-subtitle">
                    Calculator & Management System
                </div>
            </div>

        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">

          <div class="ms-auto d-flex align-items-center">

            @if(Auth::check() && in_array(Auth::user()->role,['admin','karyawan']))
            <ul class="navbar-nav me-2">

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('jp-astor.*') ? 'active' : '' }}"
                       href="{{ route('jp-astor.index') }}">
                        🚗 JP-ASTOR
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('jrp-asdir.*') ? 'active' : '' }}"
                       href="{{ route('jrp-asdir.index') }}">
                        🏫 JRP-ASDIR
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('jp-aspriplus.*') ? 'active' : '' }}"
                       href="{{ route('jp-aspriplus.index') }}">
                        🛡️ JP-ASPRI Plus
                    </a>
                </li>

            </ul>
            @endif

            <ul class="navbar-nav align-items-center">

                @if(Auth::check())

                <li class="nav-item dropdown me-3">
                    <a class="nav-link dropdown-toggle"
                       href="#"
                       data-bs-toggle="dropdown">
                        <i class="bi bi-gear me-1"></i>
                        Setting
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end">

                        @if(Auth::user()->role === 'admin')
                        <li>
                            <a class="dropdown-item"
                               href="{{ route('setting.users.index') }}">
                                <i class="bi bi-people me-2"></i>
                                Kelola User
                            </a>
                        </li>

                        <li><hr class="dropdown-divider"></li>
                        @endif

                        <li>
                            <a class="dropdown-item"
                               href="{{ route('panduan.index') }}">
                                <i class="bi bi-book me-2"></i>
                                Panduan
                            </a>
                        </li>

                        <li><hr class="dropdown-divider"></li>

                        <li>
                            <a class="dropdown-item text-danger"
                               href="#"
                               onclick="event.preventDefault();
                               if(confirm('Apa Anda yakin ingin logout?')){
                                   document.getElementById('logout-form').submit();
                               }">
                                <i class="bi bi-box-arrow-right me-2"></i>
                                Logout
                            </a>
                        </li>

                    </ul>
                </li>

                <li class="nav-item">
                    <div class="user-box">

                        <div class="user-avatar">
                            {{ strtoupper(substr(Auth::user()->name,0,1)) }}
                        </div>

                        <div>
                            <div class="user-name">
                                {{ Auth::user()->name }}
                            </div>
                            <div class="user-role">
                                {{ ucfirst(Auth::user()->role) }}
                            </div>
                        </div>

                    </div>
                </li>

                @endif

            </ul>

        </div>

    </div>
</nav>

<form id="logout-form"
      action="{{ route('logout') }}"
      method="POST"
      class="d-none">
    @csrf
</form>