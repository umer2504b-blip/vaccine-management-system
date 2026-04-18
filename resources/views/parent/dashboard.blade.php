<x-app-layout>
    <div class="row mb-4">
        <div class="col-md-12">
            <h2>Parent Dashboard</h2>
            <hr>
        </div>
    </div>
    
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card bg-info text-white text-center p-3">
                <h4>{{ $childrenCount }}</h4>
                <p class="mb-0">My Registered Children</p>
                <a href="{{ route('parent.children.index') }}" class="text-white mt-2">View Children -></a>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card bg-success text-white text-center p-3">
                <h4>{{ $bookingsCount }}</h4>
                <p class="mb-0">My Vaccination Bookings</p>
                <a href="{{ route('parent.bookings.index') }}" class="text-white mt-2">View Bookings -></a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <h4 class="mb-3">Recent Bookings</h4>
            <table class="table table-bordered table-striped">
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
                    @forelse($recentBookings as $booking)
                    <tr>
                        <td>{{ $booking->child->name }}</td>
                        <td>{{ $booking->hospital->name }}</td>
                        <td>{{ $booking->schedule->vaccine->name }} ({{ $booking->schedule->dose_number }})</td>
                        <td>{{ $booking->booking_date }}</td>
                        <td>
                            <span class="badge bg-{{ $booking->status == 'approved' ? 'success' : ($booking->status == 'pending' ? 'warning' : 'secondary') }}">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center">No recent bookings found. <a href="{{ route('parent.bookings.create') }}">Book one now</a>.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
