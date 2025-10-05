@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="mb-0">Employees</h3>
                <a href="{{ route('employees.create') }}" class="btn btn-primary">Add Employee</a>
            </div>
            <div class="card-body">
                <table id="list_table" class="table table-bordered">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Company</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
$(document).ready(function() {
    var table = $('#list_table').DataTable({
        serverSide: true,
        ajax: { url : '{{ route("employees.index") }}', type : 'GET' },
        columns: [
            { data: null, name: 'rownum', orderable: false, searchable: false,
                render: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            { data: 'first_name', name: 'first_name' },
            { data: 'last_name', name: 'last_name' },
            { data: 'company', name: 'company' },
            { data: 'email', name: 'email' },
            { data: 'phone', name: 'phone' },
            { data: 'actions', name: 'actions', orderable: false, searchable: false },
        ]
    });

});
</script>
@endsection
