<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Manage Schedules</h2>
        <a href="{{ route('admin.schedules.create') }}" class="btn btn-primary">Add Schedule</a>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Vaccine</th>
                        <th>Age in Months</th>
                        <th>Dose Number</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($schedules as $schedule)
                    <tr>
                        <td>{{ $schedule->vaccine->name }}</td>
                        <td>{{ $schedule->age_in_months }} Months</td>
                        <td>{{ $schedule->dose_number }}</td>
                        <td>
                            <form action="{{ route('admin.schedules.destroy', $schedule) }}" method="POST" onsubmit="return confirm('Delete?');">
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
