<?php
/**
 * Vaarahi Matrimony - Main Entry Point
 * This file helps navigate to the correct application
 */

// Check if accessing from browser
if (php_sapi_name() !== 'cli') {
    // Show navigation page
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Vaarahi222 Matrimony</title>
        <style>
            body { font-family: Arial, sans-serif; padding: 40px; background: #f5f5f5; }
            .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
            h1 { color: #333; border-bottom: 3px solid #4CAF50; padding-bottom: 10px; }
            .app-link { display: block; padding: 15px 20px; margin: 15px 0; background: #4CAF50; color: white; text-decoration: none; border-radius: 5px; transition: background 0.3s; }
            .app-link:hover { background: #45a049; }
            .app-link.admin { background: #2196F3; }
            .app-link.admin:hover { background: #0b7dda; }
            .app-link.test { background: #ff9800; }
            .app-link.test:hover { background: #e68900; }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>Vaarahi Matrimony</h1>
            <p>Welcome! Please select an application:</p>
            <a href="/VaarahiMatrimony/matrimony/" class="app-link">🏠 Main Matrimony Application</a>
            <a href="/VaarahiMatrimony/matrimony/adminPanel/" class="app-link admin">⚙️ Admin Panel</a>
            <a href="/VaarahiMatrimony/test_db_connection.php" class="app-link test">🔍 Test Database Connection</a>
        </div>
    </body>
    </html>
    <?php
    exit;
} else {
    echo "Vaarahi Matrimony Application\n";
    echo "=============================\n\n";
    echo "Available Applications:\n";
    echo "1. Main Matrimony App: http://localhost/VaarahiMatrimony/matrimony/\n";
    echo "2. Admin Panel: http://localhost/VaarahiMatrimony/adminPanel/\n";
    echo "3. Test DB Connection: http://localhost/VaarahiMatrimony/test_db_connection.php\n";
}
?>
