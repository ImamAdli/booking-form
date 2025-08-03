@extends('layouts.app')

@section('title', 'Edit Travel Booking - TravelIn')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">
                    <i class="fas fa-plane me-2"></i>Edit Booking #{{ $booking->id }}
                </h4>
            </div>
            <div class="card-body">
                <form action="{{ route('bookings.update', $booking) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name', $booking->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email', $booking->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control @error('phone') is-invalid @enderror" 
                                   id="phone" name="phone" value="{{ old('phone', $booking->phone) }}" required>
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="service" class="form-label">Travel Package <span class="text-danger">*</span></label>
                            <select class="form-select @error('service') is-invalid @enderror" id="service" name="service" required>
                                <option value="">Select travel package</option>
                                <option value="Domestic Tour Package" {{ old('service', $booking->service) == 'Domestic Tour Package' ? 'selected' : '' }}>Domestic Tour Package</option>
                                <option value="International Tour Package" {{ old('service', $booking->service) == 'International Tour Package' ? 'selected' : '' }}>International Tour Package</option>
                                <option value="Honeymoon Package" {{ old('service', $booking->service) == 'Honeymoon Package' ? 'selected' : '' }}>Honeymoon Package</option>
                                <option value="City Tour" {{ old('service', $booking->service) == 'City Tour' ? 'selected' : '' }}>City Tour</option>
                                <option value="Airport Transfer" {{ old('service', $booking->service) == 'Airport Transfer' ? 'selected' : '' }}>Airport Transfer</option>
                                <option value="Tourism Bus Rental" {{ old('service', $booking->service) == 'Tourism Bus Rental' ? 'selected' : '' }}>Tourism Bus Rental</option>
                                <option value="Hotel Booking" {{ old('service', $booking->service) == 'Hotel Booking' ? 'selected' : '' }}>Hotel Booking</option>
                                <option value="Umroh & Haji" {{ old('service', $booking->service) == 'Umroh & Haji' ? 'selected' : '' }}>Umroh & Haji</option>
                            </select>
                            @error('service')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="booking_date" class="form-label">Departure Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('booking_date') is-invalid @enderror" 
                                   id="booking_date" name="booking_date" 
                                   value="{{ old('booking_date', $booking->booking_date->format('Y-m-d')) }}" 
                                   min="{{ date('Y-m-d') }}" required>
                            @error('booking_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="booking_time" class="form-label">Departure Time <span class="text-danger">*</span></label>
                            <input type="time" class="form-control @error('booking_time') is-invalid @enderror" 
                                   id="booking_time" name="booking_time" 
                                   value="{{ old('booking_time', $booking->booking_time->format('H:i')) }}" required>
                            @error('booking_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="pending" {{ old('status', $booking->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="confirmed" {{ old('status', $booking->status) == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                <option value="cancelled" {{ old('status', $booking->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="message" class="form-label">Special Requests</label>
                        <textarea class="form-control @error('message') is-invalid @enderror" 
                                  id="message" name="message" rows="4" 
                                  placeholder="Special requests for your trip...">{{ old('message', $booking->message) }}</textarea>
                        @error('message')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('bookings.show', $booking) }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Back to Details
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Update Booking
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
