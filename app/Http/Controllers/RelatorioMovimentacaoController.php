<?php

namespace App\Http\Controllers;

use App\Models\Emprestimo;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class RelatorioMovimentacaoController extends Controller
{
    public function index(Request $request)
    {
        $inicio = $request->filled('inicio')
            ? Carbon::parse($request->inicio)->startOfDay()
            : now()->subDays(29)->startOfDay();

        $fim = $request->filled('fim')
            ? Carbon::parse($request->fim)->endOfDay()
            : now()->endOfDay();

        $emprestimosPorDia = Emprestimo::query()
            ->whereBetween('data_emprestimo', [$inicio, $fim])
            ->get()
            ->groupBy(fn ($e) => Carbon::parse($e->data_emprestimo)->toDateString())
            ->map(fn ($grupo) => $grupo->count())
            ->toArray();

        $devolucoesPorDia = Emprestimo::query()
            ->whereNotNull('data_devolucao')
            ->whereBetween('data_devolucao', [$inicio, $fim])
            ->get()
            ->groupBy(fn ($e) => Carbon::parse($e->data_devolucao)->toDateString())
            ->map(fn ($grupo) => $grupo->count())
            ->toArray();

        $linhas = [];
        for ($d = $inicio->copy(); $d->lte($fim); $d->addDay()) {
            $dia = $d->toDateString();
            $linhas[] = [
                'dia' => $dia,
                'emprestimos' => (int)($emprestimosPorDia[$dia] ?? 0),
                'devolucoes' => (int)($devolucoesPorDia[$dia] ?? 0),
            ];
        }

        $totalEmprestimos = array_sum(array_column($linhas, 'emprestimos'));
        $totalDevolucoes  = array_sum(array_column($linhas, 'devolucoes'));

        $diasNoPeriodo = max(count($linhas), 1);
        $mediaEmpDia = round($totalEmprestimos / $diasNoPeriodo, 2);

        $pico = collect($linhas)->sortByDesc('emprestimos')->first();

        return view('relatorios.movimentacao', [
            'inicio' => $inicio->toDateString(),
            'fim' => $fim->toDateString(),
            'linhas' => $linhas,
            'totalEmprestimos' => $totalEmprestimos,
            'totalDevolucoes' => $totalDevolucoes,
            'mediaEmpDia' => $mediaEmpDia,
            'picoDia' => $pico['dia'] ?? null,
            'picoQtd' => $pico['emprestimos'] ?? 0,
        ]);
    }
}
