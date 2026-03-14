@extends('layout.master')
@section('content')
@section('title', __('MyAce | Web Banner'))
<div class="page-wrapper">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4>Banner List</h4>
                    <h6>Manage your Banner</h6>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i
                            data-feather="chevron-up" class="feather-chevron-up"></i></a>
                </li>
            </ul>
            <div class="page-btn">
                <a href="javascript:void(0)" class="btn btn-added add_banner"><i data-feather="plus-circle"
                        class="me-2"></i>Add
                    New Banner</a>
            </div>
        </div>
        <div class="card table-list-card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="banner-list" class="table  data-table">
                        <thead>
                            <tr>
                                <th>Sr.no</th>
                                <th>Title</th>
                                <th>image</th>
                                <th>Status</th>
                                <th>Created at</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal -->
<div class="modal fade" id="bannerModel" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static"  data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered custom-modal-two">
        <div class="modal-content">
            <div class="page-wrapper-new p-0">
                <div class="content">
                    <div class="modal-header border-0 custom-modal-header">
                        <div class="page-title">
                            <h4>Add Banner</h4>
                        </div>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body custom-modal-body new-employee-field">
                        <form name="add_banner" id="add_banner" enctype="multipart/form-data">
                            <input type="hidden" name="banner_id" id="banner_id">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Heading</label>
                                <input type="text" class="form-control" name="heading" id="heading">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Sub heading</label>
                                <input type="text" class="form-control" name="sub_heading" id="sub_heading">
                            </div>
                            <div class="mb-3">
                                <div class="row banner_img">
                                    <div class="col-lg-12 col-sm-12 col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Image</label>

                                            <!-- DYNAMIC FILE INPUT -->
                                            <input type="file" class="form-control img-input" data-type="banner_img"
                                                accept="image/*" name="banner_img" id="banner_img">
                                        </div>
                                    </div>

                                    <div class="col-lg-12 col-sm-12 col-12">
                                        <div class="mb-3">

                                            <!-- DYNAMIC CANVAS -->
                                            <canvas class="img-canvas" data-type="banner_img" width="200"
                                                height="150" style="border:1px solid #ccc;"></canvas>

                                            <!-- REMOVE BUTTON -->
                                            <div class="remove-image-wrapper" data-type="banner_img"
                                                style="display:none;">
                                                <button type="button" class="btn btn-danger btn-sm mt-2 remove-image"
                                                    data-type="banner_img">
                                                    Remove Image
                                                </button>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer-btn">
                                <div class="alert alert-success success_msg" role="alert"></div>
                                <div class="alert alert-danger error_msg" role="alert"></div>
                                <button type="button" class="btn btn-cancel me-2"
                                    data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-submit">Create Brand</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


{{-- @push('custom-script')
    <script>
        var table = $('#banner-list').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.banner') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'type',
                    name: 'type'
                },
                {
                    data: 'status',
                    name: 'status'
                },
                {
                    data: 'created_at',
                    name: 'created_at'
                }, {
                    data: 'action',
                    name: 'action',
                    orderable: false
                }
            ],
            drawCallback: function(settings, json) {
                $('[data-toggle=tooltip]').tooltip();
            }
        });

        // Image Preview
        window.previewImage = function(input, canvasId) {
            const file = input.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const canvas = document.getElementById(canvasId);
                    const ctx = canvas.getContext('2d');
                    const img = new Image();
                    img.onload = function() {
                        const canvasWidth = canvas.width = 200;
                        const canvasHeight = canvas.height = 150;
                        ctx.clearRect(0, 0, canvasWidth, canvasHeight);
                        const scale = Math.min(canvasWidth / img.width, canvasHeight / img.height);
                        const x = (canvasWidth - img.width * scale) / 2;
                        const y = (canvasHeight - img.height * scale) / 2;
                        ctx.drawImage(img, x, y, img.width * scale, img.height * scale);
                        canvas.style.display = 'inline-block';
                        $(`.remove-image-wrapper[data-type="${input.name}"]`).show();
                        $(`input[name="remove_${input.name}"]`).remove();
                        // Mark existing image for removal
                        @if (isset($bannerData))
                            if (input.name === 'banner_img' &&
                                '{{ $bannerData->banner_img ?? '' }}') {
                                $(`#${input.name}`).after(
                                    `<input type="hidden" name="remove_${input.name}" value="1">`
                                );
                            } else if (input.name === 'product_img' &&
                                '{{ $bannerData->product_img ?? '' }}') {
                                $(`#${input.name}`).after(
                                    `<input type="hidden" name="remove_${input.name}" value="1">`
                                );
                            } else if (input.name === 'product_ben_img' &&
                                '{{ $bannerData->product_ben_img ?? '' }}') {
                                $(`#${input.name}`).after(
                                    `<input type="hidden" name="remove_${input.name}" value="1">`
                                );
                            }
                        @endif
                    };
                    img.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        };

        // Remove image/video
        $(document).on('click', '.remove-image', function() {
            const type = $(this).data('type');
            if (type === 'banner_img') {
                resetBannerImage();
            } else if (type === 'video') {
                resetVideo();
            } else if (type === 'product_img') {
                $('#product_img').val('');
                clearCanvas('product_img_canv1');
                $('.remove-image-wrapper[data-type="product_img"]').hide();
                $('input[name="remove_product_img"]').remove();
                @if (isset($bannerData) && $bannerData->type == 'benefit' && $bannerData->product_img)
                    loadExistingImage('{{ asset('storage/' . $bannerData->product_img) }}',
                        'product_img_canv1');
                @endif
            } else if (type === 'product_ben_img') {
                $('#product_ben_img').val('');
                clearCanvas('product_ben_img_canv');
                $('.remove-image-wrapper[data-type="product_ben_img"]').hide();
                $('input[name="remove_product_ben_img"]').remove();
                @if (isset($bannerData) && $bannerData->type == 'benefit' && $bannerData->product_ben_img)
                    loadExistingImage('{{ asset('storage/' . $bannerData->product_ben_img) }}',
                        'product_ben_img_canv');
                @endif
            }
        });

        $(document).ready(function() {
            $(document).on('click', '.add_banner', function() {
                $('#bannerModel').modal('show')
            })
        });
        const STATUS_UPDATE_ROUTE = "{{ route('admin.banner.status') }}";
    </script>
