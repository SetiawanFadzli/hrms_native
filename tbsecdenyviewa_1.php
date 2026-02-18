<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbsecdenyviewa_1.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Deny View Salary";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	$load="$('#controlFrm').hide('slow');";
	
	if ($_POST["find"]){		
		$idinterview=$_POST["idinterview"];
		$empid=$_POST["empid"];
		$datepicker=$_POST["datepicker"];
		$minute1=$_POST["minute1"];
		$second1=$_POST["second1"];
		$minute2=$_POST["minute2"];
		$second2=$_POST["second2"];		
		$location=$_POST["location"];
		$listn=$_POST["listn"];		
		$tfind=$_POST["tfind"];			
		
		if(intval($listn) != 0){
			for($i=0;$i<$listn;$i++){
				if($i!=0) $list.=",";
				$lists[$i]=$_POST['rctid'.$i];	
				$list.=$_POST['rctid'.$i];
			}
		}
		
		$load="document.getElementById('controlFrm').style.visibility='visible'";
		
		$_SESSION["saldenylist_".$keico_username]=$list;
	}else if($_POST["searchemp"]){
		$idinterview=$_POST["idinterview"];
		$datepicker=$_POST["datepicker"];
		$minute1=$_POST["minute1"];
		$second1=$_POST["second1"];
		$minute2=$_POST["minute2"];
		$second2=$_POST["second2"];		
		$location=$_POST["location"];
		$tfind=$_POST["tfind"];		
		
		setMyCookies("rctdate", $datepicker);
		setMyCookies("rctminute1", $minute1);
		setMyCookies("rctsecond1", $second1);
		setMyCookies("rctminute2", $minute2);
		setMyCookies("rctsecond2", $second2);
		setMyCookies("rctlocation", $location);
		setMyCookies("rctfind", $tfind);
		setMyCookies("rctlistapp", $_SESSION["saldenylist_".$keico_username]);
		setMyCookies("rctidinterview", $idinterview);
		
		echo "
<script language='javascript'>
window.location='tblstempinfa.php?action=finduser&callphp=tbrctinterviewa.php';
</script>
";
	}else if(strtolower($_GET["action"])=="selectuser"){
		$empid=$_GET["empid"];
		
		$datepicker=getMyCookies("rctdate");
		$minute1=getMyCookies("rctminute1");
		$second1=getMyCookies("rctsecond1");
		$minute2=getMyCookies("rctminute2");
		$second2=getMyCookies("rctsecond2");		
		$location=getMyCookies("rctlocation");
		$tfind=getMyCookies("rctfind");	
		$idinterview=getMyCookies("rctidinterview");	
		
		if(!empty($_COOKIE['rctlistapp'])){
			$lists=@explode(",", getMyCookies('rctlistapp'));
		}
		
		$_SESSION["saldenylist_".$keico_username]=getMyCookies('rctlistapp');
	}else if(strtolower($_GET["action"])=="edit"){
		$idinterview=$_GET["idinterview"];
		
		$query="select * from `hr_rct`.`tbrctinterviewa` where `id_interview`='$idinterview'";
		$mysql=@mysql_query($query);
		$r=@mysql_fetch_array($mysql);
		
		$datepicker=$r['date_interview'];
		$empid=$r['empid'];
		
		$timefr=$r['timefr'];
		$minute1=substr($timefr, 0, 2);
		$second1=substr($timefr, 3, 2);
		
		$timetl=$r['timetl'];
		$minute2=substr($timetl, 0, 2);
		$second2=substr($timetl, 3, 2);	
		
		$location=$r['location'];
		
		$lists=@explode(",", $r['recruitid']);
		
		$_SESSION["saldenylist_".$keico_username]=$r['recruitid'];
	}else if($_POST["save"]){
		$idinterview=$_POST["idinterview"];
		$empid=$_POST["empid"];
		$datepicker=$_POST["datepicker"];
		
		$minute1=intval($_POST["minute1"]);
		$second1=intval($_POST["second1"]);
		if(intval($minute1) > 24){$minute1="24";}
		if(intval($second1) > 59){$second1="59";}
		if(strlen($minute1) == 1){$minute1="0".$minute1;}
		if(strlen($second1) == 1){$second1="0".$second1;}
		$timefr=$minute1.":".$second1;
		
		$minute2=intval($_POST["minute2"]);
		$second2=intval($_POST["second2"]);			
		
		if(intval($minute2) > 24){$minute2="24";}
		if(intval($second2) > 59){$second2="59";}
		if(strlen($minute2) == 1){$minute2="0".$minute2;}
		if(strlen($second2) == 1){$second2="0".$second2;}		
		$timetl=$minute2.":".$second2;
		
		if($timefr >= $timetl){
			$msg="Save process fail, times not valid..";
		}else{
			$location=$_POST["location"];
			$rctid=$_SESSION["saldenylist_".$keico_username];
			
			$query="select * from `hr_rct`.`tbrctinterviewa` where `id_interview`='$idinterview'";
			$mysql=@mysql_query($query);
			$r=@mysql_fetch_array($mysql);
			if($r){
				if ($fndmenu>0){
					if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
				}else{
					$authorized=0;
				}
				
				if ($authorized==1){
					$query="update `hr_rct`.`tbrctinterviewa` set `date_interview` = '$datepicker', `timefr` = '$timefr', `timetl` = ";
					$query.="'$timetl', `location` = '$location', `empid` = '$empid', `updated` = '$now', `username` = ";
					$query.="'$keico_username', `recruitid` = '$rctid' where `id_interview`='$idinterview'";
					$aktif=1;
				}else{
					$msg="You don't have access to update data..";
				}
			}else{
				if ($fndmenu>0){
					if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
				}else{
					$authorized=0;
				}
				
				if ($authorized==1){
					$query="insert into `hr_rct`.`tbrctinterviewa` (`id_interview`, `date_interview`, `empid`, `timefr`, `timetl`, ";
					$query.="`location`, `recruitid`, `updated`, `username`) values ('$idinterview', '$datepicker', '$empid', ";
					$query.="'$timefr', '$timetl', '$location', '$rctid', '$now', '$keico_username')";
					$aktif=0;
				}else{
					$msg="You don't have access to write data..";
				}
			}
			
			$hasil=@mysql_query($query);
			if ($hasil)  { 
				if(empty($msg)){
					if($aktif==0){
						Log_User("Add", $hal, $idinterview);
					}else{
						Log_User("Update", $hal, $idinterview);
					}
					$msg="Save process success";
				}
			}else{
				if(empty($msg)){$msg="Save process fail";}
			}
		}		
		
		$lists=@explode(",", $_SESSION["saldenylist_".$keico_username]);
	}else{
		$idinterview=date("YmdHis");
		$_SESSION["saldenylist_".$keico_username]="";
	}
	
	$query="select * from `hr_emp`.`tbempinfa` where `empid`='$empid'";
	$mysql=@mysql_query($query);
	$r=@mysql_fetch_array($mysql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
  
	if(empty($datepicker)) $datepicker=date("Y-m-d", mktime(0, 0, 0, date("m"), date("d") + 3, date("Y")));
	
	$minute1=(!empty($minute1))?$minute1:"08";
	$second1=(!empty($second1))?$second1:"00";
	$minute2=(!empty($minute2))?$minute2:"17";
	$second2=(!empty($second2))?$second2:"00";
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Admin -> Deny View Salary</title>
<link type="text/css" media="screen" rel="stylesheet" href="style/style.css" />
<link type="text/css" media="screen" rel="stylesheet" href="style/jquery-ui-1.8.16.custom.css" />
<script src="js/event_keypress.js"></script>
<script src="js/jquery-1.6.2.min.js"></script>
<script src="js/jquery-ui-1.8.16.custom.min.js"></script>
<script language="javascript" type="text/javascript">		
	var isdrag=false;
	var x,y;
	var dobj;
	var ie=document.all;
	var nn6=document.getElementById&&!document.all;
	
	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "drop" );
	});
	
	function cekDate(varID){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
	}
	
	function tanyasave(){
		var empid=document.getElementById("empid").value.replace(" ","");
		var n=document.getElementById("listn").value;
		
		if (empid != ""){
			if(confirm("Do yo want to save data ?!")){			
				return cekDate('datepicker');	
			}else{								
				return false;
			}
		}else{
			return false;
		}
	}

	function changeBG(varID, varEvent){
		var IDBG=document.getElementById(varID);
		
		if (parseInt(varEvent)==1){
			IDBG.style.background="#F5F5F5";
		}else{
			IDBG.style.background="#FFFFFF";
		}
	}

	function RctList(varID, varValue, varAction){
		var varIDS = document.getElementById(varID);
		var dataSource="function_file/function_rctinterview.php?empid="+varValue+"&action="+varAction;
		
		var XMLHttpRequestObject = false;
			
		if (window.XMLHttpRequest) {
			XMLHttpRequestObject = new XMLHttpRequest();
		} else if (window.ActiveXObject) {
			XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHTTP");
		}
			
		if(XMLHttpRequestObject) {
			XMLHttpRequestObject.open("GET", dataSource);
			XMLHttpRequestObject.onreadystatechange = function()
			{
				if (XMLHttpRequestObject.readyState == 4 && XMLHttpRequestObject.status == 200) {
					varIDS.innerHTML=XMLHttpRequestObject.responseText;
				}
			}
			
			XMLHttpRequestObject.send(null);
		}
	}
	
	function movemouse(e)
	{
	  if (isdrag)
	  {
		dobj.style.left = nn6 ? tx + e.clientX - x : tx + event.clientX - x;
		dobj.style.top  = nn6 ? ty + e.clientY - y : ty + event.clientY - y;
		return false;
	  }
	}
	
	function selectmouse(e) 
	{
	  var fobj       = nn6 ? e.target : event.srcElement;
	  var topelement = nn6 ? "HTML" : "BODY";
	
	  while (fobj.tagName != topelement && fobj.className != "dragme")
	  {
		fobj = nn6 ? fobj.parentNode : fobj.parentElement;
	  }
	
	  if (fobj.className=="dragme")
	  {
		isdrag = true;
		dobj = document.getElementById("controlFrm");
		tx = parseInt(dobj.style.left+0);
		ty = parseInt(dobj.style.top+0);
		x = nn6 ? e.clientX : event.clientX;
		y = nn6 ? e.clientY : event.clientY;
		document.onmousemove=movemouse;
		return false;
	  }
	}
	
	function hideList(){
		$("#controlFrm").hide("slow");	
	}
	
	function viewList(){
		document.getElementById("controlFrm").style.visibility="visible";
		$("#controlFrm").show("slow");	
	}
	
	document.onmousedown=selectmouse;
	document.onmouseup=new Function("isdrag=false");
