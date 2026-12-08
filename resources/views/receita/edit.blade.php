@extends('layouts.app')

@section('content')

<!-- 🌙 DARK MODE -->
<script>
if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
    document.documentElement.classList.add('dark');
}
</script>

<!-- 🎨 TOM SELECT -->
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>

<div x-data="editReceita()"
     x-init="init()"

     class="min-h-screen

            bg-gradient-to-br
            from-gray-100
            via-gray-50
            to-gray-200

            dark:from-[#020617]
            dark:via-[#0F172A]
            dark:to-[#111827]

            p-4 md:p-8">

    <div class="max-w-7xl mx-auto">

        <!-- HERO -->
        <div class="relative overflow-hidden

                    rounded-[40px]

                    bg-gradient-to-br
                    from-emerald-500
                    via-green-600
                    to-emerald-900

                    p-8 md:p-12

                    shadow-2xl

                    mb-8">

            <!-- GLOW -->
            <div class="absolute top-0 right-0
                        w-[400px] h-[400px]
                        bg-white/10
                        blur-3xl
                        rounded-full">
            </div>

            <div class="relative z-10
                        flex flex-col xl:flex-row
                        justify-between gap-10">

                <!-- LEFT -->
                <div class="max-w-3xl">

                    <div class="inline-flex items-center gap-2

                                bg-white/10
                                border border-white/10

                                px-4 py-2

                                rounded-full

                                text-white/90
                                text-sm

                                backdrop-blur-xl">

                        ✏️ ContaZen Receitas

                    </div>

                    <h1 class="mt-6
                               text-4xl md:text-5xl
                               2xl:text-6xl

                               leading-[0.95]
                               tracking-tight

                               font-black
                               text-white">

                        Atualize sua
                        receita financeira.

                    </h1>

                    <p class="mt-6
                              text-lg md:text-xl

                              text-green-100

                              leading-relaxed

                              max-w-2xl">

                        Edite informações financeiras,
                        mantenha organização patrimonial
                        e acompanhe seu crescimento.

                    </p>

                    <!-- CHIPS -->
                    <div class="flex flex-wrap gap-3 mt-8">

                        <div class="hero-chip">
                            ⚡ Tempo real
                        </div>

                        <div class="hero-chip">
                            📈 Organização financeira
                        </div>

                        <div class="hero-chip">
                            🤖 IA inteligente
                        </div>

                    </div>

                </div>

                <!-- KPIs -->
                <div class="grid
                            grid-cols-2
                            gap-5

                            min-w-[320px]
                            max-w-[420px]">

                    <!-- KPI -->
                    <div class="glass-card">

                        <div class="text-sm opacity-70">
                            Receita
                        </div>

                        <div class="text-3xl font-black mt-4">

                            R$
                            {{ number_format($receitas->valor,0,',','.') }}

                        </div>

                        <div class="text-xs opacity-60 mt-2">
                            Valor atual
                        </div>

                    </div>

                    <!-- KPI -->
                    <div class="glass-card">

                        <div class="text-sm opacity-70">
                            Status
                        </div>

                        <div class="text-3xl font-black mt-4">

                            {{ $receitas->status == 'recebido' ? '🟢' : '🟡' }}

                        </div>

                        <div class="text-xs opacity-60 mt-2">

                            {{ ucfirst($receitas->status) }}

                        </div>

                    </div>

                    <!-- KPI -->
                    <div class="glass-card">

                        <div class="text-sm opacity-70">
                            Categoria
                        </div>

                        <div class="text-xl font-black mt-4">

                            {{ $receitas->category->name ?? '---' }}

                        </div>

                        <div class="text-xs opacity-60 mt-2">
                            Organização
                        </div>

                    </div>

                    <!-- KPI -->
                    <div class="glass-card">

                        <div class="text-sm opacity-70">
                            IA
                        </div>

                        <div class="text-3xl font-black mt-4">
                            🤖
                        </div>

                        <div class="text-xs opacity-60 mt-2">
                            Insights
                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- GRID -->
        <div class="grid
                    xl:grid-cols-[500px_1fr]
                    gap-8">

            <!-- FORM -->
            <div>

                <div class="card-premium p-7 md:p-8">

                    <!-- HEADER -->
                    <div class="flex items-center justify-between mb-8">

                        <div>

                            <h2 class="text-3xl font-black
                                       text-gray-800 dark:text-white">

                                Editar receita

                            </h2>

                            <p class="text-gray-500 mt-2">

                                Atualize os dados financeiros

                            </p>

                        </div>

                        <a href="{{ route('app.receitas.index') }}"

                           class="text-sm
                                  text-gray-500

                                  hover:text-gray-800

                                  dark:hover:text-white">

                            ← Voltar

                        </a>

                    </div>

                    <!-- FORM -->
                    <form action="{{ route('app.receitas.update', $receitas->id) }}"
                          method="POST"

                          class="space-y-6">

                        @csrf
                        @method('PUT')

                        <!-- DESCRIÇÃO -->
                        <div>

                            <label class="label">
                                Descrição
                            </label>

                            <input type="text"

                                   name="descricao"

                                   x-model="form.descricao"

                                   value="{{ old('descricao', $receitas->descricao) }}"

                                   class="input">

                        </div>

                        <!-- VALOR -->
                        <div>

                            <label class="label">
                                Valor
                            </label>

                            <input type="number"

                                   step="0.01"

                                   name="valor"

                                   x-model="form.valor"

                                   value="{{ old('valor', $receitas->valor) }}"

                                   class="input text-2xl font-black">

                        </div>

                        <!-- DATA -->
                        <div>

                            <label class="label">
                                Data
                            </label>

                            <input type="date"

                                   name="data"

                                   x-model="form.data"

                                   value="{{ old('data', \Carbon\Carbon::parse($receitas->data)->format('Y-m-d')) }}"

                                   class="input">

                        </div>

                        <!-- CATEGORIA -->
                        <div>

                            <label class="label">
                                Categoria
                            </label>

                            <select id="category"
                                    name="category_id">

                                @foreach($categories as $category)

                                    <option value="{{ $category->id }}"
                                        {{ $receitas->category_id == $category->id ? 'selected' : '' }}>

                                        {{ $category->name }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                        <!-- STATUS -->
                        <div>

                            <label class="label">
                                Status
                            </label>

                            <div class="grid grid-cols-2 gap-4">

                                <!-- RECEBIDO -->
                                <label class="status-card green">

                                    <input type="radio"
                                           name="status"
                                           value="recebido"

                                           class="hidden peer"

                                           {{ old('status', $receitas->status) == 'recebido' ? 'checked' : '' }}>

                                    <div class="status-content">

                                        <div class="text-3xl">
                                            🟢
                                        </div>

                                        <div class="mt-3 font-bold">
                                            Recebido
                                        </div>

                                    </div>

                                </label>

                                <!-- PENDENTE -->
                                <label class="status-card yellow">

                                    <input type="radio"
                                           name="status"
                                           value="pendente"

                                           class="hidden peer"

                                           {{ old('status', $receitas->status) == 'pendente' ? 'checked' : '' }}>

                                    <div class="status-content">

                                        <div class="text-3xl">
                                            🟡
                                        </div>

                                        <div class="mt-3 font-bold">
                                            Pendente
                                        </div>

                                    </div>

                                </label>

                            </div>

                        </div>

                        <!-- RECORRÊNCIA -->
                        <div class="premium-switch">

                            <div>

                                <h3 class="font-bold
                                           text-gray-800
                                           dark:text-white">

                                    Receita recorrente

                                </h3>

                                <p class="text-sm text-gray-500 mt-1">

                                    Receita fixa automática

                                </p>

                            </div>

                            <label class="switch">

                                <input type="checkbox"
                                       name="recorrencia"
                                       value="1"

                                       {{ $receitas->recorrencia ? 'checked' : '' }}>

                                <span class="slider"></span>

                            </label>

                        </div>

                        <!-- BUTTONS -->
                        <div class="grid grid-cols-2 gap-4 pt-6">

                            <a href="{{ route('app.receitas.index') }}"
                               class="secondary-btn">

                                Cancelar

                            </a>

                            <button type="submit"
                                    class="primary-btn">

                                💾 Atualizar

                            </button>

                        </div>

                    </form>

                </div>

            </div>

            <!-- PREVIEW -->
            <div class="space-y-8">

                <!-- CARD -->
                <div class="relative overflow-hidden

                            rounded-[36px]

                            bg-gradient-to-br
                            from-emerald-500
                            via-green-600
                            to-emerald-900

                            p-8 md:p-10

                            text-white

                            shadow-2xl">

                    <!-- GLOW -->
                    <div class="absolute top-0 right-0
                                w-[300px] h-[300px]
                                bg-white/10
                                blur-3xl
                                rounded-full">
                    </div>

                    <div class="relative z-10">

                        <div class="flex items-center justify-between">

                            <div>

                                <div class="text-sm opacity-80">
                                    Preview
                                </div>

                                <h2 class="text-3xl font-black mt-3">

                                    <span x-text="form.descricao"></span>

                                </h2>

                            </div>

                            <div class="w-20 h-20

                                        rounded-3xl

                                        bg-white/10

                                        flex items-center
                                        justify-center

                                        text-4xl">

                                💰

                            </div>

                        </div>

                        <!-- VALUE -->
                        <div class="mt-12">

                            <div class="text-sm opacity-70">
                                Valor da receita
                            </div>

                            <div class="text-5xl md:text-6xl
                                        font-black mt-4">

                                R$
                                <span x-text="form.valor"></span>

                            </div>

                        </div>

                        <!-- DATE -->
                        <div class="mt-10 flex justify-between">

                            <div>

                                <div class="text-sm opacity-70">
                                    Data
                                </div>

                                <div class="font-bold mt-2">

                                    <span x-text="formatDate(form.data)"></span>

                                </div>

                            </div>

                            <div>

                                <div class="text-sm opacity-70">
                                    Status
                                </div>

                                <div class="font-bold mt-2">

                                    {{ ucfirst($receitas->status) }}

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- IA -->
                <div class="card-premium p-8">

                    <div class="flex items-center gap-4">

                        <div class="w-16 h-16
                                    rounded-3xl

                                    bg-green-500/10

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
                                📈 Organização financeira
                            </div>

                            <p class="text-sm text-gray-500 mt-2">

                                Receitas categorizadas ajudam
                                a melhorar previsões financeiras.

                            </p>

                        </div>

                        <div class="insight-card">

                            <div class="font-bold">
                                🚀 Fluxo saudável
                            </div>

                            <p class="text-sm text-gray-500 mt-2">

                                Continue registrando entradas
                                para melhorar sua análise patrimonial.

                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- JS -->
<script>

function editReceita() {

    return {

        form: {

            descricao: @json($receitas->descricao),

            valor: @json($receitas->valor),

            data: @json(\Carbon\Carbon::parse($receitas->data)->format('Y-m-d'))

        },

        init() {

            new TomSelect('#category', {

                create: false,

                sortField: {
                    field: "text",
                    direction: "asc"
                }

            });

        },

        formatDate(date) {

            if (!date) return '---';

            return new Date(date)
                .toLocaleDateString('pt-BR');

        }

    }

}
</script>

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

    border-color:#10b981;

    box-shadow:0 0 0 4px rgba(16,185,129,.1);

}

.dark .input{

    background:rgba(255,255,255,.04);

    border-color:rgba(255,255,255,.05);

    color:white;

}

.primary-btn{

    display:flex;

    align-items:center;

    justify-content:center;

    gap:10px;

    padding:18px;

    border-radius:22px;

    font-weight:700;

    color:white;

    background:linear-gradient(
        to right,
        #10b981,
        #059669
    );

    transition:all .2s ease;

}

.primary-btn:hover{

    transform:translateY(-2px);

}

.secondary-btn{

    display:flex;

    align-items:center;

    justify-content:center;

    padding:18px;

    border-radius:22px;

    background:#f3f4f6;

    color:#374151;

    font-weight:700;

}

.dark .secondary-btn{

    background:rgba(255,255,255,.05);

    color:white;

}

.insight-card{

    background:#f9fafb;

    border-radius:24px;

    padding:22px;

}

.dark .insight-card{

    background:rgba(255,255,255,.04);

}

.premium-switch{

    display:flex;

    justify-content:space-between;

    align-items:center;

    padding:20px;

    border-radius:24px;

    background:#f9fafb;

}

.dark .premium-switch{

    background:rgba(255,255,255,.04);

}

.switch{

    position:relative;

    display:inline-block;

    width:60px;

    height:34px;

}

.switch input{

    opacity:0;

    width:0;

    height:0;

}

.slider{

    position:absolute;

    cursor:pointer;

    inset:0;

    background:#d1d5db;

    transition:.4s;

    border-radius:999px;

}

.slider:before{

    position:absolute;

    content:"";

    height:26px;

    width:26px;

    left:4px;

    bottom:4px;

    background:white;

    transition:.4s;

    border-radius:50%;

}

input:checked + .slider{

    background:#10b981;

}

input:checked + .slider:before{

    transform:translateX(26px);

}

.status-card{

    cursor:pointer;

}

.status-content{

    padding:24px;

    border-radius:24px;

    text-align:center;

    border:2px solid #e5e7eb;

    transition:all .2s ease;

}

.green input:checked + .status-content{

    background:rgba(16,185,129,.08);

    border-color:#10b981;

}

.yellow input:checked + .status-content{

    background:rgba(245,158,11,.08);

    border-color:#f59e0b;

}

.ts-control{

    border-radius:22px !important;

    padding:18px !important;

    border:1px solid #e5e7eb !important;

}

.dark .ts-control{

    background:rgba(255,255,255,.04) !important;

    border-color:rgba(255,255,255,.05) !important;

    color:white !important;

}

</style>

@endsection