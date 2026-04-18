<x-app-layout>
    <div class="mb-3 d-flex justify-content-between align-items-center">
        <h2>Date-Wise Report</h2>
        <button class="btn btn-sm btn-secondary d-print-none" onclick="window.print()">Print Report</button>
    </div>

    <div class="card mb-4 d-print-none">
        <div class="card-body">
            <form action="{{ route('admin.reports.date-wise') }}" method="GET" class="d-flex">
                <input type="date" name="date" class="form-control me-2 w-auto" value="{{ request('date', date('Y-m-d')) }}">
                <button type="submit" class="btn btn-primary">Filter</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <strong>Vaccinations for {{ \Carbon\Carbon::parse($date)->format('d-M-Y') }}</strong>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Child Name</th>
                        <th>Vaccine (Dose)</th>
                        <th>Hospital</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $booking)
                    <tr>
                        <td>{{ $booking->child->name }}</td>
                        <td>{{ $booking->schedule->vaccine->name }} ({{ $booking->schedule->dose_number }})</td>
                        <td>{{ $booking->hospital->name }}</td>
                        <td>{{ ucfirst($booking->status) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center">No bookings found for this date.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
