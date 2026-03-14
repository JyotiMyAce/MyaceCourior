@extends('layout.master')
@section('content')
@section('title', __('MyAce | Web page'))
<div class="page-wrapper">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4>Section Data List</h4>
                    <h6>Manage your home page section data</h6>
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
                    <table id="section-data-list" class="table  data-table">
                        <thead>
                            <tr>
                                <th>Sr.no</th>
                                <th>Section Name</th>
                                <th>Title</th>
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
    <div class="modal-dialog modal-dialog-centered custom-modal-two">
        <div class="modal-content">
            <div class="page-wrapper-new p-0">
                <div class="content">
                    <div class="modal-header border-0 custom-modal-header">
                        <div class="page-title">
                            <h4>Add section</h4>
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
                                <label class="form-label">Section <span class="text-danger">*</span></label>
                                <select class="form-control" name="section_name" id="section_name">
                                    <option value="">Select section</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="title" id="title">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Decription <span class="text-danger">*</span></label>
                                <textarea name="description" class="form-control" id="description"></textarea>
                            </div>
                            <div class="mb-3">
                                <div class="row icon">
                                    <div class="col-lg-12 col-sm-12 col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Icon <span class="text-danger">*</span></label>

                                            <!-- DYNAMIC FILE INPUT -->
                                            <input type="file" class="form-control img-input" data-type="icon"
                                                accept="image/*" name="icon" id="icon">
                                        </div>
                                    </div>

                                    <div class="col-lg-12 col-sm-12 col-12">
                                        <div class="mb-3">

                                            <!-- DYNAMIC CANVAS -->
                                            <canvas class="img-canvas" data-type="icon" width="200" height="150"
                                                style="border:1px solid #ccc;"></canvas>

                                            <!-- REMOVE BUTTON -->
                                            <div class="remove-image-wrapper" data-type="icon" style="display:none;">
                                                <button type="button" class="btn btn-danger btn-sm mt-2 remove-image"
                                                    data-type="icon">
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
        if (page_slug == 'home') {
            url = "{{ route('home.common.section') }}";
            save_url = "{{ route('home.common.section.save') }}";
            get_section_url = "{{ route('home.common.get_section') }}";
        } 
        else if (page_slug == 'domestic-courier-services') {
            url = "{{ route('domestic.common.section') }}";
            save_url = "{{ route('domestic.common.section.save') }}";
            get_section_url = "{{ route('domestic.common.get_section') }}";
        }
        else if (page_slug == 'international-courier-services') {
            url = "{{ route('international.common.section') }}";
            save_url = "{{ route('international.common.section.save') }}";
            get_section_url = "{{ route('international.common.get_section') }}";
        }
        else if (page_slug == 'd2c-courier-services') {
            url = "{{ route('d2c.common.section') }}";
            save_url = "{{ route('d2c.common.section.save') }}";
            get_section_url = "{{ route('d2c.common.get_section') }}";
        }
        else if (page_slug == 'courier-franchise') {
            url = "{{ route('franchise.common.section') }}";
            save_url = "{{ route('franchise.common.section.save') }}";
            get_section_url = "{{ route('franchise.common.get_section') }}";
        }
        // Initialize DataTable
        var table = $('#section-data-list').DataTable({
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
                    data: 'section_name',
                    name: 'section_name'
                },
                {
                    data: 'title',
                    name: 'title'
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
            $('#section_id').val('');
            clearDynamicCanvas("icon");
            $('.remove-image-wrapper[data-type="icon"]').hide();
            loadSectionDropdown();
            $('#itemModel').modal('show');
        });

        function loadSectionDropdown(selectedId = '') {
            $.ajax({
                url: get_section_url,
                type: "GET",
                success: function(res) {
                    if (res.status) {
                        let options = '<option value="">Select section</option>';

                        $.each(res.data, function(index, item) {
                            let selected = (item.id == selectedId) ? 'selected' : '';
                            options +=
                                `<option value="${item.id}" ${selected}>${item.section_key}</option>`;
                        });

                        $('#section_name').html(options);
                    }
                }
            });
        }

        $(document).on('click', '.edit_item', function() {
            var dataId = $(this).attr('data-id');

            $.ajax({
                url: "{{ route('home.common.section.edit') }}",
                type: 'POST',
                data: {
                    dataId
                },
                success: function(response) {
                    if (response.status == 'success') {

                        // Fill fields
                        $('#item_id').val(response.item_id);
                        $('#title').val(response.title);
                        $('#description').val(response.description);
                        $('#section_name').val(response.section_id);
                        loadSectionDropdown(response.section_id);
                        // Show remove button
                        $('.remove-image-wrapper[data-type="icon"]').show();

                        // Load image into canvas
                        let canvas = document.querySelector('.img-canvas[data-type="icon"]');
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
                section_name: {
                    required: true
                },
                title: {
                    required: true
                },
                description: {
                    required: true
                },
                icon: {
                    required: function() {
                        return $('#item_id').val() == ""; // required only on Add
                    }
                },
            },
            messages: {
                section_name: {
                    required: 'Select section name'
                },
                title: {
                    required: 'Enter title'
                },
                description: {
                    required: 'Enter description'
                },
                icon: {
                    required: 'Select icon'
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
                            $('#section-data-list').DataTable().ajax.reload();
                            if ($('#item_id').val() != '') {
                                setTimeout(function() {
                                    $('#itemModel').modal('hide')
                                    $('#add_item')[0].reset();
                                }, 2000);
                            } else {
                                $('#add_item')[0].reset();
                            }
                            clearDynamicCanvas("icon");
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

        // Status Update Route
        const STATUS_UPDATE_ROUTE = "{{ route('page_status') }}";
    </script>
@endpush

@endsection
