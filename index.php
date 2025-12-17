<?php
// PHP Logic Section
$pageTitle = "Welcome to My Website";
$currentYear = date("Y");
$features = ["Fast Performance", "Secure by Default", "Responsive Design"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header>
        <h1><?php echo $pageTitle; ?></h1>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="">About</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section>
            <h2>Today's Date: <?php echo date('l, F jS'); ?></h2>
            <p>Welcome to our PHP-powered homepage. Here are some of our core features:</p>
            
            <ul>
                <?php foreach ($features as $feature): ?>
                    <li><?php echo htmlspecialchars($feature); ?></li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section>
            <?php
                // Example of a conditional statement
                $hour = date("H");
                if ($hour < 12) {
                    echo "<p>Good morning! Ready to start the day?</p>";
                } else {
                    echo "<p>Good afternoon! Thanks for stopping by.</p>";
                }
            ?>
        </section>
    </main>

    <footer>
        <p>&copy; <?php echo $currentYear; ?> My Brand. All rights reserved.</p>
    </footer>

</body>
</html>
