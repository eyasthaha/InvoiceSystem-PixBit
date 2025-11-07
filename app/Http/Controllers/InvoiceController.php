<?php

namespace App\Http\Controllers;

use App\Jobs\GeneratePdf;
use App\Mail\SendInvoiceMail;
use App\Models\Invoice;
use Illuminate\Bus\Batch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class InvoiceController extends Controller
{
    
    public function generatePdf()
    {        

        $invoiceIds = Invoice::where('pdf_status', 'pending')->limit(10)->pluck('id');

        $jobs = [];

        foreach($invoiceIds as $id){
            $jobs[] = new GeneratePdf($id);
        }

        $batch = Bus::batch($jobs)->onQueue('pdf')
                    ->name('Invoice Pdf Generation')
                    ->then(function ($batch){
                        Log::info([
                            'total_jobs' => $batch->totalJobs,
                            'finished' => $batch->finished()
                        ]);
                    })
                    ->catch( function (Batch $batch, Throwable $e){
                        // To catch failed jobs
                        Log::info([
                            'failed_job' => $batch->failedJobs,
                            'message' => $e->getMessage()
                        ]);
                    })
                    ->finally(function (Batch $batch){
                        //When batch finished succesfully
                        Log::info('Batch id finished succefully '.$batch->id);
                    })
                    ->dispatch();

        return response()->json([
            'message' => 'Batch pdf generation started',
            'batch_id' => $batch->id,            
        ]);

    }

    public function mailInvoice(){

        $invoice = Invoice::where('id',1)->with('user:id,name,email')->first();

        Mail::to('eyasthaha@gmail.com')->queue(new SendInvoiceMail($invoice));

    }

}
