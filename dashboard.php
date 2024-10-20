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
  <meta name="author" content="💖 Astroid">
  <meta content="#A97EBD" data-react-helmet="true" name="theme-color">
  <meta property="og:image" content="favicon.png">

  <?php include 'inc/head.php'; ?>
  <?php include 'inc/check.php'; ?>
</head>

<body class="bg-gray-900" data-scroll-container>
<?php include 'inc/nav.php'; ?>


</body>
<?php include 'inc/scripts.php'; ?>
<script>
  const nav = document.querySelector('.nav');
  window.addEventListener('scroll', fixNav);

  function fixNav() {
    if (window.scrollY > nav.offsetHeight + 10) {
      nav.classList.add('active');
    } else {
      nav.classList.remove('active');
    }
  }

  var item = document.getElementsByClassName('item');

  for (let i = 0; i < item.length; i++) {
    item[i].addEventListener('click', function(el) {

      el.currentTarget.classList.toggle('item--open');

      for (let i = 0; i < item.length; i++) {
        if (item[i] !== el.currentTarget && item[i].className === "item item--open") {
          item[i].classList.remove('item--open');
        }
      }
    });
  };

  function toggleDropdown() {
    var dropdown = document.getElementById("dropdown");
    if (dropdown.style.display === "block") {
      dropdown.style.display = "none";
    } else {
      dropdown.style.display = "block";
    }
  }
</script>

</html>