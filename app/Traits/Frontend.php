<?php

namespace App\Traits;

use App\Models\Blog;
use App\Models\Category;
use App\Models\ContentDetails;
use App\Models\Page;
use App\Models\Product;
use App\Models\WishList;

trait Frontend
{
    protected function getSectionsData($sections, $content, $selectedTheme)
    {
        if ($sections == null) {
            $data = ['support' => $content,];
            return view("themes.$selectedTheme.support", $data)->toHtml();
        }

        $contentData = ContentDetails::with('content')
            ->whereHas('content', function ($query) use ($sections) {
                $query->whereIn('name', $sections);
            })
            ->get();

        foreach ($sections as $section) {
            $singleContent = $contentData->where('content.name', $section)->where('content.type', 'single')->first() ?? [];
            if ($section == 'blog') {
                $data[$section] = [
                    'single' => $singleContent ? collect($singleContent->description ?? [])->merge($singleContent->content->only('media')) : [],
                    'multiple' => Blog::with('details', 'category')->where('status', 1)->latest()->take(4)->get()
                ];
            }elseif ($section == 'product_list_style_1' || $section == 'product_list_style_2' || $section == 'product_list_style_3') {
                $pageSeo = Page::where('slug', 'products')->first();
                $pageSeo['breadcrumb_image'] = $pageSeo->breadcrumb_status == 1 ? getFile($pageSeo->breadcrumb_image_driver, $pageSeo->breadcrumb_image) : null;
                $query = Product::query()
                    ->with(['media', 'category', 'variants_price','vendor'])
                    ->where('status', 1)
                    ->whereHas('variants_price', function ($q) {
                        $q->where('variants', '!=', null);
                    })
                ->when(config('demo.IS_CONTENT_FIXED') == true, function ($query) use($section) {
                    if($section == 'product_list_style_1'){
                        $categoriesId = config('category_demo.fashion');
                    }
                    elseif($section == 'product_list_style_2'){
                        $categoriesId = config('category_demo.jewelry');
                    }
                    if($section == 'product_list_style_3'){
                        $categoriesId = config('category_demo.gadget');
                    }
                    $query->whereIn('category_id',$categoriesId);
                });

                if ($search = request()->input('search')) {
                    $search = str_replace('-', ' ', $search);
                    $query->where(function ($q) use ($search) {
                        $q->where('title', 'like', '%' . $search . '%');
                    });
                }

                $sellerProductCount = '';
                $sellerName = '';
                if ($requestVendorName = request()->seller) {
                    $query->whereHas('vendor', function ($q) use ($requestVendorName) {
                        $q->where('username', $requestVendorName);
                    });
                    $sellerProductCount = $query->count();
                    $sellerName = $requestVendorName;
                }

                $requestCategories = request()->input('category') ?? request()->input('categories');
                if ($requestCategories) {
                    $categoriesArray = explode(',', $requestCategories);
                    $query->whereHas('category', function ($q) use ($categoriesArray) {
                        $q->whereIn('slug', $categoriesArray);
                    });
                }

                if ($priceRange = request()->input('price_range')) {
                    [$minPrice, $maxPrice] = explode('-', $priceRange);
                    $query->whereBetween('price', [(float) $minPrice, (float) $maxPrice]);
                }

                $sortBy = request()->input('sortBy');
                if ($sortBy == 'latest') {
                    $query->latest();
                } elseif ($sortBy == 'low_to_high') {
                    $query->orderBy('price', 'ASC');
                } elseif ($sortBy == 'high_to_low') {
                    $query->orderBy('price', 'DESC');
                }

                $products = $query->paginate(basicControl()->paginate);
                $wishlistProductIds = WishList::where('user_id', auth()->id())->pluck('product_id')->toArray();
                $categories = Category::with('subcategories', 'subcategories.details')

                    ->withCount('product')->get();
                $data[$section] = [
                    'products' => $products,
                    'wishlistProductIds' => $wishlistProductIds,
                    'categories' => $categories,
                    'pageSeo' => $pageSeo,
                    'sellerProductCount' => $sellerProductCount,
                    'sellerName' => $sellerName,

                ];
            }
            else {
                $multipleContents = $contentData->where('content.name', $section)->where('content.type', 'multiple')->values()->map(function ($multipleContentData) {
                    return collect($multipleContentData->description)->merge($multipleContentData->content->only('media'));
                });

                $data[$section] = [
                    'single' => $singleContent ? collect($singleContent->description ?? [])->merge($singleContent->content->only('media')) : [],
                    'multiple' => $multipleContents
                ];
            }

            $replacement = view("themes.light.sections.{$section}", $data)->toHtml();

            $content = str_replace('<div class="custom-block" contenteditable="false"><div class="custom-block-content">[[' . $section . ']]</div>', $replacement, $content);
            $content = str_replace('<span class="delete-block">×</span>', '', $content);
            $content = str_replace('<span class="up-block">↑</span>', '', $content);
            $content = str_replace('<span class="down-block">↓</span></div>', '', $content);
            $content = str_replace('<p><br></p>', '', $content);
        }

        return $content;
    }




}
