<?php

use PHPUnit\Framework\TestCase;

require "../classes/connexion.php";


class ConnexionTest extends TestCase {


        public function testInsertionLecturePromenade(){
            $connexion = new Connexion();

            $titre = "testPromenade";
            $auteur ="testAuteur";
            $pays = "France";
            $ville = "testVille";
            $codePostal = null;
            $depart = null;
            $arrivee = "testArrivee";
            $description = "testDescription";

            $id = $connexion->insertPromenade($titre,  
                                              $auteur,  
                                              $pays,  
                                              $ville,  
                                              $codePostal,  
                                              $depart, 
                                              $arrivee,  
                                              $description,
                                              null);
                                              
            $this->assertNotNull($id);

            $promenade = $connexion->getPromenadeById($id);

            $this->assertEquals($titre, $promenade->getTitre());
            $this->assertEquals($auteur, $promenade->getAuteur());
            $this->assertEquals($pays, $promenade->getPays());
            $this->assertEquals($ville, $promenade->getVille());
            $this->assertEquals($codePostal, $promenade->getZipCode());
            $this->assertEquals($depart, $promenade->getDepart());
            $this->assertEquals($arrivee, $promenade->getArrivee());
            $this->assertEquals($description, $promenade->getDescription());
            $this->assertTrue($connexion->deletePromnade($id));
        }  



        public function testNombrePromenade(){

            //créer nouvelle connexion
            $connexion = new Connexion();  // je fais appel au constructeur de la classe connexion

            //Récupérer toutes les promenades
            $allPromenade = $connexion->getAllPromenades();

            $nbrPromenade = count($allPromenade);

            $id = $connexion->insertPromenade("test", "test", "test", "test", null, null , "test", "test", null);

            $allPromenade = $connexion->getAllPromenades();
            $nbrPromenade++;
            $this->assertEquals($nbrPromenade, count($allPromenade));
   

            $this->assertTrue($connexion->deletePromnade($id));

            $allPromenade = $connexion->getAllPromenades();
            $nbrPromenade--;
            $this->assertEquals($nbrPromenade, count($allPromenade));      

        }
        
        

             
}



class ConnexionTest1 extends TestCase {


    public function testBidon1(){
         
        $tab = arry(1, 2, 3);                //creer un tableau 3 valeurs.

        $taille = count($tab);              // Stocker la taille du tablea.

        $tab[] = array(4);                  // Ajouter la taille du Tableau.   

        $nouvelleTaille = $taille + 1;      // tester que le taille a augmenté de 1

        $this->assertEquals($nouvelleTaille, count($tab));

    

    }
    
    
}



 







 












  




?>