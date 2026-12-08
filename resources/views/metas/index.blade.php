@extends('layouts.app')

@section('title', 'Metas Financeiras')
@section('subtitle', 'Construa patrimônio com propósito')

@section('content')

<div class="space-y-8">

    <!-- HERO -->
    <div class="relative overflow-hidden
                rounded-[42px]
                bg-gradient-to-br
                from-indigo-600
                via-purple-700
                to-indigo-950
                p-8 md:p-14
                shadow-2xl">

        <!-- GLOW -->
        <div class="absolute top-0 right-0
                    w-[500px] h-[500px]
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
                            text-white/90 text-sm
                            backdrop-blur-xl">

                    🎯 ContaZen Goals

                </div>

                <h1 class="mt-7
                           text-4xl md:text-5xl 2xl:text-6xl
                           tracking-tight
                           leading-[0.95]
                           font-black
                           text-white">

                    Seus sonhos
                    agora têm estratégia.

                </h1>

                <p class="mt-6
                          text-lg md:text-xl
                          text-indigo-100
                          leading-relaxed
                          max-w-2xl">

                    Acompanhe metas financeiras,
                    visualize crescimento patrimonial
                    e alcance objetivos com inteligência.

                </p>

                <!-- CHIPS -->
                <div class="flex flex-wrap gap-3 mt-8">

                    <div class="mini-chip">
                        🚀 Metas inteligentes
                    </div>

                    <div class="mini-chip">
                        📈 Projeções automáticas
                    </div>

                    <div class="mini-chip">
                        🤖 IA financeira
                    </div>

                </div>

            </div>

            <!-- RIGHT -->
            <div class="grid
                        grid-cols-2
                        gap-5
                        min-w-[340px]
                        max-w-[420px]">

                <!-- KPI -->
                <div class="glass-card">

                    <div class="text-sm opacity-70">
                        Metas ativas
                    </div>

                    <div class="text-4xl font-black mt-4">

                        {{ $metas->count() }}

                    </div>

                    <div class="text-xs opacity-60 mt-2">
                        Em andamento
                    </div>

                </div>

                <!-- KPI -->
                <div class="glass-card">

                    <div class="text-sm opacity-70">
                        Patrimônio alvo
                    </div>

                    <div class="text-4xl font-black mt-4">

                        R$
                        {{ number_format($metas->sum('valor_alvo'),0,',','.') }}

                    </div>

                    <div class="text-xs opacity-60 mt-2">
                        Total desejado
                    </div>

                </div>

                <!-- KPI -->
                <div class="glass-card">

                    <div class="text-sm opacity-70">
                        Evolução
                    </div>

                    <div class="text-4xl font-black mt-4">
                        +28%
                    </div>

                    <div class="text-xs opacity-60 mt-2">
                        Últimos meses
                    </div>

                </div>

                <!-- KPI -->
                <div class="glass-card">

                    <div class="text-sm opacity-70">
                        Inteligência
                    </div>

                    <div class="text-4xl font-black mt-4">
                        IA
                    </div>

                    <div class="text-xs opacity-60 mt-2">
                        Recomendações
                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- ACTIONS -->
    <div class="flex flex-col md:flex-row
                justify-between gap-5">

        <!-- SEARCH -->
        <div class="relative w-full md:max-w-md">

            <input type="text"

                placeholder="Buscar metas..."

                class="input pl-14">

            <div class="absolute left-5 top-1/2
                        -translate-y-1/2
                        text-gray-400">

                🔍

            </div>

        </div>

        <!-- BUTTON -->
        <a href="{{ route('app.metas.create') }}"

            class="inline-flex items-center
                  justify-center gap-3

                  bg-gradient-to-r
                  from-indigo-600
                  to-purple-600

                  hover:scale-[1.01]
                  hover:opacity-95

                  transition-all

                  text-white
                  font-bold

                  px-7 py-5

                  rounded-[22px]
                  shadow-2xl">

            🎯 Nova meta

        </a>

    </div>

    <!-- EMPTY -->
    @if($metas->count() == 0)

    <div class="card-premium p-14 text-center">

        <div class="text-7xl">
            🎯
        </div>

        <h2 class="text-3xl font-black
                   text-gray-800 dark:text-white mt-6">

            Nenhuma meta criada

        </h2>

        <p class="text-gray-500 mt-4 max-w-xl mx-auto">

            Comece criando objetivos financeiros
            para acompanhar seu crescimento
            patrimonial com inteligência.

        </p>

        <a href="{{ route('app.metas.create') }}"

            class="inline-flex items-center gap-3
                  mt-8

                  bg-gradient-to-r
                  from-indigo-600
                  to-purple-600

                  text-white
                  font-bold

                  px-7 py-5

                  rounded-[22px]
                  shadow-xl">

            🚀 Criar primeira meta

        </a>

    </div>

    @else

    <!-- GRID -->
    <div class="grid
                md:grid-cols-2
                2xl:grid-cols-3
                gap-8">

        @foreach($metas as $meta)

        @php

        $valorInvestido =
        $meta->investments->sum('valor_atual');

        $progresso =
        $meta->valor_alvo > 0

        ? ($valorInvestido / $meta->valor_alvo) * 100

        : 0;

        @endphp

        <!-- CARD -->
        <div class="card-premium
            p-7
            hover:-translate-y-1
            hover:shadow-[0_20px_50px_rgba(99,102,241,.12)]
            transition-all duration-300">

            <!-- HEADER -->
            <div class="flex items-start justify-between gap-5">

                <div>

                    <!-- ICON -->
                    <div class="w-20 h-20

                        rounded-[28px]

                        bg-gradient-to-br
                        from-indigo-500/10
                        to-purple-500/10

                        border border-indigo-500/10

                        flex items-center
                        justify-center

                        text-5xl">

                        {{ $meta->icone ?? '🎯' }}

                    </div>

                    <!-- TITLE -->
                    <h2 class="text-2xl font-black
                       text-gray-800 dark:text-white mt-5">

                        {{ $meta->name }}

                    </h2>

                </div>

                <!-- PRIORIDADE -->
                <div class="priority-badge
            {{ $meta->prioridade }}">

                    {{ ucfirst($meta->prioridade) }}

                </div>

            </div>

            <!-- DESC -->
            <p class="text-gray-500 mt-6 leading-relaxed">

                {{ $meta->descricao }}

            </p>

            <!-- INVESTIMENTOS -->
            <div class="mt-8">

                <!-- TOP -->
                <div class="flex items-center justify-between mb-4">

                    <div class="text-sm font-semibold
                        text-gray-500">

                        Investimentos vinculados

                    </div>

                    <div class="investment-count">

                        {{ $meta->investments->count() }} ativos

                    </div>

                </div>

                <!-- LIST -->
                <div class="flex flex-wrap gap-3">

                    @forelse($meta->investments as $investment)

                    <div class="investment-chip">

                        <!-- ICON -->
                        <div class="investment-icon">

                            📈

                        </div>

                        <!-- INFO -->
                        <div>

                            <div class="font-bold
                                    text-sm
                                    text-gray-800
                                    dark:text-white">

                                {{ $investment->nome }}

                            </div>

                            <div class="text-xs text-gray-500 mt-1">

                                R$
                                {{ number_format($investment->valor_inicial,0,',','.') }}

                            </div>

                        </div>

                    </div>

                    @empty

                    <div class="empty-investment">

                        Nenhum investimento associado

                    </div>

                    @endforelse

                </div>

            </div>

            <!-- PROGRESS -->
            <div class="mt-8">
                @php

                $valorInvestido =
                $meta->investments->sum('valor_inicial');

                $progresso =
                ($valorInvestido / $meta->valor_alvo) * 100;

                @endphp
                <!-- TOP -->
                <div class="flex items-center justify-between mb-4">

                    <span class="text-sm text-gray-500">

                        Evolução patrimonial

                    </span>

                    <span class="text-lg font-black
                         text-indigo-500">

                        {{ number_format($progresso,1) }}%

                    </span>

                </div>

                <!-- BAR -->
                <div class="relative">

                    <div class="w-full h-5
                        bg-gray-100
                        dark:bg-white/5

                        rounded-full
                        overflow-hidden">

                        <div
                            class="h-full rounded-full

                           bg-gradient-to-r
                           from-indigo-500
                           via-purple-500
                           to-indigo-600

                           shadow-lg"

                            style="width: {{ min($progresso,100) }}%">

                        </div>

                    </div>

                    <!-- GLOW -->
                    <div class="absolute inset-0
                        rounded-full

                        bg-gradient-to-r
                        from-indigo-500/10
                        to-purple-500/10">

                    </div>

                </div>

            </div>

            <!-- STATS -->
            <div class="grid grid-cols-2 gap-5 mt-8">

                <!-- INVESTIDO -->
                <div class="mini-kpi">

                    <div class="text-sm text-gray-500">
                        Investido
                    </div>

                    <div class="text-2xl font-black
                        text-gray-800 dark:text-white mt-2">

                        R$ {{ number_format($meta->investments->sum('valor_inicial'),2,',','.') }}
                    </div>

                </div>

                <!-- OBJETIVO -->
                <div class="mini-kpi">

                    <div class="text-sm text-gray-500">
                        Objetivo
                    </div>

                    <div class="text-2xl font-black
                        text-gray-800 dark:text-white mt-2">

                        R$
                        {{ number_format($meta->valor_alvo,0,',','.') }}

                    </div>

                </div>

            </div>

            <!-- FOOTER -->
            <div class="mt-8
                flex items-center justify-between">

                <!-- PRAZO -->
                <div>

                    <div class="text-sm text-gray-500">
                        Prazo
                    </div>

                    <div class="font-bold mt-1
                        text-gray-800 dark:text-white">

                        {{ \Carbon\Carbon::parse($meta->prazo)->format('d/m/Y') }}

                    </div>

                </div>

                <!-- STATUS -->
                <div class="status-chip">

                    @if($progresso >= 100)

                    ✅ Concluída

                    @elseif($progresso >= 60)

                    🚀 Avançando

                    @else

                    📈 Em progresso

                    @endif

                </div>

            </div>

            <!-- ACTIONS -->
            <div class="grid grid-cols-2 gap-4 mt-8">

                <!-- EDIT -->
                <a href="{{ route('app.metas.edit', $meta->id) }}"

                    class="action-btn blue">

                    ✏️ Editar

                </a>

                <!-- DELETE -->
                <form
                    action="{{ route('app.metas.destroy', $meta->id) }}"
                    method="POST">

                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"

                        class="action-btn red w-full">

                        🗑 Excluir

                    </button>

                </form>

            </div>

        </div>

        @endforeach
    </div>

    @endif

