<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	//require "function_file/function_CekAccess.php";
	getSystem();
	
	$valuemenu="tbemplistmedical.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Employee Medical Check Up";
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	
	$ARR_COMP=Cek_Access_Comp($keico_username);
	$ARR_DIV=Cek_Access_Div($keico_username);
	$ARR_DPT=Cek_Access_Dept($keico_username);
	
	//============================
	//echo $companyids;
	
	setMyCookies("pageactive_".getMyCookies('keico_username'), $valuemenu);//mengaktifkan menu yang sedang aktif
	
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
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:tbemplistmedical.php");
		exit;
	}	
	
	if(intval($_GET["page"])>0){
		$page=intval($_GET["page"]);
		$status_change=getMyCookies("sts");
		$Pt=getMyCookies("pt");
		$Cab=getMyCookies("cab");
		$Dpt=getMyCookies("dpt");
		$jabatan=getMyCookies("jab");
		$tfind=getMyCookies("cari");
		$yyyy=getMyCookies("yy");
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
		
		echo "<script language='javascript'>window.location='tbempmedicalad.php'</script>";
	}else if($_GET["action"]=="edit"){
		$ide=$_GET['id'];
		$tanggal=$_GET['tanggal'];
		$tahun=$_GET['tahun'];
		
		echo "<script language='javascript'>window.location='tbempmedicaled.php?emp=$ide&tgl=$tanggal&thn=$tahun'</script>";
	}else if($_GET["action"]=="delete"){
		clearCOOKIES();
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0;$no=0;
			
			for($i = 1; $i <= intval($_POST["num"]); $i++){
				$id=$_POST["empid".$i];
				$ttl=$_POST['ttl'.$i];
				$taun=$_POST['taun'.$i];
				
				if($_POST["chk".$i] == "on"){
					$query_del="delete from `tbempmedicalcheck` where `empid`='$id' and `year`='$taun' and `datet`='$ttl' ";
					
					$hasil=sql_query($query_del);
					if ($hasil){ 
						$yes++;
						Log_User("Delete Medical Check Up ", $hal, $id." | ".$taun." | ".$ttl);	
						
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
		clearCOOKIES();
		$tfind=$_POST["tfind"];
		$Pt=$_POST['Pt'];
		$Cab=$_POST['Cab'];
		$Dpt=$_POST['Dpt'];
		$jabatan=$_POST['jabatan'];
		$yyyy=$_POST['yyyy'];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("tfindcookies", $_POST["tfind"]);
		setMyCookies("pt",$Pt);
		setMyCookies("cab", $Cab);
		setMyCookies("dpt", $Dpt);
		setMyCookies("jab", $jabatan);
		setMyCookies("yy",$yyyy);
	}else if ($_GET['action']=='change'){
		clearCOOKIES();
		$tfind=$_POST["tfind"];
		$Pt=$_POST['Pt'];
		$Cab=$_POST['Cab'];
		$Dpt=$_POST['Dpt'];
		$jabatan=$_POST['jabatan'];
		$yyyy=$_POST['yyyy'];
		
		setMyCookies("tfindcookies", $_POST["tfind"]);
		setMyCookies("pt",$Pt);
		setMyCookies("cab", $Cab);
		setMyCookies("dpt", $Dpt);
		setMyCookies("jab", $jabatan);
		setMyCookies("yy",$yyyy);
	}
	
	function clearCOOKIES(){
		clearMyCookies("empidcookies");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
		clearMyCookies("yy");
		clearMyCookies("pt");
		clearMyCookies("cab");
		clearMyCookies("dpt");
		clearMyCookies("jab");
	}
	if(empty($yyyy))$yyyy=date("Y");
	if(empty($Pt))$Pt=$companyids;
	//echo $companyids." pt ".$Pt;
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Employee -> Medical Check Up</title>
<link type="text/css" media="screen" rel="stylesheet" href="style/style.css" />
<link type="text/css" rel="stylesheet" href="style/table.css" />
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
			document.forms["myFRM"].action='tbemplistmedical.php?action=delete'; 
			document.forms["myFRM"].submit();
		}
	}
}
</script>
</head>

<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Medical Check Up</div>
<?php //die("tes");
?>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>

