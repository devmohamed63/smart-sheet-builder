@extends('layouts.app')

@section('title', 'Fill Sheet Data - Sheet Builder')

@section('content')
<div style="max-width: 80rem; margin: 0 auto; padding: 0 1.5rem; margin-bottom: 4rem;">
    <div style="margin-top: 2rem; margin-bottom: 2rem;">
        <h1 style="font-weight: 700; font-size: 1.875rem; line-height: 2.25rem; margin-bottom: 0.5rem; color: var(--text-primary); letter-spacing: -0.025em;">Fill Sheet Data</h1>
        <p style="color: var(--text-secondary); font-size: 0.875rem; margin: 0;">Step 2 of 2: Add your data rows</p>
        
        <!-- Progress Indicator -->
        <div class="mt-4" style="margin-top: 1.5rem;">
            <div class="d-flex align-items-center gap-2" style="gap: 0.5rem;">
                <div style="flex: 1; height: 4px; background: #2563eb; border-radius: 2px;"></div>
                <div style="flex: 1; height: 4px; background: #2563eb; border-radius: 2px;"></div>
            </div>
            <div class="d-flex justify-content-between mt-2" style="margin-top: 0.5rem;">
                <span style="font-size: 0.75rem; color: #2563eb; font-weight: 500;">Step 1: Structure</span>
                <span style="font-size: 0.75rem; color: #2563eb; font-weight: 500;">Step 2: Data</span>
            </div>
        </div>
    </div>
    
    <div class="card border-0 mb-4" style="background: linear-gradient(135deg, #dbeafe 0%, #eef2ff 100%); border-radius: 1rem; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05); border: 1px solid #bfdbfe; padding: 1.5rem;">
        <div class="d-flex align-items-start gap-3">
            <div style="width: 2.5rem; height: 2.5rem; border-radius: 0.5rem; background: #2563eb; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                <i class="bi bi-table text-white" style="font-size: 1.25rem;"></i>
            </div>
            <div>
                <p style="font-size: 0.875rem; margin-bottom: 0.25rem;">
                    <span style="color: var(--text-secondary);">Sheet Title:</span>
                    <span style="color: var(--text-primary); font-weight: 500;"> {{ $title ?: 'Untitled' }}</span>
                </p>
                <p style="font-size: 0.875rem; margin: 0;">
                    <span style="color: var(--text-secondary);">Columns:</span>
                    <span style="color: var(--text-primary); font-weight: 500;"> {{ implode(', ', $columns) }}</span>
                </p>
            </div>
        </div>
    </div>
    
    <div class="card border-0" style="background: white; border-radius: 1rem; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05); border: 1px solid var(--border-color); overflow: hidden;">
        <div class="card-body p-0">
            <form action="{{ route('sheets.store') }}" method="POST" id="sheetForm" dir="{{ $direction }}">
                @csrf

                <input type="hidden" name="title" value="{{ $title }}">
                <input type="hidden" name="description" value="{{ $description ?? '' }}">
                <input type="hidden" name="direction" value="{{ $direction }}">
                @foreach($columns as $index => $column)
                    <input type="hidden" name="columns[{{ $index }}]" value="{{ $column }}">
                @endforeach

                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="dataTable" style="margin-bottom: 0;">
                        <thead style="background: #f8fafc; border-bottom: 1px solid var(--border-color);">
                            <tr>
                                <th style="width: 4rem; padding: 0.75rem 1rem; text-align: left; color: var(--text-secondary); font-weight: 500; font-size: 0.875rem;">#</th>
                                @foreach($columns as $column)
                                    <th style="padding: 0.75rem 1rem; text-align: left; color: var(--text-primary); font-weight: 500; font-size: 0.875rem; min-width: 200px;">{{ $column }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody id="tableBody" style="border-top: none;">
                            @for($i = 0; $i < $rows; $i++)
                                <tr data-row-index="{{ $i }}" style="background: {{ $i % 2 === 0 ? 'white' : 'rgba(248, 250, 252, 0.5)' }};">
                                    <td style="padding: 0.5rem 1rem; color: var(--text-secondary); font-size: 0.875rem;">{{ $i + 1 }}</td>
                                    @foreach($columns as $colIndex => $column)
                                        <td style="padding: 0.5rem 1rem;">
                                            <input type="text" 
                                                   class="form-control form-control-sm" 
                                                   name="data[{{ $i }}][{{ $colIndex }}]" 
                                                   value=""
                                                   placeholder="Enter {{ $column }}"
                                                   style="width: 100%; padding: 0.5rem 0.75rem; border: 1px solid var(--border-color); border-radius: 0.5rem; background: white; color: var(--text-primary); font-size: 0.875rem; transition: all 0.2s;">
                                        </td>
                                    @endforeach
                                </tr>
                            @endfor
                        </tbody>
                    </table>
                </div>
            </form>
        </div>
    </div>

    <div class="d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3 mt-4">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('sheets.create') }}" class="btn btn-outline-secondary" style="border-radius: 0.5rem; padding: 0.875rem 1.25rem; font-weight: 500;">
                Back
            </a>
            <button type="button" class="btn btn-outline-primary btn-sm" id="addRowsBtn" style="border-radius: 0.5rem; padding: 0.5rem 1rem; font-size: 0.875rem; font-weight: 500;">
                <i class="bi bi-plus-circle"></i> Add 10 More Rows
            </button>
        </div>
        
        <div class="d-flex align-items-center gap-3">
            <button type="submit" form="sheetForm" class="btn btn-primary" style="border-radius: 0.5rem; padding: 0.875rem 1.25rem; font-weight: 500; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);">
                <span class="btn-text"><i class="bi bi-save"></i> Save Sheet</span>
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let rowCount = {{ $rows }};
    const columns = @json($columns);
    const formKey = 'sheet_build_' + btoa(JSON.stringify({title: '{{ $title }}', columns: columns})).substring(0, 20);
    
    // Restore saved data from localStorage
    function restoreSavedData() {
        const savedData = localStorage.getItem(formKey);
        if (savedData) {
            try {
                const data = JSON.parse(savedData);
                const inputs = document.querySelectorAll('#dataTable input[name^="data["]');
                inputs.forEach(input => {
                    const match = input.name.match(/data\[(\d+)\]\[(\d+)\]/);
                    if (match && data[match[1]] && data[match[1]][match[2]] !== undefined) {
                        input.value = data[match[1]][match[2]];
                    }
                });
            } catch (e) {
                console.error('Error restoring saved data:', e);
            }
        }
    }
    
    // Save data to localStorage
    function saveToLocalStorage() {
        const data = {};
        const inputs = document.querySelectorAll('#dataTable input[name^="data["]');
        inputs.forEach(input => {
            const match = input.name.match(/data\[(\d+)\]\[(\d+)\]/);
            if (match) {
                const rowIndex = match[1];
                const colIndex = match[2];
                if (!data[rowIndex]) {
                    data[rowIndex] = {};
                }
                data[rowIndex][colIndex] = input.value;
            }
        });
        localStorage.setItem(formKey, JSON.stringify(data));
    }
    
    // Auto-save on input
    document.addEventListener('input', function(e) {
        if (e.target.closest('#dataTable')) {
            saveToLocalStorage();
        }
    });
    
    // Restore on page load
    document.addEventListener('DOMContentLoaded', function() {
        restoreSavedData();
    });
    
    // Clear saved data on form submit
    document.getElementById('sheetForm').addEventListener('submit', function() {
        localStorage.removeItem(formKey);
    });
    
    document.getElementById('addRowsBtn').addEventListener('click', function() {
        const tbody = document.getElementById('tableBody');
        const currentRowCount = tbody.children.length;
        
        for (let i = 0; i < 10; i++) {
            const newRowIndex = currentRowCount + i;
            const row = document.createElement('tr');
            row.setAttribute('data-row-index', newRowIndex);
            row.style.background = newRowIndex % 2 === 0 ? 'white' : 'rgba(248, 250, 252, 0.5)';
            
            let rowHtml = `<td style="padding: 0.5rem 1rem; color: var(--text-secondary); font-size: 0.875rem;">${newRowIndex + 1}</td>`;
            
            columns.forEach((column, colIndex) => {
                rowHtml += `
                    <td style="padding: 0.5rem 1rem;">
                        <input type="text" 
                               class="form-control form-control-sm" 
                               name="data[${newRowIndex}][${colIndex}]" 
                               value=""
                               placeholder="Enter ${column}"
                               style="width: 100%; padding: 0.5rem 0.75rem; border: 1px solid var(--border-color); border-radius: 0.5rem; background: white; color: var(--text-primary); font-size: 0.875rem; transition: all 0.2s;">
                    </td>
                `;
            });
            
            row.innerHTML = rowHtml;
            tbody.appendChild(row);
        }
        
        rowCount += 10;
        saveToLocalStorage();
    });
</script>
@endpush
