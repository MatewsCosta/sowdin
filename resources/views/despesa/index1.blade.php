@extends('layouts.app')
@section('content')

<script src="https://cdn.tailwindcss.com"></script>
<script src="//unpkg.com/alpinejs" defer></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>

<body class="bg-gray-100">

    <div class="max-w-7xl mx-auto py-10 px-6">

        <!-- HEADER -->

        <div class="flex justify-between items-center mb-6">

            <h1 class="text-2xl font-bold text-gray-800">
                Despesas
            </h1>

            <a href="{{ route('despesas.create') }}"
                class="bg-indigo-600 text-white px-5 py-2 rounded-lg hover:bg-indigo-700 transition">

                + Nova Despesa

            </a>

        </div>

        <!-- TABLE -->

        <div class="bg-white shadow-xl rounded-xl overflow-hidden">

            <table class="w-full text-left">

                <thead class="bg-gray-50 text-gray-600 text-sm uppercase">

                    <tr>

                        <th class="p-4">Descrição</th>
                        <th class="p-4">Categoria</th>
                        <th class="p-4">Cartão</th>
                        <th class="p-4">Valor</th>
                        <th class="p-4">Data</th>
                        <th class="p-4">Recorrente</th>
                        <th class="p-4 text-right">Ações</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($despesas as $despesa)

                    <tr class="border-t hover:bg-gray-50 transition">

                        <td class="p-4 font-medium">
                            {{ $despesa->descricao ?? '-' }}
                        </td>

                        <td class="p-4">
                            {{ $despesa->category->name ?? '-' }}
                        </td>

                        <td class="p-4">
                            {{ $despesa->creditCard->name ?? '-' }}
                        </td>

                        <td class="p-4 text-red-500 font-semibold">
                            R$ {{ number_format($despesa->valor, 2, ',', '.') }}
                        </td>

                        <td class="p-4">
                            {{ \Carbon\Carbon::parse($despesa->data)->format('d/m/Y') }}
                        </td>

                        <td class="p-4">

                            @if($despesa->recorrencia)
                            <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-xs">
                                Recorrente
                            </span>
                            @else
                            <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-xs">
                                Única
                            </span>
                            @endif

                        </td>

                        <td class="p-4 text-right space-x-2">

                            <a href="{{ route('despesas.edit', $despesa->id) }}"
                                class="text-indigo-600 hover:underline">

                                Editar

                            </a>

                            <button onclick="confirmDelete({{ $despesa->id }})"
                                class="text-red-500 hover:underline">

                                Excluir

                            </button>

                            <form id="delete-form-{{ $despesa->id }}"
                                action="{{ route('despesas.destroy', $despesa->id) }}"
                                method="POST" class="hidden">

                                @csrf
                                @method('DELETE')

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

        </div>

        <!-- PAGINAÇÃO -->

        <div class="mt-6">
            {{ $despesas->links() }}
        </div>

    </div>

    <script>
        function confirmDelete(id) {

            Swal.fire({
                title: 'Tem certeza?',
                text: 'Essa ação não pode ser desfeita!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#6366f1',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sim, excluir'
            }).then((result) => {

                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }

            });

        }
    </script>

</body>
@stop

</html>