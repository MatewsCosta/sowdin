<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Sowdin • Seu Dinheiro, suas Escolhas, Seu Futuro</title>

    <!-- TAILWIND -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- FONT -->
    <link rel="preconnect"
        href="https://fonts.googleapis.com">

    <link rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <style>
        * {
            scroll-behavior: smooth;
        }

        body {

            font-family: 'Inter', sans-serif;

            background:
                radial-gradient(circle at top,
                    rgba(99, 102, 241, .15),
                    transparent 30%),
                #020617;

            overflow-x: hidden;

        }

        /* SCROLL */

        ::-webkit-scrollbar {

            width: 10px;

        }

        ::-webkit-scrollbar-thumb {

            background: #312e81;

            border-radius: 999px;

        }

        /* GLASS */

        .glass {

            background: rgba(255, 255, 255, .05);

            backdrop-filter: blur(20px);

            border: 1px solid rgba(255, 255, 255, .08);

        }

        /* CARD */

        .feature-card {

            background:
                linear-gradient(135deg,
                    rgba(255, 255, 255, .06),
                    rgba(255, 255, 255, .03));

            border: 1px solid rgba(255, 255, 255, .06);

            backdrop-filter: blur(20px);

            transition: all .35s ease;

        }

        .feature-card:hover {

            transform: translateY(-8px);

            box-shadow:
                0 20px 60px rgba(99, 102, 241, .18);

            border-color:
                rgba(99, 102, 241, .25);

        }

        /* BUTTON */

        .btn-primary {

            background:
                linear-gradient(to right,
                    #6366f1,
                    #8b5cf6);

            box-shadow:
                0 20px 50px rgba(99, 102, 241, .35);

        }

        .btn-primary:hover {

            transform: translateY(-2px) scale(1.02);

        }

        /* GLOW */

        .hero-glow {

            position: absolute;

            width: 900px;
            height: 900px;

            background:
                radial-gradient(circle,
                    rgba(99, 102, 241, .22),
                    transparent 70%);

            filter: blur(80px);

            border-radius: 999px;

            top: -250px;
            right: -250px;

        }

        /* GRID */

        .dashboard-grid {

            background-image:
                linear-gradient(rgba(255, 255, 255, .03) 1px,
                    transparent 1px),
                linear-gradient(90deg,
                    rgba(255, 255, 255, .03) 1px,
                    transparent 1px);

            background-size: 40px 40px;

        }
    </style>

</head>

<body class="text-white">


    <!-- NAVBAR -->

    <header class="fixed top-0 left-0 w-full z-50">

        <div class="max-w-7xl mx-auto px-6 py-5">

            <div class="glass

                    rounded-3xl

                    px-6 py-4

                    flex items-center
                    justify-between">

                <!-- LOGO -->
                <div class="flex items-center gap-4">

                    <div class="w-19 h-12
                            rounded-2xl
                            flex items-center
                            justify-center

                            text-2xl">




                    </div>

                    <div>

                        <h1 class="text-xl font-black">
                            <img
                                src="{{ asset('images/logo.png') }}"
                                class="w-19 h-12 object-contain"
                                alt="StraZen">

                        </h1>

                        <p class="text-sm
          mt-0
          text-slate-400
          font-medium
          tracking-wide">
                            Seu Dinheiro, Suas Escolhas, Seu Futuro.
                        </p>

                    </div>

                </div>

                <!-- MENU -->
                <nav class="hidden lg:flex items-center gap-10">

                    <a href="#features"
                        class="text-gray-300 hover:text-white transition">

                        Recursos

                    </a>

                    <a href="#dashboard"
                        class="text-gray-300 hover:text-white transition">

                        Dashboard

                    </a>

                    <a href="#metas"
                        class="text-gray-300 hover:text-white transition">

                        Metas

                    </a>

                    <a href="#investimentos"
                        class="text-gray-300 hover:text-white transition">

                        Investimentos

                    </a>

                </nav>

                <!-- BUTTONS -->
                <div class="flex items-center gap-4">

                    <a href="/login"

                        class="hidden md:flex

                          px-5 py-3

                          rounded-2xl

                          bg-white/5

                          border border-white/10

                          hover:bg-white/10

                          transition-all">

                        Entrar

                    </a>

                    <a href="/register"

                        class="btn-primary

                          px-6 py-3

                          rounded-2xl

                          font-bold

                          transition-all duration-300">

                        Criar conta

                    </a>

                </div>

            </div>

        </div>

    </header>


    <!-- HERO -->

    <section class="relative overflow-hidden">

        <!-- GLOW -->
        <div class="hero-glow"></div>

        <div class="max-w-7xl mx-auto

                px-6

                pt-40 pb-28

                grid lg:grid-cols-2
                gap-20
                items-center">

            <!-- LEFT -->
            <div>

                <!-- BADGE -->
                <div class="inline-flex items-center gap-2

                        px-4 py-2

                        rounded-full

                        glass

                        text-indigo-200

                        text-sm font-semibold">

                    🚀 Plataforma financeira

                </div>

                <!-- TITLE -->
                <h1 class="mt-8

                       text-5xl md:text-7xl

                       font-black

                       leading-[0.95]

                       tracking-tight">

                    Construa patrimônio
                    com inteligência.

                </h1>

                <!-- DESC -->
                <p class="mt-8

                      text-xl

                      leading-relaxed

                      text-gray-300

                      max-w-2xl">

                    Organize receitas,
                    despesas, investimentos,
                    cartões e metas financeiras
                    em uma experiência moderna,
                    elegante e poderosa.

                </p>

                <!-- BUTTONS -->
                <div class="flex flex-wrap gap-5 mt-10">

                    <a href="/register"

                        class="btn-primary

                          px-8 py-4

                          rounded-2xl

                          font-bold

                          transition-all duration-300">

                        Criar conta grátis

                    </a>

                    <a href="#features"

                        class="px-8 py-4

                          rounded-2xl

                          glass

                          hover:bg-white/10

                          transition-all">

                        Explorar recursos

                    </a>

                </div>

                <!-- STATS -->
                <div class="grid grid-cols-3 gap-5 mt-14">

                    <div class="glass rounded-3xl p-5">

                        <div class="text-3xl font-black
                                text-indigo-400">

                            10k+

                        </div>

                        <div class="text-sm text-gray-400 mt-2">

                            Usuários

                        </div>

                    </div>

                    <div class="glass rounded-3xl p-5">

                        <div class="text-3xl font-black
                                text-green-400">

                            R$50M

                        </div>

                        <div class="text-sm text-gray-400 mt-2">

                            Gerenciados

                        </div>

                    </div>

                    <div class="glass rounded-3xl p-5">

                        <div class="text-3xl font-black
                                text-pink-400">

                            99.9%

                        </div>

                        <div class="text-sm text-gray-400 mt-2">

                            Disponibilidade

                        </div>

                    </div>

                </div>

            </div>

            <!-- DASHBOARD -->
            <div id="dashboard"
                class="relative">

                <!-- GLOW -->
                <div class="absolute inset-0

                        bg-indigo-500/20

                        blur-3xl

                        rounded-full">
                </div>

                <!-- MOCKUP -->
                <div class="relative

                        rounded-[36px]

                        overflow-hidden

                        border border-white/10

                        glass

                        shadow-[0_30px_80px_rgba(0,0,0,.45)]">

                    <!-- TOP -->
                    <div class="flex items-center gap-3

                            px-6 py-5

                            border-b border-white/5">

                        <div class="w-3 h-3 rounded-full bg-red-400"></div>
                        <div class="w-3 h-3 rounded-full bg-yellow-400"></div>
                        <div class="w-3 h-3 rounded-full bg-green-400"></div>

                    </div>

                    <!-- CONTENT -->
                    <div class="dashboard-grid p-8">

                        <!-- KPI -->
                        <div class="grid grid-cols-3 gap-4">

                            <div class="glass rounded-3xl p-5">

                                <div class="text-sm text-gray-400">

                                    Receitas

                                </div>

                                <div class="text-2xl font-black
                                        text-green-400 mt-3">

                                    R$ 18k

                                </div>

                            </div>

                            <div class="glass rounded-3xl p-5">

                                <div class="text-sm text-gray-400">

                                    Investimentos

                                </div>

                                <div class="text-2xl font-black
                                        text-indigo-400 mt-3">

                                    R$ 92k

                                </div>

                            </div>

                            <div class="glass rounded-3xl p-5">

                                <div class="text-sm text-gray-400">

                                    Metas

                                </div>

                                <div class="text-2xl font-black
                                        text-pink-400 mt-3">

                                    82%

                                </div>

                            </div>

                        </div>

                        <!-- GRAPH -->
                        <div class="mt-8

                                rounded-[32px]

                                glass

                                p-8">

                            <div class="flex items-end gap-4 h-52">

                                <div class="w-full
                                        bg-indigo-500/40
                                        rounded-t-3xl"
                                    style="height:40%">
                                </div>

                                <div class="w-full
                                        bg-indigo-500/50
                                        rounded-t-3xl"
                                    style="height:60%">
                                </div>

                                <div class="w-full
                                        bg-indigo-500/70
                                        rounded-t-3xl"
                                    style="height:80%">
                                </div>

                                <div class="w-full
                                        bg-pink-500/80
                                        rounded-t-3xl"
                                    style="height:100%">
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- FEATURES -->

    <section id="features"
        class="py-28">

        <div class="max-w-7xl mx-auto px-6">

            <!-- TITLE -->
            <div class="text-center max-w-3xl mx-auto">

                <div class="inline-flex items-center gap-2

                        px-4 py-2

                        rounded-full

                        glass

                        text-indigo-300

                        text-sm font-semibold">

                    ⚡ Recursos inteligentes

                </div>

                <h2 class="mt-6

                       text-4xl md:text-5xl

                       font-black">

                    Tudo para dominar
                    sua vida financeira

                </h2>

                <p class="mt-6 text-xl text-gray-400">

                    Uma experiência moderna
                    focada em crescimento patrimonial.

                </p>

            </div>

            <!-- GRID -->
            <div class="grid md:grid-cols-2 xl:grid-cols-4 gap-8 mt-20">

                <!-- CARD -->
                <div class="feature-card rounded-[32px] p-8">

                    <div class="text-5xl">

                        📊

                    </div>

                    <h3 class="text-2xl font-black mt-6">

                        Dashboard

                    </h3>

                    <p class="text-gray-400 mt-4 leading-relaxed">

                        Visualize receitas,
                        despesas e evolução financeira
                        em tempo real.

                    </p>

                </div>

                <!-- CARD -->
                <div class="feature-card rounded-[32px] p-8">

                    <div class="text-5xl">

                        💳

                    </div>

                    <h3 class="text-2xl font-black mt-6">

                        Cartões

                    </h3>

                    <p class="text-gray-400 mt-4 leading-relaxed">

                        Controle limites,
                        parcelas e faturas
                        com inteligência.

                    </p>

                </div>

                <!-- CARD -->
                <div class="feature-card rounded-[32px] p-8">

                    <div class="text-5xl">

                        📈

                    </div>

                    <h3 class="text-2xl font-black mt-6">

                        Investimentos

                    </h3>

                    <p class="text-gray-400 mt-4 leading-relaxed">

                        Simule crescimento patrimonial
                        e acompanhe evolução.

                    </p>

                </div>

                <!-- CARD -->
                <div class="feature-card rounded-[32px] p-8">

                    <div class="text-5xl">

                        🎯

                    </div>

                    <h3 class="text-2xl font-black mt-6">

                        Metas

                    </h3>

                    <p class="text-gray-400 mt-4 leading-relaxed">

                        Conecte investimentos
                        às suas metas financeiras.

                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- CTA -->

    <section class="py-28">

        <div class="max-w-5xl mx-auto px-6">

            <div class="relative overflow-hidden

                    rounded-[40px]

                    glass

                    p-10 md:p-20

                    text-center">

                <!-- GLOW -->
                <div class="absolute inset-0

                        bg-gradient-to-r
                        from-indigo-500/10
                        to-purple-500/10

                        blur-3xl">
                </div>

                <div class="relative z-10">

                    <div class="text-6xl">

                        🚀

                    </div>

                    <h2 class="mt-8

                           text-4xl md:text-6xl

                           font-black

                           leading-tight">

                        Comece hoje
                        sua evolução financeira

                    </h2>

                    <p class="mt-6

                          text-xl

                          text-gray-300

                          max-w-2xl mx-auto">

                        O ContaZen foi criado
                        para transformar organização
                        financeira em crescimento patrimonial.

                    </p>

                    <a href="/register"

                        class="inline-flex items-center gap-3

                          mt-10

                          px-10 py-5

                          rounded-2xl

                          btn-primary

                          font-bold

                          transition-all duration-300">

                        Criar conta grátis

                        <span>

                            →

                        </span>

                    </a>

                </div>

            </div>

        </div>

    </section>


    <!-- FOOTER -->

    <footer class="border-t border-white/5">

        <div class="max-w-7xl mx-auto px-6 py-10">

            <div class="flex flex-col lg:flex-row
                    items-center
                    justify-between gap-8">

                <!-- LEFT -->
                <div class="flex items-center gap-4">

                    <div class="w-19 h-12

                            rounded-2xl

                

                            flex items-center
                            justify-center">

                

                    </div>

                    <div>

                        <div class="font-black text-lg">

                             <img
                                src="{{ asset('images/logo.png') }}"
                                class="w-19 h-12 object-contain"
                                alt="StraZen">


                        </div>

                        <div class="text-sm text-gray-500">

                            Controle Financeiro Inteligente

                        </div>

                    </div>

                </div>

                <!-- LINKS -->
                <div class="flex flex-wrap items-center gap-8">

                    <a href="#"
                        class="text-gray-400 hover:text-white transition">

                        Privacidade

                    </a>

                    <a href="#"
                        class="text-gray-400 hover:text-white transition">

                        Termos

                    </a>

                    <a href="#"
                        class="text-gray-400 hover:text-white transition">

                        Suporte

                    </a>

                </div>

                <!-- COPY -->
                <div class="text-gray-500 text-sm">

                    © 2026 Sowdin — Todos os direitos reservados

                </div>

            </div>

        </div>

    </footer>

</body>

</html>