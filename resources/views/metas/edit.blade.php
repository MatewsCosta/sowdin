@extends('layouts.app')

@section('title', 'Editar Meta')
@section('subtitle', 'Atualize seus objetivos financeiros')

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

                    ✏️ ContaZen Goals

                </div>

                <h1 class="mt-7
                           text-4xl md:text-5xl 2xl:text-6xl
                           tracking-tight
                           leading-[0.95]
                           font-black
                           text-white">

                    Atualize sua
                    meta financeira.

                </h1>

                <p class="mt-6
                          text-lg md:text-xl
                          text-indigo-100
                          leading-relaxed
                          max-w-2xl">

                    Ajuste estratégias, acompanhe
                    progresso patrimonial e mantenha
                    foco nos seus objetivos.

                </p>

                <!-- CHIPS -->
                <div class="flex flex-wrap gap-3 mt-8">

                    <div class="mini-chip">
                        🚀 Planejamento estratégico
                    </div>

                    <div class="mini-chip">
                        📈 Crescimento patrimonial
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
                        Progresso
                    </div>

                    <div class="text-4xl font-black mt-4">

                        {{ number_format(($meta->valor_atual / max($meta->valor_alvo,1)) * 100,0) }}%

                    </div>

                    <div class="text-xs opacity-60 mt-2">
                        Evolução atual
                    </div>

                </div>

                <!-- KPI -->
                <div class="glass-card">

                    <div class="text-sm opacity-70">
                        Objetivo
                    </div>

                    <div class="text-4xl font-black mt-4">

                        R$
                        {{ number_format($meta->valor_alvo,0,',','.') }}

                    </div>

                    <div class="text-xs opacity-60 mt-2">
                        Meta financeira
                    </div>

                </div>

                <!-- KPI -->
                <div class="glass-card">

                    <div class="text-sm opacity-70">
                        Atual
                    </div>

                    <div class="text-4xl font-black mt-4">

                        R$
                        {{ number_format($meta->valor_atual,0,',','.') }}

                    </div>

                    <div class="text-xs opacity-60 mt-2">
                        Patrimônio atual
                    </div>

                </div>

                <!-- KPI -->
                <div class="glass-card">

                    <div class="text-sm opacity-70">
                        Prioridade
                    </div>

                    <div class="text-3xl font-black mt-4">

                        @if($meta->prioridade == 'alta')
                            🔴
                        @elseif($meta->prioridade == 'media')
                            🟡
                        @else
                            🟢
                        @endif

                    </div>

                    <div class="text-xs opacity-60 mt-2">

                        {{ ucfirst($meta->prioridade) }}

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- FORM -->
    <div class="grid
                2xl:grid-cols-[420px_1fr]
                xl:grid-cols-1
                gap-8 items-start">

        <!-- LEFT -->
        <div>

            <form action="{{ route('app.metas.update', $meta->id) }}"
                method="POST"

                class="card-premium
                         p-7 md:p-8
                         space-y-7">

                @csrf
                @method('PUT')

                <!-- HEADER -->
                <div>

                    <h2 class="text-3xl font-black
                               text-gray-800 dark:text-white">

                        Editar meta

                    </h2>

                    <p class="text-gray-500 mt-2">
                        Atualize suas estratégias financeiras
                    </p>

                </div>

                <!-- NAME -->
                <div>

                    <label class="label">
                        Nome da meta
                    </label>

                    <input type="text"
                        name="name"

                        value="{{ old('name', $meta->name) }}"

                        class="input">

                </div>

                <!-- DESCRIÇÃO -->
                <div>

                    <label class="label">
                        Descrição
                    </label>

                    <textarea
                        name="descricao"

                        rows="4"

                        class="input resize-none">{{ old('descricao', $meta->descricao) }}</textarea>

                </div>

                <!-- VALOR -->
                <div>

                    <label class="label">
                        Valor desejado
                    </label>

                    <input type="number"
                        step="0.01"
                        name="valor_alvo"

                        value="{{ old('valor_alvo', $meta->valor_alvo) }}"

                        class="input">

                </div>

                <!-- VALOR ATUAL -->
                <div>

                    <label class="label">
                        Valor atual
                    </label>

                    <input type="number"
                        step="0.01"
                        name="valor_atual"

                        value="{{ old('valor_atual', $meta->valor_atual) }}"

                        class="input">

                </div>

                <!-- INVESTIMENTOS -->
                <div>

                    <label class="label">
                        Investimentos vinculados
                    </label>

                    <select
                        multiple
                        name="investments[]"

                        class="input min-h-[180px]">

                        @foreach($investments as $investment)

                            <option value="{{ $investment->id }}"

                                {{ $meta->investments->contains($investment->id) ? 'selected' : '' }}>

                                {{ $investment->name }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <!-- PRAZO -->
                <div>

                    <label class="label">
                        Prazo
                    </label>

                    <input type="date"
                        name="prazo"

                        value="{{ old('prazo', $meta->prazo) }}"

                        class="input">

                </div>

                <!-- PRIORIDADE -->
                <div>

                    <label class="label">
                        Prioridade
                    </label>

                    <select name="prioridade"
                        class="input">

                        <option value="baixa"
                            {{ $meta->prioridade == 'baixa' ? 'selected' : '' }}>

                            🟢 Baixa

                        </option>

                        <option value="media"
                            {{ $meta->prioridade == 'media' ? 'selected' : '' }}>

                            🟡 Média

                        </option>

                        <option value="alta"
                            {{ $meta->prioridade == 'alta' ? 'selected' : '' }}>

                            🔴 Alta

                        </option>

                    </select>

                </div>

                <!-- ÍCONE -->
                <div>

                    <label class="label">
                        Ícone
                    </label>

                    <select name="icone"
                        class="input">

                        <option value="🏠" {{ $meta->icone == '🏠' ? 'selected' : '' }}>
                            🏠 Casa
                        </option>

                        <option value="✈️" {{ $meta->icone == '✈️' ? 'selected' : '' }}>
                            ✈️ Viagem
                        </option>

                        <option value="🚗" {{ $meta->icone == '🚗' ? 'selected' : '' }}>
                            🚗 Carro
                        </option>

                        <option value="💰" {{ $meta->icone == '💰' ? 'selected' : '' }}>
                            💰 Reserva
                        </option>

                        <option value="🎓" {{ $meta->icone == '🎓' ? 'selected' : '' }}>
                            🎓 Estudos
                        </option>

                    </select>

                </div>

                <!-- COR -->
                <div>

                    <label class="label">
                        Cor da meta
                    </label>

                    <input type="color"
                        name="cor"

                        value="{{ old('cor', $meta->cor) }}"

                        class="w-full h-16
                                  rounded-[22px]
                                  border border-white/10
                                  bg-transparent">

                </div>

                <!-- BUTTONS -->
                <div class="grid grid-cols-2 gap-4 pt-4">

                    <a href="{{ route('app.metas.index') }}"

                       class="secondary-btn">

                        Cancelar

                    </a>

                    <button

                        class="primary-btn">

                        💾 Atualizar

                    </button>

                </div>

            </form>

        </div>

        <!-- RIGHT -->
        <div class="space-y-8">

            <!-- PREVIEW -->
            <div class="card-premium p-8">

                <div class="flex items-center justify-between">

                    <div>

                        <div class="text-sm text-gray-500">
                            Pré-visualização
                        </div>

                        <h2 class="text-3xl font-black
                                   text-gray-800 dark:text-white mt-2">

                            {{ $meta->icone }}
                            {{ $meta->name }}

                        </h2>

                    </div>

                    <div class="badge
                        {{ $meta->prioridade }}">

                        {{ ucfirst($meta->prioridade) }}

                    </div>

                </div>

                <!-- PROGRESS -->
                <div class="mt-10">

                    @php
                        $progress =
                        ($meta->valor_atual / max($meta->valor_alvo,1)) * 100;
                    @endphp

                    <div class="flex justify-between mb-3">

                        <span class="text-gray-500 text-sm">
                            Progresso
                        </span>

                        <span class="font-bold">
                            {{ number_format($progress,1) }}%
                        </span>

                    </div>

                    <div class="w-full h-5
                                bg-gray-100 dark:bg-white/5
                                rounded-full overflow-hidden">

                        <div class="h-full
                                    rounded-full
                                    bg-gradient-to-r
                                    from-indigo-500
                                    to-purple-500"

                             style="width: {{ $progress }}%">
                        </div>

                    </div>

                </div>

                <!-- STATS -->
                <div class="grid md:grid-cols-3 gap-5 mt-10">

                    <div class="mini-kpi">

                        <div class="text-sm text-gray-500">
                            Objetivo
                        </div>

                        <div class="text-2xl font-black mt-2">

                            R$
                            {{ number_format($meta->valor_alvo,0,',','.') }}

                        </div>

                    </div>

                    <div class="mini-kpi">

                        <div class="text-sm text-gray-500">
                            Atual
                        </div>

                        <div class="text-2xl font-black mt-2">

                            R$
                            {{ number_format($meta->valor_atual,0,',','.') }}

                        </div>

                    </div>

                    <div class="mini-kpi">

                        <div class="text-sm text-gray-500">
                            Prazo
                        </div>

                        <div class="text-2xl font-black mt-2">

                            {{ \Carbon\Carbon::parse($meta->prazo)->format('Y') }}

                        </div>

                    </div>

                </div>

            </div>

            <!-- IA -->
            <div class="card-premium p-8">

                <div class="flex items-center gap-3">

                    <div class="w-14 h-14 rounded-2xl
                                bg-indigo-500/10
                                text-indigo-500
                                flex items-center justify-center
                                text-2xl">

                        🤖

                    </div>

                    <div>

                        <h2 class="text-2xl font-black
                                   text-gray-800 dark:text-white">

                            Insights IA

                        </h2>

                        <p class="text-gray-500 mt-1">
                            Recomendações inteligentes
                        </p>

                    </div>

                </div>

                <div class="space-y-5 mt-8">

                    <div class="insight-card">

                        <div class="font-bold">
                            📈 Evolução patrimonial
                        </div>

                        <p class="text-sm text-gray-500 mt-2">

                            Sua meta já possui progresso
                            consistente rumo ao objetivo final.

                        </p>

                    </div>

                    <div class="insight-card">

                        <div class="font-bold">
                            🚀 Melhor estratégia
                        </div>

                        <p class="text-sm text-gray-500 mt-2">

                            Continue realizando aportes
                            mensais para acelerar resultados.

                        </p>

                    </div>

                    <div class="insight-card">

                        <div class="font-bold">
                            💡 Sugestão IA
                        </div>

                        <p class="text-sm text-gray-500 mt-2">

                            Diversificar investimentos pode
                            reduzir riscos e melhorar performance.

                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<style>

.card-premium{

    background:white;

    border-radius:36px;

    border:1px solid #e5e7eb;

    box-shadow:
        0 10px 40px rgba(0,0,0,.05);

}

.dark .card-premium{

    background:rgba(15,23,42,.75);

    backdrop-filter:blur(20px);

    border:1px solid rgba(255,255,255,.05);

}

.glass-card{

    background:rgba(255,255,255,.1);

    border:1px solid rgba(255,255,255,.08);

    backdrop-filter:blur(16px);

    border-radius:28px;

    padding:24px;

    min-height:150px;

    display:flex;

    flex-direction:column;

    justify-content:space-between;

    color:white;

}

.mini-chip{

    background:rgba(255,255,255,.08);

    border:1px solid rgba(255,255,255,.08);

    color:white;

    padding:12px 18px;

    border-radius:999px;

    font-size:14px;

    font-weight:600;

    backdrop-filter:blur(10px);

}

.label{

    display:block;

    margin-bottom:10px;

    font-size:14px;

    font-weight:600;

    color:#6b7280;

}

.dark .label{

    color:#d1d5db;

}

.input{

    width:100%;

    padding:18px 20px;

    border-radius:22px;

    background:#f9fafb;

    border:1px solid #e5e7eb;

    transition:all .2s ease;

    font-size:15px;

}

.input:focus{

    outline:none;

    border-color:#6366f1;

    box-shadow:0 0 0 4px rgba(99,102,241,.1);

}

.dark .input{

    background:rgba(255,255,255,.04);

    border-color:rgba(255,255,255,.05);

    color:white;

}

.primary-btn{

    width:100%;

    background:linear-gradient(
        to right,
        #6366f1,
        #7c3aed
    );

    color:white;

    font-weight:700;

    padding:18px;

    border-radius:22px;

    transition:all .2s ease;

}

.primary-btn:hover{

    transform:translateY(-2px);

}

.secondary-btn{

    display:flex;

    align-items:center;

    justify-content:center;

    border-radius:22px;

    background:#f3f4f6;

    color:#374151;

    font-weight:700;

    padding:18px;

}

.dark .secondary-btn{

    background:rgba(255,255,255,.04);

    color:white;

}

.badge{

    padding:10px 16px;

    border-radius:999px;

    font-weight:700;

    font-size:14px;

}

.badge.alta{

    background:rgba(239,68,68,.1);

    color:#ef4444;

}

.badge.media{

    background:rgba(245,158,11,.1);

    color:#f59e0b;

}

.badge.baixa{

    background:rgba(34,197,94,.1);

    color:#22c55e;

}

.mini-kpi{

    background:#f9fafb;

    border-radius:24px;

    padding:20px;

}

.dark .mini-kpi{

    background:rgba(255,255,255,.04);

}

.insight-card{

    background:#f9fafb;

    border-radius:24px;

    padding:22px;

}

.dark .insight-card{

    background:rgba(255,255,255,.04);

}

</style>

@endsection