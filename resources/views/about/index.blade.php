@extends('layout.master')
@section('content')
@section('title', __('MyAce | Web page'))
<div class="page-wrapper">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4>About page</h4>
                    <h6>update our story</h6>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i
                            data-feather="chevron-up" class="feather-chevron-up"></i></a>
                </li>
            </ul>
        </div>
        <!-- /add -->
        <form name="our-story" id="our-story" enctype="multipart/form-data">
            <div class="card">
                <div class="card-body add-product pb-0">
                    <div class="accordion-card-one accordion" id="accordionExample">
                        <div class="accordion-item">
                            <div class="accordion-header" id="headingOne">
                                <div class="accordion-button" data-bs-toggle="collapse" data-bs-target="#collapseOne"
                                    aria-controls="collapseOne">
                                    <div class="addproduct-icon">
                                        <h5>
                                            <i data-feather="info" class="add-info"></i><span>Our Story
                                                Information</span>
                                        </h5>
                                        <a href="javascript:void(0);"><i data-feather="chevron-down"
                                                class="chevron-down-add"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <div class="row">
                                        <div class="col-lg-12 col-sm-12 col-12">
                                            <div class="mb-3 add-product">
                                                <label class="form-label">Title <span class="text-center">
                                                        *</span></label>
                                                <input type="text" class="form-control" name="title" id="title"
                                                    value="{{ $ourStory->title }}" />
                                            </div>
                                        </div>
                                        <div class="col-lg-12 col-sm-12 col-12">
                                            <div class="mb-3 add-product">
                                                <label class="form-label">Sub Title <span class="text-center">
                                                        *</span></label>
                                                <input type="text" class="form-control" name="sub_title"
                                                    id="sub_title" value="{{ $ourStory->sub_title }}" />
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Editor -->
                                    <div class="col-lg-12">
                                        <div class="input-blocks summer-description-box transfer mb-3">
                                            <label>Description <span class="text-center"> *</span></label>
                                            {{-- <textarea class="form-control h-100" rows="5"></textarea> --}}
                                            <textarea class="form-control h-700" id="story_description" name="description">{!! old('description', $ourStory->description ?? '') !!}</textarea>

                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="row image">
                                            <div class="col-lg-6 col-sm-6 col-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Image</label>

                                                    <!-- DYNAMIC FILE INPUT -->
                                                    <input type="file" class="form-control img-input"
                                                        data-type="image" accept="image/*" name="image"
                                                        id="image">
                                                </div>
                                            </div>

                                            <div class="col-lg-6 col-sm-6 col-6">
                                                <div class="mb-3">

                                                    <!-- DYNAMIC CANVAS -->
                                                    <canvas class="img-canvas" data-type="image" width="200"
                                                        height="150" style="border:1px solid #ccc;"></canvas>

                                                    <!-- REMOVE BUTTON -->
                                                    <div class="remove-image-wrapper" data-type="image"
                                                        style="display:none;">
                                                        <button type="button"
                                                            class="btn btn-danger btn-sm mt-2 remove-image"
                                                            data-type="image">
                                                            Remove Image
                                                        </button>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- /Editor -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="alert alert-success success_msg" role="alert"></div>
                <div class="alert alert-danger error_msg" role="alert"></div>
                <div class="btn-addproduct mb-4">
                    <button type="submit" class="btn btn-submit">
                        update
                    </button>
                </div>
            </div>
        </form>
        <!-- /add -->
    </div>
</div>
<!-- Modal -->
@push('custom-script')
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            // INIT CKEDITOR
            initCkEditor('story_description');

            // IMAGE CANVAS SETUP
            const canvas = document.querySelector('.img-canvas[data-type="image"]');
            const ctx = canvas.getContext('2d');
            const imageUrl = "{{ $ourStory->image ?? '' }}";

            if (imageUrl) {
                let img = new Image();
                img.src = imageUrl;

                img.onload = function() {
                    canvas.width = 200;
                    canvas.height = 150;
                    ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                    $('.remove-image-wrapper[data-type="image"]').show();
                };
            } else {
                clearDynamicCanvas("image");
                $('.remove-image-wrapper[data-type="image"]').hide();
            }

            // FORM VALIDATION (UPDATE MODE)
            $("form[name='our-story']").validate({
                rules: {
                    title: {
                        required: true
                    },
                    sub_title: {
                        required: true
                    },
                    image: {
                        required: false
                    } // ✅ optional on update
                },
                messages: {
                    title: {
                        required: 'Enter title'
                    },
                    sub_title: {
                        required: 'Enter sub title'
                    }
                },

                submitHandler: function(form) {

                    // Ensure CKEditor data is added
                    if (window.editors && window.editors.story_description) {
                        $('textarea[name="description"]').val(
                            window.editors.story_description.getData()
                        );
                    }

                    let formData = new FormData(form);

                    $.ajax({
                        url: "{{ route('save_story') }}", // ✅ correct route
                        type: "POST",
                        data: formData,
                        contentType: false,
                        processData: false,

                        success: function(response) {
                            $('.error_msg').hide();

                            if (response.status === 'success') {
                                $('.success_msg').html(response.msg).fadeIn();
                                setTimeout(() => $('.success_msg').fadeOut(), 3000);
                            } else {
                                $('.error_msg').html(response.msg).fadeIn();
                            }
                        },

                        error: function(xhr) {
                            $('.success_msg').hide();
                            handleServerError('our-story', xhr.responseJSON?.errors);
                        }
                    });
                }
            });
        });

        // Status Update Route
        // const STATUS_UPDATE_ROUTE = "{{ route('admin.banner.status') }}";
    </script>
@endpush

@endsection
