<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	getSystem();
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$valuemenu="tbemplistmedical.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Employee Medical Check Up";
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys

	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	

		//echo $valuemenu;
	/*if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:tbemplistmedical.php");
		exit;
	}*/
	
	if(intval($_GET["page"])>0){
		$page=intval($_GET["page"]);
		$companyid=getMyCookies("com");
		$divisionid=getMyCookies("div");
		$deptid=getMyCookies("dpt");
		$titleid=getMyCookies("ttl");
		$based=getMyCookies("bsd");
		$datepicker=getMyCookies("dt");
		$year=getMyCookies("yr");
		$desc=getMyCookies("dc");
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
	
	if ($_GET["action"] == "change" || $_POST['save']){	
		clearCOOKIES();
		$companyid=$_POST['companyid'];
		$divisionid=$_POST['divisionid'];
		$deptid=$_POST['deptid'];
		$titleid=$_POST['titleid'];
		$based=$_POST['based'];
		$datepicker=$_POST['datepicker'];
		$desc=$_POST['desc'];
		$year=$_POST['year'];
		
		setMyCookies("com",$companyid);
		setMyCookies("div",$divisionid);
		setMyCookies("dpt",$deptid);
		setMyCookies("ttl",$titleid);
		setMyCookies("bsd",$based);
		setMyCookies("dt",$datepicker);
		setMyCookies("yr",$year);
		setMyCookies("dc",$desc);
		if($_POST['save']){
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
	
			if ($authorized==1){
				$yes=0;$no=0;
				$jumlah=$_POST['num'];
				for($i=1;$i<=$jumlah;$i++){			
					$id=$_POST["empid".$i];	
					if($_POST["chk".$i] == "on"){
						$query="delete from `tbempmedicalcheck` where `empid`= '$id'
						 and `datet`='$datepicker' and `year`='$year'"; 
						sql_query($query);
					
						$sqlquery="INSERT INTO `tbempmedicalcheck` (`empid`, 
						`based`, `year`, `datet`, `desc` ";
						$sqlquery.=",`updated`, `username`) VALUES 
						('$id','$based', '$year', '$datepicker', ";
						$sqlquery.="'$desc','$now','$keico_username')";
						
						
						//echo $sqlquery."</br>";
						$hasil=sql_query($sqlquery);
						  
					  if ($hasil){ 
						  $yes++;						
						  Log_User("InsertManyMedicalCheckUp", $hal, $id);	
					  }else{
						  $no++;
					  }					
					}
				}// end for
				$page=1;
				$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Insert $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Insert $no records fail..";
			}else{
				$msg="You don't have access to Insert data..";	
			}	
			
		}// end save
	}
	
	function clearCOOKIES(){
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("com");
		clearMyCookies("div");
		clearMyCookies("dpt");
		clearMyCookies("ttl");
		clearMyCookies("bsd");
		clearMyCookies("dt");
		clearMyCookies("yr");
		clearMyCookies("dc");
	}
	
	if(empty($datepicker)) $datepicker=date("Y-m-d");
	if(empty($year))$year=date("Y");
	if(empty($companyid))$companyid=$companyids;
  	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Employee -> Medical Check Up</title>
<link type="text/css" media="screen" rel="stylesheet" href="style/style.css" />
<link type="text/css" media="screen" rel="stylesheet" href="style/jquery-ui-1.8.16.custom.css" />
<script src="js/event_keypress.js"></script>
<script src="js/jquery-1.6.2.min.js"></script>
<script src="js/jquery-ui-1.8.16.custom.min.js"></script>

<style type="text/css">
img{border:0;}
.quest a:link, .quest a:visited{text-decoration:none; color:#C33; font-weight:600; line-height:18px; font-size:10px;}
.quest a:hover{text-decoration:none; color:#36C; font-weight:600; font-size:10px;}
</style>
<script language="javascript">

$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
		
		
	});
	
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
		alert ("No Records selected for Process..");
	}else{
		if(confirm("Are your sure for Process selected records..?!")){
			document.forms["frmTAS"].action='tbemplistmedical.php?action=delete'; 
			document.forms["frmTAS"].submit();
		}
	}
}
</script>
</head>

