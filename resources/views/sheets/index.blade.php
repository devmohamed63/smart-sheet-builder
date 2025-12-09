@extends('layouts.app')

@section('title', 'My Sheets - Sheet Builder')

@section('content')
<div style="max-width: 80rem; margin: 0 auto; padding: 3rem 1.5rem; margin-bottom: 4rem;">
    <!-- Breadcrumbs -->
    <nav aria-label="breadcrumb" style="margin-bottom: 1.5rem;">
        <ol class="breadcrumb" style="background: transparent; padding: 0; margin: 0; font-size: 0.875rem;">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color: var(--text-secondary); text-decoration: none;">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page" style="color: var(--text-primary);">My Sheets</li>
        </ol>
    </nav>
    
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center mb-4 gap-4">
        <div>
            <h1 style="font-weight: 700; font-size: 1.875rem; line-height: 2.25rem; margin-bottom: 0.5rem; color: var(--text-primary); letter-spacing: -0.025em;">My Sheets</h1>
            <p style="color: var(--text-secondary); font-size: 0.875rem; margin: 0;">
                Manage and organize all your spreadsheets
            </p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <div id="bulkActions" class="d-none d-flex gap-2 align-items-center" style="margin-right: auto;">
                <span id="selectedCount" style="font-size: 0.875rem; color: var(--text-secondary); margin-right: 0.5rem;">0 selected</span>
                <button type="button" class="btn btn-sm btn-outline-danger" id="bulkDeleteBtn" style="border-radius: 0.5rem; padding: 0.5rem 1rem; font-size: 0.875rem;">
                    <i class="bi bi-trash"></i> Delete Selected
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="clearSelectionBtn" style="border-radius: 0.5rem; padding: 0.5rem 1rem; font-size: 0.875rem;">
                    Clear
                </button>
            </div>
            <a href="{{ route('sheets.import') }}" class="btn btn-outline-primary" style="border-radius: 0.5rem; padding: 0.625rem 1.25rem; font-weight: 500;" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Import an Excel or CSV file">
                <i class="bi bi-upload"></i> <span class="d-none d-sm-inline">Import Excel</span>
            </a>
            <a href="{{ route('sheets.create') }}" class="btn btn-primary" style="box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.1); border-radius: 0.5rem; padding: 0.625rem 1.25rem; font-weight: 500;" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Create a new spreadsheet">
                <i class="bi bi-plus-circle"></i> <span class="d-none d-sm-inline">Create New Sheet</span>
            </a>
        </div>
    </div>

    @if($sheets->count() === 0)
        <!-- Empty State -->
        <div style="background: white; border-radius: 1rem; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05); border: 1px solid var(--border-color); padding: 4rem 2rem; text-align: center;">
            <div style="width: 5rem; height: 5rem; margin: 0 auto 1.5rem; background: #dbeafe; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                <i class="bi bi-table" style="font-size: 2.5rem; color: var(--primary-color);"></i>
            </div>
            <h3 style="font-weight: 600; font-size: 1.125rem; margin-bottom: 0.5rem; color: var(--text-primary);">No sheets yet</h3>
            <p style="color: var(--text-secondary); margin-bottom: 1.5rem; max-width: 28rem; margin-left: auto; margin-right: auto; font-size: 0.875rem; line-height: 1.625;">
                You haven't created any sheets yet. Get started by creating your first spreadsheet.
            </p>
            <a href="{{ route('sheets.create') }}" class="btn btn-primary" style="border-radius: 0.5rem; padding: 0.875rem 1.5rem; font-weight: 500; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);">
                Create Your First Sheet
            </a>
        </div>
    @else
        <!-- Filter Bar -->
        <div style="background: white; border-radius: 1rem; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05); border: 1px solid var(--border-color); padding: 1.5rem; margin-bottom: 1.5rem;">
            <form method="GET" action="{{ route('sheets.index') }}" id="filterForm">
                <div class="d-flex flex-column flex-lg-row gap-3">
                    <!-- Search Input -->
                    <div class="flex-grow-1 position-relative">
                        <i class="bi bi-search position-absolute" style="left: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-secondary); font-size: 1.25rem;"></i>
                        <input type="text" 
                               name="search" 
                               value="{{ request('search') }}" 
                               placeholder="Search sheets by title... (Ctrl+K)"
                               class="form-control"
                               id="searchInput"
                               style="padding-left: 3rem; padding: 0.75rem 1rem 0.75rem 3rem; border: 1px solid var(--border-color); border-radius: 0.5rem; background: white; font-size: 0.875rem; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);">
                    </div>

                    <!-- Sort By -->
                    <div style="width: 100%; max-width: 12rem;">
                        <select name="sort_by" class="form-select" style="padding: 0.75rem 1rem; border: 1px solid var(--border-color); border-radius: 0.5rem; font-size: 0.875rem;">
                            <option value="updated_at" {{ request('sort_by', 'updated_at') == 'updated_at' ? 'selected' : '' }}>Last Updated</option>
                            <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Date Created</option>
                            <option value="title" {{ request('sort_by') == 'title' ? 'selected' : '' }}>Title</option>
                        </select>
                    </div>

                    <!-- Sort Order -->
                    <div style="width: 100%; max-width: 10rem;">
                        <select name="sort_order" class="form-select" style="padding: 0.75rem 1rem; border: 1px solid var(--border-color); border-radius: 0.5rem; font-size: 0.875rem;">
                            <option value="desc" {{ request('sort_order', 'desc') == 'desc' ? 'selected' : '' }}>Descending</option>
                            <option value="asc" {{ request('sort_order') == 'asc' ? 'selected' : '' }}>Ascending</option>
                        </select>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex gap-2">
                        @if(request('search') || request('sort_by') != 'updated_at' || request('sort_order') != 'desc')
                            <a href="{{ route('sheets.index') }}" class="btn btn-outline-danger" style="border-radius: 0.5rem; padding: 0.75rem 1rem; border: 1px solid var(--danger-color); color: var(--danger-color);">
                                <i class="bi bi-x"></i>
                            </a>
                        @endif
                        <button type="submit" class="btn btn-outline-primary" style="border-radius: 0.5rem; padding: 0.75rem 1rem; border: 1px solid var(--primary-color); color: var(--primary-color);">
                            <i class="bi bi-funnel"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Results count -->
        @php
            $totalSheets = $sheets->total();
            $currentPage = $sheets->currentPage();
            $perPage = $sheets->perPage();
            $startIndex = ($currentPage - 1) * $perPage + 1;
            $endIndex = min($currentPage * $perPage, $totalSheets);
            $hasActiveFilters = request('search') || request('sort_by') != 'updated_at' || request('sort_order') != 'desc';
        @endphp
        <div class="d-flex justify-content-between align-items-center mb-3" style="margin-bottom: 1rem;">
            <p style="font-size: 0.875rem; color: var(--text-secondary); margin: 0;">
                Showing <span style="color: var(--text-primary); font-weight: 500;">{{ $startIndex }}</span> to 
                <span style="color: var(--text-primary); font-weight: 500;">{{ $endIndex }}</span> of 
                <span style="color: var(--text-primary); font-weight: 500;">{{ $totalSheets }}</span> 
                sheet{{ $totalSheets != 1 ? 's' : '' }}
            </p>
            @if($hasActiveFilters)
                <span class="d-inline-flex align-items-center gap-2 px-3 py-1" style="background: #dbeafe; border: 1px solid #bfdbfe; border-radius: 9999px; font-size: 0.875rem; color: #1e40af;">
                    <span style="width: 0.5rem; height: 0.5rem; background: #2563eb; border-radius: 50%;"></span>
                    Filters active
                </span>
            @endif
        </div>

        <!-- Table -->
        <div style="background: white; border-radius: 1rem; border: 1px solid var(--border-color); box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05); overflow: hidden;">
            <div class="table-responsive">
                <table class="table mb-0" style="margin-bottom: 0;">
                    <thead style="background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); border-bottom: 1px solid var(--border-color);">
                        <tr>
                            <th style="padding: 1rem 1.5rem; text-align: left; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-primary); font-weight: 600; width: 3rem;">
                                <input type="checkbox" id="selectAll" aria-label="Select all sheets" style="cursor: pointer;">
                            </th>
                            <th style="padding: 1rem 1.5rem; text-align: left; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-primary); font-weight: 600;">ID</th>
                            <th style="padding: 1rem 1.5rem; text-align: left; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-primary); font-weight: 600;">Title</th>
                            <th style="padding: 1rem 1.5rem; text-align: left; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-primary); font-weight: 600;">Created At</th>
                            <th style="padding: 1rem 1.5rem; text-align: left; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-primary); font-weight: 600;">Updated At</th>
                            <th style="padding: 1rem 1.5rem; text-align: left; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-primary); font-weight: 600;">Actions</th>
                        </tr>
                    </thead>
                    <tbody style="border-top: 1px solid var(--border-color);">
                        @foreach($sheets as $sheet)
                            <tr style="border-bottom: 1px solid #f1f5f9; transition: background-color 0.2s;">
                                <td style="padding: 1rem 1.5rem; width: 3rem;">
                                    <input type="checkbox" class="sheet-checkbox" value="{{ $sheet->id }}" aria-label="Select sheet {{ $sheet->title ?: 'Untitled' }}" style="cursor: pointer;">
                                </td>
                                <td style="padding: 1rem 1.5rem; color: var(--text-primary);">{{ $sheet->id }}</td>
                                <td style="padding: 1rem 1.5rem; color: var(--text-primary);">
                                    <strong>{{ $sheet->title ?: 'Untitled' }}</strong>
                                    <div class="d-md-none mt-1" style="margin-top: 0.25rem; font-size: 0.75rem; color: var(--text-secondary);">
                                        <div>Created: {{ $sheet->created_at->format('M d, Y') }}</div>
                                        <div>Updated: {{ $sheet->updated_at->format('M d, Y') }}</div>
                                    </div>
                                </td>
                                <td class="d-none d-md-table-cell" style="padding: 1rem 1.5rem; color: var(--text-primary);">{{ $sheet->created_at->format('M d, Y') }}</td>
                                <td class="d-none d-md-table-cell" style="padding: 1rem 1.5rem; color: var(--text-primary);">{{ $sheet->updated_at->format('M d, Y') }}</td>
                                <td style="padding: 1rem 1.5rem;">
                                    <div class="d-flex flex-wrap gap-2">
                                        <a href="{{ route('sheets.edit', $sheet->id) }}" class="btn btn-sm btn-primary" style="border-radius: 0.375rem; padding: 0.5rem 0.75rem; font-size: 0.875rem; min-height: 44px; min-width: 44px; display: flex; align-items: center; justify-content: center;" aria-label="Edit sheet {{ $sheet->title ?: 'Untitled' }}">
                                            <i class="bi bi-pencil" aria-hidden="true"></i> <span class="d-none d-sm-inline">Edit</span>
                                        </a>
                                        <a href="{{ route('sheets.export', $sheet->id) }}" class="btn btn-sm btn-outline-primary" style="border-radius: 0.375rem; padding: 0.5rem 0.75rem; font-size: 0.875rem; border: 1px solid var(--primary-color); color: var(--primary-color); min-height: 44px; min-width: 44px; display: flex; align-items: center; justify-content: center;" aria-label="Export sheet {{ $sheet->title ?: 'Untitled' }}">
                                            <i class="bi bi-download" aria-hidden="true"></i> <span class="d-none d-sm-inline">Export</span>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger delete-sheet-btn" 
                                                data-sheet-id="{{ $sheet->id }}" 
                                                data-sheet-title="{{ $sheet->title ?: 'Untitled' }}"
                                                data-bs-toggle="modal" 
                                                data-bs-target="#deleteSheetModal"
                                                aria-label="Delete sheet {{ $sheet->title ?: 'Untitled' }}"
                                                style="border-radius: 0.375rem; padding: 0.5rem 0.75rem; font-size: 0.875rem; border: 1px solid var(--danger-color); color: var(--danger-color); min-height: 44px; min-width: 44px; display: flex; align-items: center; justify-content: center;">
                                            <i class="bi bi-trash" aria-hidden="true"></i> <span class="visually-hidden">Delete</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        @if($sheets->hasPages())
            <div class="mt-4 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3">
                <div style="font-size: 0.875rem; color: var(--text-secondary);">
                    Showing <span style="color: var(--text-primary); font-weight: 500;">{{ $startIndex }}</span> to 
                    <span style="color: var(--text-primary); font-weight: 500;">{{ $endIndex }}</span> of 
                    <span style="color: var(--text-primary); font-weight: 500;">{{ $totalSheets }}</span> result{{ $totalSheets != 1 ? 's' : '' }}
                </div>
                
                <div class="d-flex align-items-center gap-2">
                    @if($sheets->onFirstPage())
                        <button class="btn btn-sm btn-outline-secondary" disabled style="border-radius: 0.375rem; padding: 0.5rem 0.75rem;">
                            <i class="bi bi-chevron-left"></i>
                        </button>
                    @else
                        <a href="{{ $sheets->previousPageUrl() }}" class="btn btn-sm btn-outline-primary" style="border-radius: 0.375rem; padding: 0.5rem 0.75rem;">
                            <i class="bi bi-chevron-left"></i> <span class="d-none d-sm-inline">Previous</span>
                        </a>
                    @endif

                    @foreach($sheets->getUrlRange(max(1, $sheets->currentPage() - 2), min($sheets->lastPage(), $sheets->currentPage() + 2)) as $page => $url)
                        @if($page == $sheets->currentPage())
                            <span class="btn btn-sm btn-primary" style="border-radius: 0.375rem; padding: 0.5rem 0.75rem; pointer-events: none;">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="btn btn-sm btn-outline-primary" style="border-radius: 0.375rem; padding: 0.5rem 0.75rem;">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if($sheets->hasMorePages())
                        <a href="{{ $sheets->nextPageUrl() }}" class="btn btn-sm btn-outline-primary" style="border-radius: 0.375rem; padding: 0.5rem 0.75rem;">
                            <span class="d-none d-sm-inline">Next</span> <i class="bi bi-chevron-right"></i>
                        </a>
                    @else
                        <button class="btn btn-sm btn-outline-secondary" disabled style="border-radius: 0.375rem; padding: 0.5rem 0.75rem;">
                            <i class="bi bi-chevron-right"></i>
                        </button>
                    @endif
                </div>

                <div class="d-flex align-items-center gap-2">
                    <label style="font-size: 0.875rem; color: var(--text-secondary); margin: 0;">Per page:</label>
                    <select class="form-select form-select-sm" style="width: auto; padding: 0.5rem 0.75rem; border-radius: 0.375rem; font-size: 0.875rem;" onchange="window.location.href='{{ route('sheets.index') }}?per_page=' + this.value + '&{{ http_build_query(request()->except('per_page', 'page')) }}'">
                        <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                        <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>20</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                    </select>
                </div>
            </div>
        @endif
    @endif
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteSheetModal" tabindex="-1" aria-labelledby="deleteSheetModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 28rem;">
        <div class="modal-content" style="border-radius: 1rem; border: 1px solid var(--border-color); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1); background: white;">
            <div class="modal-header" style="background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%); color: white; border-radius: 1rem 1rem 0 0; border: none; padding: 1rem 1.25rem;">
                <div class="d-flex align-items-center gap-2">
                    <div class="modal-icon-wrapper" style="width: 2.5rem; height: 2.5rem; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-exclamation-triangle-fill" style="font-size: 1.25rem;"></i>
                    </div>
                    <div>
                        <h5 class="modal-title mb-0" id="deleteSheetModalLabel" style="font-weight: 700; font-size: 1.125rem;">Delete Sheet</h5>
                        <p class="mb-0 mt-1" style="opacity: 0.9; font-size: 0.75rem;">This action cannot be undone</p>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="padding: 1.5rem; background: white;">
                <div class="text-center mb-3">
                    <div style="width: 4rem; height: 4rem; margin: 0 auto; background: linear-gradient(135deg, rgba(37, 99, 235, 0.1) 0%, rgba(79, 70, 229, 0.05) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-trash3" style="font-size: 1.75rem; color: #2563eb;"></i>
                    </div>
                </div>
                <h6 class="text-center mb-2" style="color: var(--text-primary); font-weight: 600; font-size: 1rem;">
                    Are you sure you want to delete this sheet?
                </h6>
                <p class="text-center text-muted mb-3" style="font-size: 0.875rem; line-height: 1.5; color: var(--text-secondary);">
                    The sheet <strong id="sheetTitleToDelete" style="color: var(--primary-color);"></strong> will be permanently deleted.<br>
                    <span style="color: #2563eb; font-weight: 600;">This action cannot be undone.</span>
                </p>
                <div class="alert alert-warning d-flex align-items-center gap-2" style="background: linear-gradient(135deg, rgba(245, 158, 11, 0.1) 0%, rgba(245, 158, 11, 0.05) 100%); border: 2px solid rgba(245, 158, 11, 0.3); border-radius: 0.75rem; padding: 0.75rem;">
                    <i class="bi bi-info-circle" style="font-size: 1rem; color: var(--warning-color);"></i>
                    <small style="color: var(--text-primary); font-size: 0.8125rem;">All data associated with this sheet will be permanently deleted.</small>
                </div>
            </div>
            <div class="modal-footer" style="border: none; padding: 1rem 1.25rem; background: var(--light-bg); border-radius: 0 0 1rem 1rem;">
                <form id="deleteSheetForm" method="POST" style="width: 100%;">
                    @csrf
                    @method('DELETE')
                    <div class="d-flex justify-content-between gap-2 w-100">
                        <button type="button" class="btn btn-secondary flex-fill" data-bs-dismiss="modal" style="border-radius: 0.5rem; padding: 0.625rem 1rem; font-size: 0.875rem;">
                            <i class="bi bi-x-circle"></i> Cancel
                        </button>
                        <button type="submit" class="btn flex-fill" style="border-radius: 0.5rem; background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%); border: none; color: white; padding: 0.625rem 1rem; font-size: 0.875rem;">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Single delete functionality
        const deleteButtons = document.querySelectorAll('.delete-sheet-btn');
        const deleteModal = document.getElementById('deleteSheetModal');
        const deleteForm = document.getElementById('deleteSheetForm');
        const sheetTitleElement = document.getElementById('sheetTitleToDelete');
        
        deleteButtons.forEach(button => {
            button.addEventListener('click', function() {
                const sheetId = this.getAttribute('data-sheet-id');
                const sheetTitle = this.getAttribute('data-sheet-title');
                
                sheetTitleElement.textContent = sheetTitle;
                deleteForm.action = `/sheets/${sheetId}`;
            });
        });

        // Debounced search input with search history
        const searchInput = filterForm.querySelector('input[name="search"]');
        if (searchInput) {
            let searchTimeout;
            const searchHistoryKey = 'sheet_search_history';
            
            // Load search history
            function loadSearchHistory() {
                const history = JSON.parse(localStorage.getItem(searchHistoryKey) || '[]');
                return history.slice(0, 5); // Keep last 5 searches
            }
            
            // Save to search history
            function saveToHistory(term) {
                if (!term || term.trim().length < 2) return;
                let history = loadSearchHistory();
                history = history.filter(h => h !== term);
                history.unshift(term);
                localStorage.setItem(searchHistoryKey, JSON.stringify(history.slice(0, 5)));
            }
            
            // Highlight search results
            function highlightSearchTerm(text, term) {
                if (!term) return text;
                const regex = new RegExp(`(${term})`, 'gi');
                return text.replace(regex, '<mark style="background: #fef3c7; padding: 0.125rem 0.25rem; border-radius: 0.25rem;">$1</mark>');
            }
            
            // Apply highlighting to table
            function applyHighlighting(term) {
                if (!term) {
                    document.querySelectorAll('mark').forEach(mark => {
                        const parent = mark.parentNode;
                        parent.replaceChild(document.createTextNode(mark.textContent), mark);
                        parent.normalize();
                    });
                    return;
                }
                
                const cells = document.querySelectorAll('tbody td');
                cells.forEach(cell => {
                    const text = cell.textContent;
                    if (text.toLowerCase().includes(term.toLowerCase())) {
                        cell.innerHTML = highlightSearchTerm(text, term);
                    }
                });
            }
            
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                const term = this.value.trim();
                
                if (term.length >= 2) {
                    applyHighlighting(term);
                } else {
                    applyHighlighting('');
                }
                
                searchTimeout = setTimeout(function() {
                    if (term.length >= 2) {
                        saveToHistory(term);
                    }
                    filterForm.submit();
                }, 300); // 300ms debounce
            });
            
            // Clear search button
            const clearBtn = document.createElement('button');
            clearBtn.type = 'button';
            clearBtn.className = 'btn btn-sm';
            clearBtn.innerHTML = '<i class="bi bi-x"></i>';
            clearBtn.style.cssText = 'position: absolute; right: 0.5rem; top: 50%; transform: translateY(-50%); border: none; background: transparent; color: var(--text-secondary); padding: 0.25rem; display: none;';
            clearBtn.setAttribute('aria-label', 'Clear search');
            clearBtn.addEventListener('click', function() {
                searchInput.value = '';
                searchInput.focus();
                applyHighlighting('');
                filterForm.submit();
            });
            
            searchInput.parentElement.style.position = 'relative';
            searchInput.parentElement.appendChild(clearBtn);
            
            searchInput.addEventListener('input', function() {
                clearBtn.style.display = this.value ? 'block' : 'none';
            });
            
            if (searchInput.value) {
                clearBtn.style.display = 'block';
                applyHighlighting(searchInput.value);
            }
        }
        
        // Auto-submit filter form on change
        if (filterForm) {
            const selects = filterForm.querySelectorAll('select');
            selects.forEach(select => {
                select.addEventListener('change', function() {
                    filterForm.submit();
                });
            });
        }
    });
</script>
@endpush

@push('styles')
<style>
    tbody tr:hover {
        background-color: #f8fafc !important;
    }
</style>
@endpush
