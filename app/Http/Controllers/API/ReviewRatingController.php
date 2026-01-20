<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\ProductPurchaseInfo;
use App\Models\ReviewRating;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Mockery\Exception;

class ReviewRatingController extends Controller
{
    use ApiResponse;


    public function addReviewRating(Request $request)
    {
        try {
            $rules = [
                'comment' => 'required|max:200',
                'rate' => 'required|integer|not_in:0|min:1|max:5'
            ];
            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) {
                return response()->json($this->withError(collect($validator->errors())->collapse()));
            }

            $productPurchaseInfos = ProductPurchaseInfo::with(['productPurchaseDetails' => function ($query) {
                $query->select('id', 'product_purchase_infos_id', 'vendor_id', 'variants_id', 'product_id');
                }, 'order' => function ($query) {
                $query->select('id', 'user_id', 'product_purchase_info_id', 'payment_type', 'payment_status');
                }])
                ->where('user_id', Auth::id())
                ->whereHas('order', function ($query) {
                    return $query->where('payment_status', 1);
                })
                ->select('id', 'user_id', 'order_number')
                ->get();
            if (!$productPurchaseInfos){
                return response()->json($this->withError('Product Purchase Info Not Found'));
            }

            $product_id_array = [];
            foreach ($productPurchaseInfos as $productPurchaseInfo) {
                foreach ($productPurchaseInfo->productPurchaseDetails as $data){
                    $product_id_array[] = $data->product_id;
                }
            }
            $productPurchased = in_array($request->product_id, $product_id_array);

            if ($productPurchased){
                $existingReviewRating = ReviewRating::where('product_id', $request->product_id)
                    ->where('user_id', Auth::id())
                    ->first();
                if (count($existingReviewRating) > 0) {
                    $existingReviewRating->comment = $request->comment;
                    $existingReviewRating->rating = $request->rate;
                    $existingReviewRating->save();
                    return response()->json($this->withSuccess('Rating Updated Successfully'));
                }else{
                    $reviewRating = new ReviewRating();
                    $reviewRating->product_id = $request->product_id;
                    $reviewRating->user_id = Auth::id();
                    $reviewRating->comment = $request->comment;
                    $reviewRating->rating = $request->rate;
                    $reviewRating->save();
                    return response()->json($this->withSuccess('Thank you for rating this product.'));
                }
            }else{
                return response()->json($this->withError('You must purchase this product before you can rate it.'));
            }
        }catch (Exception $e){
            return response()->json($this->withError(collect($e->getMessage())));
        }
    }

    public function allReviewRatingShow(Request $request)
    {
        try {
            $rules =[
                'product_id' => 'required'
            ];
            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) {
                return response()->json($this->withError(collect($validator->errors())->collapse()));
            }

            $allReviewRating = ReviewRating::with('user')
                ->where('product_id', $request->product_id)
                ->get();
            if (!$allReviewRating){
                return response()->json($this->withError('Review Rating Not Found'));
            }
            $formatedAllReviewRating = $allReviewRating->map(function ($item) {
                return [
                    'id' => $item->id,
                    'product_id' => $item->product_id,
                    'user_id' => $item->user_id,
                    'rating' => $item->rating,
                    'comment' => $item->comment,
                    'created_at' => dateTime($item->created_at),
                    'user' => [
                        'id' => $item->user->id,
                        'firstname' => $item->user->firstname,
                        'lastname' => $item->user->lastname,
                        'username' => $item->user->username,
                    ],
                ];
            });
            $allReviewRating = $formatedAllReviewRating;
            return response()->json($this->withSuccess($allReviewRating));
        }catch (Exception $e){
            return response()->json($this->withError(collect($e->getMessage())));
        }
    }


}
