<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quiz - Noël et ses traditions</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <span class="nom-site">Noël et toi ?</span>
</header>

<main>
    <h1>Quiz : Noël et ses traditions</h1>

    <p>
        Découvre plusieurs traditions de Noël à travers une vidéo, une chanson et un texte. Réponds ensuite aux questions.
    </p>


<?php

    // Variables
    $nom = $_POST["nom"];
    $saludo = "Bonjour $nom";
    $sexe = $_POST["sexe"];
    $niveau = $_POST["niveau"];

    //function 
    function salut($nom, $sexe, $niveau){
    
    if ($sexe == "femme") {
        $saludo = "Bonjour Monsieur $nom";
    }
    
    elseif ($sexe == "homme") {
        $saludo = "Bonjour Madame $nom";
    } 
    }

    salut($nom, $sexe, $niveau);
   
    /*     //condicion
    if ($sexe == "masculin") {
        $saludo = "Bonjour Monsieur $nom";
    }a
    elseif ($sexe == "feminin") {
        $saludo = "Bonjour Madame $nom";
    }
    print htmlspecialchars("$resultat=salut($nom), vous avez indiqué avoir un niveau $niveau en français.");
    */

     /*  switch($sexe){
        case "femme" : print "madame";
        break;
        case "homme" : print "monsieur";
    }*/
?>

    <form method="post" action="resultat.php">

        <!-- PARTE 1: video question 1 et 2 -->

        <section class="section1">
            <h2>1. D'où vient le Père Noël ?</h2>

            <p>
                Regarde la vidéo, puis réponds aux questions.
            </p>

            <iframe
                width="560"
                height="315"
                src="https://www.youtube.com/embed/et6zDn6Odr0"
                title="Les origines du Père Noël"
                allowfullscreen>
            </iframe>

            <fieldset>
                <legend>
                    Question 1 : La vidéo présente les origines du Père Noël.
                </legend>

                <label>
                    <input type="radio" name="question1"
                           value="vrai" required>
                    Vrai
                </label>

                <label>
                    <input type="radio" name="question1"
                           value="faux">
                    Faux
                </label>
            </fieldset>

            <fieldset>
                <legend>
                    Question 2 : Quelles traditions
                    sont évoquées dans la vidéo ?
                </legend>

                <p>
                    Plusieurs réponses sont possibles.
                </p>

                <label>
                    <input type="checkbox" name="saint_nicolas"
                           value="oui">
                    La tradition de Saint-Nicolas
                </label>

                <label>
                    <input type="checkbox" name="cadeaux"
                           value="oui">
                    La tradition des cadeaux
                </label>

                <label>
                    <input type="checkbox" name="krampus"
                           value="oui">
                    La légende de Krampus
                </label>
            </fieldset>
        </section>

        <!-- PARTIE 2: carol bells -->

        <section>
            <h2>2. Carol of the Bells</h2>

            <p>
                Écoute cette célèbre mélodie de Noël.
            </p>

            <audio controls>
                <source src="audio/carol-of-the-bells.mp3"
                        type="audio/mpeg">
                Votre navigateur ne prend pas en charge l'audio.
            </audio>

            <h3>À propos de la chanson</h3>

            <p>
                Cette mélodie vient d'un chant traditionnel ukrainien appelé « Shchedryk ». Elle est aujourd'hui connue dans de nombreux pays comme une chanson de Noël.
            </p>

            <fieldset>
                <legend>Question 3 : As-tu déjà entendu cette chanson ?</legend>

                <label>
                    <input type="radio" name="question3" value="oui" required>
                    Oui
                </label>

                <label>
                    <input type="radio" name="question3" value="non">
                    Non
                </label>
            </fieldset>
        </section>

        <!-- PARTIE 3: text de krampus -->

        <section>
            <h2>3. La légende de Krampus</h2>

            <img src="images/krampus.jpg"
                 alt="Représentation de Krampus"
                 width="400">

            <p>
                Dans certaines traditions d'Europe centrale, Krampus accompagne les fêtes de Saint-Nicolas.Cette créature légendaire possède des cornes, des crocs et porte des cloches et des chaînes.
            </p>

            <p>
                Selon la légende, Saint-Nicolas récompense les enfants sages avec des friandises, tandis que Krampus punit ceux qui se sont mal comportés.
            </p>

            <p>
                Source :
                <a href="https://www.nationalgeographic.fr/histoire/noel-culture-populaire-qui-est-krampus-la-creature-legendaire-qui-punit-les-enfants">
                    National Geographic
                </a>
            </p>

            <fieldset>
                <legend>
                    Question 4 : Quelles sont les caractéristiques de Krampus ?
                </legend>

                <p>
                    Plusieurs réponses sont possibles.
                </p>

                <label>
                    <input type="checkbox" name="cornes" value="oui">
                    Il possède des cornes.
                </label>

                <label>
                    <input type="checkbox" name="ailes" value="oui">
                    Il possède des ailes.
                </label>

                <label>
                    <input type="checkbox" name="cloches" value="oui">
                    Il porte des cloches.
                </label>

                <label>
                    <input type="checkbox" name="barbe" value="oui">
                    Il possède une longue barbe blanche.
                </label>
            </fieldset>

            <fieldset>
                <legend>Question 5 : Complète la phrase avec un verbe du texte.</legend>

                <label for="question5">Selon la légende, Krampus</label>
                <input type="text" id="question5" name="question5" required>
                les enfants qui se sont mal comportés.
            </fieldset>
            
        </section>

        <button type="submit">
            Terminer le test
        </button>

    </form>
</main>

</body>
</html>
