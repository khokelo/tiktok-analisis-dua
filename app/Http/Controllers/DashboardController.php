<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TiktokSalesData;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->hasRole('Admin')) {
            $salesData = TiktokSalesData::latest()->paginate(10);
        } else {
            $salesData = TiktokSalesData::whereHas('upload', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })->latest()->paginate(10);
        }

        return view('dashboard', compact('salesData'));
    }
}
