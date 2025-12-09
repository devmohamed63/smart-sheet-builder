import React from 'react';
import { Button } from './ui/Button';
import { FileSpreadsheet } from 'lucide-react';

interface NavigationProps {
  userName?: string;
  onLogout?: () => void;
  onNavigateHome?: () => void;
  isHomePage?: boolean;
  onLogin?: () => void;
  onRegister?: () => void;
  isLoggedIn?: boolean;
}

export function Navigation({ 
  userName, 
  onLogout, 
  onNavigateHome,
  isHomePage = false,
  onLogin,
  onRegister,
  isLoggedIn = true
}: NavigationProps) {
  return (
    <nav className="bg-white/80 backdrop-blur-lg border-b border-[var(--color-border)] sticky top-0 z-50">
      <div className="max-w-7xl mx-auto px-6 py-4">
        <div className="flex items-center justify-between">
          <button
            onClick={onNavigateHome}
            className="flex items-center gap-3 group hover:opacity-80 transition-opacity"
          >
            <div className="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-600 to-indigo-600 flex items-center justify-center shadow-lg shadow-blue-500/20 group-hover:shadow-xl group-hover:shadow-blue-500/30 transition-all">
              <FileSpreadsheet className="w-6 h-6 text-white" strokeWidth={2} />
            </div>
            <div className="flex flex-col items-start">
              <h2 className="text-[var(--color-text-primary)] leading-none">Sheet Builder</h2>
              {isHomePage && !isLoggedIn && (
                <span className="text-xs text-[var(--color-text-secondary)]">Modern spreadsheet tool</span>
              )}
            </div>
          </button>
          
          {isHomePage && !isLoggedIn ? (
            <div className="flex items-center gap-3">
              <Button variant="text" size="sm" onClick={onLogin}>
                Sign In
              </Button>
              <Button variant="primary" size="sm" onClick={onRegister} className="shadow-sm">
                Get Started
              </Button>
            </div>
          ) : isLoggedIn && userName ? (
            <div className="flex items-center gap-4">
              <div className="hidden sm:flex items-center gap-2 px-3 py-1.5 bg-gray-50 rounded-lg border border-gray-100">
                <div className="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-indigo-500 flex items-center justify-center text-white text-sm">
                  {userName.charAt(0).toUpperCase()}
                </div>
                <span className="text-sm text-[var(--color-text-primary)]">{userName}</span>
              </div>
              <Button variant="text" size="sm" onClick={onLogout} className="hover:bg-gray-50">
                Logout
              </Button>
            </div>
          ) : null}
        </div>
      </div>
    </nav>
  );
}
