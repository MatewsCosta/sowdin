@extends('layouts.app')

@section('title', 'Novo Investimento')
@section('subtitle', 'Simule e acompanhe seus investimentos')

@section('content')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://unpkg.com/imask"></script>

<div class="space-y-8">

    <!-- HERO -->
    <div class="relative overflow-hidden
                rounded-[32px]
                bg-gradient-to-br
                from-indigo-600
                via-purple-700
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
                    justify-between gap-8">

            <!-- LEFT -->
            <div class="max-w-2xl">

                <div class="inline-flex items-center gap-2
                            bg-white/10
                            border border-white/10
                            px-4 py-2 rounded-full
                            text-white/90 text-sm">

                    📈 ContaZen Investments

                </div>

                <h1 class="mt-6
                           text-4xl md:text-6xl
                           font-black text-white leading-tight">

                    Invista com inteligência.

                </h1>

                <p class="mt-5 text-lg text-indigo-100 leading-relaxed">

                    Simule cenários, compare investimentos
                    e acompanhe sua evolução financeira
                    em tempo real.

                </p>

            </div>

            <!-- RIGHT -->
            <div class="grid grid-cols-2 gap-4 min-w-[320px]">

                <div class="bg-white/10
                            backdrop-blur-xl
                            border border-white/10
                            rounded-3xl p-5 text-white">

                    <div class="text-sm opacity-70">
                        CDI Médio
                    </div>

                    <div class="text-3xl font-bold mt-3">
                        1%
                    </div>

                </div>

                <div class="bg-white/10
                            backdrop-blur-xl
                            border border-white/10
                            rounded-3xl p-5 text-white">

                    <div class="text-sm opacity-70">
                        IPCA
                    </div>

                    <div class="text-3xl font-bold mt-3">
                        0.8%
                    </div>

                </div>

                <div class="bg-white/10
                            backdrop-blur-xl
                            border border-white/10
                            rounded-3xl p-5 text-white">

                    <div class="text-sm opacity-70">
                        Cenário
                    </div>

                    <div class="text-3xl font-bold mt-3">
                        🚀
                    </div>

                </div>

                <div class="bg-white/10
                            backdrop-blur-xl
                            border border-white/10
                            rounded-3xl p-5 text-white">

                    <div class="text-sm opacity-70">
                        Simulação
                    </div>

                    <div class="text-3xl font-bold mt-3">
                        IA
                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- GRID -->
    <div class="grid xl:grid-cols-3 gap-8">

        <!-- FORM -->
        <div class="xl:col-span-1">

            <form action="{{ route('app.investments.store') }}"
                  method="POST"

                  class="bg-white dark:bg-[#0F172A]
                         rounded-[32px]
                         p-6 md:p-8
                         shadow-2xl
                         border border-gray-100
                         dark:border-white/5
                         space-y-6">

                @csrf

                <!-- TITLE -->
                <div>

                    <h2 class="text-2xl font-black
                               text-gray-800 dark:text-white">

                        Novo investimento

                    </h2>

                    <p class="text-gray-500 mt-2">
                        Preencha os dados abaixo
                    </p>

                </div>

                <!-- NOME -->
                <div>

                    <label class="label">
                        Nome do investimento
                    </label>

                    <input type="text"
                           name="nome"
                           placeholder="Ex: Tesouro Selic"

                           class="input">

                </div>

                <!-- TIPO -->
                <div>

                    <label class="label">
                        Tipo
                    </label>

                    <select name="tipo"
                            class="input">

                        <option value="">Selecione</option>

                        <option value="tesouro_ipca">
                            Tesouro IPCA
                        </option>

                        <option value="tesouro_selic">
                            Tesouro Selic
                        </option>

                        <option value="acao">
                            Ações
                        </option>

                        <option value="cdi">
                            CDI
                        </option>

                    </select>

                </div>

                <!-- VALOR -->
                <div>

                    <label class="label">
                        Valor inicial
                    </label>

                    <input type="text"
                           id="valor_mask"
                           class="input"
                           placeholder="R$ 0,00">

                    <input type="hidden"
                           name="valor_inicial"
                           id="valor_real">

                </div>

                <!-- APORTE -->
                <div>

                    <label class="label">
                        Aporte mensal
                    </label>

                    <input type="text"
                           id="aporte_mask"
                           class="input"
                           placeholder="R$ 0,00">

                    <input type="hidden"
                           name="aporte"
                           id="aporte_real">

                </div>

                <!-- DATAS -->
                <div class="grid md:grid-cols-2 gap-4">

                    <div>

                        <label class="label">
                            Início
                        </label>

                        <input type="date"
                               name="data_inicio"
                               id="data_inicio"

                               value="{{ date('Y-m-d') }}"

                               class="input">

                    </div>

                    <div>

                        <label class="label">
                            Retirada
                        </label>

                        <input type="date"
                               name="data_retirada"
                               id="data_retirada"

                               class="input">

                    </div>

                </div>

                <!-- MESES -->
                <div>

                    <label class="label">
                        Tempo total
                    </label>

                    <input type="number"
                           id="meses"
                           readonly

                           class="input bg-gray-100 dark:bg-white/5"

                           placeholder="Meses">

                </div>

                <!-- TAXA -->
                <div>

                    <label class="label">
                        Taxa mensal (%)
                    </label>

                    <input type="number"
                           step="0.01"
                           name="taxa"
                           id="taxa"

                           placeholder="1.20"

                           class="input">

                </div>

                <!-- INDEXADOR -->
                <div>

                    <label class="label">
                        Indexador
                    </label>

                    <input type="text"
                           name="indexador"

                           placeholder="CDI, IPCA..."

                           class="input">

                </div>

                <!-- COR -->
                <div>

                    <label class="label">
                        Cor
                    </label>

                    <input type="color"
                           name="cor"

                           class="w-full h-14
                                  rounded-2xl
                                  border border-white/10
                                  bg-transparent">

                </div>

                <!-- ATIVO -->
                <label class="flex items-center gap-3
                              text-gray-700 dark:text-gray-300">

                    <input type="checkbox"
                           name="ativo"
                           value="1"
                           checked

                           class="w-5 h-5 rounded">

                    Investimento ativo

                </label>

                <!-- BUTTON -->
                <button

                    class="w-full
                           bg-gradient-to-r
                           from-indigo-600
                           to-purple-600
                           hover:opacity-90
                           transition-all
                           text-white
                           font-bold
                           py-4
                           rounded-2xl
                           shadow-xl">

                    🚀 Salvar investimento

                </button>

            </form>

        </div>

        <!-- CHART -->
        <div class="xl:col-span-2">

            <div class="bg-white dark:bg-[#0F172A]
                        rounded-[32px]
                        p-6 md:p-8
                        shadow-2xl
                        border border-gray-100
                        dark:border-white/5">

                <!-- TOP -->
                <div class="flex flex-col md:flex-row
                            justify-between gap-6 mb-10">

                    <div>

                        <h2 class="text-3xl font-black
                                   text-gray-800 dark:text-white">

                            Simulação inteligente

                        </h2>

                        <p class="text-gray-500 mt-2">
                            Compare cenários de investimento
                        </p>

                    </div>

                    <!-- KPIs -->
                    <div class="grid grid-cols-2 gap-4">

                        <div class="bg-indigo-50 dark:bg-indigo-500/10
                                    rounded-2xl p-4">

                            <div class="text-sm text-gray-500">
                                Rentabilidade
                            </div>

                            <div class="text-2xl font-black text-indigo-600 mt-2">
                                +18%
                            </div>

                        </div>

                        <div class="bg-green-50 dark:bg-green-500/10
                                    rounded-2xl p-4">

                            <div class="text-sm text-gray-500">
                                Cenário
                            </div>

                            <div class="text-2xl font-black text-green-500 mt-2">
                                🚀
                            </div>

                        </div>

                    </div>

                </div>

                <!-- CHART -->
                <div class="h-[520px]">

                    <canvas id="grafico"></canvas>

                </div>

            </div>

        </div>

    </div>

