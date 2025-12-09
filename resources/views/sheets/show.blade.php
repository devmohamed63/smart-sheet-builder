@extends('layouts.app')

@section('title', 'View Sheet - ' . ($sheet->title ?: 'Untitled'))

@section('content')
<div style="max-width: 80rem; margin: 0 auto; padding: 0 1.5rem; margin-bottom: 4rem;">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center mb-4 gap-3" style="margin-top: 2rem;">
        <div class="flex-grow-1">
            <h1 style="font-weight: 700; font-size: 1.875rem; line-height: 2.25rem; margin-bottom: 0.5rem; color: var(--text-primary); letter-spacing: -0.025em;">
                <i class="bi bi-eye"></i> View Sheet
            </h1>
            <nav aria-label="breadcrumb" style="background: none; padding: 0; margin: 0;">
                <ol class="breadcrumb" style="background: none; padding: 0; margin: 0;">
                    <li class="breadcrumb-item">
                        <a href="{{ route('sheets.index') }}" style="color: var(--primary-color); text-decoration: none;">
                            My Sheets 
                            <span class="badge bg-primary ms-1" style="background: var(--primary-color);">{{ Auth::user()->sheets()->count() }}</span>
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page" style="color: var(--text-secondary);">
                        View Sheet #{{ $sheet->id }}
                    </li>
                </ol>
            </nav>
        </div>
        <div class="btn-group-vertical d-block d-sm-none" role="group">
            <a href="{{ route('sheets.edit', $sheet->id) }}" class="btn btn-primary mb-2" style="border-radius: 0.5rem; padding: 0.875rem 1.25rem; font-weight: 500;">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <div class="btn-group" role="group">
                <a href="{{ route('sheets.export', $sheet->id) }}" class="btn btn-success"
                   title="Export Excel: {{ $sheet->title ?: 'Sheet_' . $sheet->id }}_{{ date('Y-m-d') }}.xlsx"
                   style="border-radius: 0.5rem 0 0 0.5rem; padding: 0.875rem 1.25rem; font-weight: 500;">
                    <i class="bi bi-file-earmark-excel"></i> Excel
                </a>
                <a href="{{ route('sheets.export-csv', $sheet->id) }}" class="btn btn-outline-success"
                   title="Export CSV: {{ $sheet->title ?: 'Sheet_' . $sheet->id }}_{{ date('Y-m-d') }}.csv"
                   style="border-radius: 0 0.5rem 0.5rem 0; padding: 0.875rem 1.25rem; font-weight: 500;">
                    <i class="bi bi-filetype-csv"></i> CSV
                </a>
            </div>
        </div>
        <div class="btn-group d-none d-sm-flex" role="group">
            <a href="{{ route('sheets.edit', $sheet->id) }}" class="btn btn-primary" style="border-radius: 0.5rem; padding: 0.875rem 1.25rem; font-weight: 500;">
                <i class="bi bi-pencil"></i> <span class="d-none d-md-inline">Edit</span>
            </a>
            <a href="{{ route('sheets.export', $sheet->id) }}" class="btn btn-success"
               title="Export Excel: {{ $sheet->title ?: 'Sheet_' . $sheet->id }}_{{ date('Y-m-d') }}.xlsx"
               style="border-radius: 0.5rem; padding: 0.875rem 1.25rem; font-weight: 500;">
                <i class="bi bi-file-earmark-excel"></i> <span class="d-none d-md-inline">Excel</span>
            </a>
            <a href="{{ route('sheets.export-csv', $sheet->id) }}" class="btn btn-outline-success"
               title="Export CSV: {{ $sheet->title ?: 'Sheet_' . $sheet->id }}_{{ date('Y-m-d') }}.csv"
               style="border-radius: 0.5rem; padding: 0.875rem 1.25rem; font-weight: 500;">
                <i class="bi bi-filetype-csv"></i> <span class="d-none d-md-inline">CSV</span>
            </a>
        </div>
    </div>

    <!-- Sheet Information -->
    <div class="card border-0 mb-4" style="background: white; border-radius: 1rem; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05); border: 1px solid var(--border-color);">
        <div class="card-header border-0" style="background: linear-gradient(135deg, #dbeafe 0%, #eef2ff 100%); border-bottom: 1px solid var(--border-color); padding: 1rem 1.5rem;">
            <h5 class="mb-0" style="font-weight: 600; font-size: 1.125rem; color: var(--text-primary);">
                <i class="bi bi-info-circle"></i> Sheet Information
            </h5>
        </div>
        <div class="card-body" style="padding: 1.5rem;">
            <div class="row">
                <div class="col-12 col-lg-6">
                    <div style="margin-bottom: 1rem;">
                        <label style="font-weight: 600; font-size: 0.875rem; color: var(--text-primary); display: block; margin-bottom: 0.25rem;">Title:</label>
                        <p style="margin: 0; color: var(--text-secondary);">{{ $sheet->title ?: 'Untitled' }}</p>
                    </div>
                    @if($sheet->description)
                    <div style="margin-bottom: 1rem;">
                        <label style="font-weight: 600; font-size: 0.875rem; color: var(--text-primary); display: block; margin-bottom: 0.25rem;">Description:</label>
                        <p style="margin: 0; color: var(--text-secondary);">{{ $sheet->description }}</p>
                    </div>
                    @endif
                    <div style="margin-bottom: 1rem;">
                        <label style="font-weight: 600; font-size: 0.875rem; color: var(--text-primary); display: block; margin-bottom: 0.25rem;">Direction:</label>
                        <p style="margin: 0;">
                            @if($sheet->direction === 'rtl')
                                <span class="badge bg-primary" style="background: var(--primary-color);">Arabic (Right to Left)</span>
                            @else
                                <span class="badge bg-info" style="background: var(--info-color);">English (Left to Right)</span>
                            @endif
                        </p>
                    </div>
                </div>
                <div class="col-12 col-lg-6">
                    <div class="row">
                        <div class="col-6 col-sm-3 col-lg-6">
                            <div style="margin-bottom: 1rem;">
                                <label style="font-weight: 600; font-size: 0.875rem; color: var(--text-primary); display: block; margin-bottom: 0.25rem;">Columns:</label>
                                <p style="margin: 0;"><span class="badge bg-primary" style="background: var(--primary-color);">{{ count($sheet->columns ?? []) }}</span></p>
                            </div>
                        </div>
                        <div class="col-6 col-sm-3 col-lg-6">
                            <div style="margin-bottom: 1rem;">
                                <label style="font-weight: 600; font-size: 0.875rem; color: var(--text-primary); display: block; margin-bottom: 0.25rem;">Rows:</label>
                                <p style="margin: 0;"><span class="badge bg-success" style="background: var(--success-color);">{{ count($sheet->data ?? []) }}</span></p>
                            </div>
                        </div>
                        <div class="col-6 col-sm-3 col-lg-6">
                            <div style="margin-bottom: 1rem;">
                                <label style="font-weight: 600; font-size: 0.875rem; color: var(--text-primary); display: block; margin-bottom: 0.25rem;">Created At:</label>
                                <p style="margin: 0; font-size: 0.875rem; color: var(--text-secondary);">{{ $sheet->created_at->format('M d, Y H:i') }}</p>
                            </div>
                        </div>
                        <div class="col-6 col-sm-3 col-lg-6">
                            <div style="margin-bottom: 1rem;">
                                <label style="font-weight: 600; font-size: 0.875rem; color: var(--text-primary); display: block; margin-bottom: 0.25rem;">Updated At:</label>
                                <p style="margin: 0; font-size: 0.875rem; color: var(--text-secondary);">{{ $sheet->updated_at->format('M d, Y H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sheet Data -->
    @if(count($sheet->columns ?? []) > 0)
    <div class="card border-0" dir="{{ $sheet->direction ?? 'ltr' }}" style="background: white; border-radius: 1rem; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05); border: 1px solid var(--border-color);">
        <div class="card-header border-0" style="background: linear-gradient(135deg, #dbeafe 0%, #eef2ff 100%); border-bottom: 1px solid var(--border-color); padding: 1rem 1.5rem;">
            <h5 class="mb-0" style="font-weight: 600; font-size: 1.125rem; color: var(--text-primary);">
                <i class="bi bi-table"></i> Sheet Data
            </h5>
        </div>
        <div class="card-body p-0" style="overflow: visible;">
            <div class="table-responsive" style="overflow: visible;">
                <table class="table table-hover mb-0" style="margin-bottom: 0;">
                    <thead style="background: #f8fafc; border-bottom: 1px solid var(--border-color);">
                        <tr>
                            <th style="width: 4rem; padding: 0.75rem 1rem; text-align: left; color: var(--text-secondary); font-weight: 500; font-size: 0.875rem;">#</th>
                            @php
                                $columns = $sheet->columns ?? [];
                                if ($sheet->direction === 'rtl') {
                                    $columns = array_reverse($columns);
                                }
                            @endphp
                            @foreach($columns as $column)
                                <th style="padding: 0.75rem 1rem; text-align: left; color: var(--text-primary); font-weight: 500; font-size: 0.875rem;">{{ $column }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $data = $sheet->data ?? [];
                            $originalColumns = $sheet->columns ?? [];
                        @endphp
                        @forelse($data as $rowIndex => $row)
                            <tr style="background: {{ $rowIndex % 2 === 0 ? 'white' : 'rgba(248, 250, 252, 0.5)' }};">
                                <td style="padding: 0.75rem 1rem; color: var(--text-secondary); font-size: 0.875rem; font-weight: 500;">{{ $rowIndex + 1 }}</td>
                                @foreach($originalColumns as $colIndex => $column)
                                    @php
                                        $cellValue = $row[$colIndex] ?? '';
                                        $displayIndex = $sheet->direction === 'rtl' ? (count($originalColumns) - 1 - $colIndex) : $colIndex;
                                    @endphp
                                    <td style="padding: 0.75rem 1rem; color: var(--text-primary); font-size: 0.875rem;">{{ $cellValue }}</td>
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ count($originalColumns) + 1 }}" class="text-center py-5" style="color: var(--text-secondary);">
                                    <i class="bi bi-inbox" style="font-size: 3rem; display: block; margin-bottom: 1rem; opacity: 0.5;"></i>
                                    No data in this sheet
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @else
    <div class="card border-0" style="background: white; border-radius: 1rem; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05); border: 1px solid var(--border-color);">
        <div class="card-body text-center" style="padding: 4rem 2rem;">
            <i class="bi bi-exclamation-triangle" style="font-size: 3rem; color: var(--warning-color); display: block; margin-bottom: 1rem;"></i>
            <h4 style="font-weight: 600; font-size: 1.125rem; margin-bottom: 0.5rem; color: var(--text-primary);">No columns defined</h4>
            <p style="color: var(--text-secondary); margin-bottom: 1.5rem; font-size: 0.875rem;">This sheet does not have any columns defined.</p>
            <a href="{{ route('sheets.edit', $sheet->id) }}" class="btn btn-primary" style="border-radius: 0.5rem; padding: 0.875rem 1.5rem; font-weight: 500; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);">
                <i class="bi bi-pencil"></i> Edit Sheet
            </a>
        </div>
    </div>
    @endif
</div>
@endsection

@push('styles')
<style>
    .breadcrumb-item + .breadcrumb-item::before {
        content: "/";
        color: var(--text-secondary);
        padding: 0 0.5rem;
    }
</style>
@endpush
