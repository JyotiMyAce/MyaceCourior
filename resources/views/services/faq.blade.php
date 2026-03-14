@extends('layout.master')
@section('content')
@section('title', __('MyAce | Web page'))
<div class="page-wrapper">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4>FAQ's List</h4>
                    <h6>Manage your FAQ's</h6>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i
                            data-feather="chevron-up" class="feather-chevron-up"></i></a>
                </li>
            </ul>
            <div class="page-btn">
                <a href="javascript:void(0)" class="btn btn-added add_faq"><i data-feather="plus-circle"
                        class="me-2"></i>Add New</a>
            </div>
        </div>
        <div class="card table-list-card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="faq-list" class="table  data-table">
                        <thead>
                            <tr>
                                <th>Sr.no</th>
                                <th>Question</th>
                                <th>Answer</th>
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
<div class="modal fade" id="faqModel" tabindex="-1" role="dialog" aria-hidden="true" data-bs-backdrop="static"
    data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered custom-modal-two">
        <div class="modal-content">
            <div class="page-wrapper-new p-0">
                <div class="content">
                    <div class="modal-header border-0 custom-modal-header">
                        <div class="page-title">
                            <h4>Add new</h4>
                        </div>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body custom-modal-body new-employee-field">
                        <form name="add_faq" id="add_faq">
                            <input type="hidden" name="faq_id" id="faq_id">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Question <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="question" id="question">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Answer <span class="text-danger">*</span></label>
                                <textarea name="answer" class="form-control" id="answer"></textarea>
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
            url = "{{ route('domestic.faq_list') }}";
            save_url = "{{ route('domestic.save_faq') }}";
        } 
        else if (page_slug == 'international-courier-services') {
            url = "{{ route('international.faq_list') }}";
            save_url = "{{ route('international.save_faq') }}";
        }
        else if (page_slug == 'd2c-courier-services') {
            url = "{{ route('d2c.faq_list') }}";
            save_url = "{{ route('d2c.save_faq') }}";
        }
        else if (page_slug == 'courier-franchise') {
            url = "{{ route('franchise.faq_list') }}";
            save_url = "{{ route('franchise.save_faq') }}";
        }
        // Initialize DataTable
        var table = $('#faq-list').DataTable({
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
                    data: 'question',
                    name: 'question'
                },
                {
                    data: 'answer',
                    name: 'answer'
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
        $(document).on('click', '.add_faq', function() {
            // Reset Form for fresh add
            $('#add_faq')[0].reset();
            $('#faq_id').val('');
            $('#faqModel').modal('show');
        });

        $(document).on('click', '.edit_item', function() {
            var dataId = $(this).attr('data-id');

            $.ajax({
                url: "{{ route('edit_faq') }}",
                type: 'POST',
                data: {
                    dataId
                },
                success: function(response) {
                    if (response.status == 'success') {
                        // Fill fields
                        $('#faq_id').val(response.faq_id);
                        $('#question').val(response.question);
                        $('#answer').val(response.answer);
                        $('#faqModel').modal('show');
                    }
                }
            });
        });

        $("form[name='add_faq']").validate({
            rules: {
                question: {
                    required: true
                },
                answer: {
                    required: true
                },
            },
            messages: {
                question: {
                    required: 'Enter question'
                },
                answer: {
                    required: 'Enter answer'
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
                            $("form[name='add_faq']").find('.serverside_error').remove();
                            $('.success_msg').html(response.msg);
                            $('.success_msg').fadeIn();
                            setTimeout(function() {
                                $('.success_msg').fadeOut();
                            }, 3000);
                            $('#faq-list').DataTable().ajax.reload();
                            if ($('#faq_id').val() != '') {
                                setTimeout(function() {
                                    $('#faqModel').modal('hide')
                                    $('#add_faq')[0].reset();
                                }, 2000);
                            } else {
                                $('#add_faq')[0].reset();
                            }
                        } else {
                            $("form[name='add_faq']").find(
                                '.serverside_error').remove();
                            $('.error_msg').html(response.msg);
                            $('.error_msg').fadeIn();
                            setTimeout(function() {
                                $('.error_msg').fadeOut();
                            }, 3000);
                        }
                    },
                    error: function(xhr, status, error) {
                        handleServerError('add_faq', xhr.responseJSON.errors);
                    }
                });
            }
        });
    </script>
@endpush

@endsection
