<?php

use PHPUnit\Framework\TestCase;


class ConnexionTest1 extends TestCase {


    public function testBidon1(){
         
        $tab = array(1, 2, 3);                //creer un tableau 3 valeurs.

        $taille = count($tab);              // Stocker la taille du tablea.

        $tab[] = array(4);                  // Ajouter la taille du Tableau.   

        $nouvelleTaille = $taille + 1;      // tester que le taille a augmenté de 1

        $this->assertEquals($nouvelleTaille, count($tab));

    
        

    }
    
    

}




//function testBidon1() {
   







  /* $tab = array("1"=>"a", "2"=>"b", "3"=>"c");

   $tail= sizeof($tab);

   echo $tail;

   $tab[3] = array("4"=>"d");

   $tail1= sizeof($tab);

   echo $tail1;   */
//}


 




?>