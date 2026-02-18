<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbtfka.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Table Function Key";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
			 
	if($_POST["save"]) {		
		$query="delete from `tbtfka`";
		sql_query($query);
		$query="";
		$insert="";
		for($i = 0; $i <= 39; $i++){
			$fk[$i]=$_POST['fk'.$i];
			if(!empty($query)) $query.=", ";
			if(!empty($insert)) $insert.=", ";
			$query.="`fk".$i."`";
			$insert.="'".$fk[$i]."'";
		}
		
		sql_query("insert into `tbtfka` ($query) values ($insert)");
		
		$msg="Has been process..";
		echo "<script language='javascript'>alert('$msg');</script>";
	}else{
		$query="select * from `tbtfka`";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		for ($i = 0; $i <= 39; $i++){
			$fk[$i]=$r['fk'.$i];
		}
	}
?>
<html>
<HEAD>
<title>Tabel -> Function Key</title>
<?php echo $grabber; ?>
</HEAD>

<body>
<p class="title_top_content">Function Key</p>
<form action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtfka.php" method="POST" enctype="multipart/form-data" name="frmTable">
    <table width="442" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td width="824" style="padding:0"><table width="500" border="0" cellspacing="0" cellpadding="0">
        <tr>
          <td style="padding:0"><table width="375" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC">
            <tr>
              <td bgcolor="#F3F3F3" height="30" colspan="4" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>F1</strong></td>
            </tr>
            <tr>
              <td height="5" colspan="4" valign="middle"></td>
            </tr>
            <tr>
              <td width="75" height="27" valign="middle" ><strong>F1-0</strong></td>
              <td><input name="fk0" type="text" value="<?php echo $fk[0]; ?>" size="17" /></td>
              <td width="75"><strong>F1-5</strong></td>
              <td><input name="fk5" type="text" value="<?php echo $fk[5]; ?>" size="17" /></td>
            </tr>
            <tr>
              <td height="27"><strong>F1-1</strong></td>
              <td><input name="fk1" type="text" value="<?php echo $fk[1]; ?>" size="17" /></td>
              <td><strong>F1-6</strong></td>
              <td><input name="fk6" type="text" value="<?php echo $fk[6]; ?>" size="17" /></td>
            </tr>
            <tr>
              <td height="27"><strong>F1-2</strong></td>
              <td><input name="fk2" type="text" value="<?php echo $fk[2]; ?>" size="17" /></td>
              <td><strong>F1-7</strong></td>
              <td><input name="fk7" type="text" value="<?php echo $fk[7]; ?>" size="17" /></td>
            </tr>
            <tr>
              <td height="27"><strong>F1-3</strong></td>
              <td><input name="fk3" type="text" value="<?php echo $fk[3]; ?>" size="17" /></td>
              <td><strong>F1-8</strong></td>
              <td><input name="fk8" type="text" value="<?php echo $fk[8]; ?>" size="17" /></td>
            </tr>
            <tr>
              <td height="27"><strong>F1-4</strong></td>
              <td><input name="fk4" type="text" value="<?php echo $fk[4]; ?>" size="17" /></td>
              <td><strong>F1-9</strong></td>
              <td><input name="fk9" type="text" value="<?php echo $fk[9]; ?>" size="17" /></td>
            </tr>
            <tr>
              <td height="5" colspan="4" valign="middle"></td>
            </tr>
          </table></td>
          <td>&nbsp;</td>
          <td style="padding:0"><table width="375" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC">
            <tr>
              <td bgcolor="#F3F3F3" height="30" colspan="4" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>F2</strong></td>
            </tr>
            <tr>
              <td height="5" colspan="4" valign="middle"></td>
            </tr>
            <tr>
              <td width="75" height="27" valign="middle"><strong>F2-0</strong></td>
              <td><input name="fk10" type="text" value="<?php echo $fk[10]; ?>" size="17" /></td>
              <td width="75"><strong>F2-5</strong></td>
              <td><input name="fk15" type="text" value="<?php echo $fk[15]; ?>" size="17" /></td>
            </tr>
            <tr>
              <td height="27"><strong>F2-1</strong></td>
              <td><input name="fk11" type="text" value="<?php echo $fk[11]; ?>" size="17" /></td>
              <td><strong>F2-6</strong></td>
              <td><input name="fk16" type="text" value="<?php echo $fk[16]; ?>" size="17" /></td>
            </tr>
            <tr>
              <td height="27"><strong>F2-2</strong></td>
              <td><input name="fk12" type="text" value="<?php echo $fk[12]; ?>" size="17" /></td>
              <td><strong>F2-7</strong></td>
              <td><input name="fk17" type="text" value="<?php echo $fk[17]; ?>" size="17" /></td>
            </tr>
            <tr>
              <td height="27"><strong>F2-3</strong></td>
              <td><input name="fk13" type="text" value="<?php echo $fk[13]; ?>" size="17" /></td>
              <td><strong>F2-8</strong></td>
              <td><input name="fk18" type="text" value="<?php echo $fk[18]; ?>" size="17" /></td>
            </tr>
            <tr>
              <td height="27"><strong>F2-4</strong></td>
              <td><input name="fk14" type="text" value="<?php echo $fk[14]; ?>" size="17" /></td>
              <td><strong>F2-9</strong></td>
              <td><input name="fk19" type="text" value="<?php echo $fk[19]; ?>" size="17" /></td>
            </tr>
            <tr>
              <td height="5" colspan="4" valign="middle"></td>
            </tr>
          </table></td>
        </tr>
        <tr>
          <td style="padding:0">&nbsp;</td>
          <td>&nbsp;</td>
          <td style="padding:0">&nbsp;</td>
        </tr>
        <tr>
          <td style="padding:0"><table width="375" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC">
            <tr>
              <td bgcolor="#F3F3F3" height="30" colspan="4" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>F3</strong></td>
            </tr>
            <tr>
              <td height="5" colspan="4" valign="middle"></td>
            </tr>
            <tr>
              <td width="75" height="27" valign="middle"><strong>F3-0</strong></td>
              <td><input name="fk20" type="text" value="<?php echo $fk[20]; ?>" size="17" /></td>
              <td width="75"><strong>F3-5</strong></td>
              <td><input name="fk25" type="text" value="<?php echo $fk[25]; ?>" size="17" /></td>
            </tr>
            <tr>
              <td height="27"><strong>F3-1</strong></td>
              <td><input name="fk21" type="text" value="<?php echo $fk[21]; ?>" size="17" /></td>
              <td><strong>F3-6</strong></td>
              <td><input name="fk26" type="text" value="<?php echo $fk[26]; ?>" size="17" /></td>
            </tr>
            <tr>
              <td height="27"><strong>F3-2</strong></td>
              <td><input name="fk22" type="text" value="<?php echo $fk[22]; ?>" size="17" /></td>
              <td><strong>F3-7</strong></td>
              <td><input name="fk27" type="text" value="<?php echo $fk[27]; ?>" size="17" /></td>
            </tr>
            <tr>
              <td height="27"><strong>F3-3</strong></td>
              <td><input name="fk23" type="text" value="<?php echo $fk[23]; ?>" size="17" /></td>
              <td><strong>F3-8</strong></td>
              <td><input name="fk28" type="text" value="<?php echo $fk[28]; ?>" size="17" /></td>
            </tr>
            <tr>
              <td height="27"><strong>F3-4</strong></td>
              <td><input name="fk24" type="text" value="<?php echo $fk[24]; ?>" size="17" /></td>
              <td><strong>F3-9</strong></td>
              <td><input name="fk29" type="text" value="<?php echo $fk[29]; ?>" size="17" /></td>
            </tr>
            <tr>
              <td height="5" colspan="4" valign="middle"></td>
            </tr>
          </table></td>
          <td>&nbsp;</td>
          <td style="padding:0"><table width="375" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC">
            <tr>
              <td bgcolor="#F3F3F3" height="30" colspan="4" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>F4</strong></td>
            </tr>
            <tr>
              <td height="5" colspan="4" valign="middle"></td>
            </tr>
            <tr>
              <td width="75" height="27" valign="middle"><strong>F4-0</strong></td>
              <td><input name="fk30" type="text" value="<?php echo $fk[30]; ?>" size="17" /></td>
              <td width="75"><strong>F4-5</strong></td>
              <td><input name="fk35" type="text" value="<?php echo $fk[35]; ?>" size="17" /></td>
            </tr>
            <tr>
              <td height="27"><strong>F4-1</strong></td>
              <td><input name="fk31" type="text" value="<?php echo $fk[31]; ?>" size="17" /></td>
              <td><strong>F4-6</strong></td>
              <td><input name="fk36" type="text" value="<?php echo $fk[36]; ?>" size="17" /></td>
            </tr>
            <tr>
              <td height="27"><strong>F4-2</strong></td>
              <td><input name="fk32" type="text" value="<?php echo $fk[32]; ?>" size="17" /></td>
              <td><strong>F4-7</strong></td>
              <td><input name="fk37" type="text" value="<?php echo $fk[37]; ?>" size="17" /></td>
            </tr>
            <tr>
              <td height="27"><strong>F4-3</strong></td>
              <td><input name="fk33" type="text" value="<?php echo $fk[33]; ?>" size="17" /></td>
              <td><strong>F4-8</strong></td>
              <td><input name="fk38" type="text" value="<?php echo $fk[38]; ?>" size="17" /></td>
            </tr>
            <tr>
              <td height="27"><strong>F4-4</strong></td>
              <td><input name="fk34" type="text" value="<?php echo $fk[34]; ?>" size="17" /></td>
              <td><strong>F4-9</strong></td>
              <td><input name="fk39" type="text" value="<?php echo $fk[39]; ?>" size="17" /></td>
            </tr>
            <tr>
              <td height="5" colspan="4" valign="middle"></td>
            </tr>
          </table></td>
        </tr>
      </table></td></tr></table>
<div style="clear:both; height:10px;"></div>
    <div style="border:1px solid #CCC; width:771px; overflow:hidden">
      <table width="771" border="0" cellspacing="2" cellpadding="2">
        <tr>
          <td height="30" class="title_in_box2">Control Form</td>
        </tr>
        <tr>
          <th height="5" class="asADS" scope="row"></th>
        </tr>
        <tr>
          <td class="asADS">
            <input type="submit" name="save" class="button_add" value="Save">
            <input type="submit" name="reload" class="button_other" value="Reload">
            <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
          <span style="color:#F00000;font-weight:bold"><br /><br />
              &nbsp;&nbsp;&nbsp;* = Required</span>
          </td>
        </tr>
        <tr>
          <th height="5" class="asADS" scope="row"></th>
        </tr>
      </table>
    </div>
</form>
</body>
</html>
