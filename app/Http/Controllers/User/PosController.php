<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Category;
use App\Models\ContentDetails;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\ProductPurchaseDetails;
use App\Models\ProductPurchaseInfo;
use App\Models\ShippingInformation;
use App\Models\User;
use App\Services\SMS\TwilioService;
use App\Services\SMS\WhatsappService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use PhpParser\Node\Expr\New_;
use Yajra\DataTables\Facades\DataTables;

class PosController extends Controller
{
    public function __construct()
    {
        $this->theme = template();
    }

    public function pos()
    {
        $data['users'] = User::where('status', 1)->where('customer_type', 0)->get();
        $data['categories'] = Category::where('status', 1)->get();
        $data['products'] = Product::query()
            ->with(['media'])
            ->where('status', 1)
            ->where('vendor_id', Auth::id())
            ->get();
        $data['SubTotalPrice'] = \Cart::getSubTotal();
        return view($this->theme . 'user.pos.index', $data);
    }

    public function posSearch(Request $request)
    {
        $categoryId = $request->input('categoryId');
        $subcategoryId = $request->input('subcategoryId');
        $search = $request->input('search');

        $products = Product::with(['media', 'variants_price'])
            ->where('status', 1)
            ->where('vendor_id', Auth::id())
            ->when($search, function ($query) use ($search) {
                $query->where('title', 'LIKE', "%$search%");
            })
            ->when($categoryId, function ($query) use ($categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->when($subcategoryId, function ($query) use ($subcategoryId) {
                $query->where('subcategory_id', $subcategoryId);
            })
            ->get();
        $products = $products->map(function ($product) {
            if ($product->media && isset($product->media->image[0])) {
                $product->media->image = getFile($product->media->image_driver, $product->media->image[0]);
            }
            return $product;
        });

        return response()->json($products);
    }

    public function posQuickCartView(Request $request)
    {
        $id = $request->product_id;
        $product = Product::with(['media', 'variants_price']) ->findOrFail($id);
        $allVariants =  $this->productVariants($product->variants_price);
        return view($this->theme . 'user.pos.quickProductCartView', compact('product', 'allVariants'));
    }
    public function addNewCustomer(Request $request)
    {
      $validator = Validator::make($request->all(),[
          'firstName' => 'required',
          'lastName' => 'required',
          'username' => 'required|unique:users,username',
          'email' => 'required|email|unique:users,email',
      ]);
      if ($validator->fails()) {
          return back()->withErrors($validator)->withInput();
      }
        try {
          $response = User::create([
              'firstname' => $request->firstName,
              'lastname' => $request->lastName,
              'username' => $request->username,
              'email' => $request->email,
              'phone' => $request->phone,
              'status' => 1
          ]);
          if (!$response) {
              throw new \Exception('Something went wrong, Please try again.');
          }
          return redirect()->back()->with('success', 'User added successfully.');
        }catch (\Exception $exp){
          return back()->with('error', $exp->getMessage());
        }
    }


    public function posCheckout(Request $request)
    {
        $viewer_ip = $request->ip();
        $browserInfo = json_decode(json_encode(getIpInfo($viewer_ip)), true);
        $country = '';
        $country_iso_code = '';
        if (isset($browserInfo['country']) && is_array($browserInfo['country']) && count($browserInfo['country']) > 0) {
            $country = $browserInfo['country'][0];
        }
        if (isset($browserInfo['code']) && is_array($browserInfo['code']) && count($browserInfo['code']) > 0) {
            $country_iso_code = strtolower($browserInfo['code'][0]);
        }

        $request->validate([
            'user_id' => 'required',
        ]);

        DB::beginTransaction();
        try {
            //decrease purchase product qty
            foreach (collect(json_decode($request->cartItems)) as $item){
                $data = ProductPrice::where('id', $item->id)
                    ->whereJsonContains('variants', $item->attributes->variants)->first();
                $data->qty = $data->qty - $item->quantity;
                $data->update();
            }

            // Generate order number
            $orderNumber = '';
            for ($i = 0; $i < 6; $i++) {
                $orderNumber .= mt_rand(0, 9);
            }

            $productPurchaseInfo =  ProductPurchaseInfo::create([
                'user_id' => $request->user_id,
                'order_number' => $orderNumber,
                'order_type' => 'IN_STORE',
                'sub_total' => $request->subtotal_amount,
                'tax' => $request->tax,
                'vat' => $request->vat,
                'discount' => $request->discount,
                'total' => $request->total_amount,
                'country_name' => $country,
                'country_iso_code' => $country_iso_code,
                'ip_address' => $viewer_ip,
                'shipping_information_id' => null,
            ]);

            $activity = new Activity();
            $activity->status = 8; //8 => order created from POS
            $activity->note = config('activity')[8];
            $productPurchaseInfo->activities()->save($activity);

            foreach (collect(json_decode($request->cartItems))->values() as $item){
                ProductPurchaseDetails::create([
                    'product_purchase_infos_id' => $productPurchaseInfo->id,
                    'variants_id' => $item->id,
                    'vendor_id' => $item->attributes->vendor_id[0]->vendor_id,
                    'product_id' => $item->attributes->product_id,
                    'product_name' => $item->name,
                    'price' => $item->price,
                    'quantity' => $item->quantity,
                    'variants' => $item->attributes->variants,
                    'image' => $item->attributes->image,
                ]);
            }

            $order = new Order();
            $order->user_id = $request->user_id;
            $order->product_purchase_info_id = $productPurchaseInfo->id;
            $order->total_amount = $request->total_amount;
            $order->payment_type = 0;
            $order->payment_status = 1;
            $order->status = 4;
            $order->save();

            $customer = User::where('id', $request->user_id)->select(['phone','phone_code'])->first();
            $whatsappService = new WhatsappService();
            $number = $customer->phone_code.$customer->phone;
            $message = "Hello! Your order (Order Number: {$orderNumber}) has been placed successfully. Thank you for shopping with us!";
            $whatsappService->sendMessage($number, $message);
            \Cart::clear();
            DB::commit();
            $productPurchaseInfo = ProductPurchaseInfo::with('productPurchaseDetails')->where('order_number', $orderNumber)->first();
            $section = 'footer';
            $footerInfo = ContentDetails::with('content')->whereHas('content', function ($query) use ($section) {
                $query->where('name', $section);
            })->get();
            return redirect()->back()->with([
                'success' => 'Order Created Successfully',
                'productPurchaseInfo' => $productPurchaseInfo,
                'footerInfo' => $footerInfo,
            ]);
        }catch (\Exception $e){
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }



    public function posOrder()
    {
        return view($this->theme . 'user.pos.orderList');
    }

    public function posOrderSearch(Request $request)
    {
        $filterOrderNumber = $request->orderNumber;
        $filterStatus = $request->filterStatus;
        $search = $request->search['value'];
        $filterDate = explode('-', $request->filterDate);
        $startDate = $filterDate[0];
        $endDate = isset($filterDate[1]) ? trim($filterDate[1]) : null;
        $user = Auth::user();

        $productPurchaseInfos = ProductPurchaseInfo::query()->with(['productPurchaseDetails', 'order', 'order.gateway'])
            ->whereHas('productPurchaseDetails', function ($qq) use ($user) {
                return $qq->where('vendor_id', $user->id);
            })
            ->where('order_type', 'IN_STORE')
            ->orderBy('created_at', 'DESC')
            ->when(!empty($search), function ($query) use ($search) {
                return $query->where('order_number', 'LIKE', "%$search%");
            })
            ->when(!empty($filterOrderNumber), function ($query) use ($filterOrderNumber) {
                return $query->where('order_number', $filterOrderNumber);
            })
            ->when(isset($filterStatus), function ($query) use ($filterStatus) {
                if ($filterStatus == "all") {
                    return $query->whereHas('order', function ($query) {
                        $query->where('payment_status', '!=', null);
                    });
                }
                return $query->whereHas('order', function ($query) use ($filterStatus) {
                    $query->where('payment_status', $filterStatus);
                });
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

        return DataTables::of($productPurchaseInfos)
            ->addColumn('order-number', function ($item) {
                return '#'.$item->order_number;
            })
            ->addColumn('payment-method', function ($item) {
                if ($item->order != null && $item->order->gateway_id != null){
                    $img = getFile($item->order->gateway->driver, $item->order->gateway->image);
                    return '<div class="d-flex align-items-center me-2">
                                <div class = "flex-shrink-0">
                                    <div class = "avatar avatar-sm avatar-circle">
                                        <img class="avatar-img" src="'.$img.'" alt="Image">
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                  <span class="text-hover-primary mb-0">'.$item->order->gateway->name.'</span>
                                </div>
                            </div>';
                }else{
                    $img = asset('assets/themes/light/img/gateway/cod-pay.png');
                    return '<div class="d-flex align-items-center me-2">
                                <div class = "flex-shrink-0">
                                    <div class = "avatar avatar-sm avatar-circle">
                                        <img class="avatar-img" src="'.$img.'" alt="Image">
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                  <span class="text-hover-primary mb-0">Cash On Delivery</span>
                                </div>
                            </div>';
                }
            })
            ->addColumn('payment-status', function ($item) {
                if (optional($item->order)->payment_status == 0) {
                    return ' <span class="badge bg-soft-warning text-warning">
                                    <span class="legend-indicator bg-warning"></span> ' . trans('Unpaid') . '
                                </span>';
                } else if (optional($item->order)->payment_status == 1) {
                    return '<span class="badge bg-soft-success text-success">
                                    <span class="legend-indicator bg-success"></span> ' . trans('Paid') . '
                                </span>';
                }
            })
            ->addColumn('order-status', function ($item) {
                if ($item->order != null) {
                    $statusBgClass = $item->order->statusBgClass($item->order->status);
                    $statusBgSoftClass = $item->order->statusBgSoftClass($item->order->status);
                    $statusClass = $item->order->statusClass($item->order->status);
                    $status = $item->order->getStatus($item->order->status);
                    return '<span class="badge ' . $statusBgSoftClass . ' ' . $statusClass . '"><span class="legend-indicator ' . $statusBgClass . '"></span> ' . $status . '</span>';
                } else {
                    return '<span class="badge bg-soft-danger text-danger mx-2"><span class="legend-indicator bg-danger"></span>Incomplete</span>';
                }
            })
            ->addColumn('amount', function ($item) {
                $totalPrice = 0;
                foreach ($item->productPurchaseDetails as $value){
                    if($value->vendor_id == auth()->id()){
                        $totalPrice += $value->price * $value->quantity;
                    }
                }
                return currencyPosition(getAmount($totalPrice));
            })
            ->addColumn('order-date', function ($item) {
                return dateTime($item->created_at);
            })
            ->addColumn('action', function ($item) {
                $viewUrl = route('user.product.order.single.view', $item->order_number);
                $viewButton = '<a class="btn btn-white btn-sm" href="' . $viewUrl . '">
                        <i class="bi-eye me-1"></i>' . trans("View") . '
                   </a>';

                return '<div class="btn-group" role="group">' . $viewButton . '</div>';
            })
            ->rawColumns(['order-number', 'payment-method', 'payment-status','order-status','amount','order-date', 'action'])
            ->make(true);
    }


    protected function productVariants($variants){
        $allVariants =  collect([]);
        foreach ($variants as $item){
            $allVariants->push($item->variants);
        }
        $result = [];

        foreach ($allVariants as $item) {
            foreach ($item as $key => $value) {
                if (!isset($result[$key])) {
                    $result[$key] = [];
                }
                if (!in_array($value, $result[$key])) {
                    $result[$key][] = $value;
                }
            }
        }
        return $result;
    }


}
