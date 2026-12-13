@include('html_structure.begin')

@push('styles')
    @vite(['resources/css/style_user_page.css', 'resources/js/script_user_page.js'])
@endpush

    <div id="Content_page">
      <div class="container">

        <div class="premier_message">
          <p>Hello World</p> 
          <h1>Cette Page est La page USER CONTENUE  !!!!</>
            
            <!--Teste pour voir si ma session avec mes calcule sont bien envoyée  -->
            @php($mood = session('mood_session'))

            @if ($mood)
                <div>
                    <p> Zone : {{ $mood['zone'] }} </p>
                    <p> Valence : {{ $mood['valence'] }}</p>
                    <p> Arousal : {{ $mood['arousal'] }}</p>
                    <p> Tags : {{ implode(', ', $mood['tags'] ?? []) }}  </p>
                </div>
            @else
                <p>Vous n'avez pas répondu au formulaire !!</p>
            @endif

        </div>

      </div>
    </div>
    
@include('html_structure.end')
