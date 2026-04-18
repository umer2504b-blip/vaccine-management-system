<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>My Children</h2>
        <a href="{{ route('parent.children.create') }}" class="btn btn-primary">Register Child</a>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Name</th>
                        <th>DOB</th>
                        <th>Gender</th>
                        <th>Blood Group</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($children as $child)
                    <tr>
                        <td>{{ $child->name }}</td>
                        <td>{{ $child->dob }}</td>
                        <td>{{ ucfirst($child->gender) }}</td>
                        <td>{{ $child->blood_group ?? 'N/A' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center">You have not registered any children yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
