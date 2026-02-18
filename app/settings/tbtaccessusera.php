<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbtaccessusera.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Table Access User";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
		
	$id=$_POST["name"];
	$machine=$_POST["machine"];		
	$type=$_POST["type"];
	$byid=$_POST["byid"];	
	$tz1=$_POST["tz1"];
	$tz2=$_POST["tz2"];	
	$tfind=$_POST["tfind"];	
	$count=$_POST["num"];	
	
	if($_POST["save"] || $_POST["delete"]){	
		for($i=1;$i<=$count;$i++){
			if($_POST["chk".$i] == "on") {
				$query="delete from `tbtsys_accessa` where `userid` = '".$_POST["userid".$i]."'";
				sql_query($query);
				if($_POST["save"]){
					$query="insert into `tbtsys_accessa` (`userid`, `nidid`, `leveluser`, `accessbyid`, ";
					$query.="`timezone1`, `timezone2`, `updated`, `username`) values ('".$_POST["userid".$i]."', ";
					$query.="'$machine', '$type', '$byid', '$tz1', '$tz2', '".date("Y-m-d")."', '$keico_username')";
					sql_query($query);
				}
			}
		}
		
		echo "<script language='javascript'>alert('Has been process..');</script>";
	}else if($_POST["save2"] || $_POST["delete2"]){
		$query="select * from `tbempinfa` where (`userid`<>'0' and `userid`<>'') and (`empstsid`='1,Contract' or ";
		$query.="`empstsid`='2,Permanent') order by `userid` asc";
		$mysql=sql_query($query);
		while($r=sql_fetch_array($mysql)){
			$query="delete from `tbtsys_accessa` where `userid` = '".$r["userid"]."'";
			sql_query($query);
			if($_POST["save2"]){
				$query="insert into `tbtsys_accessa` (`userid`, `nidid`, `leveluser`, `accessbyid`, ";
				$query.="`timezone1`, `timezone2`, `updated`, `username`) values ('".$r["userid"]."', '$machine', '$type', ";
				$query.="'$byid', '$tz1', '$tz2', '".date("Y-m-d")."', '$keico_username')";
				sql_query($query);
			}
		}
		
		echo "<script language='javascript'>alert('Has been process..');</script>";
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Table -> TimeZone</title>
<?php echo $grabber; ?>
<script language="javascript">	
	function check1(){
		N=parseInt(document.getElementById("num").value);
		
		for (i=1; i <= N; i++){
			document.getElementById("chk"+i).checked = true;
		}
	}
	
	function uncheck1(){
		N=parseInt(document.getElementById("num").value);
		
		for (i=1; i <= N; i++){
			document.getElementById("chk"+i).checked = false;
		}
	}
</script>
<style type="text/css">
	body{
		font-family:Tahoma, Geneva, sans-serif;
		font-size:11px;
	}
	
	td{
		padding:0;
		font-family:Tahoma, Geneva, sans-serif;
		font-size:10px;
	}
	
	td input, td select{
		font-family:Verdana, Geneva, sans-serif;
		font-size:9px;
	}
	
	input, select{
		font-family:Tahoma, Arial, "Trebuchet MS";
		font-size:11px;
	}
	
	.title{
		font-family:Georgia, "Times New Roman", Times, serif;
		font-size:11px;
		font-weight:bold;
		color:#930;
		text-decoration:underline;
		line-height:25px;
	}
</style>
</head>

<body id="content">
<p class="title_top_content">User Access Athorization</p>
<form name="frmATTS" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtaccessusera.php" method="post">
  <table width="1000" border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td width="55%" valign="top"><table width="300" border="0" cellspacing="2" cellpadding="2">
        <tr>
          <td width="35%" height="27"><strong>Controller</strong></td>
          <td width="156">
          <select name="name" id="name" style="width:100%">
            <?php
				$arrControll=array(1=>"KeicoSF3000", "i-Tech");
				for($i=1;$i<=count($arrControll);$i++){
					$ya=(strtolower($arrControll[$i]) == strtolower($name))?"selected":"";
					echo "<option value='".$arrControll[$i]."' $ya> ".$arrControll[$i]."</option>";	
				}
			?>
          </select></td>
        </tr>
        <tr>
          <td height="27"><strong>Access To</strong></td>
          <td>
          <select name="machine" id="machine" style="width:100%">
            <?php
				$mytext="setting/setip.dat";	
		
				if (file_exists($mytext)){
					$lines=array();
					$myrows=array();
						
					$fh = @fopen($mytext, 'r');
					$theData = @fread($fh, @filesize($mytext));
					@fclose($fh);
						
					if(!empty($theData)){
						$lines=@explode("\n", $theData);
						for ($i=0; $i < count($lines); $i++){
							if(!empty($lines[0])){
								$myrows[$i]=@explode(",", $lines[$i]);
								$ya=(strtolower($myrows[$i][0]) == strtolower($machine))?"selected":"";
								echo "<option value='".$myrows[$i][0]."' $ya> ".$myrows[$i][4]."</option>";	
							}
						}
					}		
				}
			?>
          </select></td>
        </tr>
        <tr>
          <td height="27"><strong>Type</strong></td>
          <td><select name="type" id="type" style="width:100%">
            <?php
				$arrType=array(1=>"User", "Master");
				for($i=1;$i<=count($arrType);$i++){
					$ya=(strtolower($arrType[$i]) == strtolower($type))?"selected":"";
					echo "<option value='".$arrType[$i]."' $ya> ".$arrType[$i]."</option>";	
				}
			?>
          </select></td>
        </tr>
        <tr>
          <td height="27"><strong>Access By ID</strong></td>
          <td><select name="byid" id="byid" style="width:100%">
            <?php
				$arrById=array(1=>"No", "Yes");
				for($i=1;$i<=count($arrById);$i++){
					$ya=(strtolower($arrById[$i]) == strtolower($type))?"selected":"";
					echo "<option value='".$arrById[$i]."' $ya> ".$arrById[$i]."</option>";	
				}
			?>
          </select></td>
        </tr>
        <tr>
          <td height="27"><strong>TimeZone 1</strong></td>
          <td>
          <select name="tz1" id="tz1" style="width:100%">
          <option value=""></option>
            <?php
				$query="select * from `tbttimezonea`";
				$mysql=sql_query($query);
				while($r=sql_fetch_array($mysql)){
					$timezone=substr("000", 0, 3- strlen($r['id'])).$r['id'].":".$r['name'];
					$ya=(strtolower($timezone) == strtolower($tz1))?"selected":"";
					echo "<option value='$timezone' $ya> $timezone</option>";	
				}
			?>
          </select>
          </td>
        </tr>
        <tr>
          <td height="27"><strong>TimeZone 2</strong></td>
          <td>
          <select name="tz2" id="tz2" style="width:100%">
          <option value=""></option>
            <?php
				$query="select * from `tbttimezonea`";
				$mysql=sql_query($query);
				while($r=sql_fetch_array($mysql)){
					$timezone=substr("000", 0, 3 - strlen($r['id'])).$r['id'].":".$r['name'];
					$ya=(strtolower($timezone) == strtolower($tz1))?"selected":"";
					echo "<option value='$timezone' $ya> $timezone</option>";	
				}
			?>
          </select>
          </td>
        </tr>
      </table>
        <br />
        <p><strong>Management Console :</strong></p>
        <div style="height:40px; vertical-align:top">
          <input name="save" type="submit" class="button_add" value="Save">
          <input name="delete" type="submit" class="button_delete" value="Delete">
          <br /><br />
          <input name="save2" type="submit" class="button_add" value="Save All">
          <input name="delete2" type="submit" class="button_delete" value="Delete All"><br/>
			<div style="width:30px; height:30px; background-color:#E8ECFF; margin:10px;"></div>Template is exist
			<div style="width:30px; height:30px; background-color:#FFE8EB; margin:10px;"></div>No Template
        </div></td>
      <td width="379" valign="top">
		<?php
		$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));
	  	$query="select * from `tbempinfa` where (`userid`<>'0' and `userid`<>'') and (`empstsid`='1,Contract' or ";
		$query.="`empstsid`='2,Permanent') and (`companyid`='$companyids') order by `firstname`, `midname`, `lastname` asc";
		$mysql=sql_query($query);
		$num=sql_num_rows($mysql);
		
		if($num > 0){
		?>
        <span style="line-height:27px"><strong>User List</strong></span><br />
        <div style="width:630px; text-align:right"><strong>Find</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input name="tfind" type="text" value="<?php echo $tfind;?>"> <input name="go" type="submit" class="go" value="GO">
        </div>
        <br />
        <div style="overflow:auto; max-height:430px; width:650px">
          <table width="800" border="1" cellspacing="2" cellpadding="2">
            <tr bgcolor="#F2F9FF">
              <td width="35" height="27" align="center">&nbsp;</td>
              <td width="82" align="center"><strong>User ID</strong></td>
              <td width="146" align="center"><strong>Name</strong></td>
              <td width="155" align="center"><strong>Department</strong></td>
              <td width="155" align="center"><strong>Title</strong></td>
              <td width="68" align="center"><strong>Card ID</strong></td>
            </tr>
            <?php
				$n=0;
				while($r=sql_fetch_array($mysql)){
					$s="select * from `tbtsys_accessa` where `userid`='$r[userid]'";
					
					$q=sql_query($s);
					$d=sql_fetch_array($q);
					
					if($d['userid']==""){
						$bgcolor="#FFE8EB";
					}else{
						$bgcolor="#E8ECFF";
					}
					$n++;
	  		?>
            <tr bgcolor="<?php echo $bgcolor;?>" onMouseOver="this.style.cursor='pointer'">
              <td  height="27" align="center"><input name="chk<?php echo $n;?>" id="chk<?php echo $n;?>" type="checkbox"><input name="userid<?php echo $n;?>" type="hidden" value="<?php echo $r['userid'];?>"></td>
              <td style="padding-left:10px;"><?php echo $r['userid'];?><br /></td>
              <td  style="padding-left:10px;"><?php echo $r['firstname'].' '.$r['midname'].' '.$r['lastname'];?><br /></td>
              <td  style="padding-left:10px;"><?php echo $r['deptid'];?><br /></td>
              <td  style="padding-left:10px;"><?php echo $r['titleid'];?><br /></td>
              <td  style="padding-left:10px;"><?php echo $r['cardid'];?><br /></td>
            </tr>
            <?php
		}
	  ?>
          </table>
        </div>
        <br />
        <input name="num" id="num" type="hidden" value="<?php echo $n;?>">
        <input name="check" type="button" value="   Check All   " onClick="check1();">
        <input name="uncheck" type="button" value="  UnCheck All  " onClick="uncheck1();">
		
        <?php
		}
	?></td>
	
    </tr>
  </table>
