@extends('layouts.app')

@section('title', 'Investimentos')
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
                            bg-white/10
                            border border-white/10
                            px-4 py-2 rounded-full
                            text-white/90 text-sm">

                    🚀 ContaZen Investments

                </div>

                <h1 class="mt-9
                           text-4xl  md:text-5x2
                           font-black text-white
                           leading-tight">

                    Construa patrimônio
                    com inteligência.

                </h1>

               

                <!-- CTA -->
                <div class="mt-8">

                    <a href="{{ route('app.investments.create') }}"

                       class="inline-flex items-center gap-3
                              bg-white text-indigo-700
                              px-6 py-4 rounded-2xl
                              font-bold shadow-2xl
                              hover:scale-[1.02]
                              transition-all">

                        ➕ Novo investimento

                    </a>

                </div>

            </div>

            <!-- RIGHT -->
            <div class="grid grid-cols-2 gap-4 min-w-[480px]">

                <div class="bg-white/10
                            backdrop-blur-xl
                            border border-white/10
                            rounded-3xl p-5 text-white">

                    <div class="text-sm opacity-70">
                        Total investido
                    </div>

                    <div class="text-3xl font-black mt-3">

                        R$  {{ number_format($valorInvestido,2,',','.') }}

                    </div>

                </div>

                <div class="bg-white/10
                            backdrop-blur-xl
                            border border-white/10
                            rounded-3xl p-5 text-white">

                    <div class="text-sm opacity-70">
                        Projeção
                    </div>

                    <div class="text-3xl font-black mt-3">

                        R$
                        {{ number_format($totalProjetado,2,',','.') }}

                    </div>

                </div>

                <div class="bg-white/10
                            backdrop-blur-xl
                            border border-white/10
                            rounded-3xl p-5 text-white">

                    <div class="text-sm opacity-70">
                        Meta
                    </div>

                    <div class="text-3xl font-black mt-3">

                        {{ number_format($progresso,1) }}%

                    </div>

                </div>

                <div class="bg-white/10
                            backdrop-blur-xl
                            border border-white/10
                            rounded-3xl p-5 text-white">

                    <div class="text-sm opacity-70">
                        Cenário
                    </div>

                    <div class="text-3xl font-black mt-3">
                        🚀
                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- KPI GRID -->
    <div class="grid grid-cols-1
                md:grid-cols-2
                xl:grid-cols-4 gap-6">

        <!-- CARD -->
        <div class="bg-white dark:bg-[#0F172A]
                    rounded-3xl p-6 shadow-xl
                    border border-gray-100
                    dark:border-white/5">

            <div class="flex items-center justify-between">

                <div>

                    <div class="text-sm text-gray-500">
                        Patrimônio
                    </div>

                    <div class="text-3xl font-black
                                text-green-500 mt-3">

                        R$
                        {{ number_format($valorAtual,2,',','.') }}

                    </div>

                </div>

                <div class="icon-card bg-green-100 dark:bg-green-500/10">
                    💰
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
                        Lucro
                    </div>

                    <div class="text-3xl font-black
                                text-indigo-500 mt-3">

                        R$
                        {{ number_format($lucro,2,',','.') }}

                    </div>

                </div>

                <div class="icon-card bg-indigo-100 dark:bg-indigo-500/10">
                    📈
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

                    <div class="mt-5">

                        <div class="w-full h-3
                                    bg-gray-200 dark:bg-white/5
                                    rounded-full overflow-hidden">

                            <div class="h-full
                                        bg-gradient-to-r
                                        from-green-500
                                        to-emerald-400"

                                 style="width: {{ min($progresso,100) }}%">
                            </div>

                        </div>

                    </div>

                </div>

                <div class="icon-card bg-purple-100 dark:bg-purple-500/10">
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
                        Projeção
                    </div>

                    <div class="text-3xl font-black
                                text-pink-500 mt-3">

                        🚀

                    </div>

                </div>

                <div class="icon-card bg-pink-100 dark:bg-pink-500/10">
                    🔮
                </div>

            </div>

        </div>

    </div>
