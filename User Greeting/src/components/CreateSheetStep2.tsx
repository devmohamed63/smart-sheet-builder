import React, { useState, useMemo } from 'react';
import { Navigation } from './Navigation';
import { Button } from './ui/Button';
import { Pagination } from './ui/Pagination';
import { FileSpreadsheet } from 'lucide-react';

interface CreateSheetStep2Props {
  userName: string;
  title: string;
  columns: string[];
  initialRows: number;
  onLogout: () => void;
  onSave: (data: { [key: string]: string }[]) => void;
  onSaveAndExport: (data: { [key: string]: string }[]) => void;
  onBack: () => void;
  onCancel: () => void;
}

export function CreateSheetStep2({
  userName,
  title,
  columns,
  initialRows,
  onLogout,
  onSave,
  onSaveAndExport,
  onBack,
  onCancel,
}: CreateSheetStep2Props) {
  const [numRows, setNumRows] = useState(initialRows);
  const [data, setData] = useState<{ [key: string]: string }[]>(
    Array.from({ length: initialRows }, () =>
      columns.reduce((acc, col) => ({ ...acc, [col]: '' }), {})
    )
  );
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
    setNumRows(numRows + count);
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
          <h1 className="mb-2">Fill Sheet Data</h1>
          <p className="text-[var(--color-text-secondary)]">Step 2 of 2: Add your data rows</p>
        </div>
        
        <div className="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl shadow-sm border border-blue-100 p-6 mb-8">
          <div className="flex items-start gap-4">
            <div className="w-10 h-10 rounded-lg bg-blue-500 flex items-center justify-center flex-shrink-0">
              <FileSpreadsheet className="w-5 h-5 text-white" />
            </div>
            <div className="space-y-1">
              <p className="text-sm">
                <span className="text-[var(--color-text-secondary)]">Sheet Title:</span>{' '}
                <span className="text-[var(--color-text-primary)]">{title}</span>
              </p>
              <p className="text-sm">
                <span className="text-[var(--color-text-secondary)]">Columns:</span>{' '}
                <span className="text-[var(--color-text-primary)]">{columns.join(', ')}</span>
              </p>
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
            <Button variant="text" onClick={onBack}>
              Back
            </Button>
            <Button variant="tertiary" size="sm" onClick={() => handleAddRows(10)}>
              Add 10 More Rows
            </Button>
          </div>
          
          <div className="flex items-center gap-3">
            <Button variant="secondary" onClick={() => onSaveAndExport(data)}>
              Save & Export
            </Button>
            <Button onClick={() => onSave(data)}>
              Save Sheet
            </Button>
          </div>
        </div>
      </div>
    </div>
  );
}
