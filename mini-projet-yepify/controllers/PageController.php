<?php

class PageController{
    
    public function accueil() : void{
     $route = "accueil";
     require  'templates/layout.phtml' ;
        
        
    }
    
    public function tarif() : void {
     $route ="nos-tarifs";
     require  'templates/layout.phtml' ;
        
    }
    
    public function notFound() : void {
        
    $route = "notFound";
     require  'templates/layout.phtml' ;
    }

}
?>