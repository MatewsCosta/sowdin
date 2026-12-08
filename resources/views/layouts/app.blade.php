<!DOCTYPE html>
<html lang="pt-br"
x-data="layout()"
x-init="init()"
:class="{ 'dark': dark }">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Sowdin</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script defer
        src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js">
    </script>

    <script>
        tailwind.config = {
            darkMode: 'class'
        }
    </script>

</head>

<body class="min-h-screen

             bg-[#EEF2FF]
             dark:bg-[#070B14]

             text-gray-900
             dark:text-white

<!-- 🌈 BACKGROUND -->
<div class="fixed inset-0 -z-10 overflow-hidden">

    <div class="absolute top-0 left-0
                w-[500px] h-[500px]
                bg-indigo-500/20
                blur-3xl rounded-full">
    </div>

    <div class="absolute bottom-0 right-0
                w-[500px] h-[500px]
               bg-purple-500/20
                blur-3xl rounded-full">
    </div>

</div>

<!-- MOBILE OVERLAY -->
<div x-show="sidebar"
     x-transition.opacity
     class="fixed inset-0 bg-black/50 z-40 lg:hidden"
     @click="sidebar = false">
</div>

<div class="flex min-h-screen">

    <!-- 🔥 SIDEBAR -->
    <aside
        :class="sidebar ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"

        class="fixed lg:relative z-50
               w-[280px] max-w-[85vw] h-screen
               flex flex-col
               bg-white/90 dark:bg-[#0F172A]/80
               backdrop-blur-2xl
               border-r border-white/10
               shadow-[0_10px_50px_rgba(15,23,42,.08)]
               transition-transform duration-300
               overflow-hidden">

        <!-- LOGO -->
        <div class="p-6 flex items-center justify-between shrink-0">

            <div class="flex items-center gap-3">

                <div class="w-12 h-12 rounded-2xl
                            bg-gradient-to-r
                            from-indigo-1000
                            to-blue-900
                            flex items-center justify-center
                            text-white text-2xl shadow-lg">

                     <img
                                src="{{ asset('images/icone.png') }}"
                                class="w-12 h-12 object-contain"
                                alt="Sowdin">

                </div>

                <div>

                    <h1 class="text-2xl font-bold
                               text-gray-800 dark:text-white">

                        Sowdin

                    </h1>

                    <p class="text-xs text-gray-500">
                        Financial Intelligence
                    </p>

                </div>

            </div>

            <!-- CLOSE MOBILE -->
            <button @click="sidebar = false"
                    class="lg:hidden text-gray-500">

                ✕

            </button>

        </div>

        <!-- MENU -->
        <nav class="sidebar-scroll
            px-4 space-y-2
            flex-1 min-h-0
            overflow-y-auto overflow-x-hidden
            pb-4">

    @php

        $menus = [

             [
                'route' => 'app.reserva.index',
                'icon'  => '🔒',
                'label' => 'Reserva Inteligente',
            ],

            [
                'route' => 'app.dashboard',
                'icon'  => '📊',
                'label' => 'Dashboard',
            ],

            [
                'route' => 'app.receitas.index',
                'icon'  => '💰',
                'label' => 'Receitas',
            ],

            // 🔥 MENU COM SUBMENU
            [
                'icon'  => '💸',
                'label' => 'Despesas',

                'submenu' => [

                    [
                        'route' => 'app.despesas.index',
                        'icon' => '📋',
                        'label' => 'Todas'
                    ],

                    [
                        'route' => 'app.recorrencias.index',
                        'icon' => '🔁',
                        'label' => 'Recorrências'
                    ],

                  

                ]

            ],

            [
                'route' => 'app.cartaos.index',
                'icon'  => '💳',
                'label' => 'Cartões',
            ],

            [
                'route' => 'app.categories.index',
                'icon'  => '📂',
                'label' => 'Categorias',
            ],

            [
                'route' => 'app.investments.index',
                'icon'  => '🚀',
                'label' => 'Investimentos',
            ],

            [
                'route' => 'app.metas.index',
                'icon'  => '🎯',
                'label' => 'Metas',
            ],

        ];

    @endphp

    @foreach($menus as $menu)

        {{-- 🔥 MENU COM SUBMENU --}}
        @if(isset($menu['submenu']))

            <div
                x-data="{
                    open: {{ request()->routeIs('app.despesas.*') || request()->routeIs('app.recorrencias.*') ? 'true' : 'false' }}
                }">

                <!-- BOTÃO -->
                <button
                    @click="open = !open"

                    class="w-full
                           flex items-center justify-between
                           px-4 py-4 rounded-2xl
                           transition-all duration-200

                           {{ request()->routeIs('app.despesas.*')
                                || request()->routeIs('app.recorrencias.*')

                                ? 'bg-gradient-to-r from-indigo-600 to-blue-600 text-white shadow-lg'

                                : 'hover:bg-indigo-50 dark:hover:bg-white/5 text-slate-700 dark:text-gray-300'
                           }}">

                    <div class="flex items-center gap-4">

                        <span class="text-xl">
                            {{ $menu['icon'] }}
                        </span>

                        <span class="font-medium">
                            {{ $menu['label'] }}
                        </span>

                    </div>

                    <!-- SETA -->
                    <svg
                        :class="open ? 'rotate-180' : ''"

                        class="w-5 h-5 transition-transform"

                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24">

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"

                            d="M19 9l-7 7-7-7" />

                    </svg>

                </button>

                <!-- SUBMENU -->
                <div
                    x-show="open"
                    x-transition

                    class="mt-2 ml-5 space-y-2">

                    @foreach($menu['submenu'] as $sub)

                        <a href="{{ route($sub['route']) }}"

                           class="flex items-center gap-3
                                  px-4 py-3 rounded-xl
                                  text-sm transition-all

                                  {{ request()->routeIs(str_replace('.index','.*',$sub['route']))

                                        ? 'bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400'

                                        : 'hover:bg-indigo-50 dark:hover:bg-white/5 text-gray-600 dark:text-gray-400'
                                  }}">

                            <span>
                                {{ $sub['icon'] }}
                            </span>

                            <span>
                                {{ $sub['label'] }}
                            </span>

                        </a>

                    @endforeach

                </div>

            </div>

        @else

            {{-- MENU NORMAL --}}
            <a href="{{ route($menu['route']) }}"

               class="flex items-center gap-4
                      px-4 py-4 rounded-2xl
                      transition-all duration-200

                      {{ request()->routeIs(str_replace('.index','.*',$menu['route']))
                        ? 'bg-gradient-to-r from-indigo-600 to-blue-600 text-white shadow-lg'
                        : 'hover:bg-indigo-50 dark:hover:bg-white/5 text-gray-700 dark:text-gray-300' }}">

                <span class="text-xl">
                    {{ $menu['icon'] }}
                </span>

                <span class="font-medium">
                    {{ $menu['label'] }}
                </span>

            </a>

        @endif

    @endforeach

</nav>
        <!-- USER -->
        <div class="shrink-0
            p-5
            bg-white/60 dark:bg-[#0F172A]/80
            border-t border-slate-200/60 dark:border-white/5
            backdrop-blur-xl">

            <div class="bg-white/80 dark:bg-white/5
                        rounded-2xl p-4
                        border border-slate-200/60 dark:border-white/5">

                <div class="flex items-center gap-3 min-w-0">

                    <div class="w-12 h-12 shrink-0 rounded-full
                                bg-gradient-to-r
                                from-indigo-600
                                to-blue-600
                                flex items-center justify-center
                                text-white font-bold">

                        {{ strtoupper(substr(auth()->user()->name,0,1)) }}

                    </div>

                    <div class="flex-1 min-w-0">

                        <div class="font-semibold
                                    text-gray-800 dark:text-white truncate">

                            {{ auth()->user()->name }}

                        </div>

                        <div class="text-xs text-slate-500 dark:text-gray-400 truncate">
                            {{ auth()->user()->email }}
                        </div>

                    </div>

                </div>

                <form method="POST"
                      action="{{ route('logout') }}"
                      class="mt-4">

                    @csrf

                    <button class="w-full
                                   bg-red-500/10
                                   hover:bg-red-500/20
                                   text-red-500
                                   py-3 rounded-xl
                                   transition">

                        🚪 Sair

                    </button>

                </form>

            </div>

        </div>

    </aside>

    <!-- 🔥 MAIN -->
    <div class="flex-1 min-w-0 flex flex-col lg:ml-0">

        <!-- TOPBAR -->
        <header class="sticky top-0 z-30
                       bg-white/85 dark:bg-[#0F172A]/80
                       backdrop-blur-xl
                       border-b border-slate-200/60
dark:border-white/10">

            <div class="flex items-center justify-between
                        px-4 md:px-8 py-4">

                <!-- LEFT -->
                <div class="flex items-center gap-4">

                    <!-- MENU MOBILE -->
                    <button @click="sidebar = true"
                            class="lg:hidden
                                   bg-gray-100 dark:bg-white/5
                                   p-3 rounded-xl">

                        ☰

                    </button>

                    <div>

                        <h1 class="text-2xl font-bold
                                   text-gray-800 dark:text-white">

                            @yield('title', 'Dashboard')

                        </h1>

                        <p class="text-sm text-gray-500">
                            @yield('subtitle')
                        </p>

                    </div>

                </div>

                <!-- RIGHT -->
                <div class="flex items-center gap-3">

                    <!-- DARK MODE -->
                    <button
                        @click="toggleDark()"

                        class="w-12 h-12 rounded-2xl
                               bg-white/80 dark:bg-white/5
                               flex items-center justify-center
                               border border-slate-200/60
                               text-lg">

                        <span x-show="!dark">🌙</span>
                        <span x-show="dark">☀️</span>

                    </button>

                </div>

            </div>

        </header>

        <!-- CONTENT -->
       <main class="flex-1

             p-4 md:p-8

            bg-[#EEF2FF]
             dark:bg-[#070B14]

             transition-all duration-300">

            <div class="max-w-7xl

            mx-auto

            w-full">
                @if(session('success'))

                <div class="mb-6
                            bg-green-500/10
                            border border-green-500/20
                            text-green-500
                            px-5 py-4 rounded-2xl">

                    {{ session('success') }}

                </div>

                @endif

                @if(session('error'))

                <div class="mb-6
                            bg-red-500/10
                            border border-red-500/20
                            text-red-500
                            px-5 py-4 rounded-2xl">

                    {{ session('error') }}

                </div>

                @endif

                @yield('content')

            </div>

        </main>

    </div>

</div>

<style>
    .sidebar-scroll {
        scrollbar-width: thin;
        scrollbar-color: rgba(99, 102, 241, .35) transparent;
    }

    .sidebar-scroll::-webkit-scrollbar {
        width: 5px;
    }

    .sidebar-scroll::-webkit-scrollbar-track {
        background: transparent;
    }

    .sidebar-scroll::-webkit-scrollbar-thumb {
        background: rgba(99, 102, 241, .35);
        border-radius: 999px;
    }

    .sidebar-scroll::-webkit-scrollbar-thumb:hover {
        background: rgba(99, 102, 241, .65);
    }
</style>

<!-- ⚡ SCRIPT -->
<script>

function layout(){

    return {

        dark: false,

        sidebar: false,

        init(){

            this.dark =
                localStorage.getItem('theme') === 'dark';

            if(this.dark){

                document.documentElement
                    .classList.add('dark');

            }

        },

        toggleDark(){

            this.dark = !this.dark;

            if(this.dark){

                document.documentElement
                    .classList.add('dark');

                localStorage.setItem('theme','dark');

            }else{

                document.documentElement
                    .classList.remove('dark');

                localStorage.setItem('theme','light');

            }

        }

    }

}

</script>

</body>

</html>