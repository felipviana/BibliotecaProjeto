<?php

namespace App\Http\Controllers;

use App\Models\Emprestimo;
use Illuminate\Support\Carbon;

class HomeController extends Controller
{
    public function index()
    {
        $inicio = now()->subDays(29)->startOfDay();
        $fim = now()->endOfDay();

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

        $labels = [];
        $serieEmp = [];
        $serieDev = [];

        for ($d = $inicio->copy(); $d->lte($fim); $d->addDay()) {
            $dia = $d->toDateString();
            $labels[] = $d->format('d/m');
            $serieEmp[] = (int)($emprestimosPorDia[$dia] ?? 0);
            $serieDev[] = (int)($devolucoesPorDia[$dia] ?? 0);
        }

        return view('home', compact('labels', 'serieEmp', 'serieDev'));
    }
}
