<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

class FinanceStatsLivewire extends Component
{
    public array $lineLabels = [];
    public array $lineIncome = [];
    public array $lineExpense = [];

    // Donut: pengeluaran per kategori
    public array $donutLabels = [];
    public array $donutSeries = [];

    // Donut kedua: total pemasukan vs pengeluaran (6 bulan terakhir)
    public array $pieLabels = [];
    public array $pieSeries = [];

    // KPI
    public float $kpiIncome = 0;
    public float $kpiExpense = 0;

    public function mount(): void
    {
        $userId = auth()->id();

        // 6 bulan terakhir (termasuk bulan ini)
        $months = collect(range(5, 0))->map(function ($i) {
            $d = now()->subMonths($i);
            return [
                'label' => $d->format('M Y'),
                'start' => $d->copy()->startOfMonth()->toDateString(),
                'end'   => $d->copy()->endOfMonth()->toDateString(),
            ];
        });

        $start6 = now()->subMonths(5)->startOfMonth()->toDateString();
        $end6   = now()->endOfMonth()->toDateString();

        $totalIncome = 0.0;
        $totalExpense = 0.0;

        foreach ($months as $m) {
            $income = (float) Transaction::where('user_id', $userId)
                ->whereBetween('date', [$m['start'], $m['end']])
                ->where('type', 'income')
                ->sum('amount');

            $expense = (float) Transaction::where('user_id', $userId)
                ->whereBetween('date', [$m['start'], $m['end']])
                ->where('type', 'expense')
                ->sum('amount');

            $this->lineLabels[]  = $m['label'];
            $this->lineIncome[]  = $income;
            $this->lineExpense[] = $expense;

            $totalIncome  += $income;
            $totalExpense += $expense;
        }

        // KPI (total 6 bulan terakhir)
        $this->kpiIncome  = round($totalIncome, 2);
        $this->kpiExpense = round($totalExpense, 2);

        // Donut: total PENGELUARAN per kategori (6 bulan terakhir, Top 8)
        $rows = Transaction::select(
                DB::raw("COALESCE(category, 'Tanpa Kategori') as category"),
                DB::raw('SUM(amount) AS total')
            )
            ->where('user_id', $userId)
            ->where('type', 'expense')
            ->whereBetween('date', [$start6, $end6])
            ->groupBy(DB::raw("COALESCE(category, 'Tanpa Kategori')"))
            ->orderByDesc('total')
            ->limit(8)
            ->get();

        $this->donutLabels = $rows->pluck('category')->toArray();
        $this->donutSeries = $rows->pluck('total')->map(fn ($v) => (float) $v)->toArray();

        // Donut kedua: total pemasukan vs pengeluaran (6 bulan terakhir)
        $this->pieLabels = ['Pemasukan', 'Pengeluaran'];
        $this->pieSeries = [round($totalIncome, 2), round($totalExpense, 2)];
    }

    public function render()
    {
        return view('livewire.finance-stats-livewire');
    }
}
