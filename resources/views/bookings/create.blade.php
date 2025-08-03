@extends('layouts.app')

@section('title', 'Booking Your Adventure - TravelIn')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8 col-md-10">
        <!-- Header Section -->
        <div class="text-center mb-4">
            <h2 class="fw-bold text-dark mb-2">Book Your Adventure</h2>
            <p class="text-muted mb-0">Discover breathtaking places worldwide with our curated travel packages</p>
        </div>
        
        <div class="card">
            <div class="card-header travel-hero">
                <h4 class="mb-0 d-flex align-items-center">
                    <i class="fas fa-suitcase-rolling me-3"></i>
                    <span>Travel Booking Form</span>
                </h4>
            </div>
            <div class="card-body">
                <form action="{{ route('bookings.store') }}" method="POST" class="needs-validation" novalidate>
                    @csrf
                    
                    <!-- Personal Information Section -->
                    <div class="mb-4">
                        <h5 class="fw-semibold text-dark mb-3 d-flex align-items-center">
                            <i class="fas fa-user-circle me-2 text-primary"></i>
                            Personal Information
                        </h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">
                                    <i class="fas fa-user me-1"></i>
                                    Full Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                    id="name" name="name" value="{{ old('name') }}" 
                                       placeholder="Enter your full name" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">
                                    <i class="fas fa-envelope me-1"></i>
                                    Email Address <span class="text-danger">*</span>
                                </label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" value="{{ old('email') }}" 
                                       placeholder="your.email@example.com" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">
                                    <i class="fas fa-phone me-1"></i>
                                    Phone Number <span class="text-danger">*</span>
                                </label>
                                <input type="tel" class="form-control @error('phone') is-invalid @enderror" 
                                       id="phone" name="phone" value="{{ old('phone') }}" 
                                       placeholder="+62 812 3456 7890" required>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Travel Package Section -->
                    <div class="mb-4">
                        <h5 class="fw-semibold text-dark mb-3 d-flex align-items-center">
                            <i class="fas fa-map-marked-alt me-2 text-primary"></i>
                            Travel Package
                        </h5>
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="service" class="form-label">
                                    <i class="fas fa-suitcase me-1"></i>
                                    Choose Your Package <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('service') is-invalid @enderror" id="service" name="service" required>
                                    <option value="">Select your travel package</option>
                                    <optgroup label="🏠 Domestic Tours">
                                        <option value="Domestic Tour Package" {{ old('service') == 'Domestic Tour Package' ? 'selected' : '' }}>Domestic Tour Package</option>
                                        <option value="City Tours & Airport Transfer" {{ old('service') == 'City Tours & Airport Transfer' ? 'selected' : '' }}>City Tours & Airport Transfer</option>
                                    </optgroup>
                                    <optgroup label="✈️ International Tours">
                                        <option value="International Tour Packages" {{ old('service') == 'International Tour Packages' ? 'selected' : '' }}>International Tour Packages</option>
                                        <option value="Honeymoon Packages" {{ old('service') == 'Honeymoon Packages' ? 'selected' : '' }}>Honeymoon Packages</option>
                                    </optgroup>
                                    <optgroup label="🚌 Other Services">
                                        <option value="Airport Transfer" {{ old('service') == 'Airport Transfer' ? 'selected' : '' }}>Airport Transfer</option>
                                        <option value="Bus Charter" {{ old('service') == 'Bus Charter' ? 'selected' : '' }}>Bus Charter</option>
                                        <option value="Hotel Booking" {{ old('service') == 'Hotel Booking' ? 'selected' : '' }}>Hotel Booking</option>
                                        <option value="Umroh & Haji" {{ old('service') == 'Umroh & Haji' ? 'selected' : '' }}>Umroh & Haji</option>
                                    </optgroup>
                                </select>
                                @error('service')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Travel Details Section -->
                    <div class="mb-4">
                        <h5 class="fw-semibold text-dark mb-3 d-flex align-items-center">
                            <i class="fas fa-calendar-alt me-2 text-primary"></i>
                            Travel Details
                        </h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="booking_date" class="form-label">
                                    <i class="fas fa-calendar-day me-1"></i>
                                    Departure Date <span class="text-danger">*</span>
                                </label>
                                <input type="date" class="form-control @error('booking_date') is-invalid @enderror" 
                                       id="booking_date" name="booking_date" value="{{ old('booking_date') }}" 
                                       min="{{ date('Y-m-d') }}" required>
                                @error('booking_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="booking_time" class="form-label">
                                    <i class="fas fa-clock me-1"></i>
                                    Departure Time <span class="text-danger">*</span>
                                </label>
                                <input type="time" class="form-control @error('booking_time') is-invalid @enderror" 
                                       id="booking_time" name="booking_time" value="{{ old('booking_time') }}" required>
                                @error('booking_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Special Requests Section -->
                    <div class="mb-4">
                        <h5 class="fw-semibold text-dark mb-3 d-flex align-items-center">
                            <i class="fas fa-comment-dots me-2 text-primary"></i>
                            Special Requests
                        </h5>
                        <div class="mb-3">
                            <label for="message" class="form-label">
                                <i class="fas fa-edit me-1"></i>
                                Additional Notes (Optional)
                            </label>
                            <textarea class="form-control @error('message') is-invalid @enderror" 
                                      id="message" name="message" rows="4" 
                                      placeholder="Tell us about any special requirements, dietary restrictions, accessibility needs, or preferences for your trip...">{{ old('message') }}</textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Help us make your journey perfect by sharing any special requests or requirements.
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                        <a href="{{ route('bookings.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back to List
                        </a>
                        <button type="submit" class="btn btn-primary btn-lg px-4">
                            <i class="fas fa-paper-plane me-2"></i>Book Now
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Set minimum date to today
    document.getElementById('booking_date').min = new Date().toISOString().split('T')[0];
    
    // Set default time to current hour + 1
    const now = new Date();
    now.setHours(now.getHours() + 1);
    const timeString = now.toTimeString().slice(0, 5);
    if (!document.getElementById('booking_time').value) {
        document.getElementById('booking_time').value = timeString;
    }
</script>
@endsection
