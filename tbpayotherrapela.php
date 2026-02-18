<?php
	include "function_file/function_getsys.php";
	require("function_file/function_crypt.php");
	getSystem();
	
	$getdata=$_GET['data'];
	if ($_GET['dateproces']==""){
		$dateproces=getMyCookies("dateproces");		
	}else{
		$dateproces=$_GET['dateproces'];
		setMyCookies("dateproces", $_GET['dateproces']);
	}
	
	if ($_GET['empid']<>""){
		$empid=$_GET['empid'];
	}else{
		$empid=getMyCookies("empidrapel");
	}
	
	$str="select * from `hr_emp`.`tbempinfa` where empid='$empid'";
	$my=@mysql_query($str);
	$r=@mysql_fetch_array($my);
	if ($r){
		$empid=$r['empid'];
		$name=$r['firstname'];
		$name.=(!empty($r['midname']))?" ".$r['midname']:"";
		$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
		$department=(!empty($r['deptid']))?" ".$r['deptid']:"";			
		$salary=number_format(round(decrypt($r['salary']) / 30),'0','.',',');//tambah ali
		$sly=round(decrypt($r['salary']) / 30);
		setMyCookies("empidrapel", $empid);
	}
	
	
	//cari ditabel rapelan
	bacadata();
	
	function bacadata(){
		global $bolsavevisible; global $bolentervisible; global	$boldeletevisible; global $bolada;
		global $msg;global $empid;global $salary;global $keico_username;global $now;global $days; global $datepicker;		 
		global $sly; global $dateproces; 
		
		$i=0;
		
		$bolsavevisible="";
		$bolentervisible="";
		$boldeletevisible="disabled";
		$bolada=0;	
		$days=0;
		
		$str="select * from `hr_pay`.`tbpayotherrapela` where empid='$empid'  and date_process='$dateproces'";
		$my=@mysql_query($str);
		while($r=@mysql_fetch_array($my)){
			$bolada=1;
			$bolsavevisible="disabled";
			$bolentervisible="disabled";
			$boldeletevisible="";
			$i++;
			$days=$r['days'];
			$datepicker[$i]=$r['datet'];
		}
		
		if ($bolada=="0"){	
			$days=intval($_POST["days"]);
			if($days < 1) $days=1; 
			if ($days>31) $days=31;
			
			for($i=1; $i <= $days; $i++){
				$num=$i;		
				if((strtolower($_GET["action"]) == "remove") && (intval($_GET["removerow"]) < $i)) {
					if($i > intval($_GET["removerow"])) $num=$i - 1;
				}			
				$datepicker[$num]=$_POST['datepicker'.$i];
			}		
		}
	}
	function save() {
		global $msg;global $empid;global $salary;global $keico_username;global $now;global $days; global $datepicker;		 
		global $sly; global $dateproces;
		$gaji=encrypt($sly);
		for($i=1; $i <= $days; $i++){			
				$sqlquery="DELETE FROM `hr_pays`.`tbpayotherrapela` WHERE `empid`='$empid' 
				AND `datet`='$datepicker[$i]'";
				@mysql_query($sqlquery);
				
				$sqlquery="INSERT INTO `hr_pay`.`tbpayotherrapela` (`empid`,`days`,`datet`,`salary`,`date_process`,
				`updated`, `username`) VALUES ";
				$sqlquery.="('$empid','$days','$datepicker[$i]','$gaji','$dateproces', '$now', '$keico_username')";
				@mysql_query($sqlquery);			
		}
		bacadata();
		$msg="Has been save..";			
		echo "<script language=\"javascript\">alert('Has been save..');</script>";
	}
	
	function delete() {
		global $msg;global $empid;global $salary;global $keico_username;global $now;global $days; global $datepicker;		 
		global $sly; global $dateproces;
		
		$sqlquery="DELETE FROM `hr_pay`.`tbpayotherrapela` WHERE `empid`='$empid' 
		AND  `date_process`='$dateproces'";
		@mysql_query($sqlquery);
		
		bacadata();
		$msg="Has been delete..";			
		echo "<script language=\"javascript\">alert('Has been delete..');</script>";
		
		
	}
	
	if ($_POST['save']){
		save();            
	}elseif ($_POST['delete']){		
		delete();            
	}

