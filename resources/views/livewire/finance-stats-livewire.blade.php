<div class="container">
    {{-- KPI --}}
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="kpi">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="label">Total Pemasukan (6 bln)</div>
                        <div class="value">Rp {{ number_format($kpiIncome, 0, ',', '.') }}</div>
                    </div>
                    <span class="chip bg-success-subtle text-success"><i class="bi bi-arrow-down-circle me-1"></i>income</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="kpi">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="label">Total Pengeluaran (6 bln)</div>
                        <div class="value">Rp {{ number_format($kpiExpense, 0, ',', '.') }}</div>
                    </div>
                    <span class="chip bg-danger-subtle text-danger"><i class="bi bi-arrow-up-circle me-1"></i>expense</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="kpi">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="label">Saldo (In − Out)</div>
                        <div class="value">Rp {{ number_format($kpiIncome - $kpiExpense, 0, ',', '.') }}</div>
                    </div>
                    <span class="chip bg-primary-subtle text-primary"><i class="bi bi-cash-coin me-1"></i>balance</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Line Chart --}}
    <div class="row">
        <div class="col-12 mb-4" wire:ignore>
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title text-center mb-3">Pemasukan vs Pengeluaran (6 Bulan)</h6>
                    <div id="lineChart" style="min-height: 320px;"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Donut Charts --}}
    <div class="row">
        <div class="col-md-6 mb-4" wire:ignore>
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="card-title text-center mb-3">Pengeluaran per Kategori (6 Bulan)</h6>
                    <div id="donutExpense" style="min-height: 320px;"></div>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4" wire:ignore>
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="card-title text-center mb-3">Komposisi Pemasukan vs Pengeluaran</h6>
                    <div id="donutTotals" style="min-height: 320px;"></div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const _lineLabels  = @json($lineLabels);
    const _lineIncome  = @json($lineIncome);
    const _lineExpense = @json($lineExpense);

    const _donutLabels = @json($donutLabels);
    const _donutSeries = @json($donutSeries);

    const _pieLabels   = @json($pieLabels);
    const _pieSeries   = @json($pieSeries);

    function renderFinanceCharts(attempt=0){
        const MAX=20;
        if(typeof ApexCharts==='undefined'){ if(attempt<MAX) return setTimeout(()=>renderFinanceCharts(attempt+1),100); return; }

        const lineEl = document.querySelector('#lineChart');
        if(lineEl){
            lineEl.innerHTML='';
            new ApexCharts(lineEl,{
                chart:{ type:'line', height: 340, toolbar:{ show:true }},
                series:[
                    { name:'Pemasukan',   data:_lineIncome },
                    { name:'Pengeluaran', data:_lineExpense },
                ],
                xaxis:{ categories:_lineLabels },
                stroke:{ width:3 },
                markers:{ size:3 },
                legend:{ position:'top' }
            }).render();
        }

        const d1 = document.querySelector('#donutExpense');
        if(d1){
            d1.innerHTML='';
            const sum = (_donutSeries||[]).reduce((a,b)=>a+(+b||0),0);
            if(sum>0){
                new ApexCharts(d1,{
                    chart:{ type:'donut', height: 340 },
                    series:_donutSeries,
                    labels:_donutLabels,
                    legend:{ position:'bottom' },
                    dataLabels:{ enabled:true, formatter:(v)=>`${v.toFixed(1)}%` }
                }).render();
            } else {
                d1.innerHTML = '<div class="text-muted text-center py-5">Belum ada data pengeluaran per kategori</div>';
            }
        }

        const d2 = document.querySelector('#donutTotals');
        if(d2){
            d2.innerHTML='';
            const sum2 = (_pieSeries||[]).reduce((a,b)=>a+(+b||0),0);
            if(sum2>0){
                new ApexCharts(d2,{
                    chart:{ type:'donut', height: 340 },
                    series:_pieSeries,
                    labels:_pieLabels,
                    legend:{ position:'bottom' },
                    dataLabels:{ enabled:true, formatter:(v)=>`${v.toFixed(1)}%` }
                }).render();
            } else {
                d2.innerHTML = '<div class="text-muted text-center py-5">Belum ada data 6 bulan terakhir</div>';
            }
        }
    }

    document.addEventListener('DOMContentLoaded', renderFinanceCharts);
    document.addEventListener('livewire:initialized', renderFinanceCharts);
    document.addEventListener('livewire:navigated', renderFinanceCharts);
</script>
@endpush
