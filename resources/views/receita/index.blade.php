@extends('layouts.app')

@section('content')




<div class="max-w-7xl mx-auto space-y-6">

    <!-- 🔝 HEADER -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">

        <div>
            <h1 class="text-3xl font-bold text-gray-800 dark:text-white">
                💰 Receitas
            </h1>
            <p class="text-gray-500 dark:text-gray-400">
                Gestão inteligente das suas entradas financeiras
            </p>
        </div>

        <div class="flex items-center gap-3">


            <!-- NOVA RECEITA -->
            <a href="{{ route('app.receitas.create') }}"
                class="bg-green-600 text-white px-5 py-2 rounded-xl shadow hover:bg-green-700 transition">
                + Nova Receita
            </a>

        </div>

    </div>

    <!-- 💰 KPIs -->
    <div class="grid md:grid-cols-2 gap-6">

        <!-- TOTAL -->
        <div class="bg-gradient-to-r from-green-500 to-emerald-600 text-white p-6 rounded-2xl shadow">
            <div class="text-sm opacity-80">Total Recebido</div>
            <div class="text-3xl font-bold mt-1">
                R$ {{ number_format($totalRecebidoMes, 2, ',', '.') }}
            </div>
        </div>

        <!-- MÊS -->
        <div class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white p-6 rounded-2xl shadow">
            <div class="text-sm opacity-80">Receitas a Receber</div>
            <div class="text-3xl font-bold mt-1">
                R$ {{ number_format($totalAreceberMes, 2, ',', '.') }}
            </div>
        </div>

    </div>

    <!-- 🔎 FILTROS (visual) -->
    <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow">

        <form method="GET" class="grid md:grid-cols-6 gap-4">

            <!-- 🔎 BUSCA -->

            <input type="text" name="search"
                value="{{ request('search') }}"
                placeholder="Descrição..."
                class="md:col-span-2 p-3 rounded-xl border dark:bg-gray-700 dark:text-white">


            <!-- 📅 MÊS -->

            <select name="mes"
                class="p-3 rounded-xl border dark:bg-gray-700 dark:text-white">

                @foreach([
                1=>'Jan',2=>'Fev',3=>'Mar',4=>'Abr',
                5=>'Mai',6=>'Jun',7=>'Jul',8=>'Ago',
                9=>'Set',10=>'Out',11=>'Nov',12=>'Dez'
                ] as $num => $nome)

                <option value="{{ $num }}"
                    {{ request('mes', now()->month) == $num ? 'selected' : '' }}>
                    {{ $nome }}
                </option>

                @endforeach

            </select>


            <!-- 📅 ANO -->

            <select name="ano"
                class="p-3 rounded-xl border dark:bg-gray-700 dark:text-white">

                @for($y = now()->year; $y >= now()->year - 5; $y--)
                <option value="{{ $y }}"
                    {{ request('ano', now()->year) == $y ? 'selected' : '' }}>
                    {{ $y }}
                </option>
                @endfor

            </select>


            <!-- 📅 DATA INICIO -->

            <input type="date" name="data_inicio"
                value="{{ request('data_inicio') }}"
                class="p-3 rounded-xl border dark:bg-gray-700 dark:text-white">


            <!-- 📅 DATA FIM -->

            <input type="date" name="data_fim"
                value="{{ request('data_fim') }}"
                class="p-3 rounded-xl border dark:bg-gray-700 dark:text-white">


            <!-- 📂 CATEGORIA -->

            <select name="category_id"
                class="p-3 rounded-xl border dark:bg-gray-700 dark:text-white">

                <option value="">Todas</option>

                @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    @selected(request('category_id')==$category->id)>
                    {{ $category->name }}
                </option>
                @endforeach

            </select>


            <!-- 🎯 STATUS -->

            <select name="status"
                class="p-3 rounded-xl border dark:bg-gray-700 dark:text-white">

                <option value="">Todos</option>
                <option value="pendente" @selected(request('status')=='pendente' )>Pendente</option>
                <option value="recebido" @selected(request('status')=='recebido' )>Recebido</option>

            </select>

            <!-- 🎯 BOTÕES -->
            <div class="md:col-span-6 flex gap-3 justify-end">

                <button class="bg-green-600 text-white px-6 py-3 rounded-xl shadow hover:bg-green-700 transition">
                    🔎 Filtrar
                </button>

                <a href="{{ route('app.receitas.index') }}"
                    class="bg-gray-300 px-6 py-3 rounded-xl hover:bg-gray-400 transition">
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
                    <th class="p-4 text-left">Status</th>
                    <th class="p-4 text-left">Descrição</th>
                    <th class="p-4 text-left">Categoria</th>
                    <th class="p-4 text-left">Valor</th>
                    <th class="p-4 text-left">Data</th>
                    <th class="p-4 text-left">Tipo</th>
                    <th class="p-4 text-center">Ações</th>
                </tr>
            </thead>

            <tbody>

                @forelse($receitas as $receita)


                <tr class="border-t dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                    <td class="p-4">
                        @switch($receita->status)
                        @case('recebido')
                        <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-xs font-semibold">
                            🟢 Recebido
                        </span>
                        @break

                        @case('pendente')
                        <span class="bg-yellow-100 text-yellow-600 px-3 py-1 rounded-full text-xs font-semibold">
                            🟡 Pendente
                        </span>
                        @break

                        @default
                        <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-xs font-semibold">
                            ⚪ Desconhecido
                        </span>
                        @endswitch
                    </td>
                    <td class="p-4 text-gray-800 dark:text-gray-100">
                        {{ $receita->descricao ?? '-' }}
                    </td>

                    <td class="p-4">
                        <span class="bg-gray-200 px-3 py-1 rounded-full text-xs">
                            {{ $receita->category->name ?? '-' }}
                        </span>
                    </td>

                    <td class="p-4 text-green-600 font-bold">
                        R$ {{ number_format($receita->valor, 2, ',', '.') }}
                    </td>

                    <td class="p-4 text-gray-800 dark:text-gray-100">
                        {{ \Carbon\Carbon::parse($receita->data)->format('d/m/Y') }}
                    </td>

                    <td class="p-4">

                        @if($receita->recorrencia)
                        <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-xs">
                            Recorrente
                        </span>
                        @else
                        <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-xs">
                            Única
                        </span>
                        @endif

                    </td>

                    <td class="p-4 text-center space-x-3">

                        <a href="{{ route('app.receitas.edit', $receita->id) }}"
                            class="text-blue-600 hover:underline">
                            Editar
                        </a>

                        <form action="{{ route('app.receitas.destroy', $receita->id) }}"
                            method="POST" class="inline">

                            @csrf
                            @method('DELETE')

                            <button class="text-red-600 hover:underline">
                                Excluir
                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="6" class="text-center p-6 text-gray-500">
                        Nenhuma receita cadastrada
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>


@endsection