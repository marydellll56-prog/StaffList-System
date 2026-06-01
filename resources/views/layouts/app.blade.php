<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Blossom Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Jost:wght@300;400;500&display=swap');

        :root { --primary: #d4608a; --secondary: #f7d6e4; --light-bg: #fce8f0; --dark-text: #a04070; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { background-color: var(--light-bg); font-family: 'Jost', sans-serif; }

        /* Navbar */
        .navbar { background-color: var(--secondary) !important; border-bottom: 1px solid #e8b4cc; box-shadow: 0 2px 4px rgba(0,0,0,0.1); height: 56px; }
        .navbar-brand { font-family: 'Cormorant Garamond', serif; font-weight: 600; color: var(--dark-text) !important; font-size: 1.2rem; }
        .nav-link { color: #c07090 !important; font-weight: 500; font-size: 0.77rem; transition: color 0.2s; }
        .nav-link:hover { color: var(--dark-text) !important; }

        /* Sidebar */
        .sidebar { 
            background-color: var(--secondary); 
            width: 210px; 
            border-right: 1px solid #f0b8d0; 
            padding: 1.2rem 0; 
            position: fixed; 
            left: 0; 
            top: 56px; 
            height: calc(100vh - 56px); 
            overflow-y: auto;
            z-index: 1000;
        }
        .sidebar-toggle { display: none; cursor: pointer; color: var(--dark-text); border: none; background: none; font-size: 1.2rem; }
        
        .bp-sib-label { font-size: 0.65rem; font-weight: 500; letter-spacing: 2px; color: #d4608a; padding: 0 1.1rem 6px; margin-top: 0.8rem; text-transform: uppercase; }
        .sidebar-link { display: flex; align-items: center; gap: 9px; font-size: 0.8rem; color: #a06080; padding: 9px 1.1rem; border-left: 3px solid transparent; transition: all 0.18s; text-decoration: none; }
        .sidebar-link:hover { color: var(--dark-text); background-color: #f0c8dc; border-left-color: #e8a0c0; }
        .sidebar-link.active { color: var(--dark-text); background-color: #fbe0ee; border-left-color: #d4608a; font-weight: 500; }

        /* Main content */
        .main-content { margin-left: 210px; margin-top: 56px; padding: 1.8rem; min-height: calc(100vh - 56px); }

        /* Cards */
        .card { background: #fff0f6; border: 1px solid #f0c0d8; border-radius: 14px; }
        .card-header { background-color: var(--secondary); border-bottom: 1px solid #f0c0d8; color: var(--dark-text); font-weight: 600; }
        .bp-page-hd h1 { font-family: 'Cormorant Garamond', serif; font-size: 1.5rem; font-weight: 600; color: var(--dark-text); margin-bottom: 3px; }
        .bp-crumb { font-size: 0.75rem; color: #c090a8; }
        .bp-crumb span { color: #d4608a; }

        /* Stats */
        .bp-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px; margin-bottom: 1.5rem; }
        .bp-stat { background: #fff0f6; border: 1px solid #f0c0d8; border-radius: 12px; padding: 1rem 1.2rem; }
        .bp-stat-lbl { font-size: 0.68rem; font-weight: 500; letter-spacing: 1.5px; color: #c080a0; margin-bottom: 6px; text-transform: uppercase; }
        .bp-stat-val { font-family: 'Cormorant Garamond', serif; font-size: 2rem; font-weight: 600; color: var(--dark-text); line-height: 1; }
        .bp-stat-sub { font-size: 0.78rem; color: #d0a0b8; margin-top: 4px; }

        /* Table card header */
        .bp-card-hd { background: var(--secondary); border-bottom: 1px solid #f0c0d8; padding: 0.9rem 1.3rem; display: flex; align-items: center; justify-content: space-between; border-radius: 14px 14px 0 0; flex-wrap: wrap; gap: 1rem; }
        .bp-card-title { font-size: 0.8rem; font-weight: 500; letter-spacing: 1px; color: var(--dark-text); text-transform: uppercase; }
        .bp-add-btn { background: var(--primary); color: #fff5f9; font-family: 'Jost', sans-serif; font-size: 0.75rem; font-weight: 500; border: none; border-radius: 8px; padding: 7px 14px; cursor: pointer; transition: background 0.18s; white-space: nowrap; }
        .bp-add-btn:hover { background: #b8507a; }

        /* Table */
        table { width: 100%; border-collapse: collapse; }
        thead th { font-size: 0.7rem; font-weight: 500; letter-spacing: 1.2px; color: #c07090; text-transform: uppercase; padding: 10px 1rem; text-align: left; border-bottom: 1px solid #f0c0d8; background: #fde8f2; }
        tbody tr { border-bottom: 1px solid #f8d8ec; transition: background 0.15s; }
        tbody tr:hover { background: #fde8f4; }
        tbody td { font-size: 0.9rem; color: #7a3058; padding: 10px 1rem; }
        .td-id { font-size: 0.78rem; color: #c090b0; font-weight: 500; }
        .btn-edit { background: transparent; border: 1px solid #e8a0c0; border-radius: 7px; color: #c07090; font-family: 'Jost', sans-serif; font-size: 0.72rem; font-weight: 500; padding: 4px 11px; cursor: pointer; transition: all 0.15s; margin-right: 5px; }
        .btn-edit:hover { background: #f0c0d8; color: var(--dark-text); }
        .btn-del { background: transparent; border: 1px solid #f0a0b8; border-radius: 7px; color: #d04070; font-family: 'Jost', sans-serif; font-size: 0.72rem; font-weight: 500; padding: 4px 11px; cursor: pointer; transition: all 0.15s; }
        .btn-del:hover { background: #f7d0dc; color: #a02050; }

        /* Toast */
        .toast-area { position: fixed; top: 68px; right: 1.5rem; display: flex; flex-direction: column; gap: 8px; z-index: 99999; }
        .bp-toast { background: #fff0f6; border: 1px solid #f0b0cc; border-left: 4px solid var(--primary); border-radius: 10px; padding: 10px 16px; font-size: 0.8rem; color: var(--dark-text); font-weight: 500; min-width: 220px; animation: tIn 0.3s ease, tOut 0.4s ease 2.8s forwards; }
        .bp-toast.err  { border-left-color: #c84070; color: #c84070; }
        .bp-toast.warn { border-left-color: #e0a030; color: #a06010; }
        @keyframes tIn  { from { opacity:0; transform:translateX(20px); } to { opacity:1; transform:translateX(0); } }
        @keyframes tOut { from { opacity:1; } to { opacity:0; transform:translateY(-6px); } }

        /* Modal */
        .bp-modal-bg {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(240,176,210,0.50);
            align-items: center;
            justify-content: center;
            z-index: 99999;
        }
        .bp-modal-bg.open { display: flex; }
        .bp-modal {
            background: #fff5f9;
            border: 1px solid #f0c0d8;
            border-radius: 14px;
            width: 100%;
            max-width: 400px;
            overflow: hidden;
            box-shadow: 0 8px 32px rgba(212,96,138,0.18);
        }
        .bp-modal-hd { background: var(--secondary); border-bottom: 1px solid #f0c0d8; padding: 0.9rem 1.3rem; display: flex; align-items: center; justify-content: space-between; }
        .bp-modal-hd h3 { font-size: 0.9rem; font-weight: 500; color: var(--dark-text); letter-spacing: 0.5px; margin: 0; }
        .bp-modal-close { background: none; border: none; font-size: 1.2rem; color: #c07090; cursor: pointer; line-height: 1; padding: 0; }
        .bp-modal-close:hover { color: var(--dark-text); }
        .bp-modal-body { padding: 1.3rem; }
        .bp-modal-ft { padding: 0.8rem 1.3rem 1.1rem; display: flex; gap: 8px; justify-content: flex-end; border-top: 1px solid #f0c0d8; }

        /* Form inputs */
        .m-label { font-size: 0.7rem; font-weight: 500; letter-spacing: 1px; color: #c07090; display: block; margin-bottom: 5px; text-transform: uppercase; }
        .m-input { width: 100%; border: 1px solid #f0c0d8; border-radius: 9px; background: #fff0f5; color: #7a3058; font-family: 'Jost', sans-serif; font-size: 0.9rem; padding: 9px 13px; margin-bottom: 1rem; outline: none; transition: border-color 0.2s; }
        .m-input:focus { border-color: #d080a8; }
        .btn-cancel { background: transparent; border: 1px solid #f0c0d8; border-radius: 8px; color: #c07090; font-family: 'Jost', sans-serif; font-size: 0.78rem; font-weight: 500; padding: 7px 14px; cursor: pointer; }
        .btn-cancel:hover { background: #f7d6e4; }
        .btn-save { background: var(--primary); color: #fff5f9; border: none; border-radius: 8px; font-family: 'Jost', sans-serif; font-size: 0.78rem; font-weight: 500; padding: 7px 16px; cursor: pointer; transition: background 0.18s; }
        .btn-save:hover { background: #b8507a; }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); transition: transform 0.3s; }
            .sidebar.show { transform: translateX(0); }
            .sidebar-toggle { display: block; padding: 0.5rem; margin-right: 1rem; }
            .main-content { margin-left: 0; padding: 1rem; }
            .bp-page-hd h1 { font-size: 1.2rem; }
            .bp-stats { grid-template-columns: 1fr; gap: 1rem; }
            table { font-size: 0.8rem; }
            tbody td { padding: 8px 0.5rem; }
            .btn-edit, .btn-del { padding: 3px 8px; font-size: 0.65rem; }
            .bp-card-hd { gap: 0.5rem; }
            .bp-add-btn { padding: 6px 10px; font-size: 0.7rem; }
            .bp-modal { max-width: 90vw; }
            .toast-area { right: 0.5rem; left: 0.5rem; }
            .bp-toast { min-width: auto; }
        }

        @media (max-width: 480px) {
            .navbar { height: auto; }
            .bp-page-hd h1 { font-size: 1rem; }
            .bp-stat-val { font-size: 1.5rem; }
            .card-body { padding: 1rem; }
            table { font-size: 0.75rem; }
            tbody td { padding: 6px 0.3rem; }
            .row { margin-right: 0; margin-left: 0; }
            [class*="col-"] { padding-right: 0.5rem; padding-left: 0.5rem; }
        }
    </style>
    @yield('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container-fluid">
            <button class="sidebar-toggle" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
            <a class="navbar-brand" href="{{ Auth::user()->isAdmin() ? '/dashboard' : '/user-dashboard' }}">🌸 Blossom</a>
            <div class="ms-auto d-flex align-items-center gap-3">
                <a href="{{ route('profile.show') }}" class="nav-link"><i class="fas fa-user-circle"></i></a>
                <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit" class="nav-link" style="background:none;border:none;cursor:pointer;">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="toast-area" id="toasts"></div>

    <div style="display:flex;">
        <aside class="sidebar" id="sidebar">
            @if(Auth::user()->isAdmin())
                {{-- Admin Sidebar --}}
                <div class="bp-sib-label">Main</div>

                <a href="/dashboard?tab=overview"
                   class="sidebar-link {{ request()->routeIs('dashboard') && request()->get('tab','overview') === 'overview' ? 'active' : '' }}">
                    <svg style="width:15px;height:15px;fill:#d4608a;flex-shrink:0;" viewBox="0 0 16 16">
                        <rect x="1" y="1" width="6" height="6" rx="1"/>
                        <rect x="9" y="1" width="6" height="6" rx="1"/>
                        <rect x="1" y="9" width="6" height="6" rx="1"/>
                        <rect x="9" y="9" width="6" height="6" rx="1"/>
                    </svg>
                    Overview
                </a>

                <a href="/dashboard?tab=staff"
                   class="sidebar-link {{ request()->routeIs('dashboard') && request()->get('tab') === 'staff' ? 'active' : '' }}">
                    <svg style="width:15px;height:15px;fill:#d4608a;flex-shrink:0;" viewBox="0 0 16 16">
                        <circle cx="6" cy="5" r="3"/>
                        <path d="M1 13c0-3 2-4 5-4s5 1 5 4"/>
                        <circle cx="12" cy="5" r="2"/>
                        <path d="M12 9c2 0 3 .8 3 3"/>
                    </svg>
                    Staff & Users
                </a>

                <div class="bp-sib-label">Account</div>

                <a href="{{ route('profile.show') }}"
                   class="sidebar-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                    <svg style="width:15px;height:15px;fill:#d4608a;flex-shrink:0;" viewBox="0 0 16 16">
                        <circle cx="8" cy="5" r="3"/>
                        <path d="M2 14c0-3 2.5-5 6-5s6 2 6 5"/>
                    </svg>
                    Profile
                </a>
            @else
                {{-- User Sidebar --}}
                <div class="bp-sib-label">Main</div>

                <a href="{{ route('user.dashboard') }}"
                   class="sidebar-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                    <svg style="width:15px;height:15px;fill:#d4608a;flex-shrink:0;" viewBox="0 0 16 16">
                        <rect x="1" y="1" width="6" height="6" rx="1"/>
                        <rect x="9" y="1" width="6" height="6" rx="1"/>
                        <rect x="1" y="9" width="6" height="6" rx="1"/>
                        <rect x="9" y="9" width="6" height="6" rx="1"/>
                    </svg>
                    Dashboard
                </a>

                <a href="{{ route('user.tasks') }}"
                   class="sidebar-link {{ request()->routeIs('user.tasks') ? 'active' : '' }}">
                    <svg style="width:15px;height:15px;fill:#d4608a;flex-shrink:0;" viewBox="0 0 16 16">
                        <path d="M2 2h12v12H2z" fill="none" stroke="currentColor" stroke-width="1"/>
                        <path d="M4 5h8M4 8h8M4 11h5" stroke="currentColor" stroke-width="1"/>
                    </svg>
                    My Tasks
                </a>

                <div class="bp-sib-label">Account</div>

                <a href="{{ route('profile.show') }}"
                   class="sidebar-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                    <svg style="width:15px;height:15px;fill:#d4608a;flex-shrink:0;" viewBox="0 0 16 16">
                        <circle cx="8" cy="5" r="3"/>
                        <path d="M2 14c0-3 2.5-5 6-5s6 2 6 5"/>
                    </svg>
                    Profile
                </a>
            @endif
        </aside>

        <main class="main-content" style="flex:1;" onclick="closeSidebarOnMobile()">
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function bpToast(message, type = '') {
            const area = document.getElementById('toasts');
            const t = document.createElement('div');
            t.className = 'bp-toast' + (type ? ' ' + type : '');
            t.textContent = message;
            area.appendChild(t);
            setTimeout(() => t.remove(), 3300);
        }

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('show');
        }

        function closeSidebarOnMobile() {
            if (window.innerWidth <= 768) {
                document.getElementById('sidebar').classList.remove('show');
            }
        }

        @if(session('success')) bpToast("{{ session('success') }}"); @endif
        @if(session('error'))   bpToast("{{ session('error') }}", 'err'); @endif
    </script>
    @yield('scripts')
</body>
</html>