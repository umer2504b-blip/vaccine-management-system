<x-app-layout>
    <div class="row mb-4">
        <div class="col-md-12">
            <h2>Admin Dashboard</h2>
            <hr>
        </div>
    </div>
    
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white text-center p-3">
                <h4>{{ $stats['total_children'] }}</h4>
                <p class="mb-0">Total Children</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white text-center p-3">
                <h4>{{ $stats['total_vaccines'] }}</h4>
                <p class="mb-0">Vaccines</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white text-center p-3">
                <h4>{{ $stats['total_bookings'] }}</h4>
                <p class="mb-0">Total Bookings</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark text-center p-3">
                <h4>{{ $stats['pending_bookings'] }}</h4>
                <p class="mb-0">Pending Bookings</p>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span class="fw-bold">Report Generation</span>
                </div>
                <div class="card-body">
                    <a href="{{ route('admin.reports.child-wise') }}" class="btn btn-outline-primary">Generate Child-Wise Report</a>
                    <a href="{{ route('admin.reports.date-wise') }}" class="btn btn-outline-success">Generate Date-Wise Report</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <h4>Recent Bookings</h4>
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Child Name</th>
                        <th>Hospital</th>
                        <th>Vaccine</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentBookings as $booking)
                    <tr>
                        <td>{{ $booking->child->name }}</td>
                        <td>{{ $booking->hospital->name }}</td>
                        <td>{{ $booking->schedule->vaccine->name }} (Dose {{ $booking->schedule->dose_number }})</td>
                        <td>{{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}</td>
                        <td>
                            <span class="badge bg-{{ $booking->status == 'approved' ? 'success' : ($booking->status == 'pending' ? 'warning' : 'secondary') }}">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center">No recent bookings.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
