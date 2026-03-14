@extends('layout.master')
@section('content')
@section('title', __('MyAce | About-us'))
<div class="page-wrapper">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4>About-us</h4>
                    <h6>Manage your About content</h6>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i
                            data-feather="chevron-up" class="feather-chevron-up"></i></a>
                </li>
            </ul>
            <div class="page-btn">
                <a href="{{ route('about.add_about_us') }}" class="btn btn-added"><i data-feather="plus-circle"
                        class="me-2"></i>Add New</a>
            </div>
        </div>
        <div class="card table-list-card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="about-list" class="table  data-table">
                        <thead>
                            <tr>
                                <th>Sr.no</th>
                                <th>Heading</th>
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
        var table = $('#about-list').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('about.about_us') }}",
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

        // Status Update Route
        const STATUS_UPDATE_ROUTE = "{{ route('about.about_status_update') }}";
    </script>
@endpush

@endsection