?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Notification</title>
<link href="style/style.css" media="screen" type="text/css" rel="stylesheet" />
<script language="javascript" src="js/event_keypress.js"></script><link type="text/css" media="screen" rel="stylesheet" href="style/style.css" />
<link type="text/css" media="screen" rel="stylesheet" href="style/jquery-ui-1.8.16.custom.css" />
<script src="js/event_keypress.js"></script>
<script src="js/jquery-1.6.2.min.js"></script>
<script src="js/jquery-ui-1.8.16.custom.min.js"></script>
<script language="javascript" type="text/javascript">
	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "drop" );
		
		$( "#datepicker1" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker1" ).datepicker( "option", "showAnim", "drop" );
		
		$( "#datepicker2" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker2" ).datepicker( "option", "showAnim", "drop" );
		
		$( "#datepicker3" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker3" ).datepicker( "option", "showAnim", "drop" );
		
		$( "#datepicker4" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker4" ).datepicker( "option", "showAnim", "drop" );
		
		$( "#datepicker5" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker5" ).datepicker( "option", "showAnim", "drop" );
		
		$( "#datepicker6" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});		
		$( "#datepicker6" ).datepicker( "option", "showAnim", "drop" );
		
		$( "#datepicker7" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});		
		$( "#datepicker7" ).datepicker( "option", "showAnim", "drop" );

		$( "#datepicker8" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});		
		$( "#datepicker8" ).datepicker( "option", "showAnim", "drop" );

		$( "#datepicker9" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});		
		$( "#datepicker9" ).datepicker( "option", "showAnim", "drop" );
		
		$( "#datepicker10" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});		
		$( "#datepicker10" ).datepicker( "option", "showAnim", "drop" );

		$( "#datepicker11" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});		
		$( "#datepicker11" ).datepicker( "option", "showAnim", "drop" );
		
		$( "#datepicker12" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});		
		$( "#datepicker12" ).datepicker( "option", "showAnim", "drop" );
		
		$( "#datepicker13" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});		
		$( "#datepicker13" ).datepicker( "option", "showAnim", "drop" );
		
		$( "#datepicker14" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});		
		$( "#datepicker14" ).datepicker( "option", "showAnim", "drop" );
		
		$( "#datepicker15" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});		
		$( "#datepicker15" ).datepicker( "option", "showAnim", "drop" );
		
		$( "#datepicker16" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});		
		$( "#datepicker16" ).datepicker( "option", "showAnim", "drop" );
		
		$( "#datepicker17" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});		
		$( "#datepicker17" ).datepicker( "option", "showAnim", "drop" );
		
		$( "#datepicker18" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});		
		$( "#datepicker18" ).datepicker( "option", "showAnim", "drop" );
		
		$( "#datepicker19" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});		
		$( "#datepicker19" ).datepicker( "option", "showAnim", "drop" );
		
		$( "#datepicker20" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});		
		$( "#datepicker21" ).datepicker( "option", "showAnim", "drop" );
		
				$( "#datepicker20" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});		
		$( "#datepicker21" ).datepicker( "option", "showAnim", "drop" );

		$( "#datepicker22" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});		
		$( "#datepicker22" ).datepicker( "option", "showAnim", "drop" );

		$( "#datepicker23" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});		
		$( "#datepicker23" ).datepicker( "option", "showAnim", "drop" );

		$( "#datepicker24" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});		
		$( "#datepicker24" ).datepicker( "option", "showAnim", "drop" );

		$( "#datepicker25" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});		
		$( "#datepicker25" ).datepicker( "option", "showAnim", "drop" );

		$( "#datepicker26" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});		
		$( "#datepicker26" ).datepicker( "option", "showAnim", "drop" );

		$( "#datepicker27" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});		
		$( "#datepicker27" ).datepicker( "option", "showAnim", "drop" );

		$( "#datepicker28" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});		
		$( "#datepicker28" ).datepicker( "option", "showAnim", "drop" );

		$( "#datepicker29" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});		
		$( "#datepicker29" ).datepicker( "option", "showAnim", "drop" );

		$( "#datepicker30" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});		
		$( "#datepicker30" ).datepicker( "option", "showAnim", "drop" );
		
		$( "#datepicker31" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});		
		$( "#datepicker31" ).datepicker( "option", "showAnim", "drop" );


	});
</script>
</head>

<body>
<form name="frmRapel" method="post" action="tbpayotherrapela.php">
	<table width="336" border="1">
	  <tr>
	    <td width="118">Empid</td>
	    <td width="479"><input name="empid" type="text" id="empid" value="<?php echo $empid;?>" size="15" readonly="readonly"></td>
      </tr>
	  <tr>
	    <td>Name</td>
	    <td><input name="empid2" type="text" id="empid2" value="<?php echo $name;?>" size="45" readonly="readonly"></td>
      </tr>
	  <tr>
	    <td>Department</td>
	    <td><input name="empid3" type="text" id="empid3" value="<?php echo $department;?>" size="40" readonly="readonly"></td>
      </tr>
	  <tr>
	    <td>Salary/days</td>
	    <td><input name="salary" type="text" id="salary" value="<?php echo $salary;?>" size="40" readonly="readonly"></td>
      </tr>
</table>
	<table width="625" height="100" border="0">
  </table>
	<p><br>
	Days Add
	<input name="days" type="text" id="days" value="<?php echo $days;?>" size="5" >
	<input type="submit" <?php echo $bolentervisible;?> name="enter" id="enter" value="enter">
	</p>
	<table width="340" border="1">
	  <tr>
	    <td width="42">&nbsp;</td>
	    <td width="41">No</td>
	    <td width="235">Date</td>
      </tr>
	  <?php
		  for($i=1; $i <= $days; $i++){
			  if ($i % 2 != 0) $bgcolor="bgcolor=\"#FFFFFF\""; else $bgcolor="bgcolor=\"#F9F9F9\"";
		?>
		<tr <?php echo $bgcolor;?>>
	  
	    <td><span style="<?php echo $padding.'; '.$border3;?>"><img src="image/delete.gif" height="20" title="  Remove records in list  " onClick="frmRapel.action='<?php echo $_SERVER['PHP_SELF']."?action=remove&removerow=$i";?>'; frmRapel.submit();"></span></td>
	    <td><strong><?php echo $i;?></strong></td>
	    <td><input type="text" name="datepicker<?php echo $i;?>" id="datepicker<?php echo $i;?>" value="<?php echo $datepicker[$i];?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
        <img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker<?php echo $i;?>').focus();" align="top"></td>
       </tr>
       <?php
				}
		?></table>
	<p>
	  <input type="submit" <?php echo $bolsavevisible;?>  name="save" id="save" value="     save    " />
	  <input type="submit" <?php echo $boldeletevisible;?> name="delete" id="delete" value="   delete   ">
	  <input type="button" name="close" id="close" onClick="window.close();window.opener.location.reload();" value="     close     " />
  </p>
</form>
</body>
</html>