@extends('layouts.app')

@section('content')

<!-- 🌙 Dark Mode automático -->
<script>
if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
    document.documentElement.classList.add('dark');
}
</script>

<div x-data="receitasApp()" x-init="init()" class="p-4 md:p-8 bg-gray-100 min-h-screen transition">

    <div class="max-w-7xl mx-auto">

        <!-- HEADER -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">

            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-gray-800">
                    💰 Receitas
                </h1>
                <p class="text-gray-500">
                    Controle inteligente das suas entradas
                </p>
            </div>

            <a href="{{ route('receitas.create') }}"
               class="bg-green-600 text-white px-5 py-2 rounded-xl shadow hover:bg-green-700 transition">
                + Nova Receita
            </a>

        </div>

        <!-- 💰 TOTAL -->
        <div class="bg-gradient-to-r from-green-500 to-emerald-600 text-white p-6 rounded-2xl shadow mb-6">

            <div class="text-sm opacity-80">Total de Receitas</div>

            <div class="text-3xl font-bold mt-1">
                R$ <span x-text="formatMoney(total)"></span>
            </div>

        </div>

        <!-- 🔎 FILTROS -->
        <div class="bg-white p-4 rounded-2xl shadow mb-6 grid md:grid-cols-4 gap-4">

            <input type="date" x-model="filters.data_inicio"
                class="p-3 border rounded-xl">

            <input type="date" x-model="filters.data_fim"
                class="p-3 border rounded-xl">

            <select x-model="filters.category_id"
                class="p-3 border rounded-xl">
                <option value="">Categoria</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>

            <button @click="loadData()"
                class="bg-blue-600 text-white rounded-xl hover:bg-blue-700">
                Filtrar
            </button>

        </div>

        <!-- 📊 TABELA -->
        <div class="bg-white rounded-2xl shadow overflow-hidden">

            <table class="w-full">

                <thead class="bg-gray-100 text-left">
                    <tr>
                        <th class="p-4">Descrição</th>
                        <th class="p-4">Categoria</th>
                        <th class="p-4">Valor</th>
                        <th class="p-4">Data</th>
                        <th class="p-4 text-center">Ações</th>
                    </tr>
                </thead>

                <tbody>
                    <template x-for="item in receitas" :key="item.id">

                        <tr class="border-t hover:bg-gray-50 transition">

                            <td class="p-4 font-medium" x-text="item.descricao ?? '-'"></td>

                            <td class="p-4" x-text="item.category?.name"></td>

                            <td class="p-4 text-green-600 font-bold">
                                R$ <span x-text="formatMoney(item.valor)"></span>
                            </td>

                            <td class="p-4" x-text="formatDate(item.data)"></td>

                            <td class="p-4 text-center space-x-2">

                                <a :href="`/receitas/${item.id}/edit`"
                                   class="text-blue-600 hover:underline">
                                   Editar
                                </a>

                                <button @click="confirmDelete(item.id)"
                                        class="text-red-600 hover:underline">
                                    Excluir
                                </button>

                            </td>

                        </tr>

                    </template>
                </tbody>

            </table>

        </div>

    </div>

</div>

<!-- 🔥 JS -->
<script>
function receitasApp() {
    return {

        receitas: [],
        total: 0,

        filters: {
            data_inicio: '',
            data_fim: '',
            category_id: ''
        },

        init() {
            this.loadData();
        },

        async loadData() {

            let query = new URLSearchParams(this.filters).toString();

            let res = await fetch(`/receitas?${query}`);
            let data = await res.json();

            this.receitas = data.data;
            this.total = data.total;
        },

        async confirmDelete(id) {

            if (!confirm('Deseja excluir?')) return;

            await fetch(`/receitas/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });

            this.loadData();
        },

        formatMoney(value) {
            return Number(value).toFixed(2).replace('.', ',');
        },

        formatDate(date) {
            return new Date(date).toLocaleDateString('pt-BR');
        }

    }
}
</script>

@endsection