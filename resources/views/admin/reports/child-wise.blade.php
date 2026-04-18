<x-app-layout>
    <div class="mb-3">
        <h2>Child-Wise Vaccination Report</h2>
        <button class="btn btn-sm btn-secondary" onclick="window.print()">Print Report</button>
    </div>

    @foreach($children as $child)
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">{{ $child->name }} (Parent: {{ $child->parent->name }})</h5>
        </div>
        <div class="card-body">
            <p><strong>DOB:</strong> {{ $child->dob }}</p>
            <table class="table table-sm table-bordered">
                <thead>
                    <tr>
                        <th>Vaccine (Dose)</th>
                        <th>Hospital</th>
                        <th>Booking Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($child->bookings as $booking)
                    <tr>
                        <td>{{ $booking->schedule->vaccine->name }} ({{ $booking->schedule->dose_number }})</td>
                        <td>{{ $booking->hospital->name }}</td>
                        <td>{{ $booking->booking_date }}</td>
                        <td>{{ ucfirst($booking->status) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4">No vaccination records found for this child.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endforeach
</x-app-layout>
