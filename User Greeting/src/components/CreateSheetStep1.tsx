import React, { useState } from 'react';
import { Navigation } from './Navigation';
import { Input } from './ui/Input';
import { Button } from './ui/Button';
import { Plus, X } from 'lucide-react';

interface CreateSheetStep1Props {
  userName: string;
  onLogout: () => void;
  onNext: (title: string, columns: string[], rows: number) => void;
  onCancel: () => void;
}

export function CreateSheetStep1({
  userName,
  onLogout,
  onNext,
  onCancel,
}: CreateSheetStep1Props) {
  const [title, setTitle] = useState('');
  const [columns, setColumns] = useState(['', '', '']);
  const [rows, setRows] = useState('10');
  const [errors, setErrors] = useState<{
    title?: string;
    columns?: string;
    rows?: string;
  }>({});

  const handleAddColumn = () => {
    setColumns([...columns, '']);
  };

  const handleRemoveColumn = (index: number) => {
    if (columns.length > 1) {
      setColumns(columns.filter((_, i) => i !== index));
    }
  };

  const handleColumnChange = (index: number, value: string) => {
    const newColumns = [...columns];
    newColumns[index] = value;
    setColumns(newColumns);
  };

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    const newErrors: { title?: string; columns?: string; rows?: string } = {};

    if (!title.trim()) {
      newErrors.title = 'Sheet title is required';
    }

    const validColumns = columns
      .map((col) => col.trim())
      .filter((col) => col.length > 0);

    if (validColumns.length === 0) {
      newErrors.columns = 'At least one column is required';
    }

    const rowsNum = parseInt(rows, 10);
    if (!rows || isNaN(rowsNum) || rowsNum < 1) {
      newErrors.rows = 'Number of rows must be at least 1';
    } else if (rowsNum > 1000) {
      newErrors.rows = 'Number of rows cannot exceed 1000';
    }

    if (Object.keys(newErrors).length > 0) {
      setErrors(newErrors);
      return;
    }

    setErrors({});
    onNext(title.trim(), validColumns, rowsNum);
  };

  return (
    <div className="min-h-screen bg-[var(--color-background)]">
      <Navigation userName={userName} onLogout={onLogout} onNavigateHome={() => onCancel()} />
      
      <div className="max-w-3xl mx-auto px-6 py-12">
        <div className="mb-8">
          <h1 className="mb-2">Create New Sheet</h1>
          <p className="text-[var(--color-text-secondary)]">Step 1 of 2: Define your sheet structure</p>
        </div>
        
        <div className="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
          <form onSubmit={handleSubmit} className="space-y-6">
            <Input
              label="Sheet Title"
              type="text"
              placeholder="e.g., Product Inventory"
              value={title}
              onChange={(e) => setTitle(e.target.value)}
              error={errors.title}
            />
            
            <div>
              <label className="block mb-2 text-sm text-[var(--color-text-primary)]">
                Columns
              </label>
              <div className="space-y-3">
                {columns.map((column, index) => (
                  <div key={index} className="flex items-center space-x-2">
                    <input
                      type="text"
                      placeholder={`Column ${index + 1} (e.g., ${
                        index === 0 ? 'Name' : index === 1 ? 'Email' : 'Status'
                      })`}
                      value={column}
                      onChange={(e) => handleColumnChange(index, e.target.value)}
                      className="flex-1 px-4 py-3 border rounded-lg bg-white text-[var(--color-text-primary)] placeholder:text-[var(--color-text-secondary)] focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-[var(--color-primary)] transition-all border-[var(--color-border)] shadow-sm hover:shadow"
                    />
                    {columns.length > 1 && (
                      <button
                        type="button"
                        onClick={() => handleRemoveColumn(index)}
                        className="w-10 h-10 flex items-center justify-center text-[var(--color-error)] hover:bg-red-50 rounded-lg transition-all"
                      >
                        <X className="w-5 h-5" />
                      </button>
                    )}
                  </div>
                ))}
              </div>
              <Button
                type="button"
                variant="tertiary"
                size="sm"
                onClick={handleAddColumn}
                className="mt-3"
              >
                <Plus className="w-4 h-4 mr-1" />
                Add Column
              </Button>
              {errors.columns && (
                <p className="mt-1.5 text-sm text-[var(--color-error)]">{errors.columns}</p>
              )}
            </div>
            
            <Input
              label="Number of Rows"
              type="number"
              placeholder="10"
              value={rows}
              onChange={(e) => setRows(e.target.value)}
              error={errors.rows}
              helperText="Initial number of rows to create in the sheet."
              min="1"
              max="1000"
            />
            
            <div className="flex items-center justify-end space-x-3 pt-4">
              <Button type="button" variant="text" onClick={onCancel}>
                Cancel
              </Button>
              <Button type="submit">
                Next
              </Button>
            </div>
          </form>
        </div>
      </div>
    </div>
  );
}
