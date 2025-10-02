
@extends('app')

@section('content')

   <! -- Hero Section -->
        <section class=" relative mb-20 ">
            <div class="bg-background-meal relative      container bg-cover bg-center p-10  min-h-[650px]">
                <div class="container absolute  bottom-1/3 start-18 w-1/2  ">
                  <h1 class="text-[61px]   text-primary font-bold mb-4 ">Desire Food For your Taste
                  </h1>
                  <p class="text-[18px] text-gray-700 dark:text-gray-300 mb-4">Food is what we eat to stay alive and healthy. It comes in many different forms and flavors, from fruits and vegetables to meats and grains.</p>
               </div>
            </div>
            <img class=" absolute bottom-1/6" src="{{asset('images/Ellipse.png')}}" alt="">

        </section>

<! smaller Section-->
@include('partials.smaller')

<! filtering Section-->
@include('partials.filtering')

<! -- Meal Section -->
<section class="container mx-auto px-4 mb-20 ">

    <div class="grid grid-cols-1 gap-3">

      <div class="grid grid-cols-1   md:grid-cols-3 xl:grid-cols-4 gap-4">

        @foreach($meals as $meal)
         <div class=" rounded-xl p-4">
            <img src="{{ $meal->image }}" alt="{{ $meal->name }}" class="w-full h-48 object-cover mb-4 rounded">
            <h2 class="text-xl font-semibold mb-2">{{ $meal->name }}</h2>
            <p class="text-gray-600 mb-2">{{ $meal->description }}</p>
            <p class="text-blue-600 font-bold">${{ $meal->price }}</p>
          </div>
        @endforeach


       </div>


    </div>
      <! pagination -->
  <!-- Custom Pagination -->
  @if ($meals->hasPages())
    <nav class="flex items-center justify-center space-x-2 mt-6 text-base sm:text-lg">

        {{-- Previous Page --}}
        @if ($meals->onFirstPage())
            <span class="px-4 py-2 rounded-xl bg-white text-gray-500 cursor-not-allowed flex items-center">
                <svg class="w-4 h-4 mr-1 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Previous
            </span>
        @else
            <a href="{{ $meals->previousPageUrl() }}" class="px-4 py-2 rounded-xl bg-white text-black hover:text-primary-red flex items-center">
                <svg class="w-4 h-4 mr-1 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Previous
            </a>
        @endif

        {{-- Page Numbers --}}
        @foreach ($meals->getUrlRange(1, $meals->lastPage()) as $page => $url)
            @if ($page == $meals->currentPage())
                <span class="px-4 py-2 rounded-sm ring-2 r ring-[#F3491D] ring-offset-2 ring-offset-white bg-white text-black font-bold shadow-lg">
                    {{ $page }}
                </span>
            @else
                <a href="{{ $url }}" class="px-4 py-2 rounded-xl bg-white text-black hover:text-primary-red hover:bg-gray-100">
                    {{ $page }}
                </a>
            @endif
        @endforeach

        {{-- Next Page --}}
        @if ($meals->hasMorePages())
            <a href="{{ $meals->nextPageUrl() }}" class="px-4 py-2 rounded-xl bg-white text-black hover:text-primary-red flex items-center">
                Next
                <svg class="w-4 h-4 ml-1 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        @else
            <span class="px-4 py-2 rounded-xl bg-white text-gray-500 cursor-not-allowed flex items-center">
                Next
                <svg class="w-4 h-4 ml-1 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </span>
        @endif

    </nav>
@endif


</section>



@endsection


