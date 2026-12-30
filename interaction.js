document.addEventListener("DOMContentLoaded", function () {

    document.getElementById("prenom").addEventListener("click", function() {

        const nom=document.getElementById("nom")
        if (nom.value === "") { //if nom est vide donc faire 
        document.getElementById('focus').textContent =" N’oubliez pas de renseigner le champ nom";
        }
    });

        //document.getElementById("focus").focus();
        //

    
    

});