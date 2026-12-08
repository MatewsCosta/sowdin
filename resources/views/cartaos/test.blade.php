
@extends('layouts.app')

@section('content')
<div x-data="card3DMouse()" 
     @mousemove="move($event)" 
     @mouseleave="reset()"
     class="flex justify-center items-center h-[300px]">

    <div class="w-[320px] h-[200px] rounded-2xl text-white shadow-2xl p-6 transition-all duration-200"
         :style="transformStyle"
         :class="colorClass">

        <!-- brilho -->
        <div class="absolute inset-0 bg-white/5 rounded-2xl pointer-events-none"></div>

        <!-- CHIP -->
        <div class="w-10 h-6 bg-yellow-400 rounded mb-6"></div>

        <!-- NOME -->
        <div class="text-lg font-semibold" x-text="name"></div>

        <!-- NÚMERO -->
        <div class="text-xl mt-4 font-mono tracking-widest">
            **** **** **** 1234
        </div>

        <!-- LIMITE -->
        <div class="mt-6">
            <span class="text-sm opacity-80">Limite</span>
            <div class="text-xl font-bold">
                R$ <span x-text="formatCurrency(limit)"></span>
            </div>
        </div>

    </div>

</div>
<script>
function card3DMouse() {
    return {

        rotateX: 0,
        rotateY: 0,

        name: 'Mateus Costa',
        limit: 3500,
        selected: 'black',

        colors: [
            { name: 'indigo', gradient: 'from-indigo-500 to-indigo-700' },
            { name: 'purple', gradient: 'from-purple-500 to-purple-700' },
            { name: 'blue', gradient: 'from-blue-500 to-blue-700' },
            { name: 'green', gradient: 'from-green-500 to-green-700' },
            { name: 'rose', gradient: 'from-rose-500 to-rose-700' },
            { name: 'black', gradient: 'from-gray-900 via-gray-800 to-black' },
        ],

        move(e) {

            let rect = e.target.getBoundingClientRect();

            let x = e.clientX - rect.left;
            let y = e.clientY - rect.top;

            let centerX = rect.width / 2;
            let centerY = rect.height / 2;

            this.rotateY = (x - centerX) / 15;
            this.rotateX = -(y - centerY) / 15;
        },

        reset() {
            this.rotateX = 0;
            this.rotateY = 0;
        },

        get transformStyle() {
            return `
                transform: perspective(1000px) 
                rotateX(${this.rotateX}deg) 
                rotateY(${this.rotateY}deg)
                scale(1.05)
            `;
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