<x-app-layout>
    <div class="mb-3">
        <h2>Book Vaccination Appointment</h2>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('parent.bookings.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label>Select Child</label>
                    <select name="child_id" class="form-select" required>
                        @foreach($children as $child)
                        <option value="{{ $child->id }}">{{ $child->name }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="mb-3">
                    <label>Select Hospital</label>
                    <select name="hospital_id" class="form-select" required>
                        @foreach($hospitals as $hospital)
                        <option value="{{ $hospital->id }}">{{ $hospital->name }} - {{ $hospital->address }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Select Vaccine Schedule</label>
                    <select name="schedule_id" class="form-select" required>
                        @foreach($schedules as $schedule)
                        <option value="{{ $schedule->id }}">{{ $schedule->vaccine->name }} (Dose {{ $schedule->dose_number }} - Approx {{ $schedule->age_in_months }} months)</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Select Date</label>
                    <input type="date" name="booking_date" class="form-control" required min="{{ date('Y-m-d') }}">
                </div>

                <button type="submit" class="btn btn-primary">Confirm Booking</button>
            </form>
        </div>
    </div>
</x-app-layout>
