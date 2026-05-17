@extends('layouts.app')

@section('content')
    <div class="card" style="border-left: 5px solid #667eea;">
        <h1 style="color: #667eea; display: flex; align-items: center; gap: 15px;">
            <i class="fas fa-tachometer-alt"></i> Admin Dashboard
        </h1>
        <p style="color: #666;">Welcome back, Admin! Here's what's happening with your travel booking system.</p>
    </div>

    <!-- Stats Cards -->
    <div class="dashboard-stats">
        <div class="stat-card">
            <i class="fas fa-suitcase fa-3x" style="opacity: 0.8;"></i>
            <h3>Total Packages</h3>
            <div class="stat-number">{{ $totalPackages }}</div>
            <p style="opacity: 0.9; margin-top: 10px;">Active tour packages</p>
        </div>
        
        <div class="stat-card">
            <i class="fas fa-calendar-check fa-3x" style="opacity: 0.8;"></i>
            <h3>Total Bookings</h3>
            <div class="stat-number">{{ $totalBookings }}</div>
            <p style="opacity: 0.9; margin-top: 10px;">All time bookings</p>
        </div>
        
        <div class="stat-card">
            <i class="fas fa-users fa-3x" style="opacity: 0.8;"></i>
            <h3>Total Users</h3>
            <div class="stat-number">{{ $totalUsers }}</div>
            <p style="opacity: 0.9; margin-top: 10px;">Registered users</p>
        </div>
        
        <div class="stat-card">
            <i class="fas fa-money-bill-wave fa-3x" style="opacity: 0.8;"></i>
            <h3>Revenue</h3>
            <div class="stat-number">Rs. {{ number_format($totalBookings * 15000, 2) }}</div>
            <p style="opacity: 0.9; margin-top: 10px;">Estimated revenue</p>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="card">
        <h2 style="color: #42e695; margin-bottom: 25px;">
            <i class="fas fa-bolt"></i> Quick Actions
        </h2>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
            <a href="/admin/packages/create" class="btn btn-success" style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 150px;">
                <i class="fas fa-plus-circle fa-3x" style="margin-bottom: 15px;"></i>
                <span>Add New Package</span>
            </a>
            
            <a href="/admin/packages" class="btn btn-primary" style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 150px;">
                <i class="fas fa-suitcase fa-3x" style="margin-bottom: 15px;"></i>
                <span>Manage Packages</span>
            </a>
            
            <a href="/admin/bookings" class="btn" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; display: flex; flex-direction: column; align-items: center; justify-content: center; height: 150px;">
                <i class="fas fa-list fa-3x" style="margin-bottom: 15px;"></i>
                <span>View All Bookings</span>
            </a>
            
            <a href="/packages" class="btn btn-secondary" style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 150px;">
                <i class="fas fa-eye fa-3x" style="margin-bottom: 15px;"></i>
                <span>View Website</span>
            </a>
        </div>
    </div>

    <!-- Recent Bookings -->
    <div class="card">
        <h2 style="color: #ff6b6b; margin-bottom: 25px; display: flex; align-items: center; justify-content: space-between;">
            <span><i class="fas fa-history"></i> Recent Bookings</span>
            <a href="/admin/bookings" class="btn btn-primary" style="font-size: 0.9rem; padding: 8px 15px;">
                <i class="fas fa-external-link-alt"></i> View All
            </a>
        </h2>
        
        @if($recentBookings->isEmpty())
            <div class="alert alert-info" style="text-align: center;">
                <i class="fas fa-info-circle"></i> No bookings yet.
            </div>
        @else
            <div style="overflow-x: auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Booking ID</th>
                            <th>Customer</th>
                            <th>Package</th>
                            <th>Booking Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentBookings as $booking)
                        <tr>
                            <td><strong>#{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</strong></td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <div style="width: 35px; height: 35px; background: #667eea; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white;">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div>
                                        <div style="font-weight: 600;">{{ $booking->user->name }}</div>
                                        <div style="font-size: 0.9rem; color: #666;">{{ $booking->user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div style="font-weight: 600; color: #667eea;">{{ $booking->package->name }}</div>
                                <div style="font-size: 0.9rem; color: #666;">{{ $booking->package->destination }}</div>
                            </td>
                            <td>
                                <div style="font-weight: 600;">{{ $booking->booking_date }}</div>
                                <div style="font-size: 0.9rem; color: #666;">{{ $booking->created_at->format('h:i A') }}</div>
                            </td>
                            <td style="font-weight: bold; color: #e74c3c;">
                                Rs. {{ number_format($booking->total_amount, 2) }}
                            </td>
                            <td>
                                @if($booking->status == 'confirmed')
                                    <span class="status-badge status-confirmed">
                                        <i class="fas fa-check-circle"></i> Confirmed
                                    </span>
                                @elseif($booking->status == 'pending')
                                    <span class="status-badge status-pending">
                                        <i class="fas fa-clock"></i> Pending
                                    </span>
                                @else
                                    <span class="status-badge status-cancelled">
                                        <i class="fas fa-times-circle"></i> Cancelled
                                    </span>
                                @endif
                            </td>
                            <td>
                                <form method="POST" action="/admin/bookings/{{ $booking->id }}/status" style="display: flex; gap: 5px;">
                                    @csrf
                                    <select name="status" onchange="this.form.submit()" 
                                            style="padding: 6px 10px; border-radius: 5px; border: 1px solid #ddd; background: white;">
                                        <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="confirmed" {{ $booking->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                        <option value="cancelled" {{ $booking->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- System Overview -->
    <div class="card">
        <h2 style="color: #764ba2; margin-bottom: 25px;">
            <i class="fas fa-chart-line"></i> System Overview
        </h2>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
            <div>
                <h3 style="color: #555; margin-bottom: 15px;">
                    <i class="fas fa-chart-pie"></i> Booking Status
                </h3>
                <div style="background: #f8f9fa; padding: 20px; border-radius: 10px;">
                    <div style="margin-bottom: 15px;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                            <span>Confirmed</span>
                            <span style="font-weight: bold;">70%</span>
                        </div>
                        <div style="height: 10px; background: #e0e0e0; border-radius: 5px; overflow: hidden;">
                            <div style="width: 70%; height: 100%; background: #42e695;"></div>
                        </div>
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                            <span>Pending</span>
                            <span style="font-weight: bold;">20%</span>
                        </div>
                        <div style="height: 10px; background: #e0e0e0; border-radius: 5px; overflow: hidden;">
                            <div style="width: 20%; height: 100%; background: #ffd166;"></div>
                        </div>
                    </div>
                    
                    <div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                            <span>Cancelled</span>
                            <span style="font-weight: bold;">10%</span>
                        </div>
                        <div style="height: 10px; background: #e0e0e0; border-radius: 5px; overflow: hidden;">
                            <div style="width: 10%; height: 100%; background: #ff6b6b;"></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div>
                <h3 style="color: #555; margin-bottom: 15px;">
                    <i class="fas fa-chart-bar"></i> Recent Activity
                </h3>
                <div style="background: #f8f9fa; padding: 20px; border-radius: 10px;">
                    @php
                        $activities = [
                            ['icon' => 'fas fa-user-plus', 'text' => 'New user registration', 'time' => '2 hours ago', 'color' => '#42e695'],
                            ['icon' => 'fas fa-suitcase', 'text' => 'New package added', 'time' => '4 hours ago', 'color' => '#667eea'],
                            ['icon' => 'fas fa-calendar-check', 'text' => 'Booking confirmed', 'time' => '6 hours ago', 'color' => '#ff6b6b'],
                            ['icon' => 'fas fa-money-bill-wave', 'text' => 'Payment received', 'time' => '1 day ago', 'color' => '#f093fb'],
                        ];
                    @endphp
                    
                    @foreach($activities as $activity)
                    <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #e0e0e0;">
                        <div style="width: 40px; height: 40px; background: {{ $activity['color'] }}; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="{{ $activity['icon'] }}" style="color: white;"></i>
                        </div>
                        <div style="flex: 1;">
                            <div style="font-weight: 600;">{{ $activity['text'] }}</div>
                            <div style="font-size: 0.9rem; color: #666;">{{ $activity['time'] }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection

<style>
    .stat-card {
        text-align: center;
        cursor: pointer;
    }
    
    .stat-card:hover .stat-number {
        transform: scale(1.1);
    }
    
    .stat-number {
        transition: transform 0.3s ease;
    }
</style>
