<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	require "function_file/function_paging.php";
	require_once "Mail.php";

	getSystem();
	
	$valuemenu="tbnotistslista.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Table Email Host";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	if(strtolower($keico_username) == "everyone"){
		setMyCookies("emailcookies", getMyCookies("keico_email"));
		header("location:".$uri."?menu=tbnotistsa.php");
		exit;
	}

	
	if ($_POST['notification']!="") {
		$sent=$_POST['sent'];
		$sendsts=$_POST['sendsts'];
		$name=$_POST['name'];
		$codeid=$_POST['codeid'];
		$notification=$_POST['notification'];
		$messages=$_POST['messages'];
		$emailfrom=$_POST['emailfrom'];
		$empids=$_POST['empids'];
		$dateexecuted=$_POST['datepicker'];
		$datepicker=$_POST['datepicker'];
		$num=$_POST['num'];
		$subject=$_POST['subject'];
		$empid=$_POST['empid'];
		$identic=$_POST['identic'];
	
		$to="";
		for ($i=1;$i<=$num;$i++) {
			$chk[$i]=$_POST["chk".$i];
			//echo "A".$chk[$i];
			$email[$i]=$_POST["email".$i];
			if ($chk[$i]=="on") {
				if ($to<>""){$to.=",";}
				$to.=$email[$i];
			}//if ($chk[$i]=="on") {
		}//for ($i=1;$i<=$num;$i++) ...
	}else{
		if (getMyCookies("identiccookies")!=""){
			$empid=getMyCookies("empidcookies");
			$identic=getMyCookies("identiccookies");
			$subject=getMyCookies("subjectcookies");
			//echo $empid." ".$identic." ".$subject;
			
			$myquery="select * from `tbnotisenda` WHERE `empid`='$empid' AND `identic`='$identic' AND `subject`='$subject'";
			//echo $myquery."<BR>";
			$mysql=sql_query($myquery);
			while($r=sql_fetch_array($mysql)){
				$sent=$r['sent'];
				$sendsts=$r['sendsts'];
				$name=$r['name'];
				$codeid=$r['codeid'];
				$notification=$r['notification'];
				$messages=$r['messages'];
				$emailfrom=$r['emailfrom'];
				$empids=$r['empids'];
				$dateexecuted=$r['dateexecuted'];
				$datepicker=$dateexecuted;
			}
						
		}
	}//if ($_POST['notification']!="...

	if($_POST["update"]){
		$query="SELECT count(*) as ttl FROM `tbnotisenda` WHERE `empid`='$empid' AND `identic`='$identic' ";
		$query.=" AND `subject`='$subject'";
		//echo $query."<BR>";
		$mysql=sql_query($query);
		$data=sql_fetch_array($mysql);
		if ($data["ttl"]>0){
			$query1="UPDATE `tbnotisenda` SET `sent`='$sent',`emailfrom`='$emailfrom',`dateexecuted`='$dateexecuted' ";
			$query1.=" WHERE `empid`='$empid' AND `identic`='$identic' AND `subject`='$subject'";
			//echo $query1;
			$mysql1=sql_query($query1);
			echo "<script language='javascript'>window.location='tbnotistslista.php'</script>";

		}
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
		
	if($_GET["action"]=="edit"){
		//setMyCookies("emailcookies", $_GET["id"]);
		/*echo "<script language='javascript'>window.location='tbnotistslista.php'</script>";*/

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
		clearMyCookies("emailcookies");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
	
?>

<html>
<head>
<title>Tabel -> Department</title>
<?php echo $grabber; ?>
<script language="javascript" type="text/javascript">


	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datepicker2" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker2" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datepicker3" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker3" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datepicker4" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker4" ).datepicker( "option", "showAnim", "slideDown" );
	});

	function tanyasave(){
  		if(confirm("Do yo want to update data ?")){
			return validData();
		}else{			
			return false;
		}
	}
	
	function validData(){
		var a=document.getElementById("emailfrom").value;	
		var b=document.getElementById("host").value;		
		var c=document.getElementById("port").value;
		var c=document.getElementById("name").value;
		
		if(a.replace(" ","")=="" || b.replace(" ","")=="" || c.replace(" ","")=="" || d.replace(" ","")==""){
			alert ("Require data is empty...");
			return false;
		}
	}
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
		if(document.getElementById("chk"+i).disabled == false){
			document.getElementById("chk"+i).checked = true;
		}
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
			document.forms["frmEMP"].action='<?php echo $uri; ?>?menu=tbnotistsa.php&action=delete'; 
			document.forms["frmEMP"].submit();
		}
	}
}

