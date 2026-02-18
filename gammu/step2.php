<?php include "menu2.php";?>

<h2>STEP 2 - Test Modem Connection</h2>

<p><span id="result_box" lang="en" xml:lang="en">Click the button below to check SMS Gateway connection with Modem/HP</span></p>

<form method="post" action="<?php $_SERVER['PHP_SELF']; ?>">
<input type="submit" name="submit" value="Connection Test"></td></tr>
</form>

<?php
if ($_POST['submit'])
{
   echo "<b>Status :</b><br>";
   echo "<hr>Modem/HP 1<br>";
   echo "<pre>";
   passthru("gammu -s 0 -c gammurc identify", $hasil);
   echo "</pre>";
   echo "<hr>Modem/HP 2<br>";
   echo "<pre>";
   passthru("gammu -s 1 -c gammurc identify", $hasil);
   echo "</pre>";
   echo "<hr>Modem/HP 3<br>";
   echo "<pre>";
   passthru("gammu -s 2 -c gammurc identify", $hasil);
   echo "</pre>";
   echo "<hr>Modem/HP 4<br>";
   echo "<pre>";
   passthru("gammu -s 3 -c gammurc identify", $hasil);
   echo "</pre>";

}
?> 
