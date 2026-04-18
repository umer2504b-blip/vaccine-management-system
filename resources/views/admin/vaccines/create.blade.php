<x-app-layout>
    <div class="mb-3">
        <h2>Add Vaccine</h2>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.vaccines.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Description</label>
                    <textarea name="description" class="form-control" required></textarea>
                </div>
                <div class="mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="1">Available</option>
                        <option value="0">Unavailable</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Save Vaccine</button>
            </form>
        </div>
    </div>
</x-app-layout>
