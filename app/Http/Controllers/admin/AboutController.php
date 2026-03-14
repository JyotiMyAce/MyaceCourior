<?php

namespace App\Http\Controllers\admin;

use App\Helpers\ResponseBuilder;
use App\Http\Controllers\Controller;
use App\Models\AboutUs;
use App\Models\Ourstory;
use App\Models\OurTeam;
use App\Models\VisionMission;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class AboutController extends Controller
{
    public function index()
    {
        $active_page = 'our-story';
        $ourStory = Ourstory::first();
        $ourStory->image = Storage::url($ourStory->image);
        return view('about.index', compact('active_page', 'ourStory'));
    }
    public function save_story(Request $request)
    {
        try {

            $validator = Validator::make($request->all(), [
                'title'       => 'required|string|max:255',
                'sub_title'   => 'required|string|max:255',
                'description' => 'required|string',
                'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'serverside_error',
                    'msg'    => 'Validation failed',
                    'errors' => $validator->errors(),
                ], 422);
            }

            // ALWAYS GET FIRST ROW (single entry table)
            $ourStory = Ourstory::first();

            if (!$ourStory) {
                return response()->json([
                    'status' => 'error',
                    'msg' => 'Our story record not found.',
                ], 404);
            }

            // UPDATE FIELDS
            $ourStory->title       = $request->title;
            $ourStory->sub_title   = $request->sub_title;
            $ourStory->description = $request->description; // HTML stored

            // IMAGE UPDATE (optional)
            if ($request->hasFile('image')) {
                $old_image = '';
                if ($ourStory->image) {
                    $old_image = $ourStory->image;
                }
                $ourStory->image = $this->__imageSave($request, 'image', 'our-story', $old_image);
            }

            $ourStory->save();

            return response()->json([
                'status' => 'success',
                'msg' => 'Our story updated successfully.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'msg' => $e->getMessage(),
            ], 500);
        }
    }

    public function about_us(Request $request)
    {
        $active_page = 'about-us';
        if ($request->ajax()) {
            $data = AboutUs::latest()->get();
            return DataTables::of($data)->addIndexColumn()
                ->addColumn('DT_RowId', function ($row) {
                    return $row->id;
                })
                // ->addColumn('image', function ($row) {
                //     return  "<img src='" . Storage::url($row->banner_img) . "' width='20%'>";
                // })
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
                        <input type="checkbox" ' . $checked . ' switch="manual" class="changestatus" data-id = "' . $row->id . '" data-datatable = "about-list" data-text = "About details">
                        <span class="slider round"></span>
                        </label>';
                    // $btn .= '<a href="javascript:void(0)" data-id ="' . $row->id . '" class="btn btn-xs edit_banner" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-edit"></i></a>';
                    $btn .= '<a href="' . route('about.edit_about_us', $row->id) . '" class="btn btn-xs" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-edit"></i></a>';
                    $btn .= '<a href="javascript:void(0)" data-id ="' . $row->id . '" data-toggle="tooltip" data-placement="top" title="Delete" data-datatable = "about-list" data-url = "' . route('about.delete_about_us') . '" class="btn  btn-xs  delete_btn "  data-text = "About details"><i class="fa fa-trash"></i></a>';
                    return $btn;
                })
                ->addColumn('created_at', function ($row) {
                    return Carbon::parse($row->created_at)->format('d M y, g:i A');
                    // return $this->convertToSouthAfricaTime($row->created_at);
                })
                ->rawColumns(['action', 'status', 'created_at'])
                ->make(true);
        }
        return view('about.about_us', compact('active_page'));
    }

    public function add_about_us(Request $request)
    {
        $active_page = 'add-about';
        return  view('about.add_new', compact('active_page'));
    }

    public function save_about_us(Request $request)
    {
        try {

            $rules = [
                'heading' => 'required|string|max:255',
                'description' => 'required|string|max:255',
            ];

            // Image required only when adding new banner
            if (!$request->id) {
                $rules['about_image'] = 'required|image|mimes:jpeg,png,jpg,gif,webp';
            } else {
                $rules['about_image'] = 'nullable|image|mimes:jpeg,png,jpg,gif,webp';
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
                $aboutUs = AboutUs::find($request->id);

                if (!$aboutUs) {
                    return response()->json([
                        'status' => 'error',
                        'msg' => 'Not found.',
                    ], 404);
                }
                $storeType = 'update';
                $success_message = "Updated successfully.";
            } else {
                // INSERT
                $aboutUs = new AboutUs();
                $aboutUs->user_id = $user->id;
                $storeType = 'add_new';
                $success_message = "Added successfully.";
            }

            // Common fields
            $aboutUs->heading = $request->heading;
            $aboutUs->description = $request->description;
            if ($request->hasFile('about_image')) {

                // Delete old image on update
                $old_image = '';
                if ($request->id) {
                    $old_image = $aboutUs->image;
                }
                $aboutUs->image = $this->__imageSave($request, 'about_image', 'about-us', $old_image);
            }

            $aboutUs->save();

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

    public function about_status_update(Request $request)
    {
        try {
            // return $request->all();
            $id = $request->dataId;
            $status = $request->datastatus;

            $aboutUs = AboutUs::find($id);
            if (!$aboutUs) {
                return ResponseBuilder::error("Data not found", 402);
            }

            DB::beginTransaction();
            if ($aboutUs->status && $status == "block") {
                $aboutUs->status = 0;
                $msg = "Successfully! In-active";
            } else if ($aboutUs->status == 0 && $status == 'unblock') {
                $aboutUs->status = 1;
                $msg = "Successfully! Active";
            }
            $aboutUs->save();
            DB::commit();
            return response()->json([
                'status' => true,
                'msg'   => $msg,
                'type'  => $aboutUs->status
            ]);
            return ResponseBuilder::success(null, $msg);
        } catch (\Throwable $th) {
            Log::error($th);
            DB::rollBack();
            return ResponseBuilder::error($th->getMessage(), 500);
        }
    }

    public function edit_about_us(Request $request, $id)
    {
        $id = $request->id;

        $aboutData = AboutUs::find($id);
        $active_page = 'edit-about';
        $aboutData->image = Storage::url($aboutData->image);
        return  view('about.add_new', compact('active_page', 'aboutData'));
    }

    public function delete_about_us(Request $request)
    {
        try {
            $user = Auth::guard('admin')->user();
            $dataId = $request->dataId;
            $aboutData = AboutUs::find($dataId);
            if (!$aboutData) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Record not found'
                ]);
            }
            $aboutData->delete();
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

    public function vision_mission_value(Request $request)
    {
        $active_page = 'vmo';
        if ($request->ajax()) {
            $data = VisionMission::latest()->get();
            return DataTables::of($data)->addIndexColumn()
                ->addColumn('DT_RowId', function ($row) {
                    return $row->id;
                })
                ->addColumn('image', function ($row) {
                    return  "<img src='" . Storage::url($row->image) . "' width='20%'>";
                })
                // ->addColumn('status', function ($row) {
                //     $status = $row->status;
                //     if ($status == 0) {
                //         $btn = "<button type = 'button' class='btn  btn-danger rounded-pill btn-fw'>Inactive</button>";
                //     } else {
                //         $btn = "<button type = 'button' class='btn btn-success rounded-pill btn-fw'>Active</button>";
                //     }
                //     return $btn;
                // })
                ->addColumn('action', function ($row) {
                    $btn = '';
                    // $checked = ($row->status) ? 'checked' : '';
                    // $btn .= '<label class="switch">
                    //     <input type="checkbox" ' . $checked . ' switch="manual" class="changestatus" data-id = "' . $row->id . '" data-datatable = "banner-list" data-text = "banner">
                    //     <span class="slider round"></span>
                    //     </label>';
                    $btn .= '<a href="javascript:void(0)" data-id ="' . $row->id . '" class="btn btn-xs edit_banner" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-edit"></i></a>';
                    // $btn .= '<a href="' . route('admin.banner.edit', $row->id) . '" class="btn btn-xs" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-edit"></i></a>';
                    // $btn .= '<a href="javascript:void(0)" data-id ="' . $row->id . '" data-toggle="tooltip" data-placement="top" title="Delete" data-datatable = "banner-list" data-url = "' . route('admin.banner.delete') . '" class="btn  btn-xs  delete_btn "  data-text = "banner"><i class="fa fa-trash"></i></a>';
                    return $btn;
                })
                ->addColumn('created_at', function ($row) {
                    return Carbon::parse($row->created_at)->format('d M y, g:i A');
                    // return $this->convertToSouthAfricaTime($row->created_at);
                })
                ->rawColumns(['action', 'image', 'created_at'])
                ->make(true);
        }
        $totalData = VisionMission::count();
        return  view('about.vmo', compact('active_page', 'totalData'));
    }

    public function save_vision_mission_value(Request $request)
    {
        try {

            $rules = [
                'title' => 'required|string|max:255',
                'description' => 'required|string|max:255',
            ];

            // Image required only when adding new banner
            if (!$request->vmo_id) {
                $rules['image'] = 'required|image|mimes:jpeg,png,jpg,gif,webp';
            } else {
                $rules['image'] = 'nullable|image|mimes:jpeg,png,jpg,gif,webp';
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
            if ($request->vmo_id) {
                // UPDATE
                $visionData = VisionMission::find($request->vmo_id);

                if (!$visionData) {
                    return response()->json([
                        'status' => 'error',
                        'msg' => 'Data not found.',
                    ], 404);
                }

                $success_message = "Data updated successfully.";
            } else {
                // INSERT
                $visionData = new VisionMission();
                $visionData->user_id = $user->id;
                $success_message = "Data added successfully.";
            }

            // Common fields
            $visionData->title = $request->title;
            $visionData->description = $request->description;
            if ($request->hasFile('image')) {

                // Delete old image on update
                $old_image = '';
                if ($request->vmo_id) {
                    $old_image = $visionData->image;
                }
                $visionData->image = $this->__imageSave($request, 'image', 'icons', $old_image);
            }

            $visionData->save();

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

    public function edit_vision_mission_value(Request $request)
    {
        $id = $request->dataId;
        $vision = VisionMission::find($id);
        return response()->json([
            'status' => 'success',
            'title' => $vision->title,
            'description' => $vision->description,
            'vmo_id' => $id,
            'image' => Storage::url($vision->image),
        ]);
    }

    public function our_team(Request $request)
    {
        $active_page = 'our-team';
        if ($request->ajax()) {
            $data = OurTeam::latest()->get();
            return DataTables::of($data)->addIndexColumn()
                ->addColumn('DT_RowId', function ($row) {
                    return $row->id;
                })
                ->addColumn('image', function ($row) {
                    return  "<img src='" . Storage::url($row->image) . "' width='20%'>";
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
                        <input type="checkbox" ' . $checked . ' switch="manual" class="changestatus" data-id = "' . $row->id . '" data-datatable = "our-team-list" data-text = "Team">
                        <span class="slider round"></span>
                        </label>';
                    // $btn .= '<a href="javascript:void(0)" data-id ="' . $row->id . '" class="btn btn-xs edit_banner" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-edit"></i></a>';
                    $btn .= '<a href="' . route('about.edit_team', $row->id) . '" class="btn btn-xs" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-edit"></i></a>';
                    $btn .= '<a href="javascript:void(0)" data-id ="' . $row->id . '" data-toggle="tooltip" data-placement="top" title="Delete" data-datatable = "our-team-list" data-url = "' . route('about.team_delete') . '" class="btn  btn-xs  delete_btn "  data-text = "Team"><i class="fa fa-trash"></i></a>';
                    return $btn;
                })
                ->addColumn('created_at', function ($row) {
                    return Carbon::parse($row->created_at)->format('d M y, g:i A');
                    // return $this->convertToSouthAfricaTime($row->created_at);
                })
                ->rawColumns(['action','status', 'image', 'created_at'])
                ->make(true);
        }
        return  view('about.our_team', compact('active_page'));
    }

    public function add_team(Request $request)
    {
        $active_page = 'add-team';
        return view('about.add_team', compact('active_page'));
    }

    public function save_team(Request $request)
    {
        try {

            $rules = [
                'name' => 'required|string|max:255',
                'position' => 'required|string|max:255',
                'description' => 'required|string|max:255',
            ];

            // Image required only when adding new banner
            if (!$request->id) {
                $rules['team_image'] = 'required|image|mimes:jpeg,png,jpg,gif,webp';
            } else {
                $rules['team_image'] = 'nullable|image|mimes:jpeg,png,jpg,gif,webp';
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
                $team = OurTeam::find($request->id);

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
                $team = new OurTeam();
                $team->user_id = $user->id;
                $storeType = 'add_new';
                $success_message = "Added successfully.";
            }

            // Common fields
            $team->name = $request->name;
            $team->position = $request->position;
            $team->description = $request->description;
            if ($request->hasFile('team_image')) {

                // Delete old image on update
                $old_image = '';
                if ($request->id) {
                    $old_image = $team->image;
                }
                $team->image = $this->__imageSave($request, 'team_image', 'teams', $old_image);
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

    public function edit_team(Request $request,$id){

        $active_page = 'edit-team';
        $teamData = OurTeam::find($id);
        $teamData->image = Storage::url($teamData->image);
        return  view('about.add_team', compact('active_page', 'teamData'));
    }

    public function team_status(Request $request){
         try {
            // return $request->all();
            $id = $request->dataId;
            $status = $request->datastatus;

            $team = OurTeam::find($id);
            if (!$team) {
                return ResponseBuilder::error("Data not found", 402);
            }

            DB::beginTransaction();
            if ($team->status && $status == "block") {
                $team->status = 0;
                $msg = "Successfully! In-active";
            } else if ($team->status == 0 && $status == 'unblock') {
                $team->status = 1;
                $msg = "Successfully! Active";
            }
            $team->save();
            DB::commit();
            return response()->json([
                'status' => true,
                'msg'   => $msg,
                'type'  => $team->status
            ]);
            return ResponseBuilder::success(null, $msg);
        } catch (\Throwable $th) {
            Log::error($th);
            DB::rollBack();
            return ResponseBuilder::error($th->getMessage(), 500);
        }
    }

    public function team_delete(Request $request){
        try {
            $dataId = $request->dataId;
            $teamData = OurTeam::find($dataId);
            if (!$teamData) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Record not found'
                ]);
            }
            $teamData->delete();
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
