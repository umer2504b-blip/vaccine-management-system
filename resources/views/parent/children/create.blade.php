<x-app-layout>
    <div class="mb-3">
        <h2>Register Child</h2>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('parent.children.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label>Full Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Date of Birth</label>
                    <input type="date" name="dob" class="form-control" required max="{{ date('Y-m-d') }}">
                </div>
                <div class="mb-3">
                    <label>Gender</label>
                    <select name="gender" class="form-select" required>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Blood Group (Optional)</label>
                    <input type="text" name="blood_group" class="form-control" maxlength="5">
                </div>
                <button type="submit" class="btn btn-primary">Register Child</button>
            </form>
        </div>
    </div>
</x-app-layout>
