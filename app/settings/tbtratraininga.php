<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbtralistrequesta.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Training Request";
	
	$now=date("Y-m-d H:i:s");
	$username=getMyCookies("keico_username");
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	$load="$('#controlFrm').hide('slow');";
	
	if(getMyCookies("trainingaidtra")!=""){
		$tracode=getMyCookies("trainingaidtra");
	}else{		
		$tracode="TRA-".date("YmdHis");
	}
	
	if($_POST["save"] || $_GET["action"] == "change"){
		$tracategory=$_POST['tracategory'];
		$tractg=explode(",",$tracategory);
		
		$tratype=$_POST['tratype'];
		$tracode=$_POST['tracode'];
		$trasubject=$_POST['trasubject'];
		$ta=$_POST['ta'];

		if ($_POST["save"]){
			//cari department
			$query="select * from `tbtracategory` where `categoryid`='$tractg[0]' and 	`categoryname`='$tractg[1]'";
			$hasil=sql_query($query);
			$r=sql_fetch_array($hasil);
			$organization=$r['organization'];
			
			
			$query="select * from `tbtratraininga` where `tracode`='$tracode'";			
			$hasil=sql_query($query);
			$r=sql_fetch_array($hasil);
			if ($r){
				//edit
				$query="update `tbtratraininga` set `tratype`='$tratype',`tracategory`='$tracategory',`trasubject`='$trasubject',`traprovider`='$ta',
				`traemployee`='$organization',`updated`='$now',`username`='$username' where `tracode`='$tracode'";	
				$msg="Save process success..";
			}else{
				//add
				$query="insert into `tbtratraininga`(`tracategory`,`tratype`,`tracode`,`trasubject`,`traprovider`,`traemployee`,`updated`,`username`) values";
				$query.="('$tracategory','$tratype','$tracode','$trasubject','$ta','$organization','$now','$username')";
				$msg="Save process success..";
			}
		
			$hasil=sql_query($query);
			if ($hasil)  { 
				if(empty($msg)){
					if($aktif==0){
						Log_User("Add", $hal, $norequest);
					}else{
						Log_User("Update", $hal, $norequest);
					}				
				}
			}else{
				if(empty($msg)){$msg="Save process fail..";}
			}	
		}
	}else{
		$query="select * from `tbtratraininga` where `tracode`='$tracode'";
		$mys=sql_query($query);
		$r=sql_fetch_array($mys);
		$tratype=$r['tratype'];
		$tracategory=$r['tracategory'];
		$trasubject=$r['trasubject'];
		$traprovider=$r['traprovider'];
		
	}	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<style>
body,td,th {
	color:#00F;
	font-family: Tahoma, Arial, Verdana;
	font-size:11px;
	margin-top: 0;
	margin-bottom: 0;
	margin-left: auto;
	margin-right: auto;
	padding-left: 10px;
	padding-right: 10px;
	margin-top:15px;
	margin-left:5px;
	margin-right:35px;
	font-weight: bold;
}
</style>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Settings -> Request Training</title>

