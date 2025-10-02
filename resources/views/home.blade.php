@extends('app')

@section('content')
    <main class="">

    <! -- Hero Section -->
        <section class=" mb-20 relative  flex flex-row  justify-end   p-10  min-h-[850px] ">
           <div class=" flex  w-full  container">
             <div class="container  z-20 mt-auto mb-20  bottom-20 start-18 w-1/2  ">
                <h1 class="text-[61px] text-primary font-bold mb-4 ">Fresh Ingredients, Bold Flavors, and Inspired Dining
                </h1>
                <p class="text-[18px] text-gray-700 dark:text-gray-300 mb-4">Our job is to filling your tummy with delicious
                    food and with fast and free delivery</p>
                <button class=" flex gap-2  bg-primary rounded-3xl py-3  text-white px-8 "><span>Explore</span>
                    <span><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </span> </button>
            </div>
            <div class=" w-[859px]  bg-center bg-background-photo flex justify-end">
            </div>
           </div>
            <img class=" absolute -bottom-10 size-42 right-30 " src="{{asset('images/fullOnion.png')}}" alt="">
            <img class=" absolute top-20 size-62 left-2/5 " src="{{asset('images/fullOnion.png')}}" alt="">
            <img class=" absolute bottom-20 left-90 size-32  rotate-70 " src="{{asset('images/fullOnion.png')}}" alt="">
            <img class=" absolute top-10 size-52 left-0 z-0 " src="{{asset('images/salad.png')}}" alt="">
            <img class=" absolute bottom-0 size-52 left-0 " src="{{asset('images/leaves.png')}}" alt="">
        </section>



     <! -- Meal Section -->
        <section class=" relative w-full  ">
            <div class="container">
                <div class=" flex items-center justify-between  mb-4">
                        <h2 class="text-3xl font-semibold my-6">Popular Meals</h2>
                        <button onclick="window.location.href='{{ route('meal') }}'"   class=" flex gap-2  bg-primary rounded-3xl py-3  text-white px-8 "><span>View More</span>
                            <span><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                </svg>
                            </span>
                        </button>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 xl:grid-cols-4 gap-4">
                    @foreach ($meals as $meal)
                        <div class="">
                             <img src="{{ $meal->image }}" alt="{{ $meal->name }}"
                                    class="w-full h-48 object-cover mb-4 rounded">
                                <div class="flex items-center justify-between mb-2">
                                    <h2 class="text-xl font-semibold mb-2">{{ $meal->name }}</h2>
                                    <p class="text-primary font-bold">${{ $meal->price }}</p>
                                </div>
                            <p class="text-gray-600 mb-2">{{ $meal->description }}</p>

                        </div>
                     @endforeach
                </div>
            </div>
                <img  class="  absolute left-0 w-[400px]   -bottom-50" src="{{asset('images/popularMeal.png')}}" alt="">
        </section>
     <! -- Service Section -->

        <section class=" py-20  relative">
             <div class="w-full container  mx-auto px-6 lg:px-8 flex flex-col md:flex-row items-center gap-12">

                 <!-- Left Image -->
                     <div class=" flex justify-center relative">

                        <img src="{{ asset('images/chef.png') }}" alt="Chef holding vegetables"
                                    class="max-w-72 lg:max-w-10/12 object-contain relative z-10">

                    </div>

                <!-- Right Content -->
                     <div class="flex-1 space-y-6  xl:pr-20  relative">
                         <h2 class="text-[45px] font-extrabold text-orange-600 leading-snug">
                                    WE ARE MORE THAN MULTI <br> SERVICE
                         </h2>
                        <p class="text-gray-500 ">
                                    This is a type of restaurant which typically serves food and drinks,
                                    in addition to light refreshment such as baked goods or snacks.
                                    The term come from the ranch word meaning food.
                          </p>

                    <!-- Icons Grid -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mt-8  ">

                             <div class="flex items-center gap-3">
                                        <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor"
                                            stroke-width="2" viewBox="0 0 24 24">
                                            <path d="M4 19h16M4 15h16M4 11h16M4 7h16M4 3h16" />
                                        </svg>
                                        <p class="text-gray-700 font-medium">346 + Popular <br> Tasty Food</p>
                             </div>

                            <div class="flex items-center gap-3">
                                        <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor"
                                            stroke-width="2" viewBox="0 0 24 24">
                                            <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <p class="text-gray-700 font-medium">We Have 20 Year’s Old <br> Experience Tasty
                                            Food</p>
                            </div>

                            <div class="flex items-center gap-3">
                                        <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor"
                                            stroke-width="2" viewBox="0 0 24 24">
                                            <path d="M12 6v6h4m6 6H2V6h20z" />
                                        </svg>
                                        <p class="text-gray-700 font-medium">Best Quality <br> Foods</p>
                            </div>

                            <div class="flex items-center gap-3">
                                        <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor"
                                            stroke-width="2" viewBox="0 0 24 24">
                                            <path d="M8 7V3m8 4V3m-9 8h10m-9 4h8m-7 4h6M3 21h18V7H3v14z" />
                                        </svg>
                                        <p class="text-gray-700 font-medium">Easy To Quick <br> Booking</p>
                            </div>


                                    <img src="{{ asset('images/garlic.png') }}" class=" absolute size-72 right-0 "
                                        alt="">
                         </div>
                     </div>
             </div>
             <img class=" absolute top-15 w-34 " src="{{asset('images/onion.png')}}" alt="">
        </section>

    <! smaller Section -->
        @include('partials.smaller')

    <! our evniroment-->
    <section class="mb-20 bg-white container">
        <div class="max-w-6xl mx-auto px-6 lg:px-8 text-center">
                    <!-- Title -->
            <h2 class="text-3xl font-bold text-orange-600">Our Environment</h2>
            <p class="mt-4 text-gray-500 max-w-3xl mx-auto">
                        Our restaurant offers a warm and welcoming atmosphere designed for comfort and relaxation.
                        With cozy seating, soft lighting, and a clean, inviting layout, it’s perfect for families,
                        friends, or casual meetups. The calm ambiance and friendly environment make every meal
                        more enjoyable and stress-free.
             </p>
        </div>

         <!-- Image Grid -->
            <div class="max-w-[1433px] mx-auto mt-12 px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Left big image -->
                    <div class="md:col-span-2">
                            <img src="{{ asset('images/environment.png') }}" alt="Restaurant environment"
                                class="rounded-lg shadow-md w-full h-full object-cover">
                    </div>

                        <!-- Right side stacked images -->
                    <div class="flex flex-col gap-6">
                            <img src="{{ asset('images/environment.png') }}" alt="Restaurant environment"
                                class="rounded-lg shadow-md w-full h-full object-cover">
                            <img src="{{ asset('images/environment.png') }}" alt="Restaurant environment"
                            class="rounded-lg shadow-md w-full h-full object-cover">
                    </div>
                </div>

                    <!-- Bottom 4 images -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mt-6">
                        <img src="{{ asset('images/environment.png') }}" alt="Environment 1"
                            class="rounded-lg shadow-md w-full h-48 object-cover">
                        <img src="{{ asset('images/environment.png') }}" alt="Environment 2"
                            class="rounded-lg shadow-md w-full h-48 object-cover">
                        <img src="{{ asset('images/environment.png') }}" alt="Environment 3"
                            class="rounded-lg shadow-md w-full h-48 object-cover">
                        <img src="{{ asset('images/environment.png') }}" alt="Environment 4"
                            class="rounded-lg shadow-md w-full h-48 object-cover">
                </div>
            </div>

    </section>

    </main>
@endsection
