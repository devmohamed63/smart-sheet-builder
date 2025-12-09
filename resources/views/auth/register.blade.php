@extends('layouts.app')

@section('title', 'Create Account - Sheet Builder')

@section('content')
<div class="min-h-screen d-flex align-items-center justify-content-center px-4" style="background: linear-gradient(135deg, #dbeafe 0%, #ffffff 50%, #eef2ff 100%); min-height: calc(100vh - 150px); position: relative; overflow: hidden;">
    <!-- Background decoration -->
    <div style="position: absolute; inset: 0; overflow: hidden; pointer-events: none;">
        <div style="position: absolute; top: 25%; right: -5rem; width: 18rem; height: 18rem; background: #e0e7ff; border-radius: 50%; opacity: 0.2; filter: blur(64px);"></div>
        <div style="position: absolute; bottom: 25%; left: -5rem; width: 24rem; height: 24rem; background: #bfdbfe; border-radius: 50%; opacity: 0.2; filter: blur(64px);"></div>
    </div>

    <div class="w-100" style="max-width: 28rem; position: relative; z-index: 1;">
        <div style="background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); border-radius: 1rem; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1); border: 1px solid var(--border-color); padding: 2.5rem;">
            <div class="d-flex justify-content-center mb-4">
                <div style="width: 4rem; height: 4rem; border-radius: 1rem; background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%); display: flex; align-items: center; justify-content: center; box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.2), 0 4px 6px -4px rgba(37, 99, 235, 0.1);">
                    <i class="bi bi-table text-white" style="font-size: 2rem;"></i>
                </div>
            </div>
            
            <div class="text-center mb-4">
                <h2 style="color: var(--text-primary); font-weight: 700; font-size: 1.5rem; margin-bottom: 0.5rem;">Create an account</h2>
                <p style="color: var(--text-secondary); font-size: 0.875rem;">Get started with Sheet Builder today</p>
            </div>
            
            <form action="{{ route('register') }}" method="POST" style="margin-bottom: 0;">
                @csrf

                <div style="margin-bottom: 1.25rem;">
                    <label for="name" style="display: block; margin-bottom: 0.5rem; font-size: 0.875rem; color: var(--text-primary); font-weight: 500;">
                        Full Name
                    </label>
                    <input type="text" 
                           class="form-control @error('name') is-invalid @enderror" 
                           id="name" 
                           name="name" 
                           value="{{ old('name') }}" 
                           placeholder="Enter your full name"
                           required 
                           autofocus
                           style="width: 100%; padding: 0.75rem 1rem; border: 1px solid var(--border-color); border-radius: 0.5rem; background: white; color: var(--text-primary); font-size: 0.875rem; transition: all 0.2s; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);">
                    @error('name')
                        <div class="invalid-feedback d-block" style="margin-top: 0.375rem; font-size: 0.875rem; color: var(--danger-color);">{{ $message }}</div>
                    @enderror
                </div>

                <div style="margin-bottom: 1.25rem;">
                    <label for="email" style="display: block; margin-bottom: 0.5rem; font-size: 0.875rem; color: var(--text-primary); font-weight: 500;">
                        Email
                    </label>
                    <input type="email" 
                           class="form-control @error('email') is-invalid @enderror" 
                           id="email" 
                           name="email" 
                           value="{{ old('email') }}" 
                           placeholder="Enter your email"
                           required
                           style="width: 100%; padding: 0.75rem 1rem; border: 1px solid var(--border-color); border-radius: 0.5rem; background: white; color: var(--text-primary); font-size: 0.875rem; transition: all 0.2s; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);">
                    @error('email')
                        <div class="invalid-feedback d-block" style="margin-top: 0.375rem; font-size: 0.875rem; color: var(--danger-color);">{{ $message }}</div>
                    @enderror
                </div>

                <div style="margin-bottom: 1.25rem;">
                    <label for="password" style="display: block; margin-bottom: 0.5rem; font-size: 0.875rem; color: var(--text-primary); font-weight: 500;">
                        Password
                    </label>
                    <div class="input-group" style="display: flex; align-items: stretch;">
                        <input type="password" 
                               class="form-control @error('password') is-invalid @enderror" 
                               id="password" 
                               name="password" 
                               placeholder="Create a password"
                               required
                               style="flex: 1; padding: 0.75rem 1rem; border: 1px solid var(--border-color); border-right: none; border-radius: 0.5rem 0 0 0.5rem; background: white; color: var(--text-primary); font-size: 0.875rem; transition: all 0.2s; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);">
                        <button class="btn btn-outline-secondary" type="button" id="togglePassword" style="border-radius: 0 0.5rem 0.5rem 0; border: 1px solid var(--border-color); border-left: none; background: white; padding: 0.75rem 1rem; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-eye" id="passwordIcon"></i>
                        </button>
                    </div>
                    <small style="display: block; margin-top: 0.375rem; font-size: 0.875rem; color: var(--text-secondary);">Password must be at least 6 characters</small>
                    @error('password')
                        <div class="invalid-feedback d-block" style="margin-top: 0.375rem; font-size: 0.875rem; color: var(--danger-color);">{{ $message }}</div>
                    @enderror
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label for="password_confirmation" style="display: block; margin-bottom: 0.5rem; font-size: 0.875rem; color: var(--text-primary); font-weight: 500;">
                        Confirm Password
                    </label>
                    <div class="input-group" style="display: flex; align-items: stretch;">
                        <input type="password" 
                               class="form-control" 
                               id="password_confirmation" 
                               name="password_confirmation" 
                               placeholder="Confirm your password"
                               required
                               style="flex: 1; padding: 0.75rem 1rem; border: 1px solid var(--border-color); border-right: none; border-radius: 0.5rem 0 0 0.5rem; background: white; color: var(--text-primary); font-size: 0.875rem; transition: all 0.2s; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);">
                        <button class="btn btn-outline-secondary" type="button" id="togglePasswordConfirmation" style="border-radius: 0 0.5rem 0.5rem 0; border: 1px solid var(--border-color); border-left: none; background: white; padding: 0.75rem 1rem; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-eye" id="passwordConfirmationIcon"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 mb-3" style="padding: 0.875rem; border-radius: 0.5rem; font-weight: 500; background: var(--primary-color); border: none; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05); transition: all 0.2s;">
                    <span class="btn-text">Create Account</span>
                </button>
            </form>
            
            <div style="margin-top: 2rem; text-align: center;">
                <span style="font-size: 0.875rem; color: var(--text-secondary);">
                    Already have an account?
                </span>
                <a href="{{ route('login') }}" style="font-size: 0.875rem; color: var(--primary-color); text-decoration: none; font-weight: 500; margin-left: 0.25rem;">
                    Sign in
                </a>
            </div>
        </div>

        <p class="text-center mt-4" style="font-size: 0.875rem; color: var(--text-secondary);">
            By creating an account, you agree to our Terms of Service and Privacy Policy
        </p>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle password visibility
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');
        const passwordIcon = document.getElementById('passwordIcon');
        
        togglePassword.addEventListener('click', function() {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            
            if (type === 'text') {
                passwordIcon.classList.remove('bi-eye');
                passwordIcon.classList.add('bi-eye-slash');
            } else {
                passwordIcon.classList.remove('bi-eye-slash');
                passwordIcon.classList.add('bi-eye');
            }
        });
        
        // Toggle password confirmation visibility
        const togglePasswordConfirmation = document.getElementById('togglePasswordConfirmation');
        const passwordConfirmation = document.getElementById('password_confirmation');
        const passwordConfirmationIcon = document.getElementById('passwordConfirmationIcon');
        
        togglePasswordConfirmation.addEventListener('click', function() {
            const type = passwordConfirmation.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordConfirmation.setAttribute('type', type);
            
            if (type === 'text') {
                passwordConfirmationIcon.classList.remove('bi-eye');
                passwordConfirmationIcon.classList.add('bi-eye-slash');
            } else {
                passwordConfirmationIcon.classList.remove('bi-eye-slash');
                passwordConfirmationIcon.classList.add('bi-eye');
            }
        });
    });
</script>
@endpush
