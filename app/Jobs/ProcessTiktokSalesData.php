<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Upload;
use App\Models\TiktokSalesData;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use League\Csv\Reader;

class ProcessTiktokSalesData implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $upload;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Upload $upload)
    {
        $this->upload = $upload;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $this->upload->update(['status' => 'processing']);

        try {
            $filePath = Storage::path($this->upload->file_path);
            $csv = Reader::createFromPath($filePath, 'r');
            $csv->setHeaderOffset(0);

            $records = $csv->getRecords();

            foreach ($records as $record) {
                TiktokSalesData::create([
                    'upload_id' => $this->upload->id,
                    'order_id' => $record['order_id'],
                    'product_name' => $record['product_name'],
                    'quantity' => $record['quantity'],
                    'sale_price' => $record['sale_price'],
                    'order_date' => $record['order_date'],
                ]);
            }

            $this->upload->update(['status' => 'completed']);
        } catch (\Exception $e) {
            $this->upload->update(['status' => 'failed']);
            Log::error('Error processing file: ' . $e->getMessage());
        }
    }
}
