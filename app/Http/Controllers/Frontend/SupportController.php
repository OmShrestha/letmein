<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Blog;
use App\Services\BlogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;



class SupportController extends Controller
{

    public function __construct(private readonly BlogService $site)
    {
       
    }

    public function faqs() {
        return view('frontend.support.faq');
    }

    public function appointment() {
        return view('frontend.support.appointment');
    }

    public function ajaxSubmit(Request $request)
{
    $request->validate([
        'name' => 'required|string',
        'email' => 'required|email',
        'mobile' => 'required|string',
        'treatment' => 'required|string',
        'message' => 'nullable|string',
    ]);

    $token = env('CRM_API_TOKEN'); // or paste it directly for testing

    try {
        $response = Http::asForm()
            ->withHeaders([
                'Authorization' => 'Bearer ' . $token,
            ])
            ->post('https://crm.let.com.np/api/appointment', [
                'name' => $request->input('name'),
                'mobile' => $request->input('mobile'),
                'treatment' => $request->input('treatment'),
                'email' => $request->input('email'),
                'message' => $request->input('message') ?? '',
            ]);

        \Log::info('CRM API Response', [
            'status' => $response->status(),
            'body' => $response->body(),
        ]);

        if ($response->successful()) {
            return response()->json([
                'success' => true,
                'message' => $response->json()['message'] ?? 'Appointment submitted.',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Failed to book appointment.',
            'details' => $response->json(),
        ], 400);

    } catch (\Exception $e) {
        \Log::error('API Exception', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);
        return response()->json([
            'success' => false,
            'message' => 'Request error',
            'error' => $e->getMessage(),
        ], 500);
    }
}

    public function handle($slug)
    {
        // Excluded pages (optional)
        $excluded = ['about', 'contact', 'blogs', 'services', 'faqs', 'gallery', 'category', 'appointment-booking', 'bmi-calculator', 'subscribe', 'laravel-filemanager'];

        if (in_array($slug, $excluded)) {
            abort(404); // Or redirect to a static page
        }

        // Check if slug matches a Service

        

        $data['service'] = Service::where('slug', $slug)->first();
        if ($data['service']) {
            return view('frontend.services.show',
            ['service' => $data['service']]
            );
        }

        // Check if slug matches a Blog
        $data['blog'] = Blog::where('slug', $slug)->first();
        if ($data['blog']) {
            $data['categories'] = $this->site->getCategory();
            $data['latest_blogs'] = $this->site->getLatestBlogs();
            return view('frontend.blogs.show',
            [
                'blog' => $data['blog'],
                'categories' => $data['categories'],
                'latest_blogs' => $data['latest_blogs'],
            ]
            );
        }

        // Not found
        abort(404);
    }
}