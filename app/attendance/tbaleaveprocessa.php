<?php
	include "function_file/function_getsys.php";
	getSystem();

	$valuemenu="tbaleavepermita.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));    
	$hal="Attendance Leave Permit";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	$SQL="select * from `tbsecusernamea` inner join `tbseccompaccessa` on `tbsecusernamea`.`grpcompaccessa` ";
	$SQL.="= `tbseccompaccessa`.`grpcompaccessa` where `tbsecusernamea`.`username` = '".$_COOKIE["keico_username"]."'";
	$mysql=sql_query($SQL);
	$r=sql_fetch_array($mysql);
	$accessEMP=$r['grpcompaccessa'];
	
	$SQL="select * from `tbsecmenuaccessa` inner join `tbseccompaccessa` on `tbsecusernamea`.`grpmenuaccessa` ";
	$SQL.="= `tbsecmenuaccessa`.`grpmenuaccessa` where `tbsecusernamea`.`username` = '".$_COOKIE["keico_username"]."'";
	$mysql=sql_query($SQL);
	$r=sql_fetch_array($mysql);
	$accessMENU=$r['grpmenuaccessa'];
	
	$from_date=$_POST['from_date'];
  	$from_month=$_POST['from_month'];
  	$from_years=$_POST['from_years'];
	$to_date=$_POST['to_date'];
  	$to_month=$_POST['to_month'];
  	$to_years=$_POST['to_years'];
	$codeprocess=$_POST['codeprocess'];
	if (empty($from_date)){$from_date=date("d", mktime(0, 0, 0, date("m") - 1, date("d") + 1, date("Y")));}
	if (empty($from_month)){$from_month=date("m", mktime(0, 0, 0, date("m") - 1, date("d") + 1, date("Y")));}
	if (empty($from_years)){$from_years=date("Y", mktime(0, 0, 0, date("m") - 1, date("d") + 1, date("Y")));}
	if (empty($to_date)){$to_date=date("d")+0;}
	if (empty($to_month)){$to_month=date("m")+0;}
	if (empty($to_years)){$to_years=date("Y")+0;}
	if (empty($codeprocess)){$codeprocess="All";}
	$datefr=$from_years."-".$from_month."-".$from_date;
	$datetl=$to_years."-".$to_month."-".$to_date;
	
	if ($_POST["save"]){
		for($i=1;$i<=$_POST["countrecord"];$i++){
			$query="";
			
			if($_POST["process".$i]==1){
				$during=$_POST['interval'.$i];
				if ($fndmenu>0){
					if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
				}else{
					$authorized=0;
				}
				
				$leaves=@explode(",", $leaveid);
				$query="select * from `tbtleavea` where `leaveid` = '".$leaves[0]."'";
				$mysql=sql_query($query);
				$r=sql_fetch_array($mysql);
				if($r){
					$during=($r['maxdays']< intval($during))?$r['maxdays']:intval($during);  
				}
				
				if($during == 0){$during=1;}
				
				if(strtolower($accesMENU) == "admin" && strtolower($accesEMP) == "admin"){$authorized=1;}
				
				if ($authorized==1){
					$query="update `tbaleavea` set `tbaleavea`.during='$during', ";
					
					$prcsapprvd1=($_POST["cek".$i."a"]=="on")?"c":"u"; 
					$prcsapprvd2=($_POST["cek".$i."b"]=="on")?"c":"u"; 	
					
					if ($prcsapprvd1=="u" && $prcsapprvd2=="c"){
						$query.="`tbaleavea`.`approved`='u', `tbaleavea`.`notapproved`='c', ";
						$appleave=0;
					}else if($prcsapprvd1=="c" && $prcsapprvd2=="u"){
						$query.="`tbaleavea`.`approved`='c', `tbaleavea`.`notapproved`='u', ";
						$appleave=1;
					}else{
						$query.="`tbaleavea`.`approved`='u', `tbaleavea`.`notapproved`='u', ";
						$appleave=0;
					}
					
					$query.="`tbaleavea`.`updateid`='$now', `tbaleavea`.`username`='$keico_username'";
					
					if($_POST["status".$i]==1){
						$query.=", `tbaleavea`.`acc`='$keico_username', `tbaleavea`.`date_acc`='$now'";
					}
					
					$query.=" where `tbaleavea`.`empid`='".$_POST['empid'.$i]."' and ";
					$query.="`tbaleavea`.`datet`='".$_POST['datet'.$i]."'";
					
					sql_query($query);
					
					$query="select * from `tbtleavea`";
					$mysql=sql_query($query);
					while($r=sql_fetch_array($mysql)){
						$leaveid=$r['leaveid'];
						$arrleave[$leaveid]=$r['leavename'];
					}
					
					if($appleave == 1){
						for($j=0;$j<intval($during);$j++){
							$y=substr($_POST['datet'.$i], 0, 4);
							$m=substr($_POST['datet'.$i], 5, 2);
							$d=substr($_POST['datet'.$i], 8, 2);
							$dtleave=date("Y-m-d", mktime(0, 0, 0, $m, $d + $j, $y));
							$arrdate=$_SESSION["arrdate_".$keico_username];
							$fnd="";
							$fnd=@array_search($dtleave, $arrdate);				
							if(empty($fnd)){
								$arrcurrent=$_SESSION["currentholiday_".$keico_username];
								$fnd="";
								$fnd=@array_search(strtolower(date("D", mktime(0, 0, 0, $m, $d + $j, $y))).$r['shiftid'], $arrcurrent);
								if(empty($fnd)){								
									$leaves=explode(",", $_POST['leaveid'.$i]);
									$sqlquery="UPDATE `tbamonthlytsa` SET `leaveid`='".$leaves[0]."', `remark` = ";
									$sqlquery.="'".$leaves[1]."' WHERE `empid`='".$_POST['empid'.$i]."' and `datem` = '$dtleave'";
									decrementleave($_POST['leaveid'.$i],intval($_POST['interval'.$i]),$_POST['empid'.$i]);
									sql_query($sqlquery);											
								}
							}
						}
					}else{
						for($j=0;$j<intval($during);$j++){
							$y=substr($_POST['datet'.$i], 0, 4);
							$m=substr($_POST['datet'.$i], 5, 2);
							$d=substr($_POST['datet'.$i], 8, 2);
							$dtleave=date("Y-m-d", mktime(0, 0, 0, $m, $d + $j, $y));
							$arrdate=$_SESSION["arrdate_".$keico_username];
							$fnd="";
							$fnd=@array_search($dtleave, $arrdate);
							if(empty($fnd)){
								$leaves=explode(",", $_POST['leaveid'.$i]);
								$arrcurrent=$_SESSION["currentholiday_".$keico_username];
								$fnd="";
								$fnd=@array_search(strtolower(date("D", mktime(0, 0, 0, $m, $d + $j, $y))).$r['shiftid'], $arrcurrent);
								if(empty($fnd)){								
									$query="select * from `tbamonthlytsa` WHERE `empid`='".$_POST['empid'.$i]."' and `datem` = ";
									$query.="'$dtleave' and `leaveid`='".$leaves[0]."'";
									$mysql=sql_query($query);
									$r=sql_fetch_array($mysql);
									if($r){
										$query="select * from `tbaleavea` where `leaveid`='".$_POST['leaveid'.$i]."' and ";
										$query.="`empid`='".$_POST['empid'.$i]."' and `approved`='c' and `datet` = '".$_POST['datet'.$i]."'";
										$mysql=sql_query($query);
										$r=sql_fetch_array($mysql);
										if($r){
											decrementleave($_POST['leaveid'.$i],intval($_POST['interval'.$i])*(-1),$_POST['empid'.$i]);
										}
										
										$sqlquery="UPDATE `tbamonthlytsa` SET `leaveid`='', `remark` = ";
										$sqlquery.="'' WHERE `empid`='".$_POST['empid'.$i]."' and `datem` = '$dtleave'";
										sql_query($sqlquery);		
									}
								}
							}
						}
					}
					
					Log_User("Update", $hal, $_POST['empid'.$i]." | ".$_POST['datet'.$i]);
				}else{
					$msg="You don't have access to update data..";	
				}
			} // end if process=1
		} // end for i
	} // end if save=save
	
	function decrementleave($leaveid,$during,$empid){
		global $bolleave;	
	
		$leaveid=substr($leaveid,0,strlen($leaveid)-strlen(strstr($leaveid,",")));
		
		$strsql="select * from `tbtleavea` where `tbtleavea`.leaveid='$leaveid'";
		
		$Rquery=sql_query($strsql);
		while($data=sql_fetch_array($Rquery)){		
			if ($data['reduceleave']==1){
				$bolleave=1;
			}else{ $bolleave=0;}
		}//end while
		
		//baru edit deh leave credit di employee
		if ($bolleave==1){
			$strsql="select * from `tbempinfa` where `tbempinfa`.empid='$empid'";
			$Rquery=sql_query($strsql);
			while($data=sql_fetch_array($Rquery)){
				//lakukan edit ya
				$hasil=$data[leavecredits]-$during;
				$strsql="update `tbempinfa` set `tbempinfa`.leavecredits='$hasil'
				where `tbempinfa`.empid='$empid'";
				$hasil=sql_query($strsql);   
			}
		}
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Attendance - Wait, Approve, or Not Approve Leave Permit</title>
<?php echo $grabber; ?>
<script language="javascript">
function changeVal(){
  	document.getElementById("status"+nval).value="1";
}

function validProcess(nval,nid){
	if (nid=="a"){
		var myid1="cek"+nval+"a";
		var myid2="cek"+nval+"b";
		var myobj1=document.getElementById(myid1);
		var myobj2=document.getElementById(myid2);
		if (myobj1.checked==true){
			if (myobj2.checked==true){
				myobj2.checked=false;
			}
		}
	}else{
		var myid1="cek"+nval+"a";
		var myid2="cek"+nval+"b";
		var myobj1=document.getElementById(myid1);
		var myobj2=document.getElementById(myid2);
		if (myobj2.checked==true){
			if (myobj1.checked==true){
				myobj1.checked=false;
			}
		}
	}
	
	document.getElementById("status"+nval).value="1";
}

function tanyaSave(){
  	if(confirm("Do yo want to save data ?")){
  		return true;
    }else{
      	return false;
    }
}
</script>
</head>

<body>
<span class="organization">Attendance -&gt; Wait, Approve, or Not Approve Leave Permit</span></p>
<form action="" method="post" name="frmLeave">
<table width="628" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td width="102" height="25"><strong>Date From</strong></td>
    <td width="512">
      <select name="from_date" id="from_date">
        <?php
      for ($i=1;$i<=31;$i++)
      {
        if ($i==$from_date){$ya="selected";}else{$ya="";}
        $valday=(strlen($i)==1)?"0".$i:$i;
        print "<option value='$i' $ya> $valday</option>";
      }
    ?>
        </select>
      <select name="from_month" id="from_month">
        <?php
      for ($i=1;$i<=12;$i++){
        if ($from_month==$i){$ya="selected";}else{$ya="";}
        $monthname=date("F",mktime(0,0,0,$i+1,0,0));
        echo "<option value='$i' $ya> $monthname</option>";
      }
    ?>
        </select>
      <select name="from_years" id="from_years">
        <?php
      for ($i=1965;$i<=date("Y");$i++) {
        if ($i == $from_years) { $ya="selected";}else{$ya="";}
		print "<option value='$i'$ya> $i</option>";
      }
    ?>
        </select>
    </td>
  </tr>
  <tr>
    <td height="25"><strong>Date Until</strong></td>
    <td>
      <select name="to_date" id="to_date">
        <?php
      for ($i=1;$i<=31;$i++)
      {
        if ($i==$to_date){$ya="selected";}else{$ya="";}
        $valday=(strlen($i)==1)?"0".$i:$i;
        print "<option value='$i' $ya> $valday</option>";
      }
    ?>
        </select>
      <select name="to_month" id="to_month">
        <?php
      for ($i=1;$i<=12;$i++){
        if ($to_month==$i){$ya="selected";}else{$ya="";}
        $monthname=date("F",mktime(0,0,0,$i+1,0,0));
        echo "<option value='$i' $ya> $monthname</option>";
      }
    ?>
        </select>
      <select name="to_years" id="to_years">
        <?php
      for ($i=1965;$i<=date("Y");$i++) {
        if ($i == $to_years) { $ya="selected";}else{$ya="";}
		print "<option value='$i'$ya> $i</option>";
      }
    ?>
        </select>
    </td>
  </tr>
  <tr>
    <td height="25"><strong>Classification</strong></td>
    <td>
      <select name="codeprocess" id="codeprocess">
        <option> All</option>
        <?php
    	$process=array(1 => "Approved", "Not Approved", "Waiting");
		for ($i=1;$i<=count($process);$i++){
			if($process[$i]==$codeprocess){$ya="selected";}else{$ya="";}
	?>
        <option value='<?php echo $process[$i];?>' <?php echo $ya;?>> <?php echo $process[$i];?></option>
        <?php
		}
	?>
        </select>
    </td>
    </tr>
  <tr>
    <td height="35">&nbsp;</td>
    <td><input type="submit" name="button" id="button" value="process" /><?php if (!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?></td>
  </tr>
</table>
<BR />
<strong>Classification : <?php echo $codeprocess;?></strong>
<BR /><BR />
<?php	
	if (empty($codeprocess) || $codeprocess=="All"){
		$codeprocess="";
	}else if ($codeprocess=="Approved"){
		$codeprocess=" and `tbaleavea`.`approved`='c' and `tbaleavea`.`notapproved`<>'c'";
	}else if ($codeprocess=="Not Approved"){
		$codeprocess=" and `tbaleavea`.`approved`<>'c' and `tbaleavea`.`notapproved`='c'";
	}else if ($codeprocess=="Waiting"){
		$codeprocess=" and `tbaleavea`.`approved`<>'c' and `tbaleavea`.`notapproved`<>'c'";
	}
	
//cek apakah bisa approved atau ngga
$SQL="select * from `tbsecusernamea` inner join `tbseccompaccessa` on `tbsecusernamea`.`grpcompaccessa` ";
$SQL.="= `tbseccompaccessa`.`grpcompaccessa` where `tbsecusernamea`.`username` = '$keico_username'";

$company=array();
$n=0;
$query=$SQL." and `tbseccompaccessa`.`sectionstatus`='company'";
$mysql=sql_query($query);
while($r=sql_fetch_array($mysql)){
	$n++;
	$company[$n]=$r['sectionname'];
}
	
$division=array();
$n=0;
$query=$SQL." and `tbseccompaccessa`.`sectionstatus`='division'";
$mysql=sql_query($query);
while($r=sql_fetch_array($mysql)){
	$n++;
	$division[$n]=$r['sectionname'];
}
		
$dept=array();
$n=0;
$query=$SQL." and `tbseccompaccessa`.`sectionstatus`='dept'";
$mysql=sql_query($query);
while($r=sql_fetch_array($mysql)){
	$n++;
	$dept[$n]=$r['sectionname'];
}
	
$title=array();
$n=0;
$query=$SQL." and `tbseccompaccessa`.`sectionstatus`='title'";
$mysql=sql_query($query);
while($r=sql_fetch_array($mysql)){
	$n++;
	$title[$n]=$r['sectionname'];
}
	
	/*for ($i=1;$i<=count($company);$i++){
	  for ($j=1;$j<=count($division);$j++){
	    for ($k=1;$k<=count($dept);$k++){
	      for ($l=1;$l<=count($title);$l++){
	        $query2="select count(`tbaleavea`.*) as ttl from `tbaleavea` inner join `tbempinfa` on ";
            $query2.="`tbaleavea`.`empid`=`tbempinfa`.`empid` where `tbaleavea`.`datet`>'";
            $query2.=date("Y-m-d")."' and `tbaleavea`.`approved`<>'u' and `tbaleavea`.`notapproved`='u'";
            $query2.=" and `tbempinfa`.`companyid`='".$company[$i]."' and `tbempinfa`.`divisionid`='";
            $query2.=$division[$i]."' and `tbempinfa`.`deptid`='".$dept[$i]."' and `tbempinfa`.`titleid`=";
            $query2.="'".$title[$i]."'";
            $mysql2=sql_query($query2);
            $r=sql_fetch_array($mysql2);
            $ttlwait=$ttlwait + intval($r['ttl']);
          } // end for l
        } // end for k
      } // end for j
	} // end for i*/
?>
<table width="800" border="1" cellspacing="2" cellpadding="2">
  <tr bgcolor="#F3F3F3">
    <td width="96" height="25" align="center"><strong>Approved</strong></td>
    <td width="96" align="center"><strong>Not Approved</strong></td>
    <td width="120" align="center"><strong>Emp. ID</strong></td>
    <td width="191" align="center"><strong>Name</strong></td>
    <td width="76" align="center"><strong>Code Leave</strong></td>
    <td width="110" align="center"><strong>Date Permit</strong></td>
    <td width="51" align="center"><strong>During</strong></td>
  </tr>
  <?php
  	$query="select * from `tbaleavea` where `tbaleavea`.datet between '$datefr' and '$datetl'".$codeprocess;
  	$query.=" order by `tbaleavea`.empid, `tbaleavea`.leaveid, `tbaleavea`.datet asc";
	$mysql=sql_query($query);
	$ncount=0;
	while($r=sql_fetch_array($mysql)){	
		$ncount++;
		
		$sqlquery="SELECT * FROM `tbempinfa` WHERE empid='".$r['empid']."'";    
		$Rquery=sql_query($sqlquery);
		$row=sql_fetch_array($Rquery);
		if ($r2){
			
			$mycomp=explode(",",$r2['companyid']);
			$divisionsid=explode(",",$r2['divisionid']);
			$deptsid=explode(",",$r2['deptid']);
			$titlesid=explode(",",$r2['titleid']);
			$companyid=$companysid[1];
			$divisionid=$divisionsid[1];
			$deptid=$deptsid[1];
			$titleid=$titlesid[1];
		}
		  
		if ($row){
			$name=$row['firstname'];
			if (!empty($row['midname'])){$name.=" ".$row['midname'];}
			if (!empty($row['lastname'])){$name.=" ".$row['lastname'];}
			$mycomp=explode (",",$row['companyid']);
			$mydiv=explode (",",$row['divisionid']);
			$mydept=explode (",",$row['deptid']);
			$mytitle=explode (",",$row['titleid']);
			$mypos=explode (",",$row['positionid']);
			$companyid=$mycomp[1];
			$divisionid=$mydiv[1];
			$deptid=$mydept[1];
			$titleid=$mytitle[1];
			$positionid=$mypos[1];
		}else{
			$name="";
			$companyid="empty";
			$divisionid="empty";
			$deptid="empty";
			$titleid="empty";
			$positionid="empty";
		}
		  
		$fndcompany=intval(array_search($mycomp[1],$company));
		if($fndcompany==0 || empty($fndcompany)){
			$disabled="";
		}else{
			if(strtolower($mypos[1])=="director"){
				$disabled="";
			}else{
				$fnddivision=array_search($mydiv[1],$division);
				if($fnddivision==0 || empty($fnddivision)){
					$disabled="disabled='disabled'";
				}else{
					if(strtolower($mypos[1])=="head division"){
						$disabled="";
					}else{
						$fnddept=array_search($mydept[1],$dept);
						if($fnddept==0 || empty($fnddept)){
							$disabled="disabled='disabled'";
						}else{
							if(strtolower($mypos[1])=="head department"){
								$disabled="";
							}else{
								$fndtitle=array_search($mytitle[1],$title);
								if($fndtitle==0 || empty($fndtitle)){
									$disabled="disabled='disabled'";
								}else{
									$disabled="";
								} // Find Title
							} // End MyPos = Head Department
						} // Find Department
					} // End MyPos = Head Division
				} // Find Division
			} // End MyPos = Director
		} // Find Company
		
		//if ($r['datet']<date("Y-m-d")){$disabled="disabled='disabled'";}
		if(empty($disabled)){$val=1;}else{$val=0;}
		$myobject="readonly='readonly' style='background:#FFF'";
		$checked1=($r['approved']=="c")?"checked":"";
		$checked2=($r['notapproved']=="c")?"checked":"";
		$stval=0;
		if (strtolower($keico_username)=="admin"){$val=1;$disabled="";}
  ?>
  <tr>
    <td align="center">
    <input type="checkbox" name="cek<?php echo $ncount;?>a" id="cek<?php echo $ncount;?>a" <?php echo $disabled." ".$checked1;?> onClick="validProcess('<?php echo $ncount;?>','a')"  />
    </td>
    <td align="center">
    <input type="checkbox" name="cek<?php echo $ncount;?>b" id="cek<?php echo $ncount;?>b" <?php echo $disabled." ".$checked2;?> onClick="validProcess('<?php echo $ncount;?>','b')" />
    </td>
    <td>
    <input type="text" name="empid<?php echo $ncount;?>" value="<?php echo $r['empid'];?>" size="16" <?php echo $myobject;?> />
    <input type="hidden" name="process<?php echo $ncount;?>" value="<?php echo $val;?>" />
    <input type="hidden" name="status<?php echo $ncount;?>" id="status<?php echo $ncount;?>" value="<?php echo $stval;?>" />
    </td>
    <td>
    <input type="text" name="name<?php echo $ncount;?>" value="<?php echo $name;?>" size="27" <?php echo $myobject;?> />
    </td>
    <td>
    <input type="text" name="leaveid<?php echo $ncount;?>" value="<?php echo $r['leaveid'];?>" size="8" <?php echo $myobject;?> />
    </td>
    <td>
    <input type="text" name="datet<?php echo $ncount;?>" value="<?php echo $r['datet'];?>" size="14" <?php echo $myobject;?> />
    </td>
    <td align="center">
    <input type="text" name="interval<?php echo $ncount;?>" value="<?php echo $r['during'];?>" size="3" onKeyDown="changeVal()" onKeyUp="changeVal()" />
    </td>
  </tr>
  <?php
	}
  ?>
</table>
<br />
<?php 
	if ($ncount>0){
?>
<input name="save" type="submit" value="  save  " onClick="return tanyaSave();" />
<?php
	}
?>
<input name="back" type="button" value="go to leave permit" onClick="frmLeave.action='<?php echo $uri; ?>?menu=tbaleavepermita.php';frmLeave.submit();" />
<input type="hidden" name="countrecord" value="<?php echo $ncount;?>" />
</form>
</body>
</html>