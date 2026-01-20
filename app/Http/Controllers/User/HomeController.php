<?php

namespace App\Http\Controllers\User;


use App\Helpers\GoogleAuthenticator;
use App\Http\Controllers\Controller;
use App\Jobs\UpdateProductCountJob;
use App\Models\Deposit;
use App\Models\Gateway;
use App\Models\Kyc;
use App\Models\Language;
use App\Models\Order;
use App\Models\Payout;
use App\Models\Product;
use App\Models\ProductPurchaseDetails;
use App\Models\ProductPurchaseInfo;
use App\Models\User;
use App\Models\UserKyc;
use App\Models\Visitor;
use App\Models\WishList;
use App\Traits\Upload;
use Carbon\Carbon;
use hisorange\BrowserDetect\Parser as Browser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use PragmaRX\Google2FA\Google2FA;
use Yajra\DataTables\Facades\DataTables;


class HomeController extends Controller
{
    use Upload;

    public function __construct()
    {
        $this->middleware(['auth']);
        $this->middleware(function ($request, $next) {
            $this->user = auth()->user();
            return $next($request);
        });
        $this->theme = template();
    }

    public function saveToken(Request $request)
    {
        Auth::user()
            ->fireBaseToken()
            ->create([
                'token' => $request->token,
            ]);
        return response()->json([
            'msg' => 'token saved successfully.',
        ]);
    }

