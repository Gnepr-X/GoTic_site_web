<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Setting;
use App\Models\Testimonial;

class HomeController extends Controller
{
    public function index()
    {
        $services = Service::active()->get();
        $testimonials = Testimonial::published()->get();
        $settings = Setting::all()->pluck('value', 'key');

        return view('home.index', compact('services', 'testimonials', 'settings'));
    }
}