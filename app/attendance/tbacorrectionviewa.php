<?php
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	include "function_file/function_processa.php";
	getSystem();

	$hal="Notification Missing Clocking";	
	$keico_username=getMyCookies("keico_username");
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$datepicker =$_POST['datepicker'];
	$datepicker2 =$_POST['datepicker2'];
	
	if($_POST["process"]){
		$empid=array();$name=array();$deptid=array();$title=array();$datet=array();$shift=array();$timeop=array();
		$operation=array();$adddate=array();$addtime=array();$op=array();$status=array();
	
		$no=intval($_POST["no"]);
		$now=date("Y-m-d");
		
		$sql="INSERT INTO `tbarawdata` (`empid`, `datet`, `time`, `fk`, `nodeid`, `event`, `trans`, `mode`, 
			  `proc`, `updateid`, `username`, `date_acc`, `acc` , `approved`, `notapproved`, `date_acc2`, 
			  `date_acc3`)  VALUES ";
		for($i = 1; $i <= $no; $i++){
			$empid=$_POST["empid".$i];
			$datet=$_POST["date".$i];
			$dateout=$_POST["dateout".$i];
			$status=$_POST["status".$i];
			$timein=$_POST["timein".$i];
			$timeout=$_POST["timeout".$i];
			
			if($status == 1){
				
				if($timein != ""){
					$query=$sql . "('$empid', '$datet', '$timein', '0', '0000000', 'E104', '0', '1', '0', '$now', 
									'$keico_username', '$now', '$keico_username', 'c', 'u', '$now', '$now')";
					sql_query($query);	
				}
				
				if($timeout != ""){
					$query=$sql . "('$empid', '$dateout', '$timeout', '30', '0000000', 'E104', '0', '1', '0', '$now', 
									'$keico_username', '$now', '$keico_username', 'c', 'u', '$now', '$now')";
					sql_query($query);	
				}
			} else if($status == 2) {	
				if($timeout != ""){			
					$query=$sql . "('$empid', '$dateout', '$timeout', '30', '0000000', 'E104', '0', '1', '0', '$now', 
									'$keico_username', '$now', '$keico_username', 'c', 'u', '$now', '$now')";
					sql_query($query);	
				}
			}
			
			/*echo "<script language=\"javascript\">
			alert('Data has been process..');
			window.location='$uri?menu=tbacorrectiona.php';
		  </script>";	*/
		}
		
			
	}
	
	$empid=array();$name=array();$deptid=array();$title=array();$datet=array();$shift=array();$timeop=array();
	$operation=array();$adddate=array();$addtime=array();$op=array();

	$no=0;
	$sql="SELECT a.`shiftid` AS `shift`, a.`datem`, a.`timein`, a.`timeout`, b.* FROM `rpt_dailytsa` a 
		 INNER JOIN `tbempinfa` b ON a.`empid`=b.`empid` WHERE a.`username`='$keico_username' AND 
		 (a.`descr`='Data Not Complete' OR a.`descr`='Record Not Found/Alpa' OR a.`descr`='Record Not Found') 
		 AND b.`empstsid` <> '3,Not Active' ORDER BY a.`datem` ASC, b.`firstname` ASC, b.`midname` ASC, b.`lastname` ASC 
		 LIMIT 500";	
	
	$exe=sql_query($sql);
	$num=sql_num_rows($exe);	
	while($rexe=sql_fetch_array($exe)){
		$no++;
		$empid[$no]=$rexe['empid'];
		$sqlemp="select * from `tbempinfa` where empid='$empid[$no]'";
		$exe1=sql_query($sqlemp);	
		$data=sql_fetch_array($exe1);
		if ($data){
			$name[$no]=$data['firstname']." ".$data['midname']." ".$data['lastname'];
			$deptid[$no]=$data['deptid'];
			$title[$no]=$data['titleid'];
		}
		
		$shift[$no]=$rexe['shift'];
		$datet[$no]=$rexe['datem'];
		$timein[$no]=$rexe['timein']; 
		$timeout[$no]=$rexe['timeout'];
		
		$status[$no]=$timein[$no] == ""? "1": "2";
		$addtime=(empty($addtime))?"00:00":$addtime;
	}	
		
	$border1="style=\"border:1px solid #CCC; border-right:0; padding:0;\"";	
	$border2="style=\"border:1px solid #CCC; padding:0;\"";
	$border3="style=\"border:1px solid #CCC; border-top:0; border-right:0;\"";
	$border4="style=\"border:1px solid #CCC; border-top:0;\"";
	$border5="style=\"border:1px solid #CCC; border-left:0; padding:0;\"";
	$border=" style=\"border:#CCC solid 0.5px;\"";	
	$txtlock="width:100%; border:0;";
