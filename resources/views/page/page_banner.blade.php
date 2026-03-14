@extends('layout.master')
@section('content')
@section('title', __('MyAce | Web page'))
<div class="page-wrapper">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4>Page banner List</h4>
                    <h6>Manage your page banner</h6>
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
                        class="me-2"></i>Add New banner</a>
            </div>
        </div>
        <div class="card table-list-card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="page-banner-list" class="table  data-table">
                        <thead>
                            <tr>
                                <th>Sr.no</th>
                                <th>Name</th>
                                <th>Heading</th>
                                <th>Image</th>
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
<div class="modal fade" id="pagebannerModel" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static"
    data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered custom-modal-two">
        <div class="modal-content">
            <div class="page-wrapper-new p-0">
                <div class="content">
                    <div class="modal-header border-0 custom-modal-header">
                        <div class="page-title">
                            <h4>Add Page banner</h4>
                        </div>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body custom-modal-body new-employee-field">
                        <form name="add_banner" id="add_banner">
                            <input type="hidden" name="page_banner_id" id="page_banner_id">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Parent Page</label>
                                <select class="form-control" name="page">
                                    <option value="">Select page </option>
                                    @foreach ($parentPage as $page)
                                        <option value="{{ $page->id }}">{{ $page->name }}</option>
                                    @endforeach
                                </select>
                            </div>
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
                                <button type="submit" class="btn btn-submit">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@push('custom-script')
    <script>
        $(document).ready(function() {
            $('#name').on('keyup', function() {
                if ($('#page_banner_id').val() == '') {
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
        // Initialize DataTable
        var table = $('#page-banner-list').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('page_banner') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'page_name',
                    name: 'page_name'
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
        // Open Add page Modal
        $(document).on('click', '.add_banner', function() {
            // Reset Form for fresh add
            $('#add_banner')[0].reset();
            $('#page_banner_id').val('');
            clearDynamicCanvas("banner_img");
            $('.remove-image-wrapper[data-type="banner_img"]').hide();
            $('#pagebannerModel').modal('show');
        });

        $(document).on('click', '.edit_banner', function() {
            var dataId = $(this).attr('data-id');

            $.ajax({
                url: "{{ route('edit_page_banner') }}",
                type: 'POST',
                data: {
                    dataId
                },
                success: function(response) {
                    if (response.status == 'success') {

                        // Fill fields

                        $('#page_banner_id').val(response.banner_id);
                         $("select[name='page']").val(response.page_id);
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

                        $('#pagebannerModel').modal('show');
                    }
                }
            });
        });

        $("form[name='add_banner']").validate({
            rules: {
                page: {
                    required: true
                },
                heading: {
                    required: true
                },
                sub_heading: {
                    required: true
                },
                banner_img: {
                    required: function() {
                        return $('#page_banner_id').val() == ""; // required only on Add
                    }
                },
            },
            messages: {
                page: {
                    required: 'Select page'
                },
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
                    url: "{{ route('insert_page_banner') }}",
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
                            $('#page-banner-list').DataTable().ajax.reload();
                            if ($('#page_banner_id').val() != '') {
                                setTimeout(function() {
                                    $('#add_banner')[0].reset();
                                    $('#pagebannerModel').modal('hide')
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
        // // Status Update Route
        // const STATUS_UPDATE_ROUTE = "{{ route('page_status') }}";
    </script>
@endpush

@endsection
