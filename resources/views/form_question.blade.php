@include('html_structure.begin')

@push('styles')
    @vite(['resources/css/style_form_question.css', 'resources/js/script_form_question.js'])
@endpush

    <div id="Content_page">
      <div class="container">
      
        <h1>Moodliner Formulaire</h1> 
        <br/> <!-- Pas le temps a changer avec le css rajouter du margin/padding svp -->

        <form id="moodlinerForm" action="{{ route('form_submit') }}" method="POST"> <!-- appelle de l'action vers form_submit pour calcule l'émotions -->
            
            @csrf <!-- POur les formulaire important sous laravel -->
            
            <legend>1. Pour commencer, comment te sens-tu moralement là, tout de suite ? </legend> <!-- La question (avec légende plus visible) -->
              
            <!-- Réponse aux questions -->
            <div><label><input type="radio" name="q1" value="1" data-x="-1" required> Très mal</label></div>
            <div><label><input type="radio" name="q1" value="2" data-x="-0.5"> Plutôt mal</label></div>
            <div><label><input type="radio" name="q1" value="3" data-x="0"> Neutre</label></div>
            <div><label><input type="radio" name="q1" value="4" data-x="0.5"> Plutôt bien</label></div>
            <div><label><input type="radio" name="q1" value="5" data-x="1"> Au top</label></div>
            
            <br>
            
            <legend>2. Quel est ton niveau d'énergie ou de tension en ce moment ?</legend> <!-- La question (avec légende plus visible) -->
            
            <!-- Réponse aux questions -->
            <div><label><input type="radio" name="q2" value="1" data-y="-1" required> Épuisé</label></div>
            <div><label><input type="radio" name="q2" value="2" data-y="-0.5"> Calme / Posé</label></div>
            <div><label><input type="radio" name="q2" value="3" data-y="0"> Stable</label></div>
            <div><label><input type="radio" name="q2" value="4" data-y="0.5"> Dynamique</label></div>
            <div><label><input type="radio" name="q2" value="5" data-y="1"> Sous pression / Survolté</label></div>
            
            <br>
            <!-- La question (avec légende plus visible) -->
            <legend>3. De quoi as-tu le plus besoin maintenant pour te sentir mieux ou garder le cap ?</legend>
            
            <!-- Réponse aux questions -->
            <div><label><input type="radio" name="q3" value="1" data-x="-1" data-y="1" required> Faire baisser la pression et me calmer immédiatement</label></div>
            <div><label><input type="radio" name="q3" value="2" data-x="-0.5" data-y="-0.5"> Me changer les idées en douceur et retrouver de l'élan</label></div>
            <div><label><input type="radio" name="q3" value="3" data-x="0" data-y="-0.5"> Faire le vide ou me recentrer tranquillement</label></div>
            <div><label><input type="radio" name="q3" value="4" data-x="1" data-y="-0.5"> Profiter de mon calme actuel pour avancer sereinement</label></div>
            <div><label><input type="radio" name="q3" value="5" data-x="1" data-y="1"> Canaliser mon énergie sur quelque chose de motivant</label></div>
            
            <br>
            
            <legend>4. Ressentez-vous de l'anxiété ?</legend> <!-- La question (avec légende plus visible) -->   
            
            <!-- Réponse aux questions -->
            <div><label><input type="radio" name="q4" value="oui" data-tag="stabilise_anxiete" required> Oui</label></div>
            <div><label><input type="radio" name="q4" value="non"> Non</label></div>
            
            <br>
            
            <legend>5. Avez-vous besoin de lucidité ?</legend>  <!-- La question (avec légende plus visible) -->
            
            <!-- Réponse aux questions -->            
            <div><label><input type="radio" name="q5" value="oui" data-tag="lucidite" required> Oui</label></div>
            <div><label><input type="radio" name="q5" value="non"> Non</label></div>
            
            <br>

            <button type="submit">Valider</button> <!--Agrandire ce boutton -->
            <!-- <button type="reset">Réinitialiser</button> Pas utile pour l'instant -->

          </form>        


      </div>
    </div>
    
@include('html_structure.end')
