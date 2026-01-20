<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\Page;
use App\Services\FacebookPixelService;
use FacebookAds\Object\ServerSide\CustomData;
use FacebookAds\Object\ServerSide\UserData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BlogController extends Controller
{

    public function __construct()
    {
        try {
            $connection = DB::connection()->getPdo();
            $this->theme = template();
        } catch (\Exception $exception) {
            \Cache::forget('ConfigureSetting');

            die("Unable to establish a connection to the database. Please check your connection settings and try again later");
        }
    }


    public function blogList(Request $request)
    {
        $pageSeo = Page::where('slug', 'blogs')->first();
        $pageSeo['breadcrumb_image'] = $pageSeo->breadcrumb_status == 1 ?  getFile($pageSeo->breadcrumb_image_driver, $pageSeo->breadcrumb_image) : null;

        $blogs = Blog::with('details', 'category.details')
            ->where('status', 1)
            ->orderBy('id', 'desc')
            ->when(isset($request->search) && $request->search, function ($query) use ($request) {
                $query->whereHas('details', function ($qq) use ($request) {
                    $qq->where('title', 'like', '%' . $request->search . '%');
                });
            })
            ->when(isset($request->category) && $request->category, function ($query) use ($request) {
                $query->whereHas('category.details', function ($qq) use ($request) {
                    $qq->where('slug', $request->category);
                });
            })
            ->latest()
            ->paginate(4);

        $recents = Blog::with('category', 'details')
            ->where('status', 1)
            ->latest()
            ->take(3)
            ->get();

        $categories = BlogCategory::withCount('blog')
            ->get();

        if(basicControl()->blog_style == 'blog_grid_view'){
            $blogs = Blog::with('category', 'details')
                ->where('status', 1)
                ->orderBy('id', 'desc')
                ->latest()
                ->take(8)
                ->get();
            return view($this->theme . 'frontend.blog.grid_view', compact('pageSeo', 'blogs', 'recents', 'categories'));
        }else{
            return view($this->theme . 'frontend.blog.list_view', compact('pageSeo', 'blogs', 'recents', 'categories'));
        }
    }


    public function blogDetails($slug)
    {
        $blog = Blog::with('details', 'category')->whereHas('details', function ($query) use ($slug) {
            $query->where('slug', $slug);
        })->firstOrFail();

        $fbc = $_COOKIE["_fbc"] ?? null;
        $fbp = $_COOKIE["_fbp"] ?? null;
        $eventId = substr($fbc, -8);
        $eventName = 'ViewContent';
        if (isset($fbc) && isset($fbp)) {
            $userData = (new UserData())
                ->setClientIpAddress($_SERVER['REMOTE_ADDR'])
                ->setClientUserAgent($_SERVER['HTTP_USER_AGENT'])
                ->setFbc($fbc)
                ->setFbp($fbp);
            $customData = (new CustomData())
                ->setContentIds([$blog->id])
                ->setContentName(optional($blog->details)->title)
                ->setContentCategory(optional($blog->category)->name)
                ->setContentType('Blog');
            FacebookPixelService::eventTrigger($userData, $customData, $eventId, $eventName, null);
        }

        $recents = Blog::with('details' , 'category')
            ->whereHas('details', function ($q) use ($blog, $slug) {
                $q->where('slug','!=', $slug);
            })
            ->where('category_id', $blog->category->id)
            ->where('status', 1)
            ->latest()
            ->take(3)
            ->get();

        $categories = BlogCategory::withCount('blog')
            ->get();

        $blogImage = optional($blog->details)->meta_image ?? null;
        $blogImageDriver = optional($blog->details)->meta_image_Driver ?? null;
        $pageSeo = Page::where('slug', 'blog-details')->first();
        $pageSeo = [
            'id' => $pageSeo->id,
            'slug' => $pageSeo->slug,
            'name' => $pageSeo->name,
            'type' => $pageSeo->type,
            'custom_link' => $pageSeo->custom_link,
            'template_name' => $pageSeo->template_name,
            'page_title' => $pageSeo->page_title ?? '',
            'meta_title' => $blog->details->title ?? '',
            'meta_keywords' => $pageSeo->meta_keywords ?? '',
            'meta_description' => strip_tags($blog->details->description) ?? '',
            'meta_image' => $blogImage,
            'meta_image_driver' => $blogImageDriver,
            'breadcrumb_status' => $pageSeo->breadcrumb_status,
            'status' => $pageSeo->status,
            'sub_title' => 'blog',
            'sub_title_url' => route('blog'),
            'breadcrumb_image' => $pageSeo->breadcrumb_status == 1 ?  getFile($pageSeo->breadcrumb_image_driver, $pageSeo->breadcrumb_image) : null,
        ];
        return view($this->theme . 'frontend.blog.details', compact('blog', 'recents', 'categories', 'pageSeo'));
    }
}