<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Medical Check Up</div>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>
<form name="frmTAS" method="post" action="<?php echo $uri;?>?menu=tbempmedicalad.php&action=change&page=1">
  <table width="953" height="203" border="0" cellpadding="2" cellspacing="2">
    <tr>
      <td width="383" align="left" style="padding:0"><div style="border:1px solid #CCC; width:380px; overflow:auto">
        <table width="370" border="0" cellspacing="2" cellpadding="2">
          <tr>
            <td height="30" colspan="2" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Filter</strong></td>
          </tr>
          <tr>
            <td height="5" colspan="2"></td>
          </tr>
          <tr>
            <td width="103" height="25"><strong>Company</strong></td>
            <td width="327"><input type="text" id="companyid" name="companyid" value="<?php if(empty($companyid)){echo $companyids;}else {echo $companyid;}?>"></td>
            </tr>
          <tr>
            <td height="25"><strong>Division</strong></td>
            <td><select name="divisionid" id="divisionid" onChange="frmTAS.submit();">
              <option value="" >*</option>
              <?php 
				$sqlquery="SELECT * FROM `tbtdivisiona` where `branchfrid`='$companyid'";			  
				$Rquery=sql_query($sqlquery);
				while($data=sql_fetch_array($Rquery)){ 
					$divs=$data['divisionid'].','.$data['divisionname'];
					$ya=($divs == $divisionid)?"selected":"";
					echo "<option value='$divs' $ya> $divs</option>";
				} 
			?>
            </select></td>
            </tr>
          <tr>
            <td height="25"><strong>Department</strong></td>
            <td><select name="deptid" id="deptid" onChange="frmTAS.submit();">
              <option value="" >*</option>
              <?php 
			  		$sqlquery="SELECT * FROM `tbtdepta` where `branchfrid`='$divisionid' and `companyid`='$companyid'";
					$Rquery=sql_query($sqlquery);
					while($data=sql_fetch_array($Rquery)){ 
						$depts=$data['deptid'].','.$data['deptname'];
						$ya=($depts == $deptid)?"selected":"";
						echo "<option value='$depts' $ya> $depts</option>";
					}
				?>
            </select></td>
            </tr>
             <tr>
            <td height="25"><strong>Title</strong></td>
            <td><select name="titleid" id="titleid" onChange="frmTAS.submit();">
              <option value="" >*</option>
              <?php 
			  		$sqlquery="SELECT * FROM `tbttitlea` where `branchfrid`='$deptid' and `division`='$divisionid'
					 and  `companyid`='$companyid'order by `titleid` asc";
					$Rquery=sql_query($sqlquery);
					while($data=sql_fetch_array($Rquery)){ 
						$titles=$data['titleid'].','.$data['titlename'];
						$ya=($titles == $titleid)?"selected":"";
						echo "<option value='$titles' $ya> $titles</option>";
					} 
				?>
            </select></td>
            </tr>
            <!--<tr>
            <td height="25"><strong>Sub Department</strong></td>
            <td>
            <select name="subdeptid" id="subdeptid" onChange="frmTAS.submit();">
            <option value="">*</option>
            <?php
			$query="select * from `tbtsubdepta` where `branchfrid`='$deptid' and `divisionid`='$divisionid' and 
			`companyid`='$companyid'";
			$sqlexecute=sql_query($query);
			while($ada=sql_fetch_array($sqlexecute)){
				$subdept=$ada['subdeptid'].",".$ada['subdeptname'];
				$ya=($subdept==$subdeptid)?"selected":"";
				echo "<option value=\"$subdept\" $ya>$subdept</option>";
			}
			?>
            </select>
            </td>
            </tr>
        
          <tr>
            <td height="25" style="visibility:hidden"><strong>Group Report</strong></td>
            <td style="visibility:hidden"><select name="grpreport" id="grpreport">
              <?php
		//if(strtolower($keico_username)=="admin"){
			echo " <option value=''>*</option>";
			$str="SELECT * FROM `tbsecusernamea` where username<>'admin' and `flaggroupreport`='c' order by username asc";
			$mys=sql_query($str);
			while ($dtw=sql_fetch_array($mys)){
				$grpreportdata=$dtw['username'];		
				$ya=($grpreportdata == $groupid)?"selected":"";							
				echo "<option value=\"$grpreportdata\" $ya> $grpreportdata</option>";
			}
		/*}else{
			$str="SELECT * FROM `tbsecusernamea` where username='$keico_username' order by username asc";
			$mys=sql_query($str);
			while ($dtw=sql_fetch_array($mys)){
				echo "<option value=\"$dtw[username]\" $ya> $dtw[username]</option>";
			}
		}*/
		
		?>
              </select>
              <input name="go" type="submit" value="  GO  " visibility:hidden  ></td>
            </tr>!-->
          <tr>
            <td height="48"></td>
            <td></td>
            </tr>
        </table>
      </div></td>
     <td width="556" align="left" style="padding:0">
     <div style="border:1px solid #CCC; width:530px; overflow:auto">
        <table width="530" border="0" cellspacing="2" cellpadding="2">
        <tr>
        <td height="30" colspan="2" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Medical Check Up Information</strong></td>
        </tr>
        <tr>
        <td height="5" colspan="2"></td>
        </tr>
        <tr>
        <td><strong>Based</strong></td>
        <td><select name="based" id="based">
        <?php
		$arrBase=array(1=>"Yearly MCU","Customer Request");
		for($x=1;$x<=count($arrBase);$x++){
			$ya=($based==$arrBase[$x])?"selected":"";
			echo"<option value=\"$arrBase[$x]\" $ya>$arrBase[$x]</option>";
		}
        ?>
        </select></td>
        </tr>
        <td><strong>Year MCU</strong></td>
        <td><select name="year" id="year">
        <?php
		$thnsek=date("Y")+1;
		for($y=2000;$y<=$thnsek;$y++){
			$ya=($year==$y)?"selected":"";
			echo"<option value=\"$y\" $ya>$y</option>";
		}
        ?>
        </select></td>
        </tr>
        <tr>
        <td width="136" height="25"><strong>Date</strong></td>
        <td width="284">
        <input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top"></td>
        </tr>
        <tr>
          <td height="25" valign="top"><strong>MCU Descr</strong></td>
        <td><textarea name="desc" id="desc" cols="20" rows="2"><?php echo $desc;?></textarea></td>
          </tr>
         <tr>
    <td height="25" colspan="2" align="center"><input type="submit" name="save" id="save" value="   save   " onClick="return cekDate('datepicker', 'datepicker2');" class="button_add">              &nbsp;&nbsp;</td>
  </tr>
        <tr>
          <td height="5"></td>
          <td></td>
        </tr>
        </table>
        </div></td>
        </tr>
        </table>

      
