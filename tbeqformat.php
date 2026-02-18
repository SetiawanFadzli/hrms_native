<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	//require "function_file/function_CekAccess.php";
	getSystem();
	
	$valuemenu="tbeqformat.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Table Title";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookieS("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:tbeqformat.php");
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
		
		echo "<script language='javascript'>window.location='tbeqformata.php'</script>";
	}else if($_GET["action"]=="edit"){				
		$custodyid = $_GET['custodyid'];
		$descr1 = $_GET['descr1'];
		$descr2 = $_GET['descr2'];
		$descr3 = $_GET['descr3'];
		$descr4 = $_GET['descr4'];
		echo "<script language='javascript'>window.location='tbeqformata.php?action=edit&custodyid=$custodyid&descr1=$descr1&descr2=$descr2&descr3=$descr3&descr4=$descr4'</script>";
	}else if($_GET["action"]=="delete"){
		clearCOOKIES();
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0;$no=0;
			$num = $_POST['num'];
			for($i=1;$i<=$num;$i++){
				$descr1=$_POST["descr1".$i];
				
				if($_POST["chk".$i] == "on"){
					//echo "delete from `hr_equip`.`tbeqformat` where `id`='$id' and `custodyid` = '$custodyid'";
					$hasil=@mysql_query("delete from `hr_equip`.`tbeqformat` where `descr1` = '$descr1'");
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
		getMyCookies("tfindcookies", $_POST["tfind"]);
	}else{
		$tfind=getMyCookies("tfindcookies");
	}
	
	function clearCOOKIES(){
		clearMyCookies("titleidatts");
		clearMyCookies("companyid");
		clearMyCookies("name");
		clearMyCookies("divisi");
		clearMyCookies("deptid");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Organization -> Title</title>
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
			document.forms["frmATTS"].action='tbeqformat.php?action=delete'; 
			document.forms["frmATTS"].submit();
		}
	}
}
</script>
<link href="style/table.css" rel="stylesheet" type="text/css">
</head>

<body>
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Title</span></p>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>

<form name="frmATTS" method="post" action="tbeqformat.php?page=1">
<table width="100%" border="0" cellspacing="1" cellpadding="0">
	<tr>
		<td align="right" style="padding:0"><strong>Find</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input name="tfind" type="text" onKeyPress="return NotCharSpecial(event)" value="<?php echo $tfind;?>"><input name="go" type="submit" value="  GO  "></td>
    </tr>