<!-- CHART -->
<div class="card-premium p-6 md:p-8 mb-8">

    <!-- TOP -->
    <div class="flex flex-col md:flex-row
                md:items-center
                justify-between gap-4 mb-8">

        <div>

            <h2 class="text-2xl font-black
                       text-gray-800 dark:text-white">

                📈 Evolução dos Investimentos

            </h2>

            <p class="text-gray-500 mt-2">

                Projeção patrimonial até a data de resgate

            </p>

        </div>

        <!-- LEGEND -->
        <div class="flex flex-wrap gap-4">

            <div class="flex items-center gap-2">

                <div class="w-3 h-3 rounded-full bg-indigo-500"></div>

                <span class="text-sm text-gray-500">
                    Valor projetado
                </span>

            </div>

            <div class="flex items-center gap-2">

                <div class="w-3 h-3 rounded-full bg-pink-500"></div>

                <span class="text-sm text-gray-500">
                    Lucro
                </span>

            </div>

        </div>

    </div>

    <!-- CANVAS -->
    <div class="relative h-[420px]">

        <canvas id="investmentsChart"></canvas>

    </div>

</div>

@php

$chartLabels = [];
$chartValores = [];
$chartLucros = [];

foreach($investments as $inv){

    $inicio = \Carbon\Carbon::parse($inv->data_inicio);

    $fim = \Carbon\Carbon::parse($inv->data_retirada);

    $meses = $inicio->diffInMonths($fim);

    $valor = $inv->valor_inicial;

    $aporte = $inv->aporte ?? 0;

    $taxa = ($inv->taxa ?? 0) / 100;

    for($i=1; $i <= $meses; $i++){

        $valor = ($valor + $aporte) * (1 + $taxa);

    }

    $lucro = $valor - $inv->valor_inicial;

    $chartLabels[] = $inv->nome;

    $chartValores[] = round($valor,2);

    $chartLucros[] = round($lucro,2);

}