</div>

<style>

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
    padding:16px;
    border-radius:20px;

    background:#f9fafb;

    border:1px solid #e5e7eb;

    transition:all .2s ease;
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

</style>

<script>

document.addEventListener("DOMContentLoaded", () => {

    // =========================
    // 💰 MÁSCARAS
    // =========================

    function criarMascara(inputId, hiddenId) {

        const input = document.getElementById(inputId);

        const hidden = document.getElementById(hiddenId);

        if (!input || !hidden) return;

        const mask = IMask(input, {

            mask: Number,

            scale: 2,

            signed: false,

            thousandsSeparator: '.',

            padFractionalZeros: true,

            normalizeZeros: true,

            radix: ',',

            mapToRadix: ['.']

        });

        mask.on('accept', () => {

            hidden.value = mask.typedValue ?? 0;

            calcular();

        });

    }

    criarMascara('valor_mask', 'valor_real');

    criarMascara('aporte_mask', 'aporte_real');

    // =========================
    // 📌 ELEMENTOS
    // =========================

    const valor = document.getElementById('valor_real');

    const aporte = document.getElementById('aporte_real');

    const taxa = document.getElementById('taxa');

    const meses = document.getElementById('meses');

    const dataInicio = document.getElementById('data_inicio');

    const dataRetirada = document.getElementById('data_retirada');

    // =========================
    // 📊 CHART
    // =========================

    const chart = new Chart(document.getElementById('grafico'), {

        type: 'line',

        data: {

            labels: [],

            datasets: []

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            interaction: {

                mode: 'index',

                intersect: false

            },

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

                        color: 'rgba(255,255,255,.04)'

                    }

                }

            }

        }

    });

    // =========================
    // 📅 MESES
    // =========================

    function calcularMeses() {

        if (!dataInicio.value || !dataRetirada.value) return;

        const inicio = new Date(dataInicio.value);

        const fim = new Date(dataRetirada.value);

        let anos = fim.getFullYear() - inicio.getFullYear();

        let mesesCalc = fim.getMonth() - inicio.getMonth();

        let total = (anos * 12) + mesesCalc;

        if (fim.getDate() < inicio.getDate()) total--;

        meses.value = total > 0 ? total : 0;

    }

    // =========================
    // 📈 SIMULAÇÃO
    // =========================

    function calcular() {

        let v = parseFloat(valor.value) || 0;

        let a = parseFloat(aporte.value) || 0;

        let t = (parseFloat(taxa.value) || 0) / 100;

        let m = parseInt(meses.value) || 0;

        let dadosUser = [];

        let dadosCDI = [];

        let dadosIPCA = [];

        let dadosTop = [];

        let totalUser = v;

        let totalCDI = v;

        let totalIPCA = v;

        let totalTop = v;

        for (let i = 1; i <= m; i++) {

            totalUser = (totalUser + a) * (1 + t);

            totalCDI = (totalCDI + a) * (1 + 0.01);

            totalIPCA = (totalIPCA + a) * (1 + 0.008);

            totalTop = (totalTop + a) * (1 + 0.015);

            dadosUser.push(totalUser);

            dadosCDI.push(totalCDI);

            dadosIPCA.push(totalIPCA);

            dadosTop.push(totalTop);

        }

        chart.data.labels =
            dadosUser.map((_, i) => i + 1);

        chart.data.datasets = [

            {
                label: 'Seu investimento',

                data: dadosUser,

                borderColor: '#22c55e',

                tension: 0.45,

                borderWidth: 3,

                pointRadius: 0
            },

            {
                label: 'CDI',

                data: dadosCDI,

                borderColor: '#3b82f6',

                tension: 0.45,

                borderWidth: 3,

                pointRadius: 0
            },

            {
                label: 'IPCA',

                data: dadosIPCA,

                borderColor: '#f59e0b',

                tension: 0.45,

                borderWidth: 3,

                pointRadius: 0
            },

            {
                label: 'Cenário otimista',

                data: dadosTop,

                borderColor: '#8b5cf6',

                tension: 0.45,

                borderWidth: 3,

                pointRadius: 0
            }

        ];

        chart.update();

    }

    // =========================
    // 🎯 EVENTOS
    // =========================

    taxa.addEventListener('input', calcular);

    [dataInicio, dataRetirada].forEach(el => {

        el.addEventListener('change', () => {

            calcularMeses();

            calcular();

        });

    });

});

</script>

@endsection