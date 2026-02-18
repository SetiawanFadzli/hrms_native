<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	//require "function_file/function_CekAccess.php";
	getSystem();
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	$valuemenu="tbalistworkordera.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Attendance Work Order Letter";
	
	$fstatus=$_GET['ntf'];
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
     


	/*if ((getMyCookies("pagetitle") != $valuemenu) and ($fstatus=='') ){
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:tbalistworkordera.php");
		exit;
	}*/
	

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
		
		echo"<script language=\"javascript\">window.location='tbaworkordera.php'</script>";
	}else if($_GET["action"]=="edit"){
		$Nomor=$_GET["id"];
		echo"<script language=\"javascript\">window.location='tbaworkordera.php?nomorsurat=$Nomor'</script>";
	}else if($_GET["action"]=="delete"){
		clearCOOKIES();
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0;$no=0;
			
			for($i=1;$i<=intval(@$_POST["num"]);$i++){
				$id=$_POST["noletter".$i];
				
				if($_POST["chk".$i] == "on"){				
					$mysql=sql_query("select * from `tbaworkordera` where `noletter`='$id'");
					$r=sql_fetch_array($mysql);	
					$hasil=sql_query("delete from `tbaworkordera` where `noletter`='$id'");
					if ($hasil){ 
						$yes++;						
						Log_User("Delete", $hal, $id);	
						
						list($year, $month, $day)=explode("-", $r["datet"]);
						update_history_sum_daily($r["empid"], $year, $r["datet"]);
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
		setMyCookies("tfindtas", $_POST["tfind"]);
	}else if ($_GET["action"] == "change"){
		$tfind=$_POST["tfind"];
		$fstatus=$_POST['fostatus'];
	}else if($_GET["action"]=="approved"){
		$JUM=$_POST['num'];
		for($i=1;$i<=$JUM;$i++){
			$id=$_POST["noletter".$i];	
			if($_POST["chk".$i] == "on"){
				$hasil=sql_query("update `tbaworkordera` set `approved`='c',`username`='".getMyCookies("Keico_username")."',`updated`='$now' where `noletter`='$id'");
				
				
				//==buat simpan kedalam tabel inbox by yanuar
				$noreff=$_POST["noletter".$i];	
				$empid=$_POST["empid".$i];
				$startdate=$_POST["tgl".$i];
				$descr=$_POST["descr".$i]; 
				$cekinbox=sql_query("select * from `tbnotiinboxa` where empid='$empid' and `noreff`='$id'");
				$r=sql_fetch_array($cekinbox);
				if (!empty($r)){
					$updateinbox=sql_query("update `tbnotiinboxa` set status = 'accept' where empid='$empid' and `noreff`='$id'");
					//echo 'update';
				}else{
					//echo 'tgl '.$datet."</br>".'lama '.$during."</br>".'username '.$keico_username;
					save_inbox($empid,$startdate,'1',$now,$keico_username,"Work Order",$descr,"0",$now,$keico_username,"accept",$noreff,$name);
				}
				//======================================================================================
									
				if ($hasil){ 
					$yes++;						
					Log_User("Update", $hal, $id);	
				}else{
					$no++;
				}
			}
		}
	}else if($_GET["action"]=="rejected"){
		$JUM=$_POST['num'];
		for($i=1;$i<=$JUM;$i++){
			$id=$_POST["noletter".$i];	
			
			if($_POST["chk".$i] == "on"){
				$hasil=sql_query("update `tbaworkordera` set `approved`='u',`username`='".getMyCookies("Keico_username")."',`updated`='$now' where `noletter`='$id'");			
				
				//==buat simpan kedalam tabel inbox by yanuar
				$noreff=$_POST["noletter".$i];	
				$empid=$_POST["empid".$i];
				$startdate=$_POST["tgl".$i];
				$descr=$_POST["descr".$i]; 
				$cekinbox=sql_query("select * from `tbnotiinboxa` where empid='$empid' and `noreff`='$id'");
				$r=sql_fetch_array($cekinbox);
				if (!empty($r)){
					$updateinbox=sql_query("update `tbnotiinboxa` set status = 'accept' where empid='$empid' and `noreff`='$id'");
					//echo 'update';
				}else{
					//echo 'tgl '.$datet."</br>".'lama '.$during."</br>".'username '.$keico_username;
					save_inbox($empid,$startdate,'1',$now,$keico_username,"Work Order",$descr,"0",$now,$keico_username,"accept",$noreff,$name);
				}
				//======================================================================================
						
				if ($hasil){ 
					$yes++;						
					Log_User("Update", $hal, $id);	
				}else{
					$no++;
				}
			}
		}
	}else if($_GET["action"]=="pending"){
		$JUM=$_POST['num'];
		for($i=1;$i<=$JUM;$i++){
			$id=$_POST["noletter".$i];	
			if($_POST["chk".$i] == "on"){
				$hasil=sql_query("update `tbaworkordera` set `approved`='',`username`='".getMyCookies("Keico_username")."',`updated`='$now' where `noletter`='$id'");					
				if ($hasil){ 
					$yes++;						
					Log_User("Update", $hal, $id);	
				}else{
					$no++;
				}
			}
		}	
	}else{
		$tfind=getMyCookies("tfindtas");
	}
	
	function clearCOOKIES(){
		clearMyCookies("nolettercookies");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
	}
	
	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Attendance -> Work Order Letter</title>
<link type="text/css" media="screen" rel="stylesheet" href="style/style.css" />
<style type="text/css">
img{border:0;}
.quest a:link, .quest a:visited{text-decoration:none; color:#C33; font-weight:600; line-height:18px; font-size:10px;}
.quest a:hover{text-decoration:none; color:#36C; font-weight:600; font-size:10px;}
</style>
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
</script>
<link href="style/table.css" rel="stylesheet" type="text/css">
</head>

<body>
<p class="title_top_content">Work Order  Letter</p>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>

<form name="myFRM" method="post" action="tbalistworkordera.php?action=change&page=1">
<?php if(strtolower($keico_username) != "everyone"){ ?>
<table width="900" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td align="right" style="padding:0"><strong>Find</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input name="tfind" type="text" value="<?php echo $tfind;?>"><input name="go" type="submit" value="  GO  "></td>
    </tr>
</table>
<?php } ?>
<div class="quest"><?php if ($arrmenuwrt[$fndmenu]=="c"){?>
<br />
Status : 
    <select name="fostatus" id="fostatus" onChange="myFRM.submit();">
    
        <?php
            $arrStatus=array(1=>"All","Pending","Approval","Rejected");
            for ($i=1;$i<=count($arrStatus);$i++){				
                $ya=($arrStatus[$i]==$fstatus)?"selected":"";
                echo "<option value='$arrStatus[$i]' $ya> $arrStatus[$i]</option>";  
            }
        ?>
    </select>
<br />
<br />
<a href="javascript:void();" onClick="clickIMG('tbalistworkordera.php?action=add');"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Work Order Letter" title="Add Work Order Letter">&nbsp;&nbsp;ADD WORK ORDER LETTER</a><?php }?>
<div class="table">
<table width="100%" border="0" cellpadding="1" cellspacing="1">
  <tr bgcolor="#E0E0E0">
    <td height="25" align="center" style="font-size:9px" colspan="2"><strong>Setting</strong></td>

    <td  height="25" align="center" style="font-size:9px"><div onClick="window.location='tbalistworkordera.php?order=id'" onMouseOver="this.style.cursor='pointer';this.style.color='#FFFF33'" onMouseOut="this.style.color='#FFF'"><strong>Employee ID</strong>
	<?php 
		if($order=="id") {
			$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?></div>
	</td>
    <td align="center" style="font-size:9px"><div onClick="window.location='tbalistworkordera.php?order=name'" onMouseOver="this.style.cursor='pointer';this.style.color='#FFFF33'" onMouseOut="this.style.color='#FFF'"><strong>Full Name</strong>
	<?php 
		if($order=="name") {
			$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?></div></td>
    <td align="center" style="font-size:9px"><div onClick="window.location='tbalistworkordera.php?order=date'" onMouseOver="this.style.cursor='pointer';this.style.color='#FFFF33'" onMouseOut="this.style.color='#FFF'"><strong>Date</strong>
      <?php 
		if($order=="date") {
			$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?></div></td>
    <td align="center" style="font-size:9px"><div onClick="window.location='tbalistworkordera.php?order=descr'" onMouseOver="this.style.cursor='pointer';this.style.color='#FFFF33'" onMouseOut="this.style.color='#FFF'"><strong>Description</strong>
      <?php 
		if($order=="descr") {
			$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?></div></td>
    <td width="65" align="center" style="font-size:9px"><div onClick="window.location='tbalistworkordera.php?order=hour2'" onMouseOver="this.style.cursor='pointer';this.style.color='#FFFF33'" onMouseOut="this.style.color='#FFF'"><strong>Status</strong>
      <?php 
		if($order=="status") {
			$show="<span style='position:absolute'>&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?>
    </div></td>
    </tr>
  <?php
  	$Rlimit=10;
	
	$position=($page * $Rlimit)-$Rlimit+1;
	
  	$n=0;
	
	
	

	// Pendifinisian variable pencarian	
	$FROM="`tbaworkordera` INNER JOIN `tbempinfa` ON `tbaworkordera`.`empid` = `tbempinfa`.`empid`";
	if(strtolower($keico_username) == "everyone"){
		$WHERE="(`tbaworkordera`.`empid` like '".getMyCookies("keico_empid")."')";
	}else{
		$WHERE="(`tbaworkordera`.`noletter` like '%$tfind%' or `tbempinfa`.`firstname` like '%$tfind%' or `tbempinfa`.`midname` like ";
		$WHERE.="'%$tfind%' or `tbempinfa`.`lastname` like '%$tfind%' or `tbaworkordera`.`datet` like '%$tfind%' or ";
		$WHERE.="`tbaworkordera`.`descr` like '%$tfind%' )";
	}
	
	if (strtolower($fstatus)== "approval"){
		$WHERE.=" AND (`tbaworkordera`.`approved`='c') ";
	}else if (strtolower($fstatus)== "pending"){
		$WHERE.=" AND ((`tbaworkordera`.`approved`='') or (`tbaovertimea`.`approved` is null))";
	}else if (strtolower($fstatus)== "rejected"){
		$WHERE.=" AND (`tbaworkordera`.`approved`='u') ";
	}
	
	if(strtolower($keico_username) !='everyone'){
		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
		
		if(!empty($WHERE))$WHERE.=" AND ";
		$WHERE.=" (((".$company.") AND (".$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))) ";
	
	}
	
	if($order=="id") $ORDER="`tbaworkordera`.`datet` DESC, `tbaworkordera`.`empid`";
	if($order=="name") $ORDER="`tbaworkordera`.`datet` DESC, `tbempinfa`.`firstname`";
	if($order=="date") $ORDER="`tbaworkordera`.`datet`";
	if($order=="descr") $ORDER="`tbaworkordera`.`datet` DESC, `tbaworkordera`.`descr`";
	if(!empty($ORDER)){ 
		$ORDER=" ORDER BY ".$ORDER." ".$sort;
	}else{
		$ORDER=" ORDER BY `tbaworkordera`.`empid` ASC, `tbaworkordera`.`datet` DESC";
	}
	// akhir pendifinisian
	
  	$query="select `tbaworkordera`.*, `tbempinfa`.`firstname`, `tbempinfa`.`midname`, `tbempinfa`.`lastname` from ".$FROM." where ".$WHERE.$ORDER;
	
	
	$mysql=sql_query($query);
	while($r=sql_fetch_array($mysql)){
		$inccolor+=1; 

	  	if (($inccolor>=$position) && ($inccolor<($position+$Rlimit)))
	  	{			
			$n++;
			
			$name=$r['firstname'];
			$name.=(!empty($r['midname']))?" ".$r['midname']:"";
			$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
			
			
			if(strtolower($r['approved']) == "c"){
				$status="Accept";
			}else if(strtolower($r['approved']) == "u"){
				$status="Reject";
			}else{
				$status="Pending";
			}
  ?>
  <tr onMouseOver="changeBG('bg<?php echo $n;?>', '1')" onMouseOut="changeBG('bg<?php echo $n;?>', '0')" id="bg<?php echo $n;?>">
  <td width="75" height="30" align="center" style="padding:0"><input type="checkbox" name="chk<?php echo $n;?>" id="chk<?php echo $n;?>"></td>
  <td width="75" height="30" align="center" style="padding:0"> <?php if ($arrmenuupd[$fndmenu]=="c"){?><a href="javascript:void();" class="linkquest" onClick="clickIMG('tbalistworkordera.php?action=edit&id=<?php echo $r['noletter'];?>');"><img src="image/edit.gif" width="18" height="18" align="center" alt="Edit Work Order Letter" title="Edit Work Order Letter"></a> <?php }?></td>
     
    <td height="30" style="padding:0"><input name="noletter<?php echo $n;?>" type="hidden" id="noletter<?php echo $n;?>" value="<?php echo $r['noletter'];?>"><input name="empid<?php echo $n;?>" type="text" id="empid<?php echo $n;?>" readonly value="<?php echo $r['empid'];?>"  style="border:none; font-size:11px; width:100%; font-family:Verdana, Geneva, sans-serif; width:100%;"></td>
    <td style="padding:0"><input name="name" type="text" id="name" readonly value="<?php echo $name;?>"  style="border:none; font-size:11px; width:100%; font-family:Verdana, Geneva, sans-serif; width:100%"></td>
    <td style="padding:0"><input name="tgl<?php echo $n;?>" type="text" id="tgl<?php echo $n;?>" readonly value="<?php echo date("d F Y", strtotime($r['datet']));?>"  style="border:none; font-size:11px; width:100%; font-family:Verdana, Geneva, sans-serif; width:100%"></td>
    <td style="padding:0"><input name="descr<?php echo $n;?>" type="text" id="descr<?php echo $n;?>" readonly value="<?php echo $r['descr'];?>"  style="border:none; font-size:11px; width:100%; font-family:Verdana, Geneva, sans-serif; width:100%; text-align:center;"></td>
    <td style="padding:0"><input name="status" type="text" id="status" readonly value="<?php echo $status;?>"  style="border:none; font-size:11px; width:100%; font-family:Verdana, Geneva, sans-serif; width:100%; text-align:center;"></td>
    </tr>
  <?php
		}
	}
  ?>
</table>
</div>
<input name="num" id="num" type="hidden" value="<?php echo $n;?>">

<a href="javascript:void();" onClick="checkall();">Check All</a>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<a href="javascript:void();" onClick="uncheckall();">UnCheck All</a>
<br /><br /><?php if ($arrmenudel[$fndmenu]=="c" ){ 
	if((strtolower($keico_username)!="everyone") ||  $status=="Pending"){?>
<a href="javascript:void();" onClick="cekSelected();"><img src="image/delete.gif" width="20" height="20" align="left" alt="Delete Work Order Letter" title="Delete Work Order Letter">&nbsp;&nbsp;DELETE WORK ORDER LETTER</a><?php }}?>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<?php
if ((strtolower($keico_username) == "admin") or ($arrmenuapp[$fndmenu]=='c')){
if (strtolower($fstatus)=="pending"){
	?>
<a href="javascript:void();" onClick="Approved();">APPROVED</a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <a href="javascript:void();" onClick="Rejected();">REJECTED</a>
<?php
}elseif (strtolower($fstatus)=="approval"){
	?>
<a href="javascript:void();" onClick="Rejected();">REJECTED</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <a href="javascript:void();" onClick="Pending();">PENDING</a>
<?php
}elseif (strtolower($fstatus)=="rejected"){
	?>
<a href="javascript:void();" onClick="Approved();">APPROVED</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <a href="javascript:void();" onClick="Pending();">PENDING</a>
<?php
}
}
?>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div>
<?php	
	$Rcount=sql_num_rows($mysql);
	$Rpages=ceil($Rcount/$Rlimit);	
	$PagingPage=new PagingPage107(intval($Rcount), intval($Rpages), intval($page));
	$PagingPage->PrintLinkPage();
?><br />
</form>
</body>
</html>