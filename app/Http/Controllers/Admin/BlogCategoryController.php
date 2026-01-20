<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogCategoryDetails;
use App\Models\Language;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BlogCategoryController extends Controller
{
    public function list()
    {
        $data['blogCategory'] = BlogCategory::with('details')->orderBy('id', 'desc')->paginate(basicControl()->paginate);
        $data['defaultLanguage'] = Language::where('default_status', true)->first();
        $data['allLanguage'] = Language::select('id', 'name', 'short_name', 'flag', 'flag_driver')->where('status', 1)->get();
        return view('admin.blog_category.list', $data);
    }


    public function create()
    {
        $data['blogCategory'] = BlogCategory::orderBy('id', 'desc')->get();
        $data['defaultLanguage'] = Language::where('default_status', true)->first();
        $data['allLanguage'] = Language::select('id', 'name', 'short_name', 'flag', 'flag_driver')->where('status', 1)->get();
        return view('admin.blog_category.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'language_id' => 'required|exists:languages,id',
            'name' => 'required|string|min:4|max:200|unique:blog_category_details,name',
        ]);

        DB::beginTransaction();
        try {
            $response = new BlogCategory();
            $response->save();

            throw_if(!$response, 'Something went wrong while storing blog category data. Please try again later.');

            $response->details()->create([
                "name" => $request->name,
                "slug" => str::slug($request->name),
                'language_id' => $request->language_id,
            ]);
            DB::commit();
            return back()->with('success', 'Blog Category saved successfully.');
        }catch (\Exception $exception){
            DB::rollBack();
            return back()->with('error', $exception->getMessage());
        }
    }

    public function edit($id, $language)
    {

        $blog = BlogCategory::with("details")->where('id', $id)->firstOr(function () {
            throw new \Exception('Blog not found');
        });
        $data['pageEditableLanguage'] = Language::where('id', $language)->select('id', 'name', 'short_name')->first();
        $data['defaultLanguage'] = Language::where('default_status', true)->first();
        $data['blogCategory'] = BlogCategory::orderBy('id', 'desc')->get();
        $data['allLanguage'] = Language::select('id', 'name', 'short_name', 'flag', 'flag_driver')->where('status', 1)->get();
        return view('admin.blog_category.edit', $data, compact('blog', 'language'));
    }

    public function update(Request $request, $id, $language)
    {
        $request->validate([
            'language_id' => 'required|exists:languages,id',
            'name' => 'required|string|min:4|max:200',
        ]);

        try {
            $response = BlogCategory::find($id);
            $response->save();

            throw_if(!$response, 'Something went wrong while storing blog category data. Please try again later.');

            $response->details()->updateOrCreate([
                'language_id' => $request->language_id,
            ],
                [
                    "name" => $request->name,
                    "slug" => str::slug($request->name),
                ]
            );

            return back()->with('success', 'Blog Category Updated saved successfully.');
        }catch (\Exception $exception){
            return back()->with('error', $exception->getMessage());
        }

    }

    public function delete($id)
    {
        $blog = BlogCategory::find($id);
        $blogDetails = BlogCategoryDetails::where('blog_category_id', $id);
        if (!$blog){
            return back()->with('error','Category Not Found.');
        }else{
            $blogDetails->delete();
            $blog->delete();
            return back()->with('success', __('Blog Category has been deleted with blog category Details'));
        }
    }
}
