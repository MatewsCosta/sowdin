
Criar a estrura backed da cada tababela

php artisan make:model investment_transactions
php artisan make:controller Investment 
php artisan make:class Repositories/CategoryRepository
php artisan make:request StoreCategoryRequest


ADD
composer require smalot/pdfparser
composer require maatwebsite/excel

prontpt
{
 Faça view edit com essas caracteristicas, conseque me supreender ?
💰 Campo valor com máscara tipo Nubank
⚡ Select com busca (Tom Select)
📊 Preview da despesa em tempo real
🌙 Dark mode
📱 Versão mobile perfeita
}

📊 Dashboard estilo Power BI
💳 Fatura automática de cartão
📈 Gráficos interativos
🔔 Notificações inteligentes


🚀 Próximo nível (forte recomendação)

Posso evoluir isso para:

📊 Gráfico estilo Power BI (Chart.js)
📈 Evolução mensal automática
💰 Receita vs Despesa
📅 Calendário financeiro
🧠 Insights inteligentes (IA)

Só falar: “quero dashboard completo financeiro” 😄

✔ Visual moderno e limpo
✔ Dark mode automático 🌙
✔ Filtros inteligentes
✔ Total dinâmico
✔ Tabela elegante
✔ Responsivo (mobile perfeito 📱)
✔ Preparado para AJAX (Alpine)



Posso te entregar:

🎨 Tema personalizado (cores da sua marca)
📊 Dashboard completo com gráfico
💎 UI nível SaaS premium
📱 Versão mobile tipo app

Só falar: “quero UI nível Nubank” 😄

🧠 insights automáticos
📊 gráfico com porcentagem
💸 alerta de gasto alto
📈 previsão financeira



Como extrau a tabela  de preço usando scrap no meu sistema
https://epedidos.nazaria.com.br/
User: 38263271000102-web
passord: 38263271000102


{'InResultId': 1, 'ExecutionGuid': '00000000-0000-0000-0000-000000000000', 'Tabela': 1, 'Descricao': 'Tabela Nazaria Geral', 'ValidadeInicial@odata.type': '#DateTimeOffset', 'ValidadeInicial': '2026-04-11T00:00:00-03:00', 'ValidadeFinal@odata.type': '#DateTimeOffset', 'ValidadeFinal': '2026-04-11T00:00:00-03:00', 'PedidoMinimo': 0, 'LOJA@odata.type': '#Decimal', 'LOJA': 532916, 'Imagem': '05de9edb-b37f-485e-bbd8-21c14b57ad25.jpg', 'ImagemNomeOriginal': 'nazaria_logo.jpg', 'Ordem': 0, 'IdImagem': 5}


