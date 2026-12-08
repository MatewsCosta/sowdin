@extends('layouts.app')

@section('content')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-6 p-6">

    <!-- FORM -->
    <form action="{{ route('app.investments.update', $investment->id) }}" method="POST"
        class="card space-y-5">

        @csrf
        @method('PUT')

        <h2 class="text-xl font-bold text-gray-800">
            ✏️ Editar Investimento
        </h2>

        <!-- NOME -->
        <input type="text" name="nome"
            value="{{ $investment->nome }}"
            class="input">

        <!-- TIPO -->
        <select name="tipo" class="input">
            <option value="tesouro_selic" {{ $investment->tipo == 'tesouro_selic' ? 'selected' : '' }}>Tesouro Selic</option>
            <option value="tesouro_ipca" {{ $investment->tipo == 'tesouro_ipca' ? 'selected' : '' }}>Tesouro IPCA</option>
            <option value="acao" {{ $investment->tipo == 'acao' ? 'selected' : '' }}>Ações</option>
            <option value="cdi" {{ $investment->tipo == 'cdi' ? 'selected' : '' }}>CDI</option>
        </select>

        <!-- VALOR -->
        <div>
            <label class="label">Valor inicial</label>
            <input type="text" id="valor_mask"
                value="R$ {{ number_format($investment->valor_inicial, 2, ',', '.') }}"
                class="input">
            <input type="hidden" name="valor_inicial" id="valor_real"
                value="{{ $investment->valor_inicial }}">
        </div>

        <!-- APORTE -->
        <div>
            <label class="label">Aporte mensal</label>
            <input type="text" id="aporte_mask"
                placeholder="R$ 0,00"
                class="input">
            <input type="hidden" name="aporte" id="aporte_real">
        </div>

        <!-- TAXA -->
        <input type="number" name="taxa"
            value="{{ $investment->taxa }}"
            class="input">

        <!-- MESES -->
        <input type="number" id="meses"
            placeholder="Meses"
            class="input">

        <!-- DATA -->
        <input type="date" name="data_inicio"
            value="{{ $investment->data_inicio }}"
            class="input">

        <!-- INDEXADOR -->
        <input type="text" name="indexador"
            value="{{ $investment->indexador }}"
            class="input">

        <!-- COR -->
        <input type="color" name="cor"
            value="{{ $investment->cor }}"
            class="w-full h-12 rounded-xl border">

        <!-- ATIVO -->
        <label class="flex items-center gap-2 text-gray-700">
            <input type="checkbox" name="ativo" value="1"
                {{ $investment->ativo ? 'checked' : '' }}>
            Ativo
        </label>

        <!-- BOTÃO -->
        <button class="btn-primary">
            💾 Atualizar
        </button>

    </form>

    <!-- SIMULAÇÃO -->
    <div class="card space-y-6">

        <h2 class="text-lg font-bold text-gray-800">
            📊 Simulação
        </h2>

        <div class="grid grid-cols-2 gap-4">

            <div class="kpi green">
                💰 Total
                <p id="total">R$ 0,00</p>
            </div>

            <div class="kpi blue">
                📈 Rendimento
                <p id="rendimento">R$ 0,00</p>
            </div>

        </div>

        <input type="number" id="meta"
            placeholder="Meta"
            class="input">

        <div class="w-full bg-gray-200 h-3 rounded-full">
            <div id="barraMeta"
                class="bg-green-500 h-3 rounded-full transition-all"
                style="width:0%">
            </div>
        </div>

        <canvas id="grafico"></canvas>

    </div>

</div>

<!-- 🎨 ESTILO -->
<style>
.card {
    padding:20px;
    border-radius:18px;
    background:white;
    border:1px solid #e5e7eb;
}

.dark .card {
    background:#1f2937;
    border:1px solid #374151;
}

.input {
    width:100%;
    padding:12px;
    border-radius:12px;
    border:1px solid #e5e7eb;
}

.dark .input {
    background:#374151;
    color:white;
}

.label {
    font-size:12px;
    color:#6b7280;
}

.btn-primary {
    width:100%;
    padding:12px;
    border-radius:12px;
    background:#4f46e5;
    color:white;
}

.kpi {
    padding:12px;
    border-radius:12px;
    background:rgba(255,255,255,0.05);
}

.green { color:#22c55e }
.blue { color:#3b82f6 }
</style>

<!-- 🚀 SCRIPT -->
<script>
document.addEventListener("DOMContentLoaded", () => {

    function moeda(input, hidden) {
        input.addEventListener('input', e => {
            let v = e.target.value.replace(/\D/g, '');
            v = (v / 100).toFixed(2).replace('.', ',');
            v = v.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            e.target.value = 'R$ ' + v;
            hidden.value = v.replace(',', '.');
        });
    }

    moeda(
        document.getElementById('valor_mask'),
        document.getElementById('valor_real')
    );

    moeda(
        document.getElementById('aporte_mask'),
        document.getElementById('aporte_real')
    );

    const valor = document.getElementById('valor_real');
    const aporte = document.getElementById('aporte_real');
    const taxa = document.querySelector('[name="taxa"]');
    const meses = document.getElementById('meses');

    const totalEl = document.getElementById('total');
    const rendimentoEl = document.getElementById('rendimento');

    function calc() {
        let v = parseFloat(valor.value) || 0;
        let a = parseFloat(aporte.value) || 0;
        let t = (parseFloat(taxa.value) || 0) / 100;
        let m = parseInt(meses.value) || 0;

        let total = v;
        for (let i = 1; i <= m; i++) {
            total = (total + a) * (1 + t);
        }

        totalEl.innerText = 'R$ ' + total.toFixed(2);
        rendimentoEl.innerText = 'R$ ' + (total - (v + a*m)).toFixed(2);
    }

    [valor, aporte, taxa, meses].forEach(el => {
        el.addEventListener('input', calc);
    });

});
</script>

@endsection