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
                        <li><strong>Zone :</strong> {{ $mood_session['zone'] }}</li>
                        <li><strong>Valence :</strong> {{ $mood_session['valence'] ?? 0 }}</li>
                        <li><strong>Arousal :</strong> {{ $mood_session['arousal'] ?? 0 }}</li>
                    </ul>
                @endif
            
            <br>

            <h2>Étape 1 : contenue </h2>

                @if (!empty( $proposition ) )
                    <article>
                    
                            <h2>{{ $proposition->titre }}</h2> <!-- Titre du contenu -->
                            
                            <br><br> <!-- a échanger et mettre au propre en css-->
                            
                            <p><strong> {{ $proposition->texte }} </strong></p> <!-- Le contenu en lui meme -->
                            
                            <br><br> <!-- a échanger et mettre au propre en css-->
                            
                            @if (!empty($proposition->auteur)) <!-- Nom de l'auteur du contenu -->
                                <p> {{ $proposition->auteur ?? 'Anass Fathi'}} </p>
                            @endif
                            
                            <!-- La position Valence / Aousal du contenu -->
                            <p>  Valence : {{ $proposition->valence }} , Arousal : {{ $proposition->arousal }} </p>
                            
                    </article>
                @else
                    <p>Désoler nous avons trouver aucun contenue liées a votre état émotionnelle :-( </p>
                @endif

        </div>
        
      </div>
    </div>
    
@include('html_structure.end')
