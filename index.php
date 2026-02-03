<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description"
    content="Professional web design, development, and SEO services to help your business grow online with modern solutions.">
  <meta property="og:title" content="Your Name - Professional Web Services">
  <meta property="og:description"
    content="Professional web design, development, and SEO services to help your business grow online.">
  <meta property="og:image" content="http://localhost/Workshop11/optimized-image.jpg">
  <meta property="og:url" content="http://localhost/Workshop11/">
  <title>Your Name - Professional Web Services</title>

  <link rel="dns-prefetch" href="//fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box
    }

    body {
      font-family: 'Roboto', sans-serif;
      background-color: #f2f5f7;
      color: #1f2933;
      line-height: 1.6
    }

    header {
      background: linear-gradient(135deg, #0f766e 0%, #14b8a6 100%);
      color: #f8fafc;
      padding: 40px 20px;
      text-align: center;
      box-shadow: 0 4px 6px rgba(12, 74, 110, 0.2)
    }

    header h1 {
      font-size: 48px;
      margin-bottom: 20px;
      font-weight: 700
    }

    nav {
      margin-top: 20px
    }

    nav a {
      color: #f8fafc;
      text-decoration: none;
      margin: 0 15px;
      font-size: 18px;
      font-weight: 500;
      transition: all 0.3s ease
    }

    nav a:hover {
      text-decoration: underline;
      opacity: 0.8
    }

    main {
      padding: 60px 20px;
      max-width: 1200px;
      margin: 0 auto
    }

    .content {
      max-width: 70ch;
      margin: 0 auto
    }

    section {
      margin-bottom: 60px
    }

    h2 {
      font-size: 36px;
      margin-bottom: 20px;
      color: #ea580c;
      font-weight: 600
    }

    p {
      font-size: 18px;
      margin-bottom: 20px
    }

    img {
      max-width: 100%;
      height: auto;
      margin: 30px 0;
      border-radius: 8px;
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1)
    }

    .services {
      display: flex;
      gap: 30px;
      flex-wrap: wrap
    }

    .service-card {
      flex: 1;
      min-width: 250px;
      background: #ffffff;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 4px 6px rgba(12, 74, 110, 0.12);
      transition: transform 0.3s ease, box-shadow 0.3s ease
    }

    .service-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1)
    }

    .service-card h3 {
      font-size: 24px;
      margin-bottom: 15px;
      color: #0f766e
    }

    footer {
      background-color: #0b3b49;
      color: #e0f2f1;
      text-align: center;
      padding: 30px 20px;
      margin-top: 60px
    }
  </style>
</head>

<body>
  <header>
    <h1>Welcome to My Website</h1>
    <nav>
      <a href="#home">Home</a>
      <a href="#about">About</a>
      <a href="#contact">Contact</a>
    </nav>
  </header>

  <main>
    <section class="content">
      <h2>About Our Company</h2>
      <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore
        magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo
        consequat.</p>

      <!-- Large unoptimized image without alt text -->
      <!-- Optimized image with lazy loading -->
      <img src="optimized-image.jpg" alt="Modern office workspace showcasing our professional team environment"
        loading="lazy" width="800" height="600">

      <p>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.
        Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
      </p>
    </section>

    <section>
      <h2>Our Services</h2>
      <div class="services">
        <div class="service-card">
          <h3>Web Design</h3>
          <p>Beautiful and modern website designs.</p>
        </div>
        <div class="service-card">
          <h3>Development</h3>
          <p>Fast and reliable web development.</p>
        </div>
        <div class="service-card">
          <h3>SEO</h3>
          <p>Optimize your website for search engines.</p>
        </div>
      </div>
    </section>
  </main>

  <footer>
    <p>&copy; 2026 My Website. All rights reserved.</p>
  </footer>
</body>

</html>