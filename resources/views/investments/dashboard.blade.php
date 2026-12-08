@extends('layouts.app')

@section('content')


<script src="https://unpkg.com/lightweight-charts/dist/lightweight-charts.standalone.production.js"></script>

<div class="max-w-7xl mx-auto p-6 space-y-8">

    <!-- HEADER -->
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold text-white tracking-wide">
            🚀 Conta Zen • Trading Dashboard
        </h1>
        <span class="text-gray-400 text-sm">
            {{ now()->format('d/m/Y H:i') }}
        </span>
    </div>

    <!-- KPIs -->
    <div class="grid md:grid-cols-3 gap-6">

        <div class="card glow-green">
            <p>Total Investido</p>
            <h2 class="text-green-400">R$ {{ number_format($totalInvestido, 2, ',', '.') }}</h2>
        </div>

        <div class="card glow-blue">
            <p>Valor Atual</p>
            <h2 class="text-blue-400">R$ {{ number_format($valorAtual, 2, ',', '.') }}</h2>
        </div>

        <div class="card glow-purple">
            <p>Lucro</p>
            <h2 class="{{ $lucro >= 0 ? 'text-green-400' : 'text-red-400' }}">
                R$ {{ number_format($lucro, 2, ',', '.') }}
            </h2>
        </div>

    </div>

    <!-- 📊 GRÁFICO -->
    <div class="card">

        <div class="flex justify-between mb-3">
            <h2 class="text-white font-semibold">📈 Evolução dos Investimentos</h2>
            <button onclick="chart.timeScale().fitContent()"
                class="bg-gray-700 px-3 py-1 rounded text-xs text-white">
                Reset
            </button>
        </div>

        <div id="tradingChart" style="height:420px;"></div>

    </div>

    <!-- 🏆 RANKING -->
    <div class="card">
        <h2 class="text-white mb-4">🏆 Performance</h2>

        @forelse($ranking as $inv)
        <div class="flex justify-between py-2 border-b border-gray-800">

            <span class="text-white">{{ $inv['name'] }}</span>

            <div class="text-right">
                <div class="{{ $inv['retorno'] >= 0 ? 'text-green-400' : 'text-red-400' }}">
                    R$ {{ number_format($inv['retorno'], 2, ',', '.') }}
                </div>

                <div class="text-xs text-gray-400">
                    {{ number_format($inv['percent'], 2) }}%
                </div>
            </div>

        </div>
        @empty
        <p class="text-gray-500">Sem dados ainda</p>
        @endforelse

    </div>

</div>

<style>
body {
    background: radial-gradient(circle at top, #020617, #000);
}

.card {
    padding: 20px;
    border-radius: 20px;
    background: rgba(228, 216, 216, 0.02);
    border: 1px solid rgba(255,255,255,0.05);
    backdrop-filter: blur(15px);
    transition: .3s;
}

.card:hover {
    transform: translateY(-3px);
}

.glow-green { box-shadow: 0 0 25px rgba(34,197,94,0.25); }
.glow-blue { box-shadow: 0 0 25px rgba(59,130,246,0.25); }
.glow-purple { box-shadow: 0 0 25px rgba(139,92,246,0.25); }
</style>


<script>

document.addEventListener("DOMContentLoaded", () => {

    const container = document.getElementById('tradingChart');

    if (!container) {
        console.error('Container não encontrado');
        return;
    }

    window.chart = LightweightCharts.createChart(container, {
        width: container.clientWidth,
        height: 420,
        layout: {
            background: { color: '#020617' },
            textColor: '#e5e7eb',
        },
        grid: {
            vertLines: { color: 'rgba(255,255,255,0.05)' },
            horzLines: { color: 'rgba(255,255,255,0.05)' },
        }
    });

    // ✅ NOVA API (CORRETO)
    const candleSeries = chart.addSeries(
        LightweightCharts.CandlestickSeries,
        {
            upColor: '#22c55e',
            downColor: '#ef4444',
            borderVisible: false,
            wickUpColor: '#22c55e',
            wickDownColor: '#ef4444',
        }
    );

    let baseData = @json($valores ?? []);

    // 🔥 fallback
    if (!baseData || baseData.length === 0) {
        baseData = [1000, 1200, 1500, 1400, 1800];
    }

    const candles = baseData.map((v, i) => ({
        time: `2024-01-${String(i + 1).padStart(2, '0')}`, // 🔥 formato seguro
        open: v * 0.97,
        high: v * 1.05,
        low: v * 0.95,
        close: v
    }));

    candleSeries.setData(candles);

    // 📈 LINHAS (VERSÃO NOVA)
    const datasets = @json($datasets ?? []);

    datasets.forEach(ds => {

        if (!ds.data || ds.data.length === 0) return;

        const line = chart.addSeries(
            LightweightCharts.LineSeries,
            {
                color: ds.borderColor || '#22c55e',
                lineWidth: 2,
            }
        );

        const data = ds.data.map((v, i) => ({
            time: `2024-01-${String(i + 1).padStart(2, '0')}`,
            value: v
        }));

        line.setData(data);
    });

    chart.timeScale().fitContent();

    window.addEventListener('resize', () => {
        chart.applyOptions({
            width: container.clientWidth
        });
    });

});
</script>

@endsection