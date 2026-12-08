@extends('layouts.app')

@section('title', 'Despesas Recorrentes')
@section('subtitle', 'Financial Intelligence')

@section('content')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="space-y-8">

    <!-- HERO -->
    <div class="relative overflow-hidden
                rounded-[36px]
                bg-gradient-to-br
                from-indigo-700
                via-blue-700
                to-indigo-900
                p-8 md:p-10
                shadow-2xl">

        <!-- glow -->
        <div class="absolute top-0 right-0
                    w-[450px] h-[450px]
                    bg-white/10 blur-3xl rounded-full">
        </div>

        <div class="relative z-10
                    flex flex-col xl:flex-row
                    justify-between gap-10">

            <!-- LEFT -->
            <div class="max-w-3xl">

                <div class="inline-flex items-center gap-2
                            bg-white
                            border border-white/10
                            px-4 py-2 rounded-full
                            text-black/90 text-sm">

                    <img
                                src="{{ asset('images/logo.png') }}"
                                class="w-12 h-12 object-contain"
                                alt="ContaZen">ContaZen Intelligence

                </div>
                

              
            </div>

            <!-- KPI -->
            <div class="grid grid-cols-2 gap-4 min-w-[320px]">

                <div class="glass-card">

                    <div class="text-sm opacity-70">
                        Total recorrente
                    </div>

                    <div class="text-3xl font-black mt-3">

                        R$
                        {{ number_format($totalRecorrente,2,',','.') }}

                    </div>

                </div>

                <div class="glass-card">

                    <div class="text-sm opacity-70">
                        Média mensal
                    </div>

                    <div class="text-3xl font-black mt-3">

                        R$
                        {{ number_format($mediaMensal,2,',','.') }}

                    </div>

                </div>

                <div class="glass-card">

                    <div class="text-sm opacity-70">
                        Crescimento
                    </div>

                    <div class="text-3xl font-black mt-3">

                        +{{ number_format($crescimento,1) }}%

                    </div>

                </div>

                <div class="glass-card">

                    <div class="text-sm opacity-70">
                        Previsão anual
                    </div>

                    <div class="text-3xl font-black mt-3">

                        R$
                        {{ number_format($previsaoAnual,2,',','.') }}

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- ALERTAS -->
    <div class="grid md:grid-cols-3 gap-6">

        <div class="alert-card border-red-500/20">

            <div class="text-red-500 text-3xl">
                ⚠️
            </div>

            <div class="mt-4">

                <div class="font-bold text-lg
                            text-gray-800 dark:text-white">

                    Crescimento elevado

                </div>

                <p class="text-gray-500 mt-2 text-sm">

                    Suas recorrências cresceram
                    mais de 18% nos últimos meses.

                </p>

            </div>

        </div>

        <div class="alert-card border-yellow-500/20">

            <div class="text-yellow-500 text-3xl">
                💡
            </div>

            <div class="mt-4">

                <div class="font-bold text-lg
                            text-gray-800 dark:text-white">

                    Oportunidade de economia

                </div>

                <p class="text-gray-500 mt-2 text-sm">

                    Streaming representa grande parte
                    dos custos recorrentes.

                </p>

            </div>

        </div>

        <div class="alert-card border-green-500/20">

            <div class="text-green-500 text-3xl">
                🚀
            </div>

            <div class="mt-4">

                <div class="font-bold text-lg
                            text-gray-800 dark:text-white">

                    Saúde financeira

                </div>

                <p class="text-gray-500 mt-2 text-sm">

                    Suas despesas fixas estão
                    dentro da faixa ideal.

                </p>

            </div>

        </div>

    </div>

    <!-- CHARTS -->
    <div class="grid xl:grid-cols-3 gap-6">

        <!-- EVOLUÇÃO -->
        <div class="xl:col-span-2 card-premium p-8">

            <div class="flex justify-between items-center mb-8">

                <div>

                    <h2 class="text-2xl font-black
                               text-gray-800 dark:text-white">

                        Evolução mês a mês

                    </h2>

                    <p class="text-gray-500 mt-2">
                        Crescimento das despesas recorrentes
                    </p>

                </div>

            </div>

            <div class="h-[420px]">

                <canvas id="evolucaoChart"></canvas>

            </div>

        </div>

        <!-- DISTRIBUIÇÃO -->
        <div class="card-premium p-8">

            <div class="mb-8">

                <h2 class="text-2xl font-black
                           text-gray-800 dark:text-white">

                    Categorias

                </h2>

                <p class="text-gray-500 mt-2">
                    Distribuição dos custos
                </p>

            </div>

            <div class="h-[420px]">

                <canvas id="categoriaChart"></canvas>

            </div>

        </div>

    </div>

    <!-- TABELA -->
    <div class="card-premium overflow-hidden">

        <!-- HEADER -->
        <div class="p-8 border-b border-gray-100 dark:border-white/5">

            <div class="flex flex-col md:flex-row
                        justify-between gap-5">

                <div>

                    <h2 class="text-3xl font-black
                               text-gray-800 dark:text-white">

                        Recorrências ativas

                    </h2>

                    <p class="text-gray-500 mt-2">
                        Controle completo das despesas fixas
                    </p>

                </div>

                <a href="{{ route('app.despesas.create') }}"

                   class="inline-flex items-center
                          justify-center gap-3
                          bg-gradient-to-r
                          from-indigo-600
                          to-purple-600
                          text-white
                          px-6 py-4 rounded-2xl
                          font-bold shadow-xl">

                    ➕ Nova recorrência

                </a>

            </div>

        </div>

        <!-- MOBILE -->
        <div class="block xl:hidden p-5 space-y-5">

            @foreach($recorrentes as $despesa)

            <div class="bg-gray-50 dark:bg-white/5
                        rounded-3xl p-5">

                <div class="flex justify-between items-start">

                    <div>

                        <div class="text-xl font-bold
                                    text-gray-800 dark:text-white">

                            {{ $despesa->descricao }}

                        </div>

                        <div class="mt-2">

                            <span class="badge">

                                {{ $despesa->category->name }}

                            </span>

                        </div>

                    </div>

                    <div class="text-green-500 font-black text-xl">

                        R$
                        {{ number_format($despesa->valor,2,',','.') }}

                    </div>

                </div>

                <div class="grid grid-cols-2 gap-4 mt-6">

                    <div>

                        <div class="text-xs text-gray-500">
                            Próximo vencimento
                        </div>

                        <div class="font-bold mt-1">

                            {{ \Carbon\Carbon::parse($despesa->data)->format('d/m/Y') }}

                        </div>

                    </div>

                    <div>

                        <div class="text-xs text-gray-500">
                            Impacto anual
                        </div>

                        <div class="font-bold mt-1 text-indigo-500">

                            R$
                            {{ number_format($despesa->valor * 12,2,',','.') }}

                        </div>

                    </div>

                </div>

            </div>

            @endforeach

        </div>

        <!-- DESKTOP -->
        <div class="hidden xl:block overflow-x-auto">

            <table class="w-full">

                <thead class="bg-gray-50 dark:bg-white/5">

                    <tr>

                        <th class="p-6 text-left">Descrição</th>
                        <th class="p-6 text-left">Categoria</th>
                        <th class="p-6 text-left">Valor</th>
                        <th class="p-6 text-left">Próximo ciclo</th>
                        <th class="p-6 text-left">Impacto anual</th>
                        <th class="p-6 text-center">Ações</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($recorrentes as $despesa)

                    <tr class="border-b border-gray-100
                               dark:border-white/5
                               hover:bg-indigo-50/40
                               dark:hover:bg-indigo-500/5
                               transition-all duration-200">

                        <td class="p-6 font-semibold">

                            {{ $despesa->descricao }}

                        </td>

                        <td class="p-6">

                            <span class="badge">

                                {{ $despesa->category->name }}

                            </span>

                        </td>

                        <td class="p-6 text-green-500 font-black">

                            R$
                            {{ number_format($despesa->valor,2,',','.') }}

                        </td>

                        <td class="p-6">

                            {{ \Carbon\Carbon::parse($despesa->data)->format('d/m/Y') }}

                        </td>

                        <td class="p-6 text-indigo-500 font-bold">

                            R$
                            {{ number_format($despesa->valor * 12,2,',','.') }}

                        </td>

                        <td class="p-6">

                            <div class="flex justify-center gap-3">

                                <a href="#"
                                   class="action-btn blue">

                                    Editar

                                </a>

                                <button class="action-btn red">

                                    Excluir

                                </button>

                            </div>

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        <!-- PAGINAÇÃO -->
        @if($recorrentes->hasPages())

        <div class="p-8 border-t border-gray-100 dark:border-white/5">

            {{ $recorrentes->links() }}

        </div>

        @endif

    </div>

