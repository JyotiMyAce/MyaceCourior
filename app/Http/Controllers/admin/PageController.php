<?php

namespace App\Http\Controllers\admin;

use App\Helpers\ResponseBuilder;
use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PagebannerModel;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;

class PageController extends Controller
{
    public function index(Request $request)
    {
        $active_page = 'pages';
        $parentPage = Page::whereNull('parent_id')->get();
        if ($request->ajax()) {
            $data = Page::latest()->get();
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
                        <input type="checkbox" ' . $checked . ' switch="manual" class="changestatus" data-id = "' . $row->id . '" data-datatable = "page-list" data-text = "page">
                        <span class="slider round"></span>
                        </label>';
                    $btn .= '<a href="javascript:void(0)" data-id ="' . $row->id . '" class="btn btn-xs edit_page" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-edit"></i></a>';
                    // $btn .= '<a href="' . route('admin.page.edit', $row->id) . '" class="btn btn-xs" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-edit"></i></a>';
                    $btn .= '<a href="javascript:void(0)" data-id ="' . $row->id . '" data-toggle="tooltip" data-placement="top" title="Delete" data-datatable = "page-list" data-url = "' . route('delete_page') . '" class="btn  btn-xs  delete_btn "  data-text = "page"><i class="fa fa-trash"></i></a>';
                    return $btn;
                })
                ->addColumn('created_at', function ($row) {
                    return Carbon::parse($row->created_at)->format('d M y, g:i A');
                    // return $this->convertToSouthAfricaTime($row->created_at);
                })
                ->rawColumns(['action', 'status', 'image', 'created_at'])
                ->make(true);
        }
        return view('page.index', compact('active_page', 'parentPage'));
    }

    public function save_page(Request $request)
    {
        try {

            $rules = [
                'name' => 'required|string|max:255',
            ];

            // Image required only when adding new page
            if (!$request->page_id) {
                $rules['slug'] = 'required';
            } else {
                $rules['slug'] = 'nullable';
            }

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'serverside_error',
                    'msg' => 'Validation failed',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $user = Auth::guard('admin')->user();
            if ($request->page_id) {
                // UPDATE
                $page = Page::find($request->page_id);

                if (!$page) {
                    return response()->json([
                        'status' => 'error',
                        'msg' => 'page not found.',
                    ], 404);
                }

                $success_message = "page updated successfully.";
            } else {
                // INSERT
                $page = new page();
                $page->user_id = $user->id;
                $success_message = "page added successfully.";
            }

            // Common fields
            $page->parent_id = $request->parent_page;
            $page->name = $request->name;
            $page->slug = $request->slug;

            $page->save();

            return response()->json([
                'status' => 'success',
                'msg' => $success_message,
            ]);
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json([
                'status' => 'error',
                'msg' => 'Database error: ' . $e->getMessage(),
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'msg' => 'Something went wrong: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function page_status(Request $request)
    {
        try {
            // return $request->all();
            $id = $request->dataId;
            $status = $request->datastatus;

            $page = Page::find($id);
            if (!$page) {
                return ResponseBuilder::error("Data not found", 402);
            }

            DB::beginTransaction();
            if ($page->status && $status == "block") {
                $page->status = 0;
                $msg = "Successfully! In-active";
            } else if ($page->status == 0 && $status == 'unblock') {
                $page->status = 1;
                $msg = "Successfully! Active";
            }
            $page->save();
            DB::commit();
            return response()->json([
                'status' => true,
                'msg'   => $msg,
                'type'  => $page->status
            ]);
            return ResponseBuilder::success(null, $msg);
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseBuilder::error($th->getMessage(), 500);
        }
    }

    public function edit_page(Request $request)
    {
        $id = $request->dataId;
        $pageData = Page::find($id);
        return response()->json([
            'status' => 'success',
            'name' => $pageData->name,
            'parent_id' => $pageData->parent_id,
            'slug' => $pageData->slug,
            'page_id' => $id
        ]);
    }

    public function delete_page(Request $request)
    {
        try {
            $user = Auth::guard('admin')->user();
            $dataId = $request->dataId;
            $page = Page::find($dataId);
            if (!$page) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Record not found'
                ]);
            }
            $page->delete();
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

    public function page_banner(Request $request)
    {
        $active_page = 'page_banner';
        // $parentPage = Page::get();
        $parentPage = Page::whereDoesntHave('children')->get();
        if ($request->ajax()) {
            $data = PagebannerModel::with('page')->latest()->get();
            return DataTables::of($data)->addIndexColumn()
                ->addColumn('DT_RowId', function ($row) {
                    return $row->id;
                })
                ->addColumn('page_name', function ($row) {
                    return  $row->page->name;
                })
                ->addColumn('image', function ($row) {
                    return  "<img src='" . Storage::url($row->banner_img) . "' width='20%'>";
                })
                ->addColumn('action', function ($row) {
                    $btn = '';
                    $btn .= '<a href="javascript:void(0)" data-id ="' . $row->id . '" class="btn btn-xs edit_banner" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-edit"></i></a>';
                    $btn .= '<a href="javascript:void(0)" data-id ="' . $row->id . '" data-toggle="tooltip" data-placement="top" title="Delete" data-datatable = "page-banner-list" data-url = "' . route('delete_page_banner') . '" class="btn  btn-xs  delete_btn "  data-text = "banner"><i class="fa fa-trash"></i></a>';
                    return $btn;
                })
                ->addColumn('created_at', function ($row) {
                    return Carbon::parse($row->created_at)->format('d M y, g:i A');
                    // return $this->convertToSouthAfricaTime($row->created_at);
                })
                ->rawColumns(['action', 'image', 'page_name', 'created_at'])
                ->make(true);
        }
        return view('page.page_banner', compact('active_page', 'parentPage'));
    }

    public function insert_page_banner(Request $request)
    {
        try {

            $rules = [
                'page' => [
                    'required',
                    Rule::unique('page_banner', 'page_id')
                        ->ignore($request->page_banner_id, 'id') // edit case
                ],
                'heading' => 'required|string|max:255',
                'sub_heading' => 'required|string|max:255',
            ];

            // Image required only when adding new banner
            if (!$request->page_banner_id) {
                $rules['banner_img'] = 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048';
            } else {
                $rules['banner_img'] = 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048';
            }

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'serverside_error',
                    'msg' => 'Validation failed',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $user = Auth::guard('admin')->user();
            if ($request->page_banner_id) {
                // UPDATE
                $banner = PagebannerModel::find($request->page_banner_id);

                if (!$banner) {
                    return response()->json([
                        'status' => 'error',
                        'msg' => 'Banner not found.',
                    ], 404);
                }

                $success_message = "Banner updated successfully.";
            } else {
                // INSERT
                $banner = new PagebannerModel();
                $banner->user_id = $user->id;
                $success_message = "Banner added successfully.";
            }

            // Common fields
            $banner->page_id = $request->page;
            $banner->heading = $request->heading;
            $banner->sub_heading = $request->sub_heading;
            if ($request->hasFile('banner_img')) {

                // Delete old image on update
                $old_image = '';
                if ($request->banner_id) {
                    $old_image = $banner->banner_img;
                }
                $banner->banner_img = $this->__imageSave($request, 'banner_img', 'page-banners', $old_image);
            }

            $banner->save();

            return response()->json([
                'status' => 'success',
                'msg' => $success_message,
            ]);
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json([
                'status' => 'error',
                'msg' => 'Database error: ' . $e->getMessage(),
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'msg' => 'Something went wrong: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function edit_page_banner(Request $request)
    {
        $id = $request->dataId;
        $bannerData = PagebannerModel::find($id);
        return response()->json([
            'status' => 'success',
            'page_id' => $bannerData->page_id,
            'heading' => $bannerData->heading,
            'sub_heading' => $bannerData->sub_heading,
            'banner_id' => $id,
            'image' => Storage::url($bannerData->banner_img),
        ]);
    }

    public function delete_page_banner(Request $request)
    {
        try {
            $user = Auth::guard('admin')->user();
            $dataId = $request->dataId;
            $banner = PagebannerModel::find($dataId);
            if (!$banner) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Record not found'
                ]);
            }
            $banner->delete();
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
