<?php include 'inc/decoration.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>💖 Astroid Orbit Hub | Dashboard</title>

  <link href="/src/styles/output.css" rel="stylesheet">
  <link rel="stylesheet" href="https://rsms.me/inter/inter.css">
  <link rel="stylesheet" href="/src/assets/overrides.css">
  <link rel="icon" href="favicon.png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

  <meta name="description" content="Astroid enables seamless integration of Discord, Guilded, Nerimity, and Revolt servers. Messaging across platforms, fostering streamlined communication on community growth. Expand your reach and engage with a broader audience, accelerating online community development.">
  <meta name="author" content="💖 Astroid Orbit Hub">
  <meta content="#3D66EEFF" data-react-helmet="true" name="theme-color">
  <meta property="og:image" content="favicon.png">

  <?php include 'inc/check.php'; ?>
</head>

<body class="bg-gray-900 text-white" data-scroll-container>
  <header class="bg-gray-800 border-b border-gray-700 sticky top-0 animate-fade-down animate-duration-[500ms]" style="z-index: 100 !important;">
    <nav class="mx-auto flex max-w-7xl items-center justify-between p-2 lg:px-8" aria-label="Global">
      <div class="flex lg:flex-1">
        <a href="/" class="-m-1.5 p-1.5 text-blue-300">
          <span class="sr-only">Astroid</span>
          <img class="h-10 w-auto" src="/src/assets/img/Astroid-banner.png" alt="">
          Orbit Hub
        </a>
      </div>
      <div class="flex lg:flex-1 justify-end">
        <a id="add" style="cursor: pointer;" class="mr-4 text-white bg-blue-900 hover:bg-blue-700 focus:outline-none border border-blue-400 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 rounded-md px-4 py-2">
          <i class="fas fa-plus pr-2"></i> Add
        </a>
        <a id="logout" style="cursor: pointer;" class="text-white bg-blue-900 hover:bg-blue-700 focus:outline-none border border-blue-400 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 rounded-md px-4 py-2">
          <i class="fas fa-sign-out-alt pr-2"></i> Logout
        </a>
        <img src="/path/to/profile/picture.jpg" id="profileimage" onerror="this.onerror=null;this.src='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/svgs/solid/user-circle.svg';" alt="User Profile" class="rounded-full border border-gray-700 w-10 h-10 ml-5">
        <div class="flex items-center ml-5">
          <span id="endpoint_status_pulse" class="inline-block w-3 h-3 bg-red-500 rounded-full animate-pulse animate-infinite animate-duration-[2000ms] absolute" style="z-index: 2;" data-tooltip="Endpoint Status"></span>
          <span id="endpoint_status_ping" class="inline-block w-3 h-3 bg-orange-500 rounded-full animate-ping animate-infinite animate-duration-[2000ms] absolute" style="z-index: 1;" data-tooltip="Endpoint Status"></span>
          <span class="ml-5 text-white" id="health_message">-</span>
        </div>
      </div>
    </nav>
  </header>

  <div id="loader" class="flex flex-col items-center justify-center min-h-screen" style="z-index: 300;">
    <div class="animate-wiggle">
      <svg viewBox="0 0 24 24" class="animate-shake animate-infinite animate-duration-300 animate-ease-linear" fill="none" transform="rotate(45)" xmlns="http://www.w3.org/2000/svg" stroke="#ffffff" width="100" height="100">
        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
        <g id="SVGRepo_iconCarrier">
          <g clip-path="url(#clip0_303_1103)">
            <path d="M17 12C15.8757 13.1243 11.5 16.5 11.5 16.5M17 12C20 9 20 7 20 4C17 4 15 4 12 7M17 12L17.4752 14.376C17.8031 16.0153 17.29 17.71 16.1078 18.8922L14.9374 20.0626C14.4676 20.5324 13.6788 20.4219 13.3562 19.8411L11.5 16.5M12 7L7.5 12.5M12 7L9.62395 6.52479C7.98465 6.19693 6.28996 6.71004 5.10784 7.89216L3.93743 9.06257C3.46765 9.53235 3.57813 10.3212 4.1589 10.6438L7.5 12.5M7.5 12.5L11.5 16.5M15.5 8.50049L14.5 9.50049M3 21L6.39223 20.3216C7.32708 20.1346 8 19.3138 8 18.3604L8 18C8 16.8954 7.10457 16 6 16L5.63961 16C4.68625 16 3.86542 16.6729 3.67845 17.6078L3 21Z" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
          </g>
      </svg>
    </div>
    <div id="loading-state" class="mt-4 text-lg font-medium" style="margin-top: 150px;margin-left: -160px;">Loading...</div>
  </div>

  <div class="container mx-auto px-4 py-6" style="display: none;">
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
      <div id="discord_channels" class="space-y-4">
        <h2 class="text-xl font-semibold mb-4 animate-fade-down animate-ease-in-out">
          <i class="fab fa-discord pr-2"></i>Discord Channels
        </h2>
      </div>
      <div id="guilded_channels" class="space-y-4">
        <h2 class="text-xl font-semibold mb-4 animate-fade-down animate-ease-in-out">
          <i class="fab fa-guilded pr-2"></i>Guilded Channels
        </h2>
      </div>
      <div id="revolt_channels" class="space-y-4">
        <h2 class="text-xl font-semibold mb-4 animate-fade-down animate-ease-in-out">
          <a style="font-weight: 800;">R</a> Revolt Channels
        </h2>
      </div>
      <div id="nerimity_channels" class="space-y-4">
        <h2 class="text-xl font-semibold mb-4 animate-fade-down animate-ease-in-out">
          <img src="nerimity.png" style="height: 25px; display: inline-block; vertical-align: middle; margin-right: 8px;"> Nerimity Channels
        </h2>
      </div>
    </div>
  </div>

  <!-- Modal HTML -->
  <div id="edit-popup" class="fixed inset-0 flex items-center justify-center bg-gray-900 bg-opacity-75 hidden animate-fade animate-ease-in-out animate-duration-200" style="z-index: 500;">
    <div class="bg-gray-800 p-6 rounded-lg shadow-lg w-full max-w-md text-white mx-4 animate-fade animate-delay-200" style="z-index: 400 !important;">
      <h2 class="text-xl font-bold mb-4">Edit Channel</h2>
      <p id="popup-channel-id" class="mb-2"></p>
      <p id="popup-platform" class="mb-4 inline-block rounded-full bg-blue-500/10 px-3 py-1 text-sm font-semibold leading-6 text-blue-200 ring-1 ring-inset ring-blue-500/20"></p>
      <p id="popup-channel-name" class="mb-4 inline-block rounded-full bg-blue-500/10 px-3 py-1 text-sm font-semibold leading-6 text-blue-200 ring-1 ring-inset ring-blue-500/20"></p>
      <div class="mb-4">
        <hr class="border-gray-600">
      </div>
      <div class="mb-4">
        <label for="discord_channel_id" class="block text-sm font-medium text-gray-300">Discord Channel ID</label>
        <input type="text" id="discord_channel_id" class="mt-1 block w-full bg-gray-700 border-gray-500 rounded-md shadow-sm text-white p-2 focus:border-blue-500">
      </div>
      <div class="mb-4">
        <label for="discord_webhook_url" class="block text-sm font-medium text-gray-300">Discord Webhook URL</label>
        <input type="text" id="discord_webhook_url" class="mt-1 block w-full bg-gray-700 border-gray-500 rounded-md shadow-sm text-white p-2 focus:border-blue-500">
      </div>
      <div class="mb-4">
        <hr class="border-gray-600">
      </div>
      <div class="mb-4">
        <label for="guilded_channel_id" class="block text-sm font-medium text-gray-300">Guilded Channel ID</label>
        <input type="text" id="guilded_channel_id" class="mt-1 block w-full bg-gray-700 border-gray-500 rounded-md shadow-sm text-white p-2 focus:border-blue-500">
      </div>
      <div class="mb-4">
        <label for="guilded_webhook_url" class="block text-sm font-medium text-gray-300">Guilded Webhook URL</label>
        <input type="text" id="guilded_webhook_url" class="mt-1 block w-full bg-gray-700 border-gray-500 rounded-md shadow-sm text-white p-2 focus:border-blue-500">
      </div>
      <div class="mb-4">
        <hr class="border-gray-600">
      </div>
      <!-- Revolt thingies don't work
      <div class="mb-4">
      <label for="revolt_channel_id" class="block text-sm font-medium text-gray-300">Revolt Channel ID</label>
      <input type="text" id="revolt_channel_id" class="mt-1 block w-full bg-gray-700 border-gray-500 rounded-md shadow-sm text-white p-2 focus:border-blue-500">
      </div>
      -->
      <div class="mb-4">
        <label for="nerimity_channel_id" class="block text-sm font-medium text-gray-300">Nerimity Channel ID</label>
        <input type="text" id="nerimity_channel_id" class="mt-1 block w-full bg-gray-700 border-gray-500 rounded-md shadow-sm text-white p-2 focus:border-blue-500">
      </div>
      <div class="flex justify-end">
        <button onclick="closeEditModal()" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-500 mr-2">
          <i class="fas fa-save pr-2"></i> Save
        </button>
        <button onclick="closeEditModal()" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-500 mr-2">
          <i class="fas fa-trash pr-2"></i> Delete
        </button>
        <button onclick="closeEditModal()" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-500">
          <i class="fas fa-times pr-2"></i> Close
        </button>
      </div>
    </div>
  </div>
  </div>

  <!-- Filter overlay -->
  <div id="filter" class="fixed inset-0 bg-black opacity-50 hidden" style="z-index: 400;"></div>

  <?php include 'inc/scripts.php'; ?>

  <!--
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢠⠟⠍⢴⡀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢀⣀⣀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣨⠇⠀⠀⠀⠂⠵⡐⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢀⡸⠼⠃⠁⣴⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢀⡟⠀⠀⠀⠀⠀⠀⠊⢴⡀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣀⡸⠎⠃⠀⢀⡀⠀⢪⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⡺⠀⠀⠈⠄⡀⠀⠀⠀⠀⠉⢐⠀⣠⣠⣠⣀⣀⡀⣰⠞⠃⠀⠀⢀⠈⢀⡀⠀⢪⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢀⡕⠀⠀⠀⠀⠀⠄⠀⠀⠀⠀⠊⠇⠁⠀⠀⠀⠀⠂⠁⠀⠀⠀⠈⢀⠈⠀⠀⠀⢪⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢪⠁⠀⠀⠀⠐⠁⠐⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠂⠀⠀⠀⠀⣿⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢪⠀⠀⠀⠡⠐⠁⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢀⠕⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀   Ooooo what's this?
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣰⣀⠀⢪⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢀⡸⠴⣐⡀⠀⠀⠀⠀⠀⠀⣠⠜⠍⠌⢴⡀⢀⡞⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀     Does it meow? Does it???
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢪⡀⠃⠋⠍⠀⠀⠀⠀⠀⠀⠀⠀⡸⠇⠀⠀⠀⠃⠀⠀⠀⠀⠀⠀⣸⣴⡀⠀⠀⠭⣾⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢥⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢨⣵⣰⡀⠀⠀⠀⠀⠀⠀⠀⠀⠨⣿⣿⣽⠀⠀⠀⢯⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢥⡀⠀⠀⠀⠀⠀⠀⠀⠀⣾⣿⣿⣽⠀⠀⠀⠀⠀⠀⠀⠀⠀⢯⣿⣿⠐⠀⠀⠀⣕⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢀⣸⠏⠀⠀⠀⠀⠀⠀⠀⠀⣿⣿⣿⣿⡕⠀⠀⠀⠀⠀⠀⠀⠀⠀⢀⣀⣠⡰⡠⠀⢫⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠪⣁⡀⠀⠀⠀⠀⠀⠀⠀⠀⠫⣿⣿⣿⠅⠀⠀⠀⠀⠀⠀⠀⠀⠀⠂⠃⠃⠂⠠⠂⣪⠀⠀⠀⠀⠀⠀⠀⡀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠂⠃⠃⠍⠀⠀⠀⠀⠀⠀⠄⣂⠋⢁⠀⠀⠀⠀⠀⠀⠀⠀⢀⠀⠀⠀⠀⠈⣠⡺⠇⠀⠀⠀⠀⢠⡼⠇⠃⠃⠭⣐⣀⣀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢀⠀⠀⠀⠀⠀⠄⣀⠈⢀⠀⠀⠀⠀⠀⠀⠀⠀⢊⣴⣰⡰⠼⠎⠁⠀⠀⠀⠀⠀⢠⡛⠀⠀⠀⠀⢾⠇⠃⠃⠋⢔⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢀⡟⠀⠀⠀⠀⠀⠀⠀⠈⠀⠀⠀⠀⠀⠀⠀⣐⡂⠃⠁⠀⠀⠀⠀⠀⠀⠀⠀⠀⡸⠇⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢪⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢠⡺⠃⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠂⠏⠤⢰⡀⠀⠀⠀⠀⠀⢀⡺⠁⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠂⢩⡀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⢀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢠⡾⠃⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠃⠭⣐⡀⠀⣠⠗⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢪⡕⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠪⣿⠴⣀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⡸⠇⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠃⠄⠗⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢀⡨⠟⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠋⣞⢂⠋⢴⣐⣀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣠⠖⠁⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣠⠼⠇⠁⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠊⣔⠈⢀⠈⢃⡋⠎⡬⢰⣠⣀⣀⣀⠀⠀⠀⠀⣀⡞⠁⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣀⠌⠤⣀⡀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣸⠝⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠂⢭⡀⠈⠀⠀⠄⠀⠄⠀⠀⠃⠀⠃⠋⠏⠏⠏⠌⠌⠌⠰⠰⣰⣀⡀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢵⠀⠀⠀⠋⠤⣐⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣠⣸⠟⠁⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠫⣰⠀⠀⠐⠁⠐⠁⠐⠂⠠⠂⠠⠀⠠⠐⠁⠐⠀⠀⠀⠀⠀⠃⠍⢴⣀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠊⡐⠀⠀⠀⠀⠀⠋⠤⣰⠀⠀⠀⠀⠀⠀⠀⠀⠀⢨⡸⠏⠁⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠂⠦⡁⠐⠁⠐⠁⠐⠃⠠⠂⠠⠂⠀⠒⠁⠐⠁⠐⠀⠀⠀⠀⠀⠀⠂⢴⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢭⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣀⡀⠂⠭⣐⡀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢊⣬⠽⡐⠁⠀⠃⢀⠊⢠⠂⠀⠀⠅⠀⠁⠀⠀⠀⠀⠀⠀⠀⠀⠀⢕⠀⠀⠀⠀⠀⠀⠀⠀⠀⠂⣴⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠂⠤⡀⠀⡗⠃⠃⠃⠃⠃⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢀⡸⠇⡀⠄⡀⠄⣀⠈⢀⠈⢀⠈⠀⡀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠪⡀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢪⠐⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠋⠼⠕⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣞⠉⠄⡀⠄⡀⠄⡀⠌⢀⠈⢀⠈⠀⡀⠄⡀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⡕⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⡕⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⢪⡀⠨⠐⠀⠔⠀⠔⠀⠰⠂⠨⢀⣰⡴⠸⠴⣐⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⡕⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⡕⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠃⠏⠏⠏⠌⠍⠌⠌⠏⣯⠂⠁⠀⠀⠀⠀⠂⢭⡐⠀⠀⠀⠀⠀⠀⠀⠀⠸⠅⠀⠀⠀⠀⠀⠀⠀⠀⠀⢨⠅⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠂⠀⠀⠀⠀⠀⠀⠀⠀⠁⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀

