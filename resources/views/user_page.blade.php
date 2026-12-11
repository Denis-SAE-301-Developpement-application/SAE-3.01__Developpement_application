@include('html_structure.begin')

@push('styles')
    @vite(['resources/css/style_user_page.css', 'resources/js/script_user_page.js'])
@endpush

    <div id="Content_page">
      <div class="container">

        <div class="premier_message">
          <p>Hello World</p> 
          <h1>Cette Page est La page USER CONTENUE  !!!!</>
          <a href="/form_question"> <i data-lucide="play"></i> </a>
        </div>

      </div>
    </div>
    
@include('html_structure.end')
