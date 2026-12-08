@extends('layouts.app')

@section('title', 'Nova Meta')
@section('subtitle', 'Construa seu futuro financeiro')

@section('content')

<!-- TOM SELECT -->
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>

<div
    x-data="goalForm()"

    class="space-y-8">

    <!-- HERO -->
    <div class="relative overflow-hidden

                rounded-[40px]

                bg-gradient-to-br
                from-indigo-600
                via-purple-700
                to-[#0F172A]

                p-6 md:p-10 xl:p-14

                shadow-[0_30px_80px_rgba(79,70,229,.35)]">

        <!-- GLOW -->
        <div class="absolute top-0 right-0
                    w-[450px] h-[450px]
                    bg-white/10
                    blur-3xl
                    rounded-full">
        </div>

        <div class="relative z-10
                    flex flex-col xl:flex-row
                    justify-between gap-10">

            <!-- LEFT -->
            <div class="max-w-3xl">

                <!-- BADGE -->
                <div class="inline-flex items-center gap-2

                            bg-white/10

                            border border-white/10

                            backdrop-blur-xl

                            px-4 py-2

                            rounded-full

                            text-white/90
                            text-sm
                            font-medium">

                    🎯 ContaZen Goals

                </div>

                <!-- TITLE -->
                <h1 class="mt-7

                           text-4xl md:text-5xl 2xl:text-6xl

                           leading-[0.95]

                           tracking-tight

                           font-black

                           text-white">

                    Transforme sonhos
                    em patrimônio.

                </h1>

                <!-- DESC -->
                <p class="mt-6

                          text-lg md:text-xl

                          text-indigo-100

                          leading-relaxed

                          max-w-2xl">

                    Crie metas inteligentes,
                    acompanhe evolução patrimonial
                    e conecte investimentos ao seu futuro.

                </p>

                <!-- CHIPS -->
                <div class="flex flex-wrap gap-3 mt-8">

                    <div class="hero-chip">
                        🚀 Metas inteligentes
                    </div>

                    <div class="hero-chip">
                        📈 Projeções automáticas
                    </div>

                    <div class="hero-chip">
                        🤖 IA financeira
                    </div>

                </div>

            </div>

            <!-- RIGHT -->
            <div class="grid
                        grid-cols-2
                        gap-5

                        min-w-[320px]
                        max-w-[420px]">

                <!-- KPI -->
                <div class="glass-card">

                    <div class="text-sm opacity-70">
                        Metas
                    </div>

                    <div class="text-4xl font-black mt-4">
                        12
                    </div>

                    <div class="text-xs opacity-60 mt-2">
                        Ativas
                    </div>

                </div>

                <!-- KPI -->
                <div class="glass-card">

                    <div class="text-sm opacity-70">
                        Patrimônio
                    </div>

                    <div class="text-4xl font-black mt-4">
                        R$ 82k
                    </div>

                    <div class="text-xs opacity-60 mt-2">
                        Acumulado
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
                        Crescimento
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

    <!-- GRID -->
   <div class="grid

            2xl:grid-cols-[620px_1fr]

            xl:grid-cols-[560px_1fr]

            grid-cols-1

            gap-8 xl:gap-12

            items-start">
        <!-- FORM -->
        <div>

            <form
                action="{{ route('app.metas.store') }}"
                method="POST"

                class="relative overflow-hidden

                       rounded-[32px]

                       bg-white/90
                       dark:bg-[#0B1120]/85

                       backdrop-blur-2xl

                       border border-gray-200/70
                       dark:border-white/5

                       shadow-[0_20px_70px_rgba(0,0,0,.08)]

                      p-5 sm:p-7 md:p-8 xl:p-10

                       space-y-6">

                @csrf

                <!-- GLOW -->
                <div class="absolute top-0 right-0
                            w-[280px] h-[280px]
                            bg-indigo-500/10
                            blur-3xl
                            rounded-full">
                </div>

                <!-- HEADER -->
                <div class="relative z-10
                            flex items-center gap-4">

                    <div class="w-14 h-14
                                rounded-2xl

                                bg-gradient-to-br
                                from-indigo-500
                                via-purple-500
                                to-indigo-700

                                flex items-center
                                justify-center

                                text-white text-2xl

                                shadow-xl">

                        🎯

                    </div>

                    <div>

                        <h2 class="text-2xl md:text-3xl
                                   font-black
                                   tracking-tight
                                   text-gray-800 dark:text-white">

                            Nova Meta

                        </h2>

                        <p class="text-gray-500 text-sm mt-1">

                            Planeje patrimônio com inteligência

                        </p>

                    </div>

                </div>

                <!-- NAME -->
                <div class="relative z-10">

                    <label class="premium-label">

                        Nome da meta

                    </label>

                    <input
                        type="text"
                        name="name"

                        x-model="name"

                        placeholder="Ex: Casa própria"

                        class="premium-input">

                </div>

                <!-- DESCRIÇÃO -->
                <div class="relative z-10">

                    <label class="premium-label">

                        Descrição

                    </label>

                    <textarea
                        name="descricao"

                        rows="4"

                        placeholder="Descreva sua meta financeira"

                        class="premium-input resize-none"></textarea>

                </div>

                <!-- GRID -->
                <div class="grid md:grid-cols-2 gap-5">

                    <!-- VALOR -->
                    <div>

                        <label class="premium-label">

                            Valor desejado

                        </label>

                        <div class="relative">

                            <span class="absolute left-5 top-1/2
                                         -translate-y-1/2
                                         text-gray-400 font-bold">

                                

                            </span>

                            <input
                                type="number"
                                step="0.01"

                                name="valor_alvo"

                                x-model="valor"

                                placeholder="R$ 0,00"

                                class="premium-input pl-14">

                        </div>

                    </div>

                    <!-- PRAZO -->
                    <div>

                        <label class="premium-label">

                            Prazo

                        </label>

                        <input
                            type="date"

                            name="prazo"

                            x-model="prazo"

                            class="premium-input">

                    </div>

                </div>

                <!-- INVESTIMENTOS -->
                <div class="relative z-10">

                    <!-- TOP -->
                    <div class="flex items-center justify-between mb-3">

                        <label class="premium-label flex items-center gap-2">

                            🚀 Investimentos vinculados

                        </label>

                        <span class="premium-badge">

                            Multi seleção

                        </span>

                    </div>

                    <!-- DESC -->
                    <p class="text-sm text-gray-500 mb-5">

                        Associe investimentos para projeções automáticas.

                    </p>

                    <!-- SELECT -->
                    <div class="relative">

                        <!-- ICON -->
                        <div class="absolute top-5 left-5
                                    z-20
                                    text-indigo-500">

                            📈

                        </div>

                        <select
                            id="investments"
                            multiple
                            name="investments[]">

                            @foreach($investments as $investment)

                                <option value="{{ $investment->id }}">

                                    {{$investment->nome}}


                                </option>
                                      
                            @endforeach

                        </select>

                    </div>

                </div>

                <!-- PRIORIDADE + ICONE -->
                <div class="grid md:grid-cols-2 gap-5">

                    <!-- PRIORIDADE -->
                    <div>

                        <label class="premium-label">

                            Prioridade

                        </label>

                        <select
                            name="prioridade"

                            class="premium-input">

                            <option value="baixa">
                                🟢 Baixa
                            </option>

                            <option value="media">
                                🟡 Média
                            </option>

                            <option value="alta">
                                🔴 Alta
                            </option>

                        </select>

                    </div>

                    <!-- ICON -->
                    <div>

                        <label class="premium-label">

                            Ícone

                        </label>

                        <select
                            name="icone"

                            x-model="icon"

                            class="premium-input">

                            <option value="🏠">🏠 Casa</option>
                            <option value="✈️">✈️ Viagem</option>
                            <option value="🚗">🚗 Carro</option>
                            <option value="💰">💰 Reserva</option>
                            <option value="🎓">🎓 Estudos</option>
                            <option value="🏢">🏢 Empresa</option>
                            <option value="🚀">🚀 Startup</option>
                            <option value="💼">💼 Negócio</option>
                            <option value="📈">📈 Expansão</option>
                            <option value="💆‍♀️">💆‍♀️ Procedimento Estética</option>


                        </select>

                    </div>

                </div>

                <!-- COR -->
                <div>

                    <label class="premium-label">

                        Cor da meta

                    </label>

                    <div class="flex items-center gap-4">

                        <input
                            type="color"

                            name="cor"

                            x-model="color"

                            class="w-20 h-16
                                   rounded-2xl
                                   overflow-hidden
                                   border-none
                                   bg-transparent">

                        <div class="text-sm text-gray-500">

                            Personalize visualmente sua meta

                        </div>

                    </div>

                </div>

                <!-- BUTTON -->
                <button
                    type="submit"

                    class="w-full

                           bg-gradient-to-r
                           from-indigo-600
                           via-purple-600
                           to-indigo-700

                           hover:scale-[1.01]
                           active:scale-[0.99]

                           transition-all duration-300

                           text-white

                           font-bold

                           py-5

                           rounded-[24px]

                           shadow-[0_20px_50px_rgba(99,102,241,.35)]">

                    🎯 Criar Meta

                </button>

            </form>

        </div>

        <!-- RIGHT -->
        <div class="space-y-8">

            <!-- LIVE PREVIEW -->
            <div class="relative overflow-hidden

                        rounded-[36px]

                        bg-gradient-to-br
                        from-indigo-500
                        via-purple-600
                        to-indigo-900

                        p-8 md:p-10

                        text-white

                        shadow-2xl">

                <!-- glow -->
                <div class="absolute top-0 right-0
                            w-[300px] h-[300px]
                            bg-white/10
                            blur-3xl
                            rounded-full">
                </div>

                <div class="relative z-10">

                    <div class="flex items-center justify-between">

                        <div>

                            <div class="text-sm opacity-70">
                                Preview
                            </div>

                            <div class="text-4xl font-black mt-3">

                                <span x-text="icon"></span>

                                <span x-text="name || 'Nova meta'"></span>

                            </div>

                        </div>

                        <div class="w-20 h-20
                                    rounded-3xl
                                    bg-white/10

                                    flex items-center
                                    justify-center

                                    text-4xl">

                            🎯

                        </div>

                    </div>

                    <div class="mt-12">

                        <div class="text-sm opacity-70">
                            Objetivo financeiro
                        </div>

                        <div class="text-5xl md:text-6xl
                                    font-black mt-4">

                            R$
                            <span x-text="valor || '0,00'"></span>

                        </div>

                    </div>

                </div>

            </div>

            <!-- IA -->
            <div class="card-premium p-8">

                <div class="flex items-center gap-4">

                    <div class="w-16 h-16
                                rounded-3xl

                                bg-indigo-500/10

                                flex items-center
                                justify-center

                                text-3xl">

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
                            🚀 Meta atingível
                        </div>

                        <p class="text-sm text-gray-500 mt-2">

                            Com aportes consistentes você pode
                            atingir sua meta antes do prazo.

                        </p>

                    </div>

                    <div class="insight-card">

                        <div class="font-bold">
                            📈 Melhor estratégia
                        </div>

                        <p class="text-sm text-gray-500 mt-2">

                            Diversificar investimentos pode
                            acelerar crescimento patrimonial.

                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- JS -->
<script>

function goalForm(){

    return{

        name:'',
        valor:'',
        prazo:'',
        icon:'🏠',
        color:'#6366f1'

    }

}

new TomSelect('#investments', {

    plugins: {

        remove_button:{
            title:'Remover'
        }

    },

    placeholder: 'Selecione investimentos...',

    persist:false,

    create:false,

    hideSelected:true,

    closeAfterSelect:false,

    maxOptions:1000,

    render: {

        option: function(data, escape) {

            return `
                <div class="flex items-center gap-4">

                    <div class="w-11 h-11
                                rounded-2xl

                                bg-indigo-500/10

                                flex items-center
                                justify-center

                                text-lg">

                        📈

                    </div>

                    <div>

                        <div class="font-bold text-gray-800">

                            ${escape(data.text)}

                        </div>

                        <div class="text-xs text-gray-500">

                            Investimento financeiro

                        </div>

                    </div>

                </div>
            `;
        },

        item: function(data, escape){

            return `
                <div>

                    🚀 ${escape(data.text)}

                </div>
            `;
        }

    }

});

</script>

<style>

/* =========================
   CARD
========================= */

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

/* =========================
   HERO CHIP
========================= */

.hero-chip{

    background:rgba(255,255,255,.08);

    border:1px solid rgba(255,255,255,.08);

    color:white;

    padding:12px 18px;

    border-radius:999px;

    font-size:14px;

    font-weight:600;

    backdrop-filter:blur(10px);

}

/* =========================
   GLASS
========================= */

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

/* =========================
   LABEL
========================= */

.premium-label{

    display:block;

    margin-bottom:10px;

    font-size:14px;

    font-weight:700;

    color:#6b7280;

}

.dark .premium-label{

    color:#d1d5db;

}

/* =========================
   INPUT
========================= */

.premium-input{

    width:100%;

    min-height:64px;

    padding:18px 22px;

    border-radius:22px;

    background:#f8fafc;

    border:1px solid #e5e7eb;

    font-size:15px;

    transition:all .25s ease;

}

.premium-input:focus{

    outline:none;

    border-color:#6366f1;

    background:white;

    box-shadow:
        0 0 0 5px rgba(99,102,241,.10);

}

.dark .premium-input{

    background:rgba(255,255,255,.03);

    border-color:rgba(255,255,255,.06);

    color:white;

}

.dark .premium-input:focus{

    background:rgba(255,255,255,.05);

}

/* =========================
   BADGE
========================= */

.premium-badge{

    padding:8px 14px;

    border-radius:999px;

    background:rgba(99,102,241,.10);

    color:#6366f1;

    font-size:12px;

    font-weight:700;

}

/* =========================
   INSIGHT
========================= */

.insight-card{

    background:#f9fafb;

    border-radius:24px;

    padding:22px;

}

.dark .insight-card{

    background:rgba(255,255,255,.04);

}

/* =========================
   TOM SELECT
========================= */

.ts-wrapper{

    width:100%;

}

.ts-wrapper.multi .ts-control{

    min-height:72px;

    padding:
        14px
        16px
        14px
        55px !important;

}

.ts-control{

    display:flex !important;

    align-items:center;

    flex-wrap:wrap;

    gap:10px;

    width:100%;

    border-radius:24px !important;

    background:#f8fafc !important;

    border:1px solid #e5e7eb !important;

    box-shadow:none !important;

    transition:all .25s ease;

}

.ts-control:hover{

    border-color:#c7d2fe !important;

}

.ts-control.focus{

    border-color:#6366f1 !important;

    box-shadow:
        0 0 0 5px rgba(99,102,241,.12) !important;

}

.dark .ts-control{

    background:rgba(255,255,255,.03) !important;

    border-color:rgba(255,255,255,.06) !important;

}

.dark .ts-control.focus{

    background:rgba(255,255,255,.06) !important;

}

.ts-control input{

    color:#111827 !important;

    font-size:15px !important;

    min-width:160px !important;

}

.dark .ts-control input{

    color:white !important;

}

/* TAG */

.ts-control .item{

    display:flex;

    align-items:center;

    gap:8px;

    background:
        linear-gradient(
            to right,
            #6366f1,
            #7c3aed
        ) !important;

    color:white !important;

    border:none !important;

    border-radius:999px !important;

    padding:
        10px
        14px !important;

    font-weight:700;

    font-size:14px;

}

/* REMOVE */

.ts-control .remove{

    border:none !important;

    margin-left:4px !important;

    color:white !important;

    opacity:.8;

}

.ts-control .remove:hover{

    opacity:1;

    background:none !important;

}

/* DROPDOWN */

.ts-dropdown{

    margin-top:10px;

    border:none !important;

    border-radius:24px !important;

    overflow:hidden;

    background:white !important;

    box-shadow:
        0 25px 60px rgba(0,0,0,.18) !important;

}

.dark .ts-dropdown{

    background:#0F172A !important;

}

.ts-dropdown-content{

    padding:10px;

}

.ts-dropdown .option{

    padding:14px 16px !important;

    border-radius:16px;

    transition:all .2s ease;

    cursor:pointer;

    margin-bottom:6px;

}

.ts-dropdown .option:hover{

    background:#eef2ff !important;

}

.dark .ts-dropdown .option:hover{

    background:rgba(99,102,241,.12) !important;

}

.ts-dropdown .active{

    background:
        linear-gradient(
            to right,
            #6366f1,
            #7c3aed
        ) !important;

    color:white !important;

}

.ts-dropdown .no-results{

    padding:18px;

    color:#9ca3af;

}

</style>

@endsection