-->
  <script>
    const token = localStorage.getItem("token");
    const endpoint_id = localStorage.getItem("endpoint_id");
    const apiUrl = `https://api.astroid.cc/${endpoint_id}?token=${token}`;
    const profilePictureUrl = localStorage.getItem("avatar");
    if (profilePictureUrl) {
      document.getElementById("profileimage").src = profilePictureUrl;
    }

    //some random useless (for now) debugging I've disabled
    //fetch(apiUrl)
    //  .then(response => response.json())
    //  .then(data => {
    //    console.log("API Response:", data);
    //  })
    //  .catch(error => console.error('Error fetching API:', error));

    document.getElementById("loading-state").innerText = "Fetching config values...";

    fetch(apiUrl)
      .then((response) => response.json())
      .then(async (data) => {
        document.getElementById("loading-state").innerText = "Loading config values...";
        localStorage.setItem("config", JSON.stringify(data.config));

        function createChannelCard(channelName, channelId, platform) {
          const card = document.createElement("div");
          card.className = "bg-gray-800 rounded-lg p-4 shadow-lg border border-gray-700 animate-fade animate-ease-in-out";

          const nameElement = document.createElement("p");
          nameElement.className = "text-lg font-medium";
          nameElement.innerText = channelName;

          const idElement = document.createElement("p");
          idElement.className = "text-sm text-gray-400";
          idElement.innerText = `ID: ${channelId}`;

          const editButton = document.createElement("button");
          editButton.className = "mt-4 inline-block text-center rounded-md bg-blue-900 px-3.5 py-1 text-sm font-semibold text-blue-300 shadow-sm hover:bg-blue-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-400";
          editButton.innerHTML = "<i class='fas fa-pen pr-2'></i> Edit channel";
          editButton.onclick = function() {
            openEditModal(this);
          };

          card.appendChild(nameElement);
          card.appendChild(idElement);
          card.appendChild(editButton);

          document.getElementById(`${platform}_channels`).appendChild(card);
        }

        async function performHealthCheck(endpoint_id) {
          try {
            const response = await fetch(`https://api.astroid.cc/healthcheck/${endpoint_id}?token=${token}`);
            const data = await response.json();
            console.log(data);
            document.getElementById("health_message").innerText = data.message;
            if (data.isHealthy) {
              document.getElementById("endpoint_status_ping").classList.replace("bg-orange-500", "bg-green-500");
              document.getElementById("endpoint_status_pulse").classList.replace("bg-red-500", "bg-green-500");
            }
          } catch (error) {
            console.error('Error fetching healthcheck:', error);
          }
        }

        performHealthCheck(endpoint_id);

        document.getElementById("loading-state").innerText = "Loading channels...";

        const platforms = ["discord", "guilded", "revolt", "nerimity"];
        let totalChannels = 0;
        let loadedChannels = 0;

        platforms.forEach(platform => {
          totalChannels += data.config.channels[platform].length;
        });

        const channelPromises = platforms.map(async (platform) => {
          for (const channel of data.config.channels[platform]) {
            const name = await getChannelNameById(channel, platform);
            await createChannelCard(name, channel, platform);
            loadedChannels++;
            document.getElementById("loading-state").innerText = `Loading channels... (${loadedChannels}/${totalChannels})`;
          }
        });
        await Promise.all(channelPromises);
        console.info("All channels loaded!");
        document.getElementById("loader").style.display = "none";
        document.querySelector(".container").style.display = "block";

        if (data.config.isbeta) {
          const betaBadge = document.createElement("span");
          betaBadge.id = "beta_badge";
          betaBadge.className = "ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-900 text-blue-200";
          betaBadge.innerText = "BETA";
          document.querySelector("a[href='/']").appendChild(betaBadge);
        }
      });
  </script>
  <script>
    async function openEditModal(btn) {
      var modal = document.getElementById("edit-popup");
      modal.classList.remove("hidden");
      document.getElementById("filter").classList.remove("hidden");
      var platform = btn.parentElement.parentElement.id.split("_")[0];
      var channel_id = btn.parentElement.querySelector(".text-sm.text-gray-400").innerText.split(": ")[1];
      const endpoint_data = JSON.parse(localStorage.getItem("config"));
      const discord_channels = endpoint_data.channels.discord;
      const guilded_channels = endpoint_data.channels.guilded;
      const revolt_channels = endpoint_data.channels.revolt;
      const nerimity_channels = endpoint_data.channels.nerimity;
      const discord_webhooks = endpoint_data.webhooks.discord;
      const guilded_webhooks = endpoint_data.webhooks.guilded;
      var this_index = endpoint_data.channels[platform].indexOf(channel_id);
      document.getElementById("popup-channel-id").innerText = channel_id;
      document.getElementById("popup-platform").innerText = platform;
      document.getElementById("popup-channel-name").innerText = await getChannelNameById(channel_id, platform);

      try {
        document.getElementById("discord_channel_id").value = discord_channels[this_index];
      } catch {
        document.getElementById("discord_channel_id").value = "No channel";
      }
      try {
        document.getElementById("guilded_channel_id").value = guilded_channels[this_index];
      } catch {
        document.getElementById("guilded_channel_id").value = "No channel";
      }
      //try {
      //document.getElementById("revolt_channel_id").value = revolt_channels[this_index];
      //} catch {
      //document.getElementById("revolt_channel_id").value = "No channel";
      //}
      try {
        document.getElementById("nerimity_channel_id").value = nerimity_channels[this_index];
      } catch {
        document.getElementById("nerimity_channel_id").value = "No channel";
      }

      try {
        document.getElementById("discord_webhook_url").value = discord_webhooks[this_index];
      } catch {
        document.getElementById("discord_webhook_url").value = "No webhook";
      }
      try {
        document.getElementById("guilded_webhook_url").value = guilded_webhooks[this_index];
      } catch {
        document.getElementById("guilded_webhook_url").value = "No webhook";
      }

    }

    function closeEditModal() {
      document.getElementById("edit-popup").classList.add("hidden");
      document.getElementById("filter").classList.add("hidden");
    }

    async function getChannelNameById(id, platform) {
      if (platform == "revolt") {
        return id;
      }
      try {
        const response = await fetch(
          `https://api.astroid.cc/channel/name/${platform}?id=${id}&token=${token}`
        );
        const data = await response.json();
        return data || `Unknown Channel`;
      } catch (error) {
        console.error("Error fetching channel name:", error);
        return `Unknown Channel (${id})`;
      }
    }
  </script>

</body>

</html>