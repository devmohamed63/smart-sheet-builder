import React, { useState, useMemo } from 'react';
import { Navigation } from './Navigation';
import { Button } from './ui/Button';
import { Pagination } from './ui/Pagination';

interface EditSheetProps {
  userName: string;
  sheetId: number;
  title: string;
  columns: string[];
  initialData: { [key: string]: string }[];
  createdAt: string;
  updatedAt: string;
  onLogout: () => void;
  onSave: (data: { [key: string]: string }[]) => void;
  onExport: (data: { [key: string]: string }[]) => void;
  onCancel: () => void;
}

export function EditSheet({
  userName,
  sheetId,
  title,
  columns,
  initialData,
  createdAt,
  updatedAt,
  onLogout,
  onSave,
  onExport,
  onCancel,
}: EditSheetProps) {
  const [data, setData] = useState<{ [key: string]: string }[]>(initialData);
  const [currentPage, setCurrentPage] = useState(1);
  const [itemsPerPage, setItemsPerPage] = useState(20);

  const handleCellChange = (rowIndex: number, column: string, value: string) => {
    const newData = [...data];
    newData[rowIndex] = { ...newData[rowIndex], [column]: value };
    setData(newData);
  };

  const handleAddRows = (count: number) => {
    const newRows = Array.from({ length: count }, () =>
      columns.reduce((acc, col) => ({ ...acc, [col]: '' }), {})
    );
    setData([...data, ...newRows]);
  };

  const handleItemsPerPageChange = (value: number) => {
    setItemsPerPage(value);
    setCurrentPage(1);
  };

  // Pagination
  const totalPages = Math.ceil(data.length / itemsPerPage);
  const startIndex = (currentPage - 1) * itemsPerPage;
  const endIndex = startIndex + itemsPerPage;
  const currentData = data.slice(startIndex, endIndex);

  return (
    <div className="min-h-screen bg-[var(--color-background)]">
      <Navigation userName={userName} onLogout={onLogout} onNavigateHome={() => onCancel()} />
      
      <div className="max-w-7xl mx-auto px-6 py-12">
        <div className="mb-8">
          <h1 className="mb-2">Edit Sheet</h1>
          <p className="text-[var(--color-text-secondary)]">Make changes to your spreadsheet data</p>
        </div>
        
        <div className="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl shadow-sm border border-blue-100 p-6 mb-8">
          <div className="space-y-2">
            <p className="text-lg text-[var(--color-text-primary)]">{title}</p>
            <div className="flex flex-wrap items-center gap-4 text-sm text-[var(--color-text-secondary)]">
              <span>📅 Created: {createdAt}</span>
              <span>🔄 Updated: {updatedAt}</span>
            </div>
          </div>
        </div>
        
        <div className="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-8">
          <div className="overflow-x-auto">
            <table className="w-full">
              <thead className="bg-gray-50 border-b border-[var(--color-border)]">
                <tr>
                  <th className="px-4 py-3 text-left text-[var(--color-text-secondary)] w-16">
                    #
                  </th>
                  {columns.map((column, index) => (
                    <th
                      key={index}
                      className="px-4 py-3 text-left text-[var(--color-text-primary)] min-w-[200px]"
                    >
                      {column}
                    </th>
                  ))}
                </tr>
              </thead>
              <tbody className="divide-y divide-[var(--color-border)]">
                {currentData.map((row, displayIndex) => {
                  const actualRowIndex = startIndex + displayIndex;
                  return (
                    <tr
                      key={actualRowIndex}
                      className={displayIndex % 2 === 0 ? 'bg-white' : 'bg-gray-50/50'}
                    >
                      <td className="px-4 py-2 text-[var(--color-text-secondary)]">
                        {actualRowIndex + 1}
                      </td>
                      {columns.map((column, colIndex) => (
                        <td key={colIndex} className="px-4 py-2">
                          <input
                            type="text"
                            value={row[column] || ''}
                            onChange={(e) =>
                              handleCellChange(actualRowIndex, column, e.target.value)
                            }
                            className="w-full px-3 py-2 border border-[var(--color-border)] rounded focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] focus:border-transparent"
                            placeholder={`Enter ${column}`}
                          />
                        </td>
                      ))}
                    </tr>
                  );
                })}
              </tbody>
            </table>
          </div>
        </div>

        {/* Pagination */}
        {data.length > 0 && (
          <div className="mb-6">
            <Pagination
              currentPage={currentPage}
              totalPages={totalPages}
              onPageChange={setCurrentPage}
              itemsPerPage={itemsPerPage}
              onItemsPerPageChange={handleItemsPerPageChange}
              totalItems={data.length}
            />
          </div>
        )}
        
        <div className="flex flex-col sm:flex-row items-center justify-between gap-4">
          <div className="flex items-center gap-3">
            <span className="text-sm text-[var(--color-text-secondary)]">Add rows:</span>
            <Button variant="tertiary" size="sm" onClick={() => handleAddRows(5)}>
              +5
            </Button>
            <Button variant="tertiary" size="sm" onClick={() => handleAddRows(10)}>
              +10
            </Button>
            <Button variant="tertiary" size="sm" onClick={() => handleAddRows(20)}>
              +20
            </Button>
          </div>
          
          <div className="flex items-center gap-3">
            <Button variant="text" onClick={onCancel}>
              Cancel
            </Button>
            <Button variant="secondary" onClick={() => onExport(data)}>
              Export
            </Button>
            <Button onClick={() => onSave(data)}>
              Save Changes
            </Button>
          </div>
        </div>
      </div>
    </div>
  );
}
