<?php
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	getSystem();
	
	$valuemenu="tbtralistmentora.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Training Mentor List"; 
	
	if($arrmenuread[$fndmenu]!="c"){header("location:".$_SERVER["PHP_SELF"]."?menu=tbtralistmentora.php");exit();}
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$page=1;
	}else{
		$empid=(getMyCookies("keico_empid")!="")?getMyCookies("keico_empid"):$_POST['empid'];
	}
	
	if(strtolower($_GET["action"])=="selected" || $_POST["save"]){	
		$mentorid=$_POST['mentorid'];$status=$_POST['status'];$profile=$_POST['profile'];
		$address=$_POST['address'];$telp=$_POST['telp'];$fax=$_POST['fax'];
		$hp=$_POST['hp'];$email=$_POST['email'];$website=$_POST['website'];
		$gender=$_POST['gender'];$academic=$_POST['academic'];$name=$_POST['name'];

		if(strtolower($_GET["action"])!="selected") $empid=$_POST['empid']; else valueEmp();
		
		if($_POST["save"]) save();
	}else if($_POST["status"]){
		
		$mentorid=$_POST['mentorid']; 
		$status=$_POST['status'];
		setMyCookies("Status",$status);
		
		valueMentor();
	}else{
		$mentorid = getMyCookies("mentoridtra");	
		
		valueMentor();
	}
	
	if($_GET['action']=="selected"){
		$status=getMyCookies("Status");
	}
		
	if(empty($mentorid))$mentorid="MTR".date("YmdHis");
	
	function save(){
		global $mentorid;global $status;global $empid;global $name;global $address;
		global $telp;global $fax;global $hp;global $email;global $website;global $gender;
		global $profile;global $academic;global $num; global $query; global $fndmenu;
		global $arrmenuupd; global $arrmenuwrt; global $authorized; global $msg;
		
		if ((getMyCookies("mentoridtra")<>"")){ 			
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$keyid=getMyCookies("mentoridtra");
				if(strtolower($keyid) != strtolower($mentorid)) {
					cekID($mentorid);
					if($num > 0) {
						echo "<script language='javascript'>alert('Mentor ID has used by another mentor in list..');</script>";
						$msg="Save process fail.. Mentor ID has used by another mentor in list..";
					}else{
						deleteROW($keyid);
						insertROW();
					}
				}else{					
					deleteROW($keyid);
					insertROW();
				}
				
				$aktif=1;
			}else{
				$msg="You don't have access to update data..";	
				echo "<script language='javascript'>alert('You don`t have access to update data..');</script>";
			}
		}else{  
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				cekID($mentorid);
				if($num > 0) {
					echo "<script language='javascript'>alert('Mentor ID has used by another mentor in list..');</script>";
					$msg="Save process fail.. Mentor ID has used by another mentor in list..";
				}else{
					insertROW();
					$aktif=0;
				}
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
	  
	  	$hasil=sql_query($query);
	  	if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $mentorid);
				}else{
					Log_User("Update", $hal, getMyCookies("mentoridtra")." => ".$mentorid);
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbtralistmentora.php';</script>";
			}
	 	}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
	  	}
	}
	
	function valueMentor(){
		global $mentorid;global $status;global $empid;global $name;global $address;
		global $telp;global $fax;global $hp;global $email;global $website;global $gender;
		global $profile;global $academic;global $rexe;
		
		$query="SELECT * FROM `tbtramentora` WHERE `mentorid`='$mentorid'";
		
		$exec=sql_query($query);
		$rexe=sql_fetch_array($exec);
		
		if($_POST["status"]){
			if(strtolower($_POST["status"]) == "profesional"){
				//valueMentor2();
			}else{
				valueEmp();
			}	
		} else {
			if(strtolower($rexe["status"]) == "profesional"){
				valueMentor2();
			}else{
				valueEmp();
			}	
		}
		
		
	}
	
	function valueMentor2(){
		global $mentorid;global $status;global $empid;global $name;global $address;
		global $telp;global $fax;global $hp;global $email;global $website;global $gender;
		global $profile;global $academic;global $rexe;
		
		$status=$rexe['status'];
		$empid=$rexe['empid'];
		$name=$rexe['name'];
		$address=$rexe['address'];
		$telp=$rexe['telp'];
		$fax=$rexe['fax'];
		$hp=$rexe['hp'];
		$email=$rexe['email'];
		$website=$rexe['website'];
		$gender=$rexe['gender'];
		$profile=$rexe['profile'];
		$academic=$rexe['acdmc_title'];	
	}
	
	function valueEmp(){
		global $mentorid;global $status;global $empid;global $name;global $address;
		global $telp;global $fax;global $hp;global $email;global $website;global $gender;
		global $profile;global $academic;

		$query="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		$name=$r['firstname'];
		$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
		$name.=(!empty($r['midname']))?" ".$r['midname']:"";
		$email=$r["email"];
		
		
		$query="SELECT * FROM `tbemppersinfa` WHERE `empid`='$empid'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		$address=$r["address1"];
		$telp=$r["hometelp"];
		$fax=$r["homefax"];
		$hp=$r["homehp"];
		$genders=explode(",", $r['genderid']);
		$gender=$genders[1];
			  
		$query="SELECT * FROM `tbempeducationa` WHERE `empid`='$empid'";
		$mysql=sql_query($query);
		while($r=sql_fetch_array($mysql)){
			$schools=@explode(",", $r['eduid']);
			$school=$schools[0];
			$query="SELECT * FROM `tbteducationa` WHERE `eduid`='$school'";
			$exe=sql_query($query);
			$row=sql_fetch_array($exe);
			if ($row['grade'] > $grade){ $grade=$row['grade']; $academic=$school;}
		}

	}
		
	function insertROW(){
		global $mentorid;global $status;global $empid;global $name;global $address;
		global $telp;global $fax;global $hp;global $email;global $website;global $gender;
		global $profile;global $academic;global $num; global $query; global $fndmenu;
		global $arrmenuupd; global $arrmenuwrt; global $authorized; global $msg;
		
		$query="insert into `tbtramentora` (`mentorid`, `status`, `empid`, `name`, `address`, `telp`, `fax`, `hp`, ";
		$query.="`email`, `website`, `gender`, `profile`, `acdmc_title`, `updated`, `username`) values ('$mentorid', ";
		$query.="'$status', '$empid', '$name', '$address', '$telp', '$fax', '$hp', '$email', '$website', '$gender', '$profile', ";
		$query.="'$academic', '$now', '$keico_username')";
	}
	
	function deleteROW($id){
		$query="delete from `tbtramentora` where `mentorid` = '$id'";
		sql_query($query);
	}
	
	function cekID($id){
		global $num;
		
		$Rquery="select * from `tbtramentora` where `mentorid` = '$id'";
		$mysql=sql_query($Rquery);
		$num=sql_num_rows($mysql);
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Settings -> Mentor List</title>
<?php echo $grabber; ?>
<script language="javascript">	
	function gotolink(){
  		document.frmTRA.action="tblstempinfa.php?callphp=<?php echo $_SERVER["PHP_SELF"]; ?>__menu=tbtramentora.php";
  		document.frmTRA.submit();
	}

	function tanyadel(){
  		var mentor=document.getElementById("mentor").value.replace(" ","");
  		if (mentor!=""){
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
  		var mentor=document.getElementById("mentor").value.replace(" ","");
		var status=document.getElementById("status").value.replace(" ","");
  		
 		if(confirm("Do yo want to save this data ?")){
   			if (mentor!="" && status!=""){
				if(status.toLowerCase() == "employee"){
					var empid=document.getElementById("empid").value.replace(" ","");
					if (empid!=""){
						return true;
					}else{
						document.getElementById("empid").setAttribute("style","border-color:#ff0000");
						alert ('Required is empty..');
						return false;
					}
				}else{
					var name=document.getElementById("name").value.replace(" ","");
					var academic=document.getElementById("academic").value.replace(" ","");
      				if (name=="" || academic==""){
						if(name==""){
							document.getElementById("name").setAttribute("style","border-color:#ff0000");
						}
						if(academic==""){
							document.getElementById("academic").setAttribute("style","border-color:#ff0000");
						}
						alert ('Required is empty..');
						return false;
					}else{
						return true;
					}
				}
   			}else{
				if(mentor==""){
					document.getElementById("mentor").setAttribute("style","border-color:#ff0000");
				}
				
				if(status==""){
					document.getElementById("status").setAttribute("style","border-color:#ff0000");
				}
				alert ('Required is empty..');
     			return false;
    		}
  		}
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
	
	function showDefault(){
		document.getElementById("container").style.visibility="visible";	
		document.getElementById("srcEMP").style.visibility="visible";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.visibility="hidden";	
		document.getElementById("srcEMP").style.visibility="visible";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
</script>
</head>

<body <?php echo $load;?>>
<p class="title_top_content">Training Mentor</p>
<form name="frmTRA" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtramentora.php" method="post">
<div id="container">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" class="title_in_box1">Mentor Information</td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td height="27" style="padding:0"><table width="100%" border="0" cellspacing="2" cellpadding="2">
          <tr>
            <td width="132" height="27"><strong>Mentor ID</strong></td>
            <td width="700"><input name="mentorid" type="text" id="mentor" style="border:none; border-bottom:1px solid #000;" value="<?php echo $mentorid;?>" size="22" maxlength="17" readonly/>
              <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
          </tr>
          <tr>
            <td height="27"><strong>Status</strong></td>
            <td>
            <select name="status" id="status" onChange="frmTRA.submit();">
            <option value="">-- Select One --</option>
            <?php
				$statuses=array(1=>"Employee","Profesional");
				for($i=1;$i<=2;$i++){
					$ya=(strtolower($statuses[$i])==strtolower($status))?"selected":"";
			?>
            <option value="<?php echo $statuses[$i];?>" <?php echo $ya;?>> <?php echo $statuses[$i];?></option>
            <?php
				}
			?>
            </select>
            <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
          </tr>
          <?php
  				if(strtolower($status) == "employee"){
  		  ?>
          <tr>
            <td height="27"><strong>Employee ID</strong></td>
            <td>
            <input name="empid" type="text" id="empid" size="20" readonly value="<?php echo $empid;?>" style="background:#FFF"/>
            <input type="button" name="search" id="search" value="search" onClick="showFind();" />
            <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
            </td>
          </tr>
          <tr>
            <td height="27"><strong>Name</strong></td>
            <td>
            <input type="text" name="name" id="name" size="32" value="<?php echo $name;?>" readonly style="background:#FFF;"/>
            </td>
          </tr>
          <tr>
            <td height="27" valign="top" style="padding-top:5px"><strong>Address</strong></td>
            <td style="padding-top:3px">
            <textarea name="address" cols="30" rows="3" readonly id="address" style="background:#FFF;"><?php echo $address;?></textarea>
            </td>
          </tr>
          <tr>
            <td height="27"><strong>Telp</strong></td>
            <td>
            <input name="telp" type="text" id="telp" value="<?php echo $telp;?>" size="21" maxlength="24" readonly style="background:#FFF;"/>
            </td>
          </tr>
          <tr>
            <td height="27"><strong>Fax</strong></td>
            <td>
            <input name="fax" type="text" id="fax" value="<?php echo $fax;?>" size="21" maxlength="24" readonly style="background:#FFF;"/>
            </td>
          </tr>
          <tr>
            <td height="27"><strong>HP</strong></td>
            <td>
            <input name="hp" type="text" id="hp" value="<?php echo $hp;?>" size="21" maxlength="24" readonly style="background:#FFF;"/>
            </td>
          </tr>
          <tr>
            <td height="27"><strong>Email</strong></td>
            <td>
            <input name="email" type="text" id="email" value="<?php echo $email;?>" size="37" maxlength="32" readonly style="background:#FFF;"/>
            </td>
          </tr>
          <tr>
            <td height="27"><strong>Website</strong></td>
            <td>
            <input type="text" name="website" id="website" size="38" maxlength="50" value="<?php echo $website;?>" onKeyPress="return WebsiteValue(event)" />
            </td>
          </tr>
          <tr>
            <td height="27"><strong>Gender</strong></td>
            <td>
            <input name="gender" type="text" id="gender" value="<?php echo $gender;?>" size="7" readonly style="background:#FFF;" />
            </td>
          </tr>
          <tr>
            <td height="27"><strong>Academic Title</strong></td>
            <td>
            <input name="academic" type="text" id="academic" value="<?php echo $academic;?>" size="4" maxlength="3" readonly style="background:#FFF;"/>
            </td>
          </tr>
          <?php
		}else{
  ?>
          <tr>
            <td height="27"><strong>Name</strong></td>
            <td>
            <input type="text" name="name" id="name" size="32" value="<?php echo $name;?>" onKeyPress="return StringNSpace(event)"/>
            <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
            </td>
          </tr>
          <tr>
            <td height="27" valign="top" style="padding-top:5px"><strong>Address</strong></td>
            <td style="padding-top:3px">
            <textarea name="address" cols="30" rows="3" id="address" onKeyPress="return NotCharSpecial(event)"><?php echo $address;?></textarea>
            </td>
          </tr>
          <tr>
            <td height="27"><strong>Telp</strong></td>
            <td>
            <input name="telp" type="text" id="telp" size="21" maxlength="24" value="<?php echo $telp;?>" onKeyPress="return NumberOnly(event)"/>
            </td>
          </tr>
          <tr>
            <td height="27"><strong>Fax</strong></td>
            <td>
            <input type="text" name="fax" id="fax" size="21" maxlength="24" value="<?php echo $fax;?>" onKeyPress="return NumberOnly(event)" />
            </td>
          </tr>
          <tr>
            <td height="27"><strong>HP</strong></td>
            <td>
            <input type="text" name="hp" id="hp" size="21" maxlength="24" value="<?php echo $hp;?>" onKeyPress="return NumberOnly(event)" />
            </td>
          </tr>
          <tr>
            <td height="27"><strong>Email</strong></td>
            <td>
            <input type="email" name="email" id="email" size="37" maxlength="37" value="<?php echo $email;?>" onKeyPress="return EmailValue(event)" />
            </td>
          </tr>
          <tr>
            <td height="27"><strong>Website</strong></td>
            <td>
            <input type="text" name="website" id="website" size="38" maxlength="50" value="<?php echo $website;?>" onKeyPress="return WebsiteValue(event)" />
            </td>
          </tr>
          <tr>
            <td height="27"><strong>Gender</strong></td>
            <td>
            <select name="gender">
            <option value=""></option>
            <?php
				$genders=array(1 => "Male","Female");
				for ($i=1;$i<=2;$i++){
					$ya=($genders[$i]==$gender)?"selected":"";
			?>
            <option value="<?php echo $genders[$i];?>" <?php echo $ya;?>> <?php echo $genders[$i];?></option>
            <?php
				}
			?>
            </select>
            </td>
          </tr>
          <tr>
            <td height="27" valign="top"><strong>Profile</strong></td>
            <td>
            <textarea name="profile" cols="30" rows="4" id="profile" onKeyPress="return NotCharSpecial(event)"><?php echo $profile;?></textarea>
            </td>
          </tr>
          <tr>
            <td height="27"><strong>Academic Title</strong></td>
            <td>
            <select name="academic" id="academic">
            <option value="">-- Select One --</option>
            <?php 
				$sqlquery="SELECT * FROM `tbteducationa` order by `grade` asc";
				$Rquery=sql_query($sqlquery);
				while($data=sql_fetch_array($Rquery)){ 
					$ya = (strtolower($data['eduid']) == strtolower($academic)) ?"selected":"";
					echo "<option value='".$data['eduid']."' $ya> ".$data['eduid']."</option>";
				} 
	  		?>
            </select>
            <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
            </td>
          </tr>
          <?php
				}
  		  ?>
        </table>
        </td>
      </tr>
      <tr>
        <td height="5"></td>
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
          <th height="5" class="asADS" scope="row"></th>
        </tr>
        <tr>
          <td class="asADS">
            <input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave()">
            <input type="submit" name="reload" class="button_other" value="Reload">
            <input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtralistmentora.php'">
            <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
            <span style="color:#F00000;font-weight:bold"><br /><br />
              &nbsp;&nbsp;&nbsp;* = Required</span>
          </td>
        </tr>
        <tr>
          <th height="5" class="asADS" scope="row"></th>
        </tr>
      </table>
    </div>
  </div>
<?php printListEmp("frmTRA");?>
</form>
</body>
</html>