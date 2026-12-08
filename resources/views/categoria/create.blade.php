@extends('layouts.app')
@section('content')

<title>Cadastrar Categoria</title>

<script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

      <div class="bg-white shadow-xl rounded-xl p-8 w-full max-w-lg">

            <h1 class="text-2xl font-bold text-gray-700 mb-6 text-center">

                  Cadastrar Categoria

            </h1>

            <form action="{{ route('app.categories.store') }}" method="POST">

                  @csrf

                  <!-- Nome -->
                  <div class="mb-5">

                        <label class="block text-gray-600 font-medium mb-2">

                              Nome

                        </label>

                        <input type="text" name="name" id="name" value="{{ old('name') }}"
                              class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                              placeholder="Digite o nome da categoria"
                              required>

                  </div>

                  <!-- Descrição -->

                  <div class="mb-6">

                        <label class="block text-gray-600 font-medium mb-2">

                              Descrição

                        </label>

                        <textarea
                              name="description" id="description" value="{{ old('description') }}"
                              rows="4"
                              class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                              placeholder="Descrição da categoria (opcional)"></textarea>

                  </div>

                  <!-- Botões -->

                  <div class="flex justify-between">

                        <a href="{{ route('app.categories.index') }}"
                              class="bg-gray-400 text-white px-5 py-2 rounded-lg hover:bg-gray-500">

                              Voltar

                        </a>

                        <button type="submit"
                              class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">

                              Salvar

                        </button>

                  </div>

            </form>

      </div>

</body>

</html>
@stop