?>
<?php echo $grabber;?>
<script language="javascript">
	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		$( "#datepicker" ).datepicker( "option", "showAnim", "drop" );
	});
	
	function tanyasave(){
		var rtime= /^(([0-1]?[0-9])|([2][0-3])):([0-5]?[0-9])/;
		
		var msg="";
		var num = $('#num').val().replace(" ", "");
		var err=0;
		var valid=0;
		
		for(a=1; a <= num; a++){
			var datein=$('#datet' + a).val().replace(" ", "");
			var dateout=$('#dateout' + a).val().replace(" ", "");
			var timein=$('#timein' + a).val().replace(" ", "");
			var timeout=$('#timeout' + a).val().replace(" ", "");
			var stats=$('#status' + a).val().replace(" ", "");
			
			if(timeout == ""){
				valid=valid == 1? 1: 0;
				
				
				if(stats == 1 && timein != "" && timein.match(rtime)) valid=1;
				
			} else {
				valid=1;
				
				if(stats == 1){
					if(!timein.match(rtime)){
						valid=0;
						msg+="  - Row " + a + " : Time in not valid.";
						break;
					}
					
					if(!timeout.match(rtime)){
						valid=0;
						msg+="  - Row " + a + " : Time out not valid.";
						break;
					}
					
					if(timein == "" && timeout != ""){
						valid=0;
						msg+="  - Row " + a + " : Please input time in before input time out.";
						break;
					}					
					
					var dtm1=datein + " " + timein;
					var dtm2=dateout + " " + timeout;
					
					if(dtm1 > dtm2 && timein != "" && timeout != ""){
						valid=0;
						msg+="  - Row " + a + " : Date and time in than greater Date and time out.";
						break;
					}					
				} else {
					if(!timeout.match(rtime)){
						valid=0;
						msg+="  - Row " + a + " : Time out not valid.";
						break;
					}
					
					var dtm1=datein + " " + timein;
					var dtm2=dateout + " " + timeout;
					
					if(dtm1 > dtm2 && timein != "" && timeout != ""){
						valid=0;
						msg+="  - Row " + a + " : Date and time in than greater Date and time out.";
						break;
					}		
				}
			}
		}
			
		if(valid != 1){				
			if(msg == "") msg="  - Please input attendance employee first.";	
			err=1;
		}
		
		if(err == 1){
			alert('Error:\n' + msg);	
			return false;
		}
	}
	
	function cekDate(varID){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
	}
	
	function cekValue(obj){
		var re= /^(([0-1]?[0-9])|([2][0-3])):([0-5]?[0-9])/;
		var hour1=document.getElementById(obj).value;
		HH1="";MM1="";
		
		if(hour1.replace(" ","") == "") hour1="00:00";
		
		var search1=hour1.search(":");
		
		if(search1 != -1){
			var times1=hour1.split(":");
			HH1=times1[0];
			MM1=times1[1];
			
			if(HH1.length==0) HH1="00";
			if(HH1.length==1) HH1="0"+HH1;
			if(MM1.length==0) MM1="00";
			if(MM1.length==1) MM1="0"+MM1;
			
			if(parseFloat(HH1) > 23) HH1="23";
			if(parseFloat(HH1) < 1) HH1="00";
			if(parseFloat(MM1) > 59) MM1="59";
			if(parseFloat(MM1) < 1) MM1="00";
		}else{
			HH1="00";
			if(parseFloat(hour1) > 59){MM1="59";}
			else if(parseFloat(hour1) < 1) {MM1="00";}
			else{MM1=parseFloat(hour1);}
			
			var minute1=parseFloat(MM1)+'';
			if(minute1.length == 1) MM1="0"+parseFloat(MM1);
		}
		
		document.getElementById(obj).value=HH1+":"+MM1;
	}
	
	function checkAll(varObj, varCount){
		for (i=1;i<=varCount;i++){
			var box=document.getElementById(varObj+"("+i+")");
			if (box != null){
				document.getElementById(varObj+"("+i+")").checked = true;
			}
		}
	}

	function uncheckAll(varObj, varCount){
		for (i=1;i<=varCount;i++){
			var box=document.getElementById(varObj+"("+i+")");
			if (box != null){		
				document.getElementById(varObj+"("+i+")").checked = false;
			}
		}
	}

</script>
<style>
	td.title{
		color: #FFF;
		font-weight: bold;	
	}
	
	td.value{
		padding-left: 5px;
	}
	
	td.value2{
		padding: 0 5px;
	}
	
	td.value2 input{
		text-align: center;
	}
</style>
</head>

