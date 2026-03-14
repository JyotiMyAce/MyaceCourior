@extends('layout.master')
@section('content')
@section('title', __('MyAce | Web Banner'))
<div class="page-wrapper">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4>Vision, Mission, Value List</h4>
                    <h6>Manage all</h6>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i
                            data-feather="chevron-up" class="feather-chevron-up"></i></a>
                </li>
            </ul>
            @if($totalData != 3)
                <div class="page-btn">
                    <a href="javascript:void(0)" class="btn btn-added add_vmo"><i data-feather="plus-circle"
                            class="me-2"></i>Add
                        New</a>
                </div>
            @endif
        </div>
        <div class="card table-list-card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="vmo-list" class="table  data-table">
                        <thead>
                            <tr>
                                <th>Sr.no</th>
                                <th>Title</th>
                                <th>Icon</th>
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
<div class="modal fade" id="vmoModel" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static"  data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered custom-modal-two">
        <div class="modal-content">
            <div class="page-wrapper-new p-0">
                <div class="content">
                    <div class="modal-header border-0 custom-modal-header">
                        <div class="page-title">
                            <h4>Add New</h4>
                        </div>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body custom-modal-body new-employee-field">
                        <form name="add_vmo" id="add_vmo" enctype="multipart/form-data">
                            <input type="hidden" name="vmo_id" id="vmo_id">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="title" id="title">
                            </div>
                            <div class="mb-3">
                                <div class="row image">
                                    <div class="col-lg-12 col-sm-12 col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Image <span class="text-danger">*</span></label>

                                            <!-- DYNAMIC FILE INPUT -->
                                            <input type="file" class="form-control img-input" data-type="image"
                                                accept="image/*" name="image" id="image">
                                        </div>
                                    </div>

                                    <div class="col-lg-12 col-sm-12 col-12">
                                        <div class="mb-3">

                                            <!-- DYNAMIC CANVAS -->
                                            <canvas class="img-canvas" data-type="image" width="200"
                                                height="150" style="border:1px solid #ccc;"></canvas>

                                            <!-- REMOVE BUTTON -->
                                            <div class="remove-image-wrapper" data-type="image"
                                                style="display:none;">
                                                <button type="button" class="btn btn-danger btn-sm mt-2 remove-image"
                                                    data-type="image">
                                                    Remove Image
                                                </button>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="description" id="description"></textarea>
                            </div>
                            <div class="modal-footer-btn">
                                <div class="alert alert-success success_msg" role="alert"></div>
                                <div class="alert alert-danger error_msg" role="alert"></div>
                                <button type="button" class="btn btn-cancel me-2"
                                    data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-submit">Save</button>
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
        // Initialize DataTable
        var table = $('#vmo-list').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('about.vision_mission_value') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'title',
                    name: 'title'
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
        // Open Add Banner Modal
        $(document).on('click', '.add_vmo', function() {
            // Reset Form for fresh add
            $('#add_vmo')[0].reset();
            $('#vmo_id').val('');

            // Clear canvas on Add
            clearDynamicCanvas("image");
            $('.remove-image-wrapper[data-type="image"]').hide();
            $('#vmoModel').modal('show');
        });

        $(document).on('click', '.edit_banner', function() {
            var dataId = $(this).attr('data-id');

            $.ajax({
                url: "{{ route('about.edit_vision_mission_value') }}",
                type: 'POST',
                data: {
                    dataId
                },
                success: function(response) {
                    if (response.status == 'success') {

                        // Fill fields
                        $('#vmo_id').val(response.vmo_id);
                        $('#title').val(response.title);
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

                        $('#vmoModel').modal('show');
                    }
                }
            });
        });

        $("form[name='add_vmo']").validate({
            rules: {
                title: {
                    required: true
                },
                description: {
                    required: true
                },
                image: {
                    required: function() {
                        return $('#vmo_id').val() == ""; // required only on Add
                    }
                },
            },
            messages: {
                title: {
                    required: 'Enter title'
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
                    url: "{{ route('about.save_vision_mission_value') }}",
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        if (response.status == 'success') {
                            $("form[name='add_vmo']").find('.serverside_error').remove();
                            $('.success_msg').html(response.msg);
                            $('.success_msg').fadeIn();
                            setTimeout(function() {
                                $('.success_msg').fadeOut();
                            }, 3000);
                            $('#vmo-list').DataTable().ajax.reload();
                            if ($('#vmo_id').val() != '') {
                                setTimeout(function() {
                                    $('#vmoModel').modal('hide')
                                    $('#add_vmo')[0].reset();
                                }, 2000);
                            } else {
                                $('#add_vmo')[0].reset();
                            }
                            clearDynamicCanvas("image");
                        } else {
                            $("form[name='add_vmo']").find(
                                '.serverside_error').remove();
                            $('.error_msg').html(response.msg);
                            $('.error_msg').fadeIn();
                            setTimeout(function() {
                                $('.error_msg').fadeOut();
                            }, 3000);
                        }
                    },
                    error: function(xhr, status, error) {
                        handleServerError('add_vmo', xhr.responseJSON.errors);
                    }
                });
            }
        });
    </script>
@endpush

@endsection
