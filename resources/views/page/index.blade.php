@extends('layout.master')
@section('content')
@section('title', __('MyAce | Web page'))
<div class="page-wrapper">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4>Page List</h4>
                    <h6>Manage your page</h6>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i
                            data-feather="chevron-up" class="feather-chevron-up"></i></a>
                </li>
            </ul>
            <div class="page-btn">
                <a href="javascript:void(0)" class="btn btn-added add_page"><i data-feather="plus-circle"
                        class="me-2"></i>Add New page</a>
            </div>
        </div>
        <div class="card table-list-card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="page-list" class="table  data-table">
                        <thead>
                            <tr>
                                <th>Sr.no</th>
                                <th>Name</th>
                                <th>Slug</th>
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
<div class="modal fade" id="pageModel" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static"  data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered custom-modal-two">
        <div class="modal-content">
            <div class="page-wrapper-new p-0">
                <div class="content">
                    <div class="modal-header border-0 custom-modal-header">
                        <div class="page-title">
                            <h4>Add Page</h4>
                        </div>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body custom-modal-body new-employee-field">
                        <form name="add_page" id="add_page">
                            <input type="hidden" name="page_id" id="page_id">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Parent Page</label>
                                <select class="form-control" name="parent_page">
                                    <option value="">Select page </option>
                                    @foreach ($parentPage as $page)
                                        <option value="{{ $page->id }}">{{ $page->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="name" id="name">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">slug <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="slug" id="slug">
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
                if ($('#page_id').val() == '') {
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
        var table = $('#page-list').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('pages') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'name',
                    name: 'name'
                },
                {
                    data: 'slug',
                    name: 'slug'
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
        // Open Add page Modal
        $(document).on('click', '.add_page', function() {
            // Reset Form for fresh add
            $('#add_page')[0].reset();
            $('#page_id').val('');
            $('#pageModel').modal('show');
        });

        $(document).on('click', '.edit_page', function() {
            var dataId = $(this).attr('data-id');

            $.ajax({
                url: "{{ route('edit_page') }}",
                type: 'POST',
                data: {
                    dataId
                },
                success: function(response) {
                    if (response.status == 'success') {

                        // Fill fields
                        $('#page_id').val(response.page_id);
                        $('#name').val(response.name);
                        $('#slug').val(response.slug);
                        $("select[name='parent_page']").val(response.parent_id);
                        $('#pageModel').modal('show');
                    }
                }
            });
        });

        $("form[name='add_page']").validate({
            rules: {
                name: {
                    required: true
                }
            },
            messages: {
                name: {
                    required: 'Enter heading'
                }

            },
            submitHandler: function(form) {
                $('#slug').prop('disabled', false);
                let formData = new FormData(form);
                $.ajax({
                    url: "{{ route('save_page') }}",
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        if (response.status == 'success') {
                            $("form[name='add_page']").find('.serverside_error').remove();
                            $('.success_msg').html(response.msg);
                            $('.success_msg').fadeIn();
                            setTimeout(function() {
                                $('.success_msg').fadeOut();
                            }, 3000);
                            $('#page-list').DataTable().ajax.reload();
                            if ($('#page_id').val() != '') {
                                setTimeout(function() {
                                    $('#pageModel').modal('hide')
                                    $('#add_page')[0].reset();
                                }, 2000);
                            } else {
                                $('#add_page')[0].reset();
                            }
                        } else {
                            $("form[name='add_page']").find(
                                '.serverside_error').remove();
                            $('.error_msg').html(response.msg);
                            $('.error_msg').fadeIn();
                            setTimeout(function() {
                                $('.error_msg').fadeOut();
                            }, 3000);
                        }
                    },
                    error: function(xhr, status, error) {
                        handleServerError('add_page', xhr.responseJSON.errors);
                    }
                });
            }
        });

        // Status Update Route
        const STATUS_UPDATE_ROUTE = "{{ route('page_status') }}";
    </script>
@endpush

@endsection
