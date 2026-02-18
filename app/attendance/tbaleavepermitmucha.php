<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	require "function_file/function_history.php";
	//require "function_file/function_CekAccess.php";
	getSystem();
	
	$valuemenu="tbalistleavepermita.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Attendance Leave Permit";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];

	$dateend=date('Y-m-d',mktime(0,0,0,date('m'),date('d')-30,date('Y')));
	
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
		
		header("location:".$uri."?menu=tbalistleavepermita.php");
		exit;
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
	
	if ($_GET["action"] == "change"){	
		$companyid=$_POST['companyid'];
		$divisionid=$_POST['divisionid'];
		$deptid=$_POST['deptid'];
		$titleid=$_POST['titleid'];
		$grpreport=$_POST['grpreport'];
	}
	if($_POST["go"]){
		$order="";
		$sort="";
		
		$companyid=$_POST['companyid'];
		$divisionid=$_POST['divisionid'];
		$deptid=$_POST['deptid'];
		$titleid=$_POST['titleid'];
		$groupid=$_POST['grpreport'];
		
		clearMyCookies("order");
		clearMyCookies("sort");
	}elseif ($_POST['save']){
		$datet=$_POST['datet'];
		$select=$_POST['select'];		
		$during=$_POST['during'];	
		$desc=$_POST['desc'];
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}

		if ($authorized==1){
			$yes=0;$no=0;
			$field_lock_pay=0;
			for($i=1;$i<=1;$i++){			
				$id=$_POST["empid".$i];	
				if ($i==1)GetLock_Payroll_Form('`tbaleavea`','`empid`',$id,'`datet`',$datet,"list");	//baca lock payroll			
				if ($field_lock_pay==1){
					echo "<script language='javascript'>alert('Cant Process because data has been Locked..');</script>";
				}
			}

			if ($field_lock_pay==0){	
					
				for($i=1;$i<=1000;$i++){			
					$id=$_POST["empid".$i];	
					if($_POST["chk".$i] == "on"){	
						$noletter=date("YmdHis")."".$i;
							if ($select<>''){
								decrementleave($select, $during * (-1), $id);
								
								$query="delete from `tbaleavea` where `empid` = '$id' and `datet`='$datet'"; 
								sql_query($query);
							
								$query="insert into `tbaleavea` (`empid`, `datet`, `during`, `approved`,`acc`,`date_acc`,`leaveid`,`descr`,";
								$query.="`updateid`, `username`,`noletter`) values ('$id', '$datet', ";
								$query.="'$during', 'c','$keico_username','$now','$select','$desc','$now', '$keico_username','$noletter')";
								$hasil=sql_query($query);
							}
							if ($hasil){ 
								$yes++;						
								Log_User("insertmanualinputmuch", $hal, $id);	
							}else{
								$no++;
							}	
							list($year, $month, $day)=explode("-", $datet);
							update_history_sum_daily($id, $year, $datet);				
					}
				}
			}
			$page=1;
			$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Insert $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Insert $no records fail..";
		}else{
			$msg="You don't have access to delete data..";	
		}		
	}
	
	function decrementleave($leaveid,$during,$empid){
		global $bolleave;	
	
		$leaveid=substr($leaveid,0,strlen($leaveid)-strlen(strstr($leaveid,",")));		
		$strsql="select * from `tbtleavea` where `tbtleavea`.leaveid='$leaveid'";
		
		$Rquery=sql_query($strsql);
		while($data=sql_fetch_array($Rquery)){		
			if ($data['reduceleave']==1){
				$bolleave=1;
			}else{ $bolleave=0;}
		}//end while
		
		//baru edit deh leave credit di employee
		if ($bolleave==1){
			$strsql="select * from `tbempinfa` where `tbempinfa`.empid='$empid'";
			$Rquery=sql_query($strsql);
			while($data=sql_fetch_array($Rquery)){
				//lakukan edit ya
				$hasil=$data[leavecredits]-$during;
				$strsql="update `tbempinfa` set `tbempinfa`.leavecredits='$hasil'
				where `tbempinfa`.empid='$empid'";
				$hasil=sql_query($strsql);   				
			}
		}
	}

	function clearCOOKIES(){
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
	}
	
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);

  	if(empty($datet)){$datet=date("Y-m-d");}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Attendance -> Leave Permit</title>
<?php echo $grabber; ?>

