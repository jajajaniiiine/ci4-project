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
  <div class="p-5 border-b text-center">
    <h1 class="text-2xl font-bold text-red-600">
      <a href="/"> My Website </a>
    </h1>
  </div>

  <!-- DYNAMIC CONTENT SECTION -->
  <div class="min-h-screen">

    <?= $this->renderSection("content"); ?>

  </div>

  <!-- FOOTER SECTION -->
   <div class="border-t p-5 text-center">
      © 2023 My Website. All rights reserved.
   </div>
</body>
</html>