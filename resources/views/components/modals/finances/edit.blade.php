<form wire:submit.prevent="update">
    <div class="modal fade" tabindex="-1" id="editFinanceModal" wire:ignore.self>
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Ubah Catatan Keuangan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label">Judul</label>
                            <input type="text" class="form-control" wire:model.defer="title">
                            @error('title')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>
                    <div class="col-md-4">
                    <label class="form-label">Tanggal</label>
                    <input type="date"
                            class="form-control @error('date') is-invalid @enderror"
                            wire:model.defer="date">
                    @error('date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                            <div class="col-md-4">
                            <label class="form-label">Tipe</label>
                            <select class="form-select @error('formType') is-invalid @enderror"
                                    wire:model.defer="formType">
                                <option value="">Pilih tipe…</option>
                                <option value="income">Pemasukan</option>
                                <option value="expense">Pengeluaran</option>
                            </select>
                            @error('formType') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                        <div class="col-md-4">
                            <label class="form-label">Kategori</label>
                            <input type="text" class="form-control" wire:model.defer="formCategory">
                            @error('formCategory')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Nominal (Rp)</label>
                            <input type="number" step="0.01" class="form-control" wire:model.defer="amount">
                            @error('amount')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>
                        <div class="col-md-12" wire:ignore>
                            <label class="form-label">Catatan</label>
                            <input id="editNote" type="hidden" value="{!! $note !!}" />
                            <trix-editor input="editNote"></trix-editor>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Lampiran Gambar (opsional)</label>
                            <input type="file" class="form-control" wire:model="attachment" accept="image/*">
                            @error('attachment')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-between">
                    <div></div>
                    <div>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary" onclick="syncEditTrix()">Simpan Perubahan</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
<script>
function syncEditTrix(){
    const val = document.getElementById('editNote').value;
    Livewire.find(document.querySelector('[wire\:id]').getAttribute('wire:id')).set('note', val);
}
</script>
