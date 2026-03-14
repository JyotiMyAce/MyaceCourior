@extends('layout.master')
@section('content')
@section('title', __('MyAce | Web page'))
<div class="page-wrapper">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4>Unique selling point's</h4>
                    <h6>Manage your USPs data</h6>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i
                            data-feather="chevron-up" class="feather-chevron-up"></i></a>
                </li>
            </ul>
            <div class="page-btn">
                <a href="javascript:void(0)" class="btn btn-added add_item"><i data-feather="plus-circle"
                        class="me-2"></i>Add New</a>
            </div>
        </div>
        <div class="card table-list-card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="usps-data-list" class="table  data-table">
                        <thead>
                            <tr>
                                <th>Sr.no</th>
                                <th>Heading</th>
                                <th>Sub heading</th>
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
<div class="modal fade" id="itemModel" tabindex="-1" role="dialog" aria-hidden="true" data-bs-backdrop="static"
    data-bs-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered custom-modal-two">
        <div class="modal-content">
            <div class="page-wrapper-new p-0">
                <div class="content">
                    <div class="modal-header border-0 custom-modal-header">
                        <div class="page-title">
                            <h4>Unique selling point's</h4>
                        </div>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body custom-modal-body new-employee-field">
                        <form name="add_item" id="add_item">
                            <input type="hidden" name="item_id" id="item_id">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Heading <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="heading" id="heading">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Sub heading <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="sub_heading" id="sub_heading">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Decription <span class="text-danger">*</span></label>
                                <textarea name="description" class="form-control" id="description" rows="4" cols="50"></textarea>
                            </div>
                            <div class="mb-3">
                                <div class="row image">
                                    <div class="col-lg-6 col-sm-12 col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Image <span class="text-danger">*</span></label>

                                            <!-- DYNAMIC FILE INPUT -->
                                            <input type="file" class="form-control img-input" data-type="image"
                                                accept="image/*" name="image" id="image">
                                        </div>
                                    </div>

                                    <div class="col-lg-6 col-sm-12 col-12">
                                        <div class="mb-3">

                                            <!-- DYNAMIC CANVAS -->
                                            <canvas class="img-canvas" data-type="image" width="200" height="150"
                                                style="border:1px solid #ccc;"></canvas>

                                            <!-- REMOVE BUTTON -->
                                            <div class="remove-image-wrapper" data-type="image" style="display:none;">
                                                <button type="button" class="btn btn-danger btn-sm mt-2 remove-image"
                                                    data-type="image">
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
        var segments = window.location.pathname.split('/').filter(Boolean);
        var page_slug = segments[1];
        var url = '';
        var save_url = '';
        if (page_slug == 'domestic-courier-services') {
            url = "{{ route('domestic.usps_list') }}";
            save_url = "{{ route('domestic.save_usps') }}";
        }
        else if(page_slug == 'international-courier-services'){
            url = "{{ route('international.usps_list') }}";
            save_url = "{{ route('international.save_usps') }}";
        }
        else if(page_slug == 'd2c-courier-services'){
            url = "{{ route('d2c.usps_list') }}";
            save_url = "{{ route('d2c.save_usps') }}";
        }
        else if(page_slug == 'b2b-courier-services'){
            url = "{{ route('b2b.usps_list') }}";
            save_url = "{{ route('b2b.save_usps') }}";
        }
        // Initialize DataTable
        var table = $('#usps-data-list').DataTable({
            processing: true,
            serverSide: true,
            ajax: url,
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
                    data: 'sub_heading',
                    name: 'sub_heading'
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
        $(document).on('click', '.add_item', function() {
            // Reset Form for fresh add
            $('#add_item')[0].reset();
            clearDynamicCanvas("image");
            $('.remove-image-wrapper[data-type="image"]').hide();
            $('#itemModel').modal('show');
        });

        $(document).on('click', '.edit_item', function() {
            var dataId = $(this).attr('data-id');

            $.ajax({
                url: "{{ route('edit_usps') }}",
                type: 'POST',
                data: {
                    dataId
                },
                success: function(response) {
                    if (response.status == 'success') {
                        // Fill fields
                        $('#item_id').val(response.item_id);
                        $('#heading').val(response.heading);
                        $('#sub_heading').val(response.sub_heading);
                        $('#description').val(response.description);
                        // Show remove button
                        $('.remove-image-wrapper[data-type="image"]').show();

                        // Load image into canvas
                        let canvas = document.querySelector('.img-canvas[data-type="image"]');
                        let ctx = canvas.getContext('2d');

                        let img = new Image();
                        img.crossOrigin = "anonymous";
                        img.src = response.image;

                        img.onload = function() {
                            canvas.width = 200;
                            canvas.height = 150;
                            ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                        };

                        $('#itemModel').modal('show');
                    }
                }
            });
        });
        $("form[name='add_item']").validate({
            rules: {
                heading: {
                    required: true
                },
                sub_heading: {
                    required: true
                },
                description: {
                    required: true
                },
                image: {
                    required: function() {
                        return $('#item_id').val() == ""; // required only on Add
                    }
                },
            },
            messages: {
                heading: {
                    required: 'Enter Heading'
                },
                sub_heading: {
                    required: 'Enter Sub heading'
                },
                description: {
                    required: 'Enter description'
                },
                image: {
                    required: 'Select image'
                },
            },
            submitHandler: function(form) {
                let formData = new FormData(form);
                $.ajax({
                    url: save_url,
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        if (response.status == 'success') {
                            $("form[name='add_item']").find('.serverside_error').remove();
                            $('.success_msg').html(response.msg);
                            $('.success_msg').fadeIn();
                            setTimeout(function() {
                                $('.success_msg').fadeOut();
                            }, 3000);
                            $('#usps-data-list').DataTable().ajax.reload();
                            if ($('#item_id').val() != '') {
                                setTimeout(function() {
                                    $('#itemModel').modal('hide')
                                    $('#add_item')[0].reset();
                                }, 2000);
                            } else {
                                $('#add_item')[0].reset();
                            }
                            clearDynamicCanvas("image");
                        } else {
                            $("form[name='add_item']").find(
                                '.serverside_error').remove();
                            $('.error_msg').html(response.msg);
                            $('.error_msg').fadeIn();
                            setTimeout(function() {
                                $('.error_msg').fadeOut();
                            }, 3000);
                        }
                    },
                    error: function(xhr, status, error) {
                        handleServerError('add_item', xhr.responseJSON.errors);
                    }
                });
            }
        });

        // // Status Update Route
        // const STATUS_UPDATE_ROUTE = "{{ route('page_status') }}";
    </script>
@endpush

@endsection
