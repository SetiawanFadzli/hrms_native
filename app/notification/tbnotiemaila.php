<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	require "function_file/function_paging.php";
	// require_once "common/function/phpmailer/PHPMailerAutoload.php";
	require_once "swiftmailer-5.x/lib/swift_required.php";
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	// echo decrypt("1NnK28ronJec");
	getSystem();
	
	$valuemenu="tbnotiemaila.php";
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
		header("location:".$uri."?menu=tbnotiemaila.php");
		exit;
	}

	$emailfrom=$_POST['emailfrom'];
	$subject=$_POST['subject'];
	$name=$_POST['name'];
	$messages=$_POST['messages'];
	$num=$_POST['num'];
	
	$to="";
	for ($i=1;$i<=$num;$i++) {
		$chk[$i]=$_POST["chk".$i];
		//echo "A".$chk[$i];
		$email[$i]=$_POST["email".$i];
		if ($chk[$i]=="on") {
			if ($to<>""){$to.=",";}
			$to.="".$email[$i]."";
		}
	}
	
	if (!empty($emailfrom)) {
		$sqlquery="SELECT * FROM `tbnotihosta` WHERE `tbnotihosta`.`emailfrom` = '$emailfrom'";
		//$sqlquery_sql="SELECT * FROM `tbnotihosta` WHERE `tbnotihosta`.`emailfrom` = '$emailfrom'"; 
		$Rquery=sql_query($sqlquery, $sqlquery_sql);
		
		while($data=sql_fetch_array($Rquery)){ 
			$availabledata = 1;
			$host = $data['host'];
			$port = $data['port'];
			$password=decrypt($data['password']);
			$fromhost = $data['name'];
		} 
		
		if ($availabledata==1 && !empty($subject) && !empty($messages) && $_POST["send"]) {
			send_email();
		}else{
			echo "You still send a blank message or uncomplete information <br />Please complete data needed";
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
		setMyCookies("emailcookies", $_GET["id"]);
		echo "<script language='javascript'>window.location='".$uri."?menu=tbnotiemaila.php'</script>";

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
	
	function send_email() {
		global $keico_username; global $fromhost; global $subject; global $messages; global $to;
		global $emailfrom; global $password; global $host; global $port;
		
		
		
		$transport = Swift_SmtpTransport::newInstance("smtp.gmail.com", 465, "ssl")
		->setUsername($emailfrom)
		->setPassword($password);

		$mailer = Swift_Mailer::newInstance($transport);
		
		
		
		$receiver=array();
		$receiver = explode(",",$to);
		
		for($a=0;$a<=count($receiver)-1;$a++){ 
		 
			$message = Swift_Message::newInstance("Test Subject")
			->setFrom(array($emailfrom => 'EMI Persero'))
			->setTo(array($receiver[$a]))
			->setBody($messages);

			$result = $mailer->send($message);
		}
		
		/*$message = Swift_Message::newInstance("Test Subject")
		->setFrom(array($emailfrom => 'EMI Persero'))
		->setTo(array("setiawanFadzli@gmail.com"))
		->setBody('This is a test mail.');

		$result = $mailer->send($message);*/

		var_dump($result); // ini value nya 1 kalo kekirim
		
		/*$receiver=array();
		$from = $emailfrom;
        //$to = "satria_priatna@yahoo.com,hastings_mitratama@yahoo.com,yanti_lina@yahoo.com";
        $subject = "[KEICO HRMS] ".$subject;
        $body = $messages;

		// echo "Send to : ".$to."<BR><BR>";
	
	    $host = "ssl://smtp.gmail.com";
        $port = "465";
        $username = $emailfrom;  //<> give errors
        $password = $password;

        $headers = array ('From' => $from,
          'To' => $to,
          'Subject' => $subject);
        $smtp = Mail::factory('smtp',
          array ('host' => $host,
            'port' => $port,
            'auth' => true,
            'username' => $username,
            'password' => $password));

        $mail = $smtp->send($to, $headers, $body);

        if (PEAR::isError($mail)) {
			echo("<p>" . $mail->getMessage() . "</p>");
        } else {
			echo("<p>Message successfully sent!</p>");
        }
		/* $hosting = explode("://",$host);
		 $receiver = explode(",",$to);
		 for($a=0;$a<=count($receiver)-1;$a++){ 
			 $smtp = new PHPMailer(); // membuat objek baru
			 $smtp->isSMTP(); // enable smtp
			 //$smtp->SMTPDebug = 1; //debugging, 1=error dan pesan, 2=hanya pesan
			 $smtp->SMTPAuth = true; // enable autentifikasi
			 $smtp->SMTPKeepAlive = true; //koneksi SMTP tidak akan close setelah setiap email terkirim, mengurangi overhead SMTP
			 $smtp->Debugoutput = 'html';
			 $smtp->SMTPSecure = $hosting[0];
			 $smtp->Host = $hosting[1] ;
			 $smtp->Port = $port;
			 $smtp->isHTML(true);
			 $smtp->Username = $username;
			 $smtp->Password = $password;
			 $smtp->setFrom($from);
			 $smtp->Subject=$subject;
			 $smtp->Body=$body;
			 
			 $smtp->AddAddress($receiver[$a],"Receiver");
			 
			 if(!$smtp->Send()){
				echo " Email tidak terkirim : ".$smtp->ErrorInfo."<BR>";
			 }else{
				echo " Email terkirim ke : ".$receiver[$a]."<BR>"; 
			 }
			 
		 	// Clear all addresses for next loop
      	 	$smtp->clearAddresses();
		 }*/
	}
?>

<html>
<head>
<title>Tabel -> Department</title>
<?php echo $grabber; ?>
<script type = "text/javascript" language="javascript">		
	function tanyasave(){
  		if(confirm("Do yo want to sending data ?")){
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
</script>
</head>

<body>
<p class="title_top_content" >Send Email</p>
<form method="POST" name="frmTable" action="<?php echo $uri; ?>?menu=tbnotiemaila.php&action=change">
  <div style="clear:both; height:10px;">
  <table width="899" border="0" cellspacing="2" cellpadding="2">
        <tr>
          <td width="118" height="27"><strong>Email from :</strong></td>
          <td><label for="emailfrom"></label>
            <select name="emailfrom" id="emailfrom">
              <?php 
			$sqlquery="SELECT DISTINCT `emailfrom` FROM `tbnotihosta` ";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				echo "<option value='".$data['emailfrom']."' > ".$data['emailfrom']."</option>";
			} 
		?>
          </select></td>
          <td align="right"><span class="asADS">
          <input type="submit" name="send" value="Send" onClick="return tanyasave()" id="send" class="button_add">
          <input type="submit" name="reload2" value="Reload" class="button_other">
          </span></td>
        </tr>
        <tr>
          <td height="27"><strong>User Name:</strong></td>
          <td colspan="2"><span style="vertical-align:top;color:#F00000">
            <input name="name" type="text" id="name" value="<?php echo $keico_username;?>" size="40" readonly />
          </span></td>
        </tr>
        <tr>
          <td height="27"><strong> Subject :</strong></td>
          <td colspan="2"><input name="subject" id="subject" type="text" value="<?php echo $subject;?>" size="40" /></td>
        </tr>
        <tr>
          <td height="27" valign="top"><strong>Messages :</strong></td>
          <td colspan="2"><textarea name="messages" cols="60" id="messages"><?php echo $messages;?></textarea></td>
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
      <td width="486" height="27" align="left" style="padding:0"><span onClick="checkall();" onMouseOver="this.style.cursor='pointer';"><img src="image/check.jpg" align="absmiddle" style="width: 16px; height: 16px;" /> &nbsp; Check All</span> &nbsp;  &nbsp; <span onClick="checkall();" onMouseOver="this.style.cursor='pointer';"><img src="image/uncheck.gif" align="absmiddle" style="width: 15px; height: 15px;" /> &nbsp; Uncheck All</span></td>
      <td width="386" height="27" align="right" style="padding:0"><strong>Find</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <input name="tfind" type="text" onKeyPress="return NotCharSpecial(event)" value="<?php echo $tfind;?>">
        <input name="go" type="submit" value="  GO  " class="go"></td>
    </tr>
  </table>
  <div class="quest">
    <table width="900" border="1" cellpadding="2" cellspacing="5" style="border-collapse: collapse;">
      <tr style="background:url(images/field.png);">
        <td width="50" height="25" align="center" style="font-size:9px"><strong>Setting</strong></td>
        <td height="25" align="center" style="font-size:9px"><div onClick="window.location='<?php echo $uri; ?>?menu=tbnotiemaila.php&order=id'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Full Name</strong>
            <?php 
		if($order=="name") {
			$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?>
        </div></td>
        <td width="136" align="center" style="font-size:9px"><div onClick="window.location='<?php echo $uri; ?>?menu=tbnotiemaila.php&order=name'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Email Address</strong>
          <?php 
		if($order=="id") {
			$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?>
        </div></td>
        <td width="108" align="center" style="font-size:9px"><div onClick="window.location='<?php echo $uri; ?>?menu=tbnotiemaila.php&order=position'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Position</strong>
          <?php 
		if($order=="position") {
			$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?>
        </div></td>
        <td width="156" align="center" style="font-size:9px"><div onClick="window.location='<?php echo $uri; ?>?menu=tbnotiemaila.php&order=division'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Division</strong>
          <?php 
		if($order=="division") {
			$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?>
        </div></td>
        <td width="156" align="center" style="font-size:9px"><div onClick="window.location='<?php echo $uri; ?>?menu=tbnotiemaila.php&order=department'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Department</strong>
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
  	$Rlimit=$_REQUEST["limits"];
	if(empty($Rlimit)) $Rlimit=15;
	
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
	
	$SQLNAME="CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`)";
	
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
		$ORDER=" ORDER BY `tbempinfa`.`email` DESC";
	}
	// akhir pendifinisian
	
  	$query="select *, CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`) ";
	$query.="As `fullname` from ".$FROM." where ".$WHERE.$ORDER;
	$query2=convert_query($query, 1);
	
	$mysql=sql_query($query, $query2);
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
        <td height="30" style="padding: 5px;"><input name="name2" type="text" id="name2" size="35" readonly value="<?php echo $name;?>" style="background:none; border: none;  width:100%; <?php echo $warna;?>"></td>
        <td style="padding: 5px;"><input name="email<?php echo $n;?>" type="text" id="email<?php echo $n;?>" size="30" readonly value="<?php echo $r['email'];?>" style="background:none; border: none;  width:100%; <?php echo $warna;?>"></td>
        <td style="padding: 5px;"><input name="positionid" type="text" id="positionid" size="28" readonly value="<?php echo $positionid;?>" style="background:none; border: none; width:100%; <?php echo $warna;?>"></td>
        <td style="padding: 5px;"><input name="divisionid" type="text" id="divisionid" size="40" readonly value="<?php echo $division;?>" style="background:none; border: none; width:100%; <?php echo $warna;?> <?php if($division =="===All Branch===") echo "text-align:center"?>"></td>
        <td style="padding: 5px;"><input name="deptid" type="text" id="deptid" size="40" readonly value="<?php echo $dept;?>" style="background:none; border: none; width:100%; <?php echo $warna;?> <?php if($dept =="===All Branch===") echo "text-align:center"?>"></td>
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