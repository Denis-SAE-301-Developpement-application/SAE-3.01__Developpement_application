<?php

namespace App\Http\Controllers;

use App\Models\Content;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;


class UserPageController extends Controller {
    
    public function user_page() {
        return view('user_page') ;
    }

    /* Cette fonction permet de crée la requete qui sera envoyer 
     * a la db afin que tout les contenue ne sois pas directement
     * charger a chaque utilisation , se basse sur la marge plus ou moins le 
     * contenue de meme arousal/valence que l'émotion de l'utilisateur
     */    

    public function requete_contenue_user(array $moodSession, float $marge = 0.4, int $limite = 5): Collection  {
    
        $valence = $moodSession['valence'] ;
        $arousal = $moodSession['arousal'] ;
    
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
        $user_tags = is_array( $mood_session['tags'] ) ? $moodSession['tags'] : [] ; /* sécuriter pour ne pas rechercher si aucun tags */
        
        
        return $contenus->sortBy(function ($item) use ($xu, $yu, $userTags) {
        
            $xc = (float) ($item->valence ?? 0.0);
            $yc = (float) ($item->arousal ?? 0.0);

            $distanceVersUser = sqrt((($xc - $xu) ** 2) + (($yc - $yu) ** 2));

            $itemTags = is_array($item->tags ?? null) ? $item->tags : [];
            
            $hasMatchingTag = count(array_intersect($userTags, $itemTags)) > 0;
            $bonusTag = $hasMatchingTag ? -0.15 : 0.0;


            return $distanceVersUser + $bonusTag ;
        })
        $choix_contenu = ;
        return $choix_contenu->first() ;
    
    
    }


    
    /* Cette fonction permet de lire la session envoyer depuis le formulaire 
     * et calculer a l'aide de fonction présente dans le controller de la page
     * formulaire .
     */    
     
    public function lecture_session( Request $requete ) { 
    
        $mood_session = $requete->session()->get('mood_session') ; /* demande la session deja envoyer du meme nom */

        $contenue = $this->requete_contenue_user( $mood_session ) ; /* requete afiner par rapport au mood du user */
        $proposition = $this->etape_1_PropositionContenu( $mood_session , $contenue ) ; 
               
        return view( 'user_page', [
            'mood_session' => $mood_session ,
            'proposition'    => $proposition ,
        ] ) ;
    }
    

}
