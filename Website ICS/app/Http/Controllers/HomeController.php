<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $batches = Batch::where('status', 'active')
            ->where('batch_type', 'certification')
            ->orderBy('start_date', 'asc')
            ->take(6)
            ->get();

        $enrollmentBatches = Batch::where('status', 'active')->whereDate('end_date', '>=', today('Asia/Makassar'))->orderBy('start_date')->get();
        return view($request->routeIs('home') ? 'welcome' : 'training', compact('batches', 'enrollmentBatches'));
    }
}
