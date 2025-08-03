@extends('layouts.app')

@section('title', 'Travel Bookings - TravelIn')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-map-marked-alt me-2"></i>Travel Booking List</h1>
    <a href="{{ route('bookings.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i>Book Now
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if($bookings->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Traveler Name</th>
                            <th>Email</th>
                            <th>Travel Package</th>
                            <th>Departure Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bookings as $booking)
                        <tr>
                            <td>{{ $booking->id }}</td>
                            <td>
                                <strong>{{ $booking->name }}</strong><br>
                                <small class="text-muted">{{ $booking->phone }}</small>
                            </td>
                            <td>{{ $booking->email }}</td>
                            <td>{{ $booking->service }}</td>
                            <td>
                                <i class="fas fa-calendar me-1"></i>{{ $booking->booking_date->format('d M Y') }}<br>
                                <i class="fas fa-clock me-1"></i>{{ $booking->booking_time->format('H:i') }}
                            </td>
                            <td>
                                @if($booking->status == 'pending')
                                    <span class="badge bg-warning status-badge">
                                        <i class="fas fa-clock me-1"></i>Pending
                                    </span>
                                @elseif($booking->status == 'confirmed')
                                    <span class="badge bg-success status-badge">
                                        <i class="fas fa-check me-1"></i>Confirmed
                                    </span>
                                @else
                                    <span class="badge bg-danger status-badge">
                                        <i class="fas fa-times me-1"></i>Cancelled
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('bookings.show', $booking) }}" class="btn btn-sm btn-outline-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('bookings.edit', $booking) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('bookings.destroy', $booking) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                onclick="return confirm('Are you sure you want to delete this booking?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $bookings->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-plane fa-3x text-muted mb-3"></i>
                <h4 class="text-muted">No travel bookings yet</h4>
                <p class="text-muted">Start with creating your first travel booking.</p>
                <a href="{{ route('bookings.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>Create First Booking
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
