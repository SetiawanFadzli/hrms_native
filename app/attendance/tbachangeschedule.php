<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	include "function_file/function_history.php";
	getSystem();
	
	$valuemenu="tbalistchgschedule.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Attendance Change Schedule";

	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys

	if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:tbalistchgschedule.php");
		exit;
	}
	
	if(intval($_GET["page"])>0){
		$page=intval($_GET["page"]);
		$new_schedule=getMyCookies("new");
		$Pt=getMyCookies("pt");
		$Cab=getMyCookies("cab");
		$Dpt=getMyCookies("dpt");
		$datepicker=getMyCookies("tgl");
		$POS=getMyCookies("POS");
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
		$Pt=$_POST['Pt'];
		$Cab=$_POST['Cab'];
		$Dpt=$_POST['Dpt'];
		$POS=$_POST['POS'];
		$new_schedule=$_POST['new_schedule'];
		$datepicker=$_POST['datepicker'];
		setMyCookies("pt", $Pt);
		setMyCookies("cab", $Cab);
		setMyCookies("dpt", $Dpt);
		setMyCookies("new", $new_schedule);
		setMyCookies("tgl", $datepicker);
		setMyCookies("POS",$POS);
		if ($_POST['save']){
			$num=$_POST['num'];
			
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
			
			if ($authorized==1){
				$yes=0;$no=0;
				
				for($i=1;$i<=$num;$i++){	
							
					$id=$_POST["empid".$i];	
					$old=$_POST['groupid'.$i];
						
					if($_POST["chk".$i] == "on"){
						
						if (!empty($new_schedule)){
						
							 $queryCek="select * from `tbempchangesch` where `empid`='$id' and 
							  `startdate`='$datepicker'";
							  $proses=sql_query($queryCek);
							  $f=sql_fetch_array($proses);
							  
							  if($f){
								  delete($id,$datepicker);
								  $query="insert into `tbempchangesch` (`empid`,`old_schedule`,
								  `new_schedule`,`startdate`,`descr`,`updated`,`username`) VALUES ('$id',
								  '$old','$new_schedule','$datepicker','$descr','$now','$keico_username')"; 
								  $aktif=1; 
								  
							  }else {
								 
								 $query="insert into `tbempchangesch` (`empid`,`old_schedule`,
									`new_schedule`,`startdate`,`descr`,`updated`,`username`) VALUES ('$id',
									'$old','$new_schedule','$datepicker','$descr','$now','$keico_username')";
								  $aktif=0; 
								
							  }
			 
							//echo $query."</br>";
							$hasil=sql_query($query);
						}	
						if ($hasil){ 
							//sql_query("update `tbempinfa` set `groupid`='$new_schedule' where `empid`='$id'");
							$yes++;						
							if($aktif==0){
								Log_User("Add", $hal, $id);
							}else{
								Log_User("Update", $hal, $id." | ".$datepicker);
							}
						}else{
							$no++;
						}					
					}
					
				}
				$page=1;
				$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Insert $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Insert $no records fail..";
			}else{
				$msg="You don't have access to insert data..";	
			}		
		}
	} 
	
	
	 function delete($data,$data1){
		 sql_query("delete from `tbempchangesch` where `empid`='$data' and 
		 `startdate`='$data1'"); 
	  }
	if(empty($month)) $month=date("m");
	if(empty($year)) $year=date("Y");
  	function clearCOOKIES(){
		
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("cab");
		clearMyCookies("pt");
		clearMyCookies("dpt");
		clearMyCookies("tgl");
		clearMyCookies("new");
		clearMyCookies("POS");
	}
	if(empty($Pt))$Pt=$companyids;
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Attendance -> Change Schedule</title>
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
		alert ("No Records selected for proses..");
		return false;
	}else{
		return cekSelected1();
	}
}
function ckCBox(IDS) {
 	 var cBoxInfo = document.getElementById('check').getElementsByTagName('input');
  	 for (var i=0; i<cBoxInfo.length; i++) {
		cBoxInfo[i].checked = false;
	 }
	  document.getElementById(IDS).checked = true;
}
function cekSelected1(){
	h=0;
	i=0;
	var nom=parseInt(document.getElementById('num').value);
	
	for (i=1;i<=nom;i++){
		if(document.getElementById("chk"+i).checked == true){
			h=1;
			break;
		}
	}
	
	if(h==0){
		alert ("No  Records selected for Proses..");
		return false;
	}
}


</script>
</head>

