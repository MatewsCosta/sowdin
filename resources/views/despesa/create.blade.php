@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gray-100 flex items-center justify-center p-6">

    <div class="w-full max-w-4xl">

        <!-- HEADER -->
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-800">💰 Nova Despesa</h1>
            <p class="text-gray-500">Registre uma nova despesa de forma rápida e inteligente</p>
        </div>

        <!-- CARD -->
        <div class="bg-white rounded-2xl shadow-xl p-8">

            <form action="{{ route('app.despesas.store') }}" method="POST" class="space-y-6">
                @csrf

                <!-- GRID -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <!-- DESCRIÇÃO -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Descrição
                        </label>
                        <input type="text" name="descricao"
                            value="{{ old('descricao') }}"
                            placeholder="Ex: Supermercado, Netflix..."
                            class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none transition">
                    </div>

                    <!-- VALOR -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Valor (R$)
                        </label>
                        <input type="number" step="0.01" name="valor"
                            value="{{ old('valor') }}"
                            placeholder="0,00"
                            class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>

                    <!-- DATA -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Data
                        </label>
                        <input type="date" name="data"
                            value="{{ old('data') ?? date('Y-m-d') }}"
                            class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>

                    <!-- CATEGORIA -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Categoria
                        </label>
                        <select name="category_id"
                            class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-blue-500">
                            <option value="">Selecione</option>
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}">
                                {{ $category->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- CARTÃO -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Cartão (opcional)
                        </label>
                        <select name="credit_card_id"
                            class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-blue-500">
                            <option value="">Sem cartão</option>
                            @foreach($cartoes as $cartao)
                            <option value="{{ $cartao->id }}">
                                {{ $cartao->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <!-- RECORRÊNCIA -->
                <div class="flex items-center gap-3 mt-4">
                    <input type="checkbox" name="recorrencia" value="1"
                        class="w-5 h-5 text-blue-600 rounded">
                    <span class="text-gray-700">Despesa recorrente</span>
                </div>

                <!-- STATUS -->
                <!-- STATUS PREMIUM -->
                <div class="mt-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                        Status da Despesa
                    </label>

                    <div class="grid grid-cols-2 gap-3">

                        <!-- PENDENTE -->
                        <label class="cursor-pointer">
                            <input type="radio" name="status" value="pendente"
                                class="hidden peer"
                                {{ old('status', 'pendente') == 'pendente' ? 'checked' : '' }}>

                            <div class="flex items-center justify-center gap-2 p-4 rounded-xl border
                        border-gray-200
                        peer-checked:bg-red-50 peer-checked:border-red-500
                        hover:shadow-md transition">

                                <span class="text-lg">🔴</span>
                                <span class="font-medium text-gray-700">
                                    Pendente
                                </span>

                            </div>
                        </label>

                        <!-- PAGO -->
                        <label class="cursor-pointer">
                            <input type="radio" name="status" value="pago"
                                class="hidden peer"
                                {{ old('status') == 'pago' ? 'checked' : '' }}>

                            <div class="flex items-center justify-center gap-2 p-4 rounded-xl border
                        border-gray-200
                        peer-checked:bg-green-50 peer-checked:border-green-500
                        hover:shadow-md transition">

                                <span class="text-lg">🟢</span>
                                <span class="font-medium text-gray-700">
                                    Pago
                                </span>

                            </div>
                        </label>

                    </div>
                </div>

                <!-- AÇÕES -->
                <div class="flex justify-between items-center pt-6 border-t">

                    <a href="{{ route('app.despesas.index') }}"
                        class="text-gray-500 hover:text-gray-700 transition">
                        ← Voltar
                    </a>

                    <div class="flex gap-3">

                        <a href="{{ route('app.despesas.index') }}"
                            class="px-5 py-2 bg-gray-200 rounded-xl hover:bg-gray-300 transition">
                            Cancelar
                        </a>

                        <button type="submit"
                            class="px-6 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition shadow-md">
                            💾 Salvar
                        </button>

                    </div>

                </div>

            </form>

        </div>

        <!-- FOOTER -->
        <div class="text-center mt-6 text-sm text-gray-400">
            ContaZen • Controle Financeiro Inteligente
        </div>

    </div>

</div>

@endsection