@extends('layouts.app')

@section('title', 'Import Excel File - Sheet Builder')

@section('content')
<div style="max-width: 48rem; margin: 0 auto; padding: 0 1.5rem; margin-bottom: 4rem;">
    <div style="margin-top: 2rem; margin-bottom: 2rem;">
        <h1 style="font-weight: 700; font-size: 1.875rem; line-height: 2.25rem; margin-bottom: 0.5rem; color: var(--text-primary); letter-spacing: -0.025em;">Import Excel File</h1>
        <p style="color: var(--text-secondary); font-size: 0.875rem; margin: 0;">Upload an Excel file (.xlsx, .xls, or .csv) to create a new sheet</p>
    </div>
    
    <div class="card border-0" style="background: white; border-radius: 1rem; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05); border: 1px solid var(--border-color); padding: 2rem;">
        <form action="{{ route('sheets.import.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div style="margin-bottom: 1.5rem;">
                <label for="file" style="display: block; margin-bottom: 0.5rem; font-size: 0.875rem; color: var(--text-primary); font-weight: 500;">
                    Excel File <span style="color: var(--danger-color);">*</span>
                </label>
                <input type="file" 
                       class="form-control @error('file') is-invalid @enderror" 
                       id="file" 
                       name="file" 
                       accept=".xlsx,.xls,.csv"
                       required
                       style="width: 100%; padding: 0.75rem 1rem; border: 1px solid var(--border-color); border-radius: 0.5rem; background: white; color: var(--text-primary); font-size: 0.875rem; transition: all 0.2s; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);">
                <small style="display: block; margin-top: 0.375rem; font-size: 0.875rem; color: var(--text-secondary);">
                    Supported formats: .xlsx, .xls, .csv (Max size: 10MB)
                </small>
                @error('file')
                    <div class="invalid-feedback d-block" style="margin-top: 0.375rem; font-size: 0.875rem; color: var(--danger-color);">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label for="title" style="display: block; margin-bottom: 0.5rem; font-size: 0.875rem; color: var(--text-primary); font-weight: 500;">
                    Sheet Title (Optional)
                </label>
                <input type="text" 
                       class="form-control @error('title') is-invalid @enderror" 
                       id="title" 
                       name="title" 
                       value="{{ old('title') }}" 
                       placeholder="Leave empty to use filename"
                       style="width: 100%; padding: 0.75rem 1rem; border: 1px solid var(--border-color); border-radius: 0.5rem; background: white; color: var(--text-primary); font-size: 0.875rem; transition: all 0.2s; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);">
                @error('title')
                    <div class="invalid-feedback d-block" style="margin-top: 0.375rem; font-size: 0.875rem; color: var(--danger-color);">{{ $message }}</div>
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

            <div class="alert alert-info d-flex align-items-start gap-2" style="background: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(59, 130, 246, 0.05) 100%); border: 1px solid rgba(59, 130, 246, 0.3); border-radius: 0.75rem; padding: 1rem; margin-bottom: 1.5rem;">
                <i class="bi bi-info-circle" style="font-size: 1.25rem; color: var(--primary-color); flex-shrink: 0; margin-top: 0.125rem;"></i>
                <div style="font-size: 0.875rem; color: var(--text-primary);">
                    <strong>Note:</strong> The first row of your Excel file will be used as column headers. Make sure your file has headers in the first row.
                </div>
            </div>

            <div class="d-flex justify-content-end align-items-center gap-3 pt-4" style="padding-top: 1rem; border-top: 1px solid var(--border-color);">
                <a href="{{ route('sheets.index') }}" class="btn btn-outline-secondary" style="border-radius: 0.5rem; padding: 0.875rem 1.25rem; font-weight: 500;">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary" style="border-radius: 0.5rem; padding: 0.875rem 1.25rem; font-weight: 500; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);">
                    <span class="btn-text"><i class="bi bi-upload"></i> Import File</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

