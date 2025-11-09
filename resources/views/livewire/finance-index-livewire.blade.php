<div> {{-- << root tunggal untuk Livewire --}}

    <div class="container">

        {{-- Header (total mengikuti filter) --}}
        <div class="d-flex justify-content-between align-items-center mb-2">
            <div class="text-muted">
                Total pemasukan:
                <strong>Rp {{ number_format($totalIncome, 0, ',', '.') }}</strong>
                — Total pengeluaran:
                <strong>Rp {{ number_format($totalExpense, 0, ',', '.') }}</strong>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('app.finances.stats') }}" class="btn btn-outline-secondary btn-rounded">
                    <i class="bi bi-graph-up-arrow me-1"></i> Lihat Statistik
                </a>
                <button class="btn btn-primary btn-rounded" wire:click="openCreate">
                    <i class="bi bi-plus-lg me-1"></i> Tambah
                </button>
            </div>
        </div>

        {{-- Filter bar --}}
        <div class="card mb-3">
          <div class="card-body">
            <div class="row g-2 align-items-end">

              {{-- NEW: Judul (live) --}}
              <div class="col-12 col-md-4">
                <label class="form-label small mb-1">Judul (langsung)</label>
                <input type="text"
                       class="form-control"
                       placeholder="Ketik judul…"
                       wire:model.live="searchTitle"> {{-- << realtime --}}
              </div>

              {{-- (opsional) Cari umum --}}
              {{-- 
              <div class="col-12 col-md-4">
                <label class="form-label small mb-1">Cari umum</label>
                <input type="text" class="form-control"
                       placeholder="Judul / kategori / catatan…"
                       wire:model.debounce.400ms="search">
              </div>
              --}}

              <div class="col-6 col-md-2">
                <label class="form-label small mb-1">Tipe</label>
                <select class="form-select" wire:model.live="type">
                  <option value="">Semua Tipe</option>
                  <option value="income">Pemasukan</option>
                  <option value="expense">Pengeluaran</option>
                </select>
              </div>

              <div class="col-6 col-md-2">
                <label class="form-label small mb-1">Kategori</label>
                <select class="form-select" wire:model.live="selectedCategory">
                  <option value="">Semua Kategori</option>
                  @foreach($categories as $cat)
                    <option value="{{ $cat }}">{{ $cat }}</option>
                  @endforeach
                </select>
              </div>

              <div class="col-6 col-md-2">
                <label class="form-label small mb-1">Dari</label>
                <input type="date" class="form-control" wire:model.live="dateFrom">
              </div>

              <div class="col-6 col-md-2">
                <label class="form-label small mb-1">Sampai</label>
                <input type="date" class="form-control" wire:model.live="dateTo">
              </div>

              <div class="col-12 d-flex justify-content-end gap-2">
                <button class="btn btn-outline-secondary btn-rounded" wire:click="resetFilters">
                  <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                </button>
              </div>
            </div>
          </div>
        </div>

        {{-- Tabel --}}
        @if($transactions->count() === 0)
            <div class="empty">
                <div class="mb-2"><i class="bi bi-inbox"></i></div>
                Tidak ditemukan data sesuai filter.
            </div>
        @else
            <div class="card">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                        <tr>
                            <th style="width: 60px;">#</th>
                            <th class="text-nowrap">
                                <button class="btn btn-link p-0 text-decoration-none"
                                        wire:click="sortBy('date')">
                                    Tanggal
                                    @if($sortField==='date')
                                        <i class="bi bi-caret-{{ $sortDirection==='asc'?'up':'down' }}-fill"></i>
                                    @endif
                                </button>
                            </th>
                            <th>
                                <button class="btn btn-link p-0 text-decoration-none"
                                        wire:click="sortBy('title')">
                                    Judul
                                    @if($sortField==='title')
                                        <i class="bi bi-caret-{{ $sortDirection==='asc'?'up':'down' }}-fill"></i>
                                    @endif
                                </button>
                            </th>
                            <th>Kategori</th>
                            <th>Tipe</th>
                            <th class="text-end">
                                <button class="btn btn-link p-0 text-decoration-none"
                                        wire:click="sortBy('amount')">
                                    Nominal
                                    @if($sortField==='amount')
                                        <i class="bi bi-caret-{{ $sortDirection==='asc'?'up':'down' }}-fill"></i>
                                    @endif
                                </button>
                            </th>
                            <th style="width: 170px;">Tindakan</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($transactions as $i => $t)
                            <tr>
                                <td>{{ $transactions->firstItem() + $i }}</td>
                                <td class="text-nowrap">{{ \Illuminate\Support\Carbon::parse($t->date)->format('d/m/Y') }}</td>
                                <td class="fw-semibold">
                                    <a href="{{ route('app.finances.detail', $t->id) }}" class="text-decoration-none">
                                        {{ $t->title }}
                                    </a>
                                    @if($t->note)
                                        <div class="text-muted small text-truncate" style="max-width:420px;">
                                            {!! strip_tags($t->note) !!}
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge text-bg-light border">{{ $t->category ?: 'Tanpa Kategori' }}</span>
                                </td>
                                <td>
                                    @if($t->type === 'income')
                                        <span class="badge bg-success-subtle text-success">Pemasukan</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger">Pengeluaran</span>
                                    @endif
                                </td>
                                <td class="text-end">Rp {{ number_format($t->amount, 0, ',', '.') }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('app.finances.detail', $t->id) }}" class="btn btn-sm btn-outline-secondary">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <button class="btn btn-sm btn-outline-primary" wire:click="openEdit({{ $t->id }})">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" wire:click="confirmDelete({{ $t->id }})">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            Menampilkan {{ $transactions->firstItem() }}–{{ $transactions->lastItem() }} dari {{ $transactions->total() }} data
                        </small>
                        {{ $transactions->onEachSide(1)->links() }}
                    </div>
                </div>
            </div>
        @endif

    </div> {{-- /container --}}

    {{-- ===== Modals (dirender di dalam root tunggal) ===== --}}
    @include('components.modals.finances.add')
    @include('components.modals.finances.edit')
    @include('components.modals.finances.delete')

</div> {{-- /root --}}
