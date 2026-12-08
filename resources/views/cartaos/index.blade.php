@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">

        <div>
           <h1 class="text-3xl font-bold text-gray-800 dark:text-white">
                💳 Cartões de Crédito
            </h1>
             <p class="text-gray-500 dark:text-gray-400">
                Gerencie seus cartões de forma inteligente
            </p>
        </div>

        <a href="{{ route('app.cartaos.create') }}"
            class="bg-indigo-600 text-white px-5 py-2 rounded-xl shadow hover:bg-indigo-700 transition">
            + Novo Cartão
        </a>

    </div>
    <div class="bg-gradient-to-r from-purple-700 to-indigo-800
            p-6 rounded-3xl text-white shadow-2xl">

        <div class="flex justify-between">

            <div>

                <div class="text-sm opacity-70">
                    Limite disponível
                </div>

                <div class="text-4xl font-bold mt-2">
                    R$ 8.520
                </div>

            </div>

            <div class="text-right">

                <div class="text-sm opacity-70">
                    Fatura atual
                </div>

                <div class="text-2xl font-bold mt-2">
                    R$ 3.480
                </div>

            </div>

        </div>

        <!-- BARRA -->
        <div class="mt-8">

            <div class="flex justify-between text-sm mb-2">
                <span>Uso do limite</span>
                <span>29%</span>
            </div>

            <div class="w-full bg-white/20 rounded-full h-3">

                <div class="bg-white h-3 rounded-full w-[29%]"></div>

            </div>

        </div>

    </div>

    <!-- GRID DE CARTÕES -->
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 ">

        @forelse($cartoes as $cartao)

        <div x-data="cardColor({{ $cartao->id }})" x-init="init()"
            class="relative p-6 rounded-2xl text-white shadow-lg transition-all duration-500"
            :class="colorClass">

            <!-- NOME -->
            <div class="text-lg font-semibold">
                {{ $cartao->name }}
            </div>

            <!-- NÚMERO -->
            <div class="text-xl mt-4 font-mono">
                **** **** **** {{ str_pad($cartao->id, 4, '0', STR_PAD_LEFT) }}
            </div>

            <!-- LIMITE -->
            <div class="mt-4">
                R$ {{ number_format($cartao->limit ?? 0, 2, ',', '.') }}
            </div>
            <div class="mt-4">
                {{ \Carbon\Carbon::parse($cartao->closing_day)->format('d/m/Y') }}
            </div>

            <!-- 🎨 BOTÃO DE COR -->
            <button @click="open = !open"
                class="absolute bottom-4 right-4 text-xs bg-white/20 px-3 py-1 rounded">
                🎨 Cor
            </button>

            <!-- 🎨 PALETA -->
            <div x-show="open" x-transition
                class="absolute bottom-14 right-4 bg-white p-3 rounded-xl shadow flex gap-2">

                <template x-for="c in colors">
                    <div @click="setColor(c)"
                        class="w-6 h-6 rounded-full cursor-pointer border"
                        :class="c.bg">
                    </div>
                </template>

            </div>
            <!-- AÇÕES -->

            <div class="absolute top-4 right-4 flex gap-2">
                <a href="{{ route('app.cartaos.edit', $cartao->id) }}"
                    class="text-white hover:underline text-sm">
                    Editar
                </a>
                <form action="{{ route('app.cartaos.destroy', $cartao->id) }}"
                    method="POST">
                    @csrf
                    @method('DELETE')

                    <button class="text-red-200 hover:text-red-400 text-sm">
                        Excluir
                    </button>
                </form>

            </div>


        </div>

        <div x-data="{ fileName: '' }"
            class="max-w-xl mx-auto bg-white p-3 rounded-2xl shadow-lg space-y-5">

            <!-- HEADER -->
            <div>
                <h2 class="text-xl font-bold text-gray-800">
                    📥 Importar Fatura
                </h2>
                <p class="text-gray-500 text-sm">
                    Envie sua fatura em PDF ou Excel
                </p>
            </div>

            <form action="{{ route('app.fatura.import') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <!-- 📂 UPLOAD -->
                <label class="flex flex-col items-center justify-center w-full h-40 border-2 border-dashed rounded-xl cursor-pointer
                      border-gray-300
                      hover:border-green-500 hover:bg-green-50 transition">

                    <div class="flex flex-col items-center justify-center">
                        <span class="text-3xl">📄</span>
                        <p class="text-sm text-gray-600 mt-2">
                            Clique ou arraste o arquivo
                        </p>

                        <p class="text-xs text-gray-400 mt-1"
                            x-text="fileName || 'PDF, Excel (.xlsx, .csv)'">
                        </p>
                    </div>

                    <input type="file" name="file" class="hidden"
                        @change="fileName = $event.target.files[0].name">
                </label>

                <!-- 🔒 SENHA -->
                <div>
                    <label class="text-sm text-gray-600">
                        Senha do PDF (se houver)
                    </label>

                    <input type="password" name="password"
                        placeholder="Digite a senha"
                        class="w-full mt-1 p-3 rounded-xl border
                       focus:ring-2 focus:ring-green-500
                      ">
                </div>

                <!-- BOTÃO -->
                <button type="submit"
                    class="w-full bg-green-600 text-white py-3 rounded-xl shadow-md
                   hover:bg-green-700 active:scale-[0.98]
                   transition duration-200 font-semibold">

                    🚀 Importar Fatura

                </button>

            </form>

        </div>
    </div>

    @empty

    <div class="col-span-full text-center p-10 text-gray-500">
        Nenhum cartão cadastrado
    </div>

    @endforelse

</div>


</div>

<script>
    function cardColor(id) {
        return {

            open: false,

            selected: 'indigo',

            colors: [{
                    name: 'indigo',
                    bg: 'bg-indigo-500',
                    gradient: 'from-indigo-500 to-indigo-700'
                },
                {
                    name: 'purple',
                    bg: 'bg-purple-500',
                    gradient: 'from-purple-500 to-purple-700'
                },
                {
                    name: 'blue',
                    bg: 'bg-blue-500',
                    gradient: 'from-blue-500 to-blue-700'
                },
                {
                    name: 'green',
                    bg: 'bg-green-500',
                    gradient: 'from-green-500 to-green-700'
                },
                {
                    name: 'rose',
                    bg: 'bg-rose-500',
                    gradient: 'from-rose-500 to-rose-700'
                },
                {
                    name: 'black',
                    bg: 'bg-black',
                    gradient: 'from-gray-500 to-black'
                },
            ],

            init() {
                let saved = localStorage.getItem('card_color_' + id);
                if (saved) this.selected = saved;
            },

            setColor(color) {
                this.selected = color.name;
                localStorage.setItem('card_color_' + id, color.name);
                this.open = false;
            },

            get colorClass() {
                let found = this.colors.find(c => c.name === this.selected);
                return found ? 'bg-gradient-to-br ' + found.gradient : '';
            }

        }
    }
</script>
@endsection