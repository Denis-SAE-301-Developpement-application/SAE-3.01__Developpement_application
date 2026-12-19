<?php

namespace App\Http\Controllers;

use App\Models\Contenu;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;


class UserPageController extends Controller {
    
    public function user_page() {
        return view('user_page') ;
    }
    
                                        
    /*------------------- 1 - étape  -----------------*/

    /* Cette fonction permet de crée la requete qui sera envoyer 
     * a la db afin que tout les contenue ne sois pas directement
     * charger a chaque utilisation , se basse sur la marge plus ou moins le 
     * contenue de meme arousal/valence que l'émotion de l'utilisateur
     */    

    public function requete_contenue_user(array $mood_session, int $categorie_id, float $marge = 0.4, int $limite = 25 ): Collection  {
        
        $valence = $mood_session['valence'] ;
        $arousal = $mood_session['arousal'] ;
    
        /* Ici je crée l'intervale des contenue que je vais pouvoir utiliser , valence */
        $contenue_min_valence = max( -1.0, $valence - $marge ) ;
        $contenue_max_valence = min( 1.0, $valence + $marge ) ;
        
        /* Ici je crée l'intervale des contenue que je vais pouvoir utiliser , arousal */
        $contenue_min_arousal = max( -1.0, $arousal - $marge ) ;
        $contenue_max_arousal = min( 1.0, $arousal + $marge ) ;

        $requete_sql_contenu = Contenu::query()
            ->where('categorie_id', $categorie_id)
            ->whereBetween( 'valence' , [ $contenue_min_valence , $contenue_max_valence ] )
            ->whereBetween( 'arousal' , [ $contenue_min_arousal , $contenue_max_arousal ] )
            ->limit($limite)->get() ;

 
        return $requete_sql_contenu ;
        
    }
    
    /* Cette fonction permet .... */    
     
    public function etape_1_PropositionContenu(array $mood_session , Collection $contenue) {
        
        $valence = $mood_session['valence'] ;
        $arousal = $mood_session['arousal'] ;
        $user_tags = is_array( $mood_session['tags'] ) ? $mood_session['tags'] : [] ; /* sécuriter pour ne pas rechercher si aucun tags */
        
        $choix_contenue = $contenue->sortBy( function ($item) use ( $valence , $arousal , $user_tags ) {
            
            /* On prend les arousal et valence du contenu */
            $valence_contenu = $item->valence ;
            $arousal_contenu = $item->arousal ;
            
            /* comme SAE Python, ici distance entre user et contenu */
            $distanceEuclidienne = sqrt( ( ( $valence_contenu - $valence ) ** 2 ) + ( ( $arousal_contenu - $arousal ) ** 2) ) ; 

            $item_tags = is_array( $item->tags ) ? $item->tags : [] ;
            $verif_tags = count( array_intersect( $user_tags, $item_tags ) ) > 0 ;
            $score_tags = $verif_tags ? -0.15 : 0 ; /* pour faire remonter dans le classement si contenu avec le tags */

            return $distanceEuclidienne + $score_tags ;
            
        } )->first() ;
        
        return $choix_contenue ;
    }

    /*------------------- 2 - étape  -----------------*/
    
    
    /* Cette fonction permet ...... */    
     
