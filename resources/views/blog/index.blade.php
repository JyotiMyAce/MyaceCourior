@extends('layout.master')
@section('content')
@section('title', __('MyAce | Our team'))
<div class="page-wrapper">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4>Blog Heading</h4>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i
                            data-feather="chevron-up" class="feather-chevron-up"></i></a>
                </li>
            </ul>
        </div>
        <form name="blog_heading" id="blog_heading" enctype="multipart/form-data">
            <div class="card">
                <div class="card-body add-product pb-0">
                    <div class="accordion-card-one accordion" id="accordionExample">
                        <div class="accordion-item">
                            <div class="accordion-header" id="headingOne">
                                <div class="accordion-button" data-bs-toggle="collapse" data-bs-target="#collapseOne"
                                    aria-controls="collapseOne">
                                    <div class="addproduct-icon">
                                        <h5>
                                            <i data-feather="info" class="add-info"></i>Update
                                            Heading</span>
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
                                            value="{{ old('id', $blogHeading->id ?? '') }}" />
                                        <div class="col-lg-12 col-sm-12 col-12">
                                            <div class="mb-3 add-product">
                                                <label class="form-label">Heading <span class="text-center">
                                                        *</span></label>
                                                <input type="text" class="form-control" name="heading" id="heading"
                                                    value="{{ old('heading', $blogHeading->heading ?? '') }}" />
                                            </div>
                                        </div>
                                        <div class="col-lg-12 col-sm-12 col-12">
                                            <div class="mb-3 add-product">
                                                <label class="form-label">Description <span class="text-center">
                                                        *</span></label>
                                                <textarea class="form-control" name="description" id="description">{{ old('description', $blogHeading->description ?? '') }}</textarea>
                                            </div>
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
                                Update
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4>Blog</h4>
                </div>
            </div>

            <div class="page-btn">
                <a href="{{ route('b2b.blog') }}" class="btn btn-added"><i data-feather="plus-circle"
                        class="me-2"></i>Add New</a>
            </div>
        </div>
        <div class="card table-list-card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="blog-list" class="table  data-table">
                        <thead>
                            <tr>
                                <th>Sr.no</th>
                                <th>Title</th>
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
@push('custom-script')
    <script>
        // Initialize DataTable
        var table = $('#blog-list').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('b2b.blog_list') }}",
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

        $("form[name='blog_heading']").validate({
            rules: {
                heading: {
                    required: true
                },
                description: {
                    required: true
                },

            },
            messages: {
                heading: {
                    required: 'Enter heading'
                },
                description: {
                    required: 'Enter description'
                },
            },

            submitHandler: function(form) {

                let formData = new FormData(form);

                $.ajax({
                    url: "{{ route('update_blog_heading') }}",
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
                        handleServerError('add-team', xhr.responseJSON?.errors);
                    }
                });
            }
        });

        // Status Update Route
        const STATUS_UPDATE_ROUTE = "{{ route('b2b.status_blog') }}";
    </script>
@endpush

@endsection
