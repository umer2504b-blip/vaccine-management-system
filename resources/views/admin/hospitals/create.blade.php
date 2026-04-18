<x-app-layout>
    <div class="mb-3">
        <h2>Add Hospital</h2>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.hospitals.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label>Hospital Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Address</label>
                    <textarea name="address" class="form-control" required></textarea>
                </div>
                <div class="mb-3">
                    <label>Contact Number</label>
                    <input type="text" name="contact" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary">Save Hospital</button>
            </form>
        </div>
    </div>
</x-app-layout>
