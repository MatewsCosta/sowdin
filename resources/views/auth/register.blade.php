```php
<!DOCTYPE html>
<html lang="pt-br" class="dark">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>StraZen • Cadastro</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script defer
        src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js">
    </script>

</head>

<body class="min-h-screen

             overflow-x-hidden

             bg-[#070B14]

             relative">

    <!-- 🔥 BACKGROUND -->
    <div class="absolute inset-0">

        <!-- gradientes -->
        <div class="absolute top-0 left-0 w-[500px] h-[500px]
                    bg-purple-700/30 blur-3xl rounded-full">
        </div>

        <div class="absolute bottom-0 right-0 w-[500px] h-[500px]
                    bg-blue-700/30 blur-3xl rounded-full">
        </div>

        <!-- grid -->
        <div class="absolute inset-0 opacity-[0.04]"
            style="
                background-image:
                linear-gradient(to right, white 1px, transparent 1px),
                linear-gradient(to bottom, white 1px, transparent 1px);
                background-size: 40px 40px;
             ">
        </div>

    </div>

    <!-- CONTAINER -->
    <div class="min-h-screen

            flex items-center justify-center

            py-10

            px-4 sm:px-6 lg:px-10">
        <<div class="w-full

            max-w-6xl

            grid lg:grid-cols-2

            rounded-3xl

            overflow-hidden

            shadow-2xl

            border border-white/10

            backdrop-blur-xl">

            <!-- 🔥 HERO -->
            <div class="hidden lg:flex flex-col justify-between
                        p-12 bg-gradient-to-br
                        from-indigo-700/80
                        to-purple-900/80
                        text-white relative overflow-hidden">

                <div>

                    <div class="flex items-center gap-3">

                        <div class="w-14 h-14 rounded-2xl
                                    bg-white
                                    flex items-center justify-center overflow-y-auto
                                    overflow-hidden">

                            <img
                                src="{{ asset('images/logo.png') }}"
                                class="w-12 h-12 object-contain"
                                alt="StraZen">

                        </div>

                        <div>

                            <h1 class="text-xl font-black text-white">
                                StraZen
                            </h1>

                            <p class="text-white/70 text-sm">
                                Finanças com equilíbrio
                            </p>

                        </div>

                    </div>

                    <div class="mt-16">

                        <h2 class="text-5xl font-bold leading-tight">

                            Crie sua conta
                            e transforme
                            sua vida financeira.

                        </h2>

                        <p class="mt-6 text-indigo-100 text-lg leading-relaxed">

                            Controle receitas, despesas,
                            cartões e metas financeiras
                            em uma plataforma moderna
                            e inteligente.

                        </p>

                    </div>

                </div>

                <!-- métricas -->
                <div class="grid grid-cols-3 gap-4">

                    <div class="bg-white/10 rounded-2xl p-4">
                        <div class="text-3xl font-bold">
                            +12k
                        </div>

                        <div class="text-sm text-indigo-100">
                            Usuários
                        </div>
                    </div>

                    <div class="bg-white/10 rounded-2xl p-4">
                        <div class="text-3xl font-bold">
                            99%
                        </div>

                        <div class="text-sm text-indigo-100">
                            Segurança
                        </div>
                    </div>

                    <div class="bg-white/10 rounded-2xl p-4">
                        <div class="text-3xl font-bold">
                            IA
                        </div>

                        <div class="text-sm text-indigo-100">
                            Financeira
                        </div>
                    </div>

                </div>

            </div>

            <!-- 🔐 REGISTER -->
            <div class="bg-[#0F172A]/90
                        backdrop-blur-2xl
                        p-6 sm:p-8 md:p-10 lg:p-14">

                <!-- mobile logo -->
                <div class="lg:hidden text-center mb-10">

                    <div class="w-20 h-20
                                mx-auto
                                rounded-2xl
                                bg-white
                                flex
                                items-center
                                justify-center
                                overflow-hidden
                                shadow-2xl">

                        <img
                            src="{{ asset('images/logo.png') }}"
                            class="w-14 h-14 object-contain"
                            alt="StraZen">

                    </div>

                    <h1 class="text-3xl
                               font-black
                               tracking-tight
                               text-white
                               mt-5">

                        StraZen

                    </h1>

                    <p class="text-gray-400
                              mt-3
                              text-sm leading-relaxed
                              max-w-xs mx-auto">

                        Seu controle financeiro inteligente.

                    </p>

                </div>

                <div class="max-w-md mx-auto">

                    <div class="mb-10">

                        <h2 class="text-4xl font-bold text-white">
                            Criar conta
                        </h2>

                        <p class="text-gray-400 mt-2">
                            Comece sua jornada financeira agora
                        </p>

                    </div>

                    <!-- 🚨 ERRORS -->
                    @if($errors->any())

                    <div class="mb-6
                                bg-red-500/10
                                border border-red-500/20
                                text-red-200
                                rounded-2xl
                                p-4">

                        <div class="font-semibold">
                            ❌ Erro ao criar conta
                        </div>

                        <ul class="text-sm mt-2 text-red-200/70 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>

                    </div>

                    @endif

                    <!-- FORM -->
                    <form method="POST"
                          action="{{ route('register') }}"
                          class="space-y-5"
                          x-data="{ show: false, showConfirm: false, loading: false }">

                        @csrf

                        <!-- NAME -->
                        <div>

                            <label class="text-sm text-gray-300">
                                Nome completo
                            </label>

                            <input
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                autofocus
                                placeholder="Seu nome completo"

                                class="w-full mt-2
                                       bg-white/5
                                       border border-white/10
                                       rounded-2xl
                                       px-4 py-4
                                       text-white
                                       placeholder-gray-500
                                       focus:ring-2
                                       focus:ring-indigo-500
                                       focus:outline-none
                                       transition">

                        </div>

                        <!-- EMAIL -->
                        <div>

                            <label class="text-sm text-gray-300">
                                E-mail
                            </label>

                            <input
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                placeholder="seu@email.com"

                                class="w-full mt-2
                                       bg-white/5
                                       border border-white/10
                                       rounded-2xl
                                       px-4 py-4
                                       text-white
                                       placeholder-gray-500
                                       focus:ring-2
                                       focus:ring-indigo-500
                                       focus:outline-none
                                       transition">

                        </div>

                        <!-- PASSWORD -->
                        <div>

                            <label class="text-sm text-gray-300">
                                Senha
                            </label>

                            <div class="relative mt-2">

                                <input
                                    :type="show ? 'text' : 'password'"
                                    name="password"
                                    required
                                    placeholder="********"

                                    class="w-full
                                           bg-white/5
                                           border border-white/10
                                           rounded-2xl
                                           px-4 py-4 pr-14
                                           text-white
                                           placeholder-gray-500
                                           focus:ring-2
                                           focus:ring-indigo-500
                                           focus:outline-none">

                                <button
                                    type="button"
                                    @click="show = !show"

                                    class="absolute right-4 top-1/2
                                           -translate-y-1/2
                                           text-gray-400">

                                    <span x-show="!show">👁️</span>
                                    <span x-show="show">🙈</span>

                                </button>

                            </div>

                        </div>

                        <!-- CONFIRM PASSWORD -->
                        <div>

                            <label class="text-sm text-gray-300">
                                Confirmar senha
                            </label>

                            <div class="relative mt-2">

                                <input
                                    :type="showConfirm ? 'text' : 'password'"
                                    name="password_confirmation"
                                    required
                                    placeholder="********"

                                    class="w-full
                                           bg-white/5
                                           border border-white/10
                                           rounded-2xl
                                           px-4 py-4 pr-14
                                           text-white
                                           placeholder-gray-500
                                           focus:ring-2
                                           focus:ring-indigo-500
                                           focus:outline-none">

                                <button
                                    type="button"
                                    @click="showConfirm = !showConfirm"

                                    class="absolute right-4 top-1/2
                                           -translate-y-1/2
                                           text-gray-400">

                                    <span x-show="!showConfirm">👁️</span>
                                    <span x-show="showConfirm">🙈</span>

                                </button>

                            </div>

                        </div>

                        <!-- TERMS -->
                        <div class="flex items-start gap-3 text-sm text-gray-400">

                            <input type="checkbox"
                                   required
                                   class="mt-1 rounded border-gray-600">

                            <p>
                                Concordo com os
                                <a href="#"
                                   class="text-indigo-400 hover:text-indigo-300">
                                    Termos de Uso
                                </a>
                                e
                                <a href="#"
                                   class="text-indigo-400 hover:text-indigo-300">
                                    Política de Privacidade
                                </a>
                            </p>

                        </div>

                        <!-- BOTÃO -->
                        <button
                            type="submit"
                            @click="loading = true"

                            class="w-full
                                   bg-gradient-to-r
                                   from-indigo-600
                                   to-purple-600
                                   hover:opacity-90
                                   transition
                                   text-white
                                   font-semibold
                                   py-4
                                   rounded-2xl
                                   shadow-xl
                                   flex items-center
                                   justify-center
                                   gap-3">

                            <span x-show="!loading">
                                Criar conta
                            </span>

                            <span x-show="loading"
                                  class="animate-pulse">
                                Criando conta...
                            </span>

                        </button>

                    </form>

                    <!-- LOGIN -->
                    <div class="mt-8 text-center text-gray-400 text-sm">

                        Já possui conta?

                        <a href="{{ route('login') }}"
                           class="text-indigo-400 hover:text-indigo-300 font-medium">

                            Entrar

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</body>

</html>
<style>

    ::-webkit-scrollbar{

    width:14px;

}

::-webkit-scrollbar-track{

    background:#020617;

}

::-webkit-scrollbar-thumb{

    background:
        linear-gradient(
            to bottom,
            #6366f1,
            #8b5cf6,
            #a855f7
        );

    border-radius:999px;

    border:3px solid #020617;

    box-shadow:
        0 0 15px rgba(139,92,246,.4);

}

::-webkit-scrollbar-thumb:hover{

    background:
        linear-gradient(
            to bottom,
            #818cf8,
            #a78bfa,
            #c084fc
        );

}
html{

    scrollbar-width:thin;

    scrollbar-color:#7c3aed #020617;

}
</style>