</table>
<div class="quest">
<a href="javascript:void();" onClick="clickIMG('tbeqformat.php?action=add');"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Title" title="Add Title">&nbsp;&nbsp;ADD FORMAT REPORT</a><br /><br />
</div><div class="table">
<table width="53%">
	<tr>
		<td colspan="2"><strong>Setting</strong></td>
		<td width="25%"><div onClick="window.location='tbeqformat.php?order=descr1'" onMouseOver="this.style.cursor='pointer';this.style.color='#FFFF33'" onMouseOut="this.style.color='#FFF'"><strong>Descr 1</strong>
		  <?php 
				if($order=="descr1") {
					$show="<span style='position:absolute'>&nbsp;&nbsp;<img src='";
					if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
					$show.="' height='7' width='8' /></span>";
					echo $show;
				}
            ?></div>
	    </td>
        <td width="25%"><div onClick="window.location='tbeqformat.php?order=desc2'" onMouseOver="this.style.cursor='pointer';this.style.color='#FFFF33'" onMouseOut="this.style.color='#FFF'"><strong>Descr 2</strong>
		<?php 
				if($order=="descr2") {
					$show="<span style='position:absolute'>&nbsp;&nbsp;<img src='";
					if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
					$show.="' height='7' width='8' /></span>";
					echo $show;
				}
            ?></div>
        </td>
        <td width="25%"><div onClick="window.location='tbeqformat.php?order=desc3'" onMouseOver="this.style.cursor='pointer';this.style.color='#FFFF33'" onMouseOut="this.style.color='#FFF'"><strong>Descr 3</strong>
		<?php 
				if($order=="descr3") {
					$show="<span style='position:absolute'>&nbsp;&nbsp;<img src='";
					if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
					$show.="' height='7' width='8' /></span>";
					echo $show;
				}
            ?></div>
        </td>
        <td width="25%"><div onClick="window.location='tbeqformat.php?order=desc4'" onMouseOver="this.style.cursor='pointer';this.style.color='#FFFF33'" onMouseOut="this.style.color='#FFF'"><strong>Descr 4</strong>
		<?php 
				if($order=="descr4") {
					$show="<span style='position:absolute'>&nbsp;&nbsp;<img src='";
					if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
					$show.="' height='7' width='8' /></span>";
					echo $show;
				}
            ?></div>
        </td>

	  </tr>
	<?php
  	$Rlimit=15;
	
	$position=($page * $Rlimit)-$Rlimit+1;
	
  	$n=0;
	
	// Pendifinisian variable pencarian	
	$FROM="`hr_equip`.`tbeqformat`";	
	$WHERE="(`tbeqformat`.`descr1` like '%$tfind%' or `tbeqformat`.`descr2` like '%$tfind%' or `tbeqformat`.`descr3` like '%$tfind%' or `tbeqformat`.`descr4` like '%$tfind%')";
	if($order=="descr1") $ORDER="`descr1`";
	if($order=="descr2") $ORDER="`descr2`";
	if($order=="descr3") $ORDER="`descr3`";
	if($order=="descr4") $ORDER="`descr4`";
	if(!empty($ORDER)){ 
		$ORDER=" ORDER BY ".$ORDER." ".$sort;
	}else{
		$ORDER=" ORDER BY `descr1` ASC";
	}
	// akhir pendifinisian
	
  	$query="select * from ".$FROM." where ".$WHERE.$ORDER;
	$mysql=@mysql_query($query);
	while($r=@mysql_fetch_array($mysql)){
		$inccolor+=1; 
		
		if (($inccolor>=$position) && ($inccolor<($position+$Rlimit)))
	  	{			
			$n++;
	?>
	<tr onMouseOver="changeBG('bg<?php echo $n;?>', '1')" onMouseOut="changeBG('bg<?php echo $n;?>', '0')" id="bg<?php echo $n;?>">
		<td width="9%" style="text-align:center;"><input type="checkbox" name="chk<?php echo $n;?>" id="chk<?php echo $n;?>"></td>
		<td width="9%" style="text-align:center;"><?php if ($arrmenuupd[$fndmenu]=="c"){?><a href="javascript:void();" class="linkquest" onClick="clickIMG('tbeqformat.php?action=edit&descr1=<?php echo $r['descr1'];?>&descr2=<?php echo $r['descr2'];?>&descr3=<?php echo $r['descr3'];?>&descr4=<?php echo $r['descr4'];?>');"><img src="image/edit.gif" width="18" height="18" align="center" alt="Edit Type" title="Edit Type"></a><?php } ?></td>
    	<td><input name="descr1<?php echo $n;?>" type="hidden" value="<?php echo $r['descr1'];?>">    	  <textarea name="textarea" cols="30" rows="2" disabled id="textarea"><?php echo $r['descr1'];?></textarea></td>
        <td><input name="descr2<?php echo $n;?>" type="hidden" value="<?php echo $r['descr2'];?>">    	  <textarea name="textarea" cols="30" rows="2" disabled id="textarea"><?php echo $r['descr2'];?></textarea></td>
        <td><input name="descr3<?php echo $n;?>" type="hidden" value="<?php echo $r['descr3'];?>">    	  <textarea name="textarea" cols="30" rows="2" disabled id="textarea"><?php echo $r['descr3'];?></textarea></td>
        <td><input name="descr4<?php echo $n;?>" type="hidden" value="<?php echo $r['descr4'];?>">    	  <textarea name="textarea" cols="30" rows="2" disabled id="textarea"><?php echo $r['descr4'];?></textarea></td>
	  </tr>
	<?php
		}
	}
	?>
</table>
</div><!--tutup div class='table'-->
<input name="num" id="num" type="hidden" value="<?php echo $n;?>">
<br />
<div class="quest">
<?php if ($arrmenudel[$fndmenu]=="c"){?>
<a href="javascript:void();" onClick="cekSelected();"><img src="image/delete.gif" width="20" height="20" align="left" alt="Delete Title" title="Delete Title">&nbsp;&nbsp;DELETE  FORMAT REPORT</a>
<?php } ?>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<a href="javascript:void();" onClick="checkall();">Check All</a>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<a href="javascript:void();" onClick="uncheckall();">UnCheck All</a>
</div>
<?php	
	$Rcount=@mysql_num_rows($mysql);
	$Rpages=ceil($Rcount/$Rlimit);	
	$PagingPage=new PagingPage107(intval($Rcount), intval($Rpages), intval($page));
	$PagingPage->PrintLinkPage();
?><br />
</form>
</body>
</html>