<table class="table table-bordered table-sm">
    <thead>
        <tr>
            <th>#</th>
            <th>Doctor Name</th>
            <th>Mobile</th>
            <th>Department</th>
            <th>Designation</th> 
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($doctors as $index => $doctor)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $doctor->name }}</td>
                <td>{{ $doctor->mobile_number }}</td>
                <td>{{ $doctor->department->name ?? '-' }}</td>
                <td>{{ $doctor->designation->name ?? '-' }}</td> 
                <td>
                    <button class="btn btn-sm btn-warning edit-doctor"  data-id="{{ $doctor->id }}">
                        Edit
                    </button>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center">No doctors found.</td></tr>
        @endforelse
    </tbody>
</table>
