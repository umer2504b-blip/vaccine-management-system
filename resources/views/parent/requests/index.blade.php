<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>My Requests</h2>
        <a href="{{ route('parent.requests.create') }}" class="btn btn-primary">Send New Request</a>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Date Sent</th>
                        <th>Details</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($requests as $req)
                    <tr>
                        <td>{{ $req->created_at->format('Y-m-d H:i') }}</td>
                        <td>{{ $req->details }}</td>
                        <td><span class="badge bg-secondary">{{ ucfirst($req->status) }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="text-center">No requests sent.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
