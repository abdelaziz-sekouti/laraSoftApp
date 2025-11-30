<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite('resources/css/app.css')

    @yield('title')
</head>
<body>
   <nav class="flex items-center justify-between flex-wrap bg-gray-800 p-6">
  <div class="flex items-center shrink-0 text-white mr-6">
    <a href="https://github.com/abdelaziz-sekouti" class="font-semibold text-xl tracking-tight">Autodidacte Web Dev</a>
  </div>
  <div class="block lg:hidden">
    <button id="menu-toggle" class="flex items-center px-3 py-2 border rounded text-teal-200 border-teal-400 hover:text-white hover:border-white cursor-pointer">
      <!-- Hamburger icon -->
      <svg class="fill-current h-3 w-3 " viewBox="0 0 20 20" xmlns="www.w3.org"><title>Menu</title><path d="M0 3h20v2H0V3zm0 6h20v2H0V9zm0 6h20v2H0v-2z"/></svg>
    </button>
  </div>
  <div id="menu" class="w-full block grow  lg:flex lg:items-center lg:w-auto">
    <div class="text-sm lg:grow">
      <a href="{{ route('home') }}" class="block mt-4 lg:inline-block lg:mt-0 text-teal-200 hover:text-white mr-4">
        Home
      </a>
      <a href="{{ route('flights_add') }}" class="block mt-4 lg:inline-block lg:mt-0 text-teal-200 hover:text-white mr-4">
        Add Flight
      </a>
      <a href="{{ route('flights') }}" class="block mt-4 lg:inline-block lg:mt-0 text-teal-200 hover:text-white">
        Flights
      </a>
    </div>
    <div>
      <a href="https://github.com/abdelaziz-sekouti" class="inline-block text-sm px-4 py-2 leading-none border rounded text-white border-white hover:border-transparent hover:text-gray-800 hover:bg-white mt-4 lg:mt-0">Mon Gihub</a>
    </div>
  </div>
</nav>

<script>
  // Get the elements
  const menuToggle = document.getElementById('menu-toggle');
  const menu = document.getElementById('menu');

  // Add event listener for click
  menuToggle.addEventListener('click', () => {
    // Toggle the 'hidden' class on the menu div
    menu.classList.toggle('hidden');
    // Toggle the 'block' class to show it as a block on mobile when open
    menu.classList.toggle('block');
  });
</script>
@yield('content')


</body>
</html>
