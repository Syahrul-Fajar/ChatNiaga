<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ProductPurchaseInfo;
use App\Models\ReviewRating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ReviewRatingController extends Controller
{

    public function addReviewRating(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'comment' => 'required|max:500',
                'rate' => 'required|integer|not_in:0|min:1|max:5'
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()->toArray()]);
            }else{
                $productPurchaseInfos = ProductPurchaseInfo::with(['productPurchaseDetails', 'order'])->where('user_id', Auth::id())
                    ->whereHas('order' , function($query){
                        return $query->where('payment_status', 1);
                    })->get();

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

                    if ($existingReviewRating) {
                        $existingReviewRating->comment = $request->comment;
                        $existingReviewRating->rating = $request->rate;
                        $existingReviewRating->save();
                        return response()->json(['message' => "Rating Updated Successfully"]);
                    }else{
                        $reviewRating = new ReviewRating();
                        $reviewRating->product_id = $request->product_id;
                        $reviewRating->user_id = Auth::id();
                        $reviewRating->comment = $request->comment;
                        $reviewRating->rating = $request->rate;
                        $reviewRating->save();
                        return response()->json(['message' => 'Thank you for rating this product.']);
                    }
                }else{
                    return response()->json(['message' => 0]);
                }
            }
        }catch (\Exception $e){
            return response()->json(['error' => $e->getMessage()]);
        }
    }


    public function allReviewRatingShow(Request $request)
    {
        $allReviewRating = ReviewRating::with('user')
            ->where('product_id', $request->product_id)
            ->get();

        $formatedAllReviewRating = $allReviewRating->map(function ($item) {
            return [
                'id' => $item->id,
                'user_id' => $item->user_id,
                'product_id' => $item->product_id,
                'comment' => $item->comment,
                'rating' => $item->rating,
                'user' => [
                    'id' => $item->user->id,
                    'firstname' => $item->user->firstname,
                    'lastname' => $item->user->lastname,
                    'username' => $item->user->username,
                    'image' => getFile($item->user->image_driver, $item->user->image),

                ],
                'created_at' => $item->created_at,
                'updated_at' => $item->updated_at,
            ];

        });

        return $formatedAllReviewRating;
    }



}
