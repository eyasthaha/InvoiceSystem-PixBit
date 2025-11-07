<?php

namespace App\Jobs;

use App\Mail\SendInvoiceMail;
use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Batchable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;

class GeneratePdf implements ShouldQueue
{
    use Queueable, Batchable;

    public $tries = 3;
    public $timeout = 1;
    /**
     * Create a new job instance.
     */
    protected $invoiceId;
    public function __construct(int $invoiceId)
    {
        $this->invoiceId = $invoiceId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {

        $lockKey = "invoice:{$this->invoiceId}";

        $lock = Cache::lock($lockKey, 5); // for 5 sec.

        if(!$lock->get()){
            return;
        }

        try {

            $invoiceData = Invoice::select('id','invoice_number','amount','user_id')
                                    ->where('id',$this->invoiceId)
                                    ->with('user:id,name,email')
                                    ->first();
            if(!$invoiceData && $invoiceData->pdf_status == 'generated'){
                return;
            }

            $pdf = Pdf::loadView('pdf-template', compact('invoiceData'));

            //store to local storage or s3.

            $filepath = 'invoices/invoice_'.$invoiceData->id.'.pdf';

            $stored = Storage::put($filepath, $pdf->output());
            
            // Updating pdf status on invoice table.
            if($stored){

                $invoiceData->update(['pdf_status'=>'generated']);

                Mail::to('eyasthaha@gmail.com')->later(now()->addSeconds(5),(new SendInvoiceMail($invoiceData))->onQueue('emails'));

                $invoiceData->update(['email_status'=>'sent']);
            }


        } catch (\Throwable $th) {
            
            Log::error(" PDF Generation failed. {$invoiceData->id}");
            throw $th;
        }
        
        $lock->release();
        
    }
}
