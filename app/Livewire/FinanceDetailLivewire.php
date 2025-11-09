<?php

namespace App\Livewire;

use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class FinanceDetailLivewire extends Component
{
    public $auth;
    public $trx;

    public function mount()
    {
        $this->auth = Auth::user();
        $id = request()->route('transaction_id');
        $this->trx = Transaction::where('user_id', $this->auth->id)->findOrFail($id);
    }

    public function render()
    {
        return view('livewire.finance-detail-livewire');
    }
}
