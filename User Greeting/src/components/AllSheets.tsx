import React, { useState, useMemo } from 'react';
import { Navigation } from './Navigation';
import { Button } from './ui/Button';
import { Table } from './ui/Table';
import { Modal } from './ui/Modal';
import { FilterBar } from './ui/FilterBar';
import { Pagination } from './ui/Pagination';
import { Trash2, Edit, Download, FileSpreadsheet } from 'lucide-react';

interface Sheet {
  id: number;
  title: string;
  createdAt: string;
  updatedAt: string;
}

interface AllSheetsProps {
  userName: string;
  sheets: Sheet[];
  onLogout: () => void;
  onNavigateHome: () => void;
  onCreateNew: () => void;
  onEdit: (id: number) => void;
  onExport: (id: number) => void;
  onDelete: (id: number) => void;
}

export function AllSheets({
  userName,
  sheets,
  onLogout,
  onNavigateHome,
  onCreateNew,
  onEdit,
  onExport,
  onDelete,
}: AllSheetsProps) {
  const [currentPage, setCurrentPage] = useState(1);
  const [deleteModalOpen, setDeleteModalOpen] = useState(false);
  const [sheetToDelete, setSheetToDelete] = useState<{ id: number; title: string } | null>(null);
  
  // Filter states
  const [searchQuery, setSearchQuery] = useState('');
  const [sortBy, setSortBy] = useState('updatedAt');
  const [sortOrder, setSortOrder] = useState<'asc' | 'desc'>('desc');
  const [showAdvanced, setShowAdvanced] = useState(false);
  const [itemsPerPage, setItemsPerPage] = useState(10);

  // Filter and sort sheets
  const filteredAndSortedSheets = useMemo(() => {
    let filtered = [...sheets];

    // Apply search filter
    if (searchQuery.trim()) {
      filtered = filtered.filter(sheet =>
        sheet.title.toLowerCase().includes(searchQuery.toLowerCase())
      );
    }

    // Apply sorting
    filtered.sort((a, b) => {
      let aValue: any = a[sortBy as keyof Sheet];
      let bValue: any = b[sortBy as keyof Sheet];

      // Handle date sorting
      if (sortBy === 'createdAt' || sortBy === 'updatedAt') {
        aValue = new Date(aValue).getTime();
        bValue = new Date(bValue).getTime();
      }

      // Handle string sorting
      if (typeof aValue === 'string' && typeof bValue === 'string') {
        aValue = aValue.toLowerCase();
        bValue = bValue.toLowerCase();
      }

      if (sortOrder === 'asc') {
        return aValue > bValue ? 1 : -1;
      } else {
        return aValue < bValue ? 1 : -1;
      }
    });

    return filtered;
  }, [sheets, searchQuery, sortBy, sortOrder]);

  const totalPages = Math.ceil(filteredAndSortedSheets.length / itemsPerPage);
  const startIndex = (currentPage - 1) * itemsPerPage;
  const endIndex = startIndex + itemsPerPage;
  const currentSheets = filteredAndSortedSheets.slice(startIndex, endIndex);

  const hasActiveFilters = searchQuery.trim() !== '' || sortBy !== 'updatedAt' || sortOrder !== 'desc';

  const handleClearFilters = () => {
    setSearchQuery('');
    setSortBy('updatedAt');
    setSortOrder('desc');
    setCurrentPage(1);
  };

  const handleItemsPerPageChange = (value: number) => {
    setItemsPerPage(value);
    setCurrentPage(1); // Reset to first page when changing items per page
  };

  const handleDeleteClick = (id: number, title: string) => {
    setSheetToDelete({ id, title });
    setDeleteModalOpen(true);
  };

  const handleConfirmDelete = () => {
    if (sheetToDelete) {
      onDelete(sheetToDelete.id);
      setSheetToDelete(null);
    }
  };

  const handleCancelDelete = () => {
    setSheetToDelete(null);
    setDeleteModalOpen(false);
  };

  const columns = [
    { key: 'id', header: 'ID' },
    { key: 'title', header: 'Title' },
    { key: 'createdAt', header: 'Created At' },
    { key: 'updatedAt', header: 'Updated At' },
    {
      key: 'actions',
      header: 'Actions',
      render: (_: any, row: Sheet) => (
        <div className="flex items-center space-x-2">
          <Button
            variant="primary"
            size="sm"
            onClick={() => onEdit(row.id)}
          >
            <Edit className="w-4 h-4 mr-1" />
            Edit
          </Button>
          <Button
            variant="tertiary"
            size="sm"
            onClick={() => onExport(row.id)}
          >
            <Download className="w-4 h-4 mr-1" />
            Export
          </Button>
          <Button
            variant="danger"
            size="sm"
            onClick={() => handleDeleteClick(row.id, row.title)}
          >
            <Trash2 className="w-4 h-4" />
          </Button>
        </div>
      ),
    },
  ];

  return (
    <div className="min-h-screen bg-[var(--color-background)]">
      <Navigation userName={userName} onLogout={onLogout} onNavigateHome={onNavigateHome} />
      
      <div className="max-w-7xl mx-auto px-6 py-12">
        <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
          <div>
            <h1 className="mb-2">My Sheets</h1>
            <p className="text-[var(--color-text-secondary)]">
              Manage and organize all your spreadsheets
            </p>
          </div>
          <Button onClick={onCreateNew} className="shadow-md">
            + Create New Sheet
          </Button>
        </div>

        {sheets.length === 0 ? (
          <div className="bg-white rounded-2xl shadow-sm border border-gray-100 p-16 text-center">
            <div className="w-20 h-20 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-6">
              <FileSpreadsheet className="w-10 h-10 text-[var(--color-primary)]" />
            </div>
            <h3 className="mb-2 text-[var(--color-text-primary)]">No sheets yet</h3>
            <p className="text-[var(--color-text-secondary)] mb-6 max-w-md mx-auto">
              You haven't created any sheets yet. Get started by creating your first spreadsheet.
            </p>
            <Button onClick={onCreateNew}>Create Your First Sheet</Button>
          </div>
        ) : (
          <>
            {/* Filter Bar */}
            <FilterBar
              searchQuery={searchQuery}
              onSearchChange={setSearchQuery}
              sortBy={sortBy}
              onSortChange={setSortBy}
              sortOrder={sortOrder}
              onSortOrderChange={setSortOrder}
              showAdvanced={showAdvanced}
              onToggleAdvanced={() => setShowAdvanced(!showAdvanced)}
              onClearFilters={handleClearFilters}
              hasActiveFilters={hasActiveFilters}
            />

            {/* Results count */}
            <div className="mb-4 flex items-center justify-between">
              <p className="text-sm text-[var(--color-text-secondary)]">
                Showing {filteredAndSortedSheets.length === 0 ? 0 : startIndex + 1} to{' '}
                {Math.min(endIndex, filteredAndSortedSheets.length)} of{' '}
                {filteredAndSortedSheets.length} sheet{filteredAndSortedSheets.length !== 1 ? 's' : ''}
              </p>
              {hasActiveFilters && (
                <span className="inline-flex items-center gap-2 px-3 py-1.5 bg-blue-50 border border-blue-100 rounded-full text-sm text-blue-700">
                  <span className="w-2 h-2 bg-blue-500 rounded-full"></span>
                  Filters active
                </span>
              )}
            </div>

            {/* Table or No Results */}
            {filteredAndSortedSheets.length === 0 ? (
              <div className="bg-white rounded-2xl shadow-sm border border-gray-100 p-16 text-center">
                <div className="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6">
                  <FileSpreadsheet className="w-10 h-10 text-gray-400" />
                </div>
                <h3 className="mb-2 text-[var(--color-text-primary)]">No sheets found</h3>
                <p className="text-[var(--color-text-secondary)] mb-6 max-w-md mx-auto">
                  No sheets match your current filters. Try adjusting your search criteria.
                </p>
                <Button variant="tertiary" onClick={handleClearFilters}>
                  Clear Filters
                </Button>
              </div>
            ) : (
              <>
                <Table columns={columns} data={currentSheets} />
                
                {/* Enhanced Pagination */}
                {filteredAndSortedSheets.length > 0 && (
                  <div className="mt-8">
                    <Pagination
                      currentPage={currentPage}
                      totalPages={totalPages}
                      onPageChange={setCurrentPage}
                      itemsPerPage={itemsPerPage}
                      onItemsPerPageChange={handleItemsPerPageChange}
                      totalItems={filteredAndSortedSheets.length}
                    />
                  </div>
                )}
              </>
            )}
          </>
        )}
      </div>

      <Modal
        isOpen={deleteModalOpen}
        onClose={handleCancelDelete}
        title="Delete Sheet"
        onConfirm={handleConfirmDelete}
        onCancel={handleCancelDelete}
        confirmText="Delete"
        cancelText="Cancel"
        variant="danger"
      >
        <p>
          Are you sure you want to delete <strong>{sheetToDelete?.title}</strong>?
        </p>
        <p className="mt-2">
          This action cannot be undone. All data in this sheet will be permanently deleted.
        </p>
      </Modal>
    </div>
  );
}