</div>

<style>

.card-premium{

    background:white;

    border-radius:32px;

    border:1px solid #e5e7eb;

    box-shadow:
        0 10px 40px rgba(0,0,0,.05);

}

.dark .card-premium{

    background:rgba(15,23,42,.7);

    backdrop-filter:blur(16px);

    border:1px solid rgba(255,255,255,.05);

}

.glass-card{

    background:rgba(255,255,255,.1);

    border:1px solid rgba(255,255,255,.1);

    backdrop-filter:blur(16px);

    border-radius:24px;

    padding:20px;

    color:white;

}

.alert-card{

    background:white;

    border-radius:28px;

    border:1px solid;

    padding:28px;

}

.dark .alert-card{

    background:rgba(15,23,42,.7);

    backdrop-filter:blur(16px);

}

.badge{

    background:rgba(99,102,241,.1);

    color:#6366f1;

    padding:6px 12px;

    border-radius:999px;

    font-size:12px;

    font-weight:700;

}

.action-btn{

    padding:10px 18px;

    border-radius:14px;

    font-weight:700;

    transition:.2s;

}

.blue{

    background:rgba(59,130,246,.1);

    color:#3b82f6;

}

.red{

    background:rgba(239,68,68,.1);

    color:#ef4444;

}

</style>

