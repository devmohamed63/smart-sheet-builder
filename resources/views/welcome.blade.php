@extends('layouts.app')

@section('title', 'Sheet Builder - Home')

@section('content')
<!-- Hero Section -->
<section class="position-relative overflow-hidden" style="background: linear-gradient(135deg, #dbeafe 0%, #ffffff 50%, #eef2ff 100%);">
    <!-- Background Decorations -->
    <div class="position-absolute" style="inset: 0; overflow: hidden; pointer-events: none;">
        <div class="position-absolute" style="top: -10rem; right: -10rem; width: 20rem; height: 20rem; background: #bfdbfe; border-radius: 50%; opacity: 0.2; filter: blur(64px);"></div>
        <div class="position-absolute" style="top: 50%; left: -10rem; width: 24rem; height: 24rem; background: #e0e7ff; border-radius: 50%; opacity: 0.2; filter: blur(64px);"></div>
    </div>

    <div class="container position-relative" style="max-width: 80rem; padding: 6rem 1.5rem;">
        <div class="text-center" style="max-width: 56rem; margin: 0 auto;">
            <!-- Badge -->
            <div class="d-inline-flex align-items-center gap-2 px-4 py-2 mb-4" style="background: #dbeafe; border: 1px solid #bfdbfe; border-radius: 9999px;">
                <span style="width: 0.5rem; height: 0.5rem; background: #2563eb; border-radius: 50%; animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;"></span>
                <span style="font-size: 0.875rem; color: #1e40af;">Modern spreadsheet management</span>
            </div>

            <!-- Heading -->
            <h1 style="font-size: 3rem; line-height: 1.2; font-weight: 700; margin-bottom: 1.5rem; color: var(--text-primary); letter-spacing: -0.025em; display: flex; flex-direction: column; align-items: center;">
                <span>Build and Manage</span>
                <span style="background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                    Your Spreadsheets
                </span>
            </h1>
            
            <p style="font-size: 1.25rem; color: var(--text-secondary); margin-bottom: 2.5rem; max-width: 42rem; margin-left: auto; margin-right: auto; line-height: 1.75;">
                Create, edit, and export professional spreadsheets with ease. 
                A powerful platform designed for teams and individuals.
            </p>

            <!-- CTA Buttons -->
            <div class="d-flex flex-column flex-sm-row align-items-center justify-content-center gap-3" style="margin-bottom: 4rem;">
                @auth
                    <a href="{{ route('sheets.index') }}" class="btn btn-primary btn-lg d-flex align-items-center gap-2" style="box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.2), 0 4px 6px -4px rgba(37, 99, 235, 0.1); border-radius: 0.5rem; padding: 0.875rem 1.5rem; font-weight: 500;">
                        Go to My Sheets
                        <i class="bi bi-arrow-right"></i>
                    </a>
                @else
                    <a href="{{ route('register') }}" class="btn btn-primary btn-lg d-flex align-items-center gap-2" style="box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.2), 0 4px 6px -4px rgba(37, 99, 235, 0.1); border-radius: 0.5rem; padding: 0.875rem 1.5rem; font-weight: 500;">
                        Get Started Free
                        <i class="bi bi-arrow-right"></i>
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg" style="border-radius: 0.5rem; padding: 0.875rem 1.5rem; font-weight: 500; border: 2px solid var(--primary-color); color: var(--primary-color); background: transparent;">
                        Sign In
                    </a>
                @endauth
            </div>

            <!-- Feature Preview Card -->
            <div class="position-relative" style="transition: all 0.3s; margin-top: 2rem;">
                <div class="position-absolute" style="inset: 0; background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%); border-radius: 1rem; filter: blur(24px); opacity: 0.2; transition: opacity 0.3s;"></div>
                <div class="position-relative bg-white rounded-3 shadow-lg p-4" style="border: 1px solid var(--border-color); border-radius: 1rem; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); padding: 1rem !important;">
                    <div style="aspect-ratio: 16/9; background: linear-gradient(135deg, #dbeafe 0%, #ffffff 50%, #eef2ff 100%); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; overflow: hidden; position: relative;">
                        <!-- Grid Pattern -->
                        <div class="position-absolute" style="inset: 0; opacity: 0.1;">
                            <div class="d-grid" style="grid-template-columns: repeat(8, 1fr); grid-template-rows: repeat(6, 1fr); height: 100%; width: 100%; gap: 1px;">
                                @for($i = 0; $i < 48; $i++)
                                    <div style="border: 1px solid #cbd5e1;"></div>
                                @endfor
                            </div>
                        </div>
                        <i class="bi bi-table" style="font-size: 6rem; color: var(--primary-color); opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-5 bg-white" style="border-top: 1px solid var(--border-color); border-bottom: 1px solid var(--border-color); padding: 3rem 0 !important;">
    <div class="container" style="max-width: 80rem; padding: 0 1.5rem;">
        <div class="row g-4 text-center">
            <div class="col-6 col-md-3">
                <div style="font-size: 1.875rem; margin-bottom: 0.5rem; color: var(--primary-color); font-weight: 700;">10K+</div>
                <div style="font-size: 0.875rem; color: var(--text-secondary);">Active Users</div>
            </div>
            <div class="col-6 col-md-3">
                <div style="font-size: 1.875rem; margin-bottom: 0.5rem; color: var(--primary-color); font-weight: 700;">50K+</div>
                <div style="font-size: 0.875rem; color: var(--text-secondary);">Sheets Created</div>
            </div>
            <div class="col-6 col-md-3">
                <div style="font-size: 1.875rem; margin-bottom: 0.5rem; color: var(--primary-color); font-weight: 700;">99.9%</div>
                <div style="font-size: 0.875rem; color: var(--text-secondary);">Uptime</div>
            </div>
            <div class="col-6 col-md-3">
                <div style="font-size: 1.875rem; margin-bottom: 0.5rem; color: var(--primary-color); font-weight: 700;">24/7</div>
                <div style="font-size: 0.875rem; color: var(--text-secondary);">Support</div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5" style="background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%); padding: 6rem 0 !important;">
    <div class="container" style="max-width: 80rem; padding: 0 1.5rem;">
        <div class="text-center" style="margin-bottom: 4rem;">
            <h2 style="font-weight: 700; font-size: 1.875rem; line-height: 2.25rem; margin-bottom: 1rem; color: var(--text-primary); letter-spacing: -0.025em;">
                Everything You Need to Manage Your Data
            </h2>
            <p style="font-size: 1.125rem; color: var(--text-secondary); max-width: 42rem; margin: 0 auto; line-height: 1.75;">
                Powerful features designed to streamline your workflow and boost productivity
            </p>
        </div>

        <div class="row g-4">
            @php
                $features = [
                    ['icon' => 'bi-lightning-charge', 'title' => 'Lightning Fast', 'description' => 'Create and edit spreadsheets in seconds with our intuitive drag-and-drop interface', 'color' => 'linear-gradient(135deg, #facc15 0%, #f97316 100%)'],
                    ['icon' => 'bi-download', 'title' => 'Export Anywhere', 'description' => 'Download your data as Excel files ready to use in any application or platform', 'color' => 'linear-gradient(135deg, #4ade80 0%, #10b981 100%)'],
                    ['icon' => 'bi-shield-check', 'title' => 'Secure & Private', 'description' => 'Your data is protected with enterprise-grade security and end-to-end encryption', 'color' => 'linear-gradient(135deg, #60a5fa 0%, #4f46e5 100%)'],
                    ['icon' => 'bi-people', 'title' => 'Multi-User System', 'description' => 'Each user has their own secure workspace with unlimited personal sheets', 'color' => 'linear-gradient(135deg, #a78bfa 0%, #ec4899 100%)'],
                    ['icon' => 'bi-table', 'title' => 'Custom Columns', 'description' => 'Define your own columns and structure your data exactly the way you need', 'color' => 'linear-gradient(135deg, #22d3ee 0%, #2563eb 100%)'],
                    ['icon' => 'bi-bar-chart', 'title' => 'Easy Management', 'description' => 'View, edit, and organize all your sheets from one beautiful dashboard', 'color' => 'linear-gradient(135deg, #fb7185 0%, #ef4444 100%)'],
                ];
            @endphp
            @foreach($features as $index => $feature)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm position-relative" style="background: white; border-radius: 1rem; border: 1px solid var(--border-color); padding: 2rem; transition: all 0.3s; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05); z-index: 1;">
                        <div style="width: 3.5rem; height: 3.5rem; border-radius: 0.75rem; background: {{ $feature['color'] }}; display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem; transition: transform 0.3s; position: relative; z-index: 2;">
                            <i class="{{ $feature['icon'] }} text-white" style="font-size: 1.75rem; position: relative; z-index: 3;"></i>
                        </div>
                        <h3 style="font-weight: 600; font-size: 1.125rem; line-height: 1.75rem; margin-bottom: 0.75rem; color: var(--text-primary); position: relative; z-index: 2;">{{ $feature['title'] }}</h3>
                        <p style="color: var(--text-secondary); line-height: 1.625; margin: 0; position: relative; z-index: 2;">{{ $feature['description'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Benefits Section -->
<section class="py-5 bg-white" style="padding: 6rem 0 !important;">
    <div class="container" style="max-width: 80rem; padding: 0 1.5rem;">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <h2 style="font-weight: 700; font-size: 1.875rem; line-height: 2.25rem; margin-bottom: 1.5rem; color: var(--text-primary); letter-spacing: -0.025em;">
                    Why Choose Sheet Builder?
                </h2>
                <p style="font-size: 1.125rem; color: var(--text-secondary); margin-bottom: 2rem; line-height: 1.75;">
                    We've built the most intuitive and powerful spreadsheet management tool 
                    to help you focus on what matters most - your data.
                </p>
                
                <div class="d-flex flex-column gap-3">
                    @php
                        $benefits = [
                            'No credit card required to get started',
                            'Unlimited sheets and data storage',
                            'Real-time collaboration features',
                            'Advanced export and import options',
                            'Mobile responsive design',
                            'Dedicated customer support'
                        ];
                    @endphp
                    @foreach($benefits as $benefit)
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-check-circle-fill text-success" style="font-size: 1.5rem; flex-shrink: 0; color: #10b981;"></i>
                            <span style="color: var(--text-secondary); line-height: 1.5;">{{ $benefit }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="col-lg-6 position-relative">
                <div class="position-absolute" style="inset: 0; background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%); border-radius: 1rem; filter: blur(32px); opacity: 0.1;"></div>
                <div class="position-relative bg-white rounded-3 p-5" style="background: linear-gradient(135deg, #dbeafe 0%, #eef2ff 100%); border: 1px solid var(--border-color); border-radius: 1rem; padding: 3rem !important;">
                    <div class="row g-3">
                        @for($i = 1; $i <= 4; $i++)
                            <div class="col-6">
                                <div class="bg-white rounded-2 p-4 shadow-sm" style="border: 1px solid var(--border-color); border-radius: 0.75rem; padding: 1.5rem !important; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);">
                                    <div class="h-3 bg-gray-200 rounded mb-3" style="height: 0.75rem; background: #e5e7eb; border-radius: 0.25rem; margin-bottom: 0.75rem;"></div>
                                    <div class="h-2 bg-gray-100 rounded mb-2" style="height: 0.5rem; background: #f3f4f6; border-radius: 0.25rem; margin-bottom: 0.5rem;"></div>
                                    <div class="h-2 bg-gray-100 rounded" style="height: 0.5rem; background: #f3f4f6; border-radius: 0.25rem; width: 66.666667%;"></div>
                                </div>
                            </div>
                        @endfor
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="position-relative overflow-hidden" style="padding: 6rem 0; min-height: 500px; background: linear-gradient(135deg, #2563eb 0%, #1e40af 50%, #312e81 100%);">
    <div class="position-absolute" style="inset: 0; opacity: 0.1; z-index: 1;">
        <div class="position-absolute" style="top: 0; left: 25%; width: 24rem; height: 24rem; background: white; border-radius: 50%; filter: blur(64px);"></div>
        <div class="position-absolute" style="bottom: 0; right: 25%; width: 24rem; height: 24rem; background: white; border-radius: 50%; filter: blur(64px);"></div>
    </div>
    
    <div class="container position-relative text-center" style="max-width: 56rem; padding: 0 1.5rem; z-index: 2;">
        <h2 class="text-white mb-4" style="font-weight: 700; font-size: 1.875rem; line-height: 2.25rem;">Ready to Get Started?</h2>
        <p class="text-white mb-5" style="font-size: 1.25rem; color: #bfdbfe; max-width: 42rem; margin: 0 auto 2.5rem; line-height: 1.75;">
            Join thousands of users managing their data efficiently with Sheet Builder. 
            Start building your first spreadsheet today.
        </p>
        
        <div class="d-flex flex-column flex-sm-row align-items-center justify-content-center gap-3">
            @auth
                <a href="{{ route('sheets.index') }}" class="btn btn-light btn-lg d-flex align-items-center gap-2" style="background: white; color: #2563eb; border: none; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1); border-radius: 0.5rem; padding: 0.875rem 1.5rem; font-weight: 500;">
                    Go to My Sheets
                    <i class="bi bi-arrow-right"></i>
                </a>
            @else
                <a href="{{ route('register') }}" class="btn btn-light btn-lg d-flex align-items-center gap-2" style="background: white; color: #2563eb; border: none; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1); border-radius: 0.5rem; padding: 0.875rem 1.5rem; font-weight: 500;">
                    Create Free Account
                    <i class="bi bi-arrow-right"></i>
                </a>
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg" style="border: 2px solid white; color: white; border-radius: 0.5rem; padding: 0.875rem 1.5rem; font-weight: 500; background: transparent;">
                    Sign In
                </a>
            @endauth
        </div>

        <div class="mt-4" style="color: #bfdbfe; font-size: 0.875rem;">
            No credit card required • Free forever plan available
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    @media (min-width: 1024px) {
        section:first-of-type .container {
            padding: 8rem 1.5rem !important;
        }
    }
    
    @media (min-width: 1024px) {
        section:first-of-type h1 {
            font-size: 3.75rem !important;
            line-height: 1.2 !important;
        }
    }
    
    .card:hover {
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1) !important;
        border-color: #cbd5e1 !important;
        transform: translateY(-4px);
    }
    
    .card:hover > div:first-child {
        transform: scale(1.05);
    }
    
    .position-relative:hover .position-absolute:first-child {
        opacity: 0.3 !important;
    }
</style>
@endpush
