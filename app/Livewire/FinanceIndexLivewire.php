<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class FinanceIndexLivewire extends Component
{
    use WithPagination, WithFileUploads;

    protected $paginationTheme = 'bootstrap';

    /** -------------------- Filter & Sort -------------------- */
    public string $searchTitle = '';
    public string $search = '';
    public string $type = '';                 // '', 'income', 'expense'
    public string $selectedCategory = '';
    public ?string $dateFrom = null;
    public ?string $dateTo   = null;

    public int $perPage = 20;
    public string $sortField = 'date';
    public string $sortDirection = 'desc';

    public array $categories = [];
    public float $totalIncome = 0.0;
    public float $totalExpense = 0.0;

    /** -------------------- Form (Add/Edit) -------------------- */
    public ?int $selectedId = null;           // id yang sedang di-edit/hapus
    public string $title = '';
    public ?string $date = null;              // 'Y-m-d'
    public string $formType = '';             // 'income'|'expense'
    public string $formCategory = '';
    public $amount = null;                    // number
    public string $note = '';                 // isi Trix (diset via JS di modal)
    public $attachment = null;                // Livewire temp upload
    public ?string $existingAttachment = null; // URL lampiran saat edit (preview)

    /** ==================== Validation ==================== */
    protected function rules(): array
    {
        return [
            'title'        => 'required|string|max:255',
            'date'         => 'required|date',
            'formType'     => 'required|in:income,expense',
            'formCategory' => 'nullable|string|max:100',
            'amount'       => 'required|numeric|min:0',
            'note'         => 'nullable|string',
            'attachment'   => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:4096',
        ];
    }

    protected $messages = [
        'title.required'     => 'Judul wajib diisi.',
        'date.required'      => 'Tanggal wajib diisi.',
        'date.date'          => 'Format tanggal tidak valid.',
        'formType.required'  => 'Tipe wajib dipilih.',
        'formType.in'        => 'Tipe tidak valid.',
        'amount.required'    => 'Nominal wajib diisi.',
        'amount.numeric'     => 'Nominal harus berupa angka.',
        'amount.min'         => 'Nominal minimal 0.',
        'attachment.mimes'   => 'Lampiran harus jpg, jpeg, png, webp, atau pdf.',
        'attachment.max'     => 'Ukuran lampiran maksimal 4MB.',
    ];

    public function mount(): void
    {
        $this->loadCategories();
    }

    /** ==================== Helpers ==================== */

    protected function loadCategories(): void
    {
        $this->categories = Transaction::query()
            ->where('user_id', Auth::id())
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->toArray();
    }

    protected function normalizeDate(?string $val): ?string
    {
        if (!$val) return null;
        try {
            // support dd/mm/YYYY dari input manual
            if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $val)) {
                return Carbon::createFromFormat('d/m/Y', $val)->toDateString();
            }
            return Carbon::parse($val)->toDateString();
        } catch (\Throwable) {
            return null;
        }
    }

    protected function normalizeType(?string $val): ?string
    {
        if (!$val) return null;
        $v = strtolower(trim($val));
        return match ($v) {
            'pemasukan', 'income', 'masuk'      => 'income',
            'pengeluaran', 'expense', 'keluar'  => 'expense',
            default                              => null,
        };
    }

    protected function baseQuery(): Builder
    {
        $q = Transaction::query()->where('user_id', Auth::id());

        if (in_array($this->type, ['income', 'expense'], true)) {
            $q->where('type', $this->type);
        }

        if ($this->selectedCategory !== '') {
            $cat = mb_strtolower(trim($this->selectedCategory));
            $q->whereRaw("LOWER(COALESCE(category,'')) = ?", [$cat]);
        }

        $from = $this->normalizeDate($this->dateFrom);
        $to   = $this->normalizeDate($this->dateTo);
        if ($from && $to)       $q->whereBetween('date', [$from, $to]);
        elseif ($from)          $q->whereDate('date', '>=', $from);
        elseif ($to)            $q->whereDate('date', '<=', $to);

        if ($st = trim($this->searchTitle)) {
            $st = mb_strtolower($st);
            $q->whereRaw('LOWER(title) LIKE ?', ["{$st}%"]); // realtime prefix
        }

        if ($s = trim($this->search)) {
            $s = mb_strtolower($s);
            $q->where(function ($qq) use ($s) {
                $qq->whereRaw('LOWER(title) LIKE ?', ["%$s%"])
                   ->orWhereRaw("LOWER(COALESCE(category,'')) LIKE ?", ["%$s%"])
                   ->orWhereRaw("LOWER(COALESCE(note,'')) LIKE ?", ["%$s%"]);
            });
        }

        $allowed = ['date', 'amount', 'title', 'created_at'];
        $field   = in_array($this->sortField, $allowed, true) ? $this->sortField : 'date';
        $dir     = strtolower($this->sortDirection) === 'asc' ? 'asc' : 'desc';

        return $q->orderBy($field, $dir);
    }

    /** ==================== Pagination reset on filter change ==================== */
    public function updatingSearchTitle()      { $this->resetPage(); }
    public function updatingSearch()           { $this->resetPage(); }
    public function updatingType()             { $this->resetPage(); }
    public function updatingSelectedCategory() { $this->resetPage(); }
    public function updatingDateFrom()         { $this->resetPage(); }
    public function updatingDateTo()           { $this->resetPage(); }
    public function updatedPerPage()           { $this->resetPage(); }

    public function sortBy(string $field): void
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->searchTitle = '';
        $this->search = '';
        $this->type = '';
        $this->selectedCategory = '';
        $this->dateFrom = null;
        $this->dateTo = null;
        $this->resetPage();
    }

    /** ==================== Modal helpers (ID modal disamakan dengan Blade) ==================== */

    public function openCreate(): void
    {
        $this->resetForm();

        // Default agar validasi tidak gagal ketika user tidak menyentuh select
        $this->date     = Carbon::now()->toDateString();
        $this->formType = 'income';

        $this->dispatch('showModal', id: 'addFinanceModal');
    }

    public function openEdit(int $id): void
    {
        $trx = Transaction::where('user_id', Auth::id())->findOrFail($id);

        $this->selectedId     = $trx->id;
        $this->title          = $trx->title ?? '';
        $this->date           = $trx->date ? Carbon::parse($trx->date)->toDateString() : null;
        $this->formType       = $trx->type ?? '';
        $this->formCategory   = $trx->category ?? '';
        $this->amount         = $trx->amount;
        $this->note           = $trx->note ?? '';
        $this->attachment     = null;
        $this->existingAttachment = $trx->attachment
            ? Storage::url(str_starts_with($trx->attachment,'public/') ? substr($trx->attachment,7) : $trx->attachment)
            : null;

        $this->dispatch('showModal', id: 'editFinanceModal');
    }

    public function confirmDelete(int $id): void
    {
        $this->selectedId = $id;
        $this->dispatch('showModal', id: 'deleteFinanceModal');
    }

    /** ==================== CRUD ==================== */

    public function save(): void
    {
        // normalisasi type & date supaya aman
        $this->formType = $this->normalizeType($this->formType) ?? '';
        $this->date     = $this->normalizeDate($this->date);

        $this->validate();

        $path = null;
        if ($this->attachment) {
            $path = $this->attachment->store('finances/attachments', 'public'); // "finances/attachments/xxx"
        }

        Transaction::create([
            'user_id'  => Auth::id(),
            'title'    => $this->title,
            'date'     => $this->date ?? Carbon::now()->toDateString(),
            'type'     => $this->formType,
            'category' => $this->formCategory ?: null,
            'amount'   => (float) $this->amount,
            'note'     => $this->note ?: null,
            'attachment' => $path,
        ]);

        $this->resetForm();
        $this->loadCategories(); // update dropdown kategori
        $this->dispatch('closeModal', id: 'addFinanceModal');

        // === SweetAlert dengan pesan & tombol OK ===
        $this->dispatch('swal', [
            'title' => 'Tersimpan!',
            'text'  => 'Catatan berhasil ditambahkan.',
            'icon'  => 'success',
            'confirmButtonText' => 'OK',
        ]);
    }

    public function update(): void
    {
        if (!$this->selectedId) return;

        $this->formType = $this->normalizeType($this->formType) ?? '';
        $this->date     = $this->normalizeDate($this->date);

        $this->validate();

        $trx = Transaction::where('user_id', Auth::id())->findOrFail($this->selectedId);

        // handle file baru
        if ($this->attachment) {
            $new = $this->attachment->store('finances/attachments', 'public');
            if ($trx->attachment) {
                $old = str_replace('\\','/',$trx->attachment);
                if (str_starts_with($old,'public/')) $old = substr($old,7);
                Storage::disk('public')->delete($old);
            }
            $trx->attachment = $new;
        }

        $trx->title    = $this->title;
        $trx->date     = $this->date ?? Carbon::now()->toDateString();
        $trx->type     = $this->formType;
        $trx->category = $this->formCategory ?: null;
        $trx->amount   = (float) $this->amount;
        $trx->note     = $this->note ?: null;
        $trx->save();

        $this->resetForm();
        $this->loadCategories();
        $this->dispatch('closeModal', id: 'editFinanceModal');

        // === SweetAlert dengan pesan & tombol OK ===
        $this->dispatch('swal', [
            'title' => 'Tersimpan!',
            'text'  => 'Catatan berhasil diperbarui.',
            'icon'  => 'success',
            'confirmButtonText' => 'OK',
        ]);
    }

    public function delete(): void
    {
        if (!$this->selectedId) return;
        $trx = Transaction::where('user_id', Auth::id())->findOrFail($this->selectedId);

        if ($trx->attachment) {
            $old = str_replace('\\','/',$trx->attachment);
            if (str_starts_with($old,'public/')) $old = substr($old,7);
            Storage::disk('public')->delete($old);
        }

        $trx->delete();
        $this->resetForm();
        $this->loadCategories();

        $this->dispatch('closeModal', id: 'deleteFinanceModal');

        // === SweetAlert dengan pesan & tombol OK ===
        $this->dispatch('swal', [
            'title' => 'Dihapus',
            'text'  => 'Catatan berhasil dihapus.',
            'icon'  => 'success',
            'confirmButtonText' => 'OK',
        ]);
    }

    protected function resetForm(): void
    {
        $this->reset([
            'selectedId', 'title', 'date', 'formType', 'formCategory',
            'amount', 'note', 'attachment', 'existingAttachment'
        ]);
    }

    /** ==================== Render ==================== */
    public function render()
    {
        $base = $this->baseQuery();

        $transactions = (clone $base)->paginate($this->perPage)->withQueryString();

        $this->totalIncome  = (float) (clone $base)->where('type', 'income')->sum('amount');
        $this->totalExpense = (float) (clone $base)->where('type', 'expense')->sum('amount');

        return view('livewire.finance-index-livewire', [
            'transactions'  => $transactions,
            'categories'    => $this->categories,
            'totalIncome'   => $this->totalIncome,
            'totalExpense'  => $this->totalExpense,
        ]);
    }
}
