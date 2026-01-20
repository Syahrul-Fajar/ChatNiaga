<?php

namespace App\Http\Controllers;

use App\Models\Language;
use App\Models\Page;
use App\Models\PageDetail;
use App\Models\Subscriber;
use App\Services\FacebookPixelService;
use App\Traits\Frontend;
use FacebookAds\Object\ServerSide\CustomData;
use FacebookAds\Object\ServerSide\UserData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class FrontendController extends Controller
{
    use Frontend;

    public function page($slug = '/')
    {

         try {
            $selectedTheme = basicControl()->theme ?? 'light';
            $existingSlugs = collect([]);
            DB::table('pages')->select('slug')->get()->map(function ($item) use ($existingSlugs) {
                $existingSlugs->push($item->slug);
            });

            if (!in_array($slug, $existingSlugs->toArray())) {
                abort(404);
            }

            $pageDetails = PageDetail::with('page')
                ->whereHas('page', function ($query) use ($slug, $selectedTheme) {
                    $query->where(['slug' => $slug, 'template_name' => $selectedTheme]);
                })
                ->firstOrFail();


            $pageSeo = $pageDetails->page;
            $pageSeo->breadcrumb_image = $pageSeo->breadcrumb_status ? getFile($pageSeo->breadcrumb_image_driver, $pageSeo->breadcrumb_image) : null;

            $sectionsData = $this->getSectionsData($pageDetails->sections, $pageDetails->content, $selectedTheme);
            $slug = $slug == '/' ? 'Home' : ucfirst($slug);


            return view("themes.{$selectedTheme}.page", compact('sectionsData', 'pageSeo', 'slug'));

         } catch (\PDOException $exception) {
             \Cache::forget('ConfigureSetting');
            if ($$exception->getCode() == 1049) {
                die('Unable to establish a connection to the database. Please check your connection settings and try again later');
            }
             return redirect()->route('instructionPage');
         }
    }


    public function subscribe(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email|max:255|unique:subscribers'
            ]);
            $data = new Subscriber();
            $data->email = $request->email;
            $data->save();

            $fbc = $_COOKIE["_fbc"] ?? null;
            $fbp = $_COOKIE["_fbp"] ?? null;
            $eventId = substr($fbc, -8);
            $eventName = 'Subscribe';
            if (isset($fbc) && isset($fbp)) {
                $userData = (new UserData())
                    ->setClientIpAddress($_SERVER['REMOTE_ADDR'])
                    ->setClientUserAgent($_SERVER['HTTP_USER_AGENT'])
                    ->setFbc($fbc)
                    ->setFbp($fbp);
                $customData = (new CustomData())
                    ->setContentIds([$data->id])
                    ->setContentName($data->email)
                    ->setContentType('subscribe');
                FacebookPixelService::eventTrigger($userData, $customData, $eventId, $eventName, null);
            }
            return redirect(url()->previous() . '#subscribe')->with('success', 'Subscribed Successfully');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    public function language($code)
    {
        $language = Language::where('short_name', $code)->first();

        if (!$language) $code = 'en';

        session()->put('lang', $code);
        session()->put('rtl', $language ? $language->rtl : 0);
        return response()->json(['success' => 1]);
    }


}
