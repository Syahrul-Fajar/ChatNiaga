<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BasicControl;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\Language;
use App\Rules\AlphaDashWithoutSlashes;
use App\Traits\Upload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class BlogController extends Controller
{
    use Upload;

    public function list()
    {
        $data['defaultLanguage'] = Language::where('default_status', true)->first();
        $data['allLanguage'] = Language::select('id', 'name', 'short_name', 'flag', 'flag_driver')->where('status', 1)->get();
        $data['blogs'] = Blog::with('category','category.details', 'details')->orderBy('id', 'desc')->paginate(basicControl()->paginate);
        $data['categories']= BlogCategory::with('details')->get();
        return view('admin.blogs.list', $data);
    }

    public function search(Request $request)
    {
        $data['blogs'] = Blog::query()
            ->with(['category','category.details', 'details'])
            ->when(isset($request->search) && $request->search, function ($query) use ($request) {
                $query->whereHas('details', function ($qq) use ($request) {
                    $qq->where('title','LIKE', "%{$request->search}%");
                });
            })
            ->when(isset($request->category) && $request->category, function ($query2) use ($request) {
                $query2->where('category_id', $request->category);
            })
            ->paginate(basicControl()->paginate);

        $data['defaultLanguage'] = Language::where('default_status', true)->first();
        $data['allLanguage'] = Language::select('id', 'name', 'short_name', 'flag', 'flag_driver')->where('status', 1)->get();
        $data['categories']= BlogCategory::with('details')->get();
        return view('admin.blogs.list', $data);
    }

    public function create()
    {
        $data['blogCategory'] = BlogCategory::orderBy('id', 'desc')->get();
        $data['defaultLanguage'] = Language::where('default_status', true)->first();
        $data['allLanguage'] = Language::select('id', 'name', 'short_name', 'flag', 'flag_driver')->where('status', 1)->get();
        return view('admin.blogs.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|numeric|not_in:0|exists:blog_categories,id',
            'title' => 'required|string|min:3|max:200',
            'slug' => 'required|string|min:3|max:400|alpha_dash|unique:blog_details,slug',
            'description' => 'required|string|min:3',
            'description_image' => 'required|mimes:png,jpg,jpeg|max:50000',
        ]);


        DB::beginTransaction();
        try {
        if ($request->hasFile('description_image')) {
            $descriptionImage = $this->fileUpload($request->description_image, config('filelocation.blog.path'), null, null, 'webp', 99);
            throw_if(empty($descriptionImage['path']), 'Description image could not be uploaded.');
        }
        if ($request->hasFile('breadcrumb_image')) {
            $breadcrumbImage = $this->fileUpload($request->breadcrumb_image, config('filelocation.blog.path'), null, null, 'webp', 99);
            throw_if(empty($breadcrumbImage['path']), 'Breadcrumb image could not be uploaded.');
        }

        $response = Blog::create([
            'category_id' => $request->category_id,
            'status' => $request->blog_status,
            'blog_image' => $descriptionImage['path'] ?? null,
            'blog_image_driver' => $descriptionImage['driver'] ?? null,
            'breadcrumb_status' => $request->breadcrumb_status,
            'breadcrumb_image' => $breadcrumbImage['path'] ?? null,
            'breadcrumb_image_driver' => $breadcrumbImage['driver'] ?? null,
        ]);

        throw_if(!$response, 'Something went wrong while storing blog data. Please try again later.');

        $response->details()->create([
            "title" => $request->title,
            "slug" => $request->slug,
            'language_id' => $request->language_id,
            'description' => $request->description,
        ]);
        DB::commit();
        return back()->with('success', 'Blog saved successfully.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id, $language = null)
    {
        $blog = Blog::with("details")->where('id', $id)->firstOr(function () {
            throw new \Exception('Blog not found');
        });
        $data['pageEditableLanguage'] = Language::where('id', $language)->select('id', 'name', 'short_name')->first();
        $data['defaultLanguage'] = Language::where('default_status', true)->first();
        $data['blogCategory'] = BlogCategory::orderBy('id', 'desc')->get();
        $data['allLanguage'] = Language::select('id', 'name', 'short_name', 'flag', 'flag_driver')->where('status', 1)->get();
        return view('admin.blogs.edit', $data, compact('blog', 'language'));
    }


    public function update(Request $request, $id, $language)
    {
        $request->validate([
            'category_id' => 'required|numeric|not_in:0|exists:blog_categories,id',
            'title' => 'required|string|min:3|max:200',
            'slug' => ['required', 'min:1', 'max:100',
                new AlphaDashWithoutSlashes(),
                Rule::unique('blog_details', 'slug')->ignore($id),
                Rule::notIn(['login', 'register', 'signin', 'signup', 'sign-in', 'sign-up'])
            ],
            'description' => 'nullable|string|min:3',
            'description_image' => 'nullable|mimes:png,jpg,jpeg|max:50000',
        ]);

        try {
            $blog = Blog::with("details")->where('id', $id)->firstOr(function () {
                throw new \Exception('Blog not found');
            });

            if ($request->hasFile('description_image')) {
                $descriptionImage = $this->fileUpload($request->description_image, config('filelocation.blog.path'), null, null, 'webp', 99, $blog->blog_image, $blog->blog_image_driver);
                throw_if(empty($descriptionImage['path']), 'Description image could not be uploaded.');
            }
            if ($request->hasFile('breadcrumb_image')) {
                $breadcrumbImage = $this->fileUpload($request->breadcrumb_image, config('filelocation.blog.path'), null, null, 'webp', 99, $blog->breadcrumb_image, $blog->breadcrumb_image_driver);
                throw_if(empty($breadcrumbImage['path']), 'Breadcrumb image could not be uploaded.');
            }

            $response = $blog->update([
                'category_id' => $request->category_id,
                'status' => $request->blog_status,
                'blog_image' => $descriptionImage['path'] ?? $blog->blog_image,
                'blog_image_driver' => $descriptionImage['driver'] ?? $blog->blog_image_driver,
                'breadcrumb_status' => $request->breadcrumb_status,
                'breadcrumb_image' => $breadcrumbImage['path'] ?? $blog->breadcrumb_image,
                'breadcrumb_image_driver' => $breadcrumbImage['driver'] ?? $blog->breadcrumb_image_driver,
            ]);
            throw_if(!$response, 'Something went wrong while storing blog data. Please try again later.');

            $blog->details()->updateOrCreate([
                'language_id' => $request->language_id,
            ],
                [
                    "title" => $request->title,
                    "slug" => $request->slug,
                    'description' => $request->description,
                ]
            );
            return back()->with('success', 'Blog saved successfully.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            $blog = Blog::with('details')->where('id', $id)->firstOr(function () {
                throw new \Exception('No blog data found.');
            });

            $this->fileDelete($blog->blog_image_driver, $blog->blog_image);
            $this->fileDelete($blog->breadcrumb_image_driver, $blog->breadcrumb_image);
            $blog->details->delete();
            $blog->delete();
            return redirect()->back()->with('success', 'Blog deleted successfully.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function slugUpdate(Request $request)
    {
        $rules = [
            "blogId" => "required|exists:blogs,id",
            "newSlug" => ["required", "min:1", "max:100",
                new AlphaDashWithoutSlashes(),
                Rule::unique('blog_details', 'slug')->ignore($request->blogId),
                Rule::notIn(['login', 'register', 'signin', 'signup', 'sign-in', 'sign-up'])
            ],
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()]);
        }

        $blogId = $request->blogId;
        $newSlug = $request->newSlug;
        $blog = Blog::find($blogId);

        if (!$blog) {
            return back()->with("error", "Page not found");
        }

        $blog->details()->update([
            'slug' => $newSlug
        ]);

        return response([
            'success' => true,
            'slug' => $blog->slug
        ]);
    }

    public function seo(Request $request, $id)
    {
        try {
            $blog = Blog::with("details")->where('id', $id)->firstOr(function () {
                throw new \Exception('Blog not found');
            });
            return view('admin.blogs.seo', compact('blog'));
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function seoUpdate(Request $request, $id)
    {
        $request->validate([
            'page_title' => 'required|string|min:3|max:100',
            'meta_title' => 'required|string|min:3|max:100',
            'meta_keywords' => 'required|array',
            'meta_keywords.*' => 'required|string|min:1|max:300',
            'meta_description' => 'required|string|min:1|max:300',
            'meta_image' => 'sometimes|required|mimes:jpeg,png,jpeg|max:2048'
        ]);

        try {
            $blog = Blog::with("details")->where('id', $id)->firstOr(function () {
                throw new \Exception('Blog not found');
            });
            if ($request->hasFile('meta_image')) {
                try {
                    $image = $this->fileUpload($request->meta_image, config('filelocation.pageSeo.path'), null, null, 'webp', 99, $blog->details->meta_image_driver, $blog->details->meta_image);
                    if ($image) {
                        $pageSEOImage = $image['path'];
                        $pageSEODriver = $image['driver'] ?? 'local';
                    }
                } catch (\Exception $exp) {
                    return back()->with('error', 'Meta image could not be uploaded.');
                }
            }

            $blog->details->update([
                'page_title' => $request->page_title,
                'meta_title' => $request->meta_title,
                'meta_keywords' => $request->meta_keywords,
                'meta_description' => $request->meta_description,
                'meta_image' => $pageSEOImage ?? $blog->details->meta_image,
                'meta_image_Driver' => $pageSEODriver ?? $blog->details->meta_image_driver,
            ]);
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
        return back()->with('success', 'Seo has been updated.');
    }



    public function blogStyles()
    {
        return view('admin.blogStyle.index');
    }

    public function selectBlogStyle($val)
    {
        if (!in_array($val, ['blog_list_view', 'blog_grid_view'])) {
            return response()->json('failed');
        }
        $basicControl = BasicControl::firstOrFail();
        $basicControl->blog_style = $val;
        $basicControl->update();
        Artisan::call('cache:clear');
        return response()->json('success');
    }

}