<body>
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Change Schedule</span></p>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>
<form name="frmTAS" method="post" action="tbachangeschedule.php?action=change&page=1">
  <table width="1084" height="246" border="0" cellpadding="2" cellspacing="2">
    <tr>
      <td width="457" align="left" style="padding:0"><div style="border:1px solid #CCC; width:500px; overflow:auto">
        <table width="490" border="0" cellspacing="2" cellpadding="2">
          <tr>
            <td height="30" colspan="2" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Filter</strong></td>
          </tr>
          <tr>
            <td height="5" colspan="2"></td>
          </tr>
          <tr>
            <td width="103" height="25"><strong>Company</strong></td>
            <td width="327"><?php echo $Pt;?><input type="hidden" name="Pt" id="Pt" value="<?php echo $Pt;?>"></td>
            </tr>
          <tr>
            <td height="25"><strong>Division</strong></td>
            <td><select name="Cab" id="Cab" onChange="frmTAS.submit();">
            <option value="">*</option>
            <?php
            
                $div_query="SELECT * FROM `tbtdivisiona` where `branchfrid`='$Pt'";
                $Rquery=sql_query($div_query);
                while($data_div=sql_fetch_array($Rquery)){ 
                   
                        $divs=$data_div['divisionid'].','.$data_div['divisionname'];
                        $ya=(strtolower($divs) == strtolower($Cab))?"selected":"";
                        echo "<option value='$divs' $ya> ".$data_div['divisionname']."</option>";
                   
                } 
            ?>
            </select></td>
            </tr>
          <tr>
            <td height="25"><strong>Department</strong></td>
            <td><select name="Dpt" id="Dpt" onChange="frmTAS.submit();">
<option value="">*</option>
<?php
$dept_query="select * from `tbtdepta` where `branchfrid`='$Cab' and companyid='$Pt' ";

$proses_dept=sql_query($dept_query);
while($ada_dept=sql_fetch_array($proses_dept)){
	
		$depta=$ada_dept['deptid'].",".$ada_dept['deptname'];
		$ya=($depta==$Dpt)?"selected":"";
		echo "<option value=\"$depta\" $ya>$ada_dept[deptname]</option>";
	
}
?>
</select></td>
            </tr>
            
         <tr>
            <td height="25"><strong>Position</strong></td>
            <td><select name="POS" id="POS" onChange="frmTAS.submit();">
<option value="">*</option>
<?php
	$pos_query="SELECT * FROM `tbtpositiona` ";
	$Rquery=sql_query($pos_query);
	while($data=sql_fetch_array($Rquery)){ 
		$posi=$data['positionid'].','.$data['descr'];
		$ya=(strtolower($posi) == strtolower($POS))?"selected":"";
		echo "<option value='$posi' $ya> ".$data['descr']."</option>";
	} 
?>
</select></td>
            </tr>
          <tr>
            <td height="5"></td>
            <td></td>
            </tr>
        </table>
      </div></td>
      <td width="650" align="left" style="padding:0">
<div style="border:1px solid #CCC; width:650px; overflow:auto">
<table width="472" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td height="30" colspan="2" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Schedule Information</strong></td>
  </tr>
  <tr>
    <td height="5" colspan="2"></td>
  </tr>
 
  <tr>
    <td width="123" height="25"><strong>Date</strong></td>
    <td>
    <input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" >
          <img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align='top'>
    </td>
  </tr>
  <tr>
    <td height="25"><strong>New Schedule</strong></td>
    <td>
    <select name="new_schedule" id="new_schedule">
    <option value="">== Select One ==</option>
    <?php
	$query_scd="select distinct(groupid) from `tbashfscha` order by groupid asc";	
	$exec=sql_query($query_scd);
	while($ono=sql_fetch_array($exec)){
		$ya=($new_schedule==$ono['groupid'])?"selected":"";
		echo "<option value=\"$ono[groupid]\" $ya>$ono[groupid]</option>";
		
	}
	?>
    </select>
    </td>
  </tr>
  <tr>
  <td height="25"></td>
  <td></td>
  </tr>
  <tr>
    <?php if ($arrmenuapp[$fndmenu]=='c'){ ?><td height="25">&nbsp;</td>
        <td width="312"><span style="padding-top:5px;padding-bottom:5px;vertical-align:top">
          <?php
	echo $msgs;
?>
        </span></td> <?php } ?>
   
  </tr>
  <tr>
    <td height="25" colspan="2" align="center"><input type="submit" name="save" id="save" value="   save   " onClick="return cekSelected();">              &nbsp;&nbsp;</td>
  </tr>
