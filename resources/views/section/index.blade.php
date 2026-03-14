@extends('layout.master')
@section('content')
@section('title', __('MyAce | Web page'))
<div class="page-wrapper">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4>Section List</h4>
                    <h6>Manage your home page section</h6>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i
                            data-feather="chevron-up" class="feather-chevron-up"></i></a>
                </li>
            </ul>
            <div class="page-btn">
                <a href="javascript:void(0)" class="btn btn-added add_section"><i data-feather="plus-circle"
                        class="me-2"></i>Add New section</a>
            </div>
        </div>
        <div class="card table-list-card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="section-list" class="table  data-table">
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
<div class="modal fade" id="sectionModel" tabindex="-1" role="dialog" aria-hidden="true" data-bs-backdrop="static"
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
                        <form name="add_section" id="add_section">
                            <input type="hidden" name="section_id" id="section_id">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Section name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="section_name" id="section_name">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Section title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="section_title" id="section_title">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Decription <span class="text-danger">*</span></label>
                                <textarea name="description" class="form-control" id="description"></textarea>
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
        if(page_slug == 'home'){
            url = "{{ route('home.section') }}";
            save_url = "{{ route('home.section.save') }}";
        }else if(page_slug == 'domestic-courier-services'){
            url = "{{ route('domestic.section') }}";
            save_url = "{{ route('domestic.section.save') }}";
        }
        else if(page_slug == 'international-courier-services'){
            url = "{{ route('international.section') }}";
            save_url = "{{ route('international.section.save') }}";
        }
        else if(page_slug == 'd2c-courier-services'){
            url = "{{ route('d2c.section') }}";
            save_url = "{{ route('d2c.section.save') }}";
        }
        else if(page_slug == 'courier-franchise'){
            url = "{{ route('franchise.section') }}";
            save_url = "{{ route('franchise.section.save') }}";
        }
        // Initialize DataTable
        var table = $('#section-list').DataTable({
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
                    data: 'section_key',
                    name: 'section_key'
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
        $(document).on('click', '.add_section', function() {
            // Reset Form for fresh add
            $('#add_section')[0].reset();
            $('#section_id').val('');
            $('#sectionModel').modal('show');
        });

        $(document).on('click', '.edit_section', function() {
            var dataId = $(this).attr('data-id');

            $.ajax({
                url: "{{ route('home.section.edit') }}",
                type: 'POST',
                data: {
                    dataId
                },
                success: function(response) {
                    if (response.status == 'success') {

                        // Fill fields
                        $('#section_id').val(response.section_id);
                        $('#section_name').val(response.section_name);
                        $('#section_title').val(response.section_title);
                        $('#description').val(response.description);
                        $('#sectionModel').modal('show');
                    }
                }
            });
        });

        $("form[name='add_section']").validate({
            rules: {
                section_name: {
                    required: true
                },
                section_title: {
                    required: true
                },
                description: {
                    required: true
                }
            },
            messages: {
                section_name: {
                    required: 'Enter section name'
                },
                section_title: {
                    required: 'Enter section title'
                },
                description: {
                    required: 'Enter section description'
                },

            },
            submitHandler: function(form) {
                $('#slug').prop('disabled', false);
                let formData = new FormData(form);
                $.ajax({
                    url: save_url,
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        if (response.status == 'success') {
                            $("form[name='add_section']").find('.serverside_error').remove();
                            $('.success_msg').html(response.msg);
                            $('.success_msg').fadeIn();
                            setTimeout(function() {
                                $('.success_msg').fadeOut();
                            }, 3000);
                            $('#section-list').DataTable().ajax.reload();
                            if ($('#section_id').val() != '') {
                                setTimeout(function() {
                                    $('#sectionModel').modal('hide')
                                    $('#add_section')[0].reset();
                                }, 2000);
                            } else {
                                $('#add_section')[0].reset();
                            }
                        } else {
                            $("form[name='add_section']").find(
                                '.serverside_error').remove();
                            $('.error_msg').html(response.msg);
                            $('.error_msg').fadeIn();
                            setTimeout(function() {
                                $('.error_msg').fadeOut();
                            }, 3000);
                        }
                    },
                    error: function(xhr, status, error) {
                        handleServerError('add_section', xhr.responseJSON.errors);
                    }
                });
            }
        });

        // Status Update Route
        // const STATUS_UPDATE_ROUTE = "{{ route('page_status') }}";
    </script>
@endpush

@endsection
