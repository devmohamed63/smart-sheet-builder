import React from 'react';

interface InputProps extends React.InputHTMLAttributes<HTMLInputElement> {
  label?: string;
  helperText?: string;
  error?: string;
}

export function Input({ 
  label, 
  helperText, 
  error, 
  className = '',
  ...props 
}: InputProps) {
  return (
    <div className="w-full">
      {label && (
        <label className="block mb-2 text-sm text-[var(--color-text-primary)]">
          {label}
        </label>
      )}
      <input
        className={`w-full px-4 py-3 border rounded-lg bg-white text-[var(--color-text-primary)] placeholder:text-[var(--color-text-secondary)] focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-[var(--color-primary)] transition-all shadow-sm hover:shadow ${
          error ? 'border-[var(--color-error)] focus:ring-red-500/20' : 'border-[var(--color-border)]'
        } ${className}`}
        {...props}
      />
      {helperText && !error && (
        <p className="mt-1.5 text-sm text-[var(--color-text-secondary)]">{helperText}</p>
      )}
      {error && (
        <p className="mt-1.5 text-sm text-[var(--color-error)]">{error}</p>
      )}
    </div>
  );
}
