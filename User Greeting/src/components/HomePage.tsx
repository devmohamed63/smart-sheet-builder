import React from 'react';
import { Navigation } from './Navigation';
import { Button } from './ui/Button';
import { FileSpreadsheet, Zap, Shield, Download, Users, BarChart3, CheckCircle, ArrowRight } from 'lucide-react';

interface HomePageProps {
  userName?: string;
  isLoggedIn: boolean;
  onLogin: () => void;
  onRegister: () => void;
  onLogout: () => void;
  onGetStarted: () => void;
}

export function HomePage({
  userName,
  isLoggedIn,
  onLogin,
  onRegister,
  onLogout,
  onGetStarted,
}: HomePageProps) {
  return (
    <div className="min-h-screen bg-white">
      <Navigation 
        userName={userName} 
        onLogout={onLogout} 
        onNavigateHome={() => {}}
        isHomePage={true}
        onLogin={onLogin}
        onRegister={onRegister}
        isLoggedIn={isLoggedIn}
      />

      {/* Hero Section */}
      <section className="relative overflow-hidden bg-gradient-to-br from-blue-50 via-white to-indigo-50">
        {/* Background Decorations */}
        <div className="absolute inset-0 overflow-hidden pointer-events-none">
          <div className="absolute -top-40 -right-40 w-80 h-80 bg-blue-100 rounded-full opacity-20 blur-3xl"></div>
          <div className="absolute top-1/2 -left-40 w-96 h-96 bg-indigo-100 rounded-full opacity-20 blur-3xl"></div>
        </div>

        <div className="relative max-w-7xl mx-auto px-6 py-24 lg:py-32">
          <div className="text-center max-w-4xl mx-auto">
            {/* Badge */}
            <div className="inline-flex items-center gap-2 px-4 py-2 bg-blue-50 border border-blue-100 rounded-full mb-8">
              <span className="w-2 h-2 bg-blue-500 rounded-full animate-pulse"></span>
              <span className="text-sm text-blue-700">Modern spreadsheet management</span>
            </div>

            {/* Heading */}
            <h1 className="text-5xl lg:text-6xl mb-6 text-[var(--color-text-primary)]">
              Build and Manage
              <br />
              <span className="bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">
                Your Spreadsheets
              </span>
            </h1>
            
            <p className="text-xl text-[var(--color-text-secondary)] mb-10 max-w-2xl mx-auto">
              Create, edit, and export professional spreadsheets with ease. 
              A powerful platform designed for teams and individuals.
            </p>

            {/* CTA Buttons */}
            <div className="flex flex-col sm:flex-row items-center justify-center gap-4 mb-16">
              {isLoggedIn ? (
                <Button size="lg" onClick={onGetStarted} className="gap-2 shadow-lg shadow-blue-500/20">
                  Go to My Sheets
                  <ArrowRight className="w-5 h-5" />
                </Button>
              ) : (
                <>
                  <Button size="lg" onClick={onRegister} className="gap-2 shadow-lg shadow-blue-500/20">
                    Get Started Free
                    <ArrowRight className="w-5 h-5" />
                  </Button>
                  <Button size="lg" variant="secondary" onClick={onLogin}>
                    Sign In
                  </Button>
                </>
              )}
            </div>

            {/* Feature Preview Card */}
            <div className="relative group">
              <div className="absolute inset-0 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-2xl blur-xl opacity-20 group-hover:opacity-30 transition-opacity"></div>
              <div className="relative bg-white rounded-2xl shadow-2xl p-4 border border-gray-100">
                <div className="aspect-video bg-gradient-to-br from-blue-50 via-white to-indigo-50 rounded-xl flex items-center justify-center overflow-hidden relative">
                  {/* Grid Pattern */}
                  <div className="absolute inset-0 opacity-10">
                    <div className="grid grid-cols-8 grid-rows-6 h-full w-full gap-px">
                      {Array.from({ length: 48 }).map((_, i) => (
                        <div key={i} className="border border-gray-300"></div>
                      ))}
                    </div>
                  </div>
                  <FileSpreadsheet className="w-24 h-24 text-[var(--color-primary)] opacity-30" strokeWidth={1.5} />
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* Stats Section */}
      <section className="py-12 bg-white border-y border-gray-100">
        <div className="max-w-7xl mx-auto px-6">
          <div className="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div>
              <div className="text-3xl mb-2 text-[var(--color-primary)]">10K+</div>
              <div className="text-sm text-[var(--color-text-secondary)]">Active Users</div>
            </div>
            <div>
              <div className="text-3xl mb-2 text-[var(--color-primary)]">50K+</div>
              <div className="text-sm text-[var(--color-text-secondary)]">Sheets Created</div>
            </div>
            <div>
              <div className="text-3xl mb-2 text-[var(--color-primary)]">99.9%</div>
              <div className="text-sm text-[var(--color-text-secondary)]">Uptime</div>
            </div>
            <div>
              <div className="text-3xl mb-2 text-[var(--color-primary)]">24/7</div>
              <div className="text-sm text-[var(--color-text-secondary)]">Support</div>
            </div>
          </div>
        </div>
      </section>

      {/* Features Section */}
      <section className="py-24 bg-gradient-to-b from-white to-gray-50">
        <div className="max-w-7xl mx-auto px-6">
          <div className="text-center mb-16">
            <h2 className="mb-4 text-[var(--color-text-primary)]">
              Everything You Need to Manage Your Data
            </h2>
            <p className="text-lg text-[var(--color-text-secondary)] max-w-2xl mx-auto">
              Powerful features designed to streamline your workflow and boost productivity
            </p>
          </div>

          <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            {[
              {
                icon: Zap,
                title: 'Lightning Fast',
                description: 'Create and edit spreadsheets in seconds with our intuitive drag-and-drop interface',
                color: 'from-yellow-400 to-orange-500'
              },
              {
                icon: Download,
                title: 'Export Anywhere',
                description: 'Download your data as Excel files ready to use in any application or platform',
                color: 'from-green-400 to-emerald-500'
              },
              {
                icon: Shield,
                title: 'Secure & Private',
                description: 'Your data is protected with enterprise-grade security and end-to-end encryption',
                color: 'from-blue-400 to-indigo-500'
              },
              {
                icon: Users,
                title: 'Multi-User System',
                description: 'Each user has their own secure workspace with unlimited personal sheets',
                color: 'from-purple-400 to-pink-500'
              },
              {
                icon: FileSpreadsheet,
                title: 'Custom Columns',
                description: 'Define your own columns and structure your data exactly the way you need',
                color: 'from-cyan-400 to-blue-500'
              },
              {
                icon: BarChart3,
                title: 'Easy Management',
                description: 'View, edit, and organize all your sheets from one beautiful dashboard',
                color: 'from-rose-400 to-red-500'
              }
            ].map((feature, index) => (
              <div 
                key={index}
                className="group relative bg-white rounded-2xl shadow-sm border border-gray-100 p-8 hover:shadow-xl hover:border-gray-200 transition-all duration-300"
              >
                <div className={`w-14 h-14 rounded-xl bg-gradient-to-br ${feature.color} flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300`}>
                  <feature.icon className="w-7 h-7 text-white" strokeWidth={2} />
                </div>
                <h3 className="mb-3 text-[var(--color-text-primary)]">{feature.title}</h3>
                <p className="text-[var(--color-text-secondary)] leading-relaxed">
                  {feature.description}
                </p>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* Benefits Section */}
      <section className="py-24 bg-white">
        <div className="max-w-7xl mx-auto px-6">
          <div className="grid lg:grid-cols-2 gap-16 items-center">
            <div>
              <h2 className="mb-6 text-[var(--color-text-primary)]">
                Why Choose Sheet Builder?
              </h2>
              <p className="text-lg text-[var(--color-text-secondary)] mb-8">
                We've built the most intuitive and powerful spreadsheet management tool 
                to help you focus on what matters most - your data.
              </p>
              
              <div className="space-y-4">
                {[
                  'No credit card required to get started',
                  'Unlimited sheets and data storage',
                  'Real-time collaboration features',
                  'Advanced export and import options',
                  'Mobile responsive design',
                  'Dedicated customer support'
                ].map((benefit, index) => (
                  <div key={index} className="flex items-start gap-3">
                    <CheckCircle className="w-6 h-6 text-green-500 flex-shrink-0 mt-0.5" />
                    <span className="text-[var(--color-text-secondary)]">{benefit}</span>
                  </div>
                ))}
              </div>
            </div>

            <div className="relative">
              <div className="absolute inset-0 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-2xl blur-2xl opacity-10"></div>
              <div className="relative bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl p-12 border border-gray-100">
                <div className="grid grid-cols-2 gap-4">
                  {[1, 2, 3, 4].map((item) => (
                    <div key={item} className="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                      <div className="h-3 bg-gray-200 rounded mb-3"></div>
                      <div className="h-2 bg-gray-100 rounded mb-2"></div>
                      <div className="h-2 bg-gray-100 rounded w-2/3"></div>
                    </div>
                  ))}
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* CTA Section */}
      <section className="relative py-24 overflow-hidden">
        <div className="absolute inset-0 bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-800"></div>
        <div className="absolute inset-0 opacity-10">
          <div className="absolute top-0 left-1/4 w-96 h-96 bg-white rounded-full blur-3xl"></div>
          <div className="absolute bottom-0 right-1/4 w-96 h-96 bg-white rounded-full blur-3xl"></div>
        </div>
        
        <div className="relative max-w-4xl mx-auto px-6 text-center">
          <h2 className="mb-6 text-white">Ready to Get Started?</h2>
          <p className="text-xl text-blue-100 mb-10 max-w-2xl mx-auto">
            Join thousands of users managing their data efficiently with Sheet Builder. 
            Start building your first spreadsheet today.
          </p>
          
          <div className="flex flex-col sm:flex-row items-center justify-center gap-4">
            {isLoggedIn ? (
              <Button 
                size="lg" 
                variant="secondary" 
                onClick={onGetStarted}
                className="bg-white text-blue-600 hover:bg-blue-50 border-0 shadow-xl gap-2"
              >
                Go to My Sheets
                <ArrowRight className="w-5 h-5" />
              </Button>
            ) : (
              <>
                <Button 
                  size="lg" 
                  onClick={onRegister}
                  className="bg-white text-blue-600 hover:bg-blue-50 shadow-xl gap-2"
                >
                  Create Free Account
                  <ArrowRight className="w-5 h-5" />
                </Button>
                <Button 
                  size="lg" 
                  variant="secondary"
                  onClick={onLogin}
                  className="border-white text-white hover:bg-white hover:text-blue-600"
                >
                  Sign In
                </Button>
              </>
            )}
          </div>

          <div className="mt-8 text-blue-100 text-sm">
            No credit card required • Free forever plan available
          </div>
        </div>
      </section>

      {/* Footer */}
      <footer className="bg-gray-900 text-gray-300 py-16">
        <div className="max-w-7xl mx-auto px-6">
          <div className="grid md:grid-cols-2 lg:grid-cols-5 gap-12 mb-12">
            <div className="lg:col-span-2">
              <div className="flex items-center gap-2 mb-4">
                <div className="w-10 h-10 rounded-lg bg-blue-600 flex items-center justify-center">
                  <FileSpreadsheet className="w-6 h-6 text-white" />
                </div>
                <h4 className="text-white text-lg">Sheet Builder</h4>
              </div>
              <p className="text-gray-400 mb-6 max-w-sm">
                The modern way to manage your spreadsheets online. 
                Simple, powerful, and built for everyone.
              </p>
              <div className="flex gap-4">
                {['Twitter', 'GitHub', 'LinkedIn'].map((social) => (
                  <a 
                    key={social}
                    href="#" 
                    className="w-10 h-10 rounded-lg bg-gray-800 flex items-center justify-center hover:bg-gray-700 transition-colors"
                  >
                    <span className="text-xs">{social[0]}</span>
                  </a>
                ))}
              </div>
            </div>
            
            {[
              {
                title: 'Product',
                links: ['Features', 'Pricing', 'Security', 'Roadmap', 'Updates']
              },
              {
                title: 'Company',
                links: ['About', 'Blog', 'Careers', 'Contact', 'Press']
              },
              {
                title: 'Resources',
                links: ['Help Center', 'Documentation', 'API', 'Community', 'Templates']
              }
            ].map((column) => (
              <div key={column.title}>
                <h4 className="text-white mb-4">{column.title}</h4>
                <ul className="space-y-3">
                  {column.links.map((link) => (
                    <li key={link}>
                      <a href="#" className="text-gray-400 hover:text-white transition-colors text-sm">
                        {link}
                      </a>
                    </li>
                  ))}
                </ul>
              </div>
            ))}
          </div>
          
          <div className="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <div className="text-sm text-gray-400">
              © 2025 Sheet Builder. All rights reserved.
            </div>
            <div className="flex gap-6 text-sm">
              <a href="#" className="text-gray-400 hover:text-white transition-colors">Privacy Policy</a>
              <a href="#" className="text-gray-400 hover:text-white transition-colors">Terms of Service</a>
              <a href="#" className="text-gray-400 hover:text-white transition-colors">Cookies</a>
            </div>
          </div>
        </div>
      </footer>
    </div>
  );
}
