<nav class="bg-white border-b container border-gray-200 dark:bg-gray-900">
    <div class=" mx-auto flex flex-wrap items-center justify-between p-4">
        <!-- Logo -->
        <a href="{{ url('/') }}" class="flex items-center space-x-3">
            <img src="{{ asset('images/sixteen.png') }}" class=" w-[126px] " alt="Logo" />

        </a>

        <!-- Hamburger for mobile -->
        <button data-collapse-toggle="navbar-default" type="button" class="inline-flex items-center p-2 w-10 h-10 justify-center text-gray-500 rounded-lg md:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600" aria-controls="navbar-default" aria-expanded="false">
            <span class="sr-only">Open main menu</span>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 17 14" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1h15M1 7h15M1 13h15"></path>
            </svg>
        </button>

        <!-- Menu -->
        <div class="hidden w-full md:block md:w-auto" id="navbar-default">
            <ul class="flex flex-col mt-4 md:flex-row md:space-x-8 md:mt-0 font-medium bg-gray-50 md:bg-transparent p-4 md:p-0 rounded-lg md:rounded-none border border-gray-100 md:border-0 dark:bg-gray-800 md:dark:bg-gray-900 dark:border-gray-700">
                @php
                    $links = [
                        ['url' => '/', 'label' => 'Home'],
                        ['url' => '/meal', 'label' => 'Meal'],
                        ['url' => '/about', 'label' => 'About Us'],
                        ['url' => '/contact', 'label' => 'Contact Us'],
                    ];
                @endphp

                @foreach ($links as $link)
                  @php
        $current = request()->path();
        $linkPath = ltrim($link['url'], '/');
        $active = request()->is(ltrim($link['url'], '/')) || ($link['url'] === '/' && request()->is('/'));
    @endphp
                    <li>
                        <a href="{{ url($link['url']) }}"
                           class="block py-2 px-3 rounded-sm md:p-0
                           {{  $active ?  '  text-primary md:text-blue-700 md:bg-transparent dark:text-white md:dark:text-blue-500' : 'text-gray-900 hover:bg-gray-100 md:hover:text-primary dark:text-white dark:hover:text-primary' }}">
                            {{ $link['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</nav>
