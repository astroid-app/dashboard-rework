<header class="bg-gray-800 border-b border-gray-700 sticky top-0 animate-fade-down animate-duration-[500ms]" style="z-index: 100 !important;">
  <nav class="mx-auto flex max-w-7xl items-center justify-between p-2 lg:px-8" aria-label="Global">
    <div class="flex lg:flex-1">
      <a href="/" class="-m-1.5 p-1.5 text-blue-300">
        <span class="sr-only">Astroid</span>
        <img class="h-10 w-auto" src="/src/assets/img/Astroid-banner.png" alt="">
        Orbit Hub
      <span id="beta_badge" class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-900 text-red-200">
        BETA
      </span>
      </a>
    </div>
    <div class="flex lg:flex-1 justify-end">
      <a id="add" style="cursor: pointer;" class="mr-4 text-white bg-blue-900 hover:bg-blue-700 focus:outline-none border border-blue-400 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 rounded-md px-4 py-2">
      <i class="fas fa-plus pr-2"></i> Add
      </a>
      <a id="logout" style="cursor: pointer;" class="text-white bg-blue-900 hover:bg-blue-700 focus:outline-none border border-blue-400 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 rounded-md px-4 py-2">
      <i class="fas fa-sign-out-alt pr-2"></i> Logout
      </a>
      <div class="flex items-center ml-5">
        <span id="endpoint_status_pulse" class="inline-block w-3 h-3 bg-red-500 rounded-full animate-pulse animate-infinite animate-duration-[2000ms] absolute" style="z-index: 2;" data-tooltip="Endpoint Status"></span>
        <span id="endpoint_status_ping" class="inline-block w-3 h-3 bg-orange-500 rounded-full animate-ping animate-infinite animate-duration-[2000ms] absolute" style="z-index: 1;" data-tooltip="Endpoint Status"></span>
        <span class="ml-5 text-white">Endpoint Status</span>
      </div>
    </div>
  </nav>
</header>
