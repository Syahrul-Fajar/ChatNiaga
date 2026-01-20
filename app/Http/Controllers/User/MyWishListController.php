<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Product;
use App\Models\WishList;
use App\Services\FacebookPixelService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use FacebookAds\Object\ServerSide\UserData;
use FacebookAds\Object\ServerSide\CustomData;

class MyWishListController extends Controller
{
    public function __construct()
    {
        $this->theme = template();
    }

    public function wishList()
    {
        $pageSeo = Page::where('slug', 'wishlist')->first();
        $pageSeo['breadcrumb_image'] = $pageSeo->breadcrumb_status == 1 ?  getFile($pageSeo->breadcrumb_image_driver, $pageSeo->breadcrumb_image) : null;
        $wishlists = WishList::with('getProduct')->where('user_id', Auth::id())->orderBy('id', 'DESC')->latest()->paginate(basicControl()->paginate);
        return view($this->theme . 'frontend.wishlist.index', compact('wishlists', 'pageSeo'));
    }

    public function wishListSearch(Request $request)
    {
        $search = $request->search['value'];
        $user = Auth::user();
        $myWishLists = WishList::query()->with(['getProduct'])->where('user_id', $user->id)
            ->orderBy('id', 'DESC')
            ->when(!empty($search), function ($query) use ($search) {
                return $query->whereHas('getProduct', function ($query) use ($search) {
                    $query->where('title', 'LIKE', "%$search%");
                });
            });

        return DataTables::of($myWishLists)
            ->addColumn('no', function () {
                static $counter = 0;
                $counter++;
                return $counter;
            })
            ->addColumn('product', function ($item) {
                $img = null;
                foreach ($item->getProduct->media->image as $image){
                    $img = getFile($item->getProduct->media->image_driver, $image);
                    break;
                }
                return '<div class="d-flex align-items-center me-2">
                                <div class = "flex-shrink-0">
                                    <div class = "avatar avatar-sm avatar-circle">
                                        <img class="avatar-img" src="'.$img.'" alt="Image">
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                  <span class="text-hover-primary mb-0">'.$item->getProduct->title.'</span>
                                </div>
                            </div>';
            })
            ->addColumn('product-price', function ($item) {
                return currencyPosition($item->getProduct->price);
            })
            ->addColumn('added-date', function ($item) {
                return dateTime($item->created_at);
            })
            ->addColumn('action', function ($item) {
                $viewUrl = route('productDetailsView', ['vendor' => $item->getProduct->vendor->username , 'slug' => $item->getProduct->slug]);
                $deleteUrl = route('user.wishlist.destroy', $item->id);

                return '<div class="btn-group" role="group">
                            <a class="btn btn-white btn-sm" href="' . $viewUrl . '">
                                <i class="bi-eye me-1"></i>' . trans("View") . '
                           </a>
                            <div class="btn-group">
                               <button type="button" class="btn btn-white btn-icon btn-sm dropdown-toggle dropdown-toggle-empty" id="productsEditDropdown1" data-bs-toggle="dropdown" aria-expanded="false"></button>
                               <div class="dropdown-menu dropdown-menu-end mt-1" aria-labelledby="productsEditDropdown1">
                                   <a class="deleteBtn dropdown-item text-danger" href="javascript:void(0)" data-route="'.$deleteUrl.'" data-pagename="'.$item->getProduct->title.'" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                        <i class="fas fa-trash-alt me-1"></i>' . trans("Delete") . '
                                    </a>
                               </div>
                            </div>
                       </div>';
            })
            ->rawColumns(['no','product','product-price','added-date','action'])
            ->make(true);
    }


    public function addToWishList(Request $request)
    {
        if (Auth::check()) {
            $fbc = $_COOKIE["_fbc"] ?? null;
            $fbp = $_COOKIE["_fbp"] ?? null;
            $email = auth()->user()->email ?? "";
            $phone = auth()->user()->phone ?? "";
            $eventId = substr($fbc, -8);
            $eventName = 'AddToWishlist';

            if (isset($fbc) && isset($fbp)) {
                $userData = (new UserData())
                    ->setEmails(array($email))
                    ->setPhones(array($phone))
                    ->setClientIpAddress($_SERVER['REMOTE_ADDR'])
                    ->setClientUserAgent($_SERVER['HTTP_USER_AGENT'])
                    ->setFbc($fbc)
                    ->setFbp($fbp);

                $product = Product::where('id', $request->product_id)->first();
                $customData = (new CustomData())
                    ->setValue($product->price)
                    ->setContentIds([$product->id])
                    ->setContentName($product->title)
                    ->setContentCategory(optional($product->category)->name)
                    ->setCurrency(basicControl()->base_currency);

                $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
                $current_url = $protocol . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
                FacebookPixelService::eventTrigger($userData, $customData, $eventId, $eventName, $current_url);
            }
            $product_id = $request->product_id;
            $user_id = Auth::user()->id;
            $wishlistItem = Wishlist::where('user_id', $user_id)->where('product_id', $product_id)->first();

            if ($wishlistItem) {
                $wishlistItem->delete();
                $message = 'Product removed from wishlist';
            } else {
                Wishlist::create([
                    'user_id' => $user_id,
                    'product_id' => $product_id,
                ]);
                $message = 'Product added to wishlist';
            }

            $wishlistCount = $this->getWishlistCount($user_id);

            return response()->json(['message' => $message , 'wishlist_count' => $wishlistCount]);
        } else {
            return response()->json(['message' => 'Please log in first to add wishlist']);
        }
    }


    public function wishListDestroy($id)
    {
        $wishlistItem = Wishlist::findOrFail($id);
        $wishlistItem->delete();
        return response()->json(['message' => 'Product removed from wishlist']);
    }


    private function getWishlistCount($user_id)
    {
        $wishlistCount = Wishlist::where('user_id', $user_id)->count();
        return $wishlistCount;
    }











}
