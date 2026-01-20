<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\WishList;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishListController extends Controller
{
    use ApiResponse;
    public function wishList()
    {
        try {
            $user = Auth::user();
            $myWishList = WishList::with('getProduct')
                ->where('user_id', $user->id)
                ->paginate(basicControl()->paginate);
            if (!$myWishList){
                return response()->json($this->withError('Wishlist Not Found'));
            }

            $formatedWishList = $myWishList->getCollection()->map(function ($item) {
                $formatedWishList = [
                    'id' => $item->id,
                    'user_id' => $item->user_id,
                    'product_id' => $item->product_id,
                    'created_at' => dateTime($item->created_at),
                    'product' => [
                        'title' => $item->getProduct->title,
                        'slug' => $item->getProduct->slug,
                        'description' => html_entity_decode($item->getProduct->description),
                        'price' => currencyPosition($item->getProduct->price),
                        'vendor_id' => $item->getProduct->vendor_id,
                        'image' => array_map(function($image) use ($item) {
                            return getFile($item->getProduct->media->image_driver ,$image);
                        }, $item->getProduct->media->image),
                    ],
                ];
                return $formatedWishList;
            });
            $myWishList->setCollection($formatedWishList);
            return response()->json($this->withSuccess($myWishList));
        }catch (\Exception $exception){
            return response()->json($this->withError($exception->getMessage()));
        }
    }


    public function wishListAdd(Request $request)
    {
        try {
            if (Auth::check()) {
                $product_id = $request->product_id;
                $user_id = Auth::user()->id;
                $wishlistItem = Wishlist::where('user_id', $user_id)->where('product_id', $product_id)->first();

                if ($wishlistItem) {
                    $wishlistItem->delete();
                    $data['message'] = 'Product removed from wishlist';
                } else {
                    Wishlist::create([
                        'user_id' => $user_id,
                        'product_id' => $product_id,
                    ]);
                    $data['message'] = 'Product added to wishlist';
                }
                $data['wishlistCount'] = $this->getWishlistCount($user_id);
                return response()->json($this->withSuccess($data));
            } else {
                return response()->json($this->withError('Please log in first to add wishlist'));
            }
        }catch (\Exception $exception){
            return response()->json($this->withError($exception->getMessage()));
        }
    }

    public function wishListDestroy($id)
    {
        $wishlistItem = Wishlist::find($id);
        if (!$wishlistItem){
            return response()->json($this->withError('Wishlist Item not found'));
        }
        $wishlistItem->delete();
        return response()->json($this->withSuccess('Wish Product Removed'));

    }

    private function getWishlistCount($user_id)
    {
        $wishlistCount = Wishlist::where('user_id', $user_id)->count();
        return $wishlistCount;
    }
}
