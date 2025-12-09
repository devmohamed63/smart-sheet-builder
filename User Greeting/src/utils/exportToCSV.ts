import * as XLSX from 'xlsx';

export function exportToExcel(
  data: { [key: string]: string }[],
  columns: string[],
  filename: string
) {
  if (data.length === 0) {
    alert('No data to export');
    return;
  }

  // Create worksheet data with headers
  const wsData = [
    columns, // Header row
    ...data.map((row) => columns.map((col) => row[col] || '')) // Data rows
  ];

  // Create worksheet
  const ws = XLSX.utils.aoa_to_sheet(wsData);

  // Set column widths
  const colWidths = columns.map((col) => {
    const maxLength = Math.max(
      col.length,
      ...data.map((row) => (row[col] || '').toString().length)
    );
    return { wch: Math.min(maxLength + 2, 50) }; // Max width 50
  });
  ws['!cols'] = colWidths;

  // Create workbook
  const wb = XLSX.utils.book_new();
  XLSX.utils.book_append_sheet(wb, ws, 'Sheet1');

  // Generate Excel file and download
  XLSX.writeFile(wb, `${filename}.xlsx`);
}