</script>
</head>

<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">E-MAIL STATUS</div>
<form method="POST" name="frmTable" action="<?php echo $uri; ?>?menu=tbnotistsa.php&action=change">
  <div style="clear:both; height:10px;">
  <table width="899" border="0" cellspacing="2" cellpadding="2">
        <tr>
          <td height="30" colspan="4" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>E-MAIL STATUS</strong></td>
        </tr>
        <tr>
          <td height="27">Notification :</td>
          <td colspan="2"><input name="notification" type="text" id="notification" style="background:#FFF" readonly value="<?php echo $notification;?>" size="40"  /></td>
          <td width="170" align="right"><span class="asADS">
            <input type="submit" name="update" value="  update " onClick="return tanyasave()" id="update" class="button_add">
          <input type="submit" name="reload2" value="  reload  " class="go">
          </span></td>
        </tr>
        <tr>
          <td height="27">Status :</td>
          <td colspan="3"><select name="sent" id="sent">
            <?php 
			for ($i=0;$i<=1;$i++){
				$ya=($sent==$i?"selected":"");
				echo "<option value='$i' $ya> $i</option>";
			} 
		?>
          </select>
          <input name="sendsts" type="text" id="sendsts" style="background:#FFF" readonly value="<?php echo $sendsts ;?>" size="30" /></td>
        </tr>
        <tr>
          <td height="27">Sending Date :</td>
          <td colspan="3"><input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
            <img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top"></td>
        </tr>
        <tr>
          <td width="128" height="27"><strong>Email From :</strong></td>
          <td colspan="3"><label for="emailfrom"></label>
            <select name="emailfrom" id="emailfrom">
              <?php 
			$sqlquery="SELECT DISTINCT `emailfrom` FROM `tbnotihosta`";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$ya=($emailfrom==$data['emailfrom']?"selected":"");
				echo "<option value='".$data['emailfrom']."' $ya> ".$data['emailfrom']."</option>";
			} 
		?>
          </select></td>
        </tr>
        <tr>
          <td height="27">Send to :</td>
          <td colspan="3"><textarea name="empids" cols="60" id="empids" style="background:#FFF" readonly><?php echo $empids;?></textarea></td>
        </tr>
        <tr>
          <td height="27"><strong> Subject :</strong></td>
          <td colspan="3"><input name="subject" type="text" id="subject" style="background:#FFF" readonly value="<?php echo $subject;?>" size="40" /></td>
      </tr>
        <tr>
          <td height="27" valign="top">Messages :</td>
          <td colspan="3"><textarea name="messages" cols="60" id="messages" style="background:#FFF" readonly><?php echo $messages;?></textarea></td>
      </tr>
        <tr>
          <td height="27" valign="top">Add Info :</td>
          <td width="66">Emp id :         </td>
          <td width="509"><input name="empid" type="text" id="empid" style="background:#FFF" readonly value="<?php echo $empid;?>" size="40" /></td>
          <td>&nbsp;</td>
        </tr>
        <tr>
          <td height="27" valign="top">&nbsp;</td>
          <td>Name :</td>
          <td><input name="name" type="text" id="name" style="background:#FFF" readonly value="<?php echo $name;?>" size="40" />
          <input name="identic" id="identic" type="hidden" value="<?php echo $identic;?>"></td>
          <td>&nbsp;</td>
        </tr>
    </table>
  <p>
      <?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>