@endphp
    <!-- CHARTS -->
    <div class="grid xl:grid-cols-3 gap-6">

        <!-- EVOLUÇÃO -->
        <div class="xl:col-span-2 card-premium p-8">

            <div class="flex justify-between items-center mb-8">

                <div>

                    <h2 class="text-2xl font-black
                               text-gray-800 dark:text-white">

                        Evolução Patrimonial

                    </h2>

                    <p class="text-gray-500 mt-2">
                        Projeção dos investimentos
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

                    Distribuição

                </h2>

                <p class="text-gray-500 mt-2">
                    Diversificação da carteira
                </p>

            </div>

            <div class="h-[420px]">
                <canvas id="tipoChart"></canvas>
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

                        Seus investimentos

                    </h2>

                    <p class="text-gray-500 mt-2">
                        Acompanhe projeções e rendimento
                    </p>

                </div>

            </div>

        </div>

        <!-- MOBILE CARDS -->
        <div class="block xl:hidden p-5 space-y-5">

            @foreach($investments as $inv)

            @php

                $inicio = \Carbon\Carbon::parse($inv->data_inicio);

                $fim = \Carbon\Carbon::parse($inv->data_retirada);

                $meses = $inicio->diffInMonths($fim);

                $valor = $inv->valor_inicial;

                $aporte = $inv->aporte ?? 0;

                $taxa = ($inv->taxa ?? 0) / 100;

                for($i=1; $i <= $meses; $i++){

                    $valor = ($valor + $aporte) * (1 + $taxa);

                }

                $lucro = $valor - $inv->valor_inicial;

            @endphp

            <div class="bg-gray-50 dark:bg-white/5
                        rounded-3xl p-5">

                <div class="flex justify-between items-start">

                    <div>

                        <div class="text-xl font-bold
                                    text-gray-800 dark:text-white">

                            {{ $inv->nome }}

                        </div>

                        <div class="mt-2">

                            <span class="px-3 py-1 rounded-full
                                         text-xs font-semibold
                                         bg-indigo-100 text-indigo-600
                                         dark:bg-indigo-500/10">

                                {{ ucfirst($inv->tipo) }}

                            </span>

                        </div>

                    </div>

                    <div>

                        @if($inv->ativo)

                        <span class="text-green-500">
                            ● Ativo
                        </span>

                        @else

                        <span class="text-gray-400">
                            ● Inativo
                        </span>

                        @endif

                    </div>

                </div>

                <!-- métricas -->
                <div class="grid grid-cols-2 gap-4 mt-6">

                    <div>

                        <div class="text-xs text-gray-500">
                            Valor inicial
                        </div>

                        <div class="font-bold text-green-500 mt-1">

                            R$
                            {{ number_format($inv->valor_inicial,2,',','.') }}

                        </div>

                    </div>

                    <div>

                        <div class="text-xs text-gray-500">
                            Valor projetado
                        </div>

                        <div class="font-bold text-indigo-500 mt-1">

                            R$
                            {{ number_format($valor,2,',','.') }}

                        </div>

                    </div>

                    <div>

                        <div class="text-xs text-gray-500">
                            Lucro estimado
                        </div>

                        <div class="font-bold text-pink-500 mt-1">

                            R$
                            {{ number_format($lucro,2,',','.') }}

                        </div>

                    </div>

                    <div>

                        <div class="text-xs text-gray-500">
                            Meses
                        </div>

                        <div class="font-bold mt-1
                                    text-gray-800 dark:text-white">

                            {{ $meses }}

                        </div>

                    </div>

                </div>

            </div>

            @endforeach

        </div>

        <!-- DESKTOP TABLE -->
        <div class="hidden xl:block overflow-x-auto">

            <table class="w-full">

                <thead>

                    <tr class="border-b border-gray-100 dark:border-white/5
                               text-left">

                        <th class="p-6 text-gray-500 font-semibold">
                            Investimento
                        </th>

                        <th class="p-6 text-gray-500 font-semibold">
                            Tipo
                        </th>

                        <th class="p-6 text-gray-500 font-semibold">
                            Inicial
                        </th>

                        <th class="p-6 text-gray-500 font-semibold">
                            Projetado
                        </th>

                        <th class="p-6 text-gray-500 font-semibold">
                            Lucro
                        </th>

                        <th class="p-6 text-gray-500 font-semibold">
                            Resgate
                        </th>

                        <th class="p-6 text-center text-gray-500 font-semibold">
                            Ações
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($investments as $inv)

                    @php

                        $inicio = \Carbon\Carbon::parse($inv->data_inicio);

                        $fim = \Carbon\Carbon::parse($inv->data_retirada);

                        $meses = $inicio->diffInMonths($fim);

                        $valor = $inv->valor_inicial;

                        $aporte = $inv->aporte ?? 0;

                        $taxa = ($inv->taxa ?? 0) / 100;

                        for($i=1; $i <= $meses; $i++){

                            $valor = ($valor + $aporte) * (1 + $taxa);

                        }

                        $lucro = $valor - $inv->valor_inicial;

                    @endphp

                    <tr class="border-b border-gray-100
                               dark:border-white/5
                               hover:bg-gray-50
                               dark:hover:bg-white/5
                               transition-all">

                        <td class="p-6">

                            <div>

                                <div class="font-bold
                                            text-gray-800 dark:text-white">

                                    {{ $inv->nome }}

                                </div>

                                <div class="text-sm text-gray-500 mt-1">

                                    {{ $meses }} meses

                                </div>

                            </div>

                        </td>

                        <td class="p-6">

                            <span class="px-3 py-1 rounded-full
                                         text-xs font-semibold
                                         bg-indigo-100 text-indigo-600
                                         dark:bg-indigo-500/10">

                                {{ ucfirst($inv->tipo) }}

                            </span>

                        </td>

                        <td class="p-6 font-bold text-green-500">

                            R$
                            {{ number_format($inv->valor_inicial,2,',','.') }}

                        </td>

                        <td class="p-6 font-black text-indigo-500">

                            R$
                            {{ number_format($valor,2,',','.') }}

                        </td>

                        <td class="p-6 font-black text-pink-500">

                            R$
                            {{ number_format($lucro,2,',','.') }}

                        </td>

                        <td class="p-6">

                            <div class="text-gray-700 dark:text-gray-300">

                                {{ \Carbon\Carbon::parse($inv->data_retirada)->format('d/m/Y') }}

                            </div>

                        </td>

                        <td class="p-6">

                            <div class="flex justify-center gap-3">

                                <a href="{{ route('app.investments.edit',$inv->id) }}"

                                   class="px-4 py-2 rounded-xl
                                          bg-blue-500/10 text-blue-500
                                          hover:bg-blue-500/20">

                                    Editar

                                </a>

                                <form action="{{ route('app.investments.destroy',$inv->id) }}"
                                      method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button

                                        class="px-4 py-2 rounded-xl
                                               bg-red-500/10 text-red-500
                                               hover:bg-red-500/20">

                                        Excluir

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        <!-- PAGINATION -->
        @if($investments->hasPages())

        <div class="p-8 border-t border-gray-100 dark:border-white/5">

            {{ $investments->links() }}

        </div>

        @endif

    </div>

