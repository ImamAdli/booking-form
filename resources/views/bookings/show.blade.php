@extends('layouts.app')

@section('title', 'Booking Details - TravelIn')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="fas fa-plane me-2"></i>Booking Details #{{ $booking->id }}
                </h4>
                <div>
                    @if($booking->status == 'pending')
                        <span class="badge bg-warning">
                            <i class="fas fa-clock me-1"></i>Pending
                        </span>
                    @elseif($booking->status == 'confirmed')
                        <span class="badge bg-success">
                            <i class="fas fa-check me-1"></i>Confirmed
                        </span>
                    @else
                        <span class="badge bg-danger">
                            <i class="fas fa-times me-1"></i>Cancelled
                        </span>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-muted mb-2">Traveler Information</h6>
                        <div class="mb-3">
                            <strong>Name:</strong><br>
                            {{ $booking->name }}
                        </div>
                        <div class="mb-3">
                            <strong>Email:</strong><br>
                            <a href="mailto:{{ $booking->email }}">{{ $booking->email }}</a>
                        </div>
                        <div class="mb-3">
                            <strong>Phone:</strong><br>
                            <a href="tel:{{ $booking->phone }}">{{ $booking->phone }}</a>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <h6 class="text-muted mb-2">Travel Information</h6>
                        <div class="mb-3">
                            <strong>Travel Package:</strong><br>
                            {{ $booking->service }}
                        </div>
                        <div class="mb-3">
                            <strong>Departure Date:</strong><br>
                            <i class="fas fa-calendar me-1"></i>{{ $booking->booking_date->format('l, d F Y') }}
                        </div>
                        <div class="mb-3">
                            <strong>Departure Time:</strong><br>
                            <i class="fas fa-clock me-1"></i>{{ $booking->booking_time->format('H:i') }}
                        </div>
                    </div>
                </div>

                @if($booking->message)
                <div class="mt-4">
                    <h6 class="text-muted mb-2">Special Requests</h6>
                    <div class="bg-light p-3 rounded">
                        {{ $booking->message }}
                    </div>
                </div>
                @endif

                <div class="mt-4">
                    <h6 class="text-muted mb-2">Booking History</h6>
                    <div class="bg-light p-3 rounded">
                        <small class="text-muted">
                            <strong>Created:</strong> {{ $booking->created_at->format('d M Y, H:i') }}<br>
                            <strong>Last Updated:</strong> {{ $booking->updated_at->format('d M Y, H:i') }}
                        </small>
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('bookings.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Back to List
                    </a>
                    <div>
                        <a href="{{ route('bookings.edit', $booking) }}" class="btn btn-primary me-2">
                            <i class="fas fa-edit me-1"></i>Edit Booking
                        </a>
                        <form action="{{ route('bookings.destroy', $booking) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" 
                                    onclick="return confirm('Are you sure you want to delete this booking?')">
                                <i class="fas fa-trash me-1"></i>Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
