

 @extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <div class="card" style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1469474968028-56623f02e42e?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80'); background-size: cover; background-position: center; color: white; text-align: center; padding: 80px 30px; margin: 20px 0;">
        <h1 style="font-size: 3rem; margin-bottom: 20px;">
            <i class="fas fa-globe-americas"></i> Discover Amazing Destinations
        </h1>
        <p style="font-size: 1.2rem; margin-bottom: 30px; opacity: 0.9;">
            Book your dream vacation with our exclusive tour packages at best prices
        </p>
        <a href="/packages" class="btn btn-success" style="font-size: 1.2rem; padding: 15px 40px;">
            <i class="fas fa-suitcase-rolling"></i> Explore Packages
        </a>
    </div>

    <!-- Features Section -->
    <div class="card" style="text-align: center; background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);">
        <h2 style="color: #667eea; margin-bottom: 40px;">
            <i class="fas fa-star"></i> Why Choose Us?
        </h2>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px;">
            <div class="feature-card">
                <div style="background: #667eea; width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                    <i class="fas fa-shield-alt fa-2x" style="color: white;"></i>
                </div>
                <h3 style="color: #333; margin-bottom: 15px;">Secure Booking</h3>
                <p>Your information and payments are 100% secure with our advanced encryption.</p>
            </div>
            
            <div class="feature-card">
                <div style="background: #42e695; width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                    <i class="fas fa-headset fa-2x" style="color: white;"></i>
                </div>
                <h3 style="color: #333; margin-bottom: 15px;">24/7 Support</h3>
                <p>Round-the-clock customer support for all your travel queries and concerns.</p>
            </div>
            
            <div class="feature-card">
                <div style="background: #ff6b6b; width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                    <i class="fas fa-tags fa-2x" style="color: white;"></i>
                </div>
                <h3 style="color: #333; margin-bottom: 15px;">Best Prices</h3>
                <p>Get the best deals and guaranteed lowest prices on all our packages.</p>
            </div>
        </div>
    </div>

    <!-- Featured Packages -->
    <div class="card">
        <h2 style="text-align: center; color: #667eea; margin-bottom: 40px;">
            <i class="fas fa-fire"></i> Featured Packages
        </h2>
        
        @if($packages->isEmpty())
            <div class="alert alert-danger" style="text-align: center;">
                <i class="fas fa-exclamation-circle"></i> No packages available at the moment.
            </div>
        @else
            <div class="package-grid">
                @foreach($packages as $package)
                <div class="package-card">
                    <img src="https://images.unsplash.com/photo-1488646953014-85cb44e25828?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" 
                         class="package-image" 
                         alt="{{ $package->destination }}">
                    
                    <div class="package-info">
                        <h3 style="color: #333; margin-bottom: 10px;">{{ $package->name }}</h3>
                        
                        <p style="color: #666; margin-bottom: 15px; display: flex; align-items: center; gap: 10px;">
                            <i class="fas fa-map-marker-alt" style="color: #667eea;"></i>
                            <strong>Destination:</strong> {{ $package->destination }}
                        </p>
                        
                        <p style="color: #666; margin-bottom: 15px; display: flex; align-items: center; gap: 10px;">
                            <i class="fas fa-clock" style="color: #42e695;"></i>
                            <strong>Duration:</strong> {{ $package->duration_days }} days
                        </p>
                        
                        <div class="package-price">
                            <i class="fas fa-tag"></i> Rs. {{ number_format($package->price, 2) }}
                        </div>
                        
                        <p style="color: #777; margin: 15px 0; line-height: 1.6;">
                            {{ Str::limit($package->description, 100) }}
                        </p>
                        
                        <div style="display: flex; gap: 10px; margin-top: 20px;">
                            <a href="/packages/{{ $package->id }}" class="btn btn-primary" style="flex: 1;">
                                <i class="fas fa-eye"></i> View Details
                            </a>
                            
                            @auth
                                <a href="/bookings/create/{{ $package->id }}" class="btn btn-success" style="flex: 1;">
                                    <i class="fas fa-calendar-check"></i> Book Now
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <div style="text-align: center; margin-top: 40px;">
                <a href="/packages" class="btn btn-primary" style="padding: 15px 50px; font-size: 1.1rem;">
                    <i class="fas fa-suitcase"></i> View All Packages
                </a>
            </div>
        @endif
    </div>

    <!-- Testimonials -->
    <div class="card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
        <h2 style="text-align: center; margin-bottom: 40px;">
            <i class="fas fa-comments"></i> What Our Travelers Say
        </h2>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
            <div class="testimonial" style="background: rgba(255,255,255,0.1); padding: 20px; border-radius: 15px; backdrop-filter: blur(10px);">
                <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                    <div style="width: 50px; height: 50px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #667eea;">
                        <i class="fas fa-user fa-lg"></i>
                    </div>
                    <div>
                        <h4 style="margin: 0;">Ali Ahmed</h4>
                        <p style="opacity: 0.8; margin: 5px 0;">Karachi Tour</p>
                    </div>
                </div>
                <p style="font-style: italic;">"Amazing experience! The booking process was smooth and the tour was beyond expectations."</p>
            </div>
            
            <div class="testimonial" style="background: rgba(255,255,255,0.1); padding: 20px; border-radius: 15px; backdrop-filter: blur(10px);">
                <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                    <div style="width: 50px; height: 50px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #667eea;">
                        <i class="fas fa-user fa-lg"></i>
                    </div>
                    <div>
                        <h4 style="margin: 0;">Sara Khan</h4>
                        <p style="opacity: 0.8; margin: 5px 0;">Islamabad Package</p>
                    </div>
                </div>
                <p style="font-style: italic;">"Best travel service in Pakistan! Highly recommended for family vacations."</p>
            </div>
            
            <div class="testimonial" style="background: rgba(255,255,255,0.1); padding: 20px; border-radius: 15px; backdrop-filter: blur(10px);">
                <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                    <div style="width: 50px; height: 50px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #667eea;">
                        <i class="fas fa-user fa-lg"></i>
                    </div>
                    <div>
                        <h4 style="margin: 0;">Mohammad Bilal</h4>
                        <p style="opacity: 0.8; margin: 5px 0;">Lahore Historical Tour</p>
                    </div>
                </div>
                <p style="font-style: italic;">"Professional service, great prices, and excellent customer support. Will book again!"</p>
            </div>
        </div>
    </div>
@endsection

<style>
    .feature-card {
        padding: 20px;
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }
    
    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.2);
    }
    
    .testimonial {
        transition: all 0.3s ease;
    }
    
    .testimonial:hover {
        transform: translateY(-5px);
        background: rgba(255,255,255,0.2) !important;
    }
</style>