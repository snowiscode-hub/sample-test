<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Homepage</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        header {
            background-color: #333;
            color: white;
            padding: 20px 0;
            text-align: center;
        }
        nav {
            background-color: #444;
            color: white;
            text-align: center;
            padding: 10px;
        }
        nav a {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            margin: 0 10px;
        }
        nav a:hover {
            background-color: #575757;
        }
        .main-content {
            padding: 40px 20px;
            text-align: center;
        }
        .main-content h2 {
            color: #333;
        }
        .main-content p {
            color: #555;
            font-size: 18px;
            line-height: 1.6;
        }
        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 10px;
            position: fixed;
            bottom: 0;
            width: 100%;
        }
    </style>
</head>
<body>

<header>
    <h1>Welcome to My Homepage</h1>
</header>

<nav>
    <a href="sample.php">sample</a>
    <a href="about.php">About</a>
    <a href="services.php">Services</a>
    <a href="contact.php">Contact</a>
</nav>

<div class="main-content">
    <h2>Sample</h2>
    <p>Welcome to our simple homepage! Here, we provide basic information about our website and services. Feel free to explore the navigation links above to learn more about what we offer.</p>
</div>

<footer>
    <p>&copy; 2024 Simple Homepage. All rights reserved.</p>
</footer>

</body>
</html>
