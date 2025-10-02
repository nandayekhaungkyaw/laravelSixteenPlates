@extends('app')

@section('content')

<section class="bg-white py-12">
    <div class="text-center mb-8">
        <h2 class="text-4xl font-extrabold text-orange-600">Get In Touch For More Info</h2>
    </div>

    @php
        $contacts = [
            [
                'icon' => 'images/map.png',
                'alt' => 'Address',
                'title' => 'Address',

                'text' => '265, 9 Stock market, Yangon',
            ],
            [
                'icon' => 'images/phoneCall.png',
                'alt' => 'Phone',
                'title' => 'Phone Number',

                'text' => '(219) 555-0114',
            ],
            [
                'icon' => 'images/clock.png',
                'alt' => 'Hours',
                'title' => 'Opening Hours',

                'text' => "Sunday–Fri: 9AM–6PM<br>Saturday: 9AM –4PM",
            ],
            [
                'icon' => 'images/gmail.png',
                'alt' => 'Email',
                'title' => 'Email Address',

                'text' => 'Example@gmail.com',
            ],
        ];
    @endphp

    <div class="max-w-container mx-auto px-4 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach ($contacts as $contact)
            <div class="bg-white shadow-md p-6 rounded-lg flex gap-4 justify-between flex-row items-center">

                <div>
                    <h3 class="text-lg font-bold text-primary ">{{ $contact['title'] }}</h3>
                  <p class="text-gray-700 mt-2  ">{!! $contact['text'] !!}</p>
                </div>
                <img src="{{ asset($contact['icon']) }}" alt="{{ $contact['alt'] }}" class=" size-[100px] mb-4">

            </div>
        @endforeach
    </div>

    <!-- Google Map -->
    <div class="mt-20 mb-20 max-w-container mx-auto px-4">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d19802.71872710256!2d-0.14158834893955773!3d51.50332402592064!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x487604bf3c9f5f65%3A0xa0b0b1a5a7499d8f!2sLondon%20Eye!5e0!3m2!1sen!2suk!4v1633701735464!5m2!1sen!2suk"
            width="100%"
            height="450"
            style="border:0;"
            allowfullscreen=""
            loading="lazy">
        </iframe>
    </div>
</section>

@endsection
