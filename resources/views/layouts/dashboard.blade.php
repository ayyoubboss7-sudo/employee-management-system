<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - EMPLOYEE SYSTEME</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/feather-icons"></script>
    <style>
        /* Background circles */
        body::before {
            content: "";
            position: absolute;
            width: 400px;
            height: 400px;
            background: rgba(13, 110, 253, 0.15);
            border-radius: 50%;
            top: -120px;
            left: -120px;
            filter: blur(50px);
            z-index: 0;
        }

        body::after {
            content: "";
            position: absolute;
            width: 450px;
            height: 450px;
            background: rgba(59, 130, 246, 0.15);
            border-radius: 50%;
            bottom: -150px;
            right: -150px;
            filter: blur(60px);
            z-index: 0;
        }
    </style>
</head>

<body class="bg-gray-100 relative overflow-x-hidden min-h-screen">

    <!-- SIDEBAR -->
    <div class="fixed top-0 left-0 w-60 h-screen bg-blue-800 text-white p-6 flex flex-col z-10">

        <!-- LOGO / BRAND -->
        <div class="flex flex-col items-center mb-10">
            <div
                class="w-20 h-20 rounded-xl bg-gradient-to-r from-blue-500 to-indigo-600 flex items-center justify-center shadow-lg">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="white"
                    class="w-10 h-10">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 21h18M6 18V9a3 3 0 013-3h6a3 3 0 013 3v9M9 21V12m6 9V12" />
                </svg>
            </div>
            <h2 class="mt-3 text-xl font-bold text-center tracking-wide">EMPLOYEE SYSTEME</h2>
            <span class="mt-1 text-xs font-semibold px-3 py-1 bg-white/20 rounded-full">SECURE ACCESS</span>
        </div>

        <!-- MENU -->
        <ul class="flex-1 space-y-3 text-sm">



            {{-- ADMIN --}}
            @if (Auth::user()->role->name == 'admin')
                <li
                    class="flex items-center gap-2 p-3 rounded {{ request()->is('dashboard') ? 'bg-blue-600' : 'hover:bg-blue-600' }}">
                    <i data-feather="home"></i>
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                </li>

                <li
                    class="flex items-center gap-2 p-3 rounded {{ request()->is('users') ? 'bg-blue-600' : 'hover:bg-blue-600' }}">
                    <a href="{{ url('/users') }}" class="flex items-center gap-2">
                        <i data-feather="users"></i>
                        <span>Users</span>
                    </a>
                </li>
                <li
                    class="flex items-center gap-2 p-3 rounded {{ request()->is('employees') ? 'bg-blue-600' : 'hover:bg-blue-600' }}">
                    <i data-feather="briefcase"></i>
                    <a href="{{ route('employees.index') }}"><span>Employees</span></a>
                </li>
                <li
                    class="flex items-center gap-2 p-3 rounded {{ request()->is('conges') ? 'bg-blue-600' : 'hover:bg-blue-600' }}">
                    <i data-feather="calendar"></i>
                    <a href="{{ route('conges.index') }}"><span>Congés</span></a>
                </li>
                <li
                    class="flex items-center gap-2 p-3 rounded {{ request()->is('absences') ? 'bg-blue-600' : 'hover:bg-blue-600' }}">
                    <i data-feather="x-circle"></i>
                    <a href="{{ route('absences.index') }}"><span>Absences</span></a>
                </li>
                <li
                    class="flex items-center gap-2 p-3 rounded {{ request()->is('salaires') ? 'bg-blue-600' : 'hover:bg-blue-600' }}">
                    <i data-feather="dollar-sign"></i>
                    <a href="{{ route('salaires.index') }}"><span>Salaires</span>
                </li>
                </a>
            @endif

            {{-- RH --}}
            @if (Auth::user()->role->name == 'rh')
                <li
                    class="flex items-center gap-2 p-3 rounded {{ request()->is('dashboard') ? 'bg-blue-600' : 'hover:bg-blue-600' }}">
                    <i data-feather="home"></i>
                    <a href="{{ route('rh.dashboard') }}">Dashboard</a>
                </li>
                <li
                    class="flex items-center gap-2 p-3 rounded {{ request()->is('employees') ? 'bg-blue-600' : 'hover:bg-blue-600' }}">
                    <i data-feather="briefcase"></i>
                    <a href="{{ route('employees.index') }}"><span>Employees</span></a>
                </li>
                <li
                    class="flex items-center gap-2 p-3 rounded {{ request()->is('conges') ? 'bg-blue-600' : 'hover:bg-blue-600' }}">
                    <i data-feather="calendar"></i>
                    <a href="{{ route('conges.index') }}"><span>Congés</span></a>
                </li>
                <li
                    class="flex items-center gap-2 p-3 rounded {{ request()->is('absences') ? 'bg-blue-600' : 'hover:bg-blue-600' }}">
                    <i data-feather="x-circle"></i>
                    <a href="{{ route('absences.index') }}"><span>Absences</span></a>
                </li>
                <li
                    class="flex items-center gap-2 p-3 rounded {{ request()->is('salaires') ? 'bg-blue-600' : 'hover:bg-blue-600' }}">
                    <i data-feather="dollar-sign"></i>
                    <a href="{{ route('salaires.index') }}"><span>Salaires</span></a>
                </li>
            @endif

            {{-- EMPLOYEE --}}
            @if (Auth::user()->role->name == 'employee')
                <li
                    class="flex items-center gap-2 p-3 rounded {{ request()->is('dashboard') ? 'bg-blue-600' : 'hover:bg-blue-600' }}">
                    <i data-feather="home"></i>
                    <a href="{{ route('employee.dashboard') }}">Dashboard</a>
                </li>
                <li
                    class="flex items-center gap-2 p-3 rounded {{ request()->is('conges') ? 'bg-blue-600' : 'hover:bg-blue-600' }}">
                    <i data-feather="calendar"></i>
                    <a href="{{ route('employee.conges') }}"><span>Mes Congés</span></a>
                </li>
                <li
                    class="flex items-center gap-2 p-3 rounded {{ request()->is('absences') ? 'bg-blue-600' : 'hover:bg-blue-600' }}">
                    <i data-feather="x-circle"></i>
                    <a href="{{ route('employee.absences') }}">
                        <span>Mes Absences</span>
                    </a>
                </li>

                <li
                    class="flex items-center gap-2 p-3 rounded {{ request()->is('salaires') ? 'bg-blue-600' : 'hover:bg-blue-600' }}">
                    <i data-feather="dollar-sign"></i>
                    <a href="{{ route('employee.salary') }}"><span>Mon Salaire</span></a>
                </li>
            @endif

        </ul>

    </div>

    <!-- MAIN -->
    <div class="ml-60 min-h-screen flex flex-col z-10 relative">

        <!-- TOPBAR -->
        <div class="bg-white shadow-sm px-6 py-4 flex justify-between items-center">

            <h1 class="text-xl font-semibold text-gray-700">@yield('title', 'Dashboard')</h1>

            <!-- USER MENU -->
            <div class="relative">
                <button id="userMenuBtn"
                    class="flex items-center gap-3 hover:bg-gray-100 px-3 py-2 rounded-lg transition">

                    <!-- AVATAR -->
                    <div
                        class="w-9 h-9 flex items-center justify-center bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-full font-bold text-sm">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>

                    <span class="font-medium text-gray-700">{{ Auth::user()->name }}</span>
                    <i data-feather="chevron-down" class="w-4 h-4 text-gray-500"></i>

                </button>

                <!-- DROPDOWN -->
                <div id="userDropdown"
                    class="hidden absolute right-0 mt-3 w-56 bg-white rounded-xl shadow-lg border overflow-hidden">

                    <!-- USER INFO -->
                    <div class="px-4 py-3 border-b">
                        <p class="font-semibold text-gray-700">{{ Auth::user()->name }}</p>
                        <p class="text-sm text-gray-500">{{ Auth::user()->email }}</p>
                    </div>

                    <!-- PROFILE -->
                    <a href="{{ route('profile.edit') }}"
                        class="flex items-center gap-3 px-4 py-3 hover:bg-gray-100 text-gray-600">
                        <i data-feather="user"></i>
                        <span>Profile</span>
                    </a>

                    <!-- LOGOUT -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="flex items-center gap-3 w-full text-left px-4 py-3 hover:bg-red-50 text-red-500">
                            <i data-feather="log-out"></i>
                            <span>Logout</span>
                        </button>
                    </form>

                </div>
            </div>
        </div>

        <!-- PAGE CONTENT -->
        <div class="p-8 flex-1">
            @yield('content')
        </div>

    </div>

    <script>
        feather.replace()
        const btn = document.getElementById('userMenuBtn');
        const dropdown = document.getElementById('userDropdown');
        btn.addEventListener('click', () => {
            dropdown.classList.toggle('hidden');
        });
        window.addEventListener('click', function(e) {
            if (!btn.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</body>

</html>
