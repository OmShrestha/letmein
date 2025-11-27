<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\ServiceService;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public const VIEW_PATH = 'frontend.';

    public function __construct(private readonly ServiceService $site)
    {
        $this->middleware('increment.views:service,' . request()->route('service') . ', slug')
            ->only('show');
    }

    public function index(Request $request) {
        $data = [];
        if ($request->has('search')) {
            $data['services'] = $this->site->getServicesBySearch(search: $request->search);
        }

        $posts = [
            'categories' => $this->site->getCategory(),
            'services' => $this->site->getLatestServices(),
            'popularPosts' => $this->site->getPopularServices(),
            'breakingNews' => $this->site->getBreakingNews(),
        ];

        $data = array_merge(
            $posts, $data
        );

        // print_r($posts['blogs']->toArray());die;

        return view(self::VIEW_PATH . 'service.index', $data);
       
    }

    public function show($service)
    {   
         $data['service'] = $this->site->getService(service: $service);
         return view('frontend.services.show',
            ['service' => $data['service']]
        );
    }
}
