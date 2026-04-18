<x-app-layout>
    <div class="mb-3">
        <h2>Add Schedule Configuration</h2>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.schedules.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label>Select Vaccine</label>
                    <select name="vaccine_id" class="form-control" required>
                        @foreach($vaccines as $vaccine)
                            <option value="{{ $vaccine->id }}">{{ $vaccine->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label>Age Requirement (in months)</label>
                    <input type="number" name="age_in_months" class="form-control" required min="0">
                </div>
                <div class="mb-3">
                    <label>Dose Number</label>
                    <input type="number" name="dose_number" class="form-control" required min="1" value="1">
                </div>
                <button type="submit" class="btn btn-primary">Save Schedule</button>
            </form>
        </div>
    </div>
</x-app-layout>
