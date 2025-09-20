<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title); ?></title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>

  <!-- HEADER SECTION -->
  <div class="p-5 border">
    <nav class="flex flex-row items-center justify-between">
      <h1 class="text-2xl font-bold text-red-600">My Website</h1>
      <ul class="flex flex-row gap-5">
        <li class="uppercase font-semibold"><a class="hover:text-red-600 transition duration-700" href="/">Home</a></li>
        <li class="uppercase font-semibold"><a class="hover:text-red-600 transition duration-700" href="/blogs">Blogs</a></li>
        <li class="uppercase font-semibold"><a class="hover:text-red-600 transition duration-700" href="/about">About</a></li>
        <li class="uppercase font-semibold"><a class="hover:text-red-600 transition duration-700" href="/contact">Contact</a></li>
      </ul>
      <div class="flex flex-row gap-2">
        <a as="button" class="border rounded-md p-2" href="/auth/login">Login</a> 
        <a as="button" class="border rounded-md p-2 bg-red-500 text-white" href="/auth/register">Register</a> 
      </div>
    </nav>
  </div>

  <!-- DYNAMIC CONTENT SECTION -->
  <div class="min-h-screen p-5 bg-red-500">

    <?= $this->renderSection("content"); ?>

  </div>

  <!-- FOOTER SECTION -->
   <div class="p-5 text-center">
      © 2023 My Website. All rights reserved.
   </div>
</body>
</html>