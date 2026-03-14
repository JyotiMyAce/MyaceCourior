<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\CommonsectionData;
use App\Models\CustomerReview;
use App\Models\Faq;
use App\Models\Page;
use App\Models\Section;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class CommonsectiondataController extends Controller
{
    public function index(Request $request)
    {
        $active_page = '';
        $page_slug = request()->segment(2);
        $page = Page::where('slug', $page_slug)->first();
        $active_page = '';
        if($page_slug == 'home'){
            $active_page = 'home_common_section';
        }elseif($page_slug == 'domestic-courier-services'){
            $active_page = 'domestic_common_section';

        }
        elseif($page_slug == 'international-courier-services'){
            $active_page = 'international_common_section';
        }
        elseif($page_slug == 'd2c-courier-services'){
            $active_page = 'd2c_common_section';
        }
        elseif($page_slug == 'courier-franchise'){
            $active_page = 'franchise_common_section';
        }
        if ($request->ajax()) {
            $data = CommonsectionData::with('section')->where('page_id', $page->id)->latest()->get();
            return DataTables::of($data)->addIndexColumn()
                ->addColumn('DT_RowId', function ($row) {
                    return $row->id;
                })
                ->addColumn('section_name', function ($row) {
                    return $row->section->section_key;
                    // return $this->convertToSouthAfricaTime($row->created_at);
                })
                ->addColumn('action', function ($row) {
                    $btn = '';
                    $btn .= '<a href="javascript:void(0)" data-id ="' . $row->id . '" class="btn btn-xs edit_item" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-edit"></i></a>';
                    $btn .= '<a href="javascript:void(0)" data-id ="' . $row->id . '" data-toggle="tooltip" data-placement="top" title="Delete" data-datatable = "section-data-list" data-url = "' . route('home.common.section.delete') . '" class="btn  btn-xs  delete_btn "  data-text = "section"><i class="fa fa-trash"></i></a>';
                    return $btn;
                })
                ->addColumn('created_at', function ($row) {
                    return Carbon::parse($row->created_at)->format('d M y, g:i A');
                    // return $this->convertToSouthAfricaTime($row->created_at);
                })
                ->rawColumns(['section_name','action', 'created_at'])
                ->make(true);
        }
        return view('section.section_data', compact('active_page'));
    }

    public function get_section(Request $request)
    {
        $page_slug = request()->segment(2);
        $page = Page::where('slug', $page_slug)->first();
        $sections = Section::where('page_id', $page->id)
            ->select('id', 'section_key')
            ->get();

        return response()->json([
            'status' => true,
            'data' => $sections
        ]);
    }

    public function save_common_section(Request $request)
    {
        try {

            $rules = [
                'section_name' => 'required',
                'title' => 'required|string|max:255',
                'description' => 'required|string|max:255',
            ];

            // Image required only when adding new banner
            if (!$request->item_id) {
                $rules['icon'] = 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048';
            } else {
                $rules['icon'] = 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048';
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
                $item = CommonsectionData::find($request->item_id);

                if (!$item) {
                    return response()->json([
                        'status' => 'error',
                        'msg' => 'Data not found.',
                    ], 404);
                }

                $success_message = "Data updated successfully.";
            } else {
                // INSERT
                $item = new CommonsectionData();
                $item->user_id = $user->id;
                $success_message = "Data added successfully.";
            }

            // Common fields
            $item->page_id = $page->id;
            $item->section_id = $request->section_name;
            $item->title = $request->title;
            $item->description = $request->description;
            if ($request->hasFile('icon')) {

                // Delete old image on update
                $old_image = '';
                if ($request->item_id) {
                    $old_image = $item->image;
                }
                $item->image = $this->__imageSave($request, 'icon', 'icons', $old_image);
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

    public function edit_common_section(Request $request)
    {
        $id = $request->dataId;
        $sctionitemData = CommonsectionData::find($id);
        return response()->json([
            'status' => 'success',
            'item_id' => $id,
            'title' => $sctionitemData->title,
            'section_id' => $sctionitemData->section_id,
            'description' => $sctionitemData->description,
            'image' => Storage::url($sctionitemData->image),
        ]);
    }

    public function delete_common_section(Request $request){
         try {
            $user = Auth::guard('admin')->user();
            $dataId = $request->dataId;
            $sectionItem = CommonsectionData::find($dataId);
            if (!$sectionItem) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Record not found'
                ]);
            }
            $sectionItem->delete();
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

    public function review_list(Request $request)
    {
        $page_slug = request()->segment(2);
        $active_page = '';
        if($page_slug == 'domestic-courier-services'){
            $active_page = 'domestic_review_list';
            $reviewType = 'domestic';
        }
        elseif($page_slug == 'international-courier-services'){
            $active_page = 'international_review_list';
            $reviewType = 'international';
        }
        elseif($page_slug == 'd2c-courier-services'){
            $active_page = 'd2c_review_list';
            $reviewType = 'd2c';
        }
        elseif($page_slug == 'courier-franchise'){
            $active_page = 'franchise_review_list';
            $reviewType = 'franchise';
        }
        $page = Page::where('slug', $page_slug)->first();
        if ($request->ajax()) {
            $data = CustomerReview::where('review_type',$reviewType)->latest()->get();
            return DataTables::of($data)->addIndexColumn()
                ->addColumn('DT_RowId', function ($row) {
                    return $row->id;
                })
                ->addColumn('action', function ($row) {
                    $btn = '';
                    $btn .= '<a href="javascript:void(0)" data-id ="' . $row->id . '" class="btn btn-xs edit_item" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-edit"></i></a>';
                    $btn .= '<a href="javascript:void(0)" data-id ="' . $row->id . '" data-toggle="tooltip" data-placement="top" title="Delete" data-datatable = "customer_review-list" data-url = "' . route('delete_review') . '" class="btn  btn-xs  delete_btn "  data-text = "data"><i class="fa fa-trash"></i></a>';
                    return $btn;
                })
                ->addColumn('created_at', function ($row) {
                    return Carbon::parse($row->created_at)->format('d M y, g:i A');
                })
                ->rawColumns(['action', 'created_at'])
                ->make(true);
        }

        return view('services.customer_review', compact('active_page'));
    }

    public function save_review(Request $request)
    {
        try {

            $rules = [
                'name' => 'required',
                'busines_name' => 'required|string|max:255',
                'position_name' => 'required|string|max:255',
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
            $reviewType = '';
            if ($page_slug == 'domestic-courier-services') {
                $reviewType = 'domestic';
            }
            elseif($page_slug == 'international-courier-services'){
                $reviewType = 'international';
            }
            elseif($page_slug == 'd2c-courier-services'){
                $reviewType = 'd2c';
            }
            elseif($page_slug == 'courier-franchise'){
                $reviewType = 'franchise';
            }
            $user = Auth::guard('admin')->user();
            if ($request->item_id) {
                // UPDATE
                $item = CustomerReview::find($request->item_id);

                if (!$item) {
                    return response()->json([
                        'status' => 'error',
                        'msg' => 'Data not found.',
                    ], 404);
                }

                $success_message = "Data updated successfully.";
            } else {
                // INSERT
                $item = new CustomerReview();
                $item->user_id = $user->id;
                $success_message = "Data added successfully.";
            }

            // Common fields
            $item->name = $request->name;
            $item->busines_name = $request->busines_name;
            $item->position_name = $request->position_name;
            $item->description = $request->description;
            $item->review_type = $reviewType;
            if ($request->hasFile('image')) {

                // Delete old image on update
                $old_image = '';
                if ($request->item_id) {
                    $old_image = $item->image;
                }
                $item->image = $this->__imageSave($request, 'image', 'customer', $old_image);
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

    public function edit_review(Request $request)
    {
        $id = $request->dataId;
        $reviewData = CustomerReview::find($id);
        return response()->json([
            'status' => 'success',
            'item_id' => $id,
            'name' => $reviewData->name,
            'busines_name' => $reviewData->busines_name,
            'position_name' => $reviewData->position_name,
            'description' => $reviewData->description,
            'image' => Storage::url($reviewData->image),
        ]);
    }

    public function delete_review(Request $request)
    {
        try {
            $dataId = $request->dataId;
            $customerData = CustomerReview::find($dataId);
            if (!$customerData) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Record not found'
                ]);
            }
            $customerData->delete();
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

    public function faq_list(Request $request)
    {
         $page_slug = request()->segment(2);
        $active_page = '';
        if($page_slug == 'domestic-courier-services'){
            $active_page = 'domestic_faq_list';
            $reviewType = 'domestic';
        }
        elseif($page_slug == 'international-courier-services'){
            $active_page = 'international_faq_list';
            $reviewType = 'international';
        }
        elseif($page_slug == 'd2c-courier-services'){
            $active_page = 'd2c_faq_list';
            $reviewType = 'd2c';
        }
        elseif($page_slug == 'courier-franchise'){
            $active_page = 'franchise_faq_list';
            $reviewType = 'franchise';
        }
        $page = Page::where('slug', $page_slug)->first();
        if ($request->ajax()) {
            $data = Faq::where('faq_type',$reviewType)->latest()->get();
            return DataTables::of($data)->addIndexColumn()
                ->addColumn('DT_RowId', function ($row) {
                    return $row->id;
                })
                ->addColumn('action', function ($row) {
                    $btn = '';
                    $btn .= '<a href="javascript:void(0)" data-id ="' . $row->id . '" class="btn btn-xs edit_item" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-edit"></i></a>';
                    $btn .= '<a href="javascript:void(0)" data-id ="' . $row->id . '" data-toggle="tooltip" data-placement="top" title="Delete" data-datatable = "faq-list" data-url = "' . route('delete_faq') . '" class="btn  btn-xs  delete_btn "  data-text = "data"><i class="fa fa-trash"></i></a>';
                    return $btn;
                })
                ->addColumn('created_at', function ($row) {
                    return Carbon::parse($row->created_at)->format('d M y, g:i A');
                })
                ->rawColumns(['action', 'created_at'])
                ->make(true);
        }

        return view('services.faq', compact('active_page'));
    }

    public function save_faq(Request $request)
    {
        try {

            $rules = [
                'question' => 'required',
                'answer' => 'required|string|max:255',
            ];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'serverside_error',
                    'msg' => 'Validation failed',
                    'errors' => $validator->errors(),
                ], 422);
            }
            $page_slug = request()->segment(2);
            $faqType = '';
            if ($page_slug == 'domestic-courier-services') {
                $faqType = 'domestic';
            }
            elseif($page_slug == 'international-courier-services'){
                $faqType = 'international';
            }
            elseif($page_slug == 'd2c-courier-services'){
                $faqType = 'd2c';
            }
            elseif($page_slug == 'courier-franchise'){
                $faqType = 'franchise';
            }
            $user = Auth::guard('admin')->user();
            if ($request->faq_id) {
                // UPDATE
                $item = Faq::find($request->faq_id);

                if (!$item) {
                    return response()->json([
                        'status' => 'error',
                        'msg' => 'Data not found.',
                    ], 404);
                }

                $success_message = "Data updated successfully.";
            } else {
                // INSERT
                $item = new Faq();
                $item->user_id = $user->id;
                $success_message = "Data added successfully.";
            }

            // Common fields
            $item->question = $request->question;
            $item->answer = $request->answer;
            $item->faq_type = $faqType;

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

    public function edit_faq(Request $request){
        $id = $request->dataId;
        $faqData = Faq::find($id);
        return response()->json([
            'status' => 'success',
            'faq_id' => $id,
            'question' => $faqData->question,
            'answer' => $faqData->answer,
        ]);
    }

    public function delete_faq(Request $request){
        try {
            $dataId = $request->dataId;
            $faqData = Faq::find($dataId);
            if (!$faqData) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Record not found'
                ]);
            }
            $faqData->delete();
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