<?php echo $grabber; ?>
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
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datepicker2" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker2" ).datepicker( "option", "showAnim", "slideDown" );
	});

	function cekDate(varID, varID2){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var el2= document.getElementById(varID2);
		var M= el.value.match(re);
		var M2= el2.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
		if(!M2){alert('Date not valid..'); return false;}
		return compareDate("datepicker", "datepicker2");
	}
	
	function compareDate(varID, varID2){
		if(document.getElementById(varID).value > document.getElementById(varID2).value){
			alert('Cek date from and date until..'); 
			return false;
		}
	}
	
	function tanyadel(){
  		var empid=document.getElementById("empid").value.replace(" ","");
  
		if (empid!=""){
			if(confirm("Do yo want delete data ?")){
				return true;
			}else{
				return false;
			}
		}else{
			return false;
		}
	}
	
	function tanyasave(){
		var d=document.getElementById("trasubject").value.replace(" ","");
		
		if(d==""){
			document.getElementById("trasubject").setAttribute("style","border-color:#ff0000");
			alert ("Required data is empty...");
			return false;
		}else{
			document.getElementById("trasubject").setAttribute("style","1px solid #CCC");
		}
		
		return cekDate("datepicker", "datepicker2");
	}
	
	function gotoLocation(varLink){
		window.location=varLink;	
	}
	
	function changeBG(varID, varEvent){
		var IDBG=document.getElementById(varID);
		
		if (parseInt(varEvent)==1){
			IDBG.style.background="#F5F5F5";
		}else{
			IDBG.style.background="#FFFFFF";
		}
	}

	function EmpListTRA(varID, varValue, varAction){
		var varIDS = document.getElementById(varID);
		var dataSource="function_file/function_trarequesta.php?empid="+varValue+"&action="+varAction;
		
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
	
	function listbox_remove(sourceID) {
		var src = document.getElementById(sourceID);
		for(var count= src.options.length-1; count >= 0; count--) { 
			if(src.options[count].selected == true) {  
					try {
							 src.remove(count, null);							 
					 } catch(error) {							 
							 src.remove(count);
					}
			}
		}
	}
	
	function show_sel(a){
	  var selected = "";
	  for (var i=0; i<a.options.length; i++){
		if (a.options[i].selected){
		  selected += a.options[i].text + "\n"; 
		}
	  }
	  document.getElementById("ta").value = selected;
	}

</script>
</head>

<body onLoad="<?php echo $load;?>">
<p class="title_top_content">Training</p>
<form action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtratraininga.php&action=change" method="post" name="frmTRA">  
<div id="container">  
<div style="border:1px solid #CCC; width:750px; overflow:auto">
  <table width="750" border="0" cellspacing="2" cellpadding="2">
    <tr>
      <td height="30" class="title_in_box1">Sorting Method</td>
    </tr>
    <tr>
      <td height="5"></td>
    </tr>
    <tr>
      <td height="27" valign="top" style="padding:0"><table width="100%" border="0" cellspacing="2" cellpadding="2">
        <tr>
          <td width="155" height="28"><strong>Training Category</strong></td>
          <td width="556"><select name="tracategory" id="tracategory" onChange="frmTRA.submit();" style="min-width: 135px;">
          <?php
		  	$query="select * from `tbtracategorya`";
			$mys=sql_query($query);
			while ($r=sql_fetch_array($mys)){
				$ctg=$r['categoryid'].",".$r['categoryname'];
				$ya=(strtolower($ctg)==strtolower($tracategory))?"selected":"";
				echo "<option value=\"".$ctg."\" $ya> ".$ctg."</option>";
			}
		  ?>
          </select>
            <span style="vertical-align:top;color:#F00000">&nbsp;*</span></td>
        </tr>
        <tr>
          <td height="27"><strong>Training Type</strong></td>
          <td><span style="vertical-align:top;color:#F00000">
            <select name="tratype" id="tratype" style="min-width: 135px;">
            <?php
				$query="select * from `tbtratypea`";
				$mys=sql_query($query);
				while ($r=sql_fetch_array($mys)){
					$traty=$r['trainingid'].",".$r['trainingname'];
					$ya=(strtolower($traty)==strtolower($tratype))?"selected":"";
					echo "<option value=\"".$traty."\" $ya> ".$traty."</option>";
				}
			?>
            </select>
            &nbsp;*</span></td>
        </tr>
        <tr>
          <td height="27"><strong>Training Code</strong></td>
          <td><input name="tracode" type="text" id="tracode" size="34" readonly style="background:#FFF" value="<?php echo $tracode;?>"></td>
        </tr>
        <tr>
          <td height="27" valign="top" style="padding-top:5px;"><strong>Subject</strong></td>
          <td style="padding-top:3px;"><textarea name="trasubject" style="width: 500px; height: 125px;" id="trasubject" onKeyPress="return NotCharSpecial(event)"><?php echo $trasubject;?></textarea> <span style="vertical-align:top;color:#F00000">&nbsp;*</span></td>
        </tr>
      </table></td>
      </tr>
    <tr>
      <td height="10"></td>
    </tr>
    <tr>
      <td height="30" class="title_in_box2">Training Provider</td>
    </tr>
    <tr>
      <td height="5"></td>
    </tr>
    <tr>
    <td><div style="float: left; padding-right: 20px;">
        <select name="sel" style="min-width: 150px; height: 125px;" multiple id="lsbox" onChange="show_sel(this)">
        <?php
			$query="select * from `tbtraprovidera`";
			$mys=sql_query($query);
			while ($r=sql_fetch_array($mys)){
				echo "<option value=\"".$r['providerid']."\" $ya> ".$r['providername']."</option>";
			}
		?>
        </select></div><div style="float: left;"><textarea style="width: 520px; height: 125px;" readonly id="ta" name="ta"><?php echo $traprovider;?>
        </textarea>
        </div>
        <div style="clear: both;"></div>
    </td>
    <tr>
      <td height="5"></td>
    </tr>
</tr>

      </td>
    </tr>
  </table>
</div>
<div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:750px; overflow:hidden">
    <table width="750" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" class="title_in_box2"></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS"><span style="padding:0">
          <input type="submit" name="save" id="save" class="button_add" value="Save" onClick="return tanyasave()">
		  
		 <input type="button" name="back" id="back" class="button_delete" value="Back" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtralistlista.php'">
        </span>
          <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
      	<span style="color:#F00000;font-weight:bold"><br /><br />
      	&nbsp;&nbsp;&nbsp;* = Required
        </span>
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</div>
  <div id="controlFrm" style="position:absolute; background:#CCCCCC; width:660px; height:420px; top:67px; left:196px; visibility:hidden;">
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
        <td height="35" colspan="5"><strong>Search</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
          <input name="tfind" type="text" id="tfind" style="font-size:11px" size="25" value="<?php echo $tfind;?>">
          &nbsp;&nbsp;&nbsp;
          <input name="find" type="submit" value="  find  " style="font-size:11px"></td>
      </tr>
      <tr bgcolor="#F3F3F3">
        <td width="106" height="25"><strong>Emp ID</strong></td>
        <td width="131"><strong>Name</strong></td>
        <td width="133"><strong>Position</strong></td>
        <td width="157"><strong>Title</strong></td>
        <td width="29">&nbsp;</td>
      </tr>
      <?php
	  		$n=0;
			
	  		$query="select * from `tbempinfa` where `empid` like '%$tfind%' or `firstname` like '%$tfind%' or ";
			$query.="`midname` like '%$tfind%' or `lastname` like '%$tfind%' or`positionid` like '%$tfind%' or `titleid` like ";
			$query.="'%$tfind%' order by `divisionid`, `deptid`, `titleid`, `positionid`, `empid` asc";
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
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
        <td height="25" style="padding:0"><input name="t1" type="text" id="t1" style="font-size:9px; background:#FFF; border:0; width:100%;" size="18" readonly value="<?php echo $r['empid'];?>"></td>
        <td style="padding:0"><input name="t2" type="text" id="t2" style="font-size:9px; background:#FFF; border:0; width:100%;" size="25" readonly value="<?php echo $name;?>"></td>
        <td style="padding:0"><input name="t3" type="text" id="t3" style="font-size:9px; background:#FFF; border:0; width:100%;" size="25" readonly value="<?php echo $positionid;?>"></td>
        <td style="padding:0"><input name="t4" type="text" id="t4" style="font-size:9px; background:#FFF; border:0; width:100%;" size="30" readonly value="<?php echo $titleid;?>"></td>
        <td style="padding:0" align="center"><img src="image/add.gif" width="18" height="18" title="Add" onClick="EmpListTRA('listtraining', '<?php echo $r['empid'];?>', 'add')"></td>
      </tr>
      <?php
			}
	  ?>
    </table></td>
    </tr>
  <tr>
    <td>
    </td>
    </tr>
  </table>
    </div>
    </div>
  </div>
</form>
</body>
</html>