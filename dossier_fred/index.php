<?php
include '_conf.php';
?>
<?php
if($bdd = mysqli_connect($serveurBDD, $userBDD, $mdpBDD, $nomBDD))
{

    echo "connexion BDD réussie !";

}
else // Mais si elle rate

{
    echo 'Erreur';
}

?>
<!DOCTYPE html >
<form action="action.php" method="post">
   <label>Login :</label>
   <input name="nom" id="nom" type="text" />

   <label>Mot de passe :</label>
   <input name="age" id="age" type="number" /></p>

   <button type="submit">Valider</button>
   <a href='oublie.php'> mdp oublié </a> 
</form>
</html>
<?php
  
