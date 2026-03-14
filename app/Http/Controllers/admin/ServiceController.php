<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\CustomerReview;
use App\Models\Faq;
use App\Models\Page;
use App\Models\Usps;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class ServiceController extends Controller
{
    public function usps_list(Request $request)
    {
        $page_slug = request()->segment(2);
        $active_page = '';
        if($page_slug == 'domestic-courier-services'){
            $active_page = 'domestic_usps_list';
        }
        elseif($page_slug == 'international-courier-services'){
            $active_page = 'international_usps_list';
        }
        elseif($page_slug == 'd2c-courier-services'){
            $active_page = 'd2c_usps_list';
        }
        elseif($page_slug == 'b2b-courier-services'){
            $active_page = 'b2b_usps_list';
        }
        $page = Page::where('slug', $page_slug)->first();
        if ($request->ajax()) {
            $data = Usps::where('page_id', $page->id)->latest()->get();
            return DataTables::of($data)->addIndexColumn()
                ->addColumn('DT_RowId', function ($row) {
                    return $row->id;
                })
                ->addColumn('action', function ($row) {
                    $btn = '';
                    $btn .= '<a href="javascript:void(0)" data-id ="' . $row->id . '" class="btn btn-xs edit_item" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-edit"></i></a>';
                    $btn .= '<a href="javascript:void(0)" data-id ="' . $row->id . '" data-toggle="tooltip" data-placement="top" title="Delete" data-datatable = "usps-data-list" data-url = "' . route('delete_usps') . '" class="btn  btn-xs  delete_btn "  data-text = "data"><i class="fa fa-trash"></i></a>';
                    return $btn;
                })
                ->addColumn('created_at', function ($row) {
                    return Carbon::parse($row->created_at)->format('d M y, g:i A');
                })
                ->rawColumns(['action', 'created_at'])
                ->make(true);
        }

        return view('services.usps', compact('active_page'));
    }

    public function save_usps(Request $request)
    {
        try {

            $rules = [
                'heading' => 'required',
                'sub_heading' => 'required|string|max:255',
                'description' => 'required|string|max:255',
            ];

            // Image required only when adding new banner
            if (!$request->item_id) {
                $rules['image'] = 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048';
            } else {
                $rules['image'] = 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048';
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
            $page = Page::where('slug', $page_slug)->first();
            $user = Auth::guard('admin')->user();
            if ($request->item_id) {
                // UPDATE
                $item = Usps::find($request->item_id);

                if (!$item) {
                    return response()->json([
                        'status' => 'error',
                        'msg' => 'Data not found.',
                    ], 404);
                }

                $success_message = "Data updated successfully.";
            } else {
                // INSERT
                $item = new Usps();
                $item->user_id = $user->id;
                $success_message = "Data added successfully.";
            }

            // Common fields
            $item->page_id = $page->id;
            $item->heading = $request->heading;
            $item->sub_heading = $request->sub_heading;
            $item->description = $request->description;
            if ($request->hasFile('image')) {

                // Delete old image on update
                $old_image = '';
                if ($request->item_id) {
                    $old_image = $item->image;
                }
                $item->image = $this->__imageSave($request, 'image', 'usp-img', $old_image);
            }

            $item->save();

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

    public function edit_usps(Request $request)
    {
        $id = $request->dataId;
        $uspsData = Usps::find($id);
        return response()->json([
            'status' => 'success',
            'item_id' => $id,
            'heading' => $uspsData->heading,
            'sub_heading' => $uspsData->sub_heading,
            'description' => $uspsData->description,
            'image' => Storage::url($uspsData->image),
        ]);
    }

    public function delete_usps(Request $request)
    {
        try {
            $dataId = $request->dataId;
            $uspsData = Usps::find($dataId);
            if (!$uspsData) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Record not found'
                ]);
            }
            $uspsData->delete();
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
