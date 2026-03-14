<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Section;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class SectionController extends Controller
{
    public function index(Request $request)
    {
        $page_slug = request()->segment(2);
        $page = Page::where('slug', $page_slug)->first();
        $active_page = '';
        if($page_slug == 'home'){
            $active_page = 'home_section';
        }elseif($page_slug == 'domestic-courier-services'){
            $active_page = 'domestic_section';
        }
        elseif($page_slug == 'international-courier-services'){
            $active_page = 'international_section';
        }
        elseif($page_slug == 'd2c-courier-services'){
            $active_page = 'd2c_section';
        }
        elseif($page_slug == 'courier-franchise'){
            $active_page = 'franchise_section';
        }
        if ($request->ajax()) {
            $data = Section::where('page_id',$page->id)->latest()->get();
            return DataTables::of($data)->addIndexColumn()
                ->addColumn('DT_RowId', function ($row) {
                    return $row->id;
                })
                ->addColumn('action', function ($row) {
                    $btn = '';
                    $btn .= '<a href="javascript:void(0)" data-id ="' . $row->id . '" class="btn btn-xs edit_section" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-edit"></i></a>';
                    // $btn .= '<a href="' . route('admin.section.edit', $row->id) . '" class="btn btn-xs" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-edit"></i></a>';
                    $btn .= '<a href="javascript:void(0)" data-id ="' . $row->id . '" data-toggle="tooltip" data-placement="top" title="Delete" data-datatable = "section-list" data-url = "' . route('home.section.delete') . '" class="btn  btn-xs  delete_btn "  data-text = "section"><i class="fa fa-trash"></i></a>';
                    return $btn;
                })
                ->addColumn('created_at', function ($row) {
                    return Carbon::parse($row->created_at)->format('d M y, g:i A');
                    // return $this->convertToSouthAfricaTime($row->created_at);
                })
                ->rawColumns(['action', 'created_at'])
                ->make(true);
        }
        return view('section.index', compact('active_page'));
    }

    // public function save_section(Request $request)
    // {
    //     try {
    //         $slug = Str::slug($request->section_name);
    //         $sectionId = $request->section_id ?? null;
    //         $rules = [
    //             'section_name' => 'required|string|max:255',
    //             'section_title' => 'required|string|max:255',
    //             'description' => 'required|string|max:255',
    //             'slug' => 'unique:page_sections,slug,' . $sectionId,
    //         ];
    //         $messages = [
    //             'slug.unique' => 'Section name already exists, please use a different name.',
    //         ];

    //         // Validate (slug injected manually)
    //         $validator = Validator::make(
    //             array_merge($request->all(), ['slug' => $slug]),
    //             $rules,
    //             $messages
    //         );
    //         if ($validator->fails()) {
    //             return response()->json([
    //                 'status' => 'serverside_error',
    //                 'msg' => 'Validation failed',
    //                 'errors' => $validator->errors(),
    //             ], 422);
    //         }
    //         $page_slug = request()->segment(2);
    //         $page = Page::where('slug', $page_slug)->first();
    //         $user = Auth::guard('admin')->user();
    //         if ($request->section_id) {
    //             // UPDATE
    //             $section = Section::find($request->section_id);

    //             if (!$section) {
    //                 return response()->json([
    //                     'status' => 'error',
    //                     'msg' => 'section not found.',
    //                 ], 404);
    //             }

    //             $success_message = "section updated successfully.";
    //         } else {
    //             // INSERT
    //             $section = new section();
    //             $section->user_id = $user->id;
    //             $section->slug = $slug;
    //             $success_message = "section added successfully.";
    //         }

    //         // Common fields
    //         $section->page_id = $page->id;
    //         $section->section_key = $request->section_name;
    //         $section->title = $request->section_title;
    //         $section->description = $request->description;

    //         $section->save();

    //         return response()->json([
    //             'status' => 'success',
    //             'msg' => $success_message,
    //         ]);
    //     } catch (\Illuminate\Database\QueryException $e) {
    //         return response()->json([
    //             'status' => 'error',
    //             'msg' => 'Database error: ' . $e->getMessage(),
    //         ], 500);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'status' => 'error',
    //             'msg' => 'Something went wrong: ' . $e->getMessage(),
    //         ], 500);
    //     }
    // }

    public function save_section(Request $request)
    {
        try {
            $slug = Str::slug($request->section_name);
            $sectionId = $request->section_id ?? null;
            $rules = [
                'section_name'   => 'required|string|max:255',
                'section_title'  => 'required|string|max:255',
                'description'    => 'required|string|max:255',
                'slug' => 'unique:page_sections,slug,' . $sectionId,
            ];
            $messages = [
                'slug.unique'       => 'Section name already exists, please use a different name.',
            ];
            $validator = Validator::make(
                array_merge($request->all(), ['slug' => $slug]),
                $rules,
                $messages
            );

            if ($validator->fails()) {
                if ($validator->errors()->has('slug')) {
                    $validator->errors()->add('section_name', $validator->errors()->first('slug'));
                }

                return response()->json([
                    'status' => 'serverside_error',
                    'msg'    => 'Validation failed',
                    'errors' => $validator->errors(),
                ], 422);
            }
            $page_slug = request()->segment(2);
            $page = Page::where('slug', $page_slug)->first();
            $user = Auth::guard('admin')->user();

            if ($request->section_id) {
                $section = Section::find($request->section_id);

                if (!$section) {
                    return response()->json([
                        'status' => 'error',
                        'msg'    => 'Section not found.',
                    ], 404);
                }
                $successMsg = "Section updated successfully.";
            } else {
                $section = new Section();
                $section->user_id = $user->id;

                // INSERT slug
                $section->slug = $slug;

                $successMsg = "Section added successfully.";
            }

            // Common fields
            $section->page_id = $page->id;
            $section->section_key = $request->section_name;
            $section->title = $request->section_title;
            $section->description = $request->description;

            $section->save();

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


    public function delete_section(Request $request)
    {
        try {
            $dataId = $request->dataId;
            $section = Section::find($dataId);
            if (!$section) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Record not found'
                ]);
            }
            $section->delete();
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

    public function edit_section(Request $request)
    {
        $id = $request->dataId;
        $sectionData = Section::find($id);
        return response()->json([
            'status' => 'success',
            'section_name' => $sectionData->section_key,
            'section_title' => $sectionData->title,
            'description' => $sectionData->description,
            'section_id' => $id
        ]);
    }

}
