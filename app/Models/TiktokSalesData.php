<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TiktokSalesData extends Model
{
    use HasFactory;

    protected $fillable = [
        'upload_id',
        'date_time',
        'campaign_name',
        'product_impressions',
        'product_clicks',
        'items_sold',
        'main_orders',
        'direct_gmv',
        'payment_rate',
        'views',
        'follow_rate',
        'like_rate',
        'comment_rate',
    ];

    public function upload()
    {
        return $this->belongsTo(Upload::class);
    }
}
