<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>My Bookings</h2>
        <a href="{{ route('parent.bookings.create') }}" class="btn btn-primary">New Appointment Booking</a>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Child Name</th>
                        <th>Hospital</th>
                        <th>Vaccine (Dose)</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $booking)
                    <tr>
                        <td>{{ $booking->child->name }}</td>
                        <td>{{ $booking->hospital->name }}</td>
                        <td>{{ $booking->schedule->vaccine->name }} ({{ $booking->schedule->dose_number }})</td>
                        <td>{{ $booking->booking_date }}</td>
                        <td><span class="badge bg-secondary">{{ ucfirst($booking->status) }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center">No bookings found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
