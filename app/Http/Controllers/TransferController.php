<?php

namespace App\Http\Controllers;

use App\Jobs\TransferMoneyJob;
use Illuminate\Http\Request;

class TransferController extends Controller
{
    public function index()
    {
        return view('transfer');
    }

    public function send(Request $request)
    {
        $validated = $request->validate([
            'transfer' => ['required', 'numeric', 'min:1'],
        ]);

        $amount = $validated['transfer'];

        TransferMoneyJob::dispatch($amount);

        return redirect()->route('get-transfer')
            ->with('success', "Amount {$amount} is transfer successfully");
    }
}
