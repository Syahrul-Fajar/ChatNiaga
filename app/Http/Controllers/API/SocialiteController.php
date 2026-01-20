<?php

namespace App\Http\Controllers\API;

use App\Helpers\UserSystemInfo;
use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Models\User;
use App\Models\UserLogin;
use App\Traits\ApiResponse;
use App\Traits\Upload;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SocialiteController extends Controller
{
    use ApiResponse, Upload;

    public function config()
    {
        $data = [
            'google' => [
                'google_client_id' => env('GOOGLE_CLIENT_ID'),
                'google_client_secret' => env('GOOGLE_CLIENT_SECRET'),
                'google_redirect_uri' => env('GOOGLE_REDIRECT_URI'),
                'google_status' => config('socialite.google_status'),
            ],
            'facebook' => [
                'facebook_client_id' => env('FACEBOOK_CLIENT_ID'),
                'facebook_client_secret' => env('FACEBOOK_CLIENT_SECRET'),
                'facebook_redirect_uri' => env('FACEBOOK_REDIRECT_URL'),
                'facebook_status' => config('socialite.facebook_status'),
            ],
            'github' => [
                'github_client_id' => env('GITHUB_CLIENT_ID'),
                'github_client_secret' => env('GITHUB_CLIENT_SECRET'),
                'github_redirect_uri' => env('GITHUB_REDIRECT_URL'),
                'github_status' => config('socialite.github_status'),
            ]
        ];
        return response()->json($this->withSuccess($data));
    }

    public function socialiteLogin(Request $request)
    {

        try {
            $columName = $request->socialite.'_id';
            $searchUser = User::where($columName, $request->id)->first();
            if ($searchUser) {
                $token = $searchUser->createToken('authToken')->plainTextToken;
                return response()->json($this->withSuccess([
                    'message' => 'User Logged in successfully',
                    'token' => $token,
                    'url' => route('user.dashboard')
                ]));
            } else {
                $languageId = Language::select('id')->where('default_status', 1)->first()->id ?? null;

                $newUser = new User();
                $newUser->firstname = $request->name;
                $newUser->email = $request->email;
                $newUser->username = $request->name;
                $newUser->password = Hash::make($request->nickname);
                $newUser->$columName = $request->id;
                $newUser->language_id = $languageId;
                $newUser->email_verification = (basicControl()->email_verification) ? 0 : 1;
                $newUser->sms_verification = (basicControl()->sms_verification) ? 0 : 1;
                $newUser->save();

                $this->extraWorkWithRegister($newUser);
                $token = $newUser->createToken('authToken')->plainTextToken;
                return response()->json([
                    'message' => 'User Logged in successfully',
                    'token' => $token,
                    'url' => route('user.dashboard')
                ]);
            }
        } catch (\Exception $e) {
            return response()->json($this->withError([
                'message' => $e->getMessage(),
                'url' => route('login')
            ]));
        }
    }

    public function extraWorkWithRegister($newUser): void
    {
        $newUser->last_login = Carbon::now();
        $newUser->last_seen = Carbon::now();
        $newUser->two_fa_verify = ($newUser->two_fa == 1) ? 0 : 1;
        $newUser->save();

        $info = @json_decode(json_encode(getIpInfo()), true);
        $ul['user_id'] = $newUser->id;

        $ul['longitude'] = (!empty(@$info['long'])) ? implode(',', $info['long']) : null;
        $ul['latitude'] = (!empty(@$info['lat'])) ? implode(',', $info['lat']) : null;
        $ul['country_code'] = (!empty(@$info['code'])) ? implode(',', $info['code']) : null;
        $ul['location'] = (!empty(@$info['city'])) ? implode(',', $info['city']) . (" - " . @implode(',', @$info['area']) . "- ") . @implode(',', $info['country']) . (" - " . @implode(',', $info['code']) . " ") : null;
        $ul['country'] = (!empty(@$info['country'])) ? @implode(',', @$info['country']) : null;

        $ul['ip_address'] = UserSystemInfo::get_ip();
        $ul['browser'] = UserSystemInfo::get_browsers();
        $ul['os'] = UserSystemInfo::get_os();
        $ul['get_device'] = UserSystemInfo::get_device();

        UserLogin::create($ul);
    }
}
