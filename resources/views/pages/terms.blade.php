@extends('layouts.app')

@section('title', 'Terms of Service - Sheet Builder')

@section('content')
<div style="max-width: 56rem; margin: 0 auto; padding: 3rem 1.5rem;">
    <div style="margin-bottom: 3rem;">
        <h1 style="font-weight: 700; font-size: 2.25rem; line-height: 2.5rem; margin-bottom: 1rem; color: var(--text-primary); letter-spacing: -0.025em;">Terms of Service</h1>
        <p style="color: var(--text-secondary); font-size: 0.875rem; margin: 0;">
            Last updated: {{ date('F d, Y') }}
        </p>
    </div>
    
    <div class="card border-0" style="background: white; border-radius: 1rem; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05); border: 1px solid var(--border-color); padding: 2.5rem;">
        <div style="line-height: 1.75; color: var(--text-primary);">
            <section style="margin-bottom: 2.5rem;">
                <h2 style="font-weight: 600; font-size: 1.5rem; margin-bottom: 1rem; color: var(--text-primary);">1. Acceptance of Terms</h2>
                <p style="margin-bottom: 1rem; color: var(--text-secondary);">
                    By accessing and using Sheet Builder, you accept and agree to be bound by the terms and provision of this agreement. If you do not agree to these Terms of Service, please do not use our service.
                </p>
            </section>

            <section style="margin-bottom: 2.5rem;">
                <h2 style="font-weight: 600; font-size: 1.5rem; margin-bottom: 1rem; color: var(--text-primary);">2. Use License</h2>
                <p style="margin-bottom: 1rem; color: var(--text-secondary);">
                    Permission is granted to temporarily use Sheet Builder for personal and commercial purposes. This license shall automatically terminate if you violate any of these restrictions.
                </p>
            </section>

            <section style="margin-bottom: 2.5rem;">
                <h2 style="font-weight: 600; font-size: 1.5rem; margin-bottom: 1rem; color: var(--text-primary);">3. User Accounts</h2>
                <p style="margin-bottom: 1rem; color: var(--text-secondary);">
                    You are responsible for maintaining the confidentiality of your account and password. You agree to accept responsibility for all activities that occur under your account.
                </p>
            </section>

            <section style="margin-bottom: 2.5rem;">
                <h2 style="font-weight: 600; font-size: 1.5rem; margin-bottom: 1rem; color: var(--text-primary);">4. Prohibited Uses</h2>
                <p style="margin-bottom: 1rem; color: var(--text-secondary);">
                    You may not use our service:
                </p>
                <ul style="margin-bottom: 1rem; padding-left: 1.5rem; color: var(--text-secondary);">
                    <li style="margin-bottom: 0.5rem;">For any unlawful purpose or to solicit others to perform unlawful acts</li>
                    <li style="margin-bottom: 0.5rem;">To violate any international, federal, provincial, or state regulations, rules, laws, or local ordinances</li>
                    <li style="margin-bottom: 0.5rem;">To infringe upon or violate our intellectual property rights or the intellectual property rights of others</li>
                    <li style="margin-bottom: 0.5rem;">To harass, abuse, insult, harm, defame, slander, disparage, intimidate, or discriminate</li>
                </ul>
            </section>

            <section style="margin-bottom: 2.5rem;">
                <h2 style="font-weight: 600; font-size: 1.5rem; margin-bottom: 1rem; color: var(--text-primary);">5. Content Ownership</h2>
                <p style="margin-bottom: 1rem; color: var(--text-secondary);">
                    You retain all ownership rights to the content you create using Sheet Builder. By using our service, you grant us a license to store and process your content solely for the purpose of providing the service.
                </p>
            </section>

            <section style="margin-bottom: 2.5rem;">
                <h2 style="font-weight: 600; font-size: 1.5rem; margin-bottom: 1rem; color: var(--text-primary);">6. Service Availability</h2>
                <p style="margin-bottom: 1rem; color: var(--text-secondary);">
                    We strive to provide continuous availability of our service, but we do not guarantee uninterrupted access. We reserve the right to modify, suspend, or discontinue the service at any time.
                </p>
            </section>

            <section style="margin-bottom: 2.5rem;">
                <h2 style="font-weight: 600; font-size: 1.5rem; margin-bottom: 1rem; color: var(--text-primary);">7. Limitation of Liability</h2>
                <p style="margin-bottom: 1rem; color: var(--text-secondary);">
                    In no event shall Sheet Builder, its directors, employees, or agents be liable for any indirect, incidental, special, consequential, or punitive damages resulting from your use of the service.
                </p>
            </section>

            <section style="margin-bottom: 2.5rem;">
                <h2 style="font-weight: 600; font-size: 1.5rem; margin-bottom: 1rem; color: var(--text-primary);">8. Changes to Terms</h2>
                <p style="margin-bottom: 1rem; color: var(--text-secondary);">
                    We reserve the right to modify these terms at any time. We will notify users of any material changes by updating the "Last updated" date of these Terms of Service.
                </p>
            </section>

            <section style="margin-bottom: 2.5rem;">
                <h2 style="font-weight: 600; font-size: 1.5rem; margin-bottom: 1rem; color: var(--text-primary);">9. Contact Information</h2>
                <p style="margin-bottom: 1rem; color: var(--text-secondary);">
                    If you have any questions about these Terms of Service, please contact us.
                </p>
            </section>
        </div>
    </div>
</div>
@endsection

