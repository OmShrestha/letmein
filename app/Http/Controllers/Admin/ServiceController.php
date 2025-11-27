<?php

namespace App\Http\Controllers\Admin;

use App\Models\BasicExtended;
use App\Models\BasicExtra;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use App\Models\Service;
use App\Models\ServiceFaq;
use App\Models\Scategory;
use App\Models\Language;
use App\Models\Megamenu;
use Validator;
use Session;

class ServiceController extends Controller
{

    public function settings()
    {
        $data['abex'] = BasicExtra::first();
        return view('admin.service.settings', $data);
    }

    public function updateSettings(Request $request)
    {
        $bexs = BasicExtra::all();
        foreach ($bexs as $bex) {
            $bex->service_category = $request->service_category;
            $bex->save();
        }

        $request->session()->flash('success', 'Settings updated successfully!');
        return back();
    }

    public function index(Request $request)
    {
        $lang = Language::where('code', $request->language)->first();

        $lang_id = $lang->id;
        $data['services'] = Service::where('language_id', $lang_id)->orderBy('id', 'DESC')->get();

        $data['lang_id'] = $lang_id;

        return view('admin.service.service.index', $data);
    }

    public function edit($id)
    {
        $data['service'] = Service::with('faqs')->findOrFail($id);
        $data['ascats'] = Scategory::where('status', 1)->where('language_id', $data['service']->language_id)->get();
       
        return view('admin.service.service.edit', $data);
    }

    public function store(Request $request)
    {
        $image = $request->image;
        $icon = $request->icon;
        $allowedExts = array('jpg', 'png', 'jpeg', 'svg');
        $extImage = pathinfo($image, PATHINFO_EXTENSION);

        $language = Language::find($request->language_id);
        $be = $language->basic_extended;

        $messages = [
            'language_id.required' => 'The language field is required'
        ];
        
        if($request->slug){
            $slug = $request->slug;
        }else{
            $slug = make_slug($request->title);
        }

        $rules = [
            'language_id' => 'required',
            'image' => 'required',
            'title' => [
                'required',
                'max:255',
                function ($attribute, $value, $fail) use ($slug) {
                    $services = Service::all();
                    foreach ($services as $key => $service) {
                        if (strtolower($slug) == strtolower($service->slug)) {
                            $fail('The title field must be unique.');
                        }
                    }
                }
            ],
            'serial_number' => 'required',
            'content' => 'required',
            'icon' => 'required',
            'details_page_status' => 'required',
            'summary' => 'required',
        ];
        if ($request->filled('image')) {
            $rules['image'] = [
                function ($attribute, $value, $fail) use ($extImage, $allowedExts) {
                    if (!in_array($extImage, $allowedExts)) {
                        return $fail("Only png, jpg, jpeg, svg image is allowed");
                    }
                }
            ];
        }

        if ($request->filled('icon')) {
            $rules['icon'] = [
                function ($attribute, $value, $fail) use ($extImage, $allowedExts) {
                    if (!in_array($extImage, $allowedExts)) {
                        return $fail("Only png, jpg, jpeg, svg image is allowed");
                    }
                }
            ];
        }

        // if 'theme version'contains service category
        // if (serviceCategory()) {
            $rules["category"] = 'required';
        // }

        // if 'theme version' doesn't contain service category
        if ($request->details_page_status == 0) {
            $rules["content"] = 'nullable';
        }

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            $errmsgs = $validator->getMessageBag()->add('error', 'true');
            return response()->json($validator->errors());
        }

        $service = new Service;
        $service->language_id = $request->language_id;
        $service->title = $request->title;

        if ($request->filled('image')) {
            $filename = uniqid() .'.'. $extImage;
            @copy($image, 'assets/frontend/images/services/' . $filename);
            $service->main_image = $filename;
        }
        if ($request->hasFile('icon')) {
            $file = $request->file('icon');
            $extIcon = $file->getClientOriginalExtension();
            $iconName = uniqid() . '.' . $extIcon;
            $file->move(public_path('assets/frontend/images/services/'), $iconName);
            $service->icon = $iconName;
        }

        $service->slug = $slug;
        // if 'theme version'contains service category
        // if (serviceCategory()) {
             $service->scategory_id = $request->category;
        // }
        $service->summary = $request->summary;
        $service->details_page_status = $request->details_page_status;
        $service->meta_title = $request->meta_title;
        $service->meta_description = $request->meta_description;
        $service->meta_keywords = $request->meta_keywords;
        $service->serial_number = $request->serial_number;
        $service->content = str_replace(url('/') . '/assets/frontend/images/', "{base_url}/assets/frontend/images/", $request->content);
        $service->save();

        $this->setFAQForServices($request, $service);

