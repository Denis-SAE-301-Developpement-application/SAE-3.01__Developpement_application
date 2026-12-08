<!DOCTYPE html>
<html lang="fr">
        
    <head>

        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>MoodAligner</title>
    
        <sript src="https://unpkg.com/lucide@latest"></script> <!-- Pour les icons  -->
        <link rel="preconnect" href="https://fonts.googleapis.com"> <!-- Pour la typographie  -->
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> <!-- Pour la typographie  -->
        <link href="https://fonts.googleapis.com/css2?     family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Outfit:wght@100..900&display=swap" rel="stylesheet">
        
        <!-- Liaison des fichier depuis Vite -->
        @vite(['resources/css/css_structure/style_begin.css', 'resources/js/js_structure/script_begin.js'])
        
        <!-- Styles spécifiques à chaque page via @push('styles') -->
        @stack('styles')
    
    </head>

<body class="light">
    
    <!---------------------------   Header_section  --------------------------->
    
    <div id="Accueil">
        <div class="container">
            <div class="gride-line">
                
                <div class="item item1"> 
                    <img src="logo clair.png" class="logo">
                </div>

                <div class="item item2">
                    <div class="navbar">
                        <nav>
                            <ul>
                                <li> <a href="#Accueil"> Accueil </a> </li>
                                <li> <a href="#Pour Vous"> Pour Vous </a> </li>
                                <li> <a href="#A propos">  A propos</a> </li>
                                <li> <a href="#Connexion"> Connexion </a> </li>
                            </ul> 
                        </nav>
                    </div>
                </div>

            </div>
        </div>
    </div>

 
