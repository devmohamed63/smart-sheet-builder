@extends('layouts.app')

@section('title', 'Edit Sheet - Sheet Builder')

@section('content')
<div style="max-width: 80rem; margin: 0 auto; padding: 0 1.5rem; margin-bottom: 4rem;">
    <div style="margin-top: 2rem; margin-bottom: 2rem;">
        <h1 style="font-weight: 700; font-size: 1.875rem; line-height: 2.25rem; margin-bottom: 0.5rem; color: var(--text-primary); letter-spacing: -0.025em;">Edit Sheet</h1>
        <p style="color: var(--text-secondary); font-size: 0.875rem; margin: 0;">Make changes to your spreadsheet data</p>
    </div>
    
    <div class="card border-0 mb-4" style="background: linear-gradient(135deg, #dbeafe 0%, #eef2ff 100%); border-radius: 1rem; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05); border: 1px solid #bfdbfe; padding: 1.5rem;">
        <div class="d-flex flex-column gap-2">
            <p style="font-size: 1.125rem; color: var(--text-primary); font-weight: 500; margin: 0;">{{ $sheet->title ?: 'Untitled' }}</p>
            <div class="d-flex flex-wrap align-items-center gap-4" style="font-size: 0.875rem; color: var(--text-secondary);">
                <span><i class="bi bi-calendar-plus"></i> Created: {{ $sheet->created_at->format('M d, Y H:i') }}</span>
                <span><i class="bi bi-clock-history"></i> Updated: {{ $sheet->updated_at->format('M d, Y H:i') }}</span>
            </div>
        </div>
    </div>
    
    <div class="card border-0 mb-4" style="background: white; border-radius: 1rem; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05); border: 1px solid var(--border-color); overflow: hidden;">
        <div class="card-body p-0">
            <form action="{{ route('sheets.update', $sheet->id) }}" method="POST" id="sheetForm" dir="{{ $sheet->direction ?? 'ltr' }}">
                @csrf
                @method('PUT')

                <div class="p-4 border-bottom" style="border-bottom: 1px solid var(--border-color);">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="title" style="display: block; margin-bottom: 0.5rem; font-size: 0.875rem; color: var(--text-primary); font-weight: 500;">
                                Sheet Title (Optional)
                            </label>
                            <input type="text" 
                                   class="form-control @error('title') is-invalid @enderror" 
                                   id="title" 
                                   name="title" 
                                   value="{{ old('title', $sheet->title) }}"
                                   style="width: 100%; padding: 0.75rem 1rem; border: 1px solid var(--border-color); border-radius: 0.5rem; background: white; color: var(--text-primary); font-size: 0.875rem; transition: all 0.2s; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);">
                            @error('title')
                                <div class="invalid-feedback d-block" style="margin-top: 0.375rem; font-size: 0.875rem; color: var(--danger-color);">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="direction" style="display: block; margin-bottom: 0.5rem; font-size: 0.875rem; color: var(--text-primary); font-weight: 500;">
                                Sheet Direction
                            </label>
                            <select class="form-select @error('direction') is-invalid @enderror" 
                                    id="direction" 
                                    name="direction" 
                                    required
                                    style="width: 100%; padding: 0.75rem 1rem; border: 1px solid var(--border-color); border-radius: 0.5rem; background: white; color: var(--text-primary); font-size: 0.875rem; transition: all 0.2s; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);">
                                <option value="ltr" {{ old('direction', $sheet->direction ?? 'ltr') == 'ltr' ? 'selected' : '' }}>English (Left to Right)</option>
                                <option value="rtl" {{ old('direction', $sheet->direction ?? 'ltr') == 'rtl' ? 'selected' : '' }}>Arabic (Right to Left)</option>
                            </select>
                            @error('direction')
                                <div class="invalid-feedback d-block" style="margin-top: 0.375rem; font-size: 0.875rem; color: var(--danger-color);">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                @foreach($sheet->columns as $index => $column)
                    <input type="hidden" name="columns[{{ $index }}]" value="{{ $column }}">
                @endforeach

                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="dataTable" style="margin-bottom: 0;">
                        <thead style="background: #f8fafc; border-bottom: 1px solid var(--border-color);">
                            <tr>
                                <th style="width: 4rem; padding: 0.75rem 1rem; text-align: left; color: var(--text-secondary); font-weight: 500; font-size: 0.875rem;">#</th>
                                @foreach($sheet->columns as $column)
                                    <th style="padding: 0.75rem 1rem; text-align: left; color: var(--text-primary); font-weight: 500; font-size: 0.875rem; min-width: 200px;">{{ $column }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody id="tableBody" style="border-top: none;">
                            @if($sheet->data && count($sheet->data) > 0)
                                @foreach($sheet->data as $rowIndex => $row)
                                    <tr data-row-index="{{ $rowIndex }}" style="background: {{ $rowIndex % 2 === 0 ? 'white' : 'rgba(248, 250, 252, 0.5)' }};">
                                        <td style="padding: 0.5rem 1rem; color: var(--text-secondary); font-size: 0.875rem;">{{ $rowIndex + 1 }}</td>
                                        @foreach($sheet->columns as $colIndex => $column)
                                            <td style="padding: 0.5rem 1rem;">
                                                <input type="text" 
                                                       class="form-control form-control-sm" 
                                                       name="data[{{ $rowIndex }}][{{ $colIndex }}]" 
                                                       value="{{ $row[$colIndex] ?? '' }}"
                                                       placeholder="Enter {{ $column }}"
                                                       style="width: 100%; padding: 0.5rem 0.75rem; border: 1px solid var(--border-color); border-radius: 0.5rem; background: white; color: var(--text-primary); font-size: 0.875rem; transition: all 0.2s;">
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            @else
                                <tr data-row-index="0" style="background: white;">
                                    <td style="padding: 0.5rem 1rem; color: var(--text-secondary); font-size: 0.875rem;">1</td>
                                    @foreach($sheet->columns as $colIndex => $column)
                                        <td style="padding: 0.5rem 1rem;">
                                            <input type="text" 
                                                   class="form-control form-control-sm" 
                                                   name="data[0][{{ $colIndex }}]" 
                                                   value=""
                                                   placeholder="Enter {{ $column }}"
                                                   style="width: 100%; padding: 0.5rem 0.75rem; border: 1px solid var(--border-color); border-radius: 0.5rem; background: white; color: var(--text-primary); font-size: 0.875rem; transition: all 0.2s;">
                                        </td>
                                    @endforeach
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </form>
        </div>
    </div>

    <div class="d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3">
            <span style="font-size: 0.875rem; color: var(--text-secondary);">Add rows:</span>
            <button type="button" class="btn btn-outline-primary btn-sm" onclick="addRows(5)" style="border-radius: 0.5rem; padding: 0.5rem 1rem; font-size: 0.875rem; font-weight: 500;">
                +5
            </button>
            <button type="button" class="btn btn-outline-primary btn-sm" onclick="addRows(10)" style="border-radius: 0.5rem; padding: 0.5rem 1rem; font-size: 0.875rem; font-weight: 500;">
                +10
            </button>
            <button type="button" class="btn btn-outline-primary btn-sm" onclick="addRows(20)" style="border-radius: 0.5rem; padding: 0.5rem 1rem; font-size: 0.875rem; font-weight: 500;">
                +20
            </button>
        </div>
        
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="d-flex align-items-center gap-2">
                <div id="saveStatus" style="font-size: 0.875rem; color: var(--text-secondary); display: flex; align-items: center; gap: 0.5rem;">
                    <i class="bi bi-check-circle" id="saveStatusIcon" style="display: none; color: var(--success-color);"></i>
                    <i class="bi bi-arrow-repeat spinner" id="saveStatusSpinner" style="display: none; animation: spin 1s linear infinite;"></i>
                    <span id="saveStatusText">All changes saved</span>
                </div>
                <div class="d-flex gap-1" style="border-left: 1px solid var(--border-color); padding-left: 0.75rem; margin-left: 0.75rem;">
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="undoBtn" style="border-radius: 0.375rem; padding: 0.375rem 0.75rem; font-size: 0.875rem;" disabled data-bs-toggle="tooltip" data-bs-placement="top" title="Undo (Ctrl+Z)">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="redoBtn" style="border-radius: 0.375rem; padding: 0.375rem 0.75rem; font-size: 0.875rem;" disabled data-bs-toggle="tooltip" data-bs-placement="top" title="Redo (Ctrl+Y)">
                        <i class="bi bi-arrow-clockwise"></i>
                    </button>
                </div>
            </div>
            <a href="{{ route('sheets.index') }}" class="btn btn-outline-secondary" style="border-radius: 0.5rem; padding: 0.875rem 1.25rem; font-weight: 500;" data-bs-toggle="tooltip" data-bs-placement="top" title="Go back to sheets list">
                <i class="bi bi-arrow-left"></i> <span class="d-none d-sm-inline">Cancel</span>
            </a>
            <a href="{{ route('sheets.export', $sheet->id) }}" class="btn btn-outline-primary" style="border-radius: 0.5rem; padding: 0.875rem 1.25rem; font-weight: 500;" data-bs-toggle="tooltip" data-bs-placement="top" title="Export this sheet to Excel">
                <i class="bi bi-download"></i> <span class="d-none d-sm-inline">Export</span>
            </a>
            <button type="submit" form="sheetForm" class="btn btn-primary" style="border-radius: 0.5rem; padding: 0.875rem 1.25rem; font-weight: 500; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);" data-bs-toggle="tooltip" data-bs-placement="top" title="Save your changes (Ctrl+S)">
                <span class="btn-text"><i class="bi bi-save"></i> <span class="d-none d-sm-inline">Save Changes</span><span class="d-sm-none">Save</span></span>
            </button>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    .spinner {
        animation: spin 1s linear infinite;
    }
</style>
@endpush

@push('scripts')
<script>
    const columns = @json($sheet->columns);
    const existingRowCount = {{ $sheet->data ? count($sheet->data) : 0 }};
    let rowCount = existingRowCount > 0 ? existingRowCount : 1;
    const card = document.querySelector('.card');
    const sheetId = {{ $sheet->id }};
    let autoSaveInterval;
    let hasUnsavedChanges = false;
    let isSaving = false;
    let lastSavedData = null;
    
    // Undo/Redo functionality
    let historyStack = [];
    let historyIndex = -1;
    const maxHistorySize = 50;
    
    function saveToHistory() {
        const currentData = getFormData();
        const dataString = JSON.stringify(currentData);
        
        // Remove any future history if we're not at the end
        if (historyIndex < historyStack.length - 1) {
            historyStack = historyStack.slice(0, historyIndex + 1);
        }
        
        // Don't save if it's the same as the last entry
        if (historyStack.length > 0 && historyStack[historyStack.length - 1] === dataString) {
            return;
        }
        
        historyStack.push(dataString);
        if (historyStack.length > maxHistorySize) {
            historyStack.shift();
        } else {
            historyIndex++;
        }
        
        updateUndoRedoButtons();
    }
    
    function restoreFromHistory(dataString) {
        try {
            const data = JSON.parse(dataString);
            
            // Restore title
            const titleInput = document.getElementById('title');
            if (titleInput) titleInput.value = data.title || '';
            
            // Restore direction
            const directionSelect = document.getElementById('direction');
            if (directionSelect) directionSelect.value = data.direction || 'ltr';
            
            // Restore data
            const inputs = document.querySelectorAll('#dataTable input[name^="data["]');
            inputs.forEach(input => {
                const match = input.name.match(/data\[(\d+)\]\[(\d+)\]/);
                if (match && data.data && data.data[match[1]] && data.data[match[1]][match[2]] !== undefined) {
                    input.value = data.data[match[1]][match[2]] || '';
                }
            });
            
            markAsUnsaved();
        } catch (e) {
            console.error('Error restoring from history:', e);
        }
    }
    
    function undo() {
        if (historyIndex > 0) {
            historyIndex--;
            restoreFromHistory(historyStack[historyIndex]);
            updateUndoRedoButtons();
        }
    }
    
    function redo() {
        if (historyIndex < historyStack.length - 1) {
            historyIndex++;
            restoreFromHistory(historyStack[historyIndex]);
            updateUndoRedoButtons();
        }
    }
    
    function updateUndoRedoButtons() {
        const undoBtn = document.getElementById('undoBtn');
        const redoBtn = document.getElementById('redoBtn');
        
        if (undoBtn) {
            undoBtn.disabled = historyIndex <= 0;
        }
        if (redoBtn) {
            redoBtn.disabled = historyIndex >= historyStack.length - 1;
        }
    }
    
    // Undo/Redo keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.key === 'z' && !e.shiftKey && e.target.tagName !== 'INPUT' && e.target.tagName !== 'TEXTAREA') {
            e.preventDefault();
            undo();
        } else if ((e.ctrlKey || e.metaKey) && (e.key === 'y' || (e.key === 'z' && e.shiftKey)) && e.target.tagName !== 'INPUT' && e.target.tagName !== 'TEXTAREA') {
            e.preventDefault();
            redo();
        }
    });
    
    // Undo/Redo button handlers
    const undoBtn = document.getElementById('undoBtn');
    const redoBtn = document.getElementById('redoBtn');
    
    if (undoBtn) {
        undoBtn.addEventListener('click', undo);
    }
    
    if (redoBtn) {
        redoBtn.addEventListener('click', redo);
    }
    
    // Update direction when selection changes
    document.getElementById('direction').addEventListener('change', function() {
        document.getElementById('sheetForm').setAttribute('dir', this.value);
        markAsUnsaved();
    });
    
    function addRows(count) {
        const tbody = document.getElementById('tableBody');
        const currentRowCount = tbody.children.length;
        
        for (let i = 0; i < count; i++) {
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
        
        rowCount += count;
        markAsUnsaved();
    }
    
    // Auto-save functionality
    function getFormData() {
        const form = document.getElementById('sheetForm');
        const formData = new FormData(form);
        const data = {};
        
        // Get title
        data.title = formData.get('title') || '';
        
        // Get direction
        data.direction = formData.get('direction') || 'ltr';
        
        // Get columns
        data.columns = columns;
        
        // Get data rows
        data.data = [];
        const inputs = form.querySelectorAll('input[name^="data["]');
        const rowData = {};
        inputs.forEach(input => {
            const name = input.name;
            const match = name.match(/data\[(\d+)\]\[(\d+)\]/);
            if (match) {
                const rowIndex = parseInt(match[1]);
                const colIndex = parseInt(match[2]);
                if (!rowData[rowIndex]) {
                    rowData[rowIndex] = [];
                }
                rowData[rowIndex][colIndex] = input.value || '';
            }
        });
        
        // Convert to array
        Object.keys(rowData).sort((a, b) => parseInt(a) - parseInt(b)).forEach(key => {
            data.data.push(rowData[key]);
        });
        
        return data;
    }
    
    function markAsUnsaved() {
        hasUnsavedChanges = true;
        updateSaveStatus('unsaved');
    }
    
    function updateSaveStatus(status) {
        const statusIcon = document.getElementById('saveStatusIcon');
        const statusSpinner = document.getElementById('saveStatusSpinner');
        const statusText = document.getElementById('saveStatusText');
        
        statusIcon.style.display = 'none';
        statusSpinner.style.display = 'none';
        
        if (status === 'saving') {
            statusSpinner.style.display = 'inline-block';
            statusText.textContent = 'Saving...';
            statusText.style.color = 'var(--text-secondary)';
        } else if (status === 'saved') {
            statusIcon.style.display = 'inline-block';
            statusText.textContent = 'All changes saved';
            statusText.style.color = 'var(--success-color)';
            hasUnsavedChanges = false;
        } else if (status === 'unsaved') {
            statusText.textContent = 'Unsaved changes';
            statusText.style.color = 'var(--warning-color)';
        } else if (status === 'error') {
            statusText.textContent = 'Error saving';
            statusText.style.color = 'var(--danger-color)';
        }
    }
    
    async function autoSave() {
        if (isSaving || !hasUnsavedChanges) return;
        
        const currentData = JSON.stringify(getFormData());
        if (currentData === lastSavedData) {
            hasUnsavedChanges = false;
            updateSaveStatus('saved');
            return;
        }
        
        isSaving = true;
        updateSaveStatus('saving');
        
        try {
            const formData = getFormData();
            const response = await fetch(`/sheets/${sheetId}/autosave`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(formData)
            });
            
            const result = await response.json();
            
            if (result.success) {
                lastSavedData = JSON.stringify(formData);
                updateSaveStatus('saved');
            } else {
                updateSaveStatus('error');
            }
        } catch (error) {
            console.error('Auto-save error:', error);
            updateSaveStatus('error');
        } finally {
            isSaving = false;
        }
    }
    
    // Track changes and save to history
    let historyTimeout;
    document.addEventListener('input', function(e) {
        if (e.target.closest('#sheetForm')) {
            markAsUnsaved();
            
            // Save to history (debounced)
            clearTimeout(historyTimeout);
            historyTimeout = setTimeout(function() {
                saveToHistory();
            }, 500);
        }
    });
    
    // Initialize history with current state
    setTimeout(function() {
        saveToHistory();
    }, 100);
    
    // Auto-save every 30 seconds
    autoSaveInterval = setInterval(autoSave, 30000);
    
    // Save on form submit
    document.getElementById('sheetForm').addEventListener('submit', function() {
        clearInterval(autoSaveInterval);
    });
    
    // Warn before leaving with unsaved changes
    window.addEventListener('beforeunload', function(e) {
        if (hasUnsavedChanges) {
            e.preventDefault();
            e.returnValue = 'You have unsaved changes. Are you sure you want to leave?';
            return e.returnValue;
        }
    });
    
    // Prevent navigation with unsaved changes
    document.querySelectorAll('a[href]').forEach(link => {
        link.addEventListener('click', function(e) {
            if (hasUnsavedChanges && !this.hasAttribute('data-ignore-unsaved')) {
                if (!confirm('You have unsaved changes. Are you sure you want to leave?')) {
                    e.preventDefault();
                }
            }
        });
    });
</script>
@endpush
