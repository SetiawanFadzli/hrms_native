<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbequipneedlista.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Equipment For Employee";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	$empid=$_GET['Employee'];
	$load="$('#controlFrm').hide('slow');";
	
	if ($_POST["find"]){
		$empid=$_POST["empid"];
		$listn=$_POST["listn"];		
		$tfind=$_POST["tfind"];			
		
		/*if(intval($listn) != 0){
			for($i=0;$i<$listn;$i++){
				if($i!=0) $list.=",";
				$lists[$i]=$_POST['equipid'.$i];	
				$list.=$_POST['equipid'.$i];
			}
		}*/
		
		$load="document.getElementById('controlFrm').style.visibility='visible'";
		
		$list=$_SESSION["eqplist_".$keico_username];
		$lists=explode(",",$_SESSION["eqplist_".$keico_username]);
		
	}else if($_POST["save"]){
		$now=date("Y-m-d");
		$empid=$_POST["empid"];
		$name=$_POST['name'];
		$titleid=$_POST['titleid'];
		$equipid=$_SESSION["eqplist_".$keico_username];
		// delete yang lama
		@mysql_query("delete from `hr_equip`.`tbequipempneed` where `empid`='$empid'");
		$Dta=explode(",",$equipid);
		$OK=0;
		$NO=0;
		for($x=0;$x<count($Dta);$x++){
			$ID=$Dta[$x];
			
			//Data Equipment
			$EQUIPMENT="select * from `hr_equip`.`tbequipment` where `toolid`='$ID'";
			$EXEC=@mysql_query($EQUIPMENT);
			while($DPT=@mysql_fetch_array($EXEC)){
				$ENAME=$DPT['toolname'];
				$OWN=$DPT['ownership'];
				$CATEGORY=$DPT['category'];				
			}
			$CONDITION="normal";
			
			$QUERY_INS="INSERT INTO `hr_equip`.`tbequipempneed` (`toolid`, `toolname`, `quantity`, `ownership`, `category`, 
			`condition`, `title`, `empid`, `username`, `dated`) values ('$ID','$ENAME','','$OWN','$CATEGORY','$CONDITION',
			'$titleid','$empid','$keico_username','$now')";
			
			$hasil=@mysql_query($QUERY_INS);
			if($hasil){
				$OK++;
			}else {
				$NO++;
			}
			
		}
		$msg="Save process Employee : ".ucwords(strtolower($name))." => Equipment : ".$OK." Success And ".$NO." Failed";
		
		$lists=@explode(",", $_SESSION["eqplist_".$keico_username]);
	}else {
		$empid=getMyCookies("empidcookies");
		
		$query="select * from `hr_equip`.`tbequipempneed` where `empid`='$empid'";
		$mysql=@mysql_query($query);
		$y=-1;
		$NM="";
		$lists=array();
		while($r=@mysql_fetch_array($mysql)){
			$y++;
			if(!empty($NM))$NM.=",";
			$NM.=$r['toolid'];
			$lists[$y]=$r['toolid'];
		}
		$_SESSION["eqplist_".$keico_username]=$NM;
	}
	
	
	$query="SELECT * FROM `hr_emp`.`tbempinfa` WHERE `empid`='$empid'";
	$mysql=@mysql_query($query);
	while($r=@mysql_fetch_array($mysql)){
		$name=$r['firstname'];
		$name.=(!empty($r['midname']))?" ".$r['midname']:"";
		$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
		$companyid=$r['companyid'];
		$positionid=$r['positionid'];
		$divisionid=$r['divisionid'];
		$deptid=$r['deptid'];
		$titleid=$r['titleid'];
		$supervisor=$r['supervisor'];
		$place=$r['placeofjob'];
		$jobdesc=$r['jobdesc'];
		$per=explode(",",$companyid);
		$PT=(!empty($per[1]))?$per[1]:"All Branch";
		$pos=explode(",",$r['positionid']);
		$jabatan=(!empty($pos[1]))?$pos[1]:"All Branch";
		$div=explode(",",$r['divisionid']);
		$cabang=(!empty($div[1]))?$div[1]:"All Branch";
		$dept=explode(",",$r['deptid']);
		$branch=(!empty($dept[1]))?$dept[1]:"All Branch";
		$ttl=explode(",",$r['titleid']);
		$judul=(!empty($ttl[1]))?$ttl[1]:"All Branch";
	}	
  
	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Equipment -> Equipment For Employees</title>