</div>

<style>
    .investment-chip {

        display: flex;

        align-items: center;

        gap: 14px;

        padding: 14px 16px;

        border-radius: 22px;

        background: #f8fafc;

        border: 1px solid #e5e7eb;

        transition: all .25s ease;

    }

    .investment-chip:hover {

        transform: translateY(-2px);

        border-color: #c7d2fe;

        box-shadow:
            0 10px 25px rgba(99, 102, 241, .08);

    }

    .dark .investment-chip {

        background: rgba(255, 255, 255, .04);

        border-color: rgba(255, 255, 255, .06);

    }

    .investment-icon {

        width: 42px;

        height: 42px;

        border-radius: 16px;

        background: rgba(99, 102, 241, .10);

        display: flex;

        align-items: center;

        justify-content: center;

        flex-shrink: 0;

    }

    .investment-count {

        padding: 8px 12px;

        border-radius: 999px;

        background: rgba(99, 102, 241, .10);

        color: #6366f1;

        font-size: 12px;

        font-weight: 700;

    }

    .empty-investment {

        width: 100%;

        padding: 18px;

        border-radius: 20px;

        background: #f9fafb;

        color: #9ca3af;

        text-align: center;

        font-size: 14px;

    }

    .dark .empty-investment {

        background: rgba(255, 255, 255, .04);

    }

    .card-premium {

        background: white;

        border-radius: 36px;

        border: 1px solid #e5e7eb;

        box-shadow:
            0 10px 40px rgba(0, 0, 0, .05);

    }

    .dark .card-premium {

        background: rgba(15, 23, 42, .75);

        backdrop-filter: blur(20px);

        border: 1px solid rgba(255, 255, 255, .05);

    }

    .glass-card {

        background: rgba(255, 255, 255, .1);

        border: 1px solid rgba(255, 255, 255, .08);

        backdrop-filter: blur(16px);

        border-radius: 28px;

        padding: 24px;

        min-height: 150px;

        display: flex;

        flex-direction: column;

        justify-content: space-between;

        color: white;

    }

    .mini-chip {

        background: rgba(255, 255, 255, .08);

        border: 1px solid rgba(255, 255, 255, .08);

        color: white;

        padding: 12px 18px;

        border-radius: 999px;

        font-size: 14px;

        font-weight: 600;

        backdrop-filter: blur(10px);

    }

    .input {

        width: 100%;

        padding: 18px 20px;

        border-radius: 22px;

        background: white;

        border: 1px solid #e5e7eb;

        transition: all .2s ease;

        font-size: 15px;

    }

    .dark .input {

        background: rgba(255, 255, 255, .04);

        border-color: rgba(255, 255, 255, .05);

        color: white;

    }

    .priority-badge {

        padding: 10px 14px;

        border-radius: 999px;

        font-size: 13px;

        font-weight: 700;

    }

    .priority-badge.alta {

        background: rgba(239, 68, 68, .1);

        color: #ef4444;

    }

    .priority-badge.media {

        background: rgba(245, 158, 11, .1);

        color: #f59e0b;

    }

    .priority-badge.baixa {

        background: rgba(34, 197, 94, .1);

        color: #22c55e;

    }

    .mini-kpi {

        background: #f9fafb;

        border-radius: 24px;

        padding: 20px;

    }

    .dark .mini-kpi {

        background: rgba(255, 255, 255, .04);

    }

    .status-chip {

        background: rgba(99, 102, 241, .1);

        color: #6366f1;

        padding: 10px 14px;

        border-radius: 999px;

        font-size: 13px;

        font-weight: 700;

    }

    .action-btn {

        display: flex;

        align-items: center;

        justify-content: center;

        gap: 10px;

        padding: 14px;

        border-radius: 18px;

        font-weight: 700;

        transition: all .2s ease;

    }

    .action-btn:hover {

        transform: translateY(-2px);

    }

    .blue {

        background: rgba(59, 130, 246, .1);

        color: #3b82f6;

    }

    .red {

        background: rgba(239, 68, 68, .1);

        color: #ef4444;

    }
</style>

@endsection