<?php include "menu2.php"; include "function.php"; ?>

<h2>STEP 7 - Test Send SMS</h2>


<form method="post" action="<?php $_SERVER['PHP_SELF']; ?>">
<table>
<tr valign="top">
  <td><b>HP Number Destination</b></td><td>:</td><td><input type="text" name="nohp"></td></tr>
<tr valign="top">
  <td><b>Send With  Modem/HP</b></td><td>:</td><td><?php echo service3(''); ?></td></tr>
<tr valign="top">
  <td><b>Enter  SMS Messages</b><br>
  (max 160 character)</td><td>:</td><td><textarea name="sms" rows="5" cols="40"></textarea></td></tr>

</table>
<input type="submit" name="submit" value="Send SMS">
</form>

<?php
  if ($_POST['submit']) 
  {
   $nohp = $_POST['nohp'];
   $sms = $_POST['sms'];
   $phone = $_POST['phoneid'];
   
   echo "<b>Status :</b><br>";
   echo "<pre>";
   passthru('gammu-smsd-inject -c '.$phone.' TEXT '.$nohp.' -text "'.$sms.'"');
   echo "</pre>";
  }
?> 
