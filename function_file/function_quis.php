<script language="javascript" type="text/javascript" src="../js/event_keypress.js"></script>
<?php
	$countquest=(!empty($_POST["countquest"]))?intval($_POST["countquest"]):$countquest;
	$idquis=$_GET["idquis"];
	$no=array("");
	$a=array("");
	$b=array("");
	$c=array("");
	$d=array("");
	$e=array("");
	$f=array("");
	$g=array("");
	$weighta=array("");
	$weightb=array("");
	$weightc=array("");
	$weightd=array("");	
	$weighte=array("");
	$weightf=array("");
	$weightg=array("");
	
	if (strtolower($_GET['action'])=="edit" && empty($_GET['processquest']) && strtolower($_GET['actionprocess'])!="back"){
		$i=0;
		$dt1Ym = substr($dt1,0,7);
		$dt2Ym = substr($dt2,0,7);
		$query="select * from `tbaprquisa` where `idquis`='$idquis' AND substring(`datefr`,1,7)='$dt1Ym' AND substring(`datetl`,1,7)='$dt2Ym' order by `numberquest` asc";
		// echo "Query=>". $query;
		$mysql=sql_query($query);
		while($r=sql_fetch_array($mysql)){
			$i++;
			$no[$i]=$r["askdesc"];
			$a[$i]=$r["choicea"];
			$b[$i]=$r["choiceb"];
			$c[$i]=$r["choicec"];
			$d[$i]=$r["choiced"];
			$e[$i]=$r["choicee"];
			$f[$i]=$r["choicef"];
			$g[$i]=$r["choiceg"];
					
			$weighta[$i]=intval($r["weighta"]);
			$weightb[$i]=intval($r["weightb"]);
			$weightc[$i]=intval($r["weightc"]);
			$weightd[$i]=intval($r["weightd"]);
			$weighte[$i]=intval($r["weighte"]);
			$weightf[$i]=intval($r["weightf"]);
			$weightg[$i]=intval($r["weightg"]);
				
			$weighta[$i]=($weighta[$i]>=10)?10:$weighta[$i];
			$weightb[$i]=($weightb[$i]>9)?9:$weightb[$i];
			$weightc[$i]=($weightc[$i]>8)?8:$weightc[$i];
			$weightd[$i]=($weightd[$i]>7)?7:$weightd[$i];
			$weighte[$i]=($weighte[$i]>6)?6:$weighte[$i];
			$weightf[$i]=($weightf[$i]>=5)?5:$weightf[$i];
			$weightg[$i]=($weightg[$i]<5)?5:$weightg[$i];
		}
	}else if (strtolower($_GET['actionprocess'])=="back" && empty($_GET['processquest'])){
		for($i=1;$i<=$countquest;$i++){
			$no[$i]=$noarr[$i - 1];
			$a[$i]=$aarr[$i - 1];
			$b[$i]=$barr[$i - 1];
			$c[$i]=$carr[$i - 1];
			$d[$i]=$darr[$i - 1];
			$e[$i]=$earr[$i - 1];
			$f[$i]=$earr[$i - 1];
			$g[$i]=$earr[$i - 1];
			
			$weighta[$i]=intval($weightaarr[$i - 1]);
			$weightb[$i]=intval($weightbarr[$i - 1]);
			$weightc[$i]=intval($weightcarr[$i - 1]);
			$weightd[$i]=intval($weightdarr[$i - 1]);
			$weighte[$i]=intval($weightearr[$i - 1]);
			$weightf[$i]=intval($weightfarr[$i - 1]);
			$weightg[$i]=intval($weightgarr[$i - 1]);
			
			$weighta[$i]=($weighta[$i]>=10)?10:$weighta[$i];
			$weightb[$i]=($weightb[$i]>9)?9:$weightb[$i];
			$weightc[$i]=($weightc[$i]>8)?8:$weightc[$i];
			$weightd[$i]=($weightd[$i]>7)?7:$weightd[$i];
			$weighte[$i]=($weighte[$i]>6)?6:$weighte[$i];
			$weightf[$i]=($weightf[$i]>=5)?5:$weightf[$i];
			$weightg[$i]=($weightg[$i]<5)?5:$weightg[$i];
		}
	}else{
		for($i=1;$i<=$countquest;$i++){
			$no[$i]=$_POST["no".$i];
			$a[$i]=$_POST["a".$i];
			$b[$i]=$_POST["b".$i];
			$c[$i]=$_POST["c".$i];
			$d[$i]=$_POST["d".$i];
			$e[$i]=$_POST["e".$i];
			$f[$i]=$_POST["f".$i];
			$g[$i]=$_POST["g".$i];
					
			$weighta[$i]=intval($_POST["weighta".$i]);
			$weightb[$i]=intval($_POST["weightb".$i]);
			$weightc[$i]=intval($_POST["weightc".$i]);
			$weightd[$i]=intval($_POST["weightd".$i]);
			$weighte[$i]=intval($_POST["weighte".$i]);
			$weightf[$i]=intval($_POST["weightf".$i]);
			$weightg[$i]=intval($_POST["weightg".$i]);
				
			$weighta[$i]=($weighta[$i]>=10)?10:$weighta[$i];
			$weightb[$i]=($weightb[$i]>9)?9:$weightb[$i];
			$weightc[$i]=($weightc[$i]>8)?8:$weightc[$i];
			$weightd[$i]=($weightd[$i]>7)?7:$weightd[$i];
			$weighte[$i]=($weighte[$i]>6)?6:$weighte[$i];
			$weightf[$i]=($weightf[$i]>=5)?5:$weightf[$i];
			$weightg[$i]=($weightg[$i]<5)?5:$weightg[$i];
		}
	}	
