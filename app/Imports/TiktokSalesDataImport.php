<?php

namespace App\Imports;

use App\Models\TiktokSalesData;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithBatchInserts;

class TiktokSalesDataImport implements ToModel, WithHeadingRow, WithBatchInserts
{
    private $uploadId;

    public function __construct($uploadId)
    {
        $this->uploadId = $uploadId;
    }

    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new TiktokSalesData([
            'upload_id' => $this->uploadId,
            'date_time' => $row['date_time'],
            'campaign_name' => $row['campaign_name'],
            'product_impressions' => $row['product_impressions'],
            'product_clicks' => $row['product_clicks'],
            'items_sold' => $row['items_sold'],
            'main_orders' => $row['main_orders'],
            'direct_gmv' => $row['direct_gmv'],
            'payment_rate' => $row['payment_rate'],
            'views' => $row['views'],
            'follow_rate' => $row['follow_rate'],
            'like_rate' => $row['like_rate'],
            'comment_rate' => $row['comment_rate'],
        ]);
    }

    public function batchSize(): int
    {
        return 1000;
    }
}
