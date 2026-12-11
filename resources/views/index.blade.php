@include('html_structure.begin') 

@push('styles')
    @vite(['resources/css/style_index.css', 'resources/js/script_index.js'])
@endpush

    <div id="Content_page">
      <div class="container">

        <div class="premier_message">
          <p>Hello World</p> 
          <h1>Cette Page est la page INDEX !!!!!!!!!!!</h1>
        </div>

        <div class="presentation">
            <h1>Bienvenue Dans MoodAligner</h1>
            <p>Détendez vous sur notre site</p>
            <p>COMMENCER A VOUS DETENDRE </p>
            
            <a href="/form_question"> <x-heroicon-s-play /> </a>

        </div>

      </div>
    </div>
    
@include('html_structure.end')
