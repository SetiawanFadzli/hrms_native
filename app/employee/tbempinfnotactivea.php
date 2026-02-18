<?php
	include "function_file/function_getsys.php";
	getSystem();

	$valuemenu="tbempappointltra.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Contract Employee";
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:tbempappointltra.php"); exit;}
	
	//***** LOAD TO TEXTFIELD *************************************************************************
	$now=date("Y-m-d");
	if($_GET['action']=='selectuser') {
		$empid=$_GET['empid'];
  		setMyCookies("empid_selected", $empid);
		$sqlquery="SELECT * FROM `tbempinfa` WHERE empid='$empid'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){
			//$empid=$data['empid'];
			$firstname=$data['firstname'];
			$midname=$data['midname'];
			$lastname=$data['lastname'];
			$empstsid=$data['empstsid'];
		}
	}else{
		$empid=$_POST['empid'];
		$firstname=$_POST['firstname'];
		$midname=$_POST['midname'];
		$lastname=$_POST['lastname'];	
		$empstsid=$_POST['empstsid'];

		if(empty($empid)){
			$empid=getMyCookies("empid");
			$sqlquery="SELECT * FROM `tbempinfa` WHERE empid='$empid'";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){
				//$empid=$data['empid'];
				$firstname=$data['firstname'];
				$midname=$data['midname'];
				$lastname=$data['lastname'];
				$empstsid=$data['empstsid'];
			}
		}
	}
	
    if ($_POST['save']=="save") {
    	//echo 'proses save';
		save($empid);
		header("location:ntfempappointltra.php");
		exit();
	}

	function save($data) {
		global $keico_username;
		global $now;
		global $empid;
		global $firstname;
		global $midname;
		global $lastname;
		global $empstsid;
  		global $hal;
		global $msg;
	
		$sqlquery="SELECT * FROM `tbempinfa` WHERE empid='$empid'";
		$Rquery=sql_query($sqlquery);
		$Rfetch=sql_fetch_array($Rquery);
		//echo var_dump($Rfetch);
		if ($Rfetch) { 
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
			
			if ($authorized==1){ 
				$sqlquery="UPDATE `tbempinfa` SET updated='$now', username='$keico_username', empstsid='$empstsid' WHERE `tbempinfa`.`empid`='$empid'";
			  	$Rquery=sql_query($sqlquery);
				  if ($Rquery)  { 
					if(empty($msg)){
						Log_User("Update", $hal, $empid." | ".$empstsid);
						$msg="Save process success..";
					}
				  }else{
					if(empty($msg)){$msg="Save process fail..";}
				  }
			}else{
				$msg="You don't have access to update data..";
			}
		}
	}
  ?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Not Active Employee</title>
<link href="style/style.css" media="screen" type="text/css" rel="stylesheet" />
</head>    
<script type="text/javascript" language="javascript">	
	function tanyasave(){
		var empid=document.getElementById("empid").value.replace(" ","");
		if (empid!=""){
			if(confirm("Do yo want to save data ?")){
				return true;
			}else{
				return false;
			}
		}else{			
			return false;
		}
	}
</script>
<span class="organization">Employee -&gt; Information Status</span>
<?php
  if (!empty($msg)){echo "<br />$msg";}
?>
</p>
        <form method="POST" action="ntfempappointltra.php" name="frmTable">
            <table width="422" border="0">
                <tr>
                    <th width="133" class="asADS" scope="row">Employee ID </th>
                    <td width="279"><input type="text" name="empid" id="empid" value="<?php echo $empid; ?>" readonly="readonly"/></td>
                </tr>
				<tr>
                    <th width="133" class="asADS" scope="row">First Name </th>
                    <td width="279"><input type="text" name="firstname" value="<?php echo $firstname; ?>" readonly="readonly"/></td>
                </tr>
				<tr>
                    <th width="133" class="asADS" scope="row">Midle Name</th>
                    <td width="279"><input type="text" name="midname" value="<?php echo $midname; ?>" readonly="readonly"/></td>
                </tr>
				<tr>
                    <th width="133" class="asADS" scope="row">Last Name</th>
                    <td width="279"><input type="text" name="lastname" value="<?php echo $lastname; ?>" readonly="readonly"/></td>
                </tr>
				<tr>
                    <th width="133" class="asADS" scope="row">Emp Status</th>
                    <td width="279"><select class="textbox" name="empstsid">
                      <option>3,Not Active</option>
                    </select class="textbox"></td>
                </tr>
				<tr>
                    <th width="133" class="asADS" scope="row">&nbsp;</th>
                    <td width="279">&nbsp;</td>
                </tr>
			<tr>				
			        <th class="asADS" scope="row"></th>
                    <td><span class="asADS">
                      <input type="submit" name="save"  onClick="return tanyasave();" class="button_add"/>
                      <input type="submit" name="cancel" value="cancel" onClick="window.location='ntfempappointltra.php'" class="button_delete"><?php if (!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
                    </span></td>
              </tr>
            </table>
        </form>
</body>
</html>
