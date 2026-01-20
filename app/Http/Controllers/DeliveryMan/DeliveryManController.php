<?php

namespace App\Http\Controllers\DeliveryMan;

use App\Http\Controllers\Controller;
use App\Models\Content;
use App\Models\Kyc;
use App\Models\Language;
use App\Models\Order;
use App\Models\Page;
use App\Models\Payout;
use App\Models\ProductPurchaseInfo;
use App\Traits\Upload;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Stevebauman\Purify\Facades\Purify;
use function Clue\StreamFilter\fun;

class DeliveryManController extends Controller
{
    use Upload;
    public function __construct()
    {
        $this->theme = template();
    }

    public function dashboard()
    {
        $productPurchaseInfo = ProductPurchaseInfo::with('order')
            ->where('delivery_man_id', auth()->guard('deliveryman')->id())
            ->get();
        $payout = Payout::where('delivery_man_id', Auth::id());
        $currentMonth = Carbon::now()->month;

        $data['balance'] = auth()->guard('deliveryman')->user()->balance;
        $data['last_payout'] = $payout->latest()->first()->amount_in_base_currency ?? 0;
        $data['this_month_order'] = $productPurchaseInfo->filter(function ($productPurchaseInfo) use ($currentMonth) {
            return $productPurchaseInfo->created_at->month == $currentMonth;
        })->count();

        $data['this_month_earning'] = $productPurchaseInfo->filter(function ($productPurchaseInfo) use ($currentMonth) {
            return $productPurchaseInfo->created_at->month == $currentMonth && $productPurchaseInfo->order->status == 3 || $productPurchaseInfo->order->status == 4; //  3 => shipped,  4 => completed,
        })->sum('delivery_man_charge');

        $data['total_delivered_order'] = $productPurchaseInfo->filter(function ($productPurchaseInfo) {
            return $productPurchaseInfo->order->status == 3 || $productPurchaseInfo->order->status == 4; //  3 => shipped,  4 => completed,
        })->count();

        $data['total_earned'] = $productPurchaseInfo->filter(function ($productPurchaseInfo) use ($currentMonth) {
            return $productPurchaseInfo->order->status == 3 || $productPurchaseInfo->order->status == 4; //  3 => shipped,  4 => completed,
        })->sum('delivery_man_charge');

        $data['product_amount_collection'] = auth()->guard('deliveryman')->user()->product_amount_collection;

        $data['firebaseNotify'] = config('firebase');

        return view($this->theme . 'delivery-man.dashboard', $data);
    }

    public function login()
    {
        if ($this->deliveryManLogin()) {
            return redirect()->route('deliveryman.dashboard');
        }
        $pageSeo = Page::where('slug', 'login')->first();
        $pageSeo['sub_title'] = 'delivery-man';
        $pageSeo['breadcrumb_image'] = $pageSeo->breadcrumb_status == 1 ?  getFile($pageSeo->breadcrumb_image_driver, $pageSeo->breadcrumb_image) : null;
        $data['content'] = Content::with('contentDetails')->where('name', 'login')->where('type', 'single')->first();
        return view($this->theme . 'delivery-man.login', $data, compact('pageSeo'));
    }

    protected function deliveryManLogin()
    {
        $deliveryman = Auth::guard('deliveryman')->user();
        return $deliveryman !== null;
    }

    public function attempLogin(Request $request)
    {
        $this->validate($request, [
            'username' => 'required',
            'password' => 'required|min:6'
        ], [
            'username.required' => 'Username or Email field is required'
        ]);
        if ($this->deliveryManLogin()) {
            return redirect()->route('home');
        };
        $username = $request->username;
        $credentials = [];
        if (filter_var($username, FILTER_VALIDATE_EMAIL)) {
            $credentials['email'] = $username;
        } else {
            $credentials['username'] = $username;
        }

        $credentials['password'] = $request->password;

        if (Auth::guard('deliveryman')->attempt($credentials, $request->get('remember'))) {
            return redirect()->route("deliveryman.dashboard");
        }

        return back()
            ->withInput($request->only('username', 'remember'))
            ->withErrors(['username' => 'These credentials do not match our records']);
    }


    public function profile()
    {
        $data['deliveryman'] = Auth::guard('deliveryman')->user();
        return view($this->theme . 'delivery-man.profile.index', $data);
    }

    public function profileUpdate(Request $request)
    {
        $user = $this->user = Auth::guard('deliveryman')->user();
        $req = Purify::clean($request->except('_token', '_method'));
        $rules = [
            'name' => 'sometimes|required',
            'username' => 'sometimes|required|unique:delivery_mens,username,' . $user->id,
            'email' => 'sometimes|required|email|unique:delivery_mens,email,' . $user->id,
            'phone' => 'sometimes|required',
            'address' => 'sometimes|required',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user->name = $req['name'];
        $user->username = $req['username'];
        $user->email = $req['email'];
        $user->phone = $req['phone'];
        $user->address = $req['address'];
        $user->save();
        return back()->with('success', 'Updated Successfully.');
    }

    public function profileUpdateImage(Request $request)
    {
        $allowedExtensions = array('jpg', 'png', 'jpeg');
        $image = $request->image;

        $this->validate($request, [
            'image' => [
                'required',
                'max:4096',
                function ($fail) use ($image, $allowedExtensions) {
                    $ext = strtolower($image->getClientOriginalExtension());
                    if (($image->getSize() / 1000000) > 2) {
                        throw ValidationException::withMessages(['image' => "Images MAX  2MB ALLOW!"]);
                    }
                    if (!in_array($ext, $allowedExtensions)) {
                        throw ValidationException::withMessages(['image' => "Only png, jpg, jpeg images are allowed"]);
                    }
                }
            ]
        ]);

        $user = $this->user = Auth::guard('deliveryman')->user();
        if ($request->hasFile('image')) {
            $image = $this->fileUpload($request->image, config('filelocation.deliveryManProfile.path'), null, null, 'webp', 80, $user->image, $user->image_driver);
            if ($image) {
                $profileImage = $image['path'];
                $ImageDriver = $image['driver'];
            }
        }
        $user->image = $profileImage ?? $user->image;
        $user->image_driver = $ImageDriver ?? $user->image_driver;
        $user->save();
        return response()->json([
            'message' => 'Profile Image Updated Successfully.',
        ]);
    }

    public function profileUpdatePassword(Request $request)
    {
        $rules = [
            'current_password' => "required",
            'password' => "required|min:5|confirmed",
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $validator->errors()->add('password', '1');
            return back()->withErrors($validator)->withInput();
        }
        $user = Auth::user();
        try {
            if (Hash::check($request->current_password, $user->password)) {
                $user->password = bcrypt($request->password);
                $user->save();
                return back()->with('success', 'Password Changes successfully.');
            } else {
                throw new \Exception('Current password did not match');
            }
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function logout(Request $request)
    {
        Auth::guard('deliveryman')->logout();
        $request->session()->invalidate();
        return redirect()->route('deliveryman.login');
    }




}
