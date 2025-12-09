@extends('layouts.app')

@section('title', 'Privacy Policy - Sheet Builder')

@section('content')
<div style="max-width: 56rem; margin: 0 auto; padding: 3rem 1.5rem;">
    <div style="margin-bottom: 3rem;">
        <h1 style="font-weight: 700; font-size: 2.25rem; line-height: 2.5rem; margin-bottom: 1rem; color: var(--text-primary); letter-spacing: -0.025em;">Privacy Policy</h1>
        <p style="color: var(--text-secondary); font-size: 0.875rem; margin: 0;">
            Last updated: {{ date('F d, Y') }}
        </p>
    </div>
    
    <div class="card border-0" style="background: white; border-radius: 1rem; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05); border: 1px solid var(--border-color); padding: 2.5rem;">
        <div style="line-height: 1.75; color: var(--text-primary);">
            <section style="margin-bottom: 2.5rem;">
                <h2 style="font-weight: 600; font-size: 1.5rem; margin-bottom: 1rem; color: var(--text-primary);">1. Introduction</h2>
                <p style="margin-bottom: 1rem; color: var(--text-secondary);">
                    Welcome to Sheet Builder. We are committed to protecting your privacy and ensuring the security of your personal information. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you use our service.
                </p>
            </section>

            <section style="margin-bottom: 2.5rem;">
                <h2 style="font-weight: 600; font-size: 1.5rem; margin-bottom: 1rem; color: var(--text-primary);">2. Information We Collect</h2>
                <p style="margin-bottom: 1rem; color: var(--text-secondary);">
                    We collect information that you provide directly to us, including:
                </p>
                <ul style="margin-bottom: 1rem; padding-left: 1.5rem; color: var(--text-secondary);">
                    <li style="margin-bottom: 0.5rem;">Account information (name, email address)</li>
                    <li style="margin-bottom: 0.5rem;">Spreadsheet data and content you create or upload</li>
                    <li style="margin-bottom: 0.5rem;">Usage information and preferences</li>
                </ul>
            </section>

            <section style="margin-bottom: 2.5rem;">
                <h2 style="font-weight: 600; font-size: 1.5rem; margin-bottom: 1rem; color: var(--text-primary);">3. How We Use Your Information</h2>
                <p style="margin-bottom: 1rem; color: var(--text-secondary);">
                    We use the information we collect to:
                </p>
                <ul style="margin-bottom: 1rem; padding-left: 1.5rem; color: var(--text-secondary);">
                    <li style="margin-bottom: 0.5rem;">Provide, maintain, and improve our services</li>
                    <li style="margin-bottom: 0.5rem;">Process your transactions and send related information</li>
                    <li style="margin-bottom: 0.5rem;">Send technical notices and support messages</li>
                    <li style="margin-bottom: 0.5rem;">Respond to your comments and questions</li>
                </ul>
            </section>

            <section style="margin-bottom: 2.5rem;">
                <h2 style="font-weight: 600; font-size: 1.5rem; margin-bottom: 1rem; color: var(--text-primary);">4. Data Security</h2>
                <p style="margin-bottom: 1rem; color: var(--text-secondary);">
                    We implement appropriate technical and organizational security measures to protect your personal information. However, no method of transmission over the Internet or electronic storage is 100% secure.
                </p>
            </section>

            <section style="margin-bottom: 2.5rem;">
                <h2 style="font-weight: 600; font-size: 1.5rem; margin-bottom: 1rem; color: var(--text-primary);">5. Your Rights</h2>
                <p style="margin-bottom: 1rem; color: var(--text-secondary);">
                    You have the right to:
                </p>
                <ul style="margin-bottom: 1rem; padding-left: 1.5rem; color: var(--text-secondary);">
                    <li style="margin-bottom: 0.5rem;">Access and update your personal information</li>
                    <li style="margin-bottom: 0.5rem;">Delete your account and data</li>
                    <li style="margin-bottom: 0.5rem;">Export your data</li>
                    <li style="margin-bottom: 0.5rem;">Opt-out of certain communications</li>
                </ul>
            </section>

            <section style="margin-bottom: 2.5rem;">
                <h2 style="font-weight: 600; font-size: 1.5rem; margin-bottom: 1rem; color: var(--text-primary);">6. Contact Us</h2>
                <p style="margin-bottom: 1rem; color: var(--text-secondary);">
                    If you have any questions about this Privacy Policy, please contact us.
                </p>
            </section>
        </div>
    </div>
</div>
@endsection