</div>

<!-- STYLE -->
<style>

.card-premium{

    background:white;

    border-radius:32px;

    border:1px solid #e5e7eb;

    box-shadow:
        0 10px 40px rgba(0,0,0,.05);

    overflow:hidden;

}

.dark .card-premium{

    background:rgba(15,23,42,.7);

    backdrop-filter:blur(16px);

    border:1px solid rgba(255,255,255,.05);

}

.icon-card{

    width:60px;
    height:60px;

    border-radius:20px;

    display:flex;
    align-items:center;
    justify-content:center;

    font-size:26px;

}

</style>

<!-- CHARTS -->
<script>

document.addEventListener("DOMContentLoaded", () => {

    const isDark =
        document.documentElement.classList.contains('dark');

    const textColor =
        isDark ? '#9ca3af' : '#374151';

    // 📈 EVOLUÇÃO
    new Chart(document.getElementById('evolucaoChart'), {

        type: 'line',

        data: {

            labels: @json($labels),

            datasets: [{

                label: 'Patrimônio',

                data: @json($grafico),

                borderColor: '#22c55e',

                backgroundColor: 'rgba(34,197,94,.08)',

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

                        display:false

                    }

                },

                y: {

                    ticks: {

                        color:textColor

                    },

                    grid: {

                        color:'rgba(255,255,255,.04)'

                    }

                }

            }

        }

    });

    // 🧁 DISTRIBUIÇÃO
    new Chart(document.getElementById('tipoChart'), {

        type:'doughnut',

        data:{

            labels:@json($porTipo->keys()),

            datasets:[{

                data:@json($porTipo->values()),

                backgroundColor:[
                    '#22c55e',
                    '#3b82f6',
                    '#f59e0b',
                    '#ef4444',
                    '#8b5cf6'
                ],

                borderWidth:0

            }]

        },

        options:{

            responsive:true,

            maintainAspectRatio:false,

            cutout:'72%',

            plugins:{

                legend:{

                    labels:{
                        color:textColor
                    }

                }

            }

        }

    });

});

</script>
!-- CHART JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx = document
    .getElementById('investmentsChart');

new Chart(ctx, {

    type: 'bar',

    data: {

        labels: @json($chartLabels),

        datasets: [

            {
                label: 'Valor Projetado',

                data: @json($chartValores),

                borderRadius: 14,

                backgroundColor: '#6366f1',

                borderWidth: 0
            },

            {
                label: 'Lucro',

                data: @json($chartLucros),

                borderRadius: 14,

                backgroundColor: '#ec4899',

                borderWidth: 0
            }

        ]

    },

    options: {

        responsive: true,

        maintainAspectRatio: false,

        interaction: {

            mode: 'index',
            intersect: false

        },

        plugins: {

            legend: {

                labels: {

                    color: '#9ca3af',

                    font: {

                        size: 13,
                        weight: '600'

                    }

                }

            },

            tooltip: {

                backgroundColor: '#111827',

                padding: 14,

                borderColor: '#374151',

                borderWidth: 1,

                titleColor: '#fff',

                bodyColor: '#d1d5db',

                displayColors: true,

                callbacks: {

                    label: function(context){

                        return 'R$ ' +

                            Number(context.raw)
                            .toLocaleString(
                                'pt-BR',
                                {
                                    minimumFractionDigits:2
                                }
                            );

                    }

                }

            }

        },

        scales: {

            x: {

                ticks: {

                    color: '#9ca3af',

                    font: {

                        weight: '600'

                    }

                },

                grid: {

                    display:false

                }

            },

            y: {

                ticks: {

                    color: '#9ca3af',

                    callback: function(value){

                        return 'R$ ' + value;

                    }

                },

                grid: {

                    color:'rgba(255,255,255,.05)'

                }

            }

        }

    }

});
</script>
@endsection