</form>
<?php
	$outz1="";
	$query="select * from `tbttimezonea`";
	$mysql=sql_query($query);
	while($r=sql_fetch_array($mysql)){
		$timezone=substr("000", 0, 3- strlen($r['id'])).$r['id'].":".$r['name'];
		$ya=(strtolower($timezone) == strtolower($tz1))?"selected":"";
		$outz1.="<option value=\"$timezone\" $ya>$timezone</option>";	
	}
	
	$out1="";
	$arrType=array(1=>"User", "Master");
	for($i=1; $i <= count($arrType); $i++){
		$out1.="<option value=\"".$arrType[$i]."\"> ".$arrType[$i]."</option>";	
	}
	
	$out2="";
	$arrType=array("3" => "Supervisor", "2" => "Admin", "1" => "Enroller", "4" => "User");
	foreach($arrType as $key => $val){
		$out2.="<option value=\"".$key."\"> ".$val."</option>";	
	}
?>
<script>
	$(document).ready(function(e) {
        $("select[name='name']").change(function(){
			var val=$("select[name='name']").val().toLowerCase();
			
			if(val == "keicosf3000"){
				$("#byid").val('No');
				$("#type").html('<?php echo $out1; ?>');
				$("#tz1").html('<?php echo $outz1; ?>');
				$("#tz2").html('<?php echo $outz1; ?>');
				$("#tz1").removeAttr("disabled");
				$("#tz2").removeAttr("disabled");
				$("#byid").removeAttr("disabled");
			} else if(val == "i-tech") {
				$("#type").html('<?php echo $out2; ?>');
				$("#tz1").html('');
				$("#tz2").html('');
				$("#tz1").attr("disabled", "disabled");
				$("#tz2").attr("disabled", "disabled");
				$("#byid").attr("disabled", "disabled");
			}
		});
    });
</script>
</body>
</html>