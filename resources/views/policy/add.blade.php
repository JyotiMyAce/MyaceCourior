@extends('layout.master')
@section('content')
@section('title', __('MyAce | add new team '))
<div class="page-wrapper">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4>{{ !empty($policyData) ? 'Update policy' : 'Add policy' }}</h4>

                    {{-- <h6>update our story</h6> --}}
                </div>
            </div>
            <div class="page-btn">
                <a href="{{ route('policy.list') }}" class="btn btn-added me-2"><i data-feather="chevron-left"
                        class="me-2"></i>Policy list</a>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i
                            data-feather="chevron-up" class="feather-chevron-up"></i></a>
                </li>
            </ul>
        </div>
        <!-- /add -->
        <form name="add-policy" id="add-policy" enctype="multipart/form-data">
            <div class="card">
                <div class="card-body add-product pb-0">
                    <div class="accordion-card-one accordion" id="accordionExample">
                        <div class="accordion-item">
                            <div class="accordion-header" id="headingOne">
                                <div class="accordion-button" data-bs-toggle="collapse" data-bs-target="#collapseOne"
                                    aria-controls="collapseOne">
                                    <div class="addproduct-icon">
                                        <h5>
                                            <i data-feather="info"
                                                class="add-info"></i><span>{{ !empty($policyData) ? 'Update' : 'Add' }}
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
                                        <input type="hidden" name="id" id="id"
                                            value="{{ old('id', $policyData->id ?? '') }}" />
                                        <div class="col-lg-12 col-sm-12 col-12">
                                            <div class="mb-3 add-product">
                                                <label class="form-label"> Policy Name <span class="text-center">
                                                        *</span></label>
                                                <input type="text" class="form-control" name="name" id="name"
                                                    value="{{ old('name', $policyData->name ?? '') }}" />
                                            </div>
                                        </div>
                                        <div class="col-lg-12 col-sm-12 col-12">
                                            <div class="mb-3 add-product">
                                                <label class="form-label">Slug <span class="text-center">
                                                        *</span></label>
                                                <input type="text" class="form-control" name="slug" id="slug"
                                                    value="{{ old('slug', $policyData->slug ?? '') }}" />
                                            </div>
                                        </div>
                                        <div class="col-lg-12 col-sm-12 col-12">
                                            <div class="mb-3 add-product">
                                                <label class="form-label">Sub heading <span class="text-center">
                                                        *</span></label>
                                                <input type="text" class="form-control" name="sub_heading"
                                                    id="sub_heading"
                                                    value="{{ old('sub_heading', $policyData->sub_heading ?? '') }}" />
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Editor -->
                                    <div class="col-lg-12">
                                        <div class="input-blocks summer-description-box transfer mb-3">
                                            <label>Description <span class="text-center"> *</span></label>
                                            {{-- <textarea class="form-control h-100" rows="5"></textarea> --}}
                                            <textarea class="form-control h-700" id="description" name="description">{!! old('description', $policyData->description ?? '') !!}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="row image">
                                            <div class="col-lg-6 col-sm-6 col-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Image</label>

                                                    <!-- DYNAMIC FILE INPUT -->
                                                    <input type="file" class="form-control img-input"
                                                        data-type="image" accept="image/*" name="policy_image"
                                                        id="policy_image">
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
                    <div class="col-lg-12">
                        <div class="alert alert-success success_msg" role="alert"></div>
                        <div class="alert alert-danger error_msg" role="alert"></div>
                        <div class="btn-addproduct mb-4">
                            <button type="submit" class="btn btn-submit">
                                {{ !empty($policyData) ? 'Update' : 'Save' }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <!-- /add -->
    </div>
</div>
<!-- Modal -->
@push('custom-script')
    <script>
        $(document).ready(function() {
            $('#name').on('keyup', function() {
                if ($('#id').val() == '') {
                    $('#slug').prop('disabled', true);
                    $('#name').on('keyup', function() {
                        let name = $(this).val();
                        let slug = name.toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9\-]/g,
                            '');
                        $('#slug').val(slug);
                    });
                };
            });
        });
        document.addEventListener("DOMContentLoaded", function() {

            // INIT CKEDITOR
            initCkEditor('description');

            // IMAGE CANVAS SETUP
            const canvas = document.querySelector('.img-canvas[data-type="image"]');
            const ctx = canvas.getContext('2d');
            const imageUrl = "{{ $policyData->image ?? '' }}";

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

            function syncCkeditor() {
                if (editors.description) {
                    $('#description').val(editors.description.getData().trim());
                }
            }


            // FORM VALIDATION (UPDATE MODE)
            $("form[name='add-policy']").validate({
                rules: {
                    name: {
                        required: true
                    },
                    Slug: {
                        required: true
                    },
                    sub_heading: {
                        required: true
                    },
                    description: {
                        required: false
                    },
                    policy_image: {
                        required: function() {
                            return $('#id').val() == "";
                        }
                    },

                },
                messages: {
                    name: {
                        required: 'Enter policy name'
                    },
                    slug: {
                        required: 'Enter Slug'
                    },
                    sub_heading: {
                        required: 'Enter sub heading'
                    },
                    description: {
                        required: 'Enter description'
                    },
                    policy_image: {
                        required: 'Select background image'
                    }
                },

                submitHandler: function(form) {
                    $('#slug').prop('disabled', false);
                    // Ensure CKEditor data is added
                    if (window.editors && window.edi) {
                        $('textarea[name="description"]').val(
                            window.edi.getData()
                        );
                    }

                    let formData = new FormData(form);

                    $.ajax({
                        url: "{{ route('policy.save') }}",
                        type: "POST",
                        data: formData,
                        contentType: false,
                        processData: false,

                        success: function(response) {
                            $('.error_msg').hide();

                            if (response.status === 'success') {
                                $('.success_msg').html(response.msg).fadeIn();
                                setTimeout(() => $('.success_msg').fadeOut(), 3000);
                                if (response.store_type == 'add_new') {
                                    $('#add-policy')[0].reset();
                                    clearDynamicCanvas("image");
                                }
                            } else {
                                $('.error_msg').html(response.msg).fadeIn();
                            }
                        },

                        error: function(xhr) {
                            $('.success_msg').hide();
                            handleServerError('add-policy', xhr.responseJSON?.errors);
                        }
                    });
                }
            });

        });
    </script>
@endpush

@endsection
