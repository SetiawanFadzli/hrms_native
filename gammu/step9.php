<?php include "menu2.php"; ?>
<h2>STEP 9 - Stopping Service SMS Gateway</h2>

<p><span id="result_box" lang="en" xml:lang="en">Click the button below to stop Gammu Service!</span></p>

<form method="post" action="<?php $_SERVER['PHP_SELF']; ?>">
<input type="submit" name="submit" value="STOP SERVICE GAMMU"></td></tr>
</form>

<?php
  if ($_POST['submit']) 
  {
   echo "<b>Status :</b><br>";
   echo "<pre>";
   passthru("gammu-smsd -n phone1 -k");
   passthru("gammu-smsd -n phone2 -k");
   passthru("gammu-smsd -n phone3 -k");
   passthru("gammu-smsd -n phone4 -k");   
   echo "</pre>";
  }
?> 
