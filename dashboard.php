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
  <?php include 'inc/nav.php'; ?>

  <div class="container mx-auto px-4 py-6">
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
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⣰⣀⠀⢪⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢀⡸⠴⣐⡀⠀⠀⠀⠀⠀⠀⣠⠜⠍⠌⢴⡀⢀⡞⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀     Does it meow?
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

    fetch(apiUrl)
      .then((response) => response.json())
      .then(async (data) => {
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

        async function getChannelNameById(channelId, platform) {
          try {
            const response = await fetch(`https://api.astroid.cc/channel/name/${platform}?id=${channelId}&token=${token}`);
            const data = await response.json();
            return data || `Unknown Channel`;
          } catch (error) {
            console.error("Error fetching channel name:", error);
            return `Unknown Channel (${channelId})`;
          }
        }

        data.config.channels.discord.forEach(async (channel) => {
          const name = await getChannelNameById(channel, "discord");
          createChannelCard(name, channel, "discord");
        });

        data.config.channels.guilded.forEach(async (channel) => {
          const name = await getChannelNameById(channel, "guilded");
          createChannelCard(name, channel, "guilded");
        });

        data.config.channels.revolt.forEach(async (channel) => {
          const name = await getChannelNameById(channel, "revolt");
          createChannelCard(name, channel, "revolt");
        });

        data.config.channels.nerimity.forEach(async (channel) => {
          const name = await getChannelNameById(channel, "nerimity");
          createChannelCard(name, channel, "nerimity");
        });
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
