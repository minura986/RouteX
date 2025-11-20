<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RouteX Translation</title>
</head>
<body>
    <h1>Welcome to RouteX</h1>
    <p>This is a sample page for tourists visiting Sri Lanka.</p>

    <!-- Google Translate Dropdown -->
    <div id="google_translate_element"></div>

    <!-- Google Translate Script -->
    <script type="text/javascript">
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: 'en', // Set default language to English
                includedLanguages: 'en,si,ta,fr,de', // Specify languages (English, Sinhala, Tamil, French, German)
                layout: google.translate.TranslateElement.InlineLayout.SIMPLE
            }, 'google_translate_element');
        }
    </script>
    <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

</body>
</html>