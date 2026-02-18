<?php
	include "function_file/function_getsys.php";
	getSystem();	
	
	$type="praeval";
	$valuemenu="tbtrapraevalattendeea.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Training Attendee";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$username=getMyCookies("keico_username");
	
	$now=date('Y-m-d H:i:s');
	
	$name="";
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$sql=sql_query($query);
	$r=sql_fetch_array($sql);
	$name=$r['firstname'];
	$name.=(empty($r['midname']))?"":" ".$r['midname'];
	$name.=(empty($r['lastname']))?"":" ".$r['lastname'];
		
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
		
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$page=1;
	}
	
	if($_POST["delete"]){
		$empid=$_POST["empid"];
		$norequest=$_POST["norequest"];
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$query="delete from `tbtraevalattendeea` where `empid`='$empid' and `norequest`='$norequest' and `type`='praeval'";
				
			$hasil=sql_query($query);
			
			if ($hasil){ 
				Log_User("Delete", $hal, $norequest." | ".$empid);
				$msg="Delete process success..";
			}else{
				$msg="Delete process fail..";
			}
		}else{
			$msg="You don't have access to delete data..";
		}
	}else if($_POST["save"]){
		$empid=$_POST["empid"];
		$name=$_POST["name"];
		$norequest=$_POST["norequest"];
		$topic=$_POST["topic"];
		$postn=$_POST["postn"];
		
		for($i=0; $i<$postn; $i++){
			if($i!=0){ $list.="^"; $list2.=","; $list3.="^";}
			$list.=$_POST["p1".$i];
			$list2.=(empty($_POST["p2".$i]))?1:$_POST["p2".$i];
			$list3.=$_POST["p3".$i];
		}
		
		$query="select * from `tbtraevalattendeea` where `empid`='$empid' and `norequest`='$norequest' and `type`='praeval'";
		$sql=sql_query($query);
		$r=sql_fetch_array($sql);
		
		if($r){
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
				
			if ($authorized==1){
				$query="update `tbtraevalattendeea` set `topic`='$topic', `name`='$name', `descrpra`='$list', `eval_levelpra`='$list2', ";
				$query.="`commentspra`='$list3', `updated`='$now', `username`='$keico_username' where `empid`='$empid' and `norequest`='$norequest'";
				$aktif=1;
			}else{
				$msg="You don't have access to write data..";
			}
			
		}else{
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
				
			if ($authorized==1){
				$query="insert into `tbtraevalattendeea` (`norequest`, `topic`, `empid`, `name`, `descrpra`, `eval_levelpra`, `commentspra`, ";
				$query.="`updated`, `username`,`type`) values ('$norequest', '$topic', '$empid', '$name', '$list', '$list2', '$list3', '$now', ";
				$query.="'$keico_username','praeval')";
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";
			}
		}
		
		$hasil=sql_query($query);
		
		if ($hasil){ 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $norequest." | ".$empid);
				}else{
					Log_User("Update", $hal, $norequest." | ".$empid);
				}
				
				$msg="Save process success..";
			}
		}else{
			if(empty($msg)){$msg="Save process fail..";}
		}	
		
		$p1=@explode("^", $list);
		$p2=@explode(",", $list2);
		$p3=@explode("^", $list3);
		
	}else if($_POST["clear"]){
		clear();
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];
		$query="select * from `tbempinfa` where `empid`='$empid'";
		$sql=sql_query($query);
		$r=sql_fetch_array($sql);
		$name=$r['firstname'];
		$name.=(empty($r['midname']))?" ".$r['midname']:"";
		$name.=(empty($r['lastname']))?" ".$r['lastname']:"";
	}else if(strtolower($_GET["action"]) == "selectrequest"){
		$empid=$_POST["empid"];
		$name=$_POST["name"];
		$norequest=$_POST["norequest"];
		$postn=$_POST["postn"];
		$query="select * from `tbtrarequesta` where `norequest`='$norequest'";
		$sql=sql_query($query);
		$r=sql_fetch_array($sql);
		$topic=$r['topic'];
		$query="select * from `tbtraevalattendeea` where `empid` = '$empid' and `norequest`='$norequest' and `type`='praeval'";
		$sql=sql_query($query);
		$r=sql_fetch_array($sql);
		$p1=@explode("^", $r['descrpra']);
		$p2=@explode(",", $r['eval_levelpra']);
		$p3=@explode("^", $r['commentspra']);
	}
	
	function clear(){
		global $norequest;
		global $name;
		global $empid;
		global $topic;
		global $p1;
		global $p2;
		global $p3;
		
		$norequest="";
		$name="";
		$empid="";
		$topic="";
		$p1=array();
		$p2=array();
		$p3=array();
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Training -> Training Pre-Evaluation</title>
<?php echo $grabber; ?>
<script language="javascript">
	function changeValue(varID, varID2){
		var valueID=document.getElementById(varID2).value;	
		document.getElementById(varID).value=valueID;
	}
	
	function changeValue2(varID, varID2, charLoop, myChar, arrOBJ){
		var valueID=document.getElementById(varID2).value;	
		var charValue="";
		
		for (i=0;i<charLoop;i++){
			if(i==myChar){
				charValue+=valueID;
			}else{
				charValue+=document.getElementById(arrOBJ + i).value;
			}
		}
		
		document.getElementById(varID).value=charValue;
	}
	
	function tanyadel(){
  		var empid=document.getElementById("empid").value.replace(" ","");
  		var norequest=document.getElementById("norequest").value.replace(" ","");
  
		if (empid!="" || norequest!=""){
			if(confirm("Do yo want delete this data ?")){
				return true;
			}else{
				return false;
			}
		}else{
			return false;
		}
	}
	
	function tanyasave(){
  		var empid=document.getElementById("empid").value.replace(" ","");
  		var norequest=document.getElementById("norequest").value.replace(" ","");
  		
		if(confirm("Do yo want to save this data ?")){
			if (empid!="" || norequest!=""){
				return true;
			}else{
				alert('Required is empty..');
				return false;
			}
		}else{			
			return false;
		}
	}
	
	function showWait(){
		var wait=document.getElementById("wait").style;
		var content=document.getElementById("content").style;
		var container=document.getElementById("container").style;
		wait.visibility="block";
		wait.top="75px";
		content.display="none";
		container.display="none";
	}
	
	function showDefault(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP").style.display="none";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.display="none";	
		document.getElementById("srcEMP").style.display="block";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
</script>
</head>

<body <?php echo $load;?>>
<p class="title_top_content">Training Pre-Evaluation</p>
<form action="<?php echo $uri; ?>?menu=tbtrapraevalattendeea.php" method="post" name="frmTRA">
<div id="container">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="4" class="title_in_box1">Sorting Method</td>
      </tr>
      <tr>
        <td height="5" colspan="4"></td>
      </tr>
      <tr>
        <td height="27" valign="top" style="padding:0">
        <table width="100%" border="0" cellspacing="2" cellpadding="2">
          <tr>
            <td width="130"><strong>Attendee :</strong></td>
            <td width="250">&nbsp;</td>
            <td width="130"><strong>Training :</strong></td>
            <td>&nbsp;</td>
          </tr>
          <tr>
            <td><strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Employee ID</strong></td>
            <td>
            <input name="empid" type="text" id="empid" size="18" readonly value="<?php echo $empid;?>">
            <?php if(strtolower($username)<>"everyone"){?>
            <input type="button" name="searchemp" id="search" value="search" onClick="showFind()"> 
            <span style="position:absolute;color:#F00000">&nbsp;&nbsp;&nbsp;*</span><?php } ?>
            </td>
            <td><strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Request Number</strong></td>
            <td>
            <select name="norequest" id="norequest" onChange="frmTRA.action='<?php echo $uri; ?>?menu=tbtrapraevalattendeea.php&action=selectrequest'; frmTRA.submit()">
            <?php 		
				$query="select * from `tbtrarequesta` where `attendee` like '%$empid%'";
				
				$sql=sql_query($query);
				$listAtendee=$dataQ['attendee'];
				$pecah_listAttendee=explode(",",$listAttendee);
				$jumlahlistAtendee=count($listAtendee);
				for($a=0;$a<=$jumlahlistAtendee;$a++){
					
				}
								
				if (sql_num_rows($sql) == 0 || empty($empid)){
					echo "<option value='' selected> -- Request Empty -- </option>";				
				}else{
					echo "<option value=''></option>";
					
					while($r=sql_fetch_array($sql)){
						$ya=(strtolower($r['norequest']) == strtolower($norequest))?"selected":"";
						echo "<option value='".$r['norequest']."' $ya> ".$r['norequest']."</option>";
					}
				}
			?>
            </select>
            <span style="vertical-align:top; color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
            </td>
          </tr>
          <tr>
            <td valign="top" style="padding-top:5px"><strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Name</strong></td>
            <td valign="top" style="padding-top:3px">
            <input name="name" type="text" id="name" size="30" readonly value="<?php echo $name;?>">
            </td>
            <td valign="top" style="padding-top:5px"><strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Topic</strong></td>
            <td style="padding-top:3px">
            <textarea name="topic2" cols="25" rows="3" readonly id="topic3" style="font-family:Verdana, Geneva, sans-serif; font-size:11px; width: 320px; height: 85px;"><?php echo $topic;?></textarea>
            </td>
          </tr>
        </table>
        </td>
      </tr>
      <tr>
        <td height="30" class="title_in_box2">Evaluation Information</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td height="27" colspan="2" valign="top" style="padding:0">
        <table width="500" border="0" cellspacing="2" cellpadding="2">
        <?php			
			$n=0;			
			
			$query="select * from `tbtrarequesta` where `norequest`='$norequest'";
			$sql=sql_query($query);
			$r=sql_fetch_array($sql);
			$topic=$r['topic'];
			
			$query="select * from `tbtratraininga` where `trasubject`='$topic'";
			$sql=sql_query($query);
			$r=sql_fetch_array($sql);
			$tracode=$r['tracode'];
			
				
			$query="select * from `tbtrapraevala` where `tracode`='$tracode' order by `noid` asc";

			$sql=sql_query($query);
			while($r=sql_fetch_array($sql)){
				$fnd="";
				$fnd=@in_array($r['evaluation'], $p1, true);
				if($fnd){
					$fnd=@array_search($r['evaluation'], $p1);
					$q6=$p2[$fnd];
					$q7=$p3[$fnd];
				}
				
				$q1=$r['evaluation'];
				$q2=intval($r['max_value']);
				$q3=$r['low_level'];
				$q4=$r['height_level'];
				$q5=$r['additional_descr'];
				if($q2 > 5) $q2=5;		
		?>
          <tr>
            <td width="31" align="center" valign="top" style="padding:0; padding-center:5px;"><strong><?php echo $n + 1;?></strong></td>
            <td width="605" style="padding:0"><textarea name="p1<?php echo $n;?>" cols="52" rows="2" readonly id="p1<?php echo $n;?>" style="font-family:Verdana, Geneva, sans-serif; font-size:11px; width:100%; height:auto"><?php echo $q1;?></textarea></td>
          </tr>
          <?php
  		if ($q2 > 0 && (!empty($q3) && !empty($q4))){
  ?>
          <tr>
            <td style="padding:0" height="10">&nbsp;</td>
            <td style="padding:0" height="10"><?php
				if (empty($q5)){
					echo "
					<table width='100%' border='0' cellspacing='2' cellpadding='2'>
					  <tr>
						<td><strong>This Level : &nbsp;&nbsp;&nbsp;&nbsp; $q3 &nbsp;&nbsp;&nbsp;&nbsp;To&nbsp;&nbsp;&nbsp;&nbsp; $q4</strong></td>
					  <tr>
						<td><strong>&nbsp;&nbsp;&nbsp;&nbsp; Your Level</strong></td>
					  </tr>
					  <tr>
						<td>&nbsp;&nbsp;&nbsp;&nbsp; ";
			?>
              <select name="r<?php echo $n;?>" id="r<?php echo $n;?>" onChange="changeValue('p2<?php echo $n;?>', 'r<?php echo $n;?>')">
                <?php
				for ($j=1;$j<=$q2;$j++){
					if (strlen($q6) > 1){
						$ya=($j == substr($q6, 0, 1) + 0)?"selected":"";
					}else{
						$ya=($j == $q6 + 0)?"selected":"";
					}
					echo "<option value='$j' $ya> $j</option>";
				}
			?>
              </select>
              <?php	
					echo "</td></tr></table>";			
				}else{
					$adds=@explode(",", $q5);
					
					echo "
					<table width='100%' border='0' cellspacing='2' cellpadding='2'>
					  <tr>
					   <td><strong>This Level : &nbsp;&nbsp;&nbsp;&nbsp; $q3 &nbsp;&nbsp;&nbsp;&nbsp;To&nbsp;&nbsp;&nbsp;&nbsp; $q4</strong></td>
					  </tr>";
					  
					for($i=0;$i<count($adds);$i++){
						echo "
						  <tr>
						    <td><strong>&nbsp;&nbsp;&nbsp;&nbsp; ".$adds[$i]."</strong></td>
						  </tr>
						  <tr>
						    <td><strong>&nbsp;&nbsp;&nbsp;&nbsp; ";
			?>
              <select name="r<?php echo $n.$i;?>" id="r<?php echo $n.$i;?>" onChange="changeValue2('p2<?php echo $n;?>', 'r<?php echo $n.$i;?>', '<?php echo count($adds);?>', '<?php echo $i;?>', 'r<?php echo $n;?>')">
                <?php
			for ($j=1;$j<=$q2;$j++){
				$ya=($j == substr($q6, $i, 1) + 0)?"selected":"";
				$k=substr($q6, $j - 1, 1);
				echo "<option value='$j' $ya> $j</option>";
			}
			?>
              </select>
              <?php			
					echo "</td><tr><td height='5'></td></tr></tr>";
				}
				
				echo "</table>";
			}
			?>
              <input name="p2<?php echo $n?>" id="p2<?php echo $n?>" type="hidden" value="<?php echo $q6?>"></td>
          </tr>
          <tr>
            <td style="padding:0">&nbsp;</td>
            <td style="padding:0">&nbsp;</td>
          </tr>
          <?php
				}
  		  ?>
          <tr>
            <td style="padding:0" height="10">&nbsp;</td>
            <td style="padding:0" height="10"><strong>Comments :</strong><br />
              <textarea name="p3<?php echo $n;?>" cols="52" rows="2" onKeyPress="return NotCharSpecial(event)" style="width:100%; font-family:Verdana, Geneva, sans-serif; font-size:11px"><?php echo $q7;?></textarea>
              Note : <span style="text-decoration:blink; color:#F00">Do not use comma(,) letter...</span></td>
          </tr>
          <tr>
            <td height="35">&nbsp;</td>
            <td>&nbsp;</td>
          </tr>
          <?php
		  		$n++;
		  	}
		  ?>
        </table>
        <input name="postn" type="hidden" value="<?php echo $n;?>">
        </td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:hidden">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" class="title_in_box2"></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS">
          <?php if ($arrmenuwrt[$fndmenu]!="c" || $arrmenuupd[$fndmenu]!="c")$dis="disabled";?>
	      <?php if ($arrmenudel[$fndmenu]!="c")$del="disabled";?>
          
        <input type="submit" name="save" id="save" value="Save" onClick="return tanyasave();" class="button_add"> 
          <input type="submit" name="delete" id="delete" value="Delete"  <?php echo $del; ?> onClick="return tanyadel();" class="button_delete">
          <input type="submit" name="clear" id="clear" value="Clear" class="button_other">
          <span style="color:#F00000;font-weight:bold"><?php echo "&nbsp;&nbsp;&nbsp;$msg";?><br /><br />
      &nbsp;&nbsp;&nbsp;* = Required</span>
      </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
  </div>
  <?php printListEmp("frmTRA");?>
</form>
</body>
</html>