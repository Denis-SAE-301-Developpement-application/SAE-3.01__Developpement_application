
@include('html_structure.begin') 


@push('styles')
    @vite(['resources/css/style_for_us.css', 'resources/js/script_for_us.js'])
@endpush

    <div id="Content_page">
      <div class="container">

        <div class="premier_message">
          <p>Hello World</p> 
          <h1>Cette Page est la page POUR VOUS !!!!!!!!!!!</>
        </div>

        <div class="presentation">
            <h1>Bienvenue sur notre site : MoodAligner</h1> 
            <h3>L'équipe se compose de :</h3>

            <ol class="equipe">
                <li>Anass Fathi</li>
                <li>Hamza</li>
                <li>Anas</li>
                <li>Adrien</li>
                <li>Hocine</li>
                <li>Ahmed</li>
            </ol>
            <a href="./index"> <i data-lucide="link"></i> </a>  
        </div>

      </div>
    </div>
    
@include('html_structure.end')
