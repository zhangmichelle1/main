<?php

// ==========================================
// 1. APPLICATION INITIALIZATION
// ==========================================

defined('SECURE_ENTRY') || define('SECURE_ENTRY', true);

$blogName = "My Blog Haven";

$description = "Welcome to My Blog Haven. Explore our latest updates and resources.";

$websiteUrl = "https://YOUR-DOMAIN.com/";

$previewImage = "https://YOUR-DOMAIN.com/assets/images/preview.png";

$loadingMessage = "Loading your document...";

$loadingDelay = 1200;


// ==========================================
// 2. SECURITY HEADERS
// ==========================================

header("Content-Type: text/html; charset=UTF-8");
header("X-Frame-Options: DENY");
header("X-Content-Type-Options: nosniff");
header("Referrer-Policy: strict-origin-when-cross-origin");
header("Cache-Control: no-cache, must-revalidate");
header("Pragma: no-cache");


// ==========================================
// 3. LOAD DATA.PHP
// ==========================================

$decoded_html = '';

$dataError = false;

$dataFile = __DIR__ . '/data.php';

if (is_file($dataFile)) {

    include_once $dataFile;

    if (
        isset($encoded_content) &&
        is_string($encoded_content) &&
        $encoded_content !== '' &&
        strlen($encoded_content) % 2 === 0 &&
        ctype_xdigit($encoded_content)
    ) {

        $decoded = hex2bin($encoded_content);

        if ($decoded !== false) {

            $decoded_html = $decoded;

        } else {

            $dataError = true;

        }

    } else {

        $dataError = true;

    }

} else {

    $dataError = true;

}


// ==========================================
// 4. OUTPUT BUFFERING
// ==========================================

ob_start();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        <?php echo htmlspecialchars(
            $blogName,
            ENT_QUOTES,
            'UTF-8'
        ); ?>
    </title>


    <!-- ==================================
         OPEN GRAPH METADATA
    =================================== -->

    <meta property="og:type" content="website">

    <meta property="og:title"
          content="<?php echo htmlspecialchars(
              $blogName,
              ENT_QUOTES,
              'UTF-8'
          ); ?>">

    <meta property="og:description"
          content="<?php echo htmlspecialchars(
              $description,
              ENT_QUOTES,
              'UTF-8'
          ); ?>">

    <meta property="og:url"
          content="<?php echo htmlspecialchars(
              $websiteUrl,
              ENT_QUOTES,
              'UTF-8'
          ); ?>">

    <meta property="og:image"
          content="<?php echo htmlspecialchars(
              $previewImage,
              ENT_QUOTES,
              'UTF-8'
          ); ?>">

    <meta property="og:site_name"
          content="<?php echo htmlspecialchars(
              $blogName,
              ENT_QUOTES,
              'UTF-8'
          ); ?>">

    <meta property="og:image:alt"
          content="My Blog Haven website preview">


    <!-- ==================================
         TWITTER / X METADATA
    =================================== -->

    <meta name="twitter:card"
          content="summary_large_image">

    <meta name="twitter:title"
          content="<?php echo htmlspecialchars(
              $blogName,
              ENT_QUOTES,
              'UTF-8'
          ); ?>">

    <meta name="twitter:description"
          content="<?php echo htmlspecialchars(
              $description,
              ENT_QUOTES,
              'UTF-8'
          ); ?>">

    <meta name="twitter:image"
          content="<?php echo htmlspecialchars(
              $previewImage,
              ENT_QUOTES,
              'UTF-8'
          ); ?>">


    <!-- ==================================
         CSS STYLING
    =================================== -->

    <style>

        * {
            box-sizing: border-box;
        }

        html,
        body {
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 0;
            overflow: hidden;
            font-family: Arial, sans-serif;
            background: #ffffff;
        }


        /* ==================================
           FULL-SCREEN DOCUMENT CONTENT
        =================================== */

        #document-container {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background: #ffffff;
        }

        #document-frame {
            display: block;
            width: 100%;
            height: 100%;
            min-height: 100vh;
            border: none;
            background: #ffffff;
        }


        /* ==================================
           SINGLE LOADING SCREEN
        =================================== */

        #loader-overlay {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;

            background: #ffffff;

            display: flex;
            align-items: center;
            justify-content: center;

            z-index: 999999;

            transition: opacity 0.5s ease;
        }

        .loader-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .loading-image {
            width: 180px;
            height: auto;
            max-height: 180px;
            object-fit: contain;
            display: block;
            margin-bottom: 18px;
        }

        .loader-text {
            font-size: 16px;
            color: #333333;
        }


        /* ==================================
           ERROR MESSAGE
        =================================== */

        .error-message {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 25px;
            text-align: center;
            color: #b00020;
        }


        /* ==================================
           MOBILE RESPONSIVENESS
        =================================== */

        @media (max-width: 600px) {

            .loading-image {
                width: 140px;
            }

        }

    </style>

</head>


<body>


    <!-- ==================================
         ONE LOADING SCREEN
    =================================== -->

    <div id="loader-overlay">

        <div class="loader-content">

            <img
                src="./assets/images/loading.gif"
                alt="Loading..."
                class="loading-image"
                onerror="this.style.display='none';"
            >

            <p class="loader-text">

                <?php echo htmlspecialchars(
                    $loadingMessage,
                    ENT_QUOTES,
                    'UTF-8'
                ); ?>

            </p>

        </div>

    </div>


    <!-- ==================================
         DECODED CONTENT FROM DATA.PHP
    =================================== -->

    <main id="document-container">

        <?php if (!$dataError && $decoded_html !== ''): ?>

            <iframe
                id="document-frame"
                title="Document content"
                sandbox="allow-popups allow-popups-to-escape-sandbox allow-top-navigation-by-user-activation"
                referrerpolicy="no-referrer"
                srcdoc="<?php echo htmlspecialchars(
                    $decoded_html,
                    ENT_QUOTES | ENT_SUBSTITUTE,
                    'UTF-8'
                ); ?>"
            ></iframe>

        <?php else: ?>

            <div class="error-message">

                <div>

                    <h2>Content Unavailable</h2>

                    <p>
                        Unable to load the document.
                        Please check your data.php configuration.
                    </p>

                </div>

            </div>

        <?php endif; ?>

    </main>


    <!-- ==================================
         LOADING SCREEN INITIALIZATION
    =================================== -->

    <script>

        (function() {

            function hideLoader() {

                const loader = document.getElementById(
                    'loader-overlay'
                );

                if (!loader) return;

                loader.style.opacity = '0';
                loader.style.pointerEvents = 'none';

                setTimeout(function() {

                    loader.remove();

                }, 500);

            }

            window.addEventListener('load', function() {

                setTimeout(function() {

                    hideLoader();

                }, <?php echo (int) $loadingDelay; ?>);

            });

        })();

    </script>


</body>

</html>

<?php

ob_end_flush();

?>
