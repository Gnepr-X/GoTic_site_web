<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuoteRequest;
use App\Models\Service;
use App\Models\Testimonial;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_quotes' => QuoteRequest::count(),
            'new_quotes' => QuoteRequest::where('status', 'nouveau')->count(),
            'services' => Service::count(),
            'testimonials' => Testimonial::count(),
        ];

        $latestQuotes = QuoteRequest::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'latestQuotes'));
    }
}