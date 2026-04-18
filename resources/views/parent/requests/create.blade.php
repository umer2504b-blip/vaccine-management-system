<x-app-layout>
    <div class="mb-3">
        <h2>Send Request to Admin</h2>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('parent.requests.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label>Request Details</label>
                    <textarea name="details" class="form-control" rows="5" required placeholder="Describe your issue or request here..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Submit Request</button>
            </form>
        </div>
    </div>
</x-app-layout>
