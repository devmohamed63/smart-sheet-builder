@extends('layouts.app')

@section('title', 'Create New Sheet - Sheet Builder')

@section('content')
<div style="max-width: 48rem; margin: 0 auto; padding: 0 1.5rem; margin-bottom: 4rem;">
    <div style="margin-top: 2rem; margin-bottom: 2rem;">
        <h1 style="font-weight: 700; font-size: 1.875rem; line-height: 2.25rem; margin-bottom: 0.5rem; color: var(--text-primary); letter-spacing: -0.025em;">Create New Sheet</h1>
        <p style="color: var(--text-secondary); font-size: 0.875rem; margin: 0;">Step 1 of 2: Define your sheet structure</p>
        
        <!-- Progress Indicator -->
        <div class="mt-4" style="margin-top: 1.5rem;">
            <div class="d-flex align-items-center gap-2" style="gap: 0.5rem;">
                <div style="flex: 1; height: 4px; background: #2563eb; border-radius: 2px;"></div>
                <div style="flex: 1; height: 4px; background: #e2e8f0; border-radius: 2px;"></div>
            </div>
            <div class="d-flex justify-content-between mt-2" style="margin-top: 0.5rem;">
                <span style="font-size: 0.75rem; color: #2563eb; font-weight: 500;">Step 1: Structure</span>
                <span style="font-size: 0.75rem; color: var(--text-secondary);">Step 2: Data</span>
            </div>
        </div>
    </div>
    
    <div class="card border-0" style="background: white; border-radius: 1rem; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05); border: 1px solid var(--border-color); padding: 2rem;">
        <form action="{{ route('sheets.build') }}" method="POST">
            @csrf

            <div style="margin-bottom: 1.5rem;">
                <label for="title" style="display: block; margin-bottom: 0.5rem; font-size: 0.875rem; color: var(--text-primary); font-weight: 500;">
                    Sheet Title
                </label>
                <input type="text" 
                       class="form-control @error('title') is-invalid @enderror" 
                       id="title" 
                       name="title" 
                       value="{{ old('title') }}" 
                       placeholder="e.g., Product Inventory"
                       style="width: 100%; padding: 0.75rem 1rem; border: 1px solid var(--border-color); border-radius: 0.5rem; background: white; color: var(--text-primary); font-size: 0.875rem; transition: all 0.2s; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);">
                @error('title')
                    <div class="invalid-feedback d-block" style="margin-top: 0.375rem; font-size: 0.875rem; color: var(--danger-color);">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label class="form-label" style="display: block; margin-bottom: 0.5rem; font-size: 0.875rem; color: var(--text-primary); font-weight: 500;">
                    Columns
                </label>
                <div id="columnsContainer" style="margin-bottom: 0.75rem;">
                    @if(old('columns'))
                        @foreach(old('columns') as $index => $column)
                            <div class="d-flex align-items-center gap-2 mb-3 column-input-group">
                                <input type="text" 
                                       class="form-control @error('columns.' . $index) is-invalid @enderror" 
                                       name="columns[]" 
                                       value="{{ $column }}" 
                                       placeholder="Column {{ $index + 1 }} (e.g., {{ $index === 0 ? 'Name' : ($index === 1 ? 'Email' : 'Status') }})"
                                       required
                                       style="flex: 1; padding: 0.75rem 1rem; border: 1px solid var(--border-color); border-radius: 0.5rem; background: white; color: var(--text-primary); font-size: 0.875rem; transition: all 0.2s; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);">
                                @if(count(old('columns')) > 1)
                                    <button type="button" class="btn btn-outline-danger remove-column-btn" style="width: 2.5rem; height: 2.5rem; padding: 0; border-radius: 0.5rem; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-x"></i>
                                    </button>
                                @endif
                            </div>
                        @endforeach
                    @else
                        <div class="d-flex align-items-center gap-2 mb-3 column-input-group">
                            <input type="text" 
                                   class="form-control" 
                                   name="columns[]" 
                                   placeholder="Column 1 (e.g., Name)"
                                   required
                                   style="flex: 1; padding: 0.75rem 1rem; border: 1px solid var(--border-color); border-radius: 0.5rem; background: white; color: var(--text-primary); font-size: 0.875rem; transition: all 0.2s; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);">
                        </div>
                    @endif
                </div>
                <button type="button" class="btn btn-outline-primary btn-sm" id="addColumnBtn" style="border-radius: 0.5rem; padding: 0.5rem 1rem; font-size: 0.875rem; font-weight: 500;">
                    <i class="bi bi-plus-circle"></i> Add Column
                </button>
                @error('columns')
                    <div class="text-danger small mt-2 fw-bold" style="font-size: 0.875rem; color: var(--danger-color); margin-top: 0.5rem;">{{ $message }}</div>
                @enderror
                @error('columns.*')
                    <div class="text-danger small mt-2 fw-bold" style="font-size: 0.875rem; color: var(--danger-color); margin-top: 0.5rem;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label for="direction" class="form-label" style="display: block; margin-bottom: 0.5rem; font-size: 0.875rem; color: var(--text-primary); font-weight: 500;">
                    Sheet Direction
                </label>
                <select class="form-select @error('direction') is-invalid @enderror" 
                        id="direction" 
                        name="direction" 
                        required
                        style="width: 100%; padding: 0.75rem 1rem; border: 1px solid var(--border-color); border-radius: 0.5rem; background: white; color: var(--text-primary); font-size: 0.875rem; transition: all 0.2s; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);">
                    <option value="ltr" {{ old('direction', 'ltr') == 'ltr' ? 'selected' : '' }}>English (Left to Right)</option>
                    <option value="rtl" {{ old('direction') == 'rtl' ? 'selected' : '' }}>Arabic (Right to Left)</option>
                </select>
                @error('direction')
                    <div class="invalid-feedback d-block" style="margin-top: 0.375rem; font-size: 0.875rem; color: var(--danger-color);">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label for="rows" style="display: block; margin-bottom: 0.5rem; font-size: 0.875rem; color: var(--text-primary); font-weight: 500;">
                    Number of Rows
                </label>
                <input type="number" 
                       class="form-control @error('rows') is-invalid @enderror" 
                       id="rows" 
                       name="rows" 
                       value="{{ old('rows', 10) }}" 
                       min="1" 
                       max="1000" 
                       required
                       style="width: 100%; padding: 0.75rem 1rem; border: 1px solid var(--border-color); border-radius: 0.5rem; background: white; color: var(--text-primary); font-size: 0.875rem; transition: all 0.2s; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);">
                <small style="display: block; margin-top: 0.375rem; font-size: 0.875rem; color: var(--text-secondary);">Initial number of rows to create in the sheet.</small>
                @error('rows')
                    <div class="invalid-feedback d-block" style="margin-top: 0.375rem; font-size: 0.875rem; color: var(--danger-color);">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end align-items-center gap-3 pt-4" style="padding-top: 1rem; border-top: 1px solid var(--border-color);">
                <a href="{{ route('sheets.index') }}" class="btn btn-outline-secondary" style="border-radius: 0.5rem; padding: 0.875rem 1.25rem; font-weight: 500;">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary" style="border-radius: 0.5rem; padding: 0.875rem 1.25rem; font-weight: 500; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);">
                    <span class="btn-text">Next <i class="bi bi-arrow-right"></i></span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('columnsContainer');
        const addBtn = document.getElementById('addColumnBtn');
        
        // Add new column input
        addBtn.addEventListener('click', function() {
            const columnCount = container.querySelectorAll('.column-input-group').length;
            const newInput = document.createElement('div');
            newInput.className = 'd-flex align-items-center gap-2 mb-3 column-input-group';
            newInput.innerHTML = `
                <input type="text" 
                       class="form-control" 
                       name="columns[]" 
                       placeholder="Column ${columnCount + 1} (e.g., Status)"
                       required
                       style="flex: 1; padding: 0.75rem 1rem; border: 1px solid var(--border-color); border-radius: 0.5rem; background: white; color: var(--text-primary); font-size: 0.875rem; transition: all 0.2s; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);">
                <button type="button" class="btn btn-outline-danger remove-column-btn" style="width: 2.5rem; height: 2.5rem; padding: 0; border-radius: 0.5rem; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-x"></i>
                </button>
            `;
            container.appendChild(newInput);
            updateRemoveButtons();
        });
        
        // Remove column input
        container.addEventListener('click', function(e) {
            if (e.target.closest('.remove-column-btn')) {
                const inputGroup = e.target.closest('.column-input-group');
                if (inputGroup && container.querySelectorAll('.column-input-group').length > 1) {
                    inputGroup.remove();
                    updateRemoveButtons();
                }
            }
        });
        
        // Update remove buttons state
        function updateRemoveButtons() {
            const columnGroups = container.querySelectorAll('.column-input-group');
            columnGroups.forEach((group, index) => {
                let removeBtn = group.querySelector('.remove-column-btn');
                if (columnGroups.length > 1) {
                    // Show remove button if more than 1 column
                    if (!removeBtn) {
                        // Create remove button if it doesn't exist
                        removeBtn = document.createElement('button');
                        removeBtn.type = 'button';
                        removeBtn.className = 'btn btn-outline-danger remove-column-btn';
                        removeBtn.style.cssText = 'width: 2.5rem; height: 2.5rem; padding: 0; border-radius: 0.5rem; display: flex; align-items: center; justify-content: center;';
                        removeBtn.innerHTML = '<i class="bi bi-x"></i>';
                        group.appendChild(removeBtn);
                    } else {
                        removeBtn.style.display = 'flex';
                    }
                } else {
                    // Hide or remove button if only 1 column
                    if (removeBtn) {
                        removeBtn.style.display = 'none';
                    }
                }
            });
        }
        
        // Initial update
        updateRemoveButtons();
    });
</script>
@endpush
