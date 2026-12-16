<?php

namespace App\Http\Controllers;

use App\Models\Content;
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

    public function requete_contenue_user(array $mood_session, float $marge = 0.4, int $limite = 25): Collection  {
    
        $valence = $mood_session['valence'] ;
        $arousal = $mood_session['arousal'] ;
    
        /* Ici je crée l'intervale des contenue que je vais pouvoir utiliser , valence */
        $contenue_min_valence = max( -1.0, $valence - $marge ) ;
        $contenue_max_valence = min( 1.0, $valence + $marge ) ;
        
        /* Ici je crée l'intervale des contenue que je vais pouvoir utiliser , arousal */
        $contenue_min_arousal = max( -1.0, $arousal - $marge ) ;
        $contenue_max_arousal = min( 1.0, $arousal + $marge ) ;

        $requete_sql_contenu = Content::query()
            ->whereBetween( 'valence' , [ $contenue_min_valence , $contenue_max_valence ] )
            ->whereBetween( 'arousal' , [ $contenue_min_arousal , $contenue_max_arousal ] )
            ->limit($limite)->get() ;

 
        return $requete_sql_contenu ;
        
    }

     /* Cette fonction permet 
     */    
     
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
        
        return $choix_contenu ;
    }

                                        /*------------------- 2 - étape  -----------------*/
     /* Cette fonction permet 
     */    
     
    public function requete_vers_neutre_user( array $mood_session , int $limite = 30 ) : Collection {
    
        $valence = $mood_session['valence']  ;
        $arousal = $mood_session['arousal']  ;


        return ;
    }
    
     
    public function etape_2_TransitionNeutre( array $mood_session , Collection $contenue ) {
        
    }
























    /* Cette fonction permet de lire la session envoyer depuis le formulaire 
     * et calculer a l'aide de fonction présente dans le controller de la page
     * formulaire .
     */    
     
    public function lecture_session( Request $requete ) { 
    
        $mood_session = $requete->session()->get('mood_session') ; /* demande la session deja envoyer du meme nom */
        
        /* Si jamais l'utilisateur entre directement sur la page user ( le renvoyer vers le formulaire ) */
        if ( $mood_session == false) {
            return redirect()->route('form_question') ; 
        }

        $contenue = $this->requete_contenue_user( $mood_session ) ; /* requete afiner par rapport au mood du user */
        $proposition = $this->etape_1_PropositionContenu( $mood_session , $contenue ) ; 
               
        return view( 'user_page', [
            'mood_session' => $mood_session ,
            'proposition'    => $proposition ,
        ] ) ;
    }
    

}
