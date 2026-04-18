<x-app-layout>
    <div class="d-flex justify-content-between mb-3">
        <h2>Manage Children</h2>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Parent Email</th>
                        <th>DOB</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($children as $child)
                    <tr>
                        <td>{{ $child->id }}</td>
                        <td>{{ $child->name }}</td>
                        <td>{{ $child->parent->email }}</td>
                        <td>{{ $child->dob }}</td>
                        <td>
                            <form action="{{ route('admin.children.destroy', $child) }}" method="POST" onsubmit="return confirm('Delete this record?');">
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