URL: https://nazaria.cosmospro.com.br/odata/odata/CustomViews(Name='Mmc_config_pagina_imagens')/ExecuteAndReceiveData()
METHOD: POST
HEADERS: {'sec-ch-ua-platform': '"Windows"', 'authorization': 'Bearer eyJhbGciOiJSUzI1NiIsImtpZCI6IjUzQTk0RkM4MTg4Qzg3NkE5Njk2Mzg1QjU4NTUxQzg4OTYxNDE0RDdSUzI1NiIsInR5cCI6ImF0K2p3dCIsIng1dCI6IlU2bFB5QmlNaDJxV2xqaGJXRlVjaUpZVUZOYyJ9.eyJuYmYiOjE3NzU5NTg2ODAsImV4cCI6MTc3NTk2MjI4MCwiaXNzIjoiaHR0cHM6Ly9hdXRoLmNvc21vc3Byby5jb20uYnIiLCJhdWQiOiJodHRwczovL2F1dGguY29zbW9zcHJvLmNvbS5ici9yZXNvdXJjZXMiLCJjbGllbnRfaWQiOiJFUGVkaWRvcyIsInN1YiI6IjQ5NDE5NiIsImF1dGhfdGltZSI6MTc3NTk1ODY4MCwiaWRwIjoibG9jYWwiLCJMb2dpblNlc3Npb25JRCI6ImU1YjBiYWI1LWFlNGQtNGVhNi05OWRmLWM2MGFiMDIyYWQ5ZiIsIk5hbWUiOiIzODI2MzI3MTAwMDEwMi13ZWIiLCJGcmllbmRseU5hbWUiOiJLQVJJTkEgR09OQ0FMVkVTIERPIE5BU0NJTUVOVE8gKFBFRElET1MgV0VCKSIsIlByb2ZpbGUiOiIyIiwiSm9iUm9sZSI6IjgzIiwiV2Vla2VuZFNjYWxlIjoiMSIsIlVzZXJQaWN0dXJlIjoicGxhY2Vob2xkZXIucG5nIiwiSW5pdGlhbHMiOiJLVyIsIlVzZXJJZGVudGlmaWNhdGlvbkNoYXQiOiJUSWQtMTAwMjU6VUlkLTQ5NDE5NiIsIlVzZXJDaGF0U2lnbmF0dXJlIjoiYjY2MjJhNmYxMDk4OTJjMDU4YjIzYTM5MzdiZmU0NTUxYTQwNzk3MWM3M2U4Yjc0NmJmZTI3OWY3YTVlNWRiNCIsInJvbGUiOiJ1c2VyIiwiVGVuYW50SWQiOiIxMDAyNSIsIkxvZ28iOiJmOWFhODJiNS0zNThmLTQ4YzItYjM2MS02Yjk3NmU2ZDk2MWMucG5nIiwiSWNvbiI6ImZjNzFlMTg0LTQzNDktNGU1ZS1hMWIwLWU3OTViYmIxOGUxOC5wbmciLCJCYWNrZ3JvdW5kSW1hZ2UiOiIiLCJNYWluQ29sb3IiOiIjMmMzNTYzIiwiRm9udENvbG9yIjoiI2ZmZmZmZiIsIlRlbmFudE5hbWUiOiJOYXrDoXJpYSBEaXN0cmlidWlkb3JhIiwiVGVuYW50S2V5IjoiQlpQIiwiQnJhbmNoIjoiIiwiZW1haWwiOiJzYW1wYWlvbXVjYW1ibzAyQGdtYWlsLmNvbSIsIkRpc2FibGVkRGlnaXRhbFRpbWVNb2JpbGUiOiJGYWxzZSIsIlRlbmFudERvbWFpbiI6Im5hemFyaWEiLCJBc3NvY2lhdGVkVGVuYW50cyI6WyJuYXphcmlhIl0sIlRlbmFudE1pZ3JhdGVkIjoiVHJ1ZSIsImlhdCI6MTc3NTk1ODY4MCwic2NvcGUiOlsiQ29zbW9zUHJvV2ViQXBpIiwib3BlbmlkIiwicHJvZmlsZSIsIldFQkFQSVBPUlRBTCIsIm9mZmxpbmVfYWNjZXNzIl0sImFtciI6WyJwd2QiXX0.Oul9NwF7jPqU_TGOiurbDAOuWN2qd3ArwiaB8T-cy1PCe2jFobj_DkANC2SI7q9COXeKfNrknC8nN00hDL-Mb6iJRStG9mt5a-3xXrYoytGZYFoS2fROaTD8SHebCWkj4X2lrlYJr_0DTGfUwiXJXlECoM0YfxQMN1lMC-D5ZhwUtRqqNPdPAnwpcZVJko0p8gHWVsVNZJ9tqE06HTXMXG4NKZ0l9nOwQUA7xUFnpiATGHkzegTV7ZoG1nRqFnjvwGNinVXgMgtQ0w6RQT2yge8_nkXzcpySBl24CH26y7roFTUoZpYrWW7dStCWGnuun7ZATEExfjBXH9XezJYImQ', 'referer': 'https://epedidos.nazaria.com.br/', 'sec-ch-ua': '"Chromium";v="145", "Not:A-Brand";v="99"', 'api-version': '1', 'sec-ch-ua-mobile': '?0', 'user-agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'content-type': 'application/json'}
POST DATA: {}
', 'referer': 'https://epedidos.nazaria.com.br/', 'sec-ch-ua': '"Chromium";v="145", "Not:A-Brand";v="99"', 'api-version': '1', 'sec-ch-ua-mobile': '?0', 'user-agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'content-type': 'application/json'}


orderby
Ordem%20asc
________________

Request Payloand
{Parameters: {EAN: "7896004713182"}}
Parameters
: 
{EAN: "7896004713182"}
EAN
: 
"7896004713182"

Preview
{@odata.context: "https://nazaria.cosmospro.com.br/odata/$metadata#CustomViewDataRows", value: []}
@odata.context
: 
"https://nazaria.cosmospro.com.br/odata/$metadata#CustomViewDataRows"
value
: 
[]

Response 
{
    "@odata.context": "https://nazaria.cosmospro.com.br/odata/$metadata#CustomViewDataRows",
    "value": []
}

Cookies
ROUTEID	05a1766da22d18e962f1cd5c60



nazaria.cosmospro.com.br
:method
POST
:path
/odata/odata/CustomViews(Name='EPEDIDOS_WEB_IMAGENS_PRODUTOS_GRID')/ExecuteAndReceiveData()?orderby=Ordem%20asc
:scheme
https
accept
*/*
accept-encoding
gzip, deflate, br, zstd
accept-language
pt-BR,pt;q=0.9,en-US;q=0.8,en;q=0.7
api-version
1
authorization
Bearer eyJhbGciOiJSUzI1NiIsImtpZCI6IjUzQTk0RkM4MTg4Qzg3NkE5Njk2Mzg1QjU4NTUxQzg4OTYxNDE0RDdSUzI1NiIsInR5cCI6ImF0K2p3dCIsIng1dCI6IlU2bFB5QmlNaDJxV2xqaGJXRlVjaUpZVUZOYyJ9.eyJuYmYiOjE3NzU5NTg4NzQsImV4cCI6MTc3NTk2MjQ3NCwiaXNzIjoiaHR0cHM6Ly9hdXRoLmNvc21vc3Byby5jb20uYnIiLCJhdWQiOiJodHRwczovL2F1dGguY29zbW9zcHJvLmNvbS5ici9yZXNvdXJjZXMiLCJjbGllbnRfaWQiOiJFUGVkaWRvcyIsInN1YiI6IjQ5NDE5NiIsImF1dGhfdGltZSI6MTc3NTk1ODg3MywiaWRwIjoibG9jYWwiLCJMb2dpblNlc3Npb25JRCI6IjkzMTY1ZjgyLThiZjItNGMzZS1hOWU2LTAzOTk3Y2M1ZjQ5MCIsIk5hbWUiOiIzODI2MzI3MTAwMDEwMi13ZWIiLCJGcmllbmRseU5hbWUiOiJLQVJJTkEgR09OQ0FMVkVTIERPIE5BU0NJTUVOVE8gKFBFRElET1MgV0VCKSIsIlByb2ZpbGUiOiIyIiwiSm9iUm9sZSI6IjgzIiwiV2Vla2VuZFNjYWxlIjoiMSIsIlVzZXJQaWN0dXJlIjoicGxhY2Vob2xkZXIucG5nIiwiSW5pdGlhbHMiOiJLVyIsIlVzZXJJZGVudGlmaWNhdGlvbkNoYXQiOiJUSWQtMTAwMjU6VUlkLTQ5NDE5NiIsIlVzZXJDaGF0U2lnbmF0dXJlIjoiYjY2MjJhNmYxMDk4OTJjMDU4YjIzYTM5MzdiZmU0NTUxYTQwNzk3MWM3M2U4Yjc0NmJmZTI3OWY3YTVlNWRiNCIsInJvbGUiOiJ1c2VyIiwiVGVuYW50SWQiOiIxMDAyNSIsIkxvZ28iOiJmOWFhODJiNS0zNThmLTQ4YzItYjM2MS02Yjk3NmU2ZDk2MWMucG5nIiwiSWNvbiI6ImZjNzFlMTg0LTQzNDktNGU1ZS1hMWIwLWU3OTViYmIxOGUxOC5wbmciLCJCYWNrZ3JvdW5kSW1hZ2UiOiIiLCJNYWluQ29sb3IiOiIjMmMzNTYzIiwiRm9udENvbG9yIjoiI2ZmZmZmZiIsIlRlbmFudE5hbWUiOiJOYXrDoXJpYSBEaXN0cmlidWlkb3JhIiwiVGVuYW50S2V5IjoiQlpQIiwiQnJhbmNoIjoiIiwiZW1haWwiOiJzYW1wYWlvbXVjYW1ibzAyQGdtYWlsLmNvbSIsIkRpc2FibGVkRGlnaXRhbFRpbWVNb2JpbGUiOiJGYWxzZSIsIlRlbmFudERvbWFpbiI6Im5hemFyaWEiLCJBc3NvY2lhdGVkVGVuYW50cyI6WyJuYXphcmlhIl0sIlRlbmFudE1pZ3JhdGVkIjoiVHJ1ZSIsImlhdCI6MTc3NTk1ODg3NCwic2NvcGUiOlsiQ29zbW9zUHJvV2ViQXBpIiwib3BlbmlkIiwicHJvZmlsZSIsIldFQkFQSVBPUlRBTCIsIm9mZmxpbmVfYWNjZXNzIl0sImFtciI6WyJwd2QiXX0.Jn8v64V90AZXHXY8tKEN8k7pZqMhZJSYxtfNhymWpBzOKr8ptU9LhZYSj02wtnAQgWQGXu7alEeGRipvC30n3J4dA89715wHTysPaRDdh7Pqh22RfFofmqa9Y86ZiaEKZAFn9QJvgF4nvYtyW7CQt421xmB0xqyBA71Ylk4sSSq2eFYLwUyd9KVVb0xB6GqsmqX1d4K5y15GeDbhM9pB7db45PYYPlYdfzSBksMcpNLcSxRL-2uL7i-GBgjNtJfAshtokaurCT8WgW9gAQtN80An7boxRXrOj0Ro8a_kl1FB2J7BTnsDuKn-yr1qbW9oo48Le_NYbunU0IoX7eldUA


Detalhe importante a Api não tras todos os produtos de uma fez, são veitas varias requisições tras individuamente pelo ena 


Tenho duas tabelas de preço NZA, PAN e Result quero fazer uma contaçao .
Preço final na tabela NZA esta na coluna J
Preço o ena na tabela NZA esta na coluna c
Preço final na tabela PAN esta na coluna J
Preço o ena na tabela PAN esta na coluna B

quero quer tabela result aparaça os produtos NZA ganha (Preço Menor) e os Produtos PAN ganha ( Preço menor ) e o que são iguais e qual a difença em R$ em cada produto 
Qual formula excel posso usar




🚀 VISÃO DO PRODUTO

Hoje o usuário:

✔ controla receitas
✔ controla despesas
✔ acompanha investimentos

🚀 O QUE FALTA?

O usuário ainda NÃO sabe:

“Estou chegando onde quero?”
💎 A ÁREA DE METAS RESOLVE ISSO

Ela conecta:

sonhos
patrimônio
investimentos
planejamento financeiro
🚀 CONCEITO CENTRAL
🎯 META FINANCEIRA

Uma meta representa:

um objetivo financeiro futuro
💡 EXEMPLOS
Meta	Valor
Reserva de emergência	R$ 30.000
Viagem	R$ 15.000
Casa própria	R$ 120.000
Aposentadoria	R$ 1.000.000
Novo carro	R$ 80.000
🚀 O DIFERENCIAL DO CONTAZEN

Você NÃO terá apenas:

“guardar dinheiro”

Você terá:

engenharia patrimonial inteligente
🚀 COMO FUNCIONARIA
🧠 1. CRIAR META

Usuário informa:

Campo	Exemplo
Nome	Casa própria
Valor alvo	120.000
Prazo	60 meses
Prioridade	Alta
Categoria	Patrimônio
Cor	Roxo
Ícone	🏠
🧠 2. ASSOCIAR INVESTIMENTOS

Usuário escolhe:

quais investimentos ajudam essa meta
💡 EXEMPLO
Meta:
Casa própria
Associados:

✔ Tesouro Selic
✔ CDB Nubank
✔ ETF IVVB11

🚀 3. O SISTEMA CALCULA
📈 Projeção futura

Com base:

aporte mensal
rentabilidade
prazo
crescimento composto
💎 O CONTAZEN MOSTRA
🎯 Progresso
R$ 42.000 / R$ 120.000
35%
⏳ Tempo estimado
Faltam 3 anos e 2 meses
🚨 Cenário de risco
Na taxa atual você NÃO atingirá a meta.
🚀 Sugestão IA
Aumente R$ 350/mês para atingir no prazo.
🚀 ESTRUTURA DO SISTEMA
🧩 ENTIDADES
1️⃣ goals

Tabela principal.

Campos
Campo	Tipo
id	bigint
user_id	fk
nome	string
descricao	text
valor_meta	decimal
valor_atual	decimal
prazo	date
prioridade	enum
categoria	string
cor	string
icone	string
status	ativo/concluida
created_at	timestamp
2️⃣ goal_investments

Pivot.

Relação
meta ↔ investimentos
Campos
Campo	Tipo
goal_id	fk
investment_id	fk
percentual	decimal
🚀 EXEMPLO
Meta
Aposentadoria

usa:

Investimento	Peso
ETF	50%
Tesouro IPCA	30%
Bitcoin	20%
🚀 DASHBOARD DE METAS

Aqui está o OURO do sistema.

🎯 CARD DA META
Exemplo
🏠 Casa própria
R$ 42.000 / R$ 120.000

███████░░░░░░░░ 35%

⏳ 3 anos restantes
📈 +12% ao ano
🚀 Dentro do prazo
🚀 COMPONENTES IMPORTANTES
📈 Simulador

Usuário altera:

aporte
prazo
rentabilidade

e vê:

“Quando atinjo?”

em tempo real.

🔥 IA FINANCEIRA

O diferencial do ContaZen.

🤖 IA ANALISA
Detecta:

✔ metas inviáveis
✔ investimentos inadequados
✔ excesso de risco
✔ prazo incompatível

🤖 IA SUGERE
Exemplo
Seu objetivo exige R$ 1.250/mês.
Hoje você investe R$ 700.

Aumente:
+R$ 550/mês
ou
+2 anos de prazo.
🚀 SCORE DE SAÚDE DA META

Algo MUITO poderoso.

💎 EXEMPLO
Meta Health Score
92/100
O cálculo considera:

✔ consistência
✔ aportes
✔ risco
✔ volatilidade
✔ distância do objetivo

🚀 RECURSO ABSURDAMENTE BOM
🧠 “AUTO VINCULAR”

A IA detecta:

Esse investimento parece ser da meta:
Reserva de emergência
🚀 RECURSO PREMIUM
🔮 Cenários
Conservador
Moderado
Agressivo
O usuário vê:
Cenário	Data
Conservador	2034
Moderado	2031
Agressivo	2029
🚀 GAMIFICAÇÃO

Isso aumenta retenção MUITO.

💎 ELEMENTOS

✔ barra de progresso
✔ conquistas
✔ streaks
✔ níveis financeiros
✔ milestones

EXEMPLO
🏆 Primeiros R$ 10.000
🚀 DIFERENCIAL COMPETITIVO

Hoje:

App	Tem
Mobills	❌
Organizze	❌
Nubank	❌
Inter	❌
Kinvo	parcial
🚀 O CONTAZEN PODERIA TER

✔ metas + investimentos + IA
✔ engenharia patrimonial
✔ previsão financeira
✔ planejamento de vida

🚀 EXPERIÊNCIA PREMIUM
HOME
Bom dia, Mateus 👋

Você está:
72% mais próximo da sua liberdade financeira.
🚀 VISÃO ESTRATÉGICA

O módulo de metas deve ser:

o cérebro emocional do SaaS

Porque pessoas:

❌ não investem por números
✅ investem por sonhos

🚀 ROADMAP RECOMENDADO
FASE 1

✔ CRUD metas
✔ barra progresso
✔ associação investimento

FASE 2

✔ projeção automática
✔ cálculo composto
✔ simulador

FASE 3

✔ IA financeira
✔ recomendações
✔ score

FASE 4

✔ gamificação
✔ metas compartilhadas
✔ conquistas
✔ notificações inteligentes

🚀 NOME DO MÓDULO

Sugestões:

Nome	Estilo
ContaZen Goals	clean
Zen Goals	premium
Future Engine	futurista
Patrimônio+	financeiro
Zen Wealth	sofisticado
💎 MINHA RECOMENDAÇÃO
Use:
🎯 Metas

Simples e poderoso.

🚀 ISSO PODE VIRAR O PRINCIPAL DIFERENCIAL DO CONTAZEN

Porque você deixa de vender:

controle financeiro

e passa a vender:

construção de futuro

Illuminate\Database\QueryException
vendor\laravel\framework\src\Illuminate\Database\Connection.php:838
SQLSTATE[42S22]: Column not found: 1054 Unknown column 'status' in 'where clause' (Connection: mysql, Host: 127.0.0.1, Port: 3306, Database: conta_zen, SQL: select sum(`valor`) as aggregate from `receitas` where `status` = recebido and month(`data`) = 05 and year(`data`) = 2026 and `user_id` = 1)

 $totalRecebidoMes = (clone $query)
34            ->where('status', 'recebido')
35            ->whereMonth('data', $mes)
36            ->whereYear('data', $ano)
37            ->sum('valor');


View edit
  @foreach($investments as $investment)
                           <option value="{{ $investment->id }}"
                                {{ $meta->investments->contains($investment->id) ? 'selected' : '' }}>

                                {{ $investment->name }}


Controller 
public function edit($id)
    {
        $meta = $this->repository->find($id);
        $investments =  Investments::find($id);

        return view(
            'metas.edit',
            compact('meta','investments')
        );
    }


    ErrorException
resources\views\metas\edit.blade.php:302
Attempt to read property "id" on true


A funçao criar metas não esta salvando na tabela pivo meta_investiments assim com a função e update
public function store(Request $request)
    {
        $validated = $request->validate([

            'name' => 'required|max:255',

            'descricao' => 'nullable',

            'valor_alvo' => 'required|numeric',

            'prazo' => 'required|date',

            'prioridade' => 'required',

            'icone' => 'nullable',

            'cor' => 'nullable',

        ]);

        $this->repository->create($validated);

        return redirect()
            ->route('app.metas.index')
            ->with(
                'success',
                'Meta criada com sucesso!'
            );
    }

 public function update(Request $request,$id) {

        $validated = $request->validate([

            'name' => 'required|max:255',

            'descricao' => 'nullable',

            'valor_alvo' => 'required|numeric',

            'prazo' => 'required|date',

            'prioridade' => 'required',

        ]);

gere um garfico de investimentos 
<tbody>

                    @foreach($investments as $inv)

                    @php

                        $inicio = \Carbon\Carbon::parse($inv->data_inicio);

                        $fim = \Carbon\Carbon::parse($inv->data_retirada);

                        $meses = $inicio->diffInMonths($fim);

                        $valor = $inv->valor_inicial;

                        $aporte = $inv->aporte ?? 0;

                        $taxa = ($inv->taxa ?? 0) / 100;

                        for($i=1; $i <= $meses; $i++){

                            $valor = ($valor + $aporte) * (1 + $taxa);

                        }

                        $lucro = $valor - $inv->valor_inicial;

                    @endphp

                    <tr class="border-b border-gray-100
                               dark:border-white/5
                               hover:bg-gray-50
                               dark:hover:bg-white/5
                               transition-all">

                        <td class="p-6">

                            <div>

                                <div class="font-bold
                                            text-gray-800 dark:text-white">

                                    {{ $inv->nome }}

                                </div>

                                <div class="text-sm text-gray-500 mt-1">

                                    {{ $meses }} meses

                                </div>

                            </div>

                        </td>

                        <td class="p-6">

                            <span class="px-3 py-1 rounded-full
                                         text-xs font-semibold
                                         bg-indigo-100 text-indigo-600
                                         dark:bg-indigo-500/10">

                                {{ ucfirst($inv->tipo) }}

                            </span>

                        </td>

                        <td class="p-6 font-bold text-green-500">

                            R$
                            {{ number_format($inv->valor_inicial,2,',','.') }}

                        </td>

                        <td class="p-6 font-black text-indigo-500">

                            R$
                            {{ number_format($valor,2,',','.') }}

                        </td>

                        <td class="p-6 font-black text-pink-500">

                            R$
                            {{ number_format($lucro,2,',','.') }}

                        </td>

                        <td class="p-6">

                            <div class="text-gray-700 dark:text-gray-300">

                                {{ \Carbon\Carbon::parse($inv->data_retirada)->format('d/m/Y') }}

                            </div>

                        </td>


Me ajude a construir ideia teorica!
Apartir do montade de despesas recorrentes o sistema estipulas 3 mentas para contrução da reserva emergêncial!
1. Meta = montante * 3 meses 
2. meta =  montante * 6 meses 
3. meta = montante * 9 meses                        