<link type="text/css" media="screen" rel="stylesheet" href="style/style.css" />
<link type="text/css" media="screen" rel="stylesheet" href="style/jquery-ui-1.8.16.custom.css" />
<style type="text/css">
img{border:0;}
.quest a:link, .quest a:visited{text-decoration:none; color:#C33; font-weight:600; line-height:18px; font-size:10px;}
.quest a:hover{text-decoration:none; color:#36C; font-weight:600; font-size:10px;}
</style>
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
		
		if (empid =="" || n <=0){
			alert('Empty List Equipment.......................');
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
		var dataSource="function_file/function_equipment.php?equipid="+varValue+"&action="+varAction;
		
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
		alert ("No Records selected for Add..");
	}else{
		if(confirm("Are your sure for Add selected records..?!")){
			for (k=1;k<=j;k++){
				if(document.getElementById("chk"+k).checked == true){
					var emp=document.getElementById("t1"+k).value;
					RctList('listinterview',emp, 'add');
				}
			}
		}
	}
}

	
	document.onmousedown=selectmouse;
	document.onmouseup=new Function("isdrag=false");
</script>
</head>

<body onLoad="<?php echo $load;?>">
<div id="container">
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span style="font-size: 11px">EQUIPMENT FOR EMPLOYEES</span></p>
<form method="POST" name="frmTable" action="tbequipneeda_new.php">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
  <table width="850" border="0" cellspacing="2" cellpadding="2">
    <tr>
      <td height="30" colspan="4" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Employee Information</strong></td>
    </tr>
    <tr>
      <td height="5" colspan="4"></td>
    </tr>
    <tr>
      <td width="123"><strong>Emp ID</strong></td>
      <td width="270"><input type="text" name="empid" id="empid" value="<?php echo $empid; ?>" <?php echo $property;?>/></td>
      <td width="161"><strong>Immediate Supervisor</strong></td>
      <td><input name="supervisor" type="text" value="<?php echo $supervisor; ?>" size="35" <?php echo $property;?>/></td>
    </tr>
    <tr>
      <td scope="row"><strong>Full Name</strong></td>
      <td width="270"><input name="fullname" type="text" value="<?php echo $name; ?>" size="35" <?php echo $property;?>/></td>
      <td scope="row"><strong>Place Of Job</strong></td>
      <td><input name="place" type="text" value="<?php echo $place; ?>" size="35" <?php echo $property;?>/></td>
    </tr>
    <tr>
      <td scope="row"><strong>Company</strong></td>
      <td width="270"><input name="PT" type="text" id="PT" value="<?php echo $PT; ?>" size="40" <?php echo $property;?>/>
      <input type="hidden" name="companyid" id="companyid" value="<?php echo $companyid;?>"></td>
      <td><strong>Job Description</strong></td>
      <td width="270" rowspan="5" valign="top"><textarea name="jobdesc" cols="28" rows="7" <?php echo $property;?>><?php echo $jobdesc; ?></textarea></td>
    </tr>
    <tr>
      <td scope="row"><strong>Position</strong></td>
      <td width="270"><input name="jabatan" type="text" id="jabatan" value="<?php echo $jabatan; ?>" size="30" <?php echo $property;?>/>
       <input type="hidden" name="positionid" id="positionid" value="<?php echo $positionid;?>"></td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td scope="row"><strong>Division</strong></td>
      <td><input name="cabang" type="text" id="cabang" value="<?php echo $cabang; ?>" size="40" <?php echo $property;?>/>
      <input type="hidden" name="divisionid" id="divisionid" value="<?php echo $divisionid;?>"></td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td height="22"><strong>Department</strong></td>
      <td width="270"><input name="branch" type="text" id="branch" value="<?php echo $branch; ?>" size="40" <?php echo $property;?>/>
       <input type="hidden" name="deptid" id="deptid" value="<?php echo $deptid;?>">
      </td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td scope="row"><strong>Title</strong></td>
      <td width="270"><input name="judul" type="text" id="judul" value="<?php echo $judul; ?>" size="40" <?php echo $property;?>/>
      <input name="titleid" type="hidden" id="titleid" value="<?php echo $titleid; ?>" /></td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td height="5" colspan="4"></td>
    </tr>
  </table>
</div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Equipment Employee</strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td>
        <a href="javascript:void();" onClick="viewList();" style="text-decoration:none" onMouseOut="this.style.textDecoration='none'" onMouseOver="this.style.textDecoration='underline'"><img src="image/add.gif" width="20" height="26" align="left" alt="Manage Equipment" title="Manage Equipment">&nbsp;&nbsp;&nbsp;<strong>Manage Equipment</strong></a>
        <br /><br />
        <div id="listinterview" style="max-height:500px; overflow:auto">
        <table width="100%" cellspacing="0" cellpadding="0" border="1" bordercolor="#CCCCCC">
           <tr bgcolor="#E0E0E0">
            <td width="18%" height="25"><strong>Tool ID</strong></td>
            <td width="21%"><strong>Tool Name</strong></td>
            <td width="26%"><strong>Category</strong></td>
            <td width="27%">Ownership</td>
            <td width="8%"><strong>Setting</strong></td>
          </tr>
          <?php
               $MYNUM=0;    
                if(!empty($_SESSION["eqplist_".$keico_username])){			
                    for($i=0;$i<count($lists);$i++){
						$MYNUM++;
						$equipid2[$i]=$lists[$i];
						$query="select * from  `hr_equip`.`tbequipment` where `toolid` = '".$equipid2[$i]."'";
						$mysql=@mysql_query($query);
						$r=@mysql_fetch_array($mysql);
            ?>
          <tr id="list1<?php echo $i;?>" onMouseOver="changeBG('list1<?php echo $i;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list1<?php echo $i;?>', 0);" bgcolor="#FFFFFF">
             <td height="25" style="padding:0"><input name="equipid<?php echo $i;?>" type="text"  style="border:none; font-size:11px; width:100%; font-family:Verdana, Geneva, sans-serif; width:100%" id="equipid<?php echo $i;?>"  value="<?php echo $equipid2[$i];?>" size="15"></td>
            <td style="padding:0"><input name="t2" type="text"  style="border:none; font-size:11px; width:100%; font-family:Verdana, Geneva, sans-serif; width:100%" id="t2"  value="<?php echo $r['toolname'];?>" size="25"></td>
            <td style="padding:0"><input name="t3" type="text"  style="border:none; font-size:11px; width:100%; font-family:Verdana, Geneva, sans-serif; width:100%" id="t3"   value="<?php echo $r['category'];?>" size="45"></td>
            <td style="padding:0"><input name="t4" type="text"  style="border:none; font-size:11px; width:100%; font-family:Verdana, Geneva, sans-serif; width:100%" id="t4"  value="<?php echo $r['ownership'];?>" size="45"></td>
           
            <td align="center" style="padding:0"><img src="image/delete.gif" width="18" height="18" title="Remove" onClick="RctList('listinterview', '<?php echo $equipid2[$i];?>', 'remove')"></td>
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
          <input type="button" name="back" value="    back    " onClick="window.location='tbequipneedlista.php';">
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
  <div  class="quest" id="controlFrm" style="position:absolute; background:#CCCCCC; width:660px; height:420px; top:50px; left:180px; visibility:hidden;">
    <div style="clear:both; height:1px;"></div>
    <div class="dragme" style="float:left; width:93.7%; height:30px; text-align:center; color:#F00; line-height:30px; background:#F5F5F5; margin:2px; cursor:move">
      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>List Equipment</strong>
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
            <td width="18%" height="25"><strong>Tool ID</strong></td>
            <td width="21%"><strong>Tool Name</strong></td>
            <td width="26%"><strong>Category</strong></td>
            <td width="27%">Ownership</td>
            <td width="8%"><strong>Setting</strong></td>
          </tr>
      <?php
	  $WHR="";
	  	/*if(!empty($companyid)){
			if(!empty($WHR))$WHR.=" AND ";
			$WHR.="`tbequipment`.`companyid`='$companyid'";			
		}
		if(!empty($divisionid)){
			if(!empty($WHR))$WHR.=" AND ";
			$WHR.="`tbequipment`.`divisionid`='$divisionid'";			
		}
		if(!empty($deptid)){
			if(!empty($WHR))$WHR.=" AND ";
			$WHR.="`tbequipment`.`deptid`='$deptid'";			
		}
		if(!empty($positionid)){
			
			  if(!empty($WHR))$WHR.=" AND ";
			  $WHR.="`tbequipment`.`positionid`='$positionid'";		
			
		}*/
		if(isset($_POST['find'])){
			if(!empty($WHR))$WHR.=" AND ";
			$WHR.="(`toolid` like '%$tfind%' or `toolname` like '%$tfind%' or `ownership` like '%$tfind%' or `category` like '%$tfind%' )";
		}
		$n=0;
		if(!empty($WHR))$WHR=" where ".$WHR;				
		$query="select * FROM `hr_equip`.`tbequipment` ".$WHR;
		$mysql=@mysql_query($query);
		while($r=@mysql_fetch_array($mysql)){
			$n++;
			
      ?>
      <tr id="list2<?php echo $n;?>" onMouseOver="changeBG('list2<?php echo $n;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list2<?php echo $n;?>', 0);" bgcolor="#FFFFFF">
         <td height="25" style="padding:0"><input name="t1<?php echo $n;?>" type="text" id="t1<?php echo $n;?>"  value="<?php echo $r['toolid'];?>" size="15"></td>
            <td style="padding:0"><input name="t2" type="text" id="t2"  value="<?php echo $r['toolname'];?>" size="25"></td>
            <td style="padding:0"><input name="t3" type="text" id="t3"  value="<?php echo $r['category'];?>" size="45"></td>
            <td style="padding:0"><input name="t4" type="text" id="t4"  value="<?php echo $r['ownership'];?>" size="45"></td>
        <td align="center" style="padding:0"><input type="checkbox" name="chk<?php echo $n;?>" id="chk<?php echo $n;?>"></td>
       
      </tr>
      <?php
		}
      ?>
    </table><input name="num" id="num" type="hidden" value="<?php echo $n;?>"></br>
   <a href="javascript:void();" onClick="cekSelected();"><img src="image/add.gif" width="20" height="26" align="left" alt="Add Equipment" title="Add Equipment">&nbsp;&nbsp;ADD EQUIPMENT</a>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<a href="javascript:void();" onClick="checkall();">Check All</a>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<a href="javascript:void();" onClick="uncheckall();">UnCheck All</a>
    </div>
    </div>
  </div>
</form>
</div>
</body>
</html>