    public function index()
    {


        $user = Auth::user();


        $data['balance'] = $user->balance;
        //for seller
        if ($user->customer_type == 1){
            $productPurchaseDetails = ProductPurchaseDetails::with('productPurchaseInfo')
                ->where('vendor_id', Auth::id())
                ->get();

            $payout = Payout::where('user_id', Auth::id());
            $currentMonth = Carbon::now();
            $previousMonth = $currentMonth->subMonth();

            $data['last_payout'] = $payout->latest()->first()->amount_in_base_currency ?? 0;
            $data['this_month_order'] = $productPurchaseDetails->filter(function ($query) use ($currentMonth) {
                return $query->created_at->month === $currentMonth;
            })->pluck('product_purchase_infos_id')->unique()->count();

            $data['this_month_earning'] = $productPurchaseDetails->filter(function ($query) use ($currentMonth) {
                return $query->created_at->month === $currentMonth;
            })->map(function ($qq) {
                return $qq->price * $qq->quantity;
            })->sum();

            $data['previous_month_earning'] = $productPurchaseDetails->filter(function ($query) use ($previousMonth) {
                return $query->created_at->month === $previousMonth;
            })->map(function ($qq) {
                return $qq->price * $qq->quantity;
            })->sum();

            $data['total_orders'] = $productPurchaseDetails->pluck('product_purchase_infos_id')->unique()->count();

            $today = Carbon::today();
            $data['today_orders'] = $productPurchaseDetails->filter(function ($order) use ($today) {
                return $order->created_at->toDateString() === $today->toDateString();
            })->count();

            $data['total_earned'] = $productPurchaseDetails->map(function ($query) {
                return $query->price * $query->quantity;
            })->sum();

            $data['previous_total_earned'] = $productPurchaseDetails->filter(function ($query) use ($previousMonth) {
                return $query->created_at->month === $previousMonth;
            })->map(function ($qq) {
                return $qq->price * $qq->quantity;
            })->sum();

            $data['onlineTotalSales'] = $productPurchaseDetails->map(function ($query) {
                if ($query->productPurchaseInfo && $query->productPurchaseInfo->order_type === 'ONLINE_STORE') {
                    return $query->price * $query->quantity;
                }
                return 0;
            })->sum();
            $data['inStoreTotalSales'] = $productPurchaseDetails->map(function ($query) {
                if ($query->productPurchaseInfo && $query->productPurchaseInfo->order_type === 'IN_STORE') {
                    return $query->price * $query->quantity;
                }
                return 0;
            })->sum();

            $productCounts = ProductPurchaseDetails::pluck('product_id')->countBy()->toArray();
            arsort($productCounts);
            $maxCounts = array_slice($productCounts, 0, 10, true);
            $maxCountKeys = array_keys($maxCounts);

            $products = Product::query()
                ->with(['media','vendor'])
                ->whereIn('id', $maxCountKeys)
                ->get();
            $data['topProducts'] = $products->map(function($product) use ($maxCounts) {
                $product->count = $maxCounts[$product->id] ?? 0;
                return $product;
            })->sortByDesc('count')->values();

            $visitor = Visitor::selectRaw('
                    COUNT(*) as totalVisitorCount,
                    COUNT(DISTINCT ip_address) as uniqueVisitorCount,
                    SUM(CASE WHEN DATE(created_at) = ? THEN 1 ELSE 0 END) as todayVisitorCount,
                    SUM(CASE WHEN DATE(created_at) = ? THEN 1 ELSE 0 END) as yesterdayVisitorCount
                ', [Carbon::today()->toDateString(), Carbon::yesterday()->toDateString()])
                ->first();

            $data['totalVisitorCount'] = $visitor->totalVisitorCount;
            $data['uniqueVisitorCount'] = $visitor->uniqueVisitorCount;
            $data['todayVisitorCount'] = $visitor->todayVisitorCount;
            $data['yesterdayVisitorCount'] = $visitor->yesterdayVisitorCount;

        }else{
            $orders = Order::where('user_id', Auth::id())->get();

            $currentMonth = Carbon::now()->month;
            $data['this_month_order'] = $orders->filter(function ($query) use ($currentMonth) {
                return $query->created_at->month == $currentMonth;
            })->pluck('user_id')->count();

            $data['total_orders'] = $orders->count();
            $data['wishlist'] = Wishlist::where('user_id', Auth::id())->count();
        }

        $data['firebaseNotify'] = config('firebase');
        return view(template() . 'user.dashboard', $data, compact('user'));
    }

    public function kycShow($slug, $id)
    {
        $kyc = Kyc::query()->where('status',1);
        $data['kycs'] = (clone $kyc)->get();
        $data['kyc'] = (clone $kyc)->findOrFail($id);
        return view($this->theme . 'user.kyc.show', $data);
    }

    public function profile()
    {
        $data['basicControl'] = basicControl();
        $data['user'] = Auth::user();
        $data['languages'] = Language::all();
        $data['allKyc'] = Kyc::with('userKyc')->where('status', 1)->get();
        return view(template() . 'user.profile.my_profile', $data);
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
        $user = Auth::user();
        if ($request->hasFile('image')) {
            $image = $this->fileUpload($request->image, config('filelocation.userProfile.path'), null,null, 'webp', 99, $user->image, $user->image_driver);
            if ($image) {
                $profileImage = $image['path'];
                $ImageDriver = $image['driver'];
            }
        }
        $user->image = $profileImage ?? $user->image;
        $user->image_driver = $ImageDriver ?? $user->image_driver;
        $user->save();
        return response()->json([
            'imageUrl' => getFile($user->image_driver, $user->image),
            'message' => 'Profile Image Updated Successfully.',
        ]);
    }

    public function profileUpdate(Request $request)
    {
        $languages = Language::all()->map(function ($item) {
            return $item->id;
        });

        $req = $request->except('_method', '_token');
        $user = Auth::user();
        $rules = [
            'first_name' => 'required|string|min:1',
            'last_name' => 'required|string|min:1',
            'email' => 'email:rfc,dns',
            'phone' => 'required',
            'username' => "sometimes|required|alpha_dash|min:5|unique:users,username," . $user->id,
            'address' => 'required',
            'language_id' => Rule::in($languages),
        ];
        $message = [
            'firstname.required' => 'First Name field is required',
            'lastname.required' => 'Last Name field is required',
        ];

        $validator = Validator::make($req, $rules, $message);
        if ($validator->fails()) {
            $validator->errors()->add('profile', '1');
            return back()->withErrors($validator)->withInput();
        }
        $user->language_id = $req['language_id'];
        $user->firstname = $req['first_name'];
        $user->lastname = $req['last_name'];
        $user->email = $req['email'];
        $user->phone = $req['phone'];
        $user->username = $req['username'];
        $user->address_one = $req['address'];
        $user->save();
        return back()->with('success', 'Updated Successfully.');
    }


    public function updatePassword(Request $request)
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

    public function kycVerificationSubmit(Request $request)
    {
        $kyc = Kyc::where('id', $request->type)->where('status', 1)->firstOrFail();
        $params = $kyc->input_form;
        $reqData = $request->except('_token', '_method');
        $rules = [];
        if ($params !== null) {
            foreach ($params as $key => $cus) {
                $rules[$key] = [$cus->validation == 'required' ? $cus->validation : 'nullable'];
                if ($cus->type === 'file') {
                    $rules[$key][] = 'image';
                    $rules[$key][] = 'mimes:jpeg,jpg,png';
                    $rules[$key][] = 'max:2048';
                } elseif ($cus->type === 'text') {
                    $rules[$key][] = 'max:191';
                } elseif ($cus->type === 'number') {
                    $rules[$key][] = 'integer';
                } elseif ($cus->type === 'textarea') {
                    $rules[$key][] = 'min:3';
                    $rules[$key][] = 'max:300';
                }
            }
        }

        $validator = Validator::make($reqData, $rules);
        if ($validator->fails()) {
            $validator->errors()->add('kyc', 'Your unique error message for the kyc field');
            return back()->withErrors($validator)->withInput();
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
                            session()->flash('error', 'Could not upload your ' . $inKey);
                            return back()->withInput();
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
        return back()->with('success', 'KYC Sent Successfully');
    }


    public function deleteAccount($id)
    {
        $userData = User::find($id);
        $userData->delete();
        return redirect('/')->with('error', 'Account has been deleted successfully');
    }

    public function addFund()
    {
        $data['basic'] = basicControl();
        $data['gateways'] = Gateway::where('status', 1)->orderBy('sort_by', 'ASC')->get();
        return view(template() . 'user.fund.add_fund', $data);
    }

    public function fund(Request $request)
    {
        return view($this->theme . 'user.fund.index');
    }

    public function fundSearch(Request $request)
    {
        $search = $request->search['value'];
        $user = Auth::user();
        $funds = Deposit::query()->with(['depositable', 'gateway'])->where('user_id', $user->id)
            ->orderBy('id', 'DESC')
            ->when(!empty($search), function ($query) use ($search) {
                $query->whereHas('gateway', function ($query) use ($search) {
                    $query->where('name', 'LIKE', "%$search%");
                })->orWhere('trx_id', 'LIKE', "%$search%");
            });

        return DataTables::of($funds)
            ->addColumn('no', function () {
                static $counter = 0;
                $counter++;
                return $counter;
            })
            ->addColumn('method', function ($item) {
                return '<span class="d-flex align-items-center me-2">
                                <div class="flex-shrink-0">
                                  <div class="avatar avatar-sm avatar-circle">
                                    <img class="avatar-img" src="'.getFile(optional($item->gateway)->driver, optional($item->gateway)->image).'" alt="">
                                 </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                  <h5 class="text-hover-primary mb-0">'.optional($item->gateway)->name.'</h5>
                                </div>
                              </span>';
            })
            ->addColumn('transactionId', function ($item) {
                return $item->trx_id;
            })
            ->addColumn('amount', function ($item) {
                return currencyPosition(getAmount($item->amount));
            })
            ->addColumn('status', function ($item) {
                if ($item->status == 0) {
                    return ' <span class="badge bg-soft-warning text-warning">
                                    <span class="legend-indicator bg-warning"></span> ' . trans('Pending') . '
                                </span>';
                } else if ($item->status == 1) {
                    return '<span class="badge bg-soft-success text-success">
                                    <span class="legend-indicator bg-success"></span> ' . trans('Success') . '
                                </span>';
                } else if ($item->status == 2) {
                    return ' <span class="badge bg-soft-warning text-warning">
                                    <span class="legend-indicator bg-warning"></span> ' . trans('Pending') . '
                                </span>';
                }else {
                    return '<span class="badge bg-soft-danger text-danger">
                                    <span class="legend-indicator bg-danger"></span> ' . trans('Rejected') . '
                                </span>';
                }
            })
            ->addColumn('created-time', function ($item) {
                return dateTime($item->created_at);
            })
            ->rawColumns(['no','method','transactionId','amount', 'status' ,'created-time'])
            ->make(true);
    }

    public function twoStepSecurity()
    {
        $basic = basicControl();
        $user = auth()->user();
        $google2fa = new Google2FA();
        $secret = $user->two_fa_code ?? $this->generateSecretKeyForUser($user);

        // Generate QR code URL
        $qrCodeUrl = $google2fa->getQRCodeUrl(
            auth()->user()->username,
            $basic->site_title,
            $secret
        );
        return view($this->theme . 'user.twoFA.index', compact('secret', 'qrCodeUrl'));
    }

    private function generateSecretKeyForUser(User $user)
    {
        $google2fa = new Google2FA();
        $secret = $google2fa->generateSecretKey();
        $user->update(['two_fa_code' => $secret]);

        return $secret;
    }

    public function twoStepEnable(Request $request)
    {
        $user = $this->user;
        $secret = auth()->user()->two_fa_code;

        $google2fa = new Google2FA();
        $valid = $google2fa->verifyKey($secret,$request->code);
        if ($valid) {
            $user['two_fa'] = 1;
            $user['two_fa_verify'] = 1;
            $user->save();

            $this->mail($user, 'TWO_STEP_ENABLED', [
                'action' => 'Enabled',
                'code' => $user->two_fa_code,
                'ip' => request()->ip(),
                'browser' => SystemInfo::get_browsers() . ', ' . SystemInfo::get_os(),
                'time' => date('d M, Y h:i:s A'),
            ]);
            return back()->with('success', 'Google Authenticator Has Been Enabled.');
        }else {
            return back()->with('error', 'Wrong Verification Code.');
        }
    }



    public function twoStepDisable(Request $request)
    {
        $this->validate($request, [
            'password' => 'required',
        ]);

        if (!Hash::check($request->password, auth()->user()->password)) {
            return back()->with('error', 'Incorrect password. Please try again.');
        }

        $user = $this->user;

        // Disable two-factor authentication for the user
        auth()->user()->update([
            'two_fa' => 0,
            'two_fa_verify' => 1,
            //   'two_fa_code' => null, // Optionally clear the stored secret
        ]);
        return redirect()->route('user.home')->with('success', 'Two-step authentication disabled successfully.');
    }

    public function twoStepRegenerate()
    {
        $user = $this->user;
        $user->two_fa_code = null;
        $user->save();
        session()->flash('success','Re-generate Successfully');
        return redirect()->route('user.twostep.security');
    }

    public function customerPaymentLog()
    {
        return view($this->theme . 'user.payment-log.index');
    }

    public function customerPaymentLogSearch(Request $request)
    {
        $search = $request->search['value'];
        $filterTrxID = $request->trxId;
        $filterStatus = $request->filterStatus;
        $filterDate = explode('-', $request->filterDate);
        $startDate = $filterDate[0];
        $endDate = isset($filterDate[1]) ? trim($filterDate[1]) : null;
        $user = Auth::user();

        $deposits = Deposit::query()->with(['gateway:id,name,image,driver'])->where('user_id', $user->id)
            ->orderBy('id', 'DESC')
            ->when(!empty($search), function ($query) use ($search) {
                return $query->where('trx_id', 'LIKE', "%$search%");
            })
            ->when(!empty($filterTrxID), function ($query) use ($filterTrxID) {
                return $query->where('trx_id', $filterTrxID);
            })
            ->when(isset($filterStatus), function ($query) use ($filterStatus) {
                if ($filterStatus == "all") {
                    return $query->where('status', '!=', null);
                }else{
                    return $$query->where('status', $status);
                }
            })
            ->when(!empty($request->filterDate) && $endDate == null, function ($query) use ($startDate) {
                $startDate = Carbon::createFromFormat('d/m/Y', trim($startDate));
                $query->whereDate('created_at', $startDate);
            })
            ->when(!empty($request->filterDate) && $endDate != null, function ($query) use ($startDate, $endDate) {
                $startDate = Carbon::createFromFormat('d/m/Y', trim($startDate));
                $endDate = Carbon::createFromFormat('d/m/Y', trim($endDate));
                $query->whereBetween('created_at', [$startDate, $endDate]);
            });

        return DataTables::of($deposits)
            ->addColumn('transaction-id', function ($item) {
                return '#'.$item->trx_id;
            })
            ->addColumn('method', function ($item) {
                $img = getFile($item->gateway->driver, $item->gateway->image);
                return '<div class="d-flex align-items-center me-2">
                            <div class = "flex-shrink-0">
                                <div class = "avatar avatar-sm avatar-circle">
                                    <img class="avatar-img" src="'.$img.'" alt="Image">
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                              <span class="text-hover-primary mb-0">'.$item->gateway->name.'</span>
                            </div>
                        </div>';

            })
            ->addColumn('amount', function ($item) {
                return fractionNumber($item->amount).' '.$item->payment_method_currency;
            })
            ->addColumn('charge', function ($item) {
                return fractionNumber(getAmount($item->percentage_charge) +  getAmount($item->fixed_charge)) . ' '. $item->payment_method_currency;
            })
            ->addColumn('payable-amount', function ($item) {
                return currencyPosition($item->payable_amount_in_base_currency);
            })
            ->addColumn('status', function ($item) {
                if ($item->status == 0) {
                    return ' <span class="badge bg-soft-warning text-warning">
                                    <span class="legend-indicator bg-warning"></span> ' . trans('Pending') . '
                                </span>';
                } else if ($item->status == 1) {
                    return '<span class="badge bg-soft-success text-success">
                                    <span class="legend-indicator bg-success"></span> ' . trans('Successful') . '
                                </span>';
                } else if ($item->status == 1) {
                    return '<span class="badge bg-soft-secondery text-secondery">
                                    <span class="legend-indicator bg-secondery"></span> ' . trans('Requested') . '
                                </span>';
                } else{
                    return '<span class="badge bg-soft-danger text-danger">
                                    <span class="legend-indicator bg-danger"></span> ' . trans('Rejected') . '
                                </span>';
                }
            })
            ->addColumn('date', function ($item) {
                return dateTime($item->created_at);
            })
            ->rawColumns(['transaction-id', 'method', 'amount','charge','payable-amount','status', 'date'])
            ->make(true);
    }


    public function salesRevenueHistory(Request $request)
    {
        $vendorId = Auth::id();
        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date)->endOfDay();

        // grouping type based on date range
        $diffInDays = $startDate->diffInDays($endDate);
        $previousStartDate = $startDate->copy()->subDays($diffInDays + 1);
        $previousEndDate = $endDate->copy()->subDays($diffInDays + 1);
        $groupBy = $diffInDays <= 1 ? 'HOUR' : 'DATE';
        $dateFormat = $diffInDays <= 1 ? 'ga' : 'd-M';


        $baseQuery = ProductPurchaseInfo::join('product_purchase_details', function($join) use ($vendorId) {
            $join->on('product_purchase_infos.id', '=', 'product_purchase_details.product_purchase_infos_id')
                ->where('product_purchase_details.vendor_id', $vendorId);
        })
            ->where('product_purchase_infos.order_type', $request->store);

        $salesData = (clone $baseQuery)
            ->whereBetween('product_purchase_infos.created_at', [$startDate, $endDate])
            ->selectRaw($groupBy . '(product_purchase_infos.created_at) as period,
                 COUNT(*) as item_count,
                 SUM(product_purchase_details.price * product_purchase_details.quantity) as total')
            ->groupBy('period')
            ->get();

        $labels = [];
        $revenueData = [];
        $ordersData = [];

        foreach ($salesData as $data) {
            $period = $data->period;
            $formattedPeriod = $diffInDays <= 1 ? date($dateFormat, strtotime($period . ':00')) : date($dateFormat, strtotime($period));
            $labels[] = $formattedPeriod;
            $revenueData[] = $data->total;
            $ordersData[] = $data->item_count;
        }
        $currentPeriodSalesData = (clone $baseQuery)
            ->whereBetween('product_purchase_infos.created_at', [$startDate, $endDate])
            ->selectRaw('SUM(product_purchase_details.price * product_purchase_details.quantity) as total,
                 COUNT(*) as item_count')
            ->first();

        $previousPeriodSalesData = (clone $baseQuery)
            ->whereBetween('product_purchase_infos.created_at', [$previousStartDate, $previousEndDate])
            ->selectRaw('SUM(product_purchase_details.price * product_purchase_details.quantity) as total,
                 COUNT(*) as item_count')
            ->first();

        $revenuePercentageChange = '0%';
        $revenuePercentageValue = $currentPeriodSalesData->total - $previousPeriodSalesData->total;
        $orderPercentageChange = '0%';
        $orderPercentageValue = $currentPeriodSalesData->item_count - $previousPeriodSalesData->item_count;

        if ($previousPeriodSalesData->total > 0) {
            $revenuePercentageChangeValue = round((($currentPeriodSalesData->total - $previousPeriodSalesData->total) / $previousPeriodSalesData->total) * 100, 2);
            $revenuePercentageChange = $revenuePercentageChangeValue . '%';
        }
        if ($previousPeriodSalesData->item_count > 0) {
            $orderPercentageChangeValue = round((($currentPeriodSalesData->item_count - $previousPeriodSalesData->item_count) / $previousPeriodSalesData->item_count) * 100, 2);
            $orderPercentageChange = $orderPercentageChangeValue . '%';
        }


        $response = [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Revenue',
                    'data' => $revenueData,
                    'backgroundColor' => '#377dff',
                    'hoverBackgroundColor' => '#377dff',
                    'borderColor' => '#377dff',
                    'maxBarThickness' => 10,
                ],
                [
                    'label' => 'Orders',
                    'data' => $ordersData,
                    'backgroundColor' => '#e7eaf3',
                    'borderColor' => '#e7eaf3',
                    'maxBarThickness' => 10,
                ],
            ],
            'revenuePercentageChange' => $revenuePercentageChange,
            'revenuePercentageValue' => $revenuePercentageValue,
            'orderPercentageChange' => $orderPercentageChange,
            'orderPercentageValue' => $orderPercentageValue,
        ];
        return response()->json($response);
    }

    public function topCountriesHistory(Request $request)
    {
        $vendorId = Auth::id();
        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date)->endOfDay();

        // grouping type based on date range
        $diffInDays = $startDate->diffInDays($endDate);
        $previousStartDate = $startDate->copy()->subDays($diffInDays + 1);
        $previousEndDate = $endDate->copy()->subDays($diffInDays + 1);


        $productPurchaseQuery = ProductPurchaseInfo::with(['productPurchaseDetails', 'order'])
            ->whereHas('productPurchaseDetails', function ($query) use($vendorId) {
                $query->where('vendor_id', $vendorId);
            });

        $query = (clone $productPurchaseQuery)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();

        $previousQuery = (clone $productPurchaseQuery)
            ->whereBetween('created_at', [$previousStartDate, $previousEndDate])
            ->get();

        $totalOrders = $query->pluck('order')->flatten()->count();
        $canceledOrders = $query->pluck('order')->flatten()->where('status', 5)->count();

        $cancellationRate = $totalOrders > 0 ? ($canceledOrders / $totalOrders) * 100 : 0;

        $previousTotalOrders = $previousQuery->pluck('order')->flatten()->count();
        $previousCanceledOrders = $previousQuery->pluck('order')->flatten()->where('status', 5)->count();

        $previousCancellationRate = $previousTotalOrders > 0 ? ($previousCanceledOrders / $previousTotalOrders) * 100 : 0;

        $cancellationRateChange = $previousCancellationRate > 0
            ? (($cancellationRate - $previousCancellationRate) / $previousCancellationRate) * 100
            : 0;

        $groupedByCountry = $query->groupBy('country_name');
        $previousGroupedByCountry = $previousQuery->groupBy('country_name');

        $productPurchaseInfos = $groupedByCountry->map(function ($infos, $countryName) use ($previousGroupedByCountry) {
            $totalOrderItems = $infos->sum(function ($info) {
                return count($info->productPurchaseDetails);
            });

            $totalPurchases = $infos->sum(function ($info) {
                $itemPrice = $info->productPurchaseDetails->sum('price');
                $itemQuantity = $info->productPurchaseDetails->sum('quantity');
                return $itemPrice * $itemQuantity;
            });

            $previousTotalPurchases = $previousGroupedByCountry->get($countryName, collect())->sum(function ($info) {
                $itemPrice = $info->productPurchaseDetails->sum('price');
                $itemQuantity = $info->productPurchaseDetails->sum('quantity');
                return $itemPrice * $itemQuantity;
            });

            $changePercentage = $previousTotalPurchases > 0
                ? (($totalPurchases - $previousTotalPurchases) / $previousTotalPurchases) * 100
                : 0;

            $changeDirection = $totalPurchases >= $previousTotalPurchases ? 'up' : 'down';
            $changeColor = $changeDirection === 'up' ? 'success' : 'danger';

            return [
                'countryCode' => isoToFlagUrl($infos->first()->country_iso_code),
                'countryName' => $countryName ?? '',
                'order_items' => $totalOrderItems,
                'purchases' => currencyPosition($totalPurchases),
                'changePercentage' => number_format(abs($changePercentage), 2) . '%',
                'changeDirection' => $changeDirection,
                'changeColor' => $changeColor
            ];
        })
        ->take(5)
        ->sortByDesc('order_items')
        ->values();

        $users = count($query->pluck('user_id')->unique());
        $previousUsers = count($previousQuery->pluck('user_id')->unique());
        $userGrowthPercentage = $previousUsers > 0
            ? (($users - $previousUsers) / $previousUsers) * 100
            : 0;
        $userGrowthDirection = $users >= $previousUsers ? 'up' : 'down';
        $userGrowthColor = $userGrowthDirection === 'up' ? 'success' : 'danger';


        $totalPurchaseAmount = $query->isEmpty() ? 0 : $query->map(function ($item) {
            $itemPrice = $item->productPurchaseDetails->sum('price');
            $itemQuantity = $item->productPurchaseDetails->sum('quantity');
            return $itemPrice * $itemQuantity;
        })->sum();

        $averagePurchaseAmount = $query->count() > 0 ? intval($totalPurchaseAmount) / $query->count() : 0;

        return response()->json([
            'productPurchaseInfos' => $productPurchaseInfos,
            'users' => $users,
            'userGrowthPercentage' => number_format(abs($userGrowthPercentage), 2) . '%',
            'userGrowthDirection' => $userGrowthDirection,
            'userGrowthColor' => $userGrowthColor,
            'totalPurchaseAmount' => currencyPosition($totalPurchaseAmount),
            'averagePurchaseAmount' => currencyPosition($averagePurchaseAmount),
            'cancellationRateChange' => number_format(abs($cancellationRateChange), 2) . '%',
        ]);
    }


    public  function totalSalesHistory()
    {
        $todayOrders = ProductPurchaseInfo::with('productPurchaseDetails')
            ->whereHas('productPurchaseDetails', function ($query){
                $query->where('vendor_id', Auth::id());
            })
            ->selectRaw('HOUR(created_at) as hour, SUM((SELECT SUM(price * quantity) FROM product_purchase_details WHERE product_purchase_infos_id = product_purchase_infos.id AND vendor_id = '. Auth::id() .')) as total')
            ->whereDate('created_at', Carbon::today())
            ->groupBy('hour')
            ->pluck('total', 'hour')
            ->toArray();

        $yesterdayOrders = ProductPurchaseInfo::with('productPurchaseDetails')
            ->whereHas('productPurchaseDetails', function ($query){
                $query->where('vendor_id', Auth::id());
            })
            ->selectRaw('HOUR(created_at) as hour, SUM((SELECT SUM(price * quantity) FROM product_purchase_details WHERE product_purchase_infos_id = product_purchase_infos.id AND vendor_id = '. Auth::id() .')) as total')
            ->whereDate('created_at', Carbon::yesterday())
            ->groupBy('hour')
            ->pluck('total', 'hour')
            ->toArray();

        $labels = $this->getFormattedHours();
        $todayOrdersByHour = [];
        $yesterdayOrdersByHour = [];

        foreach ($labels as $hourLabel) {
            $hour = Carbon::createFromFormat('ga', $hourLabel)->format('G');
            $todayOrdersByHour[] = $todayOrders[$hour] ?? 0;
            $yesterdayOrdersByHour[] = $yesterdayOrders[$hour] ?? 0;
        }

        return response()->json([
            'labels' => $labels,
            'dataSet1' => $todayOrdersByHour,
            'dataSet2' => $yesterdayOrdersByHour,
        ]);
    }

    public  function totalOrdersHistory()
    {
        $todayOrders = ProductPurchaseInfo::with('productPurchaseDetails.vendor', 'order')
            ->whereHas('productPurchaseDetails.vendor', function ($query){
                $query->where('vendor_id', Auth::id());
            })
            ->selectRaw('HOUR(created_at) as hour, COUNT(*) as order_count')
            ->whereDate('created_at', Carbon::today())
            ->groupBy('hour')
            ->pluck('order_count', 'hour')
            ->toArray();

        $yesterdayOrders = ProductPurchaseInfo::with('productPurchaseDetails.vendor', 'order')
            ->whereHas('productPurchaseDetails.vendor', function ($query){
                $query->where('vendor_id', Auth::id());
            })
            ->selectRaw('HOUR(created_at) as hour, COUNT(*) as order_count')
            ->whereDate('created_at', Carbon::yesterday())
            ->pluck('order_count', 'hour')
            ->toArray();


        $labels = $this->getFormattedHours();

        $todayOrdersByHour = [];
        $yesterdayOrdersByHour = [];

        foreach ($labels as $hourLabel) {
            $hour = Carbon::createFromFormat('ga', $hourLabel)->format('G');
            $todayOrdersByHour[] = $todayOrders[$hour] ?? 0;
            $yesterdayOrdersByHour[] = $yesterdayOrders[$hour] ?? 0;

        }

        return response()->json([
            'labels' => $labels,
            'dataSet1' => $todayOrdersByHour,
            'dataSet2' => $yesterdayOrdersByHour,
        ]);
    }

    public function transactionHistory(Request $request)
    {
        $user = Auth::user();
        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date)->endOfDay();

        // grouping type based on date range
        $diffInDays = $startDate->diffInDays($endDate);
        $previousStartDate = $startDate->copy()->subDays($diffInDays + 1);
        $previousEndDate = $endDate->copy()->subDays($diffInDays + 1);
        $groupBy = $diffInDays <= 1 ? 'HOUR' : 'DATE';
        $dateFormat = $diffInDays <= 1 ? 'ga' : 'd-M';

        $depositHistory = Deposit::where('user_id',  $user->id)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw($groupBy . '(created_at) as period, SUM(payable_amount_in_base_currency) as total')
            ->groupBy('period')
            ->get();



        $labels = [];
        $transactionData = [];
        foreach ($depositHistory as $data) {
            $period = $data->period;
            $formattedPeriod = $diffInDays <= 1 ? date($dateFormat, strtotime($period . ':00')) : date($dateFormat, strtotime($period));
            $labels[] = $formattedPeriod;
            $transactionData[] = $data->total;
        }

        $currentPeriodDepositData = Deposit::where('user_id', $user->id)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('SUM(payable_amount_in_base_currency) as total')
            ->first();
        $previousPeriodDepositData = Deposit::where('user_id', $user->id)
            ->whereBetween('created_at', [$previousStartDate, $previousEndDate])
            ->selectRaw('SUM(payable_amount_in_base_currency) as total')
            ->first();

        $transactionPercentageChange = '0%';
        $transactionPercentageValue = $currentPeriodDepositData->total - $previousPeriodDepositData->total;

        if ($previousPeriodDepositData->total > 0) {
            $transactionPercentageChangeValue = round((($currentPeriodDepositData->total - $previousPeriodDepositData->total) / $previousPeriodDepositData->total) * 100, 2);
            $transactionPercentageChange = $transactionPercentageChangeValue . '%';
        }

        $response = [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Transaction',
                    'data' => $transactionData,
                    'backgroundColor' => '#377dff',
                    'hoverBackgroundColor' => '#377dff',
                    'borderColor' => '#377dff',
                    'maxBarThickness' => 10,
                ],
            ],
            'transactionPercentageChange' => $transactionPercentageChange,
            'transactionPercentageValue' => $transactionPercentageValue,
        ];
        return response()->json($response);
    }

    public  function visitorsHistory()
    {
        $todayVisitors = Visitor::selectRaw('HOUR(created_at) as hour, COUNT(*) as visitors_count')
            ->whereDate('created_at', Carbon::today())
            ->groupBy('hour')
            ->pluck('visitors_count', 'hour')
            ->toArray();
        $yesterdayVisitors = Visitor::selectRaw('HOUR(created_at) as hour, COUNT(*) as visitors_count')
            ->whereDate('created_at', Carbon::yesterday())
            ->pluck('visitors_count', 'hour')
            ->toArray();

        $labels = $this->getFormattedHours();

        $todayVisitorsByHour = [];
        $yesterdayVisitorsByHour = [];

        foreach ($labels as $hourLabel) {
            $hour = Carbon::createFromFormat('ga', $hourLabel)->format('G');
            $todayVisitorsByHour[] = $todayVisitors[$hour] ?? 0;
            $yesterdayVisitorsByHour[] = $yesterdayVisitors[$hour] ?? 0;

        }

        return response()->json([
            'labels' => $labels,
            'dataSet1' => $todayVisitorsByHour,
            'dataSet2' => $yesterdayVisitorsByHour,
        ]);
    }

    private function formatChartData($data)
    {
        $formattedData = array_fill(0, 30, 0);

        foreach ($data as $item) {
            $formattedData[$item->day - 1] = $item->total;
        }

        return $formattedData;
    }

    private function getFormattedDates()
    {
        $currentMonth = now();
        $formattedDates = [];
        $daysInMonth = $currentMonth->now()->endOfMonth()->day;
        for ($day = 1; $day <= $daysInMonth; $day++) {
            $formattedDates[] = $currentMonth->day($day)->format('jS M');
        }

        return $formattedDates;
    }
    private function getFormattedHours()
    {
        $formattedHours = [];
        for ($hour = 0; $hour < 24; $hour++) {
            $formattedHours[] = Carbon::createFromTime($hour, 0)->format('ga');
        }

        return $formattedHours;
    }




}