<div class="quest">
&nbsp;&nbsp;&nbsp;<a href="javascript:void();" onClick="checkall();">Check All</a>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<a href="javascript:void();" onClick="uncheckall();">UnCheck All</a></br>
  <table width="900" border="0" cellpadding="1" cellspacing="1" style="border:1px solid #CCC;">
  <tr style="background:url(images/field.png); text-align:center;">
    <td height="25" align="center" style="font-size:9px"><strong>Setting</strong></td>
    <td width="218" height="25" align="center" style="font-size:9px"><div onClick="window.location='tbempmedicalad.php?order=id'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Employee ID</strong>
	</div>
	</td>
    <td width="200" align="center" style="font-size:9px"><div onClick="window.location='tbempmedicalad.php?order=name'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Full Name</strong>
	</div></td>
    <td width="140" align="center" style="font-size:9px"><div onClick="window.location='tbempmedicalad.php?order=divisi'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Division</strong>
      </div></td>
    <td width="145" align="center" style="font-size:9px"><div onClick="window.location='tbempmedicalad.php?order=deptid'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Department</strong>
      </div></td>
    <td width="140" align="center" style="font-size:9px"><div onClick="window.location='tbempmedicalad.php?order=subdeptid'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Positionid</strong>
      </div></td>
    </tr>
  <?php
  	$Rlimit=100;
	$position=($page * $Rlimit)-$Rlimit+1;
	
  	$n=0;
	
	$sqlquery="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username' LIMIT 1";
	$Rquery=sql_query($sqlquery);
	while($data=sql_fetch_array($Rquery)){
		$grpmenuaccessa=$data['grpmenuaccessa'];
		$grpcompaccessa=$data['grpcompaccessa'];
		$viewnotcomplete= $data['viewnotcomplete'];
		$viewallemployee= $data['viewallemployee'];
	}
	
	$icompany=0; $idivision=0; $idept=0; $ititle=0; $company=''; $division=''; $dept=''; $title='';
	$sqlquery="SELECT * FROM `tbseccompaccessa` WHERE `grpcompaccessa`='$grpcompaccessa'";
	$Rquery=sql_query($sqlquery);
	while($data=sql_fetch_array($Rquery)){
		if($data['active']=='c'){
			if ($data['sectionstatus']=="company") {
				$icompany++; 
				if ($icompany > 1) {$company=$company." OR ";}
				$company=$company." `tbempinfa`.`companyid` LIKE '%".$data['sectionname']."%'";
			} else if ($data['sectionstatus']=="division") {
				$idivision++; 
				if ($idivision > 1) {$division=$division." OR ";}
				$division=$division." `tbempinfa`.`divisionid` LIKE '%".$data['sectionname']."%'";
			} else if ($data['sectionstatus']=="dept") {
				$idept++; 
				if ($idept > 1) {$dept=$dept." OR ";}
				$dept=$dept." `tbempinfa`.`deptid` LIKE '%".$data['sectionname']."%'";
			} else if ($data['sectionstatus']=="title") {
				$ititle++; 
				if ($ititle > 1) {$title=$title." OR ";}
				$title=$title." `tbempinfa`.`titleid` LIKE '%".$data['sectionname']."%'";
			} 
		}
	}
	
	$myquery="select * from `tbtpositiona`";
	$execute=sql_query($myquery);
	$int=0;
	while($sql=sql_fetch_array($execute)){
		$int++;
		$arrPos[$int]=$sql['positionid'].",".$sql['descr'];
		
	}
	for($i=1;$i<=count($arrPos);$i++){
		if ($i > 1) {$pos=$pos." OR ";}
		$pos=$pos." `tbempinfa`.`positionid` LIKE '%".$arrPos[$i]."%'";
	}
	
	
	// Pendifinisian variable pencarian	
	
	$WHERE="";
	
	if ($companyid<>"") {
		if ($WHERE=="") {
			$WHERE="`tbempinfa`.`companyid`='$companyid'";
		}else{
			$WHERE.=" and `tbempinfa`.`companyid`='$companyid'";
		}
	}
	
	if ($divisionid<>"") {
		if ($WHERE=="") {
			$WHERE="`tbempinfa`.`divisionid`='$divisionid'";
		}else{
			$WHERE.=" and `tbempinfa`.`divisionid`='$divisionid'";
		}
	}
	
	if ($deptid<>"") {
		if ($WHERE=="") {
			$WHERE="`tbempinfa`.`deptid`='$deptid'";
		}else{
			$WHERE.=" and `tbempinfa`.`deptid`='$deptid'";
		}
	}
	if ($subdeptid<>"") {
		if ($WHERE=="") {
			$WHERE="`tbempinfa`.`subdeptid`='$subdeptid'";
		}else{
			$WHERE.=" and `tbempinfa`.`subdeptid`='$subdeptid'";
		}
	}
	
	if ($titleid<>"") {
		if ($WHERE=="") {
			$WHERE="`tbempinfa`.`titleid`='$titleid'";
		}else{
			$WHERE.=" and `tbempinfa`.`titleid`='$titleid'";
		}
	}
	
	if ($groupid<>"") {
		if ($WHERE=="") {
			$WHERE="`tbempinfa`.`grpreport`='$groupid'";
		}else{
			$WHERE.=" and `tbempinfa`.`grpreport`='$groupid'";
		}
	}
	
	if(strtolower($keico_username) !='admin'){
		if(!empty($WHERE))$WHERE.=" AND  ";
		$WHERE.=" ((".$company.") AND (".$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))";
	}
	
	$SQLNAME="CONCAT(`tbempinfa`.`firstname`, RTRIM(CONCAT(' ', `tbempinfa`.`midname`)), RTRIM(CONCAT(' ', `tbempinfa`.`lastname`)))";
	if($order=="id") $ORDER="`tbempinfa`.`empid` DESC ";
	if($order=="name") $ORDER=" $SQLNAME asc ";
	if($order=="divisi") $ORDER="`tbempinfa`.`divisionid` desc";
	if($order=="deptid") $ORDER="`tbempinfa`.`deptid` DESC";
	if($order=="subdeptid") $ORDER="`tbempinfa`.`subdeptid`";
	if(!empty($ORDER)){ 
		$ORDER=" ORDER BY ".$ORDER;
	}else{
		$ORDER=" ORDER BY `tbempinfa`.`empid` ASC ";
	}
	// akhir pendifinisian
	if(!empty($WHERE))$WHERE.=" AND ";
	$WHERE.= " `tbempinfa`.`empstsid` !='3,Not Active'";
	
  	$query="select * from `tbempinfa` ";
	if ($WHERE<>"") $query.=" WHERE ".$WHERE." ".$ORDER;
	$mysql=sql_query($query);
	while($r=sql_fetch_array($mysql)){
		$inccolor+=1; 

	  	if (($inccolor>=$position) && ($inccolor<($position+$Rlimit)))
	  	{			
			$n++;
			
			$name=$r['firstname'];
			$name.=(!empty($r['midname']))?" ".$r['midname']:"";
			$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
		
  ?>
  <tr onMouseOver="changeBG('bg<?php echo $n;?>', '1')" onMouseOut="changeBG('bg<?php echo $n;?>', '0')" id="bg<?php echo $n;?>">
  <td width="62" height="30" align="center" style="padding:0"><input type="checkbox" name="chk<?php echo $n;?>" id="chk<?php echo $n;?>"></td>
  <td height="30" style="padding:0"><input name="empid<?php echo $n;?>" type="text" id="empid<?php echo $n;?>" readonly="readonly" value="<?php echo $r['empid'];?>" style="background:#FFF; font-size:9px; width:100%;"></td>
    <td style="padding:0"><input name="name" type="text" id="name" readonly="readonly" value="<?php echo $name;?>" style="background:#FFF; font-size:9px; width:100%"></td>
    <td style="padding:0"><input name="div<?php echo $n;?>" type="text" id="div<?php echo $n;?>" readonly="readonly" value="<?php echo $r['divisionid'];?>" style="background:#FFF;font-size:9px; width:100%; text-align:center;"></td>
    <td style="padding:0"><input name="dept<?php echo $n;?>" type="text" id="dept<?php echo $n;?>" readonly="readonly" value="<?php echo $r['deptid'];?>" style="background:#FFF;font-size:9px; width:100%; text-align:center;"></td>
    <td style="padding:0"><input name="subdept<?php echo $n;?>" type="text" id="subdept<?php echo $n;?>" readonly="readonly" value="<?php echo $r['positionid'];?>" style="background:#FFF;font-size:9px; width:100%; text-align:center;"></td>
    </tr>
  <?php
		}
	}
  ?>
</table><input name="num" id="num" type="hidden" value="<?php echo $n;?>">
&nbsp;&nbsp;&nbsp;<a href="javascript:void();" onClick="checkall();">Check All</a>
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