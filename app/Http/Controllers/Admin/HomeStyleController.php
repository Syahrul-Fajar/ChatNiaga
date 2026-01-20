<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BasicControl;
use App\Models\Page;
use App\Models\PageDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

class HomeStyleController extends Controller
{
    public function index()
    {
        return view('admin.homeStyle.index');
    }

    public function selectHomeStyle($val)
    {
        DB::beginTransaction();
        try {
            if (!in_array($val, ['home-1', 'home-2', 'home-3'])) {
                return response()->json('failed');
            }
            $basicControl = BasicControl::firstOrFail();
            $basicControl->home_style = $val;
            $basicControl->update();

            $rootPageDetails = PageDetail::whereHas('page', function ($q) {
                $q->where('slug', '/');
            })->get();

            $selectedPageDetails = PageDetail::whereHas('page', function ($q) use ($val) {
                $q->where('slug', $val);
            })->get();

            foreach ($selectedPageDetails as $selectedDetail) {
                foreach ($rootPageDetails as $rootDetail) {
                    if ($rootDetail->language_id == $selectedDetail->language_id) {
                        $rootDetail->content = $selectedDetail->content;
                        $rootDetail->sections = $selectedDetail->sections;
                        $rootDetail->save();
                    }
                }
            }
            Artisan::call('cache:clear');
            DB::commit();
            return response()->json('success');
        }catch (\Exception $exception){
            DB::rollBack();
            return response()->json('failed');
        }

    }



}
