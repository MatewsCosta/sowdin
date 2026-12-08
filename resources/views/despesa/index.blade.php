@extends('layouts.app')



@section('content')

<script>
    document.addEventListener("DOMContentLoaded", function() {
        new TomSelect("#categorySelect", {
            create: false,
            sortField: {
                field: "text",
                direction: "asc"
            }
        });
    });
</script>

<div class="max-w-7xl mx-auto space-y-6">

    <!-- 🔝 HEADER -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">

        <div>
            <h1 class="text-3xl font-bold text-gray-800 dark:text-white">
                💸 Despesas
            </h1>
            <p class="text-gray-500 dark:text-gray-400">
                Controle inteligente das suas saídas financeiras
            </p>
        </div>

        <a href="{{ route('app.despesas.create') }}"
            class="bg-red-600 text-white px-5 py-2 rounded-xl shadow hover:bg-red-700 transition">
            + Nova Despesa
        </a>

    </div>

    <!-- 💰 KPIs -->
    <div class="grid md:grid-cols-2 gap-6">

        <div class="bg-gradient-to-r from-red-500 to-rose-600 text-white p-6 rounded-2xl shadow">
            <div class="text-sm opacity-80">Total Pago no Mês</div>
            <div class="text-3xl font-bold mt-1">
                R$ {{ number_format($totalPagoMes, 2, ',', '.') }}
            </div>
        </div>

        <div class="bg-gradient-to-r from-orange-500 to-red-600 text-white p-6 rounded-2xl shadow">
            <div class="text-sm opacity-80">Despesas do Mês</div>
            <div class="text-3xl font-bold mt-1">
                R$ {{ number_format($totalDespesasMes, 2, ',', '.') }}
            </div>
        </div>

    </div>

    <!-- 🔎 FILTRO -->
    <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow">

        <form method="GET" class="grid md:grid-cols-6 gap-4">

            <input type="text" name="search"
                value="{{ request('search') }}"
                placeholder="Descrição..."
                class="md:col-span-2 p-3 rounded-xl border dark:bg-gray-700 dark:text-white">

            <select name="mes" class="p-3 rounded-xl border dark:bg-gray-700 dark:text-white">
                @foreach([1=>'Jan',2=>'Fev',3=>'Mar',4=>'Abr',5=>'Mai',6=>'Jun',7=>'Jul',8=>'Ago',9=>'Set',10=>'Out',11=>'Nov',12=>'Dez'] as $num => $nome)
                <option value="{{ $num }}" {{ request('mes', now()->month) == $num ? 'selected' : '' }}>
                    {{ $nome }}
                </option>
                @endforeach
            </select>

            <select name="ano" class="p-3 rounded-xl border dark:bg-gray-700 dark:text-white">
                @for($y = now()->year; $y >= now()->year - 5; $y--)
                <option value="{{ $y }}" {{ request('ano', now()->year) == $y ? 'selected' : '' }}>
                    {{ $y }}
                </option>
                @endfor
            </select>

            <input type="date" name="data_inicio"
                value="{{ request('data_inicio') }}"
                class="p-3 rounded-xl border dark:bg-gray-700 dark:text-white">

            <input type="date" name="data_fim"
                value="{{ request('data_fim') }}"
                class="p-3 rounded-xl border dark:bg-gray-700 dark:text-white">

            <select name="category_id"
                class="md:col-span-2 p-3 rounded-xl border dark:bg-gray-700 dark:text-white">
                <option value="">Todas</option>
                @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category_id')==$category->id)>
                    {{ $category->name }}
                </option>
                @endforeach
            </select>

            <div class="md:col-span-6 flex gap-3 justify-end">
                <button class="bg-blue-600 text-white px-6 py-3 rounded-xl hover:bg-blue-700">
                    Filtrar
                </button>

                <a href="{{ route('app.despesas.index') }}"
                    class="bg-gray-300 dark:bg-gray-600 px-6 py-3 rounded-xl">
                    Limpar
                </a>
            </div>

        </form>

    </div>

    <!-- 📊 TABELA -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow overflow-hidden">

        <table class="w-full text-sm">

            <thead class="bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-200">
                <tr>
                    <th class="p-4">Status</th>
                    <th class="p-4">Descrição</th>
                    <th class="p-4">Categoria</th>
                    <th class="p-4">Valor</th>
                    <th class="p-4">Data</th>
                    <th class="p-4">Tipo</th>
                    <th class="p-4 text-center">Ações</th>
                </tr>
            </thead>

            <tbody>

                @forelse($despesas as $despesa)

                <tr class="border-t dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">

                    <td class="p-4">
                        <span class="px-3 py-1 rounded-full text-xs
                        {{ $despesa->status == 'pago' ? 'bg-green-100 text-green-600' :
                           ($despesa->status == 'vencido' ? 'bg-red-100 text-red-600' :
                           'bg-yellow-100 text-yellow-600') }}">
                            {{ ucfirst($despesa->status) }}
                        </span>
                    </td>

                    <td class="p-4 text-gray-800 dark:text-gray-100">
                        {{ $despesa->descricao }}
                    </td>

                    <td class="p-4">
                        <span class="bg-gray-200 dark:bg-gray-600 px-3 py-1 rounded-full text-xs">
                            {{ $despesa->category->name ?? '-' }}
                        </span>
                    </td>

                    <td class="p-4 text-red-500 font-bold">
                        R$ {{ number_format($despesa->valor, 2, ',', '.') }}
                    </td>

                    <td class="p-4 text-gray-600 dark:text-gray-300">
                        {{ \Carbon\Carbon::parse($despesa->data)->format('d/m/Y') }}
                    </td>

                    <td class="p-4">
                        <span class="px-3 py-1 rounded-full text-xs
                        {{ $despesa->recorrencia ? 'bg-green-100 text-green-600' : 'bg-gray-200 dark:bg-gray-600' }}">
                            {{ $despesa->recorrencia ? 'Recorrente' : 'Única' }}
                        </span>
                    </td>

                    <td class="p-4 text-center space-x-2">
                        <a href="{{ route('app.despesas.edit', $despesa->id) }}"
                            class="text-blue-500 hover:underline">
                            Editar
                        </a>

                        <form action="{{ route('app.despesas.destroy', $despesa->id) }}"
                            method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-500 hover:underline">
                                Excluir
                            </button>
                        </form>
                    </td>

                </tr>

                @empty
                <tr>
                    <td colspan="7" class="text-center p-6 text-gray-500">
                        Nenhuma despesa cadastrada
                    </td>
                </tr>
                @endforelse

            </tbody>

        </table>
        @if ($despesas->hasPages())

        <div class="flex flex-col md:flex-row justify-between items-center mt-8 gap-4">

            <!-- INFO -->
            <div class="text-sm text-gray-500 dark:text-gray-400">
                Mostrando
                {{ $despesas->firstItem() }}
                até
                {{ $despesas->lastItem() }}
                de
                {{ $despesas->total() }} resultados
            </div>

            <!-- PAGINAÇÃO -->
            <div class="flex items-center gap-2">

                <!-- ← ANTERIOR -->
                @if ($despesas->onFirstPage())
                <span class="px-3 py-2 bg-gray-200 dark:bg-gray-700 text-gray-400 rounded-xl">
                    ←
                </span>
                @else
                <a href="{{ $despesas->previousPageUrl() }}"
                    class="px-3 py-2 bg-white dark:bg-gray-800 rounded-xl shadow hover:scale-105 transition">
                    ←
                </a>
                @endif

                <!-- NÚMEROS -->
                @php
                $start = max($despesas->currentPage() - 2, 1);
                $end = min($despesas->currentPage() + 2, $despesas->lastPage());
                @endphp

                @for ($i = $start; $i <= $end; $i++)

                    @if ($i==$despesas->currentPage())
                    <span class="px-4 py-2 bg-blue-600 text-white rounded-xl shadow">
                        {{ $i }}
                    </span>
                    @else
                    <a href="{{ $despesas->url($i) }}"
                        class="px-4 py-2 bg-white dark:bg-gray-800 rounded-xl shadow
                          hover:bg-blue-50 dark:hover:bg-gray-700
                          hover:scale-105 transition">
                        {{ $i }}
                    </a>
                    @endif

                    @endfor

                    <!-- → PRÓXIMO -->
                    @if ($despesas->hasMorePages())
                    <a href="{{ $despesas->nextPageUrl() }}"
                        class="px-3 py-2 bg-white dark:bg-gray-800 rounded-xl shadow hover:scale-105 transition">
                        →
                    </a>
                    @else
                    <span class="px-3 py-2 bg-gray-200 dark:bg-gray-700 text-gray-400 rounded-xl">
                        →
                    </span>
                    @endif

            </div>

        </div></br>

        @endif

    </div>


</div>

@endsection