    public function requete_vers_neutre_user( array $mood_session , int $categorie_id , int $limite = 25 ) : Collection {

        $valence = $mood_session['valence']  ;
        $arousal = $mood_session['arousal']  ;

        /* Recherche de contenue intermidiaire entre l'état du user et la zone neutre */
        $minValence = max( -1.0 , min( $valence , 0.0 ) - 0.5 ) ;
        $maxValence = min( 1.0 , max( $valence, 0.0 ) + 0.5 ) ;

        $minArousal = max( -1.0 , min( $arousal , 0.0 ) - 0.5 ) ;
        $maxArousal = min( 1.0 , max( $arousal , 0.0 ) + 0.5 ) ;
        
        /* Construction de la commande vers la db */
        $requete_intermediaire_contenue = Contenu::query()
            ->where('categorie_id', $categorie_id)
            ->whereBetween( 'valence' , [ $minValence , $maxValence ] )
            ->whereBetween( 'arousal' , [ $minArousal , $maxArousal ] )
            ->limit( $limite )
            ->get() ;
        
        return $requete_intermediaire_contenue ;
    }
    
       
    public function etape_2_VersNeutreContenu( array $mood_session , Collection $contenue ) {
        
        $valence = $mood_session['valence'] ;
        $arousal = $mood_session['arousal'] ;
        $user_tags = is_array( $mood_session['tags'] ) ? $mood_session['tags'] : [] ; /* sécuriter pour ne pas rechercher si aucun tags */

        $verif_zone_neutre = ( $valence ** 2 ) + ( $arousal ** 2) ;

        /* Si l'utilisateur est deja dans la zone Neutre (rayon <= 0.25) */
        if ( $verif_zone_neutre <= (0.25 ** 2)) {

            return $contenue->sortBy(function ($item) {
            
                /* On prend les arousal et valence du contenu */
                $valence_contenu = $item->valence ;
                $arousal_contenu = $item->arousal ;
                
                return ( $valence_contenu ** 2 ) + ( $arousal_contenu ** 2 ) ;
                
            } )->first() ; /* trie les contenus pour avoir cequi se repproche le plus de l'émotion de l'utilisateur */
        }
       
        /* Trie du contenue entre l'émotion et la zone neutre  */
        $contenue_intermediaire = $contenue->filter(function ($item) use ( $verif_zone_neutre) {
            
            $valence_contenu = $item->valence ;
            $arousal_contenu = $item->arousal ;
                
            $verif_distance_contenue = ( $valence_contenu ** 2 ) + ( $arousal_contenu ** 2 ) ;

            return $verif_distance_contenue < $verif_zone_neutre ;
        }) ;
        
        /* Trie le contenue */
        return $contenue_intermediaire->sortBy(function ($item) use ( $valence , $arousal , $user_tags ) {
        
            $valence_contenu = $item->valence ;
            $arousal_contenu = $item->arousal ;

            $distance_zone_neutre = sqrt(($valence_contenu ** 2) + ($arousal_contenu ** 2)) ;
            
            /* comme SAE Python, ici distance entre user et contenu */
            $distanceEuclidienne = sqrt( ( ( $valence_contenu - $valence ) ** 2 ) + ( ( $arousal_contenu - $arousal ) ** 2) ) ; 

            $item_tags = is_array( $item->tags ) ? $item->tags : [] ;
            $verif_tags = count( array_intersect( $user_tags, $item_tags ) ) > 0 ;
            $score_tags = $verif_tags ? -0.15 : 0 ; /* pour faire remonter dans le classement si contenu avec le tags */

            return ( 0.6 * $distance_zone_neutre ) + ( 0.4 * $distanceEuclidienne ) + $score_tags ;
            
        } )->first() ;
        
    }
    
        /* Cette fonction permet de lire la session envoyer depuis le formulaire 
     * et calculer a l'aide de fonction présente dans le controller de la page
     * formulaire .
     */    
     
    public function lecture_session( Request $requete ) { 
        
        $categorie_id = [
            'texte' => 1 ,
            'image' => 2 ,
            'audio' => 3 ,
        ] ;


        $mood_session = $requete->session()->get('mood_session') ; /* demande la session deja envoyer du meme nom */
        
        // Cause des problème pour une erreur de token { unexcepted mais y est bien a voir 
        
        /* Si jamais l'utilisateur entre directement sur la page user , le renvoyer vers le formulaire  
        if ( $mood_session == false ) {
            return redirect()->route('form_question') ; 
        }
        
        */
        
        // Jeu de test temporaire si la session est vide 
        if (empty($mood_session)) {
            $mood_session = [
                'zone'    => 'Test',
                'valence' => -0.55,
                'arousal' => 0.65,
                'tags'    => [],
            ];
        }
                
        $contenue_de_chaque_categorie = [] ;
        $contenue_de_chaque_categorie_neutre = [] ;

        foreach ( $categorie_id as $cle => $valeur ) {
            
            /*-------- Etape_1 : ------*/
            $contenue = $this->requete_contenue_user($mood_session, $valeur );
            $contenue_de_chaque_categorie[ $cle ] = $this->etape_1_PropositionContenu( $mood_session , $contenue ) ;
            
            /*-------- Etape_2 : ------*/
            $contenue_vers_neutre = $this->requete_vers_neutre_user( $mood_session , $valeur ) ;
            $contenue_de_chaque_categorie_neutre[ $cle ] = $this->etape_2_VersNeutreContenu( $mood_session , $contenue_vers_neutre ) ;
            
        }
        
        return view( 'user_page', [
            'mood_session' => $mood_session ,
            'contenue_de_chaque_categorie' => $contenue_de_chaque_categorie ,
            'contenue_de_chaque_categorie_neutre' => $contenue_de_chaque_categorie_neutre ,
        ] ) ;
        
    }
    
}
