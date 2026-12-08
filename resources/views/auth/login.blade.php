<!DOCTYPE html>
<html lang="pt-br"
    class="dark">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Sowdin • Login</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script defer
        src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js">
    </script>

</head>

<body class="min-h-screen overflow-hidden bg-[#070B14] relative">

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
    <div class="relative z-10 min-h-screen
                flex items-center justify-center
                px-4 py-10">

        <div class="w-full max-w-6xl
                    grid lg:grid-cols-2
                    rounded-3xl overflow-hidden
                    shadow-2xl border border-white/10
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
        
                flex items-center justify-center
                overflow-hidden">

                            <img
                                src="{{ asset('images/Icone.png') }}"
                                class="w-12 h-12 object-contain"
                                alt="ContaZen">

                        </div>

                        <div>

                            <h1 class="text-xl font-black text-white">
                                Sowdin
                            </h1>

                            <p class="text-white/70 text-sm">
                                Finanças com equilíbrio
                            </p>

                        </div>

                    </div>

                    <div class="mt-16">

                        <h2 class="text-5xl font-bold leading-tight">

                            Controle financeiro
                            inteligente
                            para sua vida.

                        </h2>

                        <p class="mt-6 text-indigo-100 text-lg leading-relaxed">

                            Organize despesas, cartões,
                            receitas e acompanhe tudo
                            em tempo real.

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
                            Transações
                        </div>
                    </div>

                    <div class="bg-white/10 rounded-2xl p-4">
                        <div class="text-3xl font-bold">
                            99%
                        </div>

                        <div class="text-sm text-indigo-100">
                            Performance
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

            <!-- 🔐 LOGIN -->
            <div class="bg-[#0F172A]/90
            backdrop-blur-2xl
            p-8 md:p-14">

                <!-- mobile logo -->
                <div class="lg:hidden text-center mb-10">

                    <!-- LOGO -->
                    <div class="flex items-center justify-center">
        <img
            src="{{ asset('images/sowdin_logo.png') }}"
            alt="Sowdin"
            class="w-40 sm:w-44 md:w-48
                   h-auto
                   object-contain
                   drop-shadow-[0_8px_20px_rgba(59,130,246,0.18)]"
        >
    </div>

    <p class="mt-5
              text-sm md:text-base
              font-medium
              tracking-wide
              text-slate-400
              text-center">
        Seu controle financeiro inteligente.
    </p>
                    
                </div>
                <div class="max-w-md mx-auto">

                    <div class="mb-10">

                        <h2 class="text-4xl font-bold text-white">
                            Entrar
                        </h2>

                        <p class="text-gray-400 mt-2">
                            Acesse sua conta para continuar
                        </p>

                    </div>

                    <!-- 🚨 ERROR -->
                    @if($errors->any())

                    <div class="mb-6
                                bg-red-500/10
                                border border-red-500/20
                                text-red-200
                                rounded-2xl
                                p-4">

                        <div class="font-semibold">
                            ❌ Credenciais inválidas
                        </div>

                        <div class="text-sm mt-1 text-red-200/70">
                            Verifique e-mail e senha.
                        </div>

                    </div>

                    @endif

                    <!-- FORM -->
                    <form method="POST"
                        action="{{ route('login') }}"
                        class="space-y-5"
                        x-data="{ show: false, loading: false }">

                        @csrf

                        <!-- EMAIL -->
                        <div>

                            <label class="text-sm text-gray-300">
                                E-mail
                            </label>

                            <input
                                type="email"
                                name="email"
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

                        <!-- SENHA -->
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

                        <!-- REMEMBER -->
                        <div class="flex justify-between items-center text-sm">

                            <label class="flex items-center gap-2 text-gray-400">

                                <input type="checkbox"
                                    class="rounded border-gray-600">

                                Lembrar-me

                            </label>

                            <a href="#"
                                class="text-indigo-400 hover:text-indigo-300">

                                Esqueceu a senha?

                            </a>

                        </div>

                        <!-- BOTÃO -->
                        <button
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
                                Entrar
                            </span>

                            <span x-show="loading"
                                class="animate-pulse">
                                Carregando...
                            </span>

                        </button>

                    </form>

                    <!-- REGISTER -->
                    <div class="mt-8 text-center text-gray-400 text-sm">

                        Não possui conta?

                        <a href="{{ route('register') }}"
                            class="text-indigo-400 hover:text-indigo-300 font-medium">

                            Criar conta

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</body>

</html>