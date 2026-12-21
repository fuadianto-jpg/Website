<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        Batch::syncScheduleStatuses();

        $batches = Batch::where('batch_type', 'certification')
            ->whereIn('status', ['active', 'inactive', 'completed'])
            ->orderBy('start_date', 'asc')
            ->get();

        $enrollmentBatches = Batch::where('status', 'active')->whereDate('start_date', '>', today('Asia/Makassar'))->orderBy('start_date')->get();
        return view($request->routeIs('home') ? 'welcome' : 'training', compact('batches', 'enrollmentBatches'));
    }
}
