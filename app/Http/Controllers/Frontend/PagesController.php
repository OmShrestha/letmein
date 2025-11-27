<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\TestimonialService;
use Illuminate\View\View;

class PagesController extends Controller
{
    public function __construct(private readonly TestimonialService $site)
    {
    }

    public function about(): View
    {
        $data['testimonials'] = $this->site->getTestimonials();
        return view('frontend.about', $data);
    }

    public function portfolio(): View
    {
        $data['featuredServices'] = $this->site->getFeaturedServices();

        if (request()->has('search')) {
            $data['services'] = $this->site->getServicesBySearch(search: request()->search);
        }

        return view('frontend.portfolio', $data);
    }
}
