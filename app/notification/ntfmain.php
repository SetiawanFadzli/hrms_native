<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$keico_empid=getMyCookies("keico_empid");	
	$getdata=$_GET['data'];
	$comp_select=getMyCookies("companyselect_".getMyCookies('keico_username'));//load company
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	$companyid="";
	
	if (strtolower(getMyCookies("keico_username"))=="admin"){
		$companyid=Cek_Access_ListComp("`tbempinfa`.`companyid`",getMyCookies('keico_username'));
		
		if (!empty($comp_select)){
			$comp= explode(",",$comp_select);
			$x=0;
			$companyA=$comp[$x];
		}
	}elseif(strtolower(getMyCookies("keico_username")) != "admin"){
		$qry="SELECT * FROM `tbempinfa` where `empid`='".getMyCookies("keico_empid")."'";
		$x=sql_query($qry);
		$fetch=sql_fetch_array($x);
		  if ($fetch){
			  $comp_select=$fetch['companyid'];					  
			  if (!empty($comp_select)){
					$comp= explode(",",$comp_select);
					$x=0;
					$companyA=$comp[$x];
			 }
		  }
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Notification</title>
<?php echo $grabber;?>
<link href="style/style.css" media="screen" type="text/css" rel="stylesheet" />
<style type="text/css">
	td{
		font-size:12px; 
		font-family:Arial, Arial, "Trebuchet MS";
		font-weight:bold;
	}
	a{
		text-decoration:none;
	}
</style>
</head>

<script type="text/javascript">
	var stile = "top=150, left=250, width=1000, height=" + screen.height + " status=no, menubar=no, toolbar=no scrollbar=no";	
	
    function Popup(apri) {
		window.open(apri, "", stile);
    }
	function clickit(link) {
		window.open(link,'leftFrame');
	}
	
</script>
<body>
<?php
	$comp_select_e=explode(",",$comp_select);
	$comp_select_name=$comp_select_e[1];
?>
<p style="height:25px; line-height:25px; color:#FFF; background:#116B8D; border: 1px solid #CCC; padding: 0 5px; font-weight: bold;"><strong>List <?php echo $getdata."  >>  ".$comp_select_name;?></strong></p><br />
	<table width="625" height="100" border="0">
	<?php
		switch (strtolower($getdata)){	
			case "visimisi":
				$strsql="SELECT * from `tbtvisimisia` where `companyid`='$comp_select'";				
				$db=sql_query($strsql);
				while ($data=sql_fetch_array($db)){
					echo "
						<tr>
						<td>";?>
						<img src="function_file/function_setimage.php?action=company&amp;id=<?php echo substr($data["companyid"],0,strpos($data["companyid"],","));?>" width="80" height="90" title="COMPANY LOGO" />
						<?php
						echo "					
							<span style='font-weight: bold;color: #900;'>$data[companyid]</span><br />
							<td align=\"justify\"><u>Vision</u> : $data[visi] (posted by : $data[username])<br /></td>						
							<td align=\"justify\"><u>Mision</u> : $data[misi] (posted by : $data[username])<br /><br /></td>
						</td>
						</tr>";
				}
				//echo $test;
				break;
			
			case "policy":
				$strsql="SELECT * from `tbtcomppolicya` order by policyno ASC";				
				$db=sql_query($strsql);
				
				
				while ($data=sql_fetch_array($db)){
					echo "
						<tr>
							<td align=\"justify\"><u>$data[policyname]</u> --> $data[content] <font:larger>(posted by: $data[username], $data[updated])</font><br /><br /></td>
						</tr>";
				}
			
				break;
			
			case "request":	
				if (strtolower(getMyCookies("keico_username")) != "everyone"){
					$company=Cek_Access_ListComp("`tbempinfa`.`companyid`", getMyCookies("keico_username"));
					$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`", getMyCookies("keico_username"));
					$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`", getMyCookies("keico_username"));
					$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`", getMyCookies("keico_username"));
					$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");					
				}

				if (!empty($comp_select)) $companyid=" (`tbempinfa`.`companyid`='$comp_select')";
				
				//1. baca yang leave==================================================================================================
				$sql="SELECT * from `tbempinfa` inner join `tbaleavea` on `tbempinfa`.`empid`=`tbaleavea`.`empid` where 
					(((`tbaleavea`.`approved`='' OR `tbaleavea`.`approved` is null) AND
					(`tbaleavea`.`approved2`='' OR `tbaleavea`.`approved2` is null)) OR 
					(`tbaleavea`.`approved`='c' AND (`tbaleavea`.`approved2`='' OR `tbaleavea`.`approved2` is null)) OR 
					((`tbaleavea`.`approved`='' OR `tbaleavea`.`approved` is null) AND `tbaleavea`.`approved2`='c'))";
				if ($companyid != "") $sql.=" AND ($companyid)";
				if (strtolower(getMyCookies("keico_username")) == 'everyone') $sql.=" AND (`tbempinfa`.`supervisor`='".getMyCookies("keico_empid")."') ";
				
				if(strtolower(getMyCookies("keico_username")) == 'admin'){
					$sql.=" AND (((`tbaleavea`.`acc`<>'admin') and (`tbaleavea`.`acc`<>'Administrator')) OR (`tbaleavea`.`acc` IS NULL)) ";
				}
				
				if (!empty($division)) $sql.=" AND (".$division.")";
				if (!empty($dept)) $sql.=" AND (".$dept.")";
				if (!empty($title)) $sql.=" AND (".$title.") ";
				// echo $sql;
				$mys=sql_query($sql);
				$request=sql_num_rows($mys);
				
				if ($request<>0){
					echo "
						<tr>
							<td align=\"justify\"><img src='images/ijin.gif' align='absmiddle'> &nbsp; &nbsp;
								<a target='mainFrame' onClick=\"clickit('mainLeftTas.php')\" class='iframe' href=\"attendance.php?menu=tbalistleavepermita.php&ntf=Pending\" title=\"\">$request Leave Request</a>
								<br /><br />
							</td>
						</tr>";
				}				
				//====================================================================================================================
				
				if (strtolower(getMyCookies("keico_username")) == 'admin'){
					//2. baca manual input====================================================================================================================	
					$sql="SELECT * from `tbempinfa` inner join `tbarawdata` on `tbempinfa`.`empid`=`tbarawdata`.`empid`  where 
						`tbarawdata`.`nodeid`='0000000' AND  (`tbarawdata`.`approved`='' OR `tbarawdata`.`approved` is null)";
					
					if ($companyid != "") $sql.=" AND ($companyid)";			
					if (!empty($division)) $sql.=" AND (".$division.")";
					if (!empty($dept)) $sql.=" AND (".$dept.")";
					if (!empty($title)) $sql.=" AND (".$title.")";
					
					$mys=sql_query($sql);
					$request=sql_num_rows($mys);
					
					if ($request<>0){
						echo "
							<tr>
								<td align=\"justify\"><img src='images/manual.gif' align='absmiddle'> &nbsp; &nbsp; 
									<a target='mainFrame' onClick=\"clickit('mainLeftTas.php')\" class='iframe' href=\"attendance.php?menu=tbalistmanualinputsa.php&ntf=Pending&request=active\" title=\"\">$request Manual Input Request</a>						
									<br /><br />
								</td>
							</tr>";
					}
					//====================================================================================================================
				}
				
				//3. baca overtime====================================================================================================	
				$sql="SELECT * from `tbempinfa` inner join `tbaovertimea` on `tbempinfa`.`empid`=`tbaovertimea`.`empid` where 
					(((`tbaovertimea`.`approved`='' OR `tbaovertimea`.`approved` is null) AND
					(`tbaovertimea`.`approved2`='' OR `tbaovertimea`.`approved2` is null)) OR 
					(`tbaovertimea`.`approved`='c' AND (`tbaovertimea`.`approved2`='' OR `tbaovertimea`.`approved2` is null)) OR 
					((`tbaovertimea`.`approved`='' OR `tbaovertimea`.`approved` is null) AND `tbaovertimea`.`approved2`='c'))";
					 
				if ($companyid != "") $sql.=" AND ($companyid)";
				if (strtolower(getMyCookies("keico_username")) == 'everyone') $sql.=" AND (`tbempinfa`.`supervisor`='".getMyCookies("keico_empid")."') ";
				if (!empty($division)) $sql.=" AND (".$division.")";
				if (!empty($dept)) $sql.=" AND (".$dept.")";
				if (!empty($title)) $sql.=" AND (".$title.") ";
				
				$mys=sql_query($sql);
				$request=sql_num_rows($mys);
				
				if ($request<>0){
					echo "
						<tr>
							<td align=\"justify\"><img src='images/ot.gif' align='absmiddle'> &nbsp; &nbsp;
								<a target='mainFrame' onClick=\"clickit('mainLeftTas.php')\" class='iframe' href=\"attendance.php?menu=tbalistovertimea.php&ntf=Pending\" title=\"\">$request Overtime Request</a>	
								<br /><br />
							</td>
						</tr>";
				}
				
				
				
				
				
				
				
				$sql="SELECT * from `tbempinfa` inner join `tbawforequesta` on `tbempinfa`.`empid`=`tbawforequesta`.`empid` where 
				(((`tbawforequesta`.`approved`='' OR `tbawforequesta`.`approved` is null) AND
				(`tbawforequesta`.`approved2`='' OR `tbawforequesta`.`approved2` is null)) OR 
				(`tbawforequesta`.`approved`='c' AND (`tbawforequesta`.`approved2`='' OR `tbawforequesta`.`approved2` is null)) OR 
				((`tbawforequesta`.`approved`='' OR `tbawforequesta`.`approved` is null) AND `tbawforequesta`.`approved2`='c'))";
					 
				if ($companyid != "") $sql.=" AND ($companyid)";
				if (strtolower(getMyCookies("keico_username")) == 'everyone') $sql.=" AND (`tbempinfa`.`supervisor`='".getMyCookies("keico_empid")."') ";
				if (!empty($division)) $sql.=" AND (".$division.")";
				if (!empty($dept)) $sql.=" AND (".$dept.")";
				if (!empty($title)) $sql.=" AND (".$title.") ";
				
				$mys=sql_query($sql);
				$request=sql_num_rows($mys);
				
				if ($request<>0){
					echo "
						<tr>
							<td align=\"justify\"><img src='images/ot.gif' align='absmiddle'> &nbsp; &nbsp;
								<a target='mainFrame' onClick=\"clickit('mainLeftTas.php')\" class='iframe' href=\"attendance.php?menu=tbalistwforequesta.php&ntf=Pending\" title=\"\">$request WFH Request</a>	
								<br /><br />
							</td>
						</tr>";
				}
				
				
				
				//4. baca outpermit==================================================================================================	
				$sql="SELECT * from `tbempinfa` inner join `tbaoutpermita` on `tbempinfa`.`empid`=`tbaoutpermita`.`empid` where 
					(((`tbaoutpermita`.`approved`='' OR `tbaoutpermita`.`approved` is null) AND
					(`tbaoutpermita`.`approved2`='' OR `tbaoutpermita`.`approved2` is null)) OR 
					(`tbaoutpermita`.`approved`='c' AND (`tbaoutpermita`.`approved2`='' OR `tbaoutpermita`.`approved2` is null)) OR 
					((`tbaoutpermita`.`approved`='' OR `tbaoutpermita`.`approved` is null) AND `tbaoutpermita`.`approved2`='c'))";
						
				if ($companyid != "") $sql.=" AND ($companyid)";
				if (strtolower(getMyCookies("keico_username")) == 'everyone') $sql.=" AND (`tbempinfa`.`supervisor`='".getMyCookies("keico_empid")."') ";
				if (!empty($division)) $sql.=" AND (".$division.")";
				if (!empty($dept)) $sql.=" AND (".$dept.")";
				if (!empty($title)) $sql.=" AND (".$title.") ";
				
				$mys=sql_query($sql);
				$request=sql_num_rows($mys);
				
				if ($request<>0){
					echo "
						<tr>
							<td align=\"justify\"><img src='images/outpermit.gif' align='absmiddle'> &nbsp; &nbsp;
								<a target='mainFrame' onClick=\"clickit('mainLeftTas.php')\" class='iframe' href=\"attendance.php?menu=tbalistearlyouta.php&ntf=Pending\" title=\"\">$request Early Out Permit Request</a>
								<!--<a href=javascript:Popup('attendance.php?menu=tbalistearlyouta.php&ntf=Pending')>$request Early Out Permit Request</a>--><br /><br /></td>
						</tr>";
				}
				//====================================================================================================================	
				
				//5. baca latepermit ====================================================================================================================
				$sql="SELECT * from `tbempinfa` inner join `tbalatepermita` on `tbempinfa`.`empid`=`tbalatepermita`.`empid` where 
					(((`tbalatepermita`.`approved`='' OR `tbalatepermita`.`approved` is null) AND
					(`tbalatepermita`.`approved2`='' OR `tbalatepermita`.`approved2` is null)) OR 
					(`tbalatepermita`.`approved`='c' AND (`tbalatepermita`.`approved2`='' OR `tbalatepermita`.`approved2` is null)) OR 
					((`tbalatepermita`.`approved`='' OR `tbalatepermita`.`approved` is null) AND `tbalatepermita`.`approved2`='c'))";
						
				if ($companyid != "") $sql.=" AND ($companyid)";
				if (strtolower(getMyCookies("keico_username")) == 'everyone') $sql.=" AND (`tbempinfa`.`supervisor`='".getMyCookies("keico_empid")."') ";
				if (!empty($division)) $sql.=" AND (".$division.")";
				if (!empty($dept)) $sql.=" AND (".$dept.")";
				if (!empty($title)) $sql.=" AND (".$title.") ";
				
				$mys=sql_query($sql);
				$request=sql_num_rows($mys);
				
				if ($request<>0){
					echo "
						<tr>
							<td align=\"justify\"><img src='images/late.gif' align='absmiddle'> &nbsp; &nbsp; 
								<a target='mainFrame' onClick=\"clickit('mainLeftTas.php')\" class='iframe' href=\"attendance.php?menu=tbalistlatepermita.php&ntf=Pending\" title=\"\">$request Late Permit Request</a>
								<br /><br />
							</td>
						</tr>";
				}
				//====================================================================================================================	
				
				//6. baca transfer mutasi,promosi====================================================================================================================	
				$sql="select * from `tbempinfa` inner join `tbemptransfera` on `tbempinfa`.`empid`= `tbemptransfera`.`empid` where 
					`tbemptransfera`.`approved` = '' OR `tbemptransfera`.`approved` is NULL";
						
				if ($companyid != "") $sql.=" AND ($companyid)";
				if (strtolower(getMyCookies("keico_username")) == 'everyone') $sql.=" AND (`tbempinfa`.`supervisor`='".getMyCookies("keico_empid")."') ";
				if (!empty($division)) $sql.=" AND (".$division.")";
				if (!empty($dept)) $sql.=" AND (".$dept.")";
				if (!empty($title)) $sql.=" AND (".$title.") ";
				
				$mys=sql_query($sql);
				$request=sql_num_rows($mys);
				
				if ($request!=0){
					echo "
						<tr>
							<td align=\"justify\"><img src='images/notes.gif' align='absmiddle'> &nbsp; &nbsp;
								<a target='mainFrame' onClick=\"clickit('mainLeftEmp.php')\"  class='iframe' href=\"Employee.php?menu=tbemplisttransfera.php?ntf=Pending&ktg=All\" title=\"\">$request Transfer Request</a>
								<br /><br />
							</td>
						</tr>";
				}
				//================================================================================================================================================================================	
				
				if (strtolower(getMyCookies("keico_username")) == 'admin'){
					//7. baca award================================================================================================================================================================================	
					$sql="select * from `tbempaward` inner join `tbempinfa` on `tbempinfa`.`empid`=`tbempaward`.`empid` where 
						`tbempaward`.`approved` = '' OR `tbempaward`.`approved` is NULL";
							
					if ($companyid != "") $sql.=" AND ($companyid)";			
					if (!empty($division)) $sql.=" AND (".$division.")";
					if (!empty($dept)) $sql.=" AND (".$dept.")";
					if (!empty($title)) $sql.=" AND (".$title.")";
					
					$mys=sql_query($sql);
					$request=sql_num_rows($mys);
					
					if ($request!=0){
						echo "
							<tr>
								<td align=\"justify\"><img src='images/award.png' align='absmiddle' height='27'> &nbsp; &nbsp;
									<a target='mainFrame' onClick=\"clickit('mainLeftEmp.php')\" class='iframe' href=\"employee.php?menu=tbempaward.php&ntf=pending\" title=\"\">$request Award Employee</a>	
									<br /><br />
								</td>
							</tr>";
					}
					//================================================================================================================================================================================	
					
					//8. baca memorandum================================================================================================================================================================================	
					$sql="select * from `tbempmemorandum` inner join `tbempinfa` on `tbempinfa`.`empid`=`tbempmemorandum`.`empid` where 
						`tbempmemorandum`.`approved` = '' OR `tbempmemorandum`.`approved` is NULL";
					
					if ($companyid != "") $sql.=" AND ($companyid)";			
					if (!empty($division)) $sql.=" AND (".$division.")";
					if (!empty($dept)) $sql.=" AND (".$dept.")";
					if (!empty($title)) $sql.=" AND (".$title.")";				
					
					$mys=sql_query($sql);
					$request=sql_num_rows($mys);
					
					if ($request!=0){
						echo "
							<tr>
								<td align=\"justify\"><img src='images/letter.png' align='absmiddle' height='27'> &nbsp; &nbsp; 
									<a target='mainFrame' onClick=\"clickit('mainLeftEmp.php')\" class='iframe' href=\"employee.php?menu=tbempmemorandum.php&ntf=pending\" title=\"\">$request Memorandum Employee</a>
									<br /><br />
								</td>
							</tr>";
					}
					//================================================================================================================================================================================
				}
				
				//9. baca training=======================================================================================================
				$sql="select * from `tbempinfa` inner join `tbtrarequesta` on `tbempinfa`.`empid`=`tbtrarequesta`.`empid` where 
					(((`tbtrarequesta`.`approved`='' OR `tbtrarequesta`.`approved` is null) AND
					(`tbtrarequesta`.`approved2`='' OR `tbtrarequesta`.`approved2` is null)) OR 
					(`tbtrarequesta`.`approved`='c' AND (`tbtrarequesta`.`approved2`='' OR `tbtrarequesta`.`approved2` is null)) OR 
					((`tbtrarequesta`.`approved`='' OR `tbtrarequesta`.`approved` is null) AND `tbtrarequesta`.`approved2`='c'))";
						
				if ($companyid != "") $sql.=" AND ($companyid)";
				if (strtolower(getMyCookies("keico_username")) == 'everyone') $sql.=" AND (`tbempinfa`.`supervisor`='".getMyCookies("keico_empid")."') ";
				if (!empty($division)) $sql.=" AND (".$division.")";
				if (!empty($dept)) $sql.=" AND (".$dept.")";
				if (!empty($title)) $sql.=" AND (".$title.") ";
				
				$mys=sql_query($sql);
				$request=sql_num_rows($mys);
				if ($request!=0){
					echo "
						<tr>
							<td align=\"justify\"><img src='images/letter.png' align='absmiddle' height='27'> &nbsp; &nbsp; 
								<a target='mainFrame' onClick=\"clickit('mainLeftTraining.php')\" class='iframe' href=\"training.php?menu=tbtralistrequesta.php&ntf=pending\" title=\"\">$request Training Employee</a>
								<br /><br />
							</td>
						</tr>";
				}
				//========================================================================================================================
				
				//10. baca recruitment=======================================================================================================
				$sql="select * from `tbempinfa` inner join `tbrctrequesta` on `tbempinfa`.`empid`=`tbrctrequesta`.`empid` where 
					`tbrctrequesta`.`flags` = '' OR `tbrctrequesta`.`flags` is NULL";
						
				if ($companyid != "") $sql.=" AND ($companyid)";
				if (strtolower(getMyCookies("keico_username")) == 'everyone') $sql.=" AND (`tbempinfa`.`supervisor`='".getMyCookies("keico_empid")."') ";
				if (!empty($division)) $sql.=" AND (".$division.")";
				if (!empty($dept)) $sql.=" AND (".$dept.")";
				if (!empty($title)) $sql.=" AND (".$title.") ";
				
				$mys=sql_query($sql);
				$request=sql_num_rows($mys);
				if ($request!=0){
					echo "
						<tr>
							<td align=\"justify\"><img src='images/letter.png' align='absmiddle' height='27'> &nbsp; &nbsp; 
								<a target='mainFrame' onClick=\"clickit('mainLeftRecruit.php')\" class='iframe' href=\"recruitment.php?menu=tbrctlistrequesta.php&ntf=pending\" title=\"\">$request Recruitment Employee</a>
								<br /><br />
							</td>
						</tr>";
				}
				//========================================================================================================================
				
				//11 BACA Reentry
				$sql="SELECT * from `tbareentrypera` inner join `tbempinfa` on `tbempinfa`.`empid`=`tbareentrypera`.`empid` where 
					(((`tbareentrypera`.`approved`='' OR `tbareentrypera`.`approved` is null) AND
					(`tbareentrypera`.`approved2`='' OR `tbareentrypera`.`approved2` is null)) OR 
					(`tbareentrypera`.`approved`='c' AND (`tbareentrypera`.`approved2`='' OR `tbareentrypera`.`approved2` is null)) OR 
					((`tbareentrypera`.`approved`='' OR `tbareentrypera`.`approved` is null) AND `tbareentrypera`.`approved2`='c'))";
						
				if ($companyid != "") $sql.=" AND ($companyid)";
				if (strtolower(getMyCookies("keico_username")) == 'everyone') $sql.=" AND (`tbempinfa`.`supervisor`='".getMyCookies("keico_empid")."') ";
				if (!empty($division)) $sql.=" AND (".$division.")";
				if (!empty($dept)) $sql.=" AND (".$dept.")";
				if (!empty($title)) $sql.=" AND (".$title.") ";
				
				$mys=sql_query($sql);
				$request=sql_num_rows($mys);
				
				if ($request<>0){
					echo "
						<tr>
							<td align=\"justify\"><img src='images/late.gif' align='absmiddle'> &nbsp; &nbsp; 
								<a target='mainFrame' onClick=\"clickit('mainLeftTas.php')\" class='iframe' href=\"attendance.php?menu=tbalistreentrypermita.php&ntf=Pending\" title=\"\">$request Re Entry Permit Request</a>
								<br /><br />
							</td>
						</tr>";
				}
				//====================================================================================================================	
				
				//12 BACA Other Leave
				$sql="SELECT * from `tbaotherleavea` inner join `tbempinfa` on `tbempinfa`.`empid`=`tbaotherleavea`.`empid` where 
					(((`tbaotherleavea`.`approved`='' OR `tbaotherleavea`.`approved` is null) AND
					(`tbaotherleavea`.`approved2`='' OR `tbaotherleavea`.`approved2` is null)) OR 
					(`tbaotherleavea`.`approved`='c' AND (`tbaotherleavea`.`approved2`='' OR `tbaotherleavea`.`approved2` is null)) OR 
					((`tbaotherleavea`.`approved`='' OR `tbaotherleavea`.`approved` is null) AND `tbaotherleavea`.`approved2`='c'))";
						
				if ($companyid != "") $sql.=" AND ($companyid)";
				if (strtolower(getMyCookies("keico_username")) == 'everyone') $sql.=" AND (`tbempinfa`.`supervisor`='".getMyCookies("keico_empid")."') ";
				if (!empty($division)) $sql.=" AND (".$division.")";
				if (!empty($dept)) $sql.=" AND (".$dept.")";
				if (!empty($title)) $sql.=" AND (".$title.") ";
				
				$mys=sql_query($sql);
				$request=sql_num_rows($mys);
				
				if ($request<>0){
					echo "
						<tr>
							<td align=\"justify\"><img src='images/late.gif' align='absmiddle'> &nbsp; &nbsp; 
								<a target='mainFrame' onClick=\"clickit('mainLeftTas.php')\" class='iframe' href=\"attendance.php?menu=tbalistotherleavea.php&ntf=Pending\" title=\"\">$request Other Leave Request</a>
								<br /><br />
							</td>
						</tr>";
				}
				//====================================================================================================================	
				
			break;
		}
		
		
	?>
	</table><br><br><br>
    <input type="hidden" name="btnclose" id="btnclose" class="button_delete" onClick="window.close();" value="Close" />
</body>
</html>