</table>
</div>
</td>
</tr>
</table>
</td>
    </tr>
  </table>
<div class="quest">
&nbsp;&nbsp;&nbsp;<a href="javascript:void();" onClick="checkall();">Check All</a>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<a href="javascript:void();" onClick="uncheckall();">UnCheck All</a></br>
  <table width="900" border="1" cellpadding="2" cellspacing="2">
  <tr bgcolor="#F9F9F9">
    <td height="25" align="center" style="font-size:9px"><strong>Setting</strong></td>
    <td width="218" height="25" align="center" style="font-size:9px"><div onClick="window.location='tbachangeschedule.php?order=id'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Employee ID</strong>
	</div>
	</td>
    <td width="200" align="center" style="font-size:9px"><div onClick="window.location='tbachangeschedule.php?order=name'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Full Name</strong>
	</div></td>
    <td width="140" align="center" style="font-size:9px"><div onClick="window.location='tbachangeschedule.php?order=divisi'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Division</strong>
      </div></td>
    <td width="145" align="center" style="font-size:9px"><div onClick="window.location='tbachangeschedule.php?order=deptid'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Department</strong>
      </div></td>
    <td width="140" align="center" style="font-size:9px"><div onClick="window.location='tbachangeschedule.php?order=old_schedule'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Schedule</strong>
      </div></td>
    </tr>
  <?php
  	$Rlimit=200;
	$position=($page * $Rlimit)-$Rlimit+1;
	
  	$n=0;
	
	$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
	$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
	$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
	$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
	$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
	
	// Pendifinisian variable pencarian	
	
	$WHERE="";
	
	if(!empty($Dpt)){
			if(!empty($WHERE)) $WHERE.=" and ";
			$WHERE.=" `tbempinfa`.`deptid`='$Dpt'";
		}
		
		
		if(!empty($Pt)){
			if(!empty($WHERE)) $WHERE.=" and "; 
			$WHERE.=" `tbempinfa`.`companyid`='$Pt'";
		}
		if(!empty($Cab)){
			if(!empty($WHERE)) $WHERE.=" and "; 
			$WHERE.=" `tbempinfa`.`divisionid`='$Cab'";
		}
		
		if(!empty($POS)){
			if(!empty($WHERE))$WHERE.=" AND ";
			$WHERE.="`tbempinfa`.`positionid`='$POS'";
		}
	
	
		if(!empty($WHERE))$WHERE.=" AND  ";
		$WHERE.=" ((".$company.") AND (".$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))";
	
	$SQLNAME="CONCAT(`tbempinfa`.`firstname`, RTRIM(CONCAT(' ', `tbempinfa`.`midname`)), RTRIM(CONCAT(' ', `tbempinfa`.`lastname`)))";
	if($order=="id") $ORDER="`tbempinfa`.`empid` DESC ";
	if($order=="name") $ORDER=" $SQLNAME asc ";
	if($order=="divisi") $ORDER="`tbempinfa`.`divisionid` desc";
	if($order=="deptid") $ORDER="`tbempinfa`.`deptid` DESC";
	if($order=="old_schedule") $ORDER="`tbempinfa`.`groupid`";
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
  <td height="30" style="padding:0"><input name="empid<?php echo $n;?>" type="text" id="empid<?php echo $n;?>" readonly value="<?php echo $r['empid'];?>" style="background:#FFF; font-size:9px; width:100%;"></td>
    <td style="padding:0"><input name="name" type="text" id="name" readonly value="<?php echo $name;?>" style="background:#FFF; font-size:9px; width:100%"></td>
    <td style="padding:0"><input name="div<?php echo $n;?>" type="text" id="div<?php echo $n;?>" readonly value="<?php echo $r['divisionid'];?>" style="background:#FFF;font-size:9px; width:100%; text-align:center;"></td>
    <td style="padding:0"><input name="dept<?php echo $n;?>" type="text" id="dept<?php echo $n;?>" readonly value="<?php echo $r['deptid'];?>" style="background:#FFF;font-size:9px; width:100%; text-align:center;"></td>
    <td style="padding:0"><input name="groupid<?php echo $n;?>" type="text" id="groupid<?php echo $n;?>" readonly value="<?php echo $r['groupid'];?>" style="background:#FFF;font-size:9px; width:100%; text-align:center;"></td>
    </tr>
  <?php
		}
	}
  ?>
</table><input name="num" id="num" type="hidden" value="<?php echo $n;?>">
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