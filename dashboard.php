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
          card.className = "bg-gray-900 rounded-lg p-4 shadow-lg border border-gray-700 animate-fade animate-ease-in-out";
          
          const nameElement = document.createElement("p");
          nameElement.className = "text-lg font-medium";
          nameElement.innerText = channelName;

          const idElement = document.createElement("p");
          idElement.className = "text-sm text-gray-400";
          idElement.innerText = `ID: ${channelId}`;

          const editButton = document.createElement("button");
          editButton.className = "mt-4 inline-block text-center rounded-md bg-blue-900 px-3.5 py-1 text-sm font-semibold text-blue-300 shadow-sm hover:bg-blue-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-400";
          editButton.innerHTML = "<i class='fas fa-pen pr-2'></i> Edit channel";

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

</body>

</html>
