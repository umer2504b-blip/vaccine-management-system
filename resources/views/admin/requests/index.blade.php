<x-app-layout>
    <div class="mb-3">
        <h2>Manage Parent Requests</h2>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Parent Name</th>
                        <th>Details</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($requests as $req)
                    <tr>
                        <td>{{ $req->parent->name }}</td>
                        <td>{{ $req->details }}</td>
                        <td><span class="badge bg-secondary">{{ ucfirst($req->status) }}</span></td>
                        <td>
                            <form action="{{ route('admin.requests.status', $req) }}" method="POST">
                                @csrf
                                <select name="status" class="form-select w-auto d-inline-block" onchange="this.form.submit()">
                                    <option value="pending" {{ $req->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="approved" {{ $req->status == 'approved' ? 'selected' : '' }}>Approve</option>
                                    <option value="rejected" {{ $req->status == 'rejected' ? 'selected' : '' }}>Reject</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
