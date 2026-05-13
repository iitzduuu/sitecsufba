<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Favicon -->
    <link rel="stylesheet" href="css/app.css">
    <link rel="stylesheet" href="css/public.css">
    <link rel="icon" type="image/png" href="favicon/favicon-96x96.png" sizes="96x96"/>
    <link rel="icon" type="image/svg+xml" href="favicon/favicon.svg"/>
    <link rel="shortcut icon" href="favicon/favicon.ico"/>
    <link rel="apple-touch-icon" sizes="180x180" href="favicon/apple-touch-icon.png"/>
    <meta name="apple-mobile-web-app-title" content="IEEE CS UFBA"/>
    <link rel="manifest" href="favicon/site.webmanifest"/>

    <title><?= $pageTitle ?? 'IEEE Computer Society UFBA' ?></title>

    <!-- CSS -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'organge-cs': 'rgba(250, 164, 26, 1)',
                    }
                }
            }
        }
    </script>
</head>
<body>
