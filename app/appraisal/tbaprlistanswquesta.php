<?php
	if (!empty($_GET["empid"])){
		include "function_file/function_getsys.php";
		getSystem();
		
		$n=0;
		$empid=$_GET['empid'];
		
		$query="select * from `tbaprquesanswa` where `empid` = '$empid'";
		$mysql=@mysql_query($query);
		$rcount=@mysql_num_rows($mysql);
		if($rcount > 0){
?>
<form name="frmAprslQuest" method="post">
<table border="1" cellspacing="2" cellpadding="2">
  <tr bgcolor="#F9F9F9">
    <td width="95" height="25"><strong>ID Quest</strong></td>
    <td width="180"><strong>Assessment</strong></td>
    <td width="100"><strong>Date Answer</strong></td>
    <td width="50"><strong>Setting</strong></td>
    </tr>
<?php	
			while($r=@mysql_fetch_array($mysql)){
				$n++;
				
				$y=substr($r['dateanswer'], 0, 4);
				$m=substr($r['dateanswer'], 5, 2);
				$d=substr($r['dateanswer'], 8, 2);
				$dt1=date("d F y", mktime(0, 0, 0, $m, $d, $y));
				
				$link="report/rptapranswquestarpt.php?idquest=".$r['idquest'];
?>
  <tr id="list<?php echo $n;?>" onmouseover="changeBG('list<?php echo $n;?>', 1)" onmouseout="changeBG('list<?php echo $n;?>', 0)" onclick="gotoLink('<?php echo $link;?>')">
    <td height="28" style="padding:0"><input name="idquest" type="text" id="idquest" size="18" readonly="readonly" value="<?php echo $r['idquest'];?>" style="background:#FFF; border:none; width:100%; font-size:9px; cursor:pointer;"></td>
    <td style="padding:0"><input name="assessment" type="text" id="assessment" style="background:#FFF; border:none; width:100%; font-size:9px; cursor:pointer;" size="35" readonly="readonly" value="<?php echo $r['assessment'];?>"></td>
    <td style="padding:0"><input name="dtans" type="text" id="dtans" style="background:#FFF; border:none; width:100%; font-size:9px; cursor:pointer;" size="20" readonly="readonly" value="<?php echo $dt1;?>"></td>
    <td align="center" style="padding:0"><a href="javascript:void();"><img src="image/print.gif" width="18" height="18" alt="Print Questionnaire" title="Print Questionnaire"></a></td>
    </tr>
<?php
			}
?>
</table>
</form>
<?php
		}
		
		if ($n < 1){
			echo "<strong>No found list for this employee...</strong>";	
		}
	}
?>