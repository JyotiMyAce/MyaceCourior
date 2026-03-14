<?php

namespace App\Http\Controllers\api;

use App\Helpers\ResponseBuilder;
use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\CommonsectionData;
use App\Models\Ourstory;
use App\Models\Page;
use App\Models\PagebannerModel;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ApiController extends Controller
{
    public function page_menu(Request $request)
    {
        $pages = Page::select('id', 'name', 'slug', 'parent_id', 'page_type')
            ->orderBy('created_at', 'ASC')
            ->get();
        $menu = $pages->whereNull('parent_id')->values()->map(function ($parent) use ($pages) {
            $parent->subpage = $pages->where('parent_id', $parent->id)->values();
            return $parent;
        });

        return ResponseBuilder::success($menu, $this->successStatus);
    }

    public function slider_banner(Request $request)
    {
        $banners = Banner::select('heading', 'sub_heading', 'banner_img')->where('status', 1)
            ->orderBy('created_at', 'ASC')
            ->get()
            ->map(function ($banner) {
                $banner->image = $banner->banner_img
                    ? Storage::url($banner->banner_img)
                    : null;

                unset($banner->banner_img);
                return $banner;
            });

        return ResponseBuilder::success($banners, $this->successStatus);
    }

    public function page_section(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'page_id' => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->first();
            return ResponseBuilder::error($errors, $this->validationStatus);
        }
        $page_id = $request->page_id;
        // $page = Page::where('slug', $page_slug)->first();
        $section = Section::select('id', 'slug', 'section_key', 'title', 'description')->where('page_id', $page_id)->orderBy('order', 'ASC')->get();
        return ResponseBuilder::success($section, $this->successStatus);
    }

    public function section_item(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'page_id' => 'required',
            'section_id' => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->first();
            return ResponseBuilder::error($errors, $this->validationStatus);
        }

        $page_id = $request->page_id;
        $section_id = $request->section_id;

        $itemData = CommonsectionData::select('title', 'image', 'description')->where('page_id', $page_id)->where('section_id', $section_id)->get()->map(function ($item) {
            $item->item_image = $item->image
                ? Storage::url($item->image)
                : null;

            unset($item->image);
            return $item;
        });
        return ResponseBuilder::success($itemData, $this->successStatus);
    }

    public function page_banner(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'page_id' => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->first();
            return ResponseBuilder::error($errors, $this->validationStatus);
        }

        $banner = PagebannerModel::select('heading', 'sub_heading', 'banner_img')
            ->where('page_id', $request->page_id)
            ->orderBy('created_at', 'ASC')
            ->first();

        if (!$banner) {
            return ResponseBuilder::success(null, $this->successStatus);
        }

        // Image URL add karo
        $banner->image = $banner->banner_img
            ? Storage::url($banner->banner_img)
            : null;

        unset($banner->banner_img);

        return ResponseBuilder::success($banner, $this->successStatus);
    }

    public function our_story(Request $request)
    {
        $ourStory = Ourstory::select('title', 'sub_title', 'description','image')->first();
        $ourStory->image = Storage::url($ourStory->image);
        return ResponseBuilder::success($ourStory, $this->successStatus);
    }
}