<body>
<p class="title_top_content">Attendance Correction</p>
<form method="POST" action="<?php echo $uri; ?>?menu=tbacorrectionviewa.php" name="frmATTS">
<table cellpadding="0" cellspacing="0">
<tr bgcolor="#116B8D">
  <td height="28" width="1" bgcolor="#116B8D" class="title"></td>
  <td width="40" height="28" align="center" class="title">No</td>
  <td width="1" bgcolor="#CCC"></td>
  <td width="125" align="center" class="title">ID</td>
  <td width="1" bgcolor="#CCC"></td>
  <td width="235" align="center" class="title">Name</td>
  <td width="1" bgcolor="#CCC"></td>
  <td width="125" align="center" class="title">Date In</td>
  <td width="1" bgcolor="#CCC"></td>
  <td width="125" align="center" class="title">Shift</td>
  <td width="1" bgcolor="#CCC"></td>
  <td width="75" align="center" class="title">Time In</td>
  <td width="1" bgcolor="#CCC"></td>
  <td width="125" align="center" class="title">Date Out</td>
  <td width="1" bgcolor="#CCC"></td>
  <td width="75" align="center" class="title">Time Out</td>
  <td width="1" bgcolor="#116B8D"></td>
</tr>
<?php
  for($i=1; $i <= $no;$i++){
	  $bgcolor=($i % 2 == 0)? "bgcolor='#F9F9F9'": "bgcolor='#FFF'"; 
?>
<tr <?php echo $bgcolor;?>>
  <td height="28" width="1" bgcolor="#116B8D"></td>
  <td class="value">
  	<?php echo $i;?>
  </td>
  <td width="1" bgcolor="#CCC"></td>
  <td class="value">
  	<input name="empid<?php echo $i;?>" type="hidden" id="empid<?php echo $i;?>" value="<?php echo $empid[$i];?>">
  	<?php echo $empid[$i];?>
  </td>
  <td width="1" bgcolor="#CCC"></td>
  <td class="value">
  	<?php echo $name[$i];?>
  </td>
  <td width="1" bgcolor="#CCC"></td>
  <td class="value">
  	<input name="date<?php echo $i;?>" type="hidden" id="datet<?php echo $i;?>" value="<?php echo $datet[$i];?>">
  	<?php echo date("d F Y", strtotime($datet[$i]));?>
  </td>
  <td width="1" bgcolor="#CCC"></td>
  <td class="value">
  	<?php echo $shift[$i];?>
  </td>
  <td width="1" bgcolor="#CCC"></td>
  <td class="value2">
  	<?php if($timein[$i] != "") $ya="readonly"; else $ya=""; ?>
  	<input name="timein<?php echo $i;?>" type="text" id="timein<?php echo $i;?>" value="<?php echo $timein[$i];?>" onChange="cekValue(this.id);" style="width: 100%;" <?php echo $ya; ?>>
  </td>
  <td width="1" bgcolor="#CCC"></td>
  <td class="value2">
  	<select name="dateout<?php echo $i;?>" id="dateout<?php echo $i;?>" style="width: 100%;">
    	<?php
			$dt=strtotime($datet[$i]);
			for($j=$dt; $j <= $dt + 86400; $j+=86400){
				$tgl=date("Y-m-d", $j);	
				if($tgl == $datet[$i]) $ya=" selected"; else $ya="";
		?>
    	<option value="<?php echo $tgl;?>"<?php echo $ya;?>><?php echo date("d F Y", $j);?></option>
    	<?php
		    }
		?>
    </select>
  <td width="1" bgcolor="#CCC"></td>
  <td class="value2">
  	<input name="timeout<?php echo $i;?>" type="text" id="timeout<?php echo $i;?>" value="<?php echo $timeout[$i];?>" onChange="cekValue(this.id);" style="width: 100%;">
  </td>
  <td width="1" bgcolor="#116B8D"><input name="status<?php echo $i;?>" id="status<?php echo $i;?>" type="hidden" value="<?php echo $status[$i];?>"></td>
</tr>
<?php
  }
?>
<tr <?php echo $bgcolor;?>>
  <td width="1" bgcolor="#116B8D"></td>
  <td height="5"></td>
  <td width="1" bgcolor="#CCC"></td>
  <td></td>
  <td width="1" bgcolor="#CCC"></td>
  <td></td>
  <td width="1" bgcolor="#CCC"></td>
  <td></td>
  <td width="1" bgcolor="#CCC"></td>
  <td></td>
  <td width="1" bgcolor="#CCC"></td>
  <td></td>
  <td width="1" bgcolor="#CCC"></td>
  <td></td>
  <td width="1" bgcolor="#CCC"></td>
  <td></td>
  <td width="1" bgcolor="#116B8D"></td>
</tr>
<tr>
  <td height="2" colspan="17" bgcolor="#116B8D"><input type="hidden" name="no" id="num" value="<?php echo $num; ?>" /></td>
</tr>
</table>
<?php
	if($no > 0){
?>
<br />
<input name="process" onClick="return tanyasave()" class="button_add" type="submit" value="Update Data Absence" id="process">
<br /><br />
<?php 
	}
?>
</form>
</body>
</html>