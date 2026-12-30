<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Résultats - Noël et ses traditions</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <span class="nom-site">Noël et toi ?</span>
    </header>

    <main>
        <h1>Tes résultats : </h1>

        <?php
        //Variables
        $reponse1 = $_POST["question1"];
        // $reponse2 = $_POST["question2"];
        $reponse3 = $_POST["question3"];
        //  $reponse4 = $_POST["question4"];
        $reponse5 = $_POST["question5"];

    //question 1

        if ($reponse1 == "vrai") {
            print "<h3> Question 1 </h3>
            <p>Bonne réponse, c'est vrai ! La vidéo présente les origines du Père Noël.</p>";
        } else {
            print "
            <h3> Question 1 </h3>
            <p>La bonne réponse est « Vrai ». La vidéo présente les origines du Père Noël. </p>";
        }
     
    

    //question 2

        if (isset($_POST["saint_nicolas"]) && ($_POST["cadeaux"])) {
            print "
            <h3> Pour la question 2 : Quelles traditions sont évoquées dans la vidéo ? </h3>
            <p> Bonne réponse !</p>";
        } elseif {

        } else {
            print "
            <h3> Pour la question 2 : Quelles traditions sont évoquées dans la vidéo ? </h3>
            <p> Il fallait cocher Saint-Nicolas et les cadeaux. </p>";
        }

    //question 3

        
        if ($reponse3 == "oui") {
            print "
            <h3> Pour la question 3 : As-tu déjà entendu cette chanson ? </h3>
            <p>Ah, tu la connaissais déjà ? Elle est belle, cette mélodie !</p>";
        } else {
            print "<h3> Pour la question 3 : As-tu déjà entendu cette chanson ? </h3>
            <p> Alors, j’espère qu’elle t’a plu !</p>";
        }

        
        //question 4
        if (isset($_POST["cornes"]) && ($_POST["cloches"]) && ($_POST["ailes"]) && ($_POST["barbe"])) {
            print "<h3> Pour la question 4 : Quelles sont les caractéristiques de Krampus ?</h3>
            <p> Bonne réponse !</p>";
        } else {
            print "<h3> Pour la question 4 : Quelles sont les caractéristiques de Krampus ? </h3>
           <p>Krampus possède des cornes et porte des cloches.</p>";
        }
 
        //Question ouvert 5 

        
         if ($reponse5 == "punit") {
            print "
            <h3> Pour la question 5 : Complète la phrase avec un verbe du texte. </h3> 
            <p>Bonne réponse !</p>";
        }
        else {
            print "
            <h3>Pour la question 5 : Complète la phrase avec un verbe du texte.</h3>
            <p> Réssaie ! </p>";
        }
         ?>

    </main>

</body>
</html>