        Session::flash('success', 'Service added successfully!');
        return "success";
    }

    public function update(Request $request)
    {
        if($request->slug){
            $slug = $request->slug;
        }else{
            $slug = make_slug($request->title);
        }
        $service = Service::findOrFail($request->service_id);
        $serviceId = $request->service_id;

        $image = $request->image;
        $allowedExts = array('jpg', 'png', 'jpeg', 'svg');
        $extImage = pathinfo($image, PATHINFO_EXTENSION);

        $language = Language::find($service->language_id);
        $be = $language->basic_extended;

        $rules = [
            'title' => [
                'required',
                'max:255',
                function ($attribute, $value, $fail) use ($slug, $serviceId) {
                    $services = Service::all();
                    foreach ($services as $key => $service) {
                        if ($service->id != $serviceId && strtolower($slug) == strtolower($service->slug)) {
                            $fail('The title field must be unique.');
                        }
                    }
                }
            ],
            'content' => 'required',
            'serial_number' => 'required',
            'details_page_status' => 'required',
            'summary' => 'required',
        ];

        if ($request->filled('image')) {
            $rules['image'] = [
                function ($attribute, $value, $fail) use ($extImage, $allowedExts) {
                    if (!in_array($extImage, $allowedExts)) {
                        return $fail("Only png, jpg, jpeg, svg image is allowed");
                    }
                }
            ];
        }

            $rules["category"] = 'required';
        

        if ($request->details_page_status == 0) {
            $rules["content"] = 'nullable';
        }

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $errmsgs = $validator->getMessageBag()->add('error', 'true');
            return response()->json($validator->errors());
        }

        $service->title = $request->title;
        $service->slug = $slug;
        $service->scategory_id = $request->category;
        $service->summary = $request->summary;
        $service->details_page_status = $request->details_page_status;
        $service->serial_number = $request->serial_number;
        $service->meta_keywords = $request->meta_keywords;
        $service->meta_title = $request->meta_title;
        $service->meta_description = $request->meta_description;
        $service->content = str_replace(url('/') . '/assets/frontend/images/', "{base_url}/assets/frontend/images/", $request->content);

        if ($request->filled('image')) {
            @unlink('assets/frontend/images/services/' . $service->main_image);
            $filename = uniqid() .'.'. $extImage;
            @copy($image, 'assets/frontend/images/services/' . $filename);
            $service->main_image = $filename;
        }
        if ($request->hasFile('icon')) {
            $file = $request->file('icon');
            $extIcon = $file->getClientOriginalExtension();
            $iconName = uniqid() . '.' . $extIcon;
            $file->move(public_path('assets/frontend/images/services/'), $iconName);
            $service->icon = $iconName;
        }

        $service->save();
        ServiceFaq::where('service_id', $service->id)->delete();
        $this->setFAQForServices($request, $service);

        Session::flash('success', 'Service updated successfully!');
        return "success";
    }

    public function deleteFromMegaMenu($service) {
        // unset service from megamenu for service_category = 1
        $megamenu = Megamenu::where('language_id', $service->language_id)->where('category', 1)->where('type', 'services');
        if ($megamenu->count() > 0) {
            $megamenu = $megamenu->first();
            $menus = json_decode($megamenu->menus, true);
            $catId = $service->scategory->id;
            if (is_array($menus) && array_key_exists("$catId", $menus)) {
                if (in_array($service->id, $menus["$catId"])) {
                    $index = array_search($service->id, $menus["$catId"]);
                    unset($menus["$catId"]["$index"]);
                    $menus["$catId"] = array_values($menus["$catId"]);
                    if (count($menus["$catId"]) == 0) {
                        unset($menus["$catId"]);
                    }
                    $megamenu->menus = json_encode($menus);
                    $megamenu->save();
                }
            }
        }

        // unset service from megamenu for service_category = 0
        $megamenu = Megamenu::where('language_id', $service->language_id)->where('category', 0)->where('type', 'services');
        if ($megamenu->count() > 0) {
            $megamenu = $megamenu->first();
            $menus = json_decode($megamenu->menus, true);
            if (is_array($menus)) {
                if (in_array($service->id, $menus)) {
                    $index = array_search($service->id, $menus);
                    unset($menus["$index"]);
                    $menus = array_values($menus);
                    $megamenu->menus = json_encode($menus);
                    $megamenu->save();
                }
            }
        }
    }

    public function delete(Request $request)
    {
        $service = Service::findOrFail($request->service_id);
        @unlink('assets/frontend/images/services/' . $service->main_image);

        $this->deleteFromMegaMenu($service);

        $service->delete();

        Session::flash('success', 'Service deleted successfully!');
        return back();
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->ids;

        foreach ($ids as $id) {
            $service = Service::findOrFail($id);
            @unlink('assets/frontend/images/services/' . $service->main_image);

            $this->deleteFromMegaMenu($service);

            $service->delete();
        }

        Session::flash('success', 'Services deleted successfully!');
        return "success";
    }

    public function getcats($langid)
    {
        $scategories = Scategory::where('language_id', $langid)->get();

        return $scategories;
    }

    public function feature(Request $request)
    {
        $service = Service::find($request->service_id);
        $service->feature = $request->feature;
        $service->save();

        if ($request->feature == 1) {
            Session::flash('success', 'Featured successfully!');
        } else {
            Session::flash('success', 'Unfeatured successfully!');
        }

        return back();
    }

    public function sidebar(Request $request)
    {
        $service = Service::find($request->service_id);
        $service->sidebar = $request->sidebar;
        $service->save();

        if ($request->sidebar == 1) {
            Session::flash('success', 'Enabled successfully!');
        } else {
            Session::flash('success', 'Disabled successfully!');
        }

        return back();
    }

      /**
     * @param Request $request
     * @param Blog $blog
     */
    private function setFAQForServices(Request $request, Service $service): void
    {
        $faq_questions = $request->input('faq_question');
        $faq_answers   = $request->input('faq_answer');
        if (!is_null($faq_questions) && !is_null($faq_answers)) {
            for ($i = 0; $i < count($faq_questions); $i++) {
                ServiceFaq::create([
                    'service_id'  => $service->id,
                    'question' => $faq_questions[$i],
                    'answer'   => $faq_answers[$i]
                ]);
            }
        }
    }
}