<form name="myFRM" method="post" action="tbemplistmedical.php?action=change&page=1">
<table width="100%" border="0" cellspacing="2" cellpadding="2">
<tr>
<td  align="left" style="padding:0"><strong>Company</strong></td>
<td  align="left">
<?php
$com=explode(",",$Pt);

$cek_comp=array_search($com[1],$ARR_COMP);
if($cek_comp){
	$Pt=$Pt;
}else {
	$Pt="";
}
?>
<input type="text" name="Pt" id="Pt" value="<?php echo $Pt;?>" readonly></td>
<td  align="left"><strong>Division</strong></td>
<td  align="left"><select name="Cab" id="Cab" onChange="myFRM.submit();">
<option value="">*</option>
<?php

	$div_query="SELECT * FROM `tbtdivisiona` where `branchfrid`='$Pt'";
	$Rquery=sql_query($div_query);
	while($data_div=sql_fetch_array($Rquery)){ 
		$divs=$data_div['divisionid'].','.$data_div['divisionname'];
		$Cek_div=array_search($data_div['divisionname'],$ARR_DIV);
		if($Cek_div){
			$ya=(strtolower($divs) == strtolower($Cab))?"selected":"";
			echo "<option value='$divs' $ya> ".$data_div['divisionname']."</option>";
		}
		
	} 
?>
</select>

</td>
</tr>
<tr>
<td  height="25" align="left" style="padding:0"><strong>Department</strong></td>
<td  align="left"><select name="Dpt" id="Dpt" onChange="myFRM.submit();">
<option value="">*</option>
<?php
$dept_query="select * from `tbtdepta` where `branchfrid`='$Cab' and companyid='$Pt' ";

$proses_dept=sql_query($dept_query);
while($ada_dept=sql_fetch_array($proses_dept)){
	$cek_dept=array_search($ada_dept['deptname'],$ARR_DPT);
	if($cek_dept){
		$depta=$ada_dept['deptid'].",".$ada_dept['deptname'];
		$ya=($depta==$Dpt)?"selected":"";
		echo "<option value=\"$depta\" $ya>$ada_dept[deptname]</option>";
	}
	
}
?>
</select></td>
<td width="152" align="left"><strong>Position</strong></td>
<td width="471" align="left"><select name="jabatan" id="jabatan" onChange="myFRM.submit();">
<option value="">*</option>
<?php
	$sub_query="SELECT * FROM `tbtpositiona`";
	$Rquery=sql_query($sub_query);
	while($data=sql_fetch_array($Rquery)){ 
		$pos=$data['positionid'].','.$data['descr'];
		$ya=(strtolower($pos) == strtolower($jabatan))?"selected":"";
		echo "<option value='$pos' $ya> ".$data['descr']."</option>";
	} 
?>
</select>
</td>
</tr>
<tr>
<td  height="25" align="left" style="padding:0"><strong>Year</strong></td>
<td  align="left"><select name="yyyy" id="yyyy" onChange="myFRM.submit();">
<?php
$thisYear=date("Y")+1;
for($y=2000;$y<=$thisYear;$y++){
	$ya=($yyyy==$y)?"selected":"";
	echo"<option value=\"$y\" $ya>$y</option>";
	
}
?>
</select></td>
<td></td>
<td></td>
</tr>

  <tr>
    <td align="right" style="padding:0" colspan="4"><strong>Find</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input name="tfind" type="text" value="<?php echo $tfind;?>"><input name="go" type="submit" value="  GO  "></td>
    </tr>
</table>


