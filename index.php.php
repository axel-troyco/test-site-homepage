<?php

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/Universal-NavBar/styling.css">


  <!-- minified version of fullpageJS (Homepage Only) -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fullPage.js/4.0.20/fullpage.min.css">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/fullPage.js/4.0.20/fullpage.min.js" defer></script>

  </head>
  <body>
    <nav id="nav-bar" class="navbar navbar-expand-lg navbar-light bg-light fixed-top">
      <div class="container-fluid nav-container">
        <a class="navbar-brand" href="#">
          <img src="media/logos/troyco-shield/original/navbar-png/troyco-logo.png" width="auto" height="35" alt="">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="index.php">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#">About</a>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false"> Projects </a>
              <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                <li>
                  <a class="dropdown-item" href="#">View All</a>
                </li>
                <li>
                  <a class="dropdown-item" href="#">Mammoth Lakes, CA</a>
                </li>
                <li>
                  <hr class="dropdown-divider">
                </li>
                <li>
                  <a class="dropdown-item" href="#">Interactive Map</a>
                </li>
              </ul>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">Contact</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">Careers</a>
            </li>
             <li class="nav-item">
                <a class="nav-link" href="#">Shop</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/fullPage.js/4.0.20/fullpage.min.js"></script>

   <div id="fullpage">
        <div class="section" style="background-color: #1bbc9b;">Section 1</div>
        <div class="section" style="background-color: #4bbfc3;">Section 2</div>
        <div class="section" style="background-color: #7baabe;">
            Section 3
            <div class="slide">Horizontal Slide 1</div>
            <div class="slide">Horizontal Slide 2</div>
        </div>
        <div class="section" style="background-color: #ccddff;">Section 4</div>
    </div>

   <script>
    new fullpage('#fullpage', {
        // Options go here
        autoScrolling: true,
        navigation: true,
        sectionsColor: ['#ff5f45', '#0798ec', '#fc6c7c', '#435b71']
    });
</script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fullPage.js/4.0.20/fullpage.min.js"></script>

    
</html>