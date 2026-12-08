@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Financial Intelligence Center')

@section('content')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="space-y-8">

    <!-- HERO -->
    <div class="relative overflow-hidden
                rounded-[32px]
                bg-gradient-to-br
                from-indigo-600
                via-blue-600
                to-indigo-900
                p-8 md:p-10
                shadow-2xl">

        <!-- glow -->
        <div class="absolute top-0 right-0
                    w-96 h-96
                    bg-white/10 blur-3xl rounded-full">
        </div>

        <div class="relative z-10
                    flex flex-col xl:flex-row
                    justify-between gap-10">

            <!-- LEFT -->
            <div class="max-w-2xl">

                <div class="inline-flex items-center gap-2
                            bg-white/10S
                            border border-white/10
                            px-4 py-2 rounded-full
                            text-white/90 text-sm">

                    ⚡ ContaZen Intelligence

                </div>

                <h1 class="mt-6
                           text-4xl md:text-3xl
                           font-black text-white
                           leading-tight">

                    Seu controle financeiro
                    em outro nível.

                </h1> 

                <!--<p class="mt-5 text-lg text-indigo-100 leading-relaxed">

                    Analise receitas, despesas,
                    cartões e previsões financeiras
                    em tempo real.

                </p>!-->

                <!-- saldo -->
                <div class="mt-10">

                    <div class="text-indigo-200 text-sm">
                        Saldo Atual
                    </div>

                    <div class="text-5xl md:text-5xl
                                font-black text-white mt-2">

                        R$
                        {{ number_format($saldoMes,2,',','.') }}

                    </div>

                </div>

            </div>

            <!-- RIGHT -->
            <div class="grid grid-cols-2 gap-4
                        min-w-[320px]">

                <div class="bg-white/10
                            backdrop-blur-xl
                            border border-white/10
                            rounded-3xl p-5 text-white">

                    <div class="text-sm opacity-70">
                        Receitas
                    </div>

                    <div class="text-3xl font-bold mt-3">
                        R$
                        {{ number_format($mesAtualReceita,2,',','.') }}
                    </div>

                </div>

                <div class="bg-white/10
                            backdrop-blur-xl
                            border border-white/10
                            rounded-3xl p-5 text-white">

                    <div class="text-sm opacity-70">
                        Despesas
                    </div>

                    <div class="text-3xl font-bold mt-3">
                        R$
                        {{ number_format($mesAtualDespesa,2,',','.') }}
                    </div>

                </div>

                <div class="bg-white/10
                            backdrop-blur-xl
                            border border-white/10
                            rounded-3xl p-5 text-white">

                    <div class="text-sm opacity-70">
                        Recorrência
                    </div>

                    <div class="text-3xl font-bold mt-3">
                        R$
                        {{ number_format($recorrentesMes,2,',','.') }}
                    </div>

                </div>

                <div class="bg-white/10
                            backdrop-blur-xl
                            border border-white/10
                            rounded-3xl p-5 text-white">

                    <div class="text-sm opacity-70">
                        Gasto Médio
                    </div>

                    <div class="text-3xl font-bold mt-3">
                        R$
                        {{ number_format($gastoMedio,2,',','.') }}
                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- ALERTA -->
    @if($alerta)

    <div class="bg-red-500/10
                border border-red-500/20
                text-red-500
                px-6 py-5 rounded-3xl">

        {{ $alerta }}

    </div>

    @endif

    <!-- KPIs -->
    <div class="grid grid-cols-1
                sm:grid-cols-2
                xl:grid-cols-4 gap-6">

        <!-- CARD -->
        <div class="bg-white dark:bg-[#0F172A]
                    rounded-3xl p-6 shadow-xl
                    border border-gray-100
                    dark:border-white/5">

            <div class="flex items-center justify-between">

                <div>

                    <div class="text-sm text-gray-500">
                        Variação
                    </div>

                    <div class="text-3xl font-black
                                text-indigo-600 mt-3">

                        R$ {{ number_format($variacao,2,',','.') }}

                    </div>

                </div>

                <div class="w-14 h-14 rounded-2xl
                            bg-indigo-100
                            flex items-center justify-center
                            text-2xl">

                    📊

                </div>

            </div>

        </div>

        <!-- CARD -->
        <div class="bg-white dark:bg-[#0F172A]
                    rounded-3xl p-6 shadow-xl
                    border border-gray-100
                    dark:border-white/5">

            <div class="flex items-center justify-between">

                <div>

                    <div class="text-sm text-gray-500">
                        Previsão
                    </div>

                    <div class="text-3xl font-black
                                text-pink-500 mt-3">

                        R$
                        {{ number_format($previsao,2,',','.') }}

                    </div>

                </div>

                <div class="w-14 h-14 rounded-2xl
                            bg-pink-100
                            flex items-center justify-center
                            text-2xl">

                    🔮

                </div>

            </div>

        </div>

        <!-- CARD -->
        <div class="bg-white dark:bg-[#0F172A]
                    rounded-3xl p-6 shadow-xl
                    border border-gray-100
                    dark:border-white/5">

            <div class="flex items-center justify-between">

                <div>

                    <div class="text-sm text-gray-500">
                        Meta
                    </div>

                    <div class="mt-4">

                        <div class="w-full h-3
                                    bg-gray-200
                                    rounded-full overflow-hidden">

                            <div class="h-full bg-green-500"
                                 style="width: {{ min($progresso,100) }}%">
                            </div>

                        </div>

                    </div>

                </div>

                <div class="w-14 h-14 rounded-2xl
                            bg-green-100
                            flex items-center justify-center
                            text-2xl">

                    🎯

                </div>

            </div>

        </div>

        <!-- CARD -->
        <div class="bg-white dark:bg-[#0F172A]
                    rounded-3xl p-6 shadow-xl
                    border border-gray-100
                    dark:border-white/5">

            <div class="flex items-center justify-between">

                <div>

                    <div class="text-sm text-gray-500">
                        Recorrência
                    </div>

                    <div class="text-3xl font-black
                                text-orange-500 mt-3">

                        {{ number_format($despesasRecorrentes,0,',','.') }}

                    </div>

                </div>

                <div class="w-14 h-14 rounded-2xl
                            bg-orange-100
                            flex items-center justify-center
                            text-2xl">

                    🔁

                </div>

            </div>

        </div>

    </div>

    <!-- CHARTS -->
    <div class="grid xl:grid-cols-3 gap-6">

        <!-- BIG CHART -->
        <div class="xl:col-span-2
                    bg-white dark:bg-[#0F172A]
                    rounded-[32px]
                    p-6 shadow-2xl
                    border border-gray-100
                    dark:border-white/5">

            <div class="flex items-center justify-between mb-8">

                <div>

                    <h2 class="text-xl font-bold
                               text-gray-800 dark:text-white">

                        Evolução Financeira

                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Receitas vs despesas
                    </p>

                </div>

            </div>

            <div class="h-[420px]">
                <canvas id="lineChart"></canvas>
            </div>

        </div>

        <!-- SIDE -->
        <div class="space-y-6">

            <!-- PIE -->
            <div class="bg-white dark:bg-[#0F172A]
                        rounded-[32px]
                        p-6 shadow-2xl
                        border border-gray-100
                        dark:border-white/5">

                <h2 class="text-lg font-bold
                           text-gray-800 dark:text-white mb-6">

                    Distribuição

                </h2>

                <div class="h-72">
                    <canvas id="pieChart"></canvas>
                </div>

            </div>

            <!-- RECORRÊNCIA -->
            <div class="bg-white dark:bg-[#0F172A]
                        rounded-[32px]
                        p-6 shadow-2xl
                        border border-gray-100
                        dark:border-white/5">

                <h2 class="text-lg font-bold
                           text-gray-800 dark:text-white mb-6">

                    Recorrência

                </h2>

                <div class="h-72">
                    <canvas id="recorrenteChart"></canvas>
                </div>

            </div>

        </div>

    </div>

    <!-- BOTTOM -->
    <div class="grid xl:grid-cols-3 gap-6">

        <!-- CATEGORIAS -->
        <div class="xl:col-span-2
                    bg-white dark:bg-[#0F172A]
                    rounded-[32px]
                    p-6 shadow-2xl
                    border border-gray-100
                    dark:border-white/5">

            <div class="flex items-center justify-between mb-8">

                <div>

                    <h2 class="text-xl font-bold
                               text-gray-800 dark:text-white">

                        Categorias

                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Gastos por categoria
                    </p>

                </div>

            </div>

            <div class="h-[360px]">
                <canvas id="categoriaChart"></canvas>
            </div>

        </div>

        <!-- TOP GASTOS -->
        <div class="bg-white dark:bg-[#0F172A]
                    rounded-[32px]
                    p-6 shadow-2xl
                    border border-gray-100
                    dark:border-white/5">

            <div class="flex items-center justify-between mb-6">

                <div>

                    <h2 class="text-xl font-bold
                               text-gray-800 dark:text-white">

                        🔥 Top Gastos

                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Maiores despesas
                    </p>

                </div>

            </div>

            <div class="space-y-4">

                @foreach($topDespesas as $d)

                <div class="flex items-center justify-between
                            bg-gray-50 dark:bg-white/5
                            rounded-2xl p-4">

                    <div>

                        <div class="font-semibold
                                    text-gray-800 dark:text-white">

                            {{ $d->descricao }}

                        </div>

                        <div class="text-sm text-gray-500 mt-1">

                            {{ \Carbon\Carbon::parse($d->data)->format('d/m/Y') }}

                        </div>

                    </div>

                    <div class="text-red-500 font-black text-lg">

                        R$
                        {{ number_format($d->valor,2,',','.') }}

                    </div>

                </div>

                @endforeach

            </div>

        </div>

    </div>

</div>
<script>

document.addEventListener('DOMContentLoaded', () => {

    // =========================
    // 📈 EVOLUÇÃO FINANCEIRA
    // =========================

    const line = document.getElementById('lineChart');

    if(line){

        new Chart(line, {

            type: 'line',

            data: {

                labels: @json($labels ?? []),

                datasets: [

                    {
                        label: 'Receitas',

                        data: @json($receitasData ?? []),

                        borderColor: '#22c55e',

                        backgroundColor: 'rgba(34,197,94,0.08)',

                        fill: true,

                        tension: 0.45,

                        pointRadius: 0,

                        borderWidth: 3
                    },

                    {
                        label: 'Despesas',

                        data: @json($despesasData ?? []),

                        borderColor: '#ef4444',

                        backgroundColor: 'rgba(239,68,68,0.08)',

                        fill: true,

                        tension: 0.45,

                        pointRadius: 0,

                        borderWidth: 3
                    },

                    {
                        label: 'Saldo',

                        data: @json($saldoData ?? []),

                        borderColor: '#6366f1',

                        backgroundColor: 'rgba(99,102,241,0.08)',

                        fill: true,

                        tension: 0.45,

                        pointRadius: 0,

                        borderWidth: 3
                    }

                ]
            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                animation: {
                    duration: 1800
                },

                plugins: {

                    legend: {
                        labels: {
                            color: '#9ca3af'
                        }
                    }

                },

                scales: {

                    x: {
                        ticks: {
                            color: '#9ca3af'
                        },

                        grid: {
                            display: false
                        }
                    },

                    y: {
                        ticks: {
                            color: '#9ca3af'
                        },

                        grid: {
                            color: 'rgba(255,255,255,0.04)'
                        }
                    }

                }

            }

        });

    }

    // =========================
    // 🍩 RECEITA X DESPESA
    // =========================

    const pie = document.getElementById('pieChart');

    if(pie){

        new Chart(pie, {

            type: 'doughnut',

            data: {

                labels: ['Receitas', 'Despesas'],

                datasets: [{

                    data: [
                        {{ $receitasTotal ?? 0 }},
                        {{ $despesasTotal ?? 0 }}
                    ],

                    backgroundColor: [
                        '#22c55e',
                        '#ef4444'
                    ],

                    borderWidth: 0

                }]
            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                cutout: '70%',

                plugins: {

                    legend: {
                        labels: {
                            color: '#9ca3af'
                        }
                    }

                }

            }

        });

    }

    // =========================
    // 📂 CATEGORIAS
    // =========================

    const categoria = document.getElementById('categoriaChart');

    if(categoria){

        new Chart(categoria, {

            type: 'bar',

            data: {

                labels: @json($categoriasLabels ?? []),

                datasets: [{

                    label: 'Categorias',

                    data: @json($categoriasValores ?? []),

                    borderRadius: 14,

                    backgroundColor: [
                        '#6366f1',
                        '#8b5cf6',
                        '#ec4899',
                        '#14b8a6',
                        '#f59e0b',
                        '#ef4444'
                    ]

                }]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                plugins: {

                    legend: {
                        display: false
                    }

                },

                scales: {

                    x: {
                        ticks: {
                            color: '#9ca3af'
                        },

                        grid: {
                            display: false
                        }
                    },

                    y: {
                        ticks: {
                            color: '#9ca3af'
                        },

                        grid: {
                            color: 'rgba(255,255,255,0.04)'
                        }
                    }

                }

            }

        });

    }

    // =========================
    // 🔁 RECORRÊNCIA
    // =========================

    const recorrente = document.getElementById('recorrenteChart');

    if(recorrente){

        new Chart(recorrente, {

            type: 'doughnut',

            data: {

                labels: ['Recorrentes', 'Únicas'],

                datasets: [{

                    data: [
                        {{ $despesasRecorrentes ?? 0 }},
                        {{ $despesasUnicas ?? 0 }}
                    ],

                    backgroundColor: [
                        '#f59e0b',
                        '#06b6d4'
                    ],

                    borderWidth: 0

                }]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                cutout: '72%',

                plugins: {

                    legend: {
                        labels: {
                            color: '#9ca3af'
                        }
                    }

                }

            }

        });

    }

});

</script>
@endsection