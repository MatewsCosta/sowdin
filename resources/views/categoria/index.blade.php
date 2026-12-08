@extends('layouts.app')

@section('content')


    <div class="max-w-7xl mx-auto space-y-6">

        <!-- HEADER -->
        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">

            <div>
                <h1 class="text-3xl font-bold text-gray-800 dark:text-white">
                    📂 Categorias
                </h1>
                <p  class="text-gray-500 dark:text-gray-400">
                    Gestão moderna e inteligente
                </p>
            </div>

            <div class="flex items-center gap-3">

                               <!-- ADD -->
                <a href="{{ route('app.categories.create') }}"
            class="bg-red-600 text-white px-5 py-2 rounded-xl shadow hover:bg-red-700 transition">
                    + Nova
                </a>

            </div>

        </div>

        <!-- SEARCH -->
        <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow">


            <form method="GET" class="flex gap-3 w-full">

                <input type="text" name="search"
                    value="{{ request('search') }}"
                    placeholder="🔍 Buscar categoria..."
                class="md:col-span-2 p-3 rounded-xl border dark:bg-gray-700 dark:text-white">

                <button class="bg-indigo-600 text-white px-4 rounded-xl hover:bg-indigo-700 transition">
                    Buscar
                </button>

            </form>

        </div>

        <!-- TABLE -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow overflow-hidden">

            <table class="w-full text-sm">

            <thead class="bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-200">
                    <tr>
                        <th class="p-4 text-left">Categoria</th>
                        <th class="p-4 text-left">Descrição</th>
                        <th class="p-4 text-right">Ações</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($categories as $category)

                        <tr class="border-t dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">

                        <!-- NOME -->
                        <td class="p-4">
                            <div class="flex items-center gap-3">

                                <div class="w-10 h-10 flex items-center justify-center rounded-xl bg-indigo-100 text-indigo-600 font-bold transition">
                                    {{ strtoupper(substr($category->name, 0, 1)) }}
                                </div>

                                <div class="p-4 text-gray-800 dark:text-gray-100">
                                    {{ $category->name }}
                                </div>

                            </div>
                        </td>

                        <!-- DESC -->
                        <td class="p-4 text-gray-800 dark:text-gray-100">
                            {{ $category->description ?? 'Sem descrição' }}
                        </td>

                        <!-- ACTIONS -->
                        <td class="p-4 text-right space-x-2">

                            <a href="{{ route('app.categories.edit', $category->id) }}"
                                class="px-3 py-1 bg-blue-100 text-blue-600 rounded-lg hover:scale-105 transition">
                                Editar
                            </a>

                            <form action="{{ route('app.categories.destroy', $category->id) }}"
                                method="POST" class="inline">

                                @csrf
                                @method('DELETE')

                                <button
                                    onclick="return confirm('Deseja excluir?')"
                                    class="px-3 py-1 bg-red-100 text-red-600 rounded-lg hover:scale-105 transition">

                                    Excluir

                                </button>

                            </form>

                        </td>

                    </tr>

                    @empty

                    <!-- EMPTY -->
                    <tr>
                        <td colspan="3" class="p-10 text-center">

                            <div class="flex flex-col items-center gap-3 text-gray-500 animate-pulse">

                                <div class="text-5xl">📭</div>

                                <p class="text-lg font-semibold">
                                    Nenhuma categoria encontrada
                                </p>

                                <a href="{{ route('app.categories.create') }}"
                                    class="bg-indigo-600 text-white px-5 py-2 rounded-xl hover:bg-indigo-700 transition">
                                    Criar categoria
                                </a>

                            </div>

                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>



@endsection


<script>
function themeManager() {
    return {

        dark: false,

        init() {
            this.dark = document.documentElement.classList.contains('dark');
        },

        toggle() {
            this.dark = !this.dark;

            if (this.dark) {
                document.documentElement.classList.add('dark');
                localStorage.setItem('theme', 'dark');
            } else {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('theme', 'light');
            }
        }
    }
}
</script>