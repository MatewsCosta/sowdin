<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Despesa;
use App\Models\Category;
use App\Models\Cartao;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Smalot\PdfParser\Parser;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class FaturaController extends Controller
{
    /**
     * Importação de faturas
     *
     * Suporta:
     * - PDF
     * - XLSX
     * - XLS
     * - CSV
     */
private function detectarColunas(array $sheet)
    {
        $possiveisCabecalhos = [
            'data' => [
                'data',
                'data compra',
                'data da compra',
                'data compra',
                'data lançamento',
                'data lancamento',
                'lançamento',
                'lancamento',
                'date',
            ],

            'descricao' => [
                'descrição',
                'descricao',
                'descrição da compra',
                'descricao da compra',
                'estabelecimento',
                'comercio',
                'comércio',
                'histórico',
                'historico',
                'detalhes',
                'description',
                'merchant',
            ],

            'valor' => [
                'valor',
                'valor r$',
                'valor (r$)',
                'valor compra',
                'valor da compra',
                'valor lançamento',
                'valor lancamento',
                'débito',
                'debito',
                'amount',
                'price',
            ],
        ];

        /*
    |--------------------------------------------------------------------------
    | Procurar cabeçalho nas primeiras 10 linhas
    |--------------------------------------------------------------------------
    */

        foreach (array_slice($sheet, 0, 10, true) as $linhaIndex => $row) {

            foreach ($row as $colunaIndex => $valor) {

                if ($valor === null || $valor === '') {
                    continue;
                }

                $texto = Str::lower(
                    trim(
                        (string) $valor
                    )
                );

                /*
            |--------------------------------------------------------------------------
            | Remover acentos
            |--------------------------------------------------------------------------
            */

                $texto = Str::ascii($texto);

                foreach ($possiveisCabecalhos as $tipo => $nomes) {

                    foreach ($nomes as $nome) {

                        $nome = Str::ascii(
                            Str::lower($nome)
                        );

                        $score = 0;

                        if ($texto === $nome) {
                            $score = 100;
                        } elseif (Str::contains($texto, $nome)) {
                            $score = 80;
                        }

                        if ($score > 0) {

                            if ($score > ($bestScores[$tipo] ?? 0)) {
                                $bestScores[$tipo] = $score;
                                $colunas[$tipo] = $colunaIndex;
                                $linhaCabecalho = $linhaIndex;
                            }

                            break 2;
                        }
                    }
                }
            }

            /*
        |--------------------------------------------------------------------------
        | Se encontrou as 3 colunas
        |--------------------------------------------------------------------------
        */

            if (
                isset($colunas['data']) &&
                isset($colunas['descricao']) &&
                isset($colunas['valor'])
            ) {

                return [
                    'data' => $colunas['data'],
                    'descricao' => $colunas['descricao'],
                    'valor' => $colunas['valor'],
                    'header_row' => $linhaCabecalho,
                    'confidence' => min(
                        100,
                        (int) round(
                            ($bestScores['data'] +
                                $bestScores['descricao'] +
                                $bestScores['valor']) / 3
                        )
                    ),
                    'method' => 'cabecalho',
                ];
            }
        }

        // Se não encontrou as três colunas pelo nome, tenta identificar
        // pelo formato dos dados (data, texto e valor).
        return $this->detectarColunasPorConteudo($sheet);
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => [
                'required',
                'file',
                'mimes:xlsx,xls,csv,pdf',
                'max:4096',
            ],

            'password' => [
                'nullable',
                'string',
                'max:255',
            ],
        ], [
            'file.required' => 'Selecione uma fatura para importar.',
            'file.file' => 'O arquivo enviado é inválido.',
            'file.mimes' => 'Formato não suportado. Envie PDF, XLSX, XLS ou CSV.',
            'file.max' => 'O arquivo não pode ultrapassar 4 MB.',
        ]);

        try {

            $file = $request->file('file');

            if (!$file || !$file->isValid()) {
                return back()->with(
                    'error',
                    'O arquivo enviado é inválido ou está corrompido.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | EXTENSÃO
            |--------------------------------------------------------------------------
            */

            $extension = strtolower(
                $file->getClientOriginalExtension()
            );

            /*
            |--------------------------------------------------------------------------
            | NOME ORIGINAL
            |--------------------------------------------------------------------------
            */

            $nomeArquivo = $file->getClientOriginalName();

            /*
            |--------------------------------------------------------------------------
            | EXCEL / CSV
            |--------------------------------------------------------------------------
            */

            if (
                in_array(
                    $extension,
                    ['xlsx', 'xls', 'csv'],
                    true
                )
            ) {

                return $this->importarExcel(
                    $file,
                    $extension,
                    $nomeArquivo
                );
            }

            /*
            |--------------------------------------------------------------------------
            | PDF
            |--------------------------------------------------------------------------
            */

            if ($extension === 'pdf') {

                return $this->importarPdf(
                    $file,
                    $request->password
                );
            }

            /*
            |--------------------------------------------------------------------------
            | FORMATO NÃO SUPORTADO
            |--------------------------------------------------------------------------
            */

            return back()->with(
                'error',
                'Formato de arquivo não suportado.'
            );
        } catch (\Throwable $e) {

            /*
            |--------------------------------------------------------------------------
            | ERRO ESPECÍFICO XLS PROTEGIDO
            |--------------------------------------------------------------------------
            */

            if (
                str_contains(
                    strtolower($e->getMessage()),
                    'unexpected file pass record length'
                )
            ) {

                return back()->with(
                    'error',
                    'Este arquivo XLS parece estar protegido ou criptografado. ' .
                        'Salve a fatura como XLSX ou PDF sem criptografia e tente novamente.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | ERRO GENÉRICO
            |--------------------------------------------------------------------------
            */

            return back()->with(
                'error',
                'Erro ao importar a fatura: ' .
                    $e->getMessage()
            );
        }
    }

    private function detectarColunasPorConteudo(array $sheet)
{
    $resultado = [
        'data' => null,
        'descricao' => null,
        'valor' => null,
    ];

    /*
    |--------------------------------------------------------------------------
    | Ignorar primeiras linhas vazias
    |--------------------------------------------------------------------------
    */

    $linhas = array_slice(
        $sheet,
        0,
        20
    );

    /*
    |--------------------------------------------------------------------------
    | Descobrir maior número de colunas
    |--------------------------------------------------------------------------
    */

    $totalColunas = 0;

    foreach ($linhas as $row) {

        if (is_array($row)) {

            $totalColunas = max(
                $totalColunas,
                count($row)
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Analisar cada coluna
    |--------------------------------------------------------------------------
    */

    for (
        $col = 0;
        $col < $totalColunas;
        $col++
    ) {

        $valores = [];

        foreach ($linhas as $row) {

            if (
                isset($row[$col]) &&
                $row[$col] !== ''
            ) {

                $valores[] = $row[$col];
            }
        }

        if (empty($valores)) {
            continue;
        }

        /*
        |--------------------------------------------------------------------------
        | DATA
        |--------------------------------------------------------------------------
        */

        $datasValidas = 0;

        foreach ($valores as $valor) {

            if (
                $this->ehData($valor)
            ) {

                $datasValidas++;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | VALOR
        |--------------------------------------------------------------------------
        */

        $valoresNumericos = 0;

        foreach ($valores as $valor) {

            if (
                $this->ehValor($valor)
            ) {

                $valoresNumericos++;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | DESCRIÇÃO
        |--------------------------------------------------------------------------
        */

        $textos = 0;

        foreach ($valores as $valor) {

            if (
                is_string($valor) &&
                strlen(trim($valor)) > 2 &&
                !$this->ehData($valor) &&
                !$this->ehValor($valor)
            ) {

                $textos++;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | DEFINIR
        |--------------------------------------------------------------------------
        */

        $total = count($valores);

        if (
            $total > 0 &&
            ($datasValidas / $total) >= 0.6 &&
            $resultado['data'] === null
        ) {

            $resultado['data'] = $col;
        }

        if (
            $total > 0 &&
            ($valoresNumericos / $total) >= 0.6 &&
            $resultado['valor'] === null
        ) {

            $resultado['valor'] = $col;
        }

        if (
            $total > 0 &&
            ($textos / $total) >= 0.5 &&
            $resultado['descricao'] === null
        ) {

            $resultado['descricao'] = $col;
        }
    }

    // Não permite reutilizar a mesma coluna para campos diferentes.
    $colunasUsadas = [];
    foreach (['data', 'descricao', 'valor'] as $tipo) {
        if ($resultado[$tipo] === null) {
            continue;
        }

        if (in_array($resultado[$tipo], $colunasUsadas, true)) {
            $resultado[$tipo] = null;
            continue;
        }

        $colunasUsadas[] = $resultado[$tipo];
    }

    if (
        $resultado['data'] === null ||
        $resultado['descricao'] === null ||
        $resultado['valor'] === null
    ) {
        return null;
    }

    return [
        'data' => $resultado['data'],
        'descricao' => $resultado['descricao'],
        'valor' => $resultado['valor'],
        'header_row' => -1,
        'confidence' => 80,
        'method' => 'conteudo',
    ];
}
private function ehData($valor)
{
    if ($valor instanceof Carbon) {
        return true;
    }

    if (is_numeric($valor)) {

        return $valor > 20000 && $valor < 60000;
    }

    $valor = trim((string) $valor);

    $formatos = [
        'd/m/Y',
        'd-m-Y',
        'Y-m-d',
        'd/m/y',
        'd-m-y',
    ];

    foreach ($formatos as $formato) {

        try {

            Carbon::createFromFormat(
                $formato,
                $valor
            );

            return true;

        } catch (\Throwable $e) {
            continue;
        }
    }

    return false;
}
private function ehValor($valor)
{
    if (is_numeric($valor)) {
        return true;
    }

    $valor = trim((string) $valor);

    $valor = str_replace(
        ['R$', ' '],
        '',
        $valor
    );

    $valor = preg_replace(
        '/[^\d,.\-]/',
        '',
        $valor
    );

    if ($valor === '') {
        return false;
    }

    if (str_contains($valor, ',')) {

        $valor = str_replace(
            '.',
            '',
            $valor
        );

        $valor = str_replace(
            ',',
            '.',
            $valor
        );
    }

    return is_numeric($valor);
}

    /*
    |--------------------------------------------------------------------------
    | IMPORTAR EXCEL / CSV
    |--------------------------------------------------------------------------
    */

    private function importarExcel(
        $file,
        string $extension,
        string $nomeArquivo
    ) {

        try {

            /*
            |--------------------------------------------------------------------------
            | XLS ANTIGO
            |--------------------------------------------------------------------------
            |
            | Arquivos XLS protegidos por senha podem gerar:
            |
            | Unexpected file pass record length
            |
            | Nesse caso deixamos o catch específico tratar.
            |
            */

            $rows = Excel::toArray(
                [],
                $file
            );
        } catch (\Throwable $e) {

            $mensagem = strtolower(
                $e->getMessage()
            );

            if (
                str_contains(
                    $mensagem,
                    'unexpected file pass record length'
                )
                ||
                str_contains(
                    $mensagem,
                    'filepass'
                )
                ||
                str_contains(
                    $mensagem,
                    'encrypted'
                )
                ||
                str_contains(
                    $mensagem,
                    'password'
                )
            ) {

                return back()->with(
                    'error',
                    'Não foi possível abrir este arquivo Excel. ' .
                        'O arquivo XLS pode estar protegido por senha ou criptografado. ' .
                        'Abra-o no Excel e salve uma nova cópia em XLSX ou PDF.'
                );
            }

            return back()->with(
                'error',
                'Não foi possível ler o arquivo Excel: ' .
                    $e->getMessage()
            );
        }

        /*
        |--------------------------------------------------------------------------
        | VERIFICAR ABAS
        |--------------------------------------------------------------------------
        */

        if (empty($rows) || empty($rows[0])) {

            return back()->with(
                'error',
                'A planilha está vazia ou não foi possível encontrar nenhuma aba.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | PRIMEIRA ABA
        |--------------------------------------------------------------------------
        */

        $sheet = $rows[0];

        if (empty($sheet)) {

            return back()->with(
                'error',
                'A primeira aba da planilha está vazia.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | DETECTAR COLUNAS AUTOMATICAMENTE
        |--------------------------------------------------------------------------
        */

        $colunas = $this->detectarColunas($sheet);

        if (!$colunas) {
            return back()->with(
                'error',
                'Não consegui identificar automaticamente as colunas de Data, Descrição e Valor. ' .
                'Verifique se a fatura possui essas informações.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | CONTADORES
        |--------------------------------------------------------------------------
        */

        $importados = 0;
        $ignorados = 0;
        $valorTotal = 0;

        /*
        |--------------------------------------------------------------------------
        | TRANSAÇÃO
        |--------------------------------------------------------------------------
        */

        DB::beginTransaction();

        try {

            /*
            |--------------------------------------------------------------------------
            | CARTÃO
            |--------------------------------------------------------------------------
            */

            $cartao = Cartao::firstOrCreate(
                [
                    'name' => 'Importação Excel',
                    'user_id' => auth()->id(),
                ],
                [
                    'limit' => 0,
                    'closing_day' => now(),
                    'due_day' => now(),
                    'valor_fatura' => 0,
                ]
            );

            /*
            |--------------------------------------------------------------------------
            | PERCORRER PLANILHA
            |--------------------------------------------------------------------------
            */

            foreach ($sheet as $index => $row) {

                /*
                |--------------------------------------------------------------------------
                | LINHA VAZIA
                |--------------------------------------------------------------------------
                */

                if (
                    !is_array($row) ||
                    empty(array_filter($row))
                ) {

                    $ignorados++;

                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | CABEÇALHO
                |--------------------------------------------------------------------------
                */

                // Quando há cabeçalho detectado, ignora até a linha dele.
                // Quando a detecção foi feita pelo conteúdo, header_row = -1.
                if ($index <= ($colunas['header_row'] ?? -1)) {
                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | COLUNAS DETECTADAS
                |--------------------------------------------------------------------------
                */

                $data = $row[$colunas['data']] ?? null;

                $descricao = $row[$colunas['descricao']] ?? null;

                $valor = $row[$colunas['valor']] ?? null;

                /*
                |--------------------------------------------------------------------------
                | DESCRIÇÃO
                |--------------------------------------------------------------------------
                */

                if (
                    $descricao === null ||
                    trim((string) $descricao) === ''
                ) {

                    $ignorados++;

                    continue;
                }

                $descricao = trim(
                    (string) $descricao
                );

                /*
                |--------------------------------------------------------------------------
                | VALOR
                |--------------------------------------------------------------------------
                */

                if (
                    $valor === null ||
                    $valor === ''
                ) {

                    $ignorados++;

                    continue;
                }

                $valorNumerico =
                    $this->normalizarValor(
                        $valor
                    );

                if ($valorNumerico === null) {

                    $ignorados++;

                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | DATA
                |--------------------------------------------------------------------------
                */

                $dataFinal =
                    $this->normalizarData(
                        $data
                    );

                /*
                |--------------------------------------------------------------------------
                | CATEGORIA
                |--------------------------------------------------------------------------
                */

                $categoriaNome =
                    $this->detectarCategoria(
                        $descricao
                    );

                $category =
                    Category::firstOrCreate(
                        [
                            'name' => $categoriaNome,
                            'user_id' => auth()->id(),
                        ],
                        [
                            'key' => Str::slug(
                                $categoriaNome
                            ),
                        ]
                    );

                /*
                |--------------------------------------------------------------------------
                | DESPESA
                |--------------------------------------------------------------------------
                */

                Despesa::create([
                    'user_id' => auth()->id(),

                    'descricao' => $descricao,

                    'valor' => $valorNumerico,

                    'data' => $dataFinal,

                    'category_id' => $category->id,

                    'credit_card_id' => $cartao->id,

                    'status' => 'pendente',

                    'recorrencia' => false,

                    
                ]);

                /*
                |--------------------------------------------------------------------------
                | SOMAR FATURA
                |--------------------------------------------------------------------------
                */

                $valorTotal += $valorNumerico;

                $importados++;
            }

            /*
            |--------------------------------------------------------------------------
            | NENHUMA LINHA IMPORTADA
            |--------------------------------------------------------------------------
            */

            if ($importados === 0) {

                DB::rollBack();

                return back()->with(
                    'error',
                    'Nenhuma transação válida foi encontrada na planilha. ' .
                        'Verifique se as colunas estão no formato Data, Descrição e Valor.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | COMMIT
            |--------------------------------------------------------------------------
            */

            $cartao->increment(
                'valor_fatura',
                $valorTotal
            );

            DB::commit();

            $metodo = ($colunas['method'] ?? 'cabecalho') === 'cabecalho'
                ? 'pelos cabeçalhos'
                : 'pelo conteúdo';

            $confianca = $colunas['confidence'] ?? 80;

            return back()->with(
                'success',
                "Fatura Excel importada com sucesso 🚀 " .
                    "{$importados} lançamento(s) importado(s), total de R$ " .
                    number_format($valorTotal, 2, ',', '.') .
                    ", identificada {$metodo}. Confiança: {$confianca}%."
            );
        } catch (\Throwable $e) {

            DB::rollBack();

            return back()->with(
                'error',
                'Erro ao processar a planilha: ' .
                    $e->getMessage()
            );
        }
    }


    /*
    |--------------------------------------------------------------------------
    | IMPORTAR PDF
    |--------------------------------------------------------------------------
    */

    private function importarPdf(
        $file,
        ?string $password = null
    ) {

        try {

            /*
            |--------------------------------------------------------------------------
            | PARSER
            |--------------------------------------------------------------------------
            */

            $parser = new Parser();

            $pdf = $parser->parseFile(
                $file->getPathname()
            );

            /*
            |--------------------------------------------------------------------------
            | TEXTO
            |--------------------------------------------------------------------------
            */

            $text = $pdf->getText();
        } catch (\Throwable $e) {

            return back()->with(
                'error',
                'Não foi possível ler o PDF. ' .
                    'Verifique se ele está protegido por senha ou corrompido.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | VERIFICAR TEXTO
        |--------------------------------------------------------------------------
        */

        if (
            trim($text) === ''
        ) {

            return back()->with(
                'error',
                'Não foi possível extrair texto desta fatura PDF. ' .
                    'Ela pode ser uma imagem digitalizada ou estar protegida.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | DETECTAR BANCO
        |--------------------------------------------------------------------------
        */

        $banco =
            $this->detectarBanco(
                $text
            );

        /*
        |--------------------------------------------------------------------------
        | CARTÃO
        |--------------------------------------------------------------------------
        */

        DB::beginTransaction();

        try {

            $cartao =
                Cartao::firstOrCreate(
                    [
                        'name' => $banco,
                        'user_id' => auth()->id(),
                    ],
                    [
                        'limit' => 0,
                        'closing_day' => now(),
                        'due_day' => now(),
                        'valor_fatura' => 0,
                    ]
                );

            /*
            |--------------------------------------------------------------------------
            | REGEX
            |--------------------------------------------------------------------------
            |
            | Formato esperado:
            |
            | 12/05 DESCRIÇÃO 120,50
            |
            */

            preg_match_all(
                '/(\d{2}\/\d{2})\s+(.*?)\s+(-?\d+(?:\.\d{3})*,\d{2})/u',
                $text,
                $matches
            );

            /*
            |--------------------------------------------------------------------------
            | NÃO ENCONTROU
            |--------------------------------------------------------------------------
            */

            if (
                empty($matches[0])
            ) {

                DB::rollBack();

                return back()->with(
                    'error',
                    'Não foi possível identificar lançamentos nesta fatura PDF.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | CONTADOR
            |--------------------------------------------------------------------------
            */

            $importados = 0;

            /*
            |--------------------------------------------------------------------------
            | PERCORRER LANÇAMENTOS
            |--------------------------------------------------------------------------
            */

            foreach (
                $matches[0] as $i => $linha
            ) {

                $dataTexto =
                    $matches[1][$i]
                    ?? null;

                $descricao =
                    trim(
                        $matches[2][$i]
                            ?? ''
                    );

                $valorTexto =
                    $matches[3][$i]
                    ?? null;

                /*
                |--------------------------------------------------------------------------
                | VALIDAR
                |--------------------------------------------------------------------------
                */

                if (
                    !$dataTexto ||
                    !$descricao ||
                    !$valorTexto
                ) {

                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | CATEGORIA
                |--------------------------------------------------------------------------
                */

                $categoriaNome =
                    $this->detectarCategoria(
                        $descricao
                    );

                $category =
                    Category::firstOrCreate(
                        [
                            'name' => $categoriaNome,
                            'user_id' => auth()->id(),
                        ],
                        [
                            'key' => Str::slug(
                                $categoriaNome
                            ),
                        ]
                    );

                /*
                |--------------------------------------------------------------------------
                | DATA
                |--------------------------------------------------------------------------
                */

                try {

                    $data =
                        Carbon::createFromFormat(
                            'd/m/Y',
                            $dataTexto . '/' . now()->year
                        );
                } catch (\Throwable $e) {

                    try {

                        $data =
                            Carbon::createFromFormat(
                                'd/m',
                                $dataTexto
                            )->year(
                                now()->year
                            );
                    } catch (\Throwable $e) {

                        $data = now();
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | VALOR
                |--------------------------------------------------------------------------
                */

                $valor =
                    $this->normalizarValor(
                        $valorTexto
                    );

                if ($valor === null) {

                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | DESPESA
                |--------------------------------------------------------------------------
                */

                Despesa::create([
                    'user_id' => auth()->id(),

                    'descricao' => $descricao,

                    'valor' => $valor,

                    'data' => $data,

                    'category_id' => $category->id,

                    'credit_card_id' => $cartao->id,

                    'status' => 'pendente',

                    'recorrencia' => false,

                    
                ]);

                /*
                |--------------------------------------------------------------------------
                | ATUALIZAR FATURA
                |--------------------------------------------------------------------------
                */

                $cartao->increment(
                    'valor_fatura',
                    $valor
                );

                $importados++;
            }

            /*
            |--------------------------------------------------------------------------
            | NENHUM LANÇAMENTO
            |--------------------------------------------------------------------------
            */

            if ($importados === 0) {

                DB::rollBack();

                return back()->with(
                    'error',
                    'A fatura foi lida, mas nenhum lançamento válido foi encontrado.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | COMMIT
            |--------------------------------------------------------------------------
            */

            DB::commit();

            return back()->with(
                'success',
                "Fatura {$banco} importada com sucesso 🚀 " .
                    "{$importados} lançamento(s) importado(s)."
            );
        } catch (\Throwable $e) {

            DB::rollBack();

            return back()->with(
                'error',
                'Erro ao processar a fatura PDF: ' .
                    $e->getMessage()
            );
        }
    }


    /*
    |--------------------------------------------------------------------------
    | NORMALIZAR VALOR
    |--------------------------------------------------------------------------
    */

    private function normalizarValor($valor)
    {
        if (
            $valor === null ||
            $valor === ''
        ) {
            return null;
        }

        /*
        |--------------------------------------------------------------------------
        | SE JÁ FOR NUMÉRICO
        |--------------------------------------------------------------------------
        */

        if (
            is_numeric($valor)
        ) {

            return (float) $valor;
        }

        /*
        |--------------------------------------------------------------------------
        | TEXTO
        |--------------------------------------------------------------------------
        */

        $valor = trim(
            (string) $valor
        );

        /*
        |--------------------------------------------------------------------------
        | REMOVER R$
        |--------------------------------------------------------------------------
        */

        $valor = str_replace(
            ['R$', ' '],
            '',
            $valor
        );

        /*
        |--------------------------------------------------------------------------
        | REMOVER CARACTERES
        |--------------------------------------------------------------------------
        */

        $valor = preg_replace(
            '/[^\d,\.\-]/',
            '',
            $valor
        );

        if (
            $valor === ''
        ) {
            return null;
        }

        /*
        |--------------------------------------------------------------------------
        | FORMATO BRASILEIRO
        |--------------------------------------------------------------------------
        |
        | 1.234,56
        |
        */

        if (
            str_contains(
                $valor,
                ','
            )
        ) {

            $valor =
                str_replace(
                    '.',
                    '',
                    $valor
                );

            $valor =
                str_replace(
                    ',',
                    '.',
                    $valor
                );
        }

        /*
        |--------------------------------------------------------------------------
        | CONVERTER
        |--------------------------------------------------------------------------
        */

        if (
            !is_numeric($valor)
        ) {

            return null;
        }

        return (float) $valor;
    }


    /*
    |--------------------------------------------------------------------------
    | NORMALIZAR DATA
    |--------------------------------------------------------------------------
    */

    private function normalizarData($data)
    {
        if (
            empty($data)
        ) {
            return now();
        }

        /*
        |--------------------------------------------------------------------------
        | CARBON
        |--------------------------------------------------------------------------
        */

        if (
            $data instanceof Carbon
        ) {
            return $data;
        }

        if ($data instanceof \DateTimeInterface) {
            return Carbon::instance($data);
        }

        /*
        |--------------------------------------------------------------------------
        | DATA NUMÉRICA DO EXCEL
        |--------------------------------------------------------------------------
        */

        if (
            is_numeric($data)
        ) {

            try {

                return \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject(
                    $data
                );
            } catch (\Throwable $e) {

                return now();
            }
        }

        /*
        |--------------------------------------------------------------------------
        | TEXTO
        |--------------------------------------------------------------------------
        */

        try {

            return Carbon::parse(
                $data
            );
        } catch (\Throwable $e) {

            return now();
        }
    }


    /*
    |--------------------------------------------------------------------------
    | IA CATEGORIZAÇÃO
    |--------------------------------------------------------------------------
    */

    private function detectarCategoria(
        $descricao
    ) {

        $descricao =
            Str::upper(
                trim(
                    $descricao
                )
            );

        $map = [

            'Alimentação' => [

                'IFOOD',

                'RESTAURANTE',

                'PIZZARIA',

                'LANCHONETE',

                'MCDONALD',

                'BURGER',

                'PADARIA',

                'SUPERMERCADO',

                'MERCADINHO',

            ],

            'Transporte' => [

                'UBER',

                '99',

                'POSTO',

                'COMBUSTIVEL',

                'COMBUSTÍVEL',

                'SHELL',

                'IPIRANGA',

                'BR MANIA',

            ],

            'Streaming' => [

                'NETFLIX',

                'SPOTIFY',

                'DISNEY',

                'HBO',

                'PRIME VIDEO',

                'AMAZON PRIME',

            ],

            'Compras' => [

                'AMAZON',

                'MERCADO LIVRE',

                'MERCADOLIVRE',

                'SHOPEE',

                'SHOPPEE',

                'MAGALU',

                'MAGAZINE LUIZA',

            ],

            'Saúde' => [

                'FARMACIA',

                'FARMÁCIA',

                'DROGARIA',

                'CLINICA',

                'CLÍNICA',

                'HOSPITAL',

                'LABORATORIO',

                'LABORATÓRIO',

            ],

        ];

        foreach (
            $map as $categoria => $keywords
        ) {

            foreach (
                $keywords as $word
            ) {

                if (
                    Str::contains(
                        $descricao,
                        Str::upper($word)
                    )
                ) {

                    return $categoria;
                }
            }
        }

        return 'Outros';
    }


    /*
    |--------------------------------------------------------------------------
    | DETECTAR BANCO
    |--------------------------------------------------------------------------
    */

    private function detectarBanco(
        $text
    ) {

        $text =
            Str::upper(
                $text
            );

        if (
            Str::contains(
                $text,
                'NUBANK'
            )
        ) {

            return 'Nubank';
        }

        if (
            Str::contains(
                $text,
                'C6 BANK'
            )
        ) {

            return 'C6 Bank';
        }

        if (
            Str::contains(
                $text,
                'BANCO INTER'
            )
            ||
            Str::contains(
                $text,
                'INTER'
            )
        ) {

            return 'Banco Inter';
        }

        if (
            Str::contains(
                $text,
                'ITAÚ'
            )
            ||
            Str::contains(
                $text,
                'ITAU'
            )
        ) {

            return 'Itaú';
        }

        if (
            Str::contains(
                $text,
                'BRADESCO'
            )
        ) {

            return 'Bradesco';
        }

        if (
            Str::contains(
                $text,
                'SANTANDER'
            )
        ) {

            return 'Santander';
        }

        if (
            Str::contains(
                $text,
                'CAIXA'
            )
        ) {

            return 'Caixa Econômica Federal';
        }

        if (
            Str::contains(
                $text,
                'BANCO DO BRASIL'
            )
            ||
            Str::contains(
                $text,
                'BB'
            )
        ) {

            return 'Banco do Brasil';
        }

        return 'Cartão Importado';
    }
}
