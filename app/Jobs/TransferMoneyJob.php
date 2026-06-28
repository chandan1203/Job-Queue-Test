<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class TransferMoneyJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public float $amount)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if ($this->amount > 100) {
            throw new \Exception("Amount is too high");
        }
        echo "BDT {$this->amount} is transfer successfully";
    }

    public function failed($exception = null)
    {
        Mail::raw("Transfer of BDT {$this->amount} failed.", function ($message) {
            $message->to('admin@example.com')
                ->subject('Transfer Money Failed')
                ->from('no-reply@example.com');
        });
    }
}