<style type="text/css">
img{border:0;}
.quest a:link, .quest a:visited{text-decoration:none; color:#C33; font-weight:600; line-height:18px; font-size:10px;}
.quest a:hover{text-decoration:none; color:#36C; font-weight:600; font-size:10px;}
</style>
<script language="javascript">

$(function() {
		$( "#datet" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datet2" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datet2" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datet2" ).datepicker( "option", "showAnim", "slideDown" );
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
		alert ("No Records selected for delete..");
	}else{
		if(confirm("Are your sure for delete selected records..?!")){
			document.forms["frmTAS"].action='<?php echo $uri; ?>?menu=tbalistleavepermita.php&action=delete'; 
			document.forms["frmTAS"].submit();
		}
	}
}
</script>
</head>

<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Input Leave Permit</div>
  <?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>
</p>
<form name="frmTAS" method="post" action="<?php echo $uri; ?>?menu=tbaleavepermitmucha.php&action=change">
  <table width="1084" height="246" border="0" cellpadding="2" cellspacing="2">
    <tr>
      <td width="457" align="left" style="padding:0"><div style="border:1px solid #CCC; width:450px; overflow:auto">
        <table width="444" border="0" cellspacing="2" cellpadding="2">
          <tr>
            <td height="30" colspan="2" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Filter</strong></td>
          </tr>
          <tr>
            <td height="5" colspan="2"></td>
          </tr>
          <tr>
            <td width="103" height="25"><strong>Company</strong></td>
            <td width="327"><select name="companyid" id="companyid" onChange="frmTAS.submit();">
              <option value="" >*</option>
              <?php 
					$sqlquery="SELECT * FROM `tbtcompanya`";
					$Rquery=sql_query($sqlquery);
					while($data=sql_fetch_array($Rquery)){ 
						$compName=$data['companyname'];
						$companys=$data['companyid'].','.$data['companyname'];
						$find=array_search($compName,$ArrComp);
						if($find){
							$ya=($companys == $companyid)?"selected":"";
							echo "<option value='$companys' $ya> $companys</option>";
						}
					} 
					
					
				
				?>
            </select></td>
            </tr>
          <tr>
            <td height="25"><strong>Division</strong></td>
            <td><select name="divisionid" id="divisionid" onChange="frmTAS.submit();">
              <option value="" >*</option>
              <?php 
				$sqlquery="SELECT * FROM `tbtdivisiona` where `branchfrid`='$companyid'";			  
				$Rquery=sql_query($sqlquery);
				while($data=sql_fetch_array($Rquery)){ 
					$divName=$data['divisionname'];
					$divs=$data['divisionid'].','.$data['divisionname'];
					$ketemu=array_search($divName,$ArrDiv);
					if($ketemu){
						$ya=($divs == $divisionid)?"selected":"";
						echo "<option value='$divs' $ya> $divs</option>";
					}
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
						$deptName=$data['deptname'];
						$depts=$data['deptid'].','.$data['deptname'];
						$ono=array_search($deptName,$ArrDept);
						if($ono){
							$ya=($depts == $deptid)?"selected":"";
							echo "<option value='$depts' $ya> $depts</option>";
						}
					}
				?>
            </select></td>
            </tr>
          <tr>
            <td height="25"><strong>Title</strong></td>
            <td><select name="titleid" id="titleid">
              <option value="" >*</option>
              <?php 
			  		$sqlquery="SELECT * FROM `tbttitlea` where `branchfrid`='$deptid' and `division`='$divisionid' and `companyid`='$companyid'  order by `titleid` asc";
					$Rquery=sql_query($sqlquery);
					while($data=sql_fetch_array($Rquery)){ 
						$titleName=$data['titlename'];
						$titles=$data['titleid'].','.$data['titlename'];
						$wonten=array_search($titleName,$ArrTitle);
						if($wonten){
							$ya=($titles == $titleid)?"selected":"";
							echo "<option value='$titles' $ya> $titles</option>";
						}
					} 
				?>
            </select></td>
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
          </tr>
          <tr>
            <td height="25" style="visibility:hidden">&nbsp;</td>
            <td style="visibility:hidden">&nbsp;</td>
            </tr>
          <tr>
            <td height="5"></td>
            <td></td>
            </tr>
        </table>
      </div></td>
      <td width="731" align="left" style="padding:0"><div style="border:1px solid #CCC; width:580px; overflow:auto">
        <table width="571" border="0" cellspacing="2" cellpadding="2">
          <tr>
            <td height="30" colspan="2" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong> Input Leave Permit </strong></td>
            </tr>
          <tr>
            <td height="5" colspan="2"></td>
            </tr>
          <tr>
            <td width="107" height="25"><strong>Date</strong></td>
            <td width="450"><input type="text" name="datet" id="datet" value="<?php echo $datet;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
              <img src="image/iconCalendar.gif" alt="" width="20" height="20" align="top" onClick="document.getElementById('datet').focus();" onMouseOver="this.style.cursor='pointer'"></td>
            </tr>
          <tr>
            <td height="25"><strong>Code Leave</strong></td>
            <td><select name="select" id="select">
              <?php
      $sqlquery="SELECT * FROM `tbtleavea` order by leaveid";
      $Rquery=sql_query($sqlquery);
      echo"<option value=''></option>";
      while($data=sql_fetch_array($Rquery)){ 
	    $leave=$data['leaveid'].",".$data['leavename'];
        if (strtolower($leaveid) == strtolower($leave)) { $ya="selected";}else{ $ya="";}
		echo "<option value='$leave' $ya> $leave</option>";
      }//end whi
    ?>
            </select></td>
            </tr>
          <tr>
            <td height="25"><strong>During</strong></td>
            <td><input name="during" type="text" id="during" value="<?php echo $during; ?>" size="3" maxlength="3" style="text-align:right" onKeyPress="return NumberOnly(event)">
              days</td>
            </tr>
          <tr>
            <td height="25"><strong>Desc</strong></td>
            <td rowspan="2"><span style="padding-top:5px;padding-bottom:5px;vertical-align:top">
              <textarea name="descr" cols="40" rows="3" id="descr" onKeyUp="update(descr,30);" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea>
            </span></td>
            </tr>
          <tr>
            <td height="25">&nbsp;</td>
            </tr>
          <tr>
            <td height="25">&nbsp;</td>
            <td><input type="submit" name="save" id="save" value="   save   " class="button_add">              &nbsp;&nbsp;</td>
            </tr>
          <tr>
            <td height="5"></td>
            <td></td>
            </tr>
          </table>
      </div></td>
    </tr>
  </table>
  <p><span class="quest">
    <input name="num2" id="num2" type="hidden" value="<?php echo $n;?>">
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <a href="javascript:void();" onClick="checkall();">Check All</a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <a href="javascript:void();" onClick="uncheckall();">UnCheck All</a></span></p>
  <div class="quest">
  <table width="900" border="0" cellpadding="1" cellspacing="1" style="border:1px solid #CCC;">
  <tr style="background:url(images/field.png);">
    <td height="25" align="center" style="font-size:9px"><strong>Setting</strong></td>
    <td width="218" height="25" align="center" style="font-size:9px"><div onClick="window.location='<?php echo $uri; ?>?menu=tbalistleavepermita.php&order=id'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Employee ID</strong>
	<?php 
		if($order=="id") {
			$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?></div>
	</td>
    <td width="285" align="center" style="font-size:9px"><div onClick="window.location='<?php echo $uri; ?>?menu=tbalistleavepermita.php&order=name'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Full Name</strong>
	<?php 
		if($order=="name") {
			$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?></div></td>
    <td width="140" align="center" style="font-size:9px"><div onClick="window.location='<?php echo $uri; ?>?menu=tbalistleavepermita.php&order=date'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Division</strong>
      <?php 
		if($order=="date") {
			$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?></div></td>
    <td width="100" align="center" style="font-size:9px"><div onClick="window.location='<?php echo $uri; ?>?menu=tbalistleavepermita.php&order=during'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Department</strong>
      <?php 
		if($order=="during") {
			$show="<span style='position:absolute'>&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?></div></td>
    </tr>
  <?php
  	$Rlimit=500;
	$page=1;
	$position=($page * $Rlimit)-$Rlimit+1;
	
  	$n=0;
	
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
	
	if(strtolower($keico_username) !='everyone'){
		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
		
		if(!empty($WHERE))$WHERE.=" AND ";
		$WHERE.=" (((".$company.") AND (".$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))) ";
	
	}
	
	
	/*if($order=="id") $ORDER="`tbempinfa`.`empid` DESC, `tbarawdata`.`empid`";
	if($order=="name") $ORDER="`tbarawdata`.`datet` DESC, $SQLNAME";
	if($order=="date") $ORDER="`tbarawdata`.`datet`";
	if($order=="time") $ORDER="`tbarawdata`.`time` DESC";
	if($order=="status") $ORDER="`tbarawdata`.`datet` DESC, `tbarawdata`.`fk`";
	if(!empty($ORDER)){ 
		$ORDER=" ORDER BY ".$ORDER." ".$sort;
	}else{
		$ORDER=" ORDER BY `tbarawdata`.`empid` ASC, `tbarawdata`.`datet` DESC";
	}*/
	// akhir pendifinisian
	
  	$query="select * from `tbempinfa` ";
	if ($WHERE<>"") $query.=" WHERE ".$WHERE;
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
  <td height="30" style="padding:0"><input name="empid<?php echo $n;?>" type="text" id="empid<?php echo $n;?>" readonly value="<?php echo $r['empid'];?>" style="background:#FFF; font-size:9px; width:100%;"></td>
    <td style="padding:0"><input name="name" type="text" id="name" readonly value="<?php echo $name;?>" style="background:#FFF; font-size:9px; width:100%"></td>
    <td style="padding:0"><input name="div<?php echo $n;?>" type="text" id="div<?php echo $n;?>" readonly value="<?php echo $r['divisionid'];?>" style="background:#FFF;font-size:9px; width:100%; text-align:center;"></td>
    <td style="padding:0"><input name="dept<?php echo $n;?>" type="text" id="dept<?php echo $n;?>" readonly value="<?php echo $r['deptid'];?>" style="background:#FFF;font-size:9px; width:100%; text-align:center;"></td>
    </tr>
  <?php
		}
	}
  ?>
</table><input name="num" id="num" type="hidden" value="<?php echo $n;?>">
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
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