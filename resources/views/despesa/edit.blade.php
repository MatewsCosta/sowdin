@extends('layouts.app')

@section('content')

<!-- 🌙 DARK MODE AUTO -->
<script>
    if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
        document.documentElement.classList.add('dark');
    }
</script>

<!-- Tom Select -->
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>


<div class="max-w-4xl mx-auto">

    <!-- HEADER -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            ✏️ Editar Despesa
        </h1>
        <p class="text-gray-500">
            Atualize os dados da sua despesa
        </p>
    </div>

    <!-- CARD -->
    <div class="bg-white rounded-2xl shadow-lg p-6">

        <form action="{{ route('app.despesas.update', $despesa->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- GRID -->
            <div class="grid md:grid-cols-2 gap-6">

                <!-- DESCRIÇÃO -->
                <div class="md:col-span-2">
                    <label class="text-sm font-semibold text-gray-700">
                        Descrição
                    </label>
                    <input type="text" name="descricao"
                        value="{{ old('descricao', $despesa->descricao) }}"
                        class="w-full mt-1 p-3 rounded-xl border focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- VALOR -->
                <div>
                    <label class="text-sm font-semibold text-gray-700">
                        Valor (R$)
                    </label>
                    <input type="number" step="0.01" name="valor"
                        value="{{ old('valor', $despesa->valor) }}"
                        class="w-full mt-1 p-3 rounded-xl border focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- DATA -->
                <div>
                    <label class="text-sm font-semibold text-gray-700">
                        Data
                    </label>
                    <input type="date" name="data"
                        value="{{ old('data', \Carbon\Carbon::parse($despesa->data)->format('Y-m-d')) }}"
                        class="w-full mt-1 p-3 rounded-xl border focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- CATEGORIA -->
                <div>
                    <label class="text-sm font-semibold text-gray-700">
                        Categoria
                    </label>
                    <select name="category_id"
                        class="w-full mt-1 p-3 rounded-xl border focus:ring-2 focus:ring-blue-500">

                        @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ $despesa->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                        @endforeach

                    </select>
                </div>

                <!-- CARTÃO -->
                <div>
                    <label class="text-sm font-semibold text-gray-700">
                        Cartão
                    </label>
                    <select name="credit_card_id"
                        class="w-full mt-1 p-3 rounded-xl border focus:ring-2 focus:ring-blue-500">

                        <option value="">Sem cartão</option>

                        @foreach($cartoes as $cartao)
                        <option value="{{ $cartao->id }}"
                            {{ $despesa->credit_card_id == $cartao->id ? 'selected' : '' }}>
                            {{ $cartao->name }}
                        </option>
                        @endforeach

                    </select>
                </div>

            </div>

            <!-- STATUS -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-3">
                    Status
                </label>

                <div class="grid grid-cols-2 gap-3">

                    <!-- PENDENTE -->
                    <label class="cursor-pointer">
                        <input type="radio" name="status" value="pendente"
                            class="hidden peer"
                            {{ old('status', $despesa->status) == 'pendente' ? 'checked' : '' }}>

                        <div class="flex justify-center items-center gap-2 p-4 rounded-xl border
                                    peer-checked:bg-red-50 peer-checked:border-red-500
                                    transition">

                            🔴 <span>Pendente</span>

                        </div>
                    </label>

                    <!-- PAGO -->
                    <label class="cursor-pointer">
                        <input type="radio" name="status" value="pago"
                            class="hidden peer"
                            {{ old('status', $despesa->status) == 'pago' ? 'checked' : '' }}>

                        <div class="flex justify-center items-center gap-2 p-4 rounded-xl border
                                    peer-checked:bg-green-50 peer-checked:border-green-500
                                    transition">

                            🟢 <span>Pago</span>

                        </div>
                    </label>

                </div>
            </div>

            <!-- RECORRÊNCIA -->
            <div class="flex items-center gap-3">
                <input type="checkbox" name="recorrencia" value="1"
                    {{ $despesa->recorrencia ? 'checked' : '' }}
                    class="w-5 h-5">
                <span class="text-gray-700">
                    Despesa recorrente
                </span>
            </div>

            <!-- BOTÕES -->
            <div class="flex justify-between items-center pt-6 border-t">

                <a href="{{ route('app.despesas.index') }}"
                    class="text-gray-500 hover:text-gray-700">
                    ← Voltar
                </a>

                <div class="flex gap-3">

                    <a href="{{ route('app.despesas.index') }}"
                        class="px-5 py-2 bg-gray-200 rounded-xl hover:bg-gray-300">
                        Cancelar
                    </a>

                    <button type="submit"
                        class="px-6 py-2 bg-blue-600 text-white rounded-xl shadow hover:bg-blue-700 transition">
                        💾 Atualizar
                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

@endsection