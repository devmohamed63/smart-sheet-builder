@extends('layouts.app')

@section('title', 'Cookie Policy - Sheet Builder')

@section('content')
<div style="max-width: 56rem; margin: 0 auto; padding: 3rem 1.5rem;">
    <div style="margin-bottom: 3rem;">
        <h1 style="font-weight: 700; font-size: 2.25rem; line-height: 2.5rem; margin-bottom: 1rem; color: var(--text-primary); letter-spacing: -0.025em;">Cookie Policy</h1>
        <p style="color: var(--text-secondary); font-size: 0.875rem; margin: 0;">
            Last updated: {{ date('F d, Y') }}
        </p>
    </div>
    
    <div class="card border-0" style="background: white; border-radius: 1rem; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05); border: 1px solid var(--border-color); padding: 2.5rem;">
        <div style="line-height: 1.75; color: var(--text-primary);">
            <section style="margin-bottom: 2.5rem;">
                <h2 style="font-weight: 600; font-size: 1.5rem; margin-bottom: 1rem; color: var(--text-primary);">1. What Are Cookies</h2>
                <p style="margin-bottom: 1rem; color: var(--text-secondary);">
                    Cookies are small text files that are placed on your computer or mobile device when you visit a website. They are widely used to make websites work more efficiently and provide information to the website owners.
                </p>
            </section>

            <section style="margin-bottom: 2.5rem;">
                <h2 style="font-weight: 600; font-size: 1.5rem; margin-bottom: 1rem; color: var(--text-primary);">2. How We Use Cookies</h2>
                <p style="margin-bottom: 1rem; color: var(--text-secondary);">
                    Sheet Builder uses cookies for the following purposes:
                </p>
                <ul style="margin-bottom: 1rem; padding-left: 1.5rem; color: var(--text-secondary);">
                    <li style="margin-bottom: 0.5rem;"><strong>Authentication:</strong> To keep you logged in and maintain your session</li>
                    <li style="margin-bottom: 0.5rem;"><strong>Preferences:</strong> To remember your settings and preferences</li>
                    <li style="margin-bottom: 0.5rem;"><strong>Security:</strong> To protect against unauthorized access and ensure security</li>
                    <li style="margin-bottom: 0.5rem;"><strong>Analytics:</strong> To understand how you use our service and improve it</li>
                </ul>
            </section>

            <section style="margin-bottom: 2.5rem;">
                <h2 style="font-weight: 600; font-size: 1.5rem; margin-bottom: 1rem; color: var(--text-primary);">3. Types of Cookies We Use</h2>
                
                <div style="margin-bottom: 1.5rem;">
                    <h3 style="font-weight: 600; font-size: 1.125rem; margin-bottom: 0.75rem; color: var(--text-primary);">Essential Cookies</h3>
                    <p style="margin-bottom: 1rem; color: var(--text-secondary);">
                        These cookies are necessary for the website to function properly. They enable core functionality such as security, network management, and accessibility.
                    </p>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <h3 style="font-weight: 600; font-size: 1.125rem; margin-bottom: 0.75rem; color: var(--text-primary);">Functional Cookies</h3>
                    <p style="margin-bottom: 1rem; color: var(--text-secondary);">
                        These cookies allow the website to remember choices you make and provide enhanced, personalized features.
                    </p>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <h3 style="font-weight: 600; font-size: 1.125rem; margin-bottom: 0.75rem; color: var(--text-primary);">Analytics Cookies</h3>
                    <p style="margin-bottom: 1rem; color: var(--text-secondary);">
                        These cookies help us understand how visitors interact with our website by collecting and reporting information anonymously.
                    </p>
                </div>
            </section>

            <section style="margin-bottom: 2.5rem;">
                <h2 style="font-weight: 600; font-size: 1.5rem; margin-bottom: 1rem; color: var(--text-primary);">4. Managing Cookies</h2>
                <p style="margin-bottom: 1rem; color: var(--text-secondary);">
                    You can control and manage cookies in various ways. Please keep in mind that removing or blocking cookies can impact your user experience and parts of our website may no longer be fully accessible.
                </p>
                <p style="margin-bottom: 1rem; color: var(--text-secondary);">
                    Most browsers automatically accept cookies, but you can modify your browser settings to decline cookies if you prefer. You can also delete cookies that have already been set.
                </p>
            </section>

            <section style="margin-bottom: 2.5rem;">
                <h2 style="font-weight: 600; font-size: 1.5rem; margin-bottom: 1rem; color: var(--text-primary);">5. Third-Party Cookies</h2>
                <p style="margin-bottom: 1rem; color: var(--text-secondary);">
                    In addition to our own cookies, we may also use various third-party cookies to report usage statistics of the service and deliver advertisements.
                </p>
            </section>

            <section style="margin-bottom: 2.5rem;">
                <h2 style="font-weight: 600; font-size: 1.5rem; margin-bottom: 1rem; color: var(--text-primary);">6. Updates to This Policy</h2>
                <p style="margin-bottom: 1rem; color: var(--text-secondary);">
                    We may update this Cookie Policy from time to time. We will notify you of any changes by posting the new Cookie Policy on this page and updating the "Last updated" date.
                </p>
            </section>

            <section style="margin-bottom: 2.5rem;">
                <h2 style="font-weight: 600; font-size: 1.5rem; margin-bottom: 1rem; color: var(--text-primary);">7. Contact Us</h2>
                <p style="margin-bottom: 1rem; color: var(--text-secondary);">
                    If you have any questions about our use of cookies, please contact us.
                </p>
            </section>
        </div>
    </div>
</div>
@endsection