@endpush --}}

@push('custom-script')
    <script>
        // Initialize DataTable
        var table = $('#banner-list').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.banner') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'heading',
                    name: 'heading'
                },
                {
                    data: 'image',
                    name: 'image'
                },
                {
                    data: 'status',
                    name: 'status'
                },
                {
                    data: 'created_at',
                    name: 'created_at'
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false
                }
            ],
            drawCallback: function() {
                $('[data-bs-toggle="tooltip"]').tooltip();
            }
        });
        // Open Add Banner Modal
        $(document).on('click', '.add_banner', function() {
            // Reset Form for fresh add
            $('#add_banner')[0].reset();
            $('#banner_id').val('');

            // Clear canvas on Add
            clearDynamicCanvas("banner_img");
            $('.remove-image-wrapper[data-type="banner_img"]').hide();
            $('#bannerModel').modal('show');
        });

        $(document).on('click', '.edit_banner', function() {
            var dataId = $(this).attr('data-id');

            $.ajax({
                url: "{{ route('admin.banner.edit') }}",
                type: 'POST',
                data: {
                    dataId
                },
                success: function(response) {
                    if (response.status == 'success') {

                        // Fill fields
                        $('#banner_id').val(response.banner_id);
                        $('#heading').val(response.heading);
                        $('#sub_heading').val(response.sub_heading);

                        // Show remove button
                        $('.remove-image-wrapper[data-type="banner_img"]').show();

                        // Load image into canvas
                        let canvas = document.querySelector('.img-canvas[data-type="banner_img"]');
                        let ctx = canvas.getContext('2d');

                        let img = new Image();
                        img.crossOrigin = "anonymous";
                        img.src = response.image;

                        img.onload = function() {
                            canvas.width = 200;
                            canvas.height = 150;
                            ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                        };

                        $('#bannerModel').modal('show');
                    }
                }
            });
        });

        $("form[name='add_banner']").validate({
            rules: {
                heading: {
                    required: true
                },
                sub_heading: {
                    required: true
                },
                banner_img: {
                    required: function() {
                        return $('#banner_id').val() == ""; // required only on Add
                    }
                },
            },
            messages: {
                heading: {
                    required: 'Enter heading'
                },
                sub_heading: {
                    required: 'Enter sub heading'
                },
                banner_img: {
                    required: 'Select image'
                },
            },
            submitHandler: function(form) {
                let formData = new FormData(form);
                $.ajax({
                    url: "{{ route('admin.banner.insert') }}",
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        if (response.status == 'success') {
                            $("form[name='add_banner']").find('.serverside_error').remove();
                            $('.success_msg').html(response.msg);
                            $('.success_msg').fadeIn();
                            setTimeout(function() {
                                $('.success_msg').fadeOut();
                            }, 3000);
                            $('#banner-list').DataTable().ajax.reload();
                            if ($('#banner_id').val() != '') {
                                setTimeout(function() {
                                    $('#bannerModel').modal('hide')
                                    $('#add_banner')[0].reset();
                                }, 2000);
                            } else {
                                $('#add_banner')[0].reset();
                            }
                            clearDynamicCanvas("banner_img");
                        } else {
                            $("form[name='add_banner']").find(
                                '.serverside_error').remove();
                            $('.error_msg').html(response.msg);
                            $('.error_msg').fadeIn();
                            setTimeout(function() {
                                $('.error_msg').fadeOut();
                            }, 3000);
                        }
                    },
                    error: function(xhr, status, error) {
                        handleServerError('add_banner', xhr.responseJSON.errors);
                    }
                });
            }
        });

        // Status Update Route
        const STATUS_UPDATE_ROUTE = "{{ route('admin.banner.status') }}";
    </script>
@endpush

@endsection