</p>
  <table width="900" border="0" cellspacing="2" cellpadding="2">
    <tr>
      <td width="8" height="18" align="left" style="padding:0">&nbsp;</td>
      <td height="18" colspan="2" align="left" style="padding:0">Email to :</td>
    </tr>
    <tr>
      <td height="27" align="left" style="padding:0">&nbsp;</td>
      <td width="486" height="27" align="left" style="padding:0"><a href="javascript:void();" onClick="checkall();">Check All</a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <a href="javascript:void();" onClick="uncheckall();">UnCheck All</a></td>
      <td width="386" height="27" align="right" style="padding:0"><strong>Find</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <input name="tfind" type="text" onKeyPress="return NotCharSpecial(event)" value="<?php echo $tfind;?>">
        <input name="go" type="submit" value="  GO  "></td>
    </tr>
  </table>
  <div class="quest">
    <table width="900" border="0" cellpadding="1" cellspacing="1" style="border:1px solid #CCC;">
      <tr style="background:url(images/field.png); text-align:center;">
        <td height="25" align="center" style="font-size:9px"><strong>Setting</strong></td>
        <td width="116" height="25" align="center" style="font-size:9px"><div onClick="window.location='<?php echo $uri; ?>?menu=tbnotistsa.php&order=id'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Full Name</strong>
            <?php 
		if($order=="name") {
			$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?>
        </div></td>
        <td width="136" align="center" style="font-size:9px"><div onClick="window.location='<?php echo $uri; ?>?menu=tbnotistsa.php&order=name'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Email Address</strong>
          <?php 
		if($order=="id") {
			$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?>
        </div></td>
        <td width="108" align="center" style="font-size:9px"><div onClick="window.location='<?php echo $uri; ?>?menu=tbnotistsa.php&order=position'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Position</strong>
          <?php 
		if($order=="position") {
			$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?>
        </div></td>
        <td width="156" align="center" style="font-size:9px"><div onClick="window.location='<?php echo $uri; ?>?menu=tbnotistsa.php&order=division'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Division</strong>
          <?php 
		if($order=="division") {
			$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?>
        </div></td>
        <td width="156" align="center" style="font-size:9px"><div onClick="window.location='<?php echo $uri; ?>?menu=tbnotistsa.php&order=department'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Department</strong>
          <?php 
		if($order=="department") {
			$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?>
        </div></td>
      </tr>
      <?php
  	$Rlimit=1500;
	
	$position=($page * $Rlimit)-$Rlimit+1;
	
  	$n=0;
	$sqlquery="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username' LIMIT 1";
	$sqlquery_sql="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username'";
	$Rquery=sql_query($sqlquery, $sqlquery_sql);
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
	
	$arrPos=array(1=>"CEO,Director", "GM,General Manager", "MGR,Manager", "SPV,Supervisor", "STF,Staff");
	for($i=1;$i<=count($arrPos);$i++){ 
		if ($i > 1) {$pos=$pos." OR ";}
		$pos=$pos." `tbempinfa`.`positionid` LIKE '%".$arrPos[$i]."%'";
	}
	
	// Pendifinisian variable pencarian	
	$FROM="`tbempinfa`";	
	
	$SQLNAME="CONCAT(`tbempinfa`.`firstname`, RTRIM(CONCAT(' ', `tbempinfa`.`midname`)), RTRIM(CONCAT(' ', `tbempinfa`.`lastname`)))";
	
	//echo $division." dept ".$dept." title ".$title." pos ".$position."<br>";
	if ($viewallemployee=="c" && (strtolower($keico_username) == "admin")){
	  	$WHERE="`tbempinfa`.`email` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%'";
	} else if (($viewnotcomplete=="c") && ($viewallemployee!="c")){
	  	$WHERE="(`tbempinfa`.`companyid`='' OR `tbempinfa`.`divisionid`='' OR `tbempinfa`.`deptid`='' ";
		$WHERE.="OR `tbempinfa`.`positionid`<>'' OR `tbempinfa`.`titleid`='' OR ((".$company.") AND (";
		$WHERE.=$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))) AND (";
		$WHERE.="`tbempinfa`.`email` LIKE '%$tfind%' OR `".$SQLNAME." LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%')";
	} else if (($viewnotcomplete=="c") && ($viewallemployee=="c")){		
		$WHERE="(`tbempinfa`.`companyid`='' OR `tbempinfa`.`divisionid`='' OR `tbempinfa`.`deptid`='' ";
		$WHERE.="OR `tbempinfa`.`positionid`<>'' OR `tbempinfa`.`titleid`='' OR ((".$company.") AND (";
		$WHERE.=$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))) AND (";
		$WHERE.="`tbempinfa`.`email` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%')";
	}else{		
	  	$WHERE="(((".$company.") AND (".$division.") AND (".$dept.") AND (".$title.") AND (".$position."))) ";
		$WHERE.="AND (`tbempinfa`.`email` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%')";
	}
	
		
	if($order=="id") $ORDER="`tbempinfa`.`email`";
	if($order=="name") $ORDER="`fullname`";
	if($order=="position") $ORDER="`tbempinfa`.`positionid`";
	if($order=="division") $ORDER="`tbempinfa`.`divisionid`";
	if($order=="department") $ORDER="`tbempinfa`.`deptid`";
	
	if(!empty($ORDER)){ 
		$ORDER=" ORDER BY ".$ORDER." ".$sort;
	}else{
		$ORDER=" ORDER BY `tbempinfa`.`email` ASC";
	}
	// akhir pendifinisian
	
  	$query="select *, CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`) ";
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
			
			$name=$r['firstname'];
			$name.=(!empty($r['midname']))?" ".$r['midname']:"";
			$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
			
			$positions=@explode(",", $r['positionid']);
			$divisions=@explode(",", $r['divisionid']);
			$depts=@explode(",", $r['deptid']);
			
			$positionid=$positions[1];
			
			if(strtolower($positionid) == "director" || strtolower($positionid)=="general manager" ){
				$division="===All Branch===";
				$dept="===All Branch===";
			}else{
				$division=$divisions[1];
				$dept=$depts[1];
			}
			
			$email=$r['email'];
			$Rquery="SELECT `tbempinfa`.`email` FROM `tbempinfa` WHERE `email`='$email' AND `email`<>''";
			$Rmysql=sql_query($Rquery);
			$num=sql_num_rows($Rmysql);
			$ya=($num>0)?"":"disabled";
			
			if ($chk[$n]=="on") {
				$ya.=" checked";
			}
			
  ?>
      <tr onMouseOver="changeBG('bg<?php echo $n;?>', '1')" onMouseOut="changeBG('bg<?php echo $n;?>', '0')" id="bg<?php echo $n;?>">
        <td height="30" align="center" style="padding:0"><input type="checkbox" name="chk<?php echo $n;?>" id="chk<?php echo $n;?>" <?php echo $ya ?>></td>
        <td height="30" style="padding:0"><input name="name2" type="text" id="name2" size="35" readonly value="<?php echo $name;?>" style="background:#FFF;  width:100%; <?php echo $warna;?>"></td>
        <td style="padding:0"><input name="email<?php echo $n;?>" type="text" id="email<?php echo $n;?>" size="30" readonly value="<?php echo $r['email'];?>" style="background:#FFF;  width:100%; <?php echo $warna;?>"></td>
        <td style="padding:0"><input name="positionid" type="text" id="positionid" size="28" readonly value="<?php echo $positionid;?>" style="background:#FFF; width:100%; <?php echo $warna;?>"></td>
        <td style="padding:0"><input name="divisionid" type="text" id="divisionid" size="40" readonly value="<?php echo $division;?>" style="background:#FFF; width:100%; <?php echo $warna;?> <?php if($division =="===All Branch===") echo "text-align:center"?>"></td>
        <td style="padding:0"><input name="deptid" type="text" id="deptid" size="40" readonly value="<?php echo $dept;?>" style="background:#FFF; width:100%; <?php echo $warna;?> <?php if($dept =="===All Branch===") echo "text-align:center"?>"></td>
      </tr>
      <?php
		}
	}
  ?>
  </table>
    <p>
      <input name="num" id="num" type="hidden" value="<?php echo $n;?>">
      <br />
    </p>
</div>
  <?php	
	$Rcount=sql_num_rows($mysql);
	$Rpages=ceil($Rcount/$Rlimit);	
	$PagingPage=new PagingPage107(intval($Rcount), intval($Rpages), intval($page));
	$PagingPage->PrintLinkPage();
?>
  <p><br />
    </p>
  </div>
</form>
</body>
</html>