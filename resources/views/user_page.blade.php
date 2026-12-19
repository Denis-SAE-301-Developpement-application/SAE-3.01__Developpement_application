@include('html_structure.begin')

@push('styles')
    @vite(['resources/css/style_user_page.css', 'resources/js/script_user_page.js'])
@endpush

    <div id="Content_page">
     <div class="container">

        <div class="premier_message">
        
            <h1>Ton état émotionnel</h1>
                
                @if (!empty($mood_session) )
                    <ul>
                        <li><strong>Zone :</strong> {{ $mood_session['zone'] ?? 'non défini veillez passer par le questionnaire ' }}</li>
                        <li><strong>Valence :</strong> {{ $mood_session['valence'] ?? 'non défini veillez passer par le questionnaire ' }}</li>
                        <li><strong>Arousal :</strong> {{ $mood_session['arousal'] ?? 'non défini veillez passer par le questionnaire ' }}</li>
                    </ul>
                @endif
            
            <br>

            <!--------- Etape 1 : rappel : cette étape sert a ce synchroniser avec l'état émotionnelle du user pour pas qui se sent pas compris ------------>
            <small>rappel : cette étape sert a ce synchroniser avec l'état émotionnelle du user pour pas qui se sent pas compris</small>
            <br>  <!-- a échanger et mettre au propre en css--><br>  <!-- a échanger et mettre au propre en css-->
            <h2>Étape 1 : contenue - Texte </h2>

                @if (!empty( $contenue_de_chaque_categorie['texte'] ) )
                    <article>
                    
                            <br>  <!-- a échanger et mettre au propre en css-->
                            <p> -------------------------------------------------------------------------------------- </p>
                            <h3>Titre : {{ $contenue_de_chaque_categorie['texte']->titre ?? 'Sans Titre' }}</h3> <!-- Titre du contenu -->
                            
                            <br> <!-- a échanger et mettre au propre en css-->
                            
                            <p><strong> {{ $contenue_de_chaque_categorie['texte']->texte ?? 'Sans Contenu' }} </strong></p> <!-- Le contenu en lui meme -->
                            
                            <br> <!-- a échanger et mettre au propre en css-->
                            
                            @if (!empty($contenue_de_chaque_categorie['texte']->auteur)) <!-- Nom de l'auteur du contenu -->
                                <p> {{ $contenue_de_chaque_categorie['texte']->auteur ?? 'l équipe MoodAligner : Anass/Hamza/Adrian/Hocine/Anas/Ahmed'}} </p>
                                <br> <!-- a échanger et mettre au propre en css-->
                            @endif
                            
                            <!-- La position Valence / Aousal du contenu -->
                            <p> --- Valeurs du continue afficher --- </p>
                            <p>  Valence : {{ $contenue_de_chaque_categorie['texte']->valence ?? 'valence perdu' }} , Arousal : {{ $contenue_de_chaque_categorie['texte']->arousal ?? 'arousal perdu' }} </p>
                            <p> -------------------------------------------------------------------------------------- </p>
                            <br>  <!-- a échanger et mettre au propre en css-->
                    </article>
                @else
                    <p>Désoler nous avons trouver aucun contenue liées a votre état émotionnelle :-( </p>
                @endif
                
                <h2> Étape 1 : contenue - Image </h2>

                @if (!empty( $contenue_de_chaque_categorie['image'] ) )
                    <article>
                    
                            <br>  <!-- a échanger et mettre au propre en css-->
                            <p> -------------------------------------------------------------------------------------- </p>
                            <h3>Titre : {{ $contenue_de_chaque_categorie['image']->titre ?? 'Sans Titre' }}</h3> <!-- Titre du contenu -->
                            
                            <br> <!-- a échanger et mettre au propre en css-->
                            
                            @if (!empty( $contenue_de_chaque_categorie['image']->chemin_fichier) )
                                <img src="{{ asset($contenue_de_chaque_categorie['image']->chemin_fichier) }}"> </img> <!-- Le contenu en lui meme -->
                            @else
                                <p>Désoler nous avons trouver aucun contenue liées a votre état émotionnelle :-( </p>
                            @endif
                                       
                            
                            
                            
                            <br> <!-- a échanger et mettre au propre en css-->
                            
                            @if (!empty($contenue_de_chaque_categorie['image']->auteur)) <!-- Nom de l'auteur du contenu -->
                                <p> {{ $contenue_de_chaque_categorie['image']->auteur ?? 'l équipe MoodAligner : Anass/Hamza/Adrian/Hocine/Anas/Ahmed'}} </p>
                                <br> <!-- a échanger et mettre au propre en css-->
                            @endif
                            
                            <!-- La position Valence / Aousal du contenu -->
                            <p> --- Valeurs du continue afficher --- </p>
                            <p>  Valence : {{ $contenue_de_chaque_categorie['image']->valence ?? 'valence perdu' }} , Arousal : {{ $contenue_de_chaque_categorie['image']->arousal ?? 'arousal perdu' }} </p>
                            <p> -------------------------------------------------------------------------------------- </p>
                            <br>  <!-- a échanger et mettre au propre en css-->
                    </article>
                @else
                    <p>Désoler nous avons trouver aucun contenue liées a votre état émotionnelle :-( </p>
                @endif
                
                
                <h2> Étape 1 : contenue - Audio </h2>

                @if (!empty( $contenue_de_chaque_categorie['audio'] ) )
                    <article>
                    
                            <br>  <!-- a échanger et mettre au propre en css-->
                            <p> -------------------------------------------------------------------------------------- </p>
                            <h3>Titre : {{ $contenue_de_chaque_categorie['audio']->titre ?? 'Sans Titre' }}</h3> <!-- Titre du contenu -->
                            
                            <br> <!-- a échanger et mettre au propre en css-->
                            
                            @if (!empty($contenue_de_chaque_categorie['audio']->  chemin_fichier ) )
                                <audio controls src="{{ asset($contenue_de_chaque_categorie['audio']->chemin_fichier) }}"> </audio> <!-- Le contenu en lui meme -->     
                            @else
                                <p> Aucun Contenue audio associée a votre émotion :-( </p>
                            @endif
                            
                            <br> <!-- a échanger et mettre au propre en css-->
                            
                            @if (!empty($contenue_de_chaque_categorie['audio']->auteur)) <!-- Nom de l'auteur du contenu -->
                                <p> {{ $contenue_de_chaque_categorie['audio']->auteur ?? 'l équipe MoodAligner : Anass/Hamza/Adrian/Hocine/Anas/Ahmed'}} </p>
                                <br> <!-- a échanger et mettre au propre en css-->
                            @endif
                            
                            <!-- La position Valence / Aousal du contenu -->
                            <p> --- Valeurs du continue afficher --- </p>
                            <p>  Valence : {{ $contenue_de_chaque_categorie['audio']->valence ?? 'valence perdu' }} , Arousal : {{ $contenue_de_chaque_categorie['audio']->arousal ?? 'arousal perdu' }} </p>
                            <p> -------------------------------------------------------------------------------------- </p>
                            <br>  <!-- a échanger et mettre au propre en css-->
                    </article>
                @else
                    <p>Désoler nous avons trouver aucun contenue liées a votre état émotionnelle :-( </p>
                @endif
                
                <!------------- Etape 2 : rappel : cette étape sert a ramener le user vers le neutre après qu'il se soit fait comprendre par l'étape 1 ------------------>
                
            <small>rappel : cette étape sert a ramener le user vers le neutre après qu'il se soit fait comprendre par l'étape 1</small>
            <br>  <!-- a échanger et mettre au propre en css--><br>  <!-- a échanger et mettre au propre en css-->
            <h2>Étape 2 : contenue - Texte </h2>

                @if (!empty( $contenue_de_chaque_categorie_neutre['texte'] ) )
                    <article>
                    
                            <br>  <!-- a échanger et mettre au propre en css-->
                            <p> -------------------------------------------------------------------------------------- </p>
                            <h3>Titre : {{ $contenue_de_chaque_categorie_neutre['texte']->titre ?? 'Sans Titre' }}</h3> <!-- Titre du contenu -->
                            
                            <br> <!-- a échanger et mettre au propre en css-->
                            
                            <p><strong> {{ $contenue_de_chaque_categorie_neutre['texte']->texte ?? 'Sans Contenu'}} </strong></p> <!-- Le contenu en lui meme -->
                            
                            <br> <!-- a échanger et mettre au propre en css-->
                            
                            @if (!empty($contenue_de_chaque_categorie_neutre['texte']->auteur)) <!-- Nom de l'auteur du contenu -->
                                <p> {{ $contenue_de_chaque_categorie_neutre['texte']->auteur ?? 'l équipe MoodAligner : Anass/Hamza/Adrian/Hocine/Anas/Ahmed'}} </p>
                                <br> <!-- a échanger et mettre au propre en css-->
                            @endif
                            
                            <!-- La position Valence / Aousal du contenu -->
                            <p> --- Valeurs du continue afficher --- </p>
                            <p>  Valence : {{ $contenue_de_chaque_categorie_neutre['texte']->valence ?? 'valence perdu'}} , Arousal : {{ $contenue_de_chaque_categorie_neutre['texte']->arousal ?? 'arousal perdu'}} </p>
                            <p> -------------------------------------------------------------------------------------- </p>
                            <br>  <!-- a échanger et mettre au propre en css-->
                    </article>
                @else
                    <p>Désoler nous avons trouver aucun contenue liées a votre état émotionnelle :-( </p>
                @endif
                
                <h2> Étape 2 : contenue - Image </h2>

                @if (!empty( $contenue_de_chaque_categorie_neutre['image'] ) )
                    <article>
                    
                            <br>  <!-- a échanger et mettre au propre en css-->
                            <p> -------------------------------------------------------------------------------------- </p>
                            <h3>Titre : {{ $contenue_de_chaque_categorie_neutre['image']->titre ?? 'Sans Titre'}}</h3> <!-- Titre du contenu -->
                            
                            <br> <!-- a échanger et mettre au propre en css-->
                            
                            @if(!empty($contenue_de_chaque_categorie_neutre['image']->chemin_fichier))
                                <img src="{{ asset($contenue_de_chaque_categorie_neutre['image']->chemin_fichier) }}"> </img> <!-- Le contenu en lui meme -->
                            @else
                                <p>Désoler nous avons trouver aucun contenue liées a votre état émotionnelle :-( </p>
                            @endif                
                            
                            
                            <br> <!-- a échanger et mettre au propre en css-->
                            
                            @if (!empty($contenue_de_chaque_categorie_neutre['image']->auteur)) <!-- Nom de l'auteur du contenu -->
                                <p> {{ $contenue_de_chaque_categorie_neutre['image']->auteur ?? 'l équipe MoodAligner : Anass/Hamza/Adrian/Hocine/Anas/Ahmed'}} </p>
                                <br> <!-- a échanger et mettre au propre en css-->
                            @endif
                            
                            <!-- La position Valence / Aousal du contenu -->
                            <p> --- Valeurs du continue afficher --- </p>
                            <p>  Valence : {{ $contenue_de_chaque_categorie_neutre['image']->valence ?? 'valence perdu' }} , Arousal : {{ $contenue_de_chaque_categorie_neutre['image']->arousal ?? 'arousal perdu'}} </p>
                            <p> -------------------------------------------------------------------------------------- </p>
                            <br>  <!-- a échanger et mettre au propre en css-->
                    </article>
                @else
                    <p>Désoler nous avons trouver aucun contenue liées a votre état émotionnelle :-( </p>
                @endif
                
                
                <h2> Étape 2 : contenue - Audio </h2>

                @if (!empty( $contenue_de_chaque_categorie_neutre['audio'] ) )
                    <article>
                    
                            <br>  <!-- a échanger et mettre au propre en css-->
                            <p> -------------------------------------------------------------------------------------- </p>
                            <h3>Titre : {{ $contenue_de_chaque_categorie_neutre['audio']->titre ?? 'Sans Titre'}}</h3> <!-- Titre du contenu -->
                            
                            <br> <!-- a échanger et mettre au propre en css-->
                            
                            @if(!empty($contenue_de_chaque_categorie_neutre['audio']->chemin_fichier ) )
                                <audio controls src="{{ asset($contenue_de_chaque_categorie_neutre['audio']->chemin_fichier) }}"> </audio> <!-- Le contenu en lui meme -->
                            @else
                                <p> Aucun Contenue audio associée a votre émotion :-( </p>
                            @endif

                                
                                
                            <br> <!-- a échanger et mettre au propre en css-->
                            
                            @if (!empty($contenue_de_chaque_categorie_neutre['audio']->auteur)) <!-- Nom de l'auteur du contenu -->
                                <p> {{ $contenue_de_chaque_categorie_neutre['audio']->auteur ?? 'l équipe MoodAligner : Anass/Hamza/Adrian/Hocine/Anas/Ahmed'}} </p>
                                <br> <!-- a échanger et mettre au propre en css-->
                            @endif
                            
                            <!-- La position Valence / Aousal du contenu -->
                            <p> --- Valeurs du continue afficher --- </p>
                            <p>  Valence : {{ $contenue_de_chaque_categorie_neutre['audio']->valence ?? 'valence perdu' }} , Arousal : {{ $contenue_de_chaque_categorie_neutre['audio']->arousal ?? 'arousal perdu'}} </p>
                            <p> -------------------------------------------------------------------------------------- </p>
                            <br>  <!-- a échanger et mettre au propre en css-->
                    </article>
                @else
                    <p>Désoler nous avons trouver aucun contenue liées a votre état émotionnelle :-( </p>
                @endif
    
        </div>
        
      </div>
    </div>
    
@include('html_structure.end')
