<div class="container mx-auto p-4 sm:p-8 flex flex-col justify-start  ">

    <!-- Categories Filter Bar -->
    <div class="flex flex-row justify-between items-center mb-4">
        <h1 class="text-3xl font-bold mb-4 text-gray-800">Our Popular Meal</h1>
        <div>
            <div class="flex flex-row gap-2 justify-center items-center">
    <span>Sort By</span>
    <span>:</span>

    <!-- Sort Dropdown -->
@php
    $sortOptions = [
        '' => 'View All',
        'asc_name' => 'A to Z',
        'desc_name' => 'Z to A',
        'desc_price' => 'Max to Min',
        'asc_price' => 'Min to Max',
    ];
    $selectedSort = request('sort');
@endphp

<div class="relative inline-block text-left">
    <!-- Dropdown button -->
<button id="dropdownSortButton" data-dropdown-toggle="dropdownSort"
    class="inline-flex border-1 border-[#F3491D] justify-between items-center w-38 text-primary
           focus:ring-2 focus:outline-none focus:ring-[#F3491D] font-medium rounded-2xl text-sm
           px-6 py-3 text-center"
    type="button">
    {{ $sortOptions[$selectedSort] ?? 'View All' }}
    <svg class="w-4 h-4 ml-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="m1 1 4 4 4-4"/>
    </svg>
</button>


    <!-- Dropdown menu -->
    <div id="dropdownSort" class="hidden z-10 w-48 bg-white divide-y divide-gray-100 rounded-lg shadow">
        <ul class="py-2 text-sm text-gray-700" aria-labelledby="dropdownSortButton">
            @foreach ($sortOptions as $value => $label)
                <li>
                    <a href="{{ route('meal', ['sort' => $value]) }}"
                       class="block px-4 py-2 hover:bg-gray-100">
                        {{ $label }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</div>
</div>

        </div>
    </div>

    @php
        $categories = ['All', 'Popular', 'Drink', 'Juice', 'Chinese', 'Thai', 'Dessert'];
        $activeFilter = request()->get('category', 'All');
    @endphp

    <!-- Filter Bar Form -->
    <form id="category-filter-form" action="{{ route('meal') }}" method="GET" class="flex space-x-3 overflow-x-auto pb-4 no-scrollbar">
        @foreach ($categories as $category)
            @php
                $isActive = ($category === $activeFilter);
                $baseClasses = "px-6 py-2 text-sm font-semibold uppercase
                                rounded-full tracking-wider  transition-all duration-200";
                $stateClasses = $isActive
                    ? "bg-primary text-white hover:bg-red-700 focus:ring-4 focus:ring-primary-red/50"
                    : "bg-white text-primary border-2  border-[#F3491D] hover:bg-red-50 focus:ring-4 focus:ring-red-200";
            @endphp

            <button
                type="submit"
                name="category"
                value="{{ $category }}"
                class="{{ $baseClasses }} {{ $stateClasses }}"
            >
                {{ $category }}
            </button>
        @endforeach
    </form>
    <!-- End Filter Bar -->

</div>
