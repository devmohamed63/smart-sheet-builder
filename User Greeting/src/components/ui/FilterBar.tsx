import React from 'react';
import { Search, SlidersHorizontal, X } from 'lucide-react';
import { Button } from './Button';
import { Select } from './Select';

interface FilterBarProps {
  searchQuery: string;
  onSearchChange: (value: string) => void;
  sortBy: string;
  onSortChange: (value: string) => void;
  sortOrder: 'asc' | 'desc';
  onSortOrderChange: (value: 'asc' | 'desc') => void;
  showAdvanced: boolean;
  onToggleAdvanced: () => void;
  onClearFilters: () => void;
  hasActiveFilters: boolean;
}

export function FilterBar({
  searchQuery,
  onSearchChange,
  sortBy,
  onSortChange,
  sortOrder,
  onSortOrderChange,
  showAdvanced,
  onToggleAdvanced,
  onClearFilters,
  hasActiveFilters,
}: FilterBarProps) {
  const sortOptions = [
    { value: 'title', label: 'Title' },
    { value: 'createdAt', label: 'Date Created' },
    { value: 'updatedAt', label: 'Last Updated' },
  ];

  const orderOptions = [
    { value: 'asc', label: 'Ascending' },
    { value: 'desc', label: 'Descending' },
  ];

  return (
    <div className="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
      <div className="flex flex-col lg:flex-row gap-4">
        {/* Search Input */}
        <div className="flex-1 relative">
          <Search className="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-[var(--color-text-secondary)]" />
          <input
            type="text"
            placeholder="Search sheets by title..."
            value={searchQuery}
            onChange={(e) => onSearchChange(e.target.value)}
            className="w-full pl-12 pr-4 py-3 border rounded-lg bg-white text-[var(--color-text-primary)] placeholder:text-[var(--color-text-secondary)] focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-[var(--color-primary)] transition-all shadow-sm hover:shadow border-[var(--color-border)]"
          />
        </div>

        {/* Sort By */}
        <div className="w-full lg:w-48">
          <Select
            options={sortOptions}
            value={sortBy}
            onChange={(e) => onSortChange(e.target.value)}
          />
        </div>

        {/* Sort Order */}
        <div className="w-full lg:w-40">
          <Select
            options={orderOptions}
            value={sortOrder}
            onChange={(e) => onSortOrderChange(e.target.value as 'asc' | 'desc')}
          />
        </div>

        {/* Action Buttons */}
        <div className="flex gap-2">
          <Button
            variant="tertiary"
            onClick={onToggleAdvanced}
            className={showAdvanced ? 'bg-blue-50 border-blue-200' : ''}
          >
            <SlidersHorizontal className="w-5 h-5" />
          </Button>
          
          {hasActiveFilters && (
            <Button
              variant="tertiary"
              onClick={onClearFilters}
              className="text-[var(--color-error)] hover:bg-red-50 hover:border-red-200"
            >
              <X className="w-5 h-5" />
            </Button>
          )}
        </div>
      </div>

      {/* Advanced Filters */}
      {showAdvanced && (
        <div className="mt-6 pt-6 border-t border-gray-100">
          <div className="grid md:grid-cols-2 gap-4">
            <div>
              <label className="block mb-2 text-sm text-[var(--color-text-primary)]">
                Created After
              </label>
              <input
                type="date"
                className="w-full px-4 py-3 border rounded-lg bg-white text-[var(--color-text-primary)] focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-[var(--color-primary)] transition-all shadow-sm hover:shadow border-[var(--color-border)]"
              />
            </div>
            
            <div>
              <label className="block mb-2 text-sm text-[var(--color-text-primary)]">
                Updated After
              </label>
              <input
                type="date"
                className="w-full px-4 py-3 border rounded-lg bg-white text-[var(--color-text-primary)] focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-[var(--color-primary)] transition-all shadow-sm hover:shadow border-[var(--color-border)]"
              />
            </div>
          </div>

          <div className="mt-4 flex items-center justify-between">
            <p className="text-sm text-[var(--color-text-secondary)]">
              Advanced filters help you find sheets more precisely
            </p>
          </div>
        </div>
      )}
    </div>
  );
}
