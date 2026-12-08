@extends('layouts.app')

@section('title', 'Reserva Inteligente')

@section('content')
<div class="fixed inset-0

            -z-10

            bg-[#070B14]">
</div>

<div class="w-full">
    <!-- TOP -->
    <div class="flex flex-col lg:flex-row
                lg:items-center
                justify-between gap-6 mb-10">

        <div>

            <div class="inline-flex items-center gap-2

                        px-4 py-2

                        rounded-full

                        bg-indigo-500/10

                        border border-indigo-500/10

                        text-indigo-300

                        text-sm font-bold">

                🛡 RESERVA INTELIGENTE

            </div>

            <h1 class="text-4xl md:text-5xl
                       font-black
                       text-white mt-5">

                Blindagem Financeira

            </h1>

            <p class="text-gray-400 mt-4
                      max-w-2xl
                      leading-relaxed">

                Acompanhe sua reserva de emergência,
                cobertura financeira e nível de segurança patrimonial.

            </p>

        </div>

        <!-- SCORE -->
        <div class="relative">

            <!-- GLOW -->
            <div class="absolute inset-0

                        blur-3xl

                        bg-{{ $score['cor'] }}-500/20

                        rounded-full">
            </div>

            <div class="relative

                        w-44 h-44

                        rounded-full

                        bg-[#0F172A]

                        border border-white/10

                        flex flex-col
                        items-center
                        justify-center

                        shadow-2xl">

                <div class="text-5xl">

                    {{ $score['emoji'] }}

                </div>

                <div class="text-2xl font-black
                            text-white mt-3">

                    {{ $score['nivel'] }}

                </div>

                <div class="text-xs text-gray-500 mt-2">

                    Segurança Financeira

                </div>

            </div>

        </div>

    </div>

    <!-- KPI GRID -->
    <div class="grid
                md:grid-cols-2
                xl:grid-cols-4
                gap-6">

        <!-- CARD -->
        <div class="premium-card">

            <div class="flex items-center justify-between">

                <div>

                    <div class="text-sm text-gray-500">

                        Reserva Atual

                    </div>

                    <div class="text-3xl font-black
                                text-white mt-4">

                        R$
                        {{ number_format($reservaAtual,2,',','.') }}

                    </div>

                </div>

                <div class="icon-box bg-indigo-500/10">

                    💰

                </div>

            </div>

        </div>

        <!-- CARD -->
        <div class="premium-card">

            <div class="flex items-center justify-between">

                <div>

                    <div class="text-sm text-gray-500">

                        Meta Ideal

                    </div>

                    <div class="text-3xl font-black
                                text-white mt-4">

                        R$
                        {{ number_format($metas['ideal'],2,',','.') }}

                    </div>

                </div>

                <div class="icon-box bg-green-500/10">

                    🎯

                </div>

            </div>

        </div>

        <!-- CARD -->
        <div class="premium-card">

            <div class="flex items-center justify-between">

                <div>

                    <div class="text-sm text-gray-500">

                        Cobertura

                    </div>

                    <div class="text-3xl font-black
                                text-white mt-4">

                        {{ number_format($meses,1) }}

                        <span class="text-lg text-gray-500">

                            meses

                        </span>

                    </div>

                </div>

                <div class="icon-box bg-orange-500/10">

                    🛡

                </div>

            </div>

        </div>

        <!-- CARD -->
        <div class="premium-card">

            <div class="flex items-center justify-between">

                <div>

                    <div class="text-sm text-gray-500">

                        Despesas Mensais

                    </div>

                    <div class="text-3xl font-black
                                text-white mt-4">

                        R$
                        {{ number_format($despesaMensal,2,',','.') }}

                    </div>

                </div>

                <div class="icon-box bg-pink-500/10">

                    📉

                </div>

            </div>

        </div>

    </div>

    <!-- PROGRESS -->
    <div class="premium-card mt-8">

        <!-- TOP -->
        <div class="flex flex-col md:flex-row
                    md:items-center
                    justify-between gap-5">

            <div>

                <h2 class="text-2xl font-black text-white">

                    Evolução da Reserva

                </h2>

                <p class="text-gray-500 mt-2">

                    Progresso em direção à reserva ideal

                </p>

            </div>

            <div class="text-right">

                <div class="text-sm text-gray-500">

                    Progresso Atual

                </div>

                <div class="text-4xl font-black
                            text-indigo-400 mt-2">

                    {{ number_format($progresso,1) }}%

                </div>

            </div>

        </div>

        <!-- BAR -->
        <div class="mt-10">

            <div class="h-6
                        rounded-full
                        overflow-hidden
                        bg-white/5">

                <div class="h-full

                            rounded-full

                            bg-gradient-to-r
                            from-indigo-500
                            via-purple-500
                            to-pink-500

                            shadow-[0_0_25px_rgba(99,102,241,.5)]"

                     style="width: {{ $progresso }}%">
                </div>

            </div>

        </div>

        <!-- LABELS -->
        <div class="grid grid-cols-3 gap-4 mt-8">

            <div class="goal-card">

                <div class="text-sm text-gray-500">

                    Essencial

                </div>

                <div class="text-xl font-black
                            text-white mt-2">

                    R$
                    {{ number_format($metas['essencial'],0,',','.') }}

                </div>

            </div>

            <div class="goal-card border-indigo-500/20">

                <div class="text-sm text-gray-500">

                    Ideal

                </div>

                <div class="text-xl font-black
                            text-indigo-400 mt-2">

                    R$
                    {{ number_format($metas['ideal'],0,',','.') }}

                </div>

            </div>

            <div class="goal-card">

                <div class="text-sm text-gray-500">

                    Blindado

                </div>

                <div class="text-xl font-black
                            text-purple-400 mt-2">

                    R$
                    {{ number_format($metas['blindado'],0,',','.') }}

                </div>

            </div>

        </div>

    </div>

    <!-- ALERTA -->
    @if($alerta)

    <div class="mt-8

                rounded-3xl

                border border-orange-500/10

                bg-orange-500/5

                p-6">

        <div class="flex items-start gap-4">

            <div class="text-4xl">

                ⚠️

            </div>

            <div>

                <h3 class="text-xl font-bold text-white">

                    Atenção Financeira

                </h3>

                <p class="text-gray-300 mt-3">

                    {{ $alerta }}

                </p>

            </div>

        </div>

    </div>

    @endif

    <!-- RECOMENDAÇÃO -->
    <div class="mt-8 premium-card">

        <div class="flex items-start gap-5">

            <div class="w-16 h-16

                        rounded-2xl

                        bg-indigo-500/10

                        flex items-center justify-center

                        text-3xl">

                🤖

            </div>

            <div>

                <h3 class="text-2xl font-black text-white">

                    IA Financeira ContaZen

                </h3>

                <p class="text-gray-400 mt-4
                          leading-relaxed">

                    {{ $recomendacao }}

                </p>

            </div>

        </div>

    </div>

</div>

<style>

body{

    background:#070B14;

}

/* SCROLLBAR */

::-webkit-scrollbar{

    width:12px;

}

::-webkit-scrollbar-track{

    background:#070B14;

}

::-webkit-scrollbar-thumb{

    background:
        linear-gradient(
            to bottom,
            #6366f1,
            #8b5cf6
        );

    border-radius:999px;

}

/* PREMIUM CARD */

.premium-card{

    background:
        linear-gradient(
            135deg,
            rgba(255,255,255,.05),
            rgba(255,255,255,.02)
        );

    border:1px solid rgba(255,255,255,.08);

    backdrop-filter:blur(20px);

    border-radius:32px;

    padding:28px;

    box-shadow:
        0 20px 60px rgba(0,0,0,.25);

}

/* ICON */

.icon-box{

    width:70px;

    height:70px;

    border-radius:24px;

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:30px;

}

/* GOAL */

.goal-card{

    border:1px solid rgba(255,255,255,.06);

    background:rgba(255,255,255,.03);

    border-radius:24px;

    padding:20px;

}

</style>

@endsection