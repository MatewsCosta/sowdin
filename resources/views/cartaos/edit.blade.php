@extends('layouts.app')

@section('content')

<div x-data="cardBuilder()" x-init="init()" class="max-w-5xl mx-auto py-10 px-6 grid md:grid-cols-2 gap-8">

    <!-- 💳 PREVIEW -->
    <div class="flex items-center justify-center">

        <div class="relative w-full max-w-sm p-6 rounded-2xl text-white shadow-xl transition-all duration-500"
             :class="colorClass">

            <!-- brilho -->
            <div class="absolute inset-0 bg-white/5 rounded-2xl"></div>

            <!-- CHIP -->
            <div class="w-10 h-6 bg-yellow-400 rounded mb-6"></div>

            <!-- NOME -->
            <div class="text-lg font-semibold tracking-wide"
                 x-text="name">
            </div>

            <!-- NÚMERO -->
            <div class="text-xl mt-4 font-mono tracking-widest">
                **** **** **** {{ str_pad($cartao->id, 4, '0', STR_PAD_LEFT) }}
            </div>

            <!-- LIMITE -->
            <div class="mt-6">
                <span class="text-sm opacity-80">Limite</span>
                <div class="text-2xl font-bold">
                    R$ <span x-text="formatCurrency(limit)"></span>
                </div>
            </div>

        </div>

    </div>

    <!-- 🧾 FORM -->
    <div class="bg-white p-6 rounded-2xl shadow">

        <h2 class="text-xl font-bold mb-6 text-gray-800">
            Editar Cartão
        </h2>

        <form action="{{ route('app.cartaos.update', $cartao->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- NOME -->
            <div>
                <label class="text-sm text-gray-600">
                    Nome do Cartão
                </label>
                <input type="text" name="name"
                    x-model="name"
                    class="w-full p-3 mt-1 rounded-xl border focus:ring-2 focus:ring-indigo-500">
            </div>

            <!-- LIMITE -->
            <div>
                <label class="text-sm text-gray-600">
                    Limite
                </label>
                <input type="number" name="limit"
                    x-model="limit"
                    class="w-full p-3 mt-1 rounded-xl border focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="text-sm text-gray-600">
                    Melhor Dia
                </label>
                <input type="date" name="closing_day"
                    x-model="closing_day"
                    class="w-full p-3 mt-1 rounded-xl border focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="text-sm text-gray-600">
                    Fechamento da Fatura
                </label>
                <input type="date" name="due_day"
                    x-model="due_day"
                    class="w-full p-3 mt-1 rounded-xl border focus:ring-2 focus:ring-indigo-500">
            </div>
            

            <!-- 🎨 CORES closing_day',
        'due_day',-->
            <div>
                <label class="text-sm text-gray-600">
                    Cor do Cartão
                </label>

                <div class="flex gap-3 mt-2">

                    <template x-for="c in colors" :key="c.name">
                        <div @click="setColor(c)"
                             class="w-10 h-10 rounded-full cursor-pointer border-4 border-transparent hover:scale-110 transition"
                             :class="[c.bg, selected === c.name ? 'border-black' : '']">
                        </div>
                    </template>

                </div>
            </div>

            <!-- INPUT OCULTO -->
            <input type="hidden" name="color" :value="selected">

            <!-- BOTÕES -->
            <div class="flex justify-between pt-6 border-t">

                <a href="{{ route('app.cartaos.index') }}"
                    class="text-gray-500 hover:text-gray-700">
                    ← Voltar
                </a>

                <button type="submit"
                    class="bg-indigo-600 text-white px-6 py-2 rounded-xl shadow hover:bg-indigo-700 transition">
                    💾 Atualizar
                </button>

            </div>

        </form>

    </div>

</div>

<!-- 🚀 SCRIPT -->
<script>
function cardBuilder() {
    return {

        name: '',
        limit: 0,
        selected: 'indigo',

        colors: [
            { name: 'indigo', bg: 'bg-indigo-500', gradient: 'from-indigo-500 to-indigo-700' },
            { name: 'purple', bg: 'bg-purple-500', gradient: 'from-purple-500 to-purple-700' },
            { name: 'blue', bg: 'bg-blue-500', gradient: 'from-blue-500 to-blue-700' },
            { name: 'green', bg: 'bg-green-500', gradient: 'from-green-500 to-green-700' },
            { name: 'rose', bg: 'bg-rose-500', gradient: 'from-rose-500 to-rose-700' },
            { name: 'black', bg: 'bg-black', gradient: 'from-gray-900 via-gray-800 to-black' },
        ],

        init() {
            this.name = @json($cartao->name);
            this.limit = @json($cartao->limite);
            this.selected = @json($cartao->color ?? 'indigo');
        },

        setColor(c) {
            this.selected = c.name;
        },

        get colorClass() {
            let c = this.colors.find(x => x.name === this.selected);
            return c ? 'bg-gradient-to-br ' + c.gradient : '';
        },

        formatCurrency(value) {
            return Number(value || 0).toFixed(2).replace('.', ',');
        }

    }
}
</script>

@endsection