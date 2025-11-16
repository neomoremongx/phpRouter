 <?php
// Simple PHP router
$request = $_SERVER['REQUEST_URI'];

// Remove query string and get clean path
$path = parse_url($request, PHP_URL_PATH);

// Route the request
switch($path){
    case "/phpRouter/":
    case "/phpRouter":
        require "home.php";
        break;

    case "/phpRouter/about":
        require "about.php";
        break;

    case "/phpRouter/contact":
        require "contact.php";
        break;

    default:
        http_response_code(404);
        echo '<!DOCTYPE html>
        <html>
        <head>
            <title>404 - Page Not Found</title>
        </head>
        <body>
            <h1>404 - Page Not Found</h1>
            <p>The page "' . htmlspecialchars($path) . '" was not found.</p>
        </body>
        </html>';
        break;
}
?>