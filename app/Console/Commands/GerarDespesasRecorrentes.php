<?php

namespace App\Console\Commands;

use App\Services\DespesaService;
use Illuminate\Console\Command;

class GerarDespesasRecorrentes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:gerar-despesas-recorrentes';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
         app(DespesaService::class)->gerarRecorrentes();
    }
}
