<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;
use Stevebauman\Purify\Facades\Purify;

class FacebookPixelSetupController extends Controller
{
    public function index()
    {
        return view('admin.control_panel.pixel_setup.index');
    }

    public function update(Request $request)
    {
        $purifiedData = Purify::clean($request->all());

        $validator = Validator::make($purifiedData, [
            'facebook_access_token' => 'required|min:3',
            'facebook_pixel_id' => 'required|min:3',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
        $purifiedData = (object)$purifiedData;

        $basic = basicControl();
        $basic->facebook_pixel = $purifiedData->facebook_pixel;
        $basic->save();

        $envPath = base_path('.env');
        $env = file($envPath);
        $env = $this->set('FACEBOOK_ACCESS_TOKEN', $purifiedData->facebook_access_token, $env);
        $env = $this->set('FACEBOOK_PIXEL_ID', $purifiedData->facebook_pixel_id, $env);

        $fp = fopen($envPath, 'w');
        fwrite($fp, implode($env));
        fclose($fp);
        Artisan::call('optimize:clear');
        return back()->with('success', 'Successfully Updated');
    }

    private function set($key, $value, $env)
    {
        foreach ($env as $env_key => $env_value) {
            $entry = explode("=", $env_value, 2);
            if ($entry[0] == $key) {
                $env[$env_key] = $key . "=" . $value . "\n";
            } else {
                $env[$env_key] = $env_value;
            }
        }
        return $env;
    }
}