<div class="quest">
<?php if ($arrmenuwrt[$fndmenu]=="c"){?><a href="javascript:void();" onClick="clickIMG('tbemplistmedical.php?action=add');"><img src="image/hospital.png" width="18" height="18" align="left" alt="Add Medical Check Up" title="Add Medical Check Up">&nbsp;&nbsp;ADD MEDICAL CHECK UP</a><?php }?><br /><br />
</div>
<div class="table">
<table>
	<tr style="background:url(images/field.png); text-align:center;">
		<td colspan="2"><strong>Setting</strong></td>
    	<td><div onClick="window.location='tbemplistmedical.php?order=id'" onMouseOver="this.style.cursor='pointer';this.style.color='#FFFF33'" onMouseOut="this.style.color='#FFF'"><strong>Employee ID</strong>
			<?php 
                if($order=="id") {
                    $show="<span style='position:absolute'>&nbsp;&nbsp;<img src='";
                    if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
                    $show.="' height='7' width='8' /></span>";
                    echo $show;
                }
            ?></div>
        </td>
        <td><div onClick="window.location='tbemplistmedical.php?order=name'" onMouseOver="this.style.cursor='pointer';this.style.color='#FFFF33'" onMouseOut="this.style.color='#FFF'"><strong>Full Name</strong>
			<?php 
                if($order=="name") {
                    $show="<span style='position:absolute'>&nbsp;&nbsp;<img src='";
                    if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
                    $show.="' height='7' width='8' /></span>";
                    echo $show;
                }
            ?></div>
        </td>
        <td><div onClick="window.location='tbemplistmedical.php?order=based'" onMouseOver="this.style.cursor='pointer';this.style.color='#FFFF33'" onMouseOut="this.style.color='#FFF'"><strong>Based</strong>
			<?php 
                if($order=="based") {
                    $show="<span style='position:absolute'>&nbsp;&nbsp;<img src='";
                    if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
                    $show.="' height='7' width='8' /></span>";
                    echo $show;
                }
            ?></div>
        </td>
        <td><div onClick="window.location='tbemplistmedical.php?order=year'" onMouseOver="this.style.cursor='pointer';this.style.color='#FFFF33'" onMouseOut="this.style.color='#FFF'"><strong>Year</strong>
			<?php 
                if($order=="year") {
                    $show="<span style='position:absolute'>&nbsp;&nbsp;<img src='";
                    if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
                    $show.="' height='7' width='8' /></span>";
                    echo $show;
                }
            ?></div>
        </td>
        <td><div onClick="window.location='tbemplistmedical.php?order=datet'" onMouseOver="this.style.cursor='pointer';this.style.color='#FFFF33'" onMouseOut="this.style.color='#FFF'"><strong>Date MCU</strong>
			<?php 
                if($order=="datet") {
                    $show="<span style='position:absolute'>&nbsp;&nbsp;<img src='";
                    if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
                    $show.="' height='7' width='8' /></span>";
                    echo $show;
                }
            ?></div>
        </td>
        <td><div onClick="window.location='tbemplistmedical.php?order=desc'" onMouseOver="this.style.cursor='pointer';this.style.color='#FFFF33'" onMouseOut="this.style.color='#FFF'"><strong>Description</strong>
			<?php 
                if($order=="desc") {
                    $show="<span style='position:absolute'>&nbsp;&nbsp;<img src='";
                    if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
                    $show.="' height='7' width='8' /></span>";
                    echo $show;
                }
            ?></div>
    	</td>
         
	</tr>
	<?php
	$WWW="";
	if(!empty($Pt)){
		if(!empty($WWW))$WWW.=" AND ";
		$WWW.="`tbempinfa`.`companyid`='$Pt'";
	}
	
	if(!empty($Cab)){
		if(!empty($WWW))$WWW.=" AND ";
		$WWW.="`tbempinfa`.`divisionid`='$Cab'";
	}
	if(!empty($Dpt)){
		if(!empty($WWW))$WWW.=" AND ";
		$WWW.="`tbempinfa`.`deptid`='$Dpt'";
	}
	if(!empty($jabatan)){
		if(!empty($WWW))$WWW.=" AND ";
		$WWW.="`tbempinfa`.`positionid`='$jabatan'";
	}
	if(!empty($yyyy)){
		if(!empty($WWW))$WWW.=" AND ";
		$WWW.="`tbempmedicalcheck`.`year`='$yyyy'";
	}
	
  	$Rlimit=15;
	
	$position=($page * $Rlimit)-$Rlimit+1;
	
  	$n=0;

	$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
	$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
	$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
	$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
	$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");

	// Pendifinisian variable pencarian	
	$FROM="`tbempinfa` inner join `tbempmedicalcheck` on tbempinfa.empid=tbempmedicalcheck.empid ";	
	
	$SQLNAME="CONCAT(`tbempinfa`.`firstname`, RTRIM(CONCAT(' ', `tbempinfa`.`midname`)), RTRIM(CONCAT(' ', `tbempinfa`.`lastname`)))";
	
	//echo $division." dept ".$dept." title ".$title." pos ".$position."<br>";
	if (strtolower($keico_username) == "admin"){
	  	$WHERE="(`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
		$WHERE.="`tbempmedicalcheck`.`year` LIKE '%$tfind%' OR `tbempmedicalcheck`.`datet` LIKE '%$tfind%' OR ";
		$WHERE.="`tbempmedicalcheck`.`desc` LIKE '%$tfind%' OR `tbempmedicalcheck`.`based` LIKE '%$tfind%' )";
	}else{		
	  	$WHERE="(((".$company.") AND (".$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))) ";
		$WHERE.=" AND (`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
		$WHERE.="`tbempmedicalcheck`.`year` LIKE '%$tfind%' OR `tbempmedicalcheck`.`datet` LIKE '%$tfind%' OR ";
		$WHERE.="`tbempmedicalcheck`.`desc` LIKE '%$tfind%' OR `tbempmedicalcheck`.`based` LIKE '%$tfind%' )";
	}
	if(!empty($WHERE))$WHERE.=" AND ";
	$WHERE.=" ".$WWW;
		
	if($order=="id") $ORDER="`tbempinfa`.`empid`";
	if($order=="name") $ORDER="`fullname`";
	if($order=="year") $ORDER="`tbempmedicalcheck`.`year`";
	if($order=="datet") $ORDER="`tbempmedicalcheck`.`datet`";
	if($order=="based") $ORDER="`tbempmedicalcheck`.`based`";
	/*mulai tambah1*/
	if($order=="desc") $ORDER="`tbempmedicalcheck`.`desc`";
	/*selesai tambah1*/
	
	
	if(!empty($ORDER)){ 
		$ORDER=" ORDER BY ".$ORDER." ".$sort;
	}else{
		$ORDER=" ORDER BY `tbempinfa`.`empid` ASC";
	}
	// akhir pendifinisian
	
  	$query="select tbempmedicalcheck.*, CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`) ";
	$query.="As `fullname` from ".$FROM." where ".$WHERE.$ORDER;
	
	$mysql=sql_query($query);
	while($r=sql_fetch_array($mysql)){
		$inccolor+=1; 
		
	  	if (($inccolor>=$position) && ($inccolor<($position+$Rlimit)))
	  	{			
			$n++;
			
			if ($r['empstsid']=='3,Not Active'){
				$warna="font-size:12px;color:#F00;";
			}else{
				$warna="font-size:11px;color:#000;";
			}
			
			$name=$r['fullname'];
			
			$based=$r['based'];
			$year=$r['year'];
			$desc=$r['desc'];
			$datet=date("d F Y",strtotime($r['datet']));
			$tgl=$r['datet'];
			
	?>
	<tr onMouseOver="changeBG('bg<?php echo $n;?>', '1')" onMouseOut="changeBG('bg<?php echo $n;?>', '0')" id="bg<?php echo $n;?>">
		<td><input type="checkbox" name="chk<?php echo $n;?>" id="chk<?php echo $n;?>"></td>
		<td>
			<?php 
			if ($arrmenuupd[$fndmenu]=="c"){
			?>
                <a href="javascript:void();" class="linkquest" onClick="clickIMG('tbemplistmedical.php?action=edit&id=<?php echo $r['empid'];?>&tahun=<?php echo $year;?>&tanggal=<?php echo $tgl;?>');">
                <img src="image/edit.gif" width="18" height="18" align="center" alt="Edit Medical Check Up" title="Edit Medical Check Up">
                </a>
  			<?php 
  			}
 			 ?>
		</td>
		<td><input name="empid<?php echo $n;?>" type="hidden" id="empid<?php echo $n;?>" value="<?php echo $r['empid'];?>"><?php echo $r['empid'];?></td>
        <td><?php echo $name;?></td>
        <td><input name="taun<?php echo $n;?>" type="hidden" id="taun<?php echo $n;?>" value="<?php echo $year;?>"><?php echo $based;?></td>
        <td><input name="ttl<?php echo $n;?>" type="hidden" id="ttl<?php echo $n;?>" value="<?php echo $tgl;?>"><?php echo $year;?></td>
        <td><?php echo $datet;?></td>
        <td><?php echo $desc;?></td>
    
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
<a href="javascript:void();" onClick="cekSelected();"><img src="image/delete.gif" width="20" height="26" align="left" alt="Delete Medical Check Up" title="Delete Medical Check Up">&nbsp;&nbsp;DELETE MEDICAL CHECK UP</a><?php } ?>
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