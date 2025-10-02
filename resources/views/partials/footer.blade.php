<footer class="">
    <!-- Main Footer Content -->
    <div class="bg-primary text-white py-12 px-6 md:py-16 md:px-8">
        <div class="max-w-6xl mx-auto">

            <!-- Title -->
            <h1 class=" mx-auto sm:text-5xl font-semibold flex  items-center justify-center gap-3 tracking-wider text-center mb-10 md:mb-16 uppercase">
                <img class="  w-26" src="{{asset('images/logo.png')}}" alt="">
            </h1>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 md:gap-8 lg:gap-16 text-center md:text-left">

                <!-- 1. Quick Links -->
                <div>
                    <h3 class="text-xl font-semibold mb-6 border-b-2 border-transparent hover:border-white inline-block">
                        Quick Link
                    </h3>
                    <ul class="space-y-3 text-base">
                        @php
                            $quickLinks = [
                                ['url' => '/', 'label' => 'Home'],
                                ['url' => '/meals', 'label' => 'Meals'],
                                ['url' => '/about', 'label' => 'About Us'],
                                ['url' => '/contact', 'label' => 'Contact Us'],
                            ];
                        @endphp

                        @foreach ($quickLinks as $link)
                            <li>
                                <a href="{{ url($link['url']) }}"
                                   class="hover:underline transition duration-300">
                                   {{ $link['label'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- 2. Get In Touch -->
                <div>
                    <h3 class="text-xl font-semibold mb-6 border-b-2 border-transparent hover:border-white inline-block">
                        Get In Touch
                    </h3>
                    @php
                        $contacts = [
                            ['label' => 'Address :', 'value' => 'Address Name'],
                            ['label' => 'Phone :', 'value' => '09988998797'],
                            ['label' => 'Mail :', 'value' => '<a href="mailto:example@gmail.com" class="hover:underline">example@gmail.com</a>'],
                        ];
                    @endphp

                    <div class="space-y-4 text-base">
                        @foreach ($contacts as $contact)
                            <p class="flex flex-row gap-1">
                                <span class="block font-medium">{{ $contact['label'] }}</span>
                                {!! $contact['value'] !!}
                            </p>
                        @endforeach
                    </div>
                </div>

                <!-- 3. Social Media -->
               <div>
    <h3 class="text-xl font-semibold mb-6 border-b-2 border-transparent hover:border-white inline-block">
        Social Media
    </h3>

    @php
        $socials = [
            ['icon' => 'facebook', 'label' => 'Facebook Name', 'url' => '#'],
            ['icon' => 'phone', 'label' => '+8987889898t2', 'url' => null],
            ['icon' => 'instagram', 'label' => 'Instagram Name', 'url' => '#'],
        ];
    @endphp

    <div class="space-y-4 text-base">
        @foreach ($socials as $social)
            <div class="flex items-center justify-center md:justify-start">
                <i data-lucide="{{ $social['icon'] }}" class="w-5 h-5"></i>
                @if ($social['url'])
                    <a href="{{ $social['url'] }}" class="ml-2 hover:underline">
                        {{ $social['label'] }}
                    </a>
                @else
                    <span class="ml-2">{{ $social['label'] }}</span>
                @endif
            </div>
        @endforeach
    </div>
</div>


            </div>
        </div>
    </div>

    <!-- Copyright -->
    <div class="bg-white text-primary text-center py-4 px-6 text-sm border-t border-gray-200">
        &copy; {{ date('Y') }}. All Rights Reserved
    </div>
</footer>
