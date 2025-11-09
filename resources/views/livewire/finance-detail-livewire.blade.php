<div class="mt-3">
    <div class="card">
        <div class="card-header d-flex">
            <div class="flex-fill">
                <a href="{{ route('app.finances.index') }}" class="text-decoration-none"><small class="text-muted">&lt; Kembali</small></a>
                <h3 class="mt-1">{{ $trx->title }}</h3>
                <div>
                    <span class="badge {{ $trx->type === 'income' ? 'bg-success' : 'bg-danger' }}">
                        {{ $trx->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                    </span>
                    <span class="badge bg-secondary">{{ $trx->category ?? 'Tanpa Kategori' }}</span>
                </div>
            </div>
            <div class="text-end">
                <div class="h4 mb-0">Rp {{ number_format($trx->amount,0,',','.') }}</div>
                <small>{{ \Carbon\Carbon::parse($trx->date)->format('d M Y') }}</small>
            </div>
        </div>
        <div class="card-body">
            @if ($trx->attachment)
                <img src="{{ asset('storage/' . $trx->attachment) }}" alt="Lampiran" style="max-width: 100%; border-radius: 8px;">
                <hr>
            @endif
            @if ($trx->note)
                <article>{!! $trx->note !!}</article>
            @else
                <p class="text-muted">Tidak ada catatan.</p>
            @endif
        </div>
    </div>
</div>
