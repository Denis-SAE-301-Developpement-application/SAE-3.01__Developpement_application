<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Form_QuestionController extends Controller {
    
    /* Pour renvoyer la page form_question */
    
    public function form_question() {  
        return view('form_question');    
    }
    
    /* Récupération des données dans le formulaire */
    
    public function form_data(Request $requete) { 
        
        /* Traitement des données du form recu */
        $reponse = $requete->all() ; /* en théorie ressemble a :  [ "q1" => "value" , "q2" => "value" .... ] */

        /* Correspondance avec q1 : value => data-x (Valence) */ 
        $q1_resultat_valence = [
            "1" => -1.0,
            "2" => -0.5,
            "3" => 0.0,
            "4" => 0.5,
            "5" => 1.0,
        ] ;
        
        /* Correspondance avec q2 : value => data-y (Arousal) */ 
        $q2_resultat_arousal = [
            "1" => -1.0,
            "2" => -0.5,
            "3" => 0.0,
            "4" => 0.5,
            "5" => 1.0,
        ] ;
        
        /* Correspondance avec q3 : value => [ data-x , data-y ]  (Valence,Arousal) */ 
        $q3_resultat_mix = [
            "1" => [ 'x' => -1.0 , 'y' => 1.0 ],
            "2" => [ 'x' => -0.5 , 'y' => -0.5 ],
            "3" => [ 'x' => 0.0 ,  'y' => -0.5 ],
            "4" => [ 'x' => 1.0 ,  'y' => -0.5 ],
            "5" => [ 'x' => 1.0 ,  'y' => 1.0 ],
        ] ;
            
        $x1 = $q1_resultat_valence [  $reponse['q1'] ] ;
        $y1 = $q2_resultat_arousal [  $reponse['q2'] ] ;
        
        $x2 = $q3_resultat_mix [  $reponse['q3'] ] ['x'] ;
        $y2 = $q3_resultat_mix [  $reponse['q3'] ] ['y'] ;
        
        /* Partie avec les tags : */
        
        $tags = [] ; 
        
        if ( $reponse['q4'] == 'oui' ) {
            $tags[] = 'stabilise_anxiete' ;
        }
        
        if ( $reponse['q5'] == 'oui' ) {
            $tags[] = 'lucidite' ;
        }
        
        $data = [ $x1 , $y1 , $x2 , $y2 , $tags ] ; 
        return $data ;    
    }

    
    /* Pour faire le calcule des réponse recu 
     * Meme nom que l'action dans le formulaire 
    */
    
    public function form_submit() { 
    
        $data = $this->form_data(Request $requete) ;
        
        
        
        return ;    
    }


}
