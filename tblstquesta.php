<?php
	include "common/function/function.php";
	include "function_file/function_getsys.php";
	getSystem();
	
	$assessment=(empty($_POST["assessment2"]))?"*":$_POST["assessment2"];
	$assessment2=(empty($_POST["assessment"]))?"*":$_POST["assessment"];
	$callphp=(empty($_GET["callphp"]))?$_POST["callphp"]:$_GET["callphp"];
	$empid=(empty($_GET["empid"]))?$_POST["empid"]:$_GET["empid"];
	$idquest=$_GET["idquest"];
	
	$params=explode("__", $callphp);
	$param="";
	for($i=0; $i < count($params); $i++){
		if($i > 0){
			$param.="&" . $params[$i];	
		}
	}
	
	if(!empty($idquest)){
		echo "
<script language='javascript'>
window.location='".$params[0]."?action=selectquest{$param}&idquest=$idquest&assessment=$assessment2';
</script>
		";
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Questionnaire List</title>
<link href="common/style/style.css" media="screen" rel="stylesheet" type="text/css" />
<script language="javascript" type="text/javascript">	
	function gotoLocation(varLink){
		frmAprsl.action=varLink;	
		frmAprsl.submit();
	}
	
	function changeBG(varID, varEvent){
		var IDBG=document.getElementById(varID);
		
		if (parseInt(varEvent)==1){
			IDBG.style.background="#F5F5F5";
		}else{
			IDBG.style.background="#FFFFFF";
		}
	}
</script>
</head>

<body>
<p><span class="organization"><strong>Questionnaire List</strong></span></p>
<form name="frmAprsl" method="post" action="tblstquesta.php">
<table width="850" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td width="85"><strong>Assessment</strong></td>
    <td width="825"><strong>
      <select class="textbox" name="assessment2">
      <option value="*"> *</option>
        <?php
	  	$processes=array(1 => "Immediate Supervisor","My Self","Sub Ordinates");
		for ($i=1;$i<=3;$i++){
			$ya=($assessment==$processes[$i])?"selected":"";
	  ?>
        <option value="<?php echo $processes[$i];?>" <?php echo $ya;?>> <?php echo $processes[$i];?></option>
        <?php
		}
	  ?>
      </select class="textbox">
    </strong></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td height="40" style="line-height:35px;">
      <input type="submit" name="process" id="process" value="   process   ">
    </td>
  </tr>
  <tr>
    <td height="10"></td>
    <td></td>
  </tr>
  <tr>
    <td colspan="2"><table width="100%" border="1" cellspacing="2" cellpadding="2">
      <tr bgcolor="#F3F3F3">
        <td width="93" height="25" align="center"><strong>ID Quest</strong></td>
        <td width="181" align="center"><strong>Department</strong></td>
        <td width="186" align="center"><strong>Title</strong></td>
        <td width="98" align="center"><strong>Assessment</strong></td>
        <td width="132" align="center"><strong>Valid Date</strong></td>
        <td width="84" align="center"><strong>Count Quest</strong></td>
        </tr>
      <?php
	  	if($assessment!="*"){
			$andwhere=" and `hr_aprsl`.`tbaprquesta`.`assessment` = '$assessment'";	
		}else{
			$andwhere="";
		}
		
		$n=0;
		
		$query="select distinct(`hr_aprsl`.`tbaprquesta`.`idquest`) from `hr_aprsl`.`tbaprquesta` inner join `hr_aprsl`.`tbaprquestlistempa` on ";
		$query.="`hr_aprsl`.`tbaprquesta`.`idquest` = `hr_aprsl`.`tbaprquestlistempa`.`idquest` where ";
		$query.="`hr_aprsl`.`tbaprquestlistempa`.`empid` = '$empid' and `hr_aprsl`.`tbaprquesta`.`datefr` <= '$now' and ";
		$query.="`hr_aprsl`.`tbaprquesta`.`datetl` >= '$now'".$andwhere;
		$mysql=@mysql_query($query);
		while($r=@mysql_fetch_array($mysql)){
			$query="select *, COUNT(*) as ttl from `hr_aprsl`.`tbaprquesta` where `idquest`='$r[idquest]' LIMIT 1";
			$exe=@mysql_query($query);
			$row=@mysql_fetch_array($exe);
			
			$n++;
			
			$link="tblstquesta.php?idquest=".$r['idquest'];
  	  ?>
      <tr id='list<?php echo $n;?>' onClick="gotoLocation('<?php echo $link;?>');" onMouseOver="changeBG('list<?php echo $n;?>', 1); this.style.cursor='pointer'; this.style.cursor='pointer'" onMouseOut="changeBG('list<?php echo $n;?>', 0);">
        <td height="27" style="padding:0"><input name="idquest" type="text" id="idquest" size="20" readonly="readonly" value="<?php echo $r['idquest'];?>" style="background:#FFF; border:none; width: 100%; font-size:9px;" onMouseOver="this.style.cursor='pointer'"></td>
        <td style="padding:0"><input name="deptid" type="text" id="deptid" size="20" readonly="readonly" value="<?php echo $row['deptid'];?>" style="background:#FFF; border:none; width: 100%; font-size:9px;" onMouseOver="this.style.cursor='pointer'"></td>
        <td style="padding:0"><input name="titleid" type="text" id="titleid" size="20" readonly="readonly" value="<?php echo $row['titleid'];?>" style="background:#FFF; border:none; width: 100%; font-size:9px;" onMouseOver="this.style.cursor='pointer'"></td>
        <td style="padding:0"><input name="assessment" type="text" id="assessment" size="20" readonly="readonly" value="<?php echo $row['assessment'];?>" style="background:#FFF; border:none; width: 100%; font-size:9px;" onMouseOver="this.style.cursor='pointer'"></td>
        <td style="padding:0"><input name="validdate" type="text" id="validdate" size="25" readonly="readonly" value="<?php echo $row['datefr']." &nbsp;To&nbsp; ".$row['datetl'];?>" style="background:#FFF; border:none; width: 100%; font-size:9px;" onMouseOver="this.style.cursor='pointer'"></td>
        <td style="padding:0"><input name="countquest" type="text" id="countquest" size="15" readonly="readonly" style="text-align:center; background:#FFF; border:none; width: 100%; font-size:9px;" value="<?php echo $row['ttl'];?>" onMouseOver="this.style.cursor='pointer'"></td>
        </tr>
      <?php
	}
  ?>
    </table></td>
    </tr>
  <tr>
    <td>&nbsp;</td>
    <td><input type="hidden" name="callphp" id="callphp" value="<?php echo $callphp;?>">
      <input type="hidden" name="empid" id="empid" value="<?php echo $empid;?>"></td>
  </tr>
</table>
</form>
</body>
</html>