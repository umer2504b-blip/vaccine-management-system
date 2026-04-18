<x-app-layout>
    <div class="mb-3">
        <h2>Manage Bookings</h2>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Child</th>
                        <th>Hospital</th>
                        <th>Vaccine (Dose)</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $booking)
                    <tr>
                        <td>{{ $booking->child->name }}</td>
                        <td>{{ $booking->hospital->name }}</td>
                        <td>{{ $booking->schedule->vaccine->name }} ({{ $booking->schedule->dose_number }})</td>
                        <td>{{ $booking->booking_date }}</td>
                        <td><span class="badge bg-secondary">{{ ucfirst($booking->status) }}</span></td>
                        <td>
                            <form action="{{ route('admin.bookings.status', $booking) }}" method="POST">
                                @csrf
                                <select name="status" class="form-select form-select-sm d-inline-block w-auto" onchange="this.form.submit()">
                                    <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="approved" {{ $booking->status == 'approved' ? 'selected' : '' }}>Approved</option>
                                    <option value="completed" {{ $booking->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="rejected" {{ $booking->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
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
