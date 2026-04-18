<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Manage Vaccines</h2>
        <a href="{{ route('admin.vaccines.create') }}" class="btn btn-primary">Add Vaccine</a>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Name</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($vaccines as $vaccine)
                    <tr>
                        <td>{{ $vaccine->name }}</td>
                        <td>
                            @if($vaccine->status)
                                <span class="badge bg-success">Available</span>
                            @else
                                <span class="badge bg-danger">Unavailable</span>
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('admin.vaccines.destroy', $vaccine) }}" method="POST" onsubmit="return confirm('Delete?');">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