</script>
</head>

<body onLoad="<?php echo $load;?>">
<div id="container">
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Deny View Salary</span></p>
<form method="POST" name="frmTable" action="tbsecdeniviewa_1.php">
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Information Form</strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td>
        <a href="javascript:void();" onClick="viewList();" style="text-decoration:none" onMouseOut="this.style.textDecoration='none'" onMouseOver="this.style.textDecoration='underline'"><strong>Manage Employees</strong></a>
        <br /><br />
        <div id="listinterview" style="max-height:500px; overflow:auto">
        <table width="600" border="1" cellspacing="2" cellpadding="2">
          <tr bgcolor="#F3F3F3"> 
            <td width="95" height="25"><strong>Employee ID</strong></td>
            <td width="142"><strong>Name</strong></td>
            <td width="133"><strong>Position</strong></td>
            <td width="169"><strong>Title</strong></td>
            <td width="17">&nbsp;</td>
          </tr>
          <?php		  	
                for($i=0;$i<count($lists);$i++){
                    $rctid2[$i]=$lists[$i];
                    $query="select * from `hr_emp`.`tbempinfa` where `empid` = '".$rctid2[$i]."'";
                    $mysql=@mysql_query($query);
                    $r=@mysql_fetch_array($mysql);
                                
                    $name[$i]=$r['firstname'];
                    $name[$i].=(!empty($r['midname']))?" ".$r['midname']:"";
                    $name[$i].=(!empty($r['lastname']))?" ".$r['lastname']:"";
                                
                    $position[$i]=$r['positionid'];
                    $title[$i]=$r['titleid'];
                }
                        
                if(!empty($_SESSION["saldenylist_".$keico_username])){			
                    for($i=0;$i<count($lists);$i++){
            ?>
          <tr id="list1<?php echo $i;?>" onMouseOver="changeBG('list1<?php echo $i;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list1<?php echo $i;?>', 0);" bgcolor="#FFFFFF">
            <td height="25" align="center" style="padding:0"><input name="empid<?php echo $i;?>" type="text" id="empid<?php echo $i;?>" style="font-size:10px; background:#FFF; width:100%; border:0;" size="18" readonly="readonly" value="<?php echo $empid[$i];?>"></td>
            <td align="center" style="padding:0"><input name="name<?php echo $i;?>" type="text" id="name<?php echo $i;?>" style="font-size:10px; background:#FFF; width:100%; border:0;" size="25" readonly="readonly" value="<?php echo $name[$i];?>"></td>
            <td align="center" style="padding:0"><input name="position<?php echo $i;?>" type="text" id="position<?php echo $i;?>" style="font-size:10px; background:#FFF; width:100%; border:0;" size="25" readonly="readonly" value="<?php echo $position[$i];?>"></td>
            <td align="center" style="padding:0"><input name="title<?php echo $i;?>" type="text" id="title<?php echo $i;?>" style="font-size:10px; background:#FFF; width:100%; border:0;" size="30" readonly="readonly" value="<?php echo $title[$i];?>"></td>
            <td align="center" style="padding:0"><img src="image/delete.gif" width="18" height="18" title="Remove" onClick="RctList('listinterview', '<?php echo $rctid2[$i];?>', 'remove')"></td>
          </tr>
          <?php		
                    }
                }
          ?>
        </table>
        </div>
        <input name="listn" id="listn" type="hidden" value="<?php echo count($lists);?>">
        </td>
      </tr>
      <tr>
        <td height="17"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:hidden">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Control And Information Form</strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS"><input type="submit" name="save" value="    save    " onClick="return tanyasave();"/>
          <input type="button" name="back" value="    back    " onClick="window.location='tbrctschedulea.php';">
          <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
      	<span style="color:#F00000;font-weight:bold"><br /><br />
      	&nbsp;&nbsp;&nbsp;* = Require
        </span>
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
  <div id="controlFrm" style="position:absolute; background:#CCCCCC; width:660px; height:420px; top:50px; left:180px; visibility:hidden;">
    <div style="clear:both; height:1px;"></div>
    <div class="dragme" style="float:left; width:93.7%; height:30px; text-align:center; color:#F00; line-height:30px; background:#F5F5F5; margin:2px; cursor:move">
      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>List Employee</strong>
    </div><div style="float:left; width:5%; height:30px; text-align:center; color:#00F; line-height:30px; background:#F5F5F5; margin:2px; cursor:pointer;" onClick="hideList();" onMouseDown="this.style.color='#F00';" onMouseOut="this.style.color='#00F';" onMouseOver="this.style.color='#09F';">
      <strong>X</strong>
    </div>
    <div style="clear:both; height:5px;"></div>
    <div style="height:360px; background:#F9F9F9; width:630px; margin:0 10px 10px 10px; padding:0 0 10px 10px;">
    <div style="overflow:auto; height:350px;">
    <br />
    <table width="600" border="1" cellspacing="2" cellpadding="2">
      <tr bgcolor="#F3F3F3">
        <td height="35" colspan="5"><strong>Search</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input name="tfind" type="text" id="tfind" style="font-size:11px" size="25" value="<?php echo $tfind;?>"><input name="find" type="submit" value="  find  " style="font-size:11px"></td>
      </tr>
      <tr bgcolor="#F3F3F3">
        <td width="106" height="25"><strong>Employee ID</strong></td>
        <td width="131"><strong>Name</strong></td>
        <td width="133"><strong>Position</strong></td>
        <td width="157"><strong>Title</strong></td>
        <td width="29">&nbsp;</td>
      </tr>
      <?php
		$n=0;
							
		$query="select * from `hr_emp`.`tbempinfa` where (`empid` like '%$tfind%' or `firstname` like '%$tfind%' or ";
		$query.="`midname` like '%$tfind%' or `lastname` like '%$tfind%' or`positionid` like '%$tfind%' or `titleid` like ";
		$query.="'%$tfind%') order by `firstname` asc";
		$mysql=@mysql_query($query);
		while($r=@mysql_fetch_array($mysql)){
			$n++;
									
			$name=$r['firstname'];
			$name.=(!empty($r['midname']))?" ".$r['midname']:"";
			$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
			$positions=@explode(",", $r['positionid']);
			$positionid=$positions[1];
			$titles=@explode(",", $r['titleid']);
			$titleid=$titles[1];
      ?>
      <tr id="list2<?php echo $n;?>" onMouseOver="changeBG('list2<?php echo $n;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list2<?php echo $n;?>', 0);" bgcolor="#FFFFFF">
        <td height="25" align="center" style="padding:0"><input name="t1" type="text" id="t1" style="font-size:10px; background:#FFF; width:100%; border:none;" size="18" readonly="readonly" value="<?php echo $r['empid'];?>"></td>
        <td align="center" style="padding:0"><input name="t2" type="text" id="t2" style="font-size:10px; background:#FFF; width:100%; border:none;" size="25" readonly="readonly" value="<?php echo $name;?>"></td>
        <td align="center" style="padding:0"><input name="t3" type="text" id="t3" style="font-size:10px; background:#FFF; width:100%; border:none;" size="25" readonly="readonly" value="<?php echo $positionid;?>"></td>
        <td align="center" style="padding:0"><input name="t4" type="text" id="t4" style="font-size:10px; background:#FFF; width:100%; border:none;" size="30" readonly="readonly" value="<?php echo $titleid;?>"></td>
        <td align="center" style="padding:0"><img src="image/add.gif" width="18" height="18" title="Add" onClick="RctList('listinterview', '<?php echo $r['empid'];?>', 'add')"></td>
      </tr>
      <?php
		}
      ?>
    </table>
    </div>
    </div>
  </div>
</form>
</div>
</body>
</html>