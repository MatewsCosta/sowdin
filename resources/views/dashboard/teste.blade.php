@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Visão financeira inteligente do seu negócio')

@section('content')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="space-y-8">

    <!-- 🔥 HERO -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-indigo-600 via-purple-600 to-indigo-800 p-8 text-white shadow-2xl">

        <div class="absolute inset-0 opacity-10">
            <div class="absolute -top-10 -right-10 w-72 h-72 bg-white rounded-full"></div>
            <div class="absolute bottom-0 left-0 w-56 h-56 bg-white rounded-full"></div>
        </div>

        <div class="relative z-10 flex flex-col md:flex-row justify-between gap-6">

            <div>
                <h1 class="text-4xl font-bold">
                    👋 Olá, {{ auth()->user()->name }}
                </h1>

                <p class="mt-2 text-indigo-100 text-lg">
                    Bem-vindo ao ContaZen
                </p>

                <div class="mt-6">
                    <div class="text-sm opacity-80">
                        Saldo Atual
                    </div>

                    <div class="text-5xl font-bold mt-2">
                        R$ {{ number_format($saldo, 2, ',', '.') }}
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">

                <div class="bg-white/10 backdrop-blur-lg p-5 rounded-2xl">
                    <div class="text-sm opacity-70">
                        Receitas
                    </div>

                    <div class="text-2xl font-bold mt-2">
                        R$ {{ number_format($receitasTotal, 2, ',', '.') }}
                    </div>
                </div>

                <div class="bg-white/10 backdrop-blur-lg p-5 rounded-2xl">
                    <div class="text-sm opacity-70">
                        Despesas
                    </div>

                    <div class="text-2xl font-bold mt-2">
                        R$ {{ number_format($despesasTotal, 2, ',', '.') }}
                    </div>
                </div>

                <div class="bg-white/10 backdrop-blur-lg p-5 rounded-2xl">
                    <div class="text-sm opacity-70">
                        Receitas do Mês
                    </div>

                    <div class="text-2xl font-bold mt-2">
                        R$ {{ number_format($mesAtualReceita, 2, ',', '.') }}
                    </div>
                </div>

                <div class="bg-white/10 backdrop-blur-lg p-5 rounded-2xl">
                    <div class="text-sm opacity-70">
                        Despesas do Mês
                    </div>

                    <div class="text-2xl font-bold mt-2">
                        R$ {{ number_format($mesAtualDespesa, 2, ',', '.') }}
                    </div>
                </div>

            </div>

        </div>

    </div>

    <!-- 🚨 ALERTA -->
    @if($alerta)
    <div class="bg-red-500 text-white p-5 rounded-2xl shadow-lg">
        {{ $alerta }}
    </div>
    @endif

    <!-- 📊 KPIs -->
    <div class="grid md:grid-cols-4 gap-6">

        <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow">
            <div class="text-gray-500 dark:text-gray-400 text-sm">
                Saldo do Mês
            </div>

            <div class="text-3xl font-bold text-green-500 mt-2">
                R$ {{ number_format($saldoMes, 2, ',', '.') }}
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow">
            <div class="text-gray-500 dark:text-gray-400 text-sm">
                Gastos Recorrentes
            </div>

            <div class="text-3xl font-bold text-red-500 mt-2">
                R$ {{ number_format($despesasRecorrentes, 2, ',', '.') }}
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow">
            <div class="text-gray-500 dark:text-gray-400 text-sm">
                Gasto Médio Diário
            </div>

            <div class="text-3xl font-bold text-orange-500 mt-2">
                R$ {{ number_format($gastoMedio, 2, ',', '.') }}
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow">
            <div class="text-gray-500 dark:text-gray-400 text-sm">
                Previsão do Mês
            </div>

            <div class="text-3xl font-bold text-blue-500 mt-2">
                R$ {{ number_format($previsao, 2, ',', '.') }}
            </div>
        </div>

    </div>

    <!-- 📈 GRÁFICOS -->
    <div class="grid lg:grid-cols-2 gap-6">

        <!-- EVOLUÇÃO -->
        <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow">

            <div class="flex justify-between items-center mb-6">
                <h2 class="text-lg font-bold dark:text-white">
                    Evolução Financeira
                </h2>
            </div>

            <canvas id="financeChart" height="120"></canvas>

        </div>

        <!-- CATEGORIAS -->
        <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow">

            <div class="flex justify-between items-center mb-6">
                <h2 class="text-lg font-bold dark:text-white">
                    Gastos por Categoria
                </h2>
            </div>

            <canvas id="categoriaChart" height="120"></canvas>

        </div>

    </div>

    <!-- 🔥 TOP GASTOS -->
    <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow">

        <div class="flex justify-between items-center mb-6">

            <h2 class="text-lg font-bold dark:text-white">
                🔥 Maiores Despesas
            </h2>

        </div>

        <div class="space-y-4">

            @foreach($topDespesas as $despesa)

            <div class="flex justify-between items-center border-b dark:border-gray-700 pb-3">

                <div>
                    <div class="font-semibold dark:text-white">
                        {{ $despesa->descricao }}
                    </div>

                    <div class="text-sm text-gray-500">
                        {{ \Carbon\Carbon::parse($despesa->data)->format('d/m/Y') }}
                    </div>
                </div>

                <div class="text-red-500 font-bold text-lg">
                    R$ {{ number_format($despesa->valor, 2, ',', '.') }}
                </div>

            </div>

            @endforeach

        </div>

    </div>

</div>

<!-- 📊 CHART -->
<script>

const financeChart = new Chart(
    document.getElementById('financeChart'),
    {
        type: 'line',
        data: {
            labels: @json($labels),
            datasets: [
                {
                    label: 'Receitas',
                    data: @json($receitasData),
                    tension: 0.4
                },
                {
                    label: 'Despesas',
                    data: @json($despesasData),
                    tension: 0.4
                },
                {
                    label: 'Saldo',
                    data: @json($saldoData),
                    tension: 0.4
                }
            ]
        }
    }
);

const categoriaChart = new Chart(
    document.getElementById('categoriaChart'),
    {
        type: 'doughnut',
        data: {
            labels: @json($categoriasLabels),
            datasets: [{
                data: @json($categoriasValores)
            }]
        }
    }
);

</script>

@endsection