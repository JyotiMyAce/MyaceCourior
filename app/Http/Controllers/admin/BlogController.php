<?php

namespace App\Http\Controllers\admin;

use App\Helpers\ResponseBuilder;
use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogHeading;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Psy\Util\Str;
use Yajra\DataTables\DataTables;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $page_slug = request()->segment(2);
        $active_page = '';
        $blogType = '';
        if ($page_slug == 'b2b-courier-services') {
            $active_page = 'b2b_blog';
            $blogType = 'b2b';
        }
        if ($request->ajax()) {
            $data = Blog::where('type', $blogType)->latest()->get();
            return DataTables::of($data)->addIndexColumn()
                ->addColumn('DT_RowId', function ($row) {
                    return $row->id;
                })
                ->addColumn('status', function ($row) {
                    $status = $row->status;
                    if ($status == 0) {
                        $btn = "<button type = 'button' class='btn  btn-danger rounded-pill btn-fw'>Inactive</button>";
                    } else {
                        $btn = "<button type = 'button' class='btn btn-success rounded-pill btn-fw'>Active</button>";
                    }
                    return $btn;
                })
                ->addColumn('action', function ($row) {
                    $btn = '';
                    $checked = ($row->status) ? 'checked' : '';
                    $btn .= '<label class="switch">
                        <input type="checkbox" ' . $checked . ' switch="manual" class="changestatus" data-id = "' . $row->id . '" data-datatable = "blog-list" data-text = "Blog">
                        <span class="slider round"></span>
                        </label>';
                    $btn .= '<a href="' . route('b2b.edit_blog', $row->id) . '" class="btn btn-xs" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-edit"></i></a>';
                    $btn .= '<a href="javascript:void(0)" data-id ="' . $row->id . '" data-toggle="tooltip" data-placement="top" title="Delete" data-datatable = "blog-list" data-url = "' . route('b2b.delete_blog') . '" class="btn  btn-xs  delete_btn "  data-text = "section"><i class="fa fa-trash"></i></a>';
                    return $btn;
                })
                ->addColumn('created_at', function ($row) {
                    return Carbon::parse($row->created_at)->format('d M y, g:i A');
                    // return $this->convertToSouthAfricaTime($row->created_at);
                })
                ->rawColumns(['action', 'status', 'created_at'])
                ->make(true);
        }
        $blogHeading = BlogHeading::where('type', $blogType)->first();
        return view('blog.index', compact('active_page', 'blogHeading'));
    }

    public function update_blog_heading(Request $request)
    {
        try {
            $rules = [
                'heading'     => 'required|string|max:255',
                'description' => 'required|string|max:255',
            ];

            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) {
                return response()->json([
                    'status' => 'serverside_error',
                    'msg'    => 'Validation failed',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $page_slug = request()->segment(2);
            $user = Auth::guard('admin')->user();

            $headingType = null;
            if ($page_slug === 'b2b-courier-services') {
                $headingType = 'b2b';
            }

            if (!$headingType) {
                return response()->json([
                    'status' => 'error',
                    'msg'    => 'Invalid page type.',
                ], 400);
            }
            if (!empty($request->id)) {

                $blogHeading = BlogHeading::find($request->id);

                if (!$blogHeading) {
                    return response()->json([
                        'status' => 'error',
                        'msg'    => 'Section not found.',
                    ], 404);
                }

                $successMsg = 'Blog heading updated successfully.';
            } else {
                $blogHeading = BlogHeading::where('type', $headingType)->first();
                if (!$blogHeading) {
                    $blogHeading = new BlogHeading();
                    $blogHeading->user_id = $user->id;
                    $blogHeading->type    = $headingType;
                    $successMsg = 'Blog heading created successfully.';
                } else {
                    $successMsg = 'Blog heading updated successfully.';
                }
            }
            $blogHeading->heading     = $request->heading;
            $blogHeading->description = $request->description;

            $blogHeading->save();

            return response()->json([
                'status' => 'success',
                'msg'    => $successMsg,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'msg'    => $e->getMessage(),
            ], 500);
        }
    }

    public function blog(Request $request)
    {
        $page_slug = request()->segment(2);
        $active_page = '';
        $blogType = '';
        if ($page_slug == 'b2b-courier-services') {
            $active_page = 'b2b_blog';
        }

        return view('blog.add_blog', compact('active_page'));
    }

    public function add_blog(Request $request)
    {
        try {

            $rules = [
                'heading' => 'required|string|max:255',
                'description' => 'required|string|max:255',
            ];

            // Image required only when adding new banner
            if (!$request->id) {
                $rules['blog_image'] = 'required|image|mimes:jpeg,png,jpg,gif,webp';
            } else {
                $rules['blog_image'] = 'nullable|image|mimes:jpeg,png,jpg,gif,webp';
            }

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'serverside_error',
                    'msg' => 'Validation failed',
                    'errors' => $validator->errors(),
                ], 422);
            }
            $page_slug = request()->segment(2);
            $blogType = '';
            if ($page_slug == 'b2b-courier-services') {
                $blogType = 'b2b';
            }
            $storeType = '';
            $user = Auth::guard('admin')->user();
            if ($request->id) {
                // UPDATE
                $team = Blog::find($request->id);
                if (!$team) {
                    return response()->json([
                        'status' => 'error',
                        'msg' => 'Not found.',
                    ], 404);
                }
                $storeType = 'update';
                $success_message = "Updated successfully.";
            } else {
                // INSERT
                $team = new Blog();
                $team->user_id = $user->id;
                $storeType = 'add_new';
                $success_message = "Added successfully.";
            }

            // Common fields
            $team->heading = $request->heading;
            $team->description = $request->description;
            $team->type = $blogType;
            if ($request->hasFile('blog_image')) {

                // Delete old image on update
                $old_image = '';
                if ($request->id) {
                    $old_image = $team->image;
                }
                $team->image = $this->__imageSave($request, 'blog_image', 'blog', $old_image);
            }

            $team->save();

            return response()->json([
                'status' => 'success',
                'store_type' => $storeType,
                'msg' => $success_message,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'msg' => $e->getMessage(),
            ], 500);
        }
    }

    public function edit_blog(Request $request, $id){
        $page_slug = request()->segment(2);
        $active_page = '';
        $blogType = '';
        if ($page_slug == 'b2b-courier-services') {
            $active_page = 'b2b_blog';
        }
        $blogData = Blog::find($id);
        $blogData->image = Storage::url($blogData->image);
        return view('blog.add_blog',compact('active_page','blogData'));
    }

    public function status_blog(Request $request){
          try {
            // return $request->all();
            $id = $request->dataId;
            $status = $request->datastatus;

            $blog = Blog::find($id);
            if (!$blog) {
                return ResponseBuilder::error("Data not found", 402);
            }

            DB::beginTransaction();
            if ($blog->status && $status == "block") {
                $blog->status = 0;
                $msg = "Successfully! In-active";
            } else if ($blog->status == 0 && $status == 'unblock') {
                $blog->status = 1;
                $msg = "Successfully! Active";
            }
            $blog->save();
            DB::commit();
            return response()->json([
                'status' => true,
                'msg'   => $msg,
                'type'  => $blog->status
            ]);
            return ResponseBuilder::success(null, $msg);
        } catch (\Throwable $th) {
            Log::error($th);
            DB::rollBack();
            return ResponseBuilder::error($th->getMessage(), 500);
        }
    }

    public function delete_blog(Request $request){
        try {
            $dataId = $request->dataId;
            $blogData = Blog::find($dataId);
            if (!$blogData) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Record not found'
                ]);
            }
            $blogData->delete();
            return response()->json([
                'status' => 'success',
                'msg' => 'Deleted Successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Deletion process encountered an error: ' . $e->getMessage()
            ]);
        }
    }
}
