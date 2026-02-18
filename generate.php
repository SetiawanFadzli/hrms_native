<?php
include "function_file/function_crypt.php";
if(isset($_POST['prosesEnc'])){
	$encrypt = encrypt($_POST['encrypt']);
	$e=$_POST['encrypt'];
}else if(isset($_POST['prosesDec'])){
	$decrypt = decrypt($_POST['decrypt']);	
	$d=$_POST['decrypt'];
}
?>
<form name="Form" enctype="multipart/form-data" action="" method="post" >
<table id="table" border="0">
  <tr>
    <td>Input Encrypt : </td>
    <td><input type="text" name="encrypt" value="<?php echo $e;?>"></td>
    <td>Input Decrypt : </td>
    <td><input type="text" name="decrypt" value="<?php echo $d;?>"></td>
  </tr>
	<tr>
	  <td>&nbsp;</td>
	  <td><?php echo $encrypt;?></td>
	  <td>&nbsp;</td>
	  <td><?php echo $decrypt;?></td>
    </tr>
    <tr>
   		<td style="text-align:center;" colspan="2"><input type="submit" name="prosesEnc" value="Proses"></td>
        <td style="text-align:center;" colspan="2"><input type="submit" name="prosesDec" value="Proses"></td>
    </tr>
</table>
</form>