?>
<?php
			if($countquest>0){
		?>
<table border="0" cellpadding="2" cellspacing="2" style="border:1px solid #CCC">
  <tr>
    <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong><span id="result_box" lang="en" xml:lang="en">Questionnaire Information</span></strong></td>
  </tr>
  <tr>
    <td height="5"></td>
  </tr>
  <tr>
    <td height="27" scope="row" style="padding:0"><table width="575" border="0" cellpadding="0" cellspacing="0">
    <?php
		for ($i=1;$i<=$countquest;$i++){
	?>
      <tr>
        <td width="45" height="25" valign="top"><strong>No. <?php echo $i;?></strong></td>
        <td colspan="2" valign="top">
          <textarea name="no<?php echo $i;?>" id="no<?php echo $i;?>" cols="155" rows="5" onkeypress="return NotCharSpecial(event)"><?php echo $no[$i];?></textarea>
&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#F00; vertical-align:top;">*</span></td>
        </tr>
      <tr>
        <td width="45" height="25">
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>a.</strong>
        </td>
        <td width="366"><input name="a<?php echo $i;?>" type="text" id="a<?php echo $i;?>" size="45" value="<?php echo $a[$i];?>" onkeypress="return NotCharSpecial(event)" />
          &nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#F00">*</span></td>
        <td width="164"><strong>Weight</strong> &nbsp;&nbsp;=
          <input name="weighta<?php echo $i;?>" type="text" id="weighta<?php echo $i;?>" size="5" maxlength="1" value="<?php ($weighta[$i]==0?print '10':print $weighta[$i]);?>" onkeypress="return NumberOnly(event)" />
          &nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#F00">**</span></td>
      </tr>
      <tr>
        <td height="25">
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>b.</strong>
        </td>
        <td><input name="b<?php echo $i;?>" type="text" id="b<?php echo $i;?>" size="45" value="<?php echo $b[$i];?>" onkeypress="return NotCharSpecial(event)" />
          &nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#F00">*</span></td>
        <td><strong>Weight</strong> &nbsp; =
<input name="weightb<?php echo $i;?>" type="text" id="weightb<?php echo $i;?>" size="5" maxlength="1" value="<?php ($weightb[$i]==0?print '9':print $weightb[$i]);?>" onkeypress="return NumberOnly(event)" />
          &nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#F00">**</span></td>
      </tr>
      <tr>
        <td height="25">
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>c.</strong>
        </td>
        <td><input name="c<?php echo $i;?>" type="text" id="c<?php echo $i;?>" size="45" value="<?php echo $c[$i];?>" onkeypress="return NotCharSpecial(event)" />
          &nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#F00">*</span></td>
        <td><strong>Weight</strong> &nbsp;&nbsp;= 
          <input name="weightc<?php echo $i;?>" type="text" id="weightc<?php echo $i;?>" size="5" maxlength="1" value="<?php ($weightc[$i]==0?print '8':print  $weightc[$i]);?>" onkeypress="return NumberOnly(event)" />
          &nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#F00">**</span></td>
      </tr>
      <tr>
        <td height="25">
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>d.</strong>
        </td>
        <td><input name="d<?php echo $i;?>" type="text" id="d<?php echo $i;?>" size="45" value="<?php echo $d[$i];?>" onkeypress="return NotCharSpecial(event)" />
          &nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#F00">*</span></td>
        <td><strong>Weight</strong> &nbsp;&nbsp;=
<input name="weightd<?php echo $i;?>" type="text" id="weightd<?php echo $i;?>" size="5" maxlength="1" value="<?php ($weightd[$i]==0?print '7':print $weightd[$i]);?>" onkeypress="return NumberOnly(event)" />
          &nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#F00">**</span></td>
      </tr>
      <tr>
        <td height="25">
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>e.</strong>
        </td>
        <td><input name="e<?php echo $i;?>" type="text" id="e<?php echo $i;?>" size="45" value="<?php echo $e[$i];?>" onkeypress="return NotCharSpecial(event)" />
          &nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#F00">*</span></td>
        <td><strong>Weight</strong> &nbsp; =
          <input name="weighte<?php echo $i;?>" type="text" id="weighte<?php echo $i;?>" size="5" maxlength="1" value="<?php ($weighte[$i]==0?print '6':print $weighte[$i]);?>" onkeypress="return NumberOnly(event)" />
          &nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#F00">**</span></td>
      </tr>
      <tr>
        <td height="25">
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>f.</strong>
        </td>
        <td><input name="f<?php echo $i;?>" type="text" id="f<?php echo $i;?>" size="45" value="<?php echo $f[$i];?>" onkeypress="return NotCharSpecial(event)" />
          &nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#F00">*</span></td>
        <td><strong>Weight</strong> &nbsp; =
          <input name="weightf<?php echo $i;?>" type="text" id="weightf<?php echo $i;?>" size="5" maxlength="1" value="<?php ($weightf[$i]==0?print '5':print $weightf[$i]);?>" onkeypress="return NumberOnly(event)" />
          &nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#F00">**</span></td>
      </tr>
      
      <tr>
        <td height="25">
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>g.</strong>
        </td>
        <td><input name="g<?php echo $i;?>" type="text" id="g<?php echo $i;?>" size="45" value="<?php echo $g[$i];?>" onkeypress="return NotCharSpecial(event)" />
          &nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#F00">*</span></td>
        <td><strong>Weight</strong> &nbsp;&nbsp;&lt;
          <input name="weightg<?php echo $i;?>" type="text" id="weightg<?php echo $i;?>" size="5" maxlength="1" value="<?php ($weightg[$i]==0?print '5':print $weightg[$i]);?>" onkeypress="return NumberOnly(event)" />
          &nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#F00">**</span></td>
      </tr>
      <tr>
        <td height="20" colspan="3" valign="top"></td>
        </tr>
      <?php
				}
			?>
    </table>
      <table width="100%" border="0" cellspacing="2" cellpadding="2">
        <tr>
          <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Control Form</strong></td>
        </tr>
        <tr>
          <td height="40"><input type="submit" name="btnnext" id="btnnext" class="button_add" value="Next" />
            <?php
		  	if ($_GET['action']=="edit"){
		  ?>
            <input type="button" name="btnback" id="btnback" class="button_other" value="Back" onclick="window.location='settings.php?menu=tbaprquiseditstep1a.php&idquis=<?php echo $idquis;?>&amp;action=back'" />
            <?php
			}else{
		 ?>
            <input type="button" name="btnback" id="btnback" class="button_other" value="Back" onclick="window.location='settings.php?menu=tbaprquisstep1a.php&action=back'" />
            <?php
			}
		 ?>
            <input type="submit" name="btncancel" id="btncancel" class="button_delete" value="Cancel" />
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span style="color:#F00">* Required &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;** Required value 1-5</span></td>
        </tr>
    </table></td>
  </tr>
  <tr>
    <td height="5"></td>
  </tr>
</table>
<?php
			}
		?>
