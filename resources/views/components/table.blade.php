@props([
    'headers' => [],
    'rows' => [],
    'searchPlaceholder' => 'Cari...',
    'addButtonText' => null,
    'addButtonUrl' => null,
    'showSearch' => true,
    'showFilters' => false,
    'filters' => [],
])

<div class="bg-white rounded-lg shadow">
    <style>
        /* Mobile-friendly table: hide header and stack cells */
        @media (max-width: 767px) {
            .mobile-table thead { display: none; }
            .mobile-table, .mobile-table tbody, .mobile-table tr, .mobile-table td { display: block; width: 100%; }
            .mobile-table tr { margin-bottom: 0.75rem; border-bottom: 1px solid #e5e7eb; padding-bottom: 0.5rem; }
            .mobile-table td { display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 1rem; }
            .mobile-table td + td { margin-top: 0; }
            .mobile-table td .meta { color: #6b7280; font-size: 0.875rem; }
        }
    </style>
    <!-- Header with search and filters -->
    @if($showSearch || $showFilters || $addButtonText)
    <div class="p-4 border-b">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div class="flex-1 flex flex-col md:flex-row gap-3">
                <form action="" method="GET" class="flex-1 flex flex-col md:flex-row gap-3" id="tableFilterForm">
                @if($showSearch)
                <!-- Search Input -->
                <div class="relative flex-1 max-w-md">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text" 
                           name="search"
                           id="liveSearchInput"
                           value="{{ request('search') }}"
                           placeholder="{{ $searchPlaceholder }}" 
                           class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-red-500 focus:border-red-500 text-sm">
                </div>
                @endif

                @if($showFilters && count($filters) > 0)
                <!-- Filter Dropdowns -->
                <div class="flex gap-2">
                    @foreach($filters as $index => $filter)
                    <select name="status" 
                            class="filter-select px-3 py-2 border border-gray-300 rounded-lg focus:ring-red-500 focus:border-red-500 bg-white text-sm">
                        <option value="">{{ $filter['label'] }}</option>
                        @foreach($filter['options'] as $option)
                        <option value="{{ $option['value'] }}" {{ request('status') == $option['value'] ? 'selected' : '' }}>{{ $option['label'] }}</option>
                        @endforeach
                    </select>
                    @endforeach
                
                </div>
                @endif
                </form>
            </div>

            @if($addButtonText && $addButtonUrl)
            <!-- Add Button -->
            <a href="{{ $addButtonUrl }}" class="inline-flex items-center justify-center md:justify-start w-full md:w-auto px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg transition text-sm font-medium">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                {{ $addButtonText }}
            </a>
            @endif
        </div>
    </div>
    @endif

    <!-- Table -->
    <div class="overflow-x-auto relative min-h-[200px]" id="tableContainer">
        {{-- Loading Indicator (Hidden by default) --}}
        <div id="tableLoading" class="absolute inset-0 bg-white/50 z-10 hidden flex items-center justify-center backdrop-blur-[1px]">
            <svg class="animate-spin h-8 w-8 text-red-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
        </div>

        <table class="w-full mobile-table">
            <thead class="bg-gray-50 border-b">
                <tr>
                    @foreach($headers as $header)
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        {{ $header }}
                    </th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                {{ $slot }}
            </tbody>
        </table>
    </div>
</div>

<script>
// AJAX Live Search & Filter
document.addEventListener('DOMContentLoaded', function() {
    let searchTimeout = null;
    const searchInput = document.getElementById('liveSearchInput');
    const form = document.getElementById('tableFilterForm');
    const tableBody = document.querySelector('table.mobile-table tbody');
    const tableContainer = document.getElementById('tableContainer');
    const loadingIndicator = document.getElementById('tableLoading');
    const filterSelects = document.querySelectorAll('.filter-select');

    if (searchInput && form && tableBody) {
        
        // Prevent default form submission
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            performSearch();
        });

        // Search Input Listener
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(performSearch, 400); // Debounce
        });

        // Filter Dropdowns Listeners
        filterSelects.forEach(select => {
            select.addEventListener('change', performSearch);
        });

        function performSearch() {
            const url = new URL(window.location.href);
            const formData = new FormData(form);
            
            // Build Query Params
            for (const [key, value] of formData) {
                if (value) {
                    url.searchParams.set(key, value);
                } else {
                    url.searchParams.delete(key);
                }
            }
            
            // Reset to page 1 on new search/filter
            url.searchParams.delete('page');

            // Show Loading
            if (loadingIndicator) loadingIndicator.classList.remove('hidden');

            fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newBody = doc.querySelector('table.mobile-table tbody');
                
                if (newBody) {
                    tableBody.innerHTML = newBody.innerHTML;
                    
                    // Re-initialize any javascript plugins inside the table if necessary
                    // (e.g. tooltips, toggles) - but standard event listeners on buttons usually okay
                }

                // Update Browser URL
                window.history.pushState({}, '', url);
            })
            .catch(error => {
                console.error('Search error:', error);
            })
            .finally(() => {
                // Hide Loading
                if (loadingIndicator) loadingIndicator.classList.add('hidden');
            });
        }
    }
});
</script>
