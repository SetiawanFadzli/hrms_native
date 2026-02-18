<script language="javascript" type="text/javascript" src="../js/event_keypress.js"></script>
<?php	
	$countquest=(!empty($_POST["countquest"]))?intval($_POST["countquest"]):$countquest;
	$idkpi=$_GET["idkpi"];
	$kpiindicator=array("");
	$kpimainarea=array("");
	$kpiweight=array("");
	$kpitarget=array("");
	$kpiunit=array("");
	$kpiadequacy=array("");
	
	if (strtolower($_GET['action'])=="edit" && empty($_GET['processquest']) && strtolower($_GET['actionprocess'])!="back"){
		$i=0;
		$ttl_kpisubweight=0;
		$dt1Ym = substr($dt1,0,7);
		$dt2Ym = substr($dt2,0,7);
		$query="select * from `hr_aprsl`.`tbaprkpia` where `idkpi`='$idkpi' AND substring(`datefr`,1,7)='$dt1Ym' AND substring(`datetl`,1,7)='$dt2Ym' order by `numberquest` asc";
		$mysql=sql_query($query);
		while($r=sql_fetch_array($mysql)){
			$i++;
			$kpiindicator[$i]=$r["kpiindicator"];
			$kpimainarea[$i]=$r["kpimainarea"];
			$kpiweight[$i]=$r["kpiweight"];
			$ttl_kpisubweight+=$kpiweight[$i];
			$kpitarget[$i]=$r["kpitarget"];
			$kpiunit[$i]=$r["kpiunit"];
			$kpiadequacy[$i]=$r["kpiadequacy"];

		}
	}else if (strtolower($_GET['actionprocess'])=="back" && empty($_GET['processquest'])){

	}else{
		for($i=1;$i<=$countquest;$i++){
			$kpiindicator[$i]=$_POST["kpiindicator".$i];
			$kpimainarea[$i]=$_POST["kpimainarea".$i];
			$kpiweight[$i]=$_POST["kpiweight".$i];
			$kpitarget[$i]=$_POST["kpitarget".$i];
			$kpiunit[$i]=$_POST["kpiunit".$i];
			$kpiadequacy[$i]=$_POST["kpiadequacy".$i];
		}
	}	
?>
<?php
			if($countquest>0){
		?>
<table width="987" border="0" cellpadding="2" cellspacing="2" style="border:1px solid #CCC">
  <tr>
    <td width="997" height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong><span id="result_box" lang="en" xml:lang="en">KPI Information</span></strong></td>
  </tr>
  <tr>
    <td height="5"></td>
  </tr>
  <tr>
    <td height="27" scope="row" style="padding:0"><table width="983" border="1" cellpadding="0" cellspacing="0">
      <tr>
        <td width="34" height="25" align="center" valign="top" bgcolor="#FFFFCC"><strong>No.</strong></td>
        <td width="180" align="center" valign="top" bgcolor="#FFFFCC"><strong>Main Work Area</strong></td>
        <td width="390" align="center" valign="top" bgcolor="#FFFFCC"><strong>Key Performance Indicator</strong></td>
        <td width="84" align="center" valign="top" bgcolor="#FFFFCC"><strong>KPI Weight</strong></td>
        <td width="95" align="center" valign="top" bgcolor="#FFFFCC"><strong>Target</strong></td>
        <td width="76" align="center" valign="top" bgcolor="#FFFFCC"><strong>Unit</strong></td>
        <td width="108" align="center" valign="top" bgcolor="#FFFFCC"><strong>Threshold</strong></td>
        </tr>
    <?php
		for ($i=1;$i<=$countquest;$i++){
	?>
      <tr>
        <td height="25" align="center" valign="top"><strong><?php echo $i.".";?></strong></td>
        <td width="180" align="left" valign="top"><strong>
          <input name="kpimainarea<?php echo $i;?>" type="text" id="kpimainarea<?php echo $i;?>" style="background:#FFF" value="<?php echo $kpimainarea[$i];?>" size="35"/>
        </strong></td>
        <td valign="top"><textarea name="kpiindicator<?php echo $i;?>" id="kpiindicator<?php echo $i;?>" cols="55" rows="1" onkeypress="return NotCharSpecial(event)"><?php echo $kpiindicator[$i];?></textarea></td>
        <td valign="top"><strong>
          <input name="kpiweight<?php echo $i;?>" type="text" id="kpiweight<?php echo $i;?>" style="background:#FFF" onkeypress="return NumberOnly(event)"  onKeyDown="KPI_autoSUM();" onKeyUp="KPI_autoSUM();" value="<?php echo $kpiweight[$i];?>" size="3" maxlength="3"/>
        </strong>%</td>
        <td valign="top"><strong>
          <input name="kpitarget<?php echo $i;?>" type="text" id="kpitarget<?php echo $i;?>" style="background:#FFF" value="<?php echo $kpitarget[$i];?>" size="4" onkeypress="return NumberOnly(event)"/>
        </strong></td>
        <td valign="top"><strong>

			<select name="kpiunit<?php echo $i;?>" id="kpiunit<?php echo $i;?>">
            <option value="" selected></option>
            <?php 

			$arrPos=array(1=>"%","Kg", "Hour", "Day", "Million", "Hundred", "Thousand", "Person", "Number", "Rupiah", "USD", "Month", "Week", "M");

			for($j=1;$j<=count($arrPos);$j++){ 
				$pos=$arrPos[$j];
				$ya=(strtolower($pos) == strtolower($kpiunit[$i]))?"selected":"";
				echo "<option value=\"$pos\" $ya> $pos</option>";
			} 

			?>
            </select>

        </strong></td>
        <td valign="top"><strong>
          <input name="kpiadequacy<?php echo $i;?>" type="text" id="kpiadequacy<?php echo $i;?>" style="background:#FFF" value="<?php echo $kpiadequacy[$i];?>" size="4" onkeypress="return NumberOnly(event)"/>
        </strong></td>
        </tr>
      <?php
		}
	  ?>
      <tr>
        <td height="25" colspan="3" align="center" valign="top" bgcolor="#F3F3F3">&nbsp;</td>
        <td valign="top" bgcolor="#F3F3F3"><span style="border:1px solid #CCCCCC; border-top:0;">
          <input name="ttl_kpisubweight" type="text" id="ttl_kpisubweight"  onkeypress="return NumberOnly(event)" value="<?php echo $ttl_kpisubweight;?>" size="3" maxlength="3" readonly="readonly" />
        </span>%</td>
        <td colspan="2" valign="top" bgcolor="#F3F3F3">&nbsp;</td>
        <td valign="top" bgcolor="#F3F3F3"><span style="width:100%; text-align:right; height:25px; padding-top:10px;">
          <input type="hidden" name="row1" id="row1" value="<?php echo $countquest;?>" />
        </span></td>
      </tr>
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
            <input type="button" name="btnback" id="btnback" value="Back" class="button_other" onclick="window.location='settings.php?menu=tbaprkpieditstep1a.php&idkpi=<?php echo $idkpi;?>&amp;action=back'" />
            <?php
			}else{
		 ?>
            <input type="button" name="btnback" id="btnback" value="Back" class="button_other" onclick="window.location='settings.php?menu=tbaprkpistep1a.php&action=back'" />
            <?php
			}
		 ?>
            <input type="submit" name="btncancel" id="btncancel" class="button_delete" value="Cancel" />
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span style="color:#F00">* Required &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></td>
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