<script>

document.addEventListener("DOMContentLoaded", () => {

    const isDark =
        document.documentElement.classList.contains('dark');

    const textColor =
        isDark ? '#9ca3af' : '#374151';

    // 📈 EVOLUÇÃO
    new Chart(
        document.getElementById('evolucaoChart'),

        {

            type: 'line',

            data: {

                labels: @json($meses),

                datasets: [{

                    label: 'Recorrências',

                    data: @json($valores),

                    borderColor: '#6366f1',

                    backgroundColor:
                        'rgba(99,102,241,.08)',

                    fill: true,

                    tension: 0.45,

                    borderWidth: 4,

                    pointRadius: 0

                }]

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

                            color: textColor

                        }

                    }

                },

                scales: {

                    x: {

                        ticks: {

                            color: textColor

                        },

                        grid: {

                            display: false

                        }

                    },

                    y: {

                        ticks: {

                            color: textColor

                        },

                        grid: {

                            color:
                                'rgba(255,255,255,.05)'

                        }

                    }

                }

            }

        }
    );

    // 🧁 CATEGORIAS
    new Chart(
        document.getElementById('categoriaChart'),

        {

            type: 'doughnut',

            data: {

                labels: @json(
                    $porCategoria->pluck(
                        'category.name'
                    )
                ),

                datasets: [{

                    data: @json(
                        $porCategoria->pluck('total')
                    ),

                    backgroundColor: [

                        '#6366f1',
                        '#22c55e',
                        '#f59e0b',
                        '#ef4444',
                        '#8b5cf6',
                        '#06b6d4',
                        '#ec4899'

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

                        position: 'bottom',

                        labels: {

                            color: textColor,

                            padding: 20

                        }

                    }

                }

            }

        }
    );

});

</script>

@endsection