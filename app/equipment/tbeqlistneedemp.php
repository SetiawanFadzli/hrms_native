<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	getSystem();
	
	$valuemenu="tbeqlistneedemp.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Training Evaluation";
	$num = $_POST['num'];
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}

	if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:tbeqlistneedemp.php");
	}
	
	if(intval($_GET["page"])>0){
		$page=intval($_GET["page"]);
		setMyCookies("pagecookies", $page);
	}else{
		$page=(intval(getMyCookies("pagecookies")) == 0)?1:getMyCookies("pagecookies");
	}
	
	if(!empty($_GET["order"])){
		$order=strtolower($_GET["order"]);
		if(strtolower(getMyCookies("order")) == strtolower($_GET["order"])){
			$sort=(strtolower(getMyCookies("sort"))=="asc")?"desc":"asc";
		}else{
			$sort="asc";
		}		
		setMyCookies("order", $order);
		setMyCookies("sort", $sort);
	}else{
		$order=getMyCookies("order");
		$sort=getMyCookies("sort");
	}
		
	if($_GET["action"]=="add"){	
		clearCOOKIES();
		
		echo "<script language='javascript'>window.location='tbeqneedemp.php';</script>";
	}else if($_GET["action"]=="edit"){
		setMyCookies("nomor", $_GET["nomor"]);
		setMyCookies("empid", $_GET["empid"]);
		setMyCookies("nama", $_GET["nama"]);
		setMyCookies("custodyid", $_GET["custodyid"]);
		setMyCookies("asset", $_GET["asset"]);
		setMyCookies("date", $_GET["date"]);
		setMyCookies("datereturn", $_GET["datereturn"]);
		setMyCookies("in", $_GET["in"]);
		setMyCookies("out", $_GET["out"]);
		setMyCookies("return", $_GET["return"]);
		
		echo "<script language='javascript'>window.location='tbeqneedemp.php';</script>";
	}else if($_GET["action"]=="delete"){
		clearCOOKIES();
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0;$no=0;
			for($i=1;$i<=$num;$i++){
				$id=$_POST["no".$i];
				if($_POST["chk".$i] == "on"){					
					$hasil=sql_query("delete from `tbeqneedemp` where `no`='$id'");
					if ($hasil){ 
						$yes++;						
						Log_User("Delete", $hal, $id);	
					}else{
						$no++;
					}
				}
			}
			
			$page=1;
			$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $no records fail..";
		}else{
			$msg="You don't have access to delete data..";	
		}		
	}else if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("tfindcookies", $_POST["tfind"]);
	}else{
		$tfind=getMyCookies("tfindcookies");
	}
	
	function clearCOOKIES(){
		clearMyCookies("evalaidtra");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Table -> Training </title>
<?php echo $grabber; ?>
<script language="javascript">
function changeBG(varID, eventMouse){
	if (eventMouse == 1){
		window.document.getElementById(varID).style.background="#F5F5F5";
	}else{
		window.document.getElementById(varID).style.background="#FFFFFF";	
	}
}

function clickIMG(linkdirect){
	window.location=linkdirect;
}

function checkall(){
	j=parseInt(document.getElementById("num").value);
	
	for (i=1;i<=j;i++){
		document.getElementById("chk"+i).checked = true;
	}
}

function uncheckall(){
	j=parseInt(document.getElementById("num").value);
	
	for (i=1;i<=j;i++){
		document.getElementById("chk"+i).checked = false;
	}
}

function cekSelected(){
	h=0;
	i=0;
	j=parseInt(document.getElementById("num").value);
	
	for (i=1;i<=j;i++){
		if(document.getElementById("chk"+i).checked == true){
			h=1;
			break;
		}
	}
	
	if(h==0){
		alert ("No Records selected for delete..");
	}else{
		if(confirm("Are your sure for delete selected records..?!")){
			document.forms["frmTRA"].action='tbeqlistneedemp.php?action=delete'; 
			document.forms["frmTRA"].submit();
		}
	}
}
</script>
</head>

<body>
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Needed By Employee</span><?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>

</p><form name="frmTRA" method="post" action="tbeqlistneedemp.php?page=1">
<table width="900" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td align="right" style="padding:0"><strong>Find</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input name="tfind" type="text" value="<?php echo $tfind;?>"><input name="go" type="submit" value="  GO  "></td>
    </tr>
</table>
<div class="quest">
<?php if ($arrmenuwrt[$fndmenu]=="c"){?><a href="javascript:void();" onClick="clickIMG('tbeqlistneedemp.php?action=add');"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Training Type" title="Add Training Type">&nbsp;&nbsp;ADD NEED EMPLOYEE</a><?php }?><br /><br />
<table width="1070" border="1" cellpadding="2" cellspacing="2">
  <tr bgcolor="#F9F9F9">
    <td height="25" align="center" style="font-size:9px" colspan="2"><strong>Setting</strong></td>
    <td width="136" height="25" align="center" style="font-size:9px"><div onClick="window.location='tbeqlistneedemp.php?order=no'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>NO.</strong>
	<?php 
		if($order=="no") {
			$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?></div>
	</td>
    <td width="136" align="center" style="font-size:9px"><div onClick="window.location='tbeqlistneedemp.php?order=name'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Employee Name</strong>
	<?php 
		if($order=="name") {
			$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?></div></td>
    <td width="231" align="center" style="font-size:9px"><div onClick="window.location='tbeqlistneedemp.php?order=custody'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Custody Name</strong>
      <?php 
		if($order=="custody") {
			$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?></div></td>
    <td width="296" align="center" style="font-size:9px"><div onClick="window.location='tbeqlistneedemp.php?order=assets'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Company Assets</strong>
      <?php 
		if($order=="assets") {
			$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?></div></td>
    <td width="136" align="center" style="font-size:9px"><div onClick="window.location='tbeqlistneedemp.php?order=date'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Date</strong>
      <?php 
		if($order=="date") {
			$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?></div></td>

    </tr>
  <?php
  	$Rlimit=15;
	
	$position=($page * $Rlimit)-$Rlimit+1;
	
  	$n=0;
	
	// Pendifinisian variable pencarian	
	$FROM="`tbeqneedemp`";	
	$WHERE="`tbeqneedemp`.`empid` like '%$tfind%' or `tbempinfa`.`firstname` like '%$tfind%' or `tbempinfa`.`midname` like 
	'%$tfind%' or `tbempinfa`.`lastname` like '%$tfind%'";
	
	if($order=="id") $ORDER="`tbeqneedemp`.`no`";
	if($order=="name") $ORDER="`tbempinfa`.`firstname`";
	if($order=="custody") $ORDER="`tbeqneedemp`.`custodyid`";
	if($order=="assets") $ORDER="`tbeqneedemp`.`needemp`";
	if($order=="date") $ORDER="`tbeqneedemp`.`date`";
	if(!empty($ORDER)){ 
		$ORDER=" ORDER BY ".$ORDER." ".$sort;
	}else{
		$ORDER=" ORDER BY `tbeqneedemp`.`no` ASC";
	}
	// akhir pendifinisian
	
  	$query="select * from ".$FROM." INNER JOIN `tbempinfa` on `tbempinfa`.`empid` = `tbeqneedemp`.`empid` where ".$WHERE.$ORDER."";
	//echo $query;exit;
	
	$mysql=sql_query($query)or die(mysql_error());
	while($r=sql_fetch_array($mysql)){
		$inccolor+=1; 
		$name=$r['firstname'];
		$name.=(!empty($r['midname']))?" ".$r['midname']:"";
		$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
		

	  	if (($inccolor>=$position) && ($inccolor<($position+$Rlimit)))
	  	{			
			$n++;
  ?>
  <tr onMouseOver="changeBG('bg<?php echo $n;?>', '1')" onMouseOut="changeBG('bg<?php echo $n;?>', '0')" id="bg<?php echo $n;?>">
  <td width="37" height="30" align="center" style="padding:0"><input type="checkbox" name="chk<?php echo $n;?>" id="chk<?php echo $n;?>"></td>
  <td width="38" height="30" align="center" style="padding:0">
  <?php if ($arrmenuupd[$fndmenu]=="c"){?><a href="javascript:void();" class="linkquest" onClick="clickIMG('tbeqlistneedemp.php?action=edit&nomor=<?php echo $r['no'];?>&empid=<?php echo $r['empid'];?>&nama=<?php echo $name;?>&custodyid=<?php echo $r['custodyid'];?>&asset=<?php echo $r['needemp'];?>&date=<?php echo $r['date'];?>&return=<?php echo $r['return'];?>&datereturn=<?php echo $r['datereturn'];?>&out=<?php echo $r['out'];?>&in=<?php echo $r['in'];?>');"><img src="image/edit.gif" width="18" height="18" align="center" alt="Edit Training" title="Edit Training"></a></td><?php }?>
    <td height="30"><input name="no<?php echo $n;?>" type="text" id="no<?php echo $n;?>" readonly value="<?php echo $r['no'];?>" style="background:#FFF; font-size:11px; width:100%; border:0;"></td>
    <td><input name="name" type="text" id="name" readonly value="<?php echo $name;?>" style="background:#FFF; font-size:11px; width:100%; border:0;"></td>
    <td><input name="descr" type="text" id="descr" readonly value="<?php echo $r['custodyid'];?>" style="background:#FFF; font-size:11px; width:100%; border:0;"></td>
    <td><input name="descr" type="text" id="descr" readonly value="<?php echo $r['needemp'];?>" style="background:#FFF; font-size:11px; width:100%; border:0;"></td>
    <td><input name="descr" type="text" id="descr" readonly value="<?php echo $r['date'];?>" style="background:#FFF; font-size:11px; width:100%; border:0;"></td>
    </tr>
  <?php
		}
	}
  ?>
</table><input name="num" id="num" type="hidden" value="<?php echo $n;?>">
<br />
<?php if ($arrmenudel[$fndmenu]=="c"){?><a href="javascript:void();" onClick="cekSelected();"><img src="image/delete.gif" width="20" height="20" align="left" alt="Delete Provider" title="Delete Provider">&nbsp;&nbsp;DELETE NEED EMPLOYEE</a>
<?php }?>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<a href="javascript:void();" onClick="checkall();">Check All</a>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<a href="javascript:void();" onClick="uncheckall();">UnCheck All</a>
</div>
<?php	
	$Rcount=sql_num_rows($mysql);
	$Rpages=ceil($Rcount/$Rlimit);	
	$PagingPage=new PagingPage107(intval($Rcount), intval($Rpages), intval($page));
	$PagingPage->PrintLinkPage();
?><br />
</form>
</body>
</html>