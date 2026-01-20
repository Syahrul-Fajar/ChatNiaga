<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Kyc;
use App\Models\Language;
use App\Models\User;
use App\Models\UserKyc;
use App\Traits\ApiResponse;
use App\Traits\Upload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class UserProfileController extends Controller
{
    use ApiResponse,Upload;

    public function editProfile()
    {
        try {
            $user = User::where('id',auth()->id())->first();
            if (!$user){
                return response()->json($this->withError('User not found'));
            }
            $languages = Language::where('status', 1)->select('id', 'name', 'short_name', 'flag','flag_driver', 'rtl', 'default_status')->get();

            $formattedUser = [
                'id' => $user->id,
                'firstname' => $user->firstname,
                'lastname' => $user->lastname,
                'username' => $user->username,
                'email' => $user->email,
                'phone_code' => $user->phone_code,
                'phone' => $user->phone,
                'country_code' => $user->country_code,
                'language_id' => $user->language_id,
                'image' => getFile($user->image_driver, $user->image),
                'address_one' => $user->address_one,
                'address_two' => $user->address_two,
                'state' => $user->state,
                'city' => $user->city,
                'zip_code' => $user->zip_code,
                'status' => $user->status,
                'email_verification' => $user->email_verification,
                'sms_verification' => $user->sms_verification,
                'two_fa_verify' => $user->two_fa_verify,
            ];
            $data['user'] = $formattedUser ;

            $data['languages'] = $languages->map(function ($item) {
                $item->flag = getFile($item->flag_driver, $item->flag);
                return $item;
            });
            return response()->json($this->withSuccess($data));
        }catch (\Exception $e){
            return response()->json($this->withError($e->getMessage()));
        }
    }

    public function updateProfile(Request $request)
    {
        try {
            $languages = Language::all()->map(function ($item) {
                return $item->id;
            });
            $req = $request->except('_method', '_token');
            $user = Auth::user();
            $rules = [
                'first_name' => 'required|string|min:4',
                'last_name' => 'required|string|min:4',
                'username' => "sometimes|required|alpha_dash|min:5|unique:users,username," . $user->id,
                'email' => 'email:rfc,dns|unique:users,email,'. $user->id,
                'phone' => 'required',
                'address_one' => 'required',
                'address_two' => 'required',
                'city' => 'required',
                'state' => 'required',
                'zip_code' => 'required',
                'image' => 'image|mimes:jpg,png,jpeg|max:4096',
                'language_id' => Rule::in($languages),
            ];

            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) {
                return response()->json($this->withError(collect($validator->errors())->collapse()));
            }
            if ($request->hasFile('image')) {
                $image = $this->fileUpload($request->image, config('filelocation.userProfile.path'), null, null, 'webp', 99, $user->image, $user->image_driver);
                if ($image) {
                    $profileImage = $image['path'];
                    $ImageDriver = $image['driver'];
                }
            }
            $user->image = $profileImage ?? $user->image;
            $user->image_driver = $ImageDriver ?? $user->image_driver;

            $user->firstname = $req['first_name'];
            $user->lastname = $req['last_name'];
            $user->username = $req['username'];
            $user->phone_code = $req['phone_code'];
            $user->phone = $req['phone'];
            $user->country_code = $req['country_code'];
            $user->language_id = $req['language_id'];
            $user->email = $req['email'];
            $user->address_one = $req['address_one'];
            $user->address_two = $req['address_two'];
            $user->city = $req['city'];
            $user->state = $req['state'];
            $user->zip_code = $req['zip_code'];
            $user->save();
            return response()->json($this->withSuccess('Updated Successfully'));
        }catch (\Exception $e){
            return response()->json($this->withError($e->getMessage()));
        }
    }


    public function updatePassword(Request $request)
    {
        try {
            $rules = [
                'current_password' => "required",
                'password' => "required|min:5|confirmed",
            ];

            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) {
                return response()->json($this->withError(collect($validator->errors())->collapse()));
            }
            $user = Auth::user();
            if (Hash::check($request->current_password, $user->password)) {
                $user->password = bcrypt($request->password);
                $user->save();
                return response()->json($this->withSuccess('Password Updated Successfully'));
            } else {
                return response()->json($this->withError('Current password did not match'));
            }
        }catch (\Exception $e){
            return response()->json($this->withError($e->getMessage()));
        }
    }

    public function getKycVerification()
    {
        try {
            $checkUserKyc = UserKyc::where('user_id', auth()->id())->get();
            foreach ($checkUserKyc as $userKyc) {
                if ($userKyc->status == 0) {
                    $data['submitable'] = false;
                    $data['msg'] = 'Your KYC verification is pending';
                }
                if ($userKyc->status == 1) {
                    $data['submitable'] = true;
                    $data['msg'] = 'Your KYC verification is verified';
                }
                if ($userKyc->status == 2) {
                    $data['submitable'] = true;
                    $data['msg'] = 'Your KYC verification is rejected by admin';
                }
            }
            $data['kyc'] = Kyc::where('status', 1)->get();
            return response()->json($this->withSuccess($data));
        } catch (\Exception $e) {
            return response()->json($this->withError($e->getMessage()));
        }
    }

    public function kycVerificationSubmit(Request $request)
    {
        try {
            $checkKyc = UserKyc::where('user_id', auth()->id())->get();

            foreach ($checkKyc as $kyc) {
                if ($kyc->status == 0 || $kyc->status == 1) {
                    return response()->json($this->withError('KYC has already been submitted.'));
                }
            }
            foreach ($checkKyc as $kyc) {
                if ($kyc->status == 2) {
                    $kyc->delete();
                }
            }
            $kyc = Kyc::where('id', $request->type)->where('status', 1)->first();
            if (!$kyc) {
                return response()->json($this->withError('KYC not found.'));
            }
            $params = $kyc->input_form;
            $reqData = $request->except('_token', '_method');
            $rules = [];
            if ($params != null) {
                foreach ($params as $key => $cus) {
                    $rules[$key] = [$cus->validation == 'required' ? $cus->validation : 'nullable'];
                    if ($cus->type == 'file') {
                        $rules[$key][] = 'image';
                        $rules[$key][] = 'mimes:jpeg,jpg,png';
                        $rules[$key][] = 'max:2048';
                    } elseif ($cus->type == 'text') {
                        $rules[$key][] = 'max:191';
                    } elseif ($cus->type == 'number') {
                        $rules[$key][] = 'numeric';
                    } elseif ($cus->type == 'textarea') {
                        $rules[$key][] = 'min:3';
                        $rules[$key][] = 'max:300';
                    }
                }
            }

            $validator = Validator::make($reqData, $rules);
            if ($validator->fails()) {
                return response()->json($this->withError(collect($validator->errors())->collapse()));
            }

            $reqField = [];
            foreach ($request->except('_token', '_method', 'type') as $k => $v) {
                foreach ($params as $inKey => $inVal) {
                    if ($k == $inKey) {
                        if ($inVal->type == 'file' && $request->hasFile($inKey)) {
                            try {
                                $file = $this->fileUpload($request[$inKey], config('filelocation.kyc.path'));
                                $reqField[$inKey] = [
                                    'field_name' => $inVal->field_name,
                                    'field_label' => $inVal->field_label,
                                    'field_value' => $file['path'],
                                    'field_driver' => $file['driver'],
                                    'validation' => $inVal->validation,
                                    'type' => $inVal->type,
                                ];
                            } catch (\Exception $exp) {
                                return response()->json($this->withError("Could not upload your {$inKey}"));
                            }
                        } else {
                            $reqField[$inKey] = [
                                'field_name' => $inVal->field_name,
                                'field_label' => $inVal->field_label,
                                'validation' => $inVal->validation,
                                'field_value' => $v,
                                'type' => $inVal->type,
                            ];
                        }
                    }
                }
            }
            UserKyc::create([
                'user_id' => auth()->id(),
                'kyc_id' => $kyc->id,
                'kyc_type' => $kyc->name,
                'kyc_info' => $reqField
            ]);

            return response()->json($this->withSuccess("KYC Submitted Successfully"));
        } catch (\Exception $e) {
            return response()->json($this->withError($e->getMessage()));
        }
    }

    public function kycVerificationSubmitList()
    {
        try {
            $userKycs = UserKyc::where('user_id', Auth::id())->get();
            $userKycs->map(function ($userKyc) {
                $userKyc['status'] = $userKyc->status == 0 ? 'Pending' : ($userKyc->status == 1 ? 'Verified' : 'Rejected');
            });
            return response()->json($this->withSuccess($userKycs));
        } catch (\Exception $e) {
            return response()->json($this->withError($e->getMessage()));
        }
    }



}
