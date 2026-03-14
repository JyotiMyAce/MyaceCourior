<?php

namespace App\Http\Controllers\admin;

use App\Helpers\ResponseBuilder;
use App\Http\Controllers\Controller;
use App\Models\Policy;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;

class PolicyController extends Controller
{
    public function index(Request $request)
    {
        $active_page = 'policy';
        if ($request->ajax()) {
            $data = Policy::latest()->get();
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
                        <input type="checkbox" ' . $checked . ' switch="manual" class="changestatus" data-id = "' . $row->id . '" data-datatable = "policy-list" data-text = "Policy">
                        <span class="slider round"></span>
                        </label>';
                    // $btn .= '<a href="javascript:void(0)" data-id ="' . $row->id . '" class="btn btn-xs edit_banner" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-edit"></i></a>';
                    $btn .= '<a href="' . route('policy.edit', $row->id) . '" class="btn btn-xs" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-edit"></i></a>';
                    $btn .= '<a href="javascript:void(0)" data-id ="' . $row->id . '" data-toggle="tooltip" data-placement="top" title="Delete" data-datatable = "policy-list" data-url = "' . route('policy.delete') . '" class="btn  btn-xs  delete_btn "  data-text = "Policy"><i class="fa fa-trash"></i></a>';
                    return $btn;
                })
                ->addColumn('created_at', function ($row) {
                    return Carbon::parse($row->created_at)->format('d M y, g:i A');
                    // return $this->convertToSouthAfricaTime($row->created_at);
                })
                ->rawColumns(['action', 'status', 'created_at'])
                ->make(true);
        }
        return view('policy.index', compact('active_page'));
    }

    public function add(Request $request)
    {
        $active_page = 'policy';
        return view('policy.add', compact('active_page'));
    }

    public function save(Request $request)
    {
        try {

            $rules = [
                'name' => 'required|string|max:255',
                'slug' => 'required|string|max:255',
                'sub_heading' => 'required|string|max:255',
                'description' => 'required',
            ];

            // Image required only when adding new banner
            if (!$request->id) {
                $rules['policy_image'] = 'required|image|mimes:jpeg,png,jpg,gif,webp';
            } else {
                $rules['policy_image'] = 'nullable|image|mimes:jpeg,png,jpg,gif,webp';
            }

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'serverside_error',
                    'msg' => 'Validation failed',
                    'errors' => $validator->errors(),
                ], 422);
            }
            $storeType = '';
            $user = Auth::guard('admin')->user();
            if ($request->id) {
                // UPDATE
                $policy = Policy::find($request->id);

                if (!$policy) {
                    return response()->json([
                        'status' => 'error',
                        'msg' => 'Not found.',
                    ], 404);
                }
                $storeType = 'update';
                $success_message = "Updated successfully.";
            } else {
                // INSERT
                $policy = new Policy();
                $policy->user_id = $user->id;
                $storeType = 'add_new';
                $success_message = "Added successfully.";
            }

            // Common fields
            $policy->name = $request->name;
            $policy->slug = $request->slug;
            $policy->sub_heading = $request->sub_heading;
            $policy->description = $request->description;
            if ($request->hasFile('policy_image')) {

                // Delete old image on update
                $old_image = '';
                if ($request->id) {
                    $old_image = $policy->image;
                }
                $policy->image = $this->__imageSave($request, 'policy_image', 'policy', $old_image);
            }

            $policy->save();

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

    public function edit(Request $request, $id)
    {
        $active_page = 'policy';
        $policyData = Policy::find($id);
        $policyData->image = Storage::url($policyData->image);
        return  view('policy.add', compact('active_page', 'policyData'));
    }

    public function update_status(Request $request)
    {
        try {
            // return $request->all();
            $id = $request->dataId;
            $status = $request->datastatus;

            $policy = Policy::find($id);
            if (!$policy) {
                return ResponseBuilder::error("Data not found", 402);
            }

            DB::beginTransaction();
            if ($policy->status && $status == "block") {
                $policy->status = 0;
                $msg = "Successfully! In-active";
            } else if ($policy->status == 0 && $status == 'unblock') {
                $policy->status = 1;
                $msg = "Successfully! Active";
            }
            $policy->save();
            DB::commit();
            return response()->json([
                'status' => true,
                'msg'   => $msg,
                'type'  => $policy->status
            ]);
            return ResponseBuilder::success(null, $msg);
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseBuilder::error($th->getMessage(), 500);
        }
    }

    public function delete(Request $request){
        try {
            $dataId = $request->dataId;
            $policyData = Policy::find($dataId);
            if (!$policyData) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Record not found'
                ]);
            }
            $policyData->delete();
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
