<?php	
	require "function_file/function_CekAccess.php";
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	
	function printListEmp($form, $a="",$c=1){
		global $findid;
		global $keico_username;
		global $order;
		global $sort;
		global $companyids;
		global $BROWS;
		
		
		$keico_username=getMyCookies("keico_username");
		if($a<>''){
			$idList="srcEMP2";
			$setaction="findemp2";
			$secondaction=1;		
		}else{
			$idList="srcEMP";
			$setaction="findemp";
			$secondaction=0;
		}
		
		if($_POST['tfind']) $findid = $_POST['tfind']; else $findid = $_POST['tfind2'];
		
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
	
		$myurls=explode("/", $_SERVER["PHP_SELF"]);
		$uris=explode("?", $myurls[count($myurls) - 1]);
		$uri=$uris[0];
		
		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`", $keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
		
		$FROM="`tbempinfa`";	
		
		$SQLNAME="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
		
		if (($viewallemployee == "c" && $viewnotcomplete == "c") || (strtolower($keico_username) == "admin")){
			$WHERE="(`tbempinfa`.`empid` LIKE '%$findid%' OR ".$SQLNAME." LIKE '%$findid%' OR ";
			$WHERE.="`tbempinfa`.`divisionid` LIKE '%$findid%' OR `tbempinfa`.`deptid` LIKE '%$findid%' OR ";
			$WHERE.="`tbempinfa`.`titleid` LIKE '%$findid%' OR `tbempinfa`.`positionid` LIKE '%$findid%') and (".$company.")";
		} else if($BROWS == 1 && strtolower($keico_username) == 'everyone'){
			
			$ACCESS=0;
			$userid=getMyCookies("keico_empid");
			$query="SELECT `empid` FROM `tbempinfa` WHERE `positionid`='SS,Senior Staff' AND `deptid`='SP,Staf Personalia' AND 
				`divisionid`='DPU,Divisi Personalia dan Umum'";
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
				if(strtolower($r["empid"]) == strtolower($userid)){
					$ACCESS=1;
					
					break;	
				}
			}	
			
			$WHERE="(`tbempinfa`.`empid` LIKE '%$findid%' OR ".$SQLNAME." LIKE '%$findid%' OR 
					`tbempinfa`.`divisionid` LIKE '%$findid%' OR `tbempinfa`.`deptid` LIKE '%$findid%' OR 
					`tbempinfa`.`titleid` LIKE '%$findid%' OR `tbempinfa`.`positionid` LIKE '%$findid%') AND 
					(`tbempinfa`.`companyid` LIKE '%$companyids%')";
			
			if($ACCESS != 1){
				$userid=getMyCookies("keico_empid");
				
				$WHERE.=" AND `tbempinfa`.`supervisor`='$userid'";
			}
		} else if (($viewnotcomplete=="c") && ($viewallemployee!="c")){
			$WHERE="(`tbempinfa`.`companyid`='' OR `tbempinfa`.`divisionid`='' OR `tbempinfa`.`deptid='' ";
			$WHERE.="OR `tbempinfa`.`positionid`<>'' OR `tbempinfa`.`titleid`='' OR ((".$company.") AND (";
			$WHERE.=$division.") AND (".$dept.") AND (".$title."))) AND (";
			$WHERE.="`tbempinfa`.`empid` LIKE '%$findid%' OR ".$SQLNAME." LIKE '%$findid%' OR ";
			$WHERE.="`tbempinfa`.`divisionid` LIKE '%$findid%' OR `tbempinfa`.`deptid` LIKE '%$findid%' OR ";
			$WHERE.="`tbempinfa`.`titleid` LIKE '%$findid%' OR `tbempinfa`.`positionid` LIKE '%$findid%')";
		}else{
			
			$WHERE="((".$company.") AND (".$division.") AND (".$dept.") AND (".$title.")) ";
			$WHERE.="AND (`tbempinfa`.`empid` LIKE '%$findid%' OR ".$SQLNAME." LIKE '%$findid%' OR ";
			$WHERE.="`tbempinfa`.`divisionid` LIKE '%$findid%' OR `tbempinfa`.`deptid` LIKE '%$findid%' OR ";
			$WHERE.="`tbempinfa`.`titleid` LIKE '%$findid%' OR `tbempinfa`.`positionid` LIKE '%$findid%')";
		}		
		
		$WHERE.=" AND (`tbempinfa`.`empstsid` <> '3,Not Active') ";
	
		if(empty($order)):
			$order="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
			$sort="ASC";
		endif;

		$query="select `empid`, ".$SQLNAME." As `fullname`, `companyid`, `divisionid`, `deptid`, `titleid` from ".$FROM." where ".$WHERE;
		
		// echo $query;
		$listview=new listview();
		$listview->query($query);
		$listview->formname($form);
		$listview->setactions($setaction,$secondaction);
		$listview->keylist(array("empid" => "empid","empid2" => "empid"));
		$listview->modelist(1,$c); // 0 show button action, 1 show view only
		$listview->sortlist($order . " " . $sort);
		$listview->captionlist("employee id, fullname, company, division, department, title");
		// echo "Idlist =>".$idList."<br/>";
		echo "<div id='{$idList}' style=\"display: none; top: 50px; position: absolute;\">";
		echo "<div style=\"text-align: right;\"><img src=\"image/closed.jpg\" onclick=\"showDefault();\" title=\"Close Me\" height=\"30\" width=\"30\"></div>";
		$listview->print_list();
		echo "</div>";
	}
	
	function printListEmp2($form, $a=""){
		global $findid;
		global $keico_username;
		global $order;
		global $sort;
		
		if($a<>''){
			$idList="srcEMP2";
			$setaction="findemp2";
			$secondaction=1;			
		}else{
			$idList="srcEMP";
			$setaction="findemp";
			$secondaction=0;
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
	
		$myurls=explode("/", $_SERVER["PHP_SELF"]);
		$uris=explode("?", $myurls[count($myurls) - 1]);
		$uri=$uris[0];
		
		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
		
		$FROM="`tbempinfa`";	
		
		$SQLNAME="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
		
		if (($viewallemployee == "c" && $viewnotcomplete == "c") || (strtolower($keico_username) == "admin")){
			$WHERE="`tbempinfa`.`empid` LIKE '%$findid%' OR ".$SQLNAME." LIKE '%$findid%' OR ";
			$WHERE.="`tbempinfa`.`divisionid` LIKE '%$findid%' OR `tbempinfa`.`deptid` LIKE '%$findid%' OR ";
			$WHERE.="`tbempinfa`.`titleid` LIKE '%$findid%' OR `tbempinfa`.`positionid` LIKE '%$findid%'";
		} else if (($viewnotcomplete=="c") && ($viewallemployee!="c")){
			$WHERE="(`tbempinfa`.`companyid`='' OR `tbempinfa`.`divisionid`='' OR `tbempinfa`.`deptid='' ";
			$WHERE.="OR `tbempinfa`.`positionid`<>'' OR `tbempinfa`.`titleid`='' OR ((".$company.") AND (";
			$WHERE.=$division.") AND (".$dept.") AND (".$title."))) AND (";
			$WHERE.="`tbempinfa`.`empid` LIKE '%$findid%' OR ".$SQLNAME." LIKE '%$findid%' OR ";
			$WHERE.="`tbempinfa`.`divisionid` LIKE '%$findid%' OR `tbempinfa`.`deptid` LIKE '%$findid%' OR ";
			$WHERE.="`tbempinfa`.`titleid` LIKE '%$findid%' OR `tbempinfa`.`positionid` LIKE '%$findid%')";
		}else{
			$WHERE="((".$company.") AND (".$division.") AND (".$dept.") AND (".$title.")) ";
			$WHERE.="AND (`tbempinfa`.`empid` LIKE '%$findid%' OR ".$SQLNAME." LIKE '%$findid%' OR ";
			$WHERE.="`tbempinfa`.`divisionid` LIKE '%$findid%' OR `tbempinfa`.`deptid` LIKE '%$findid%' OR ";
			$WHERE.="`tbempinfa`.`titleid` LIKE '%$findid%' OR `tbempinfa`.`positionid` LIKE '%$findid%')";
		}		
		
		$WHERE.=" AND (`tbempinfa`.`empstsid`<>'3,Not Active') ";
	
		if(empty($order)):
			$order="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
			$sort="ASC";
		endif;

		$query="select `empid`, ".$SQLNAME." As `fullname`, `companyid`, `divisionid`, `deptid`, `titleid` from ".$FROM." where ".$WHERE;
		
		// echo $query;
		
		$listview=new listview();
		$listview->query($query);
		$listview->formname($form);
		$listview->setactions($setaction,$secondaction);
		$listview->keylist(array("empid" => "empid","empid2" => "empid2"));
		$listview->modelist(1); // 0 show button action, 1 show view only
		$listview->sortlist($order . " " . $sort);
		$listview->captionlist("employee id, fullname, company, division, department, title");
		
		echo "<div id='{$idList}' style=\"display: none; top: 50px; position: absolute;\">";
		echo "<div style=\"text-align: right;\"><img src=\"image/closed.jpg\" onclick=\"showDefault();\" title=\"Close Me\" height=\"30\" width=\"30\"></div>";
		$listview->print_list();
		echo "</div>";
	}
	
	function printListEmp3($form, $a=""){
		global $findid;
		global $keico_username;
		global $order;
		global $sort;
		
		if($a<>''){
			$idList="srcEMP2";
			$setaction="findemp2";
			$secondaction=1;			
		}else{
			$idList="srcEMP";
			$setaction="findemp";
			$secondaction=0;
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
	
		$myurls=explode("/", $_SERVER["PHP_SELF"]);
		$uris=explode("?", $myurls[count($myurls) - 1]);
		$uri=$uris[0];
		
		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
		
		$FROM="`tbempinfa`";	
		
		$SQLNAME="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
		
		if (($viewallemployee == "c" && $viewnotcomplete == "c") || (strtolower($keico_username) == "admin")){
			$WHERE="`tbempinfa`.`empid` LIKE '%$findid%' OR ".$SQLNAME." LIKE '%$findid%' OR ";
			$WHERE.="`tbempinfa`.`divisionid` LIKE '%$findid%' OR `tbempinfa`.`deptid` LIKE '%$findid%' OR ";
			$WHERE.="`tbempinfa`.`titleid` LIKE '%$findid%' OR `tbempinfa`.`positionid` LIKE '%$findid%'";
		} else if (($viewnotcomplete=="c") && ($viewallemployee!="c")){
			$WHERE="(`tbempinfa`.`companyid`='' OR `tbempinfa`.`divisionid`='' OR `tbempinfa`.`deptid='' ";
			$WHERE.="OR `tbempinfa`.`positionid`<>'' OR `tbempinfa`.`titleid`='' OR ((".$company.") AND (";
			$WHERE.=$division.") AND (".$dept.") AND (".$title."))) AND (";
			$WHERE.="`tbempinfa`.`empid` LIKE '%$findid%' OR ".$SQLNAME." LIKE '%$findid%' OR ";
			$WHERE.="`tbempinfa`.`divisionid` LIKE '%$findid%' OR `tbempinfa`.`deptid` LIKE '%$findid%' OR ";
			$WHERE.="`tbempinfa`.`titleid` LIKE '%$findid%' OR `tbempinfa`.`positionid` LIKE '%$findid%')";
		}else{
			// $WHERE="((".$company.") AND (".$division.") AND (".$dept.") AND (".$title.")) ";
			$WHERE="(`tbempinfa`.`empid` LIKE '%$findid%' OR ".$SQLNAME." LIKE '%$findid%' OR ";
			$WHERE.="`tbempinfa`.`divisionid` LIKE '%$findid%' OR `tbempinfa`.`deptid` LIKE '%$findid%' OR ";
			$WHERE.="`tbempinfa`.`titleid` LIKE '%$findid%' OR `tbempinfa`.`positionid` LIKE '%$findid%')";
		}		
		
		$WHERE.=" AND (`tbempinfa`.`empstsid`<>'3,Not Active') ";
	
		if(empty($order)):
			$order="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
			$sort="ASC";
		endif;

		$query="select `empid`, ".$SQLNAME." As `fullname`, `companyid`, `divisionid`, `deptid`, `titleid` from ".$FROM." where ".$WHERE;
		
		// echo $query;
		
		$listview=new listview();
		$listview->query($query);
		$listview->formname($form);
		$listview->setactions($setaction,$secondaction);
		$listview->keylist(array("empid" => "empid","empid2" => "empid2"));
		$listview->modelist(1); // 0 show button action, 1 show view only
		$listview->sortlist($order . " " . $sort);
		$listview->captionlist("employee id, fullname, company, division, department, title");
		
		echo "<div id='{$idList}' style=\"display: none; top: 50px; position: absolute;\">";
		echo "<div style=\"text-align: right;\"><img src=\"image/closed.jpg\" onclick=\"showDefault();\" title=\"Close Me\" height=\"30\" width=\"30\"></div>";
		$listview->print_list();
		echo "</div>";
	}
		
	function printListTra($form, $a=""){
		global $findid;
		global $keico_username;
	
		$myurls=explode("/", $_SERVER["PHP_SELF"]);
		$uris=explode("?", $myurls[count($myurls) - 1]);
		$uri=$uris[0];
		
		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
		
		$FROM="`tbtrarequesta`";
		$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
		$compn = explode(',',$companyids);
		$WHERE.="`companyid` ='$compn[1]'";
		$WHERE.=" AND (`approved`<>'0' and `approved`<>'') AND (`approved2`<>'0' and `approved2`<>'')";
		$WHERE.=" AND (`norequest` LIKE '%$findid%' OR `topic` LIKE '%$findid%' OR `typetra` LIKE '%$findid%' OR `location` LIKE '%$findid%')";
		
		if(strtolower($keico_username)=="everyone"){
			$id=getMyCookies("keico_empid");
			$WHERE.=" AND (`empid` LIKE '%$id%')";
		}
		
		$query="select `norequest`, `topic`, `typetra`, `location` from ".$FROM." where ".$WHERE;
		// echo $query;
		if($a<>''){
			$idList="srcEMP2";
			$setaction="findemp2";
			$secondaction=1;
		}else{
			$idList="srcEMP";
			$setaction="findemp";
			$secondaction=0;
		}
		
	
		
		$listview=new listview();
		
		$listview->query($query);
		$listview->formname($form);
		$listview->setactions($setaction,$secondaction);
		$listview->keylist(array("norequest" => "norequest"));
		$listview->modelist(1); // 0 show button action, 1 show view only
		$listview->sortlist($order . " " . $sort);
		$listview->captionlist("No Request, Topic, Type, Location");
		
		echo "<div id='{$idList}' style=\"display: none; top: 50px; position: absolute;\">";
		echo "<div style=\"text-align: right;\"><img src=\"image/closed.jpg\" onclick=\"showDefault();\" title=\"Close Me\" height=\"30\" width=\"30\"></div>";
		$listview->print_list();
		echo "</div>";
	}
	
	function printListTra2($form, $a=""){
		global $findid;
		global $keico_username;
	
		$myurls=explode("/", $_SERVER["PHP_SELF"]);
		$uris=explode("?", $myurls[count($myurls) - 1]);
		$uri=$uris[0];
		
		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
		
		$FROM="`tbtrarequesta`";
		$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
		$compn = explode(',',$companyids);
		$WHERE.="`companyid` ='$compn[1]'";
		$WHERE.=" AND (`approved`<>'0' and `approved`<>'') AND (`approved2`<>'0' and `approved2`<>'')";
		$WHERE.=" AND (`norequest` LIKE '%$findid%' OR `topic` LIKE '%$findid%' OR `typetra` LIKE '%$findid%' OR `location` LIKE '%$findid%')";
		
		if(strtolower($keico_username)=="everyone"){
			$id=getMyCookies("keico_empid");
			$WHERE.=" AND (`attendee` LIKE '%$id%')";
		}
		
		$query="select `norequest`, `topic`, `typetra`, `location` from ".$FROM." where ".$WHERE;
		// echo $query;
		if($a<>''){
			$idList="srcEMP2";
			$setaction="findemp2";
			$secondaction=1;
		}else{
			$idList="srcEMP";
			$setaction="findemp";
			$secondaction=0;
		}
		
	
		
		$listview=new listview();
		
		$listview->query($query);
		$listview->formname($form);
		$listview->setactions($setaction,$secondaction);
		$listview->keylist(array("norequest" => "norequest"));
		$listview->modelist(1); // 0 show button action, 1 show view only
		$listview->sortlist($order . " " . $sort);
		$listview->captionlist("No Request, Topic, Type, Location");
		
		echo "<div id='{$idList}' style=\"display: none; top: 50px; position: absolute;\">";
		echo "<div style=\"text-align: right;\"><img src=\"image/closed.jpg\" onclick=\"showDefault();\" title=\"Close Me\" height=\"30\" width=\"30\"></div>";
		$listview->print_list();
		echo "</div>";
	}
	
	function printListMent($form, $a=""){
		global $findid;
		global $tr;
		
		
		
		$FROM="`tbtramentora`";
		$query="select `mentorid`, `status`, `empid`, `name` from ".$FROM." WHERE `name` like '%$findid%'";
		
		if($tr<>""){
			
			$ex_ment=explode(",",$tr);
			$j=0;
			$query.=" and ";
			for($r=0;$r<count($ex_ment);$r++){
				
				if($ex_ment[$r]<>""){
					$j++;
					$ex_type_ment = explode("[",$ex_ment[$r]);
					if($j>1){
						$query.=" or ";
					}
					$query.=" (`name` like '%".$ex_type_ment[0]."%')";
				}
			}
		}
		 // echo $query;
		if($a<>''){
			$idList="srcEMP2";
			$setaction="findemp2";
			$secondaction=1;
		}else{
			$idList="srcEMP";
			$setaction="findemp";
			$secondaction=0;
		}
		
		$listview=new listview();
		$listview->query($query);
		$listview->formname($form);
		$listview->setactions($setaction,$secondaction);
		$listview->keylist(array("mentorid" => "mentorid"));
		$listview->modelist(1); // 0 show button action, 1 show view only
		$listview->sortlist($order . " " . $sort);
		$listview->captionlist("Mentor ID, Status, Emp ID, Name");
		
		echo "<div id='{$idList}' style=\"display: none; top: 50px; position: absolute;\">";
		echo "<div style=\"text-align: right;\"><img src=\"image/closed.jpg\" onclick=\"showDefault();\" title=\"Close Me\" height=\"30\" width=\"30\"></div>";
		$listview->print_list();
		echo "</div>";
		
	}
	
	function printListReqPlan($form,$a="",$b=""){
		$query="SELECT `tbrctrequesta`.`requestid`,`tbrctrequesta`.`company`,`tbrctrequesta`.`division`,`tbrctrequesta`.`title_rq` 
				FROM `tbrctrequesta` WHERE (`tbrctrequesta`.`requestid` like '%$findid%' or `tbrctrequesta`.`empid` like '%$findid%' 
				or `tbrctrequesta`.`title_rq` like '%$findid%' or `tbrctrequesta`.`division` like '%$findid%' or `tbrctrequesta`.`company` 
				like '%$findid%') and `tbrctrequesta`.`requestid` NOT IN (select `tbrctrequesta`.`requestid` from `tbrctplana`) ORDER 
				BY `tbrctrequesta`.`requestid` desc";
		if($b <> ""){
			$WHERE="where `empid`='$b'";
		}else{
			$WHERE="";
		}
		
		$query="select `tbrctrequesta`.`requestid`,`tbrctrequesta`.`request_name`,`tbrctrequesta`.`company` from `tbrctrequesta` ".$WHERE;
		
		if($a<>''){
			$idList="srcEMP2";
			$setaction="findemp2";
			$secondaction=1;
		}else{
			$idList="srcEMP";
			$setaction="findemp";
			$secondaction=0;
		}
		
		$listview=new listview();
		$listview->query($query);
		$listview->formname($form);
		$listview->setactions($setaction,$secondaction);
		$listview->keylist(array("requestid" => "requestid","empid"=>"empid"));
		$listview->modelist(1); // 0 show button action, 1 show view only
		$listview->sortlist($order . " " . $sort);
		$listview->hiddenlist("0, 0, 0, 0,1");
		$listview->captionlist("Request ID, Vacancy Name, Company");
		
		echo "<div id='{$idList}' style=\"display: none; top: 50px; position: absolute;\">";
		echo "<div style=\"text-align: right;\"><img src=\"image/closed.jpg\" onclick=\"showDefault();\" title=\"Close Me\" height=\"30\" width=\"30\"></div>";
		$listview->print_list();
		echo "</div>";
	}
	
	function printListPlanRCT($form){
		global $findid;
	
		$myurls=explode("/", $_SERVER["PHP_SELF"]);
		$uris=explode("?", $myurls[count($myurls) - 1]);
		$uri=$uris[0];	
	
		$query="SELECT `requestid`, `companyid`, `divisionid`, `title_req` FROM `tbrctplana` where `requestid` like '%$findid%' or 
				`empid` like '%$findid%' or `title_req` like '%$findid%' or `divisionid` like '%$findid%' or `companyid` like 
				'%$findid%' ORDER BY `requestid` desc";
		$listview=new listview();
		$listview->query($query);
		$listview->formname($form);
		$listview->setactions("findemp");
		$listview->keylist(array("requestid" => "requestid"));
		$listview->modelist(1); // 0 show button action, 1 show view only
		$listview->sortlist($order . " " . $sort);
		$listview->captionlist("Request ID, Company, Division, Title");
		
  		echo"<div id=\"srcREQ\" style=\"display: none; top:58px; position:absolute;\">";
		echo "<div style=\"text-align: right;\"><img src=\"image/closed.jpg\" onclick=\"showDefault();\" title=\"Close Me\" height=\"30\" width=\"30\"></div>";
		echo $listview->print_list();
		echo"</div>";
	}
	
	function printList($form, $defintion = "employee"){
		global $findid1; 
		global $findid2; 
		global $keico_username;
	
		$myurls=explode("/", $_SERVER["PHP_SELF"]);
		$uris=explode("?", $myurls[count($myurls) - 1]);
		$uri=$uris[0];			
		
echo "
<div id=\"srcREQ\" style=\"display: none; top: 50px; position:absolute;\">
<table width=\"800\" border=\"0\">
  <tr>
    <td width=\"85\" height=\"27\"><strong>Find</strong></td>
	<td width=\"705\" style=\"padding:0\">
	<div style=\"float:left; line-height:27px; padding-top:5px; width:18%;\">
	  <input name=\"findid1\" type=\"text\" value=\"$findid1\" />
    </div>
	<div style=\"float:left; padding-top:4px; width:22%;\">
	  <input type=\"button\" name=\"search\" id=\"search\" value=\"  search  \" onClick=\"".$form.".action='".$uri."?action=findreq'; ".$form.".submit();\">
	</div>
	<div style=\"float:left; width:60%; text-align:right; padding-top:4px;\">
	  <input name=\"cancel\" type=\"button\" value=\"  cancel \" onClick=\"showDefault();\">
	</div>
	</td>
  </tr>
</table>
<br />
<table border=\"1\" cellpadding=\"2\" cellspacing=\"2\" width=\"800\">
  <tr>
    <td bgcolor=\"#F9F9F9\" colspan=\"5\" height=\"25\"><b>Request Accept List</b></td>
  </tr>
  <tr bgcolor=\"#F9F9F9\">
    <td height=\"25\" width=\"107\"><b>Request ID</b></td>
    <td width=\"210\"><b>Company</b></td>
    <td align=\"center\" width=\"229\"><b>Division</b></td>
    <td align=\"center\" width=\"246\"><b>Title</b></td>
  </tr>";
	
		$Rlimit=$_REQUEST["limits"];
		if(empty($Rlimit)) $Rlimit=15;
		$page=@$_GET['page'];
		 
		$company=Cek_Access_ListComp("`tbrctjobsvacancya`.`company_rq`",$keico_username);
		$division=Cek_Access_ListDiv("`tbrctjobsvacancya`.`division_rq`",$keico_username);
		$dept=Cek_Access_ListDept("`tbrctjobsvacancya`.`dept_rq`",$keico_username);
		$title=Cek_Access_ListTitle("`tbrctjobsvacancya`.`title_rq`",$keico_username);
		$pos=Cek_Access_ListPos("`tbrctjobsvacancya`.`position_rq`",$keico_username);

		if (empty($page)){
			$position=1;
			$page=1;
		}else{
			$position=($page * $Rlimit)-$Rlimit+1;
		}
		
		if($position > $page) $position=$page;

		
		$query="SELECT * FROM `tbrctjobsvacancya` where (".$company.") and (". $division.") and (". $dept.")  and 
				(". $title.") and (".$pos.") ORDER BY `requestid` desc";
		$mysql=sql_query($query);
		while($data=sql_fetch_array($mysql)){
			$inccolor+=1; $modcolor=$inccolor%2;
		
			if (($inccolor>=$position) && ($inccolor<($position+$Rlimit)))
			{	
				$n++;
				
				$companys=@explode(",", $data["company_rq"]);
				$divisions=@explode(",", $data["division_rq"]);
				$titlelist=str_replace("^", "<br />", $data["title_rq"]);
				if(empty($titlelist)) $titlelist="&nbsp;";
echo "
  <tr id=\"list".$n."\" onClick=\"showDefault(); ".$form.".action='".$uri."?action=selected&reqid=".$data["requestid"]."'; ".$form.".submit();\" onMouseOver=\"this.style.cursor='pointer'\" bgcolor=\"#FFFFFF\">
    <td height=\"25\" style=\"vertical-align:top; padding-top:5px; padding-bottom:5px;\">".$data["requestid"]."<br /></td>
    <td style=\"vertical-align:top; padding-top:5px; padding-bottom:5px;\">".$companys[1]."<br /></td>
    <td style=\"vertical-align:top; padding-top:5px; padding-bottom:5px;\">".$divisions[1]."<br /></td>
    <td style=\"vertical-align:top; padding-top:5px; padding-bottom:5px;\">".$titlelist."<br /></td>
  </tr>";
			}
		}


echo "
</table>
";
  
		$Rcount=sql_num_rows($mysql);
		$Rpages=ceil($Rcount/$Rlimit);	
		$PagingPage=new PagingPage107(intval($Rcount), intval($Rpages), intval($page));
		$PagingPage->setLink("findreq");
		$PagingPage->PrintLinkPage();	
	
echo "
</div>
<div id=\"srcEMP\" style=\"display: none; top: 50px; position:absolute;\">
<table width=\"800\" border=\"0\">
  <tr>
    <td width=\"85\" height=\"27\"><strong>Find</strong></td>
    <td width=\"705\" style=\"padding:0\">
    <div style=\"float:left; line-height:27px; padding-top:5px; width:18%;\">
      <input name=\"findid2\" type=\"text\" value=\"$findid2\" />
    </div>
    <div style=\"float:left; padding-top:4px; width:22%;\">
      <input type=\"button\" name=\"search\" id=\"search\" value=\"  search  \" onClick=\"".$form.".action='".$uri."?action=findEMP'; ".$form.".submit();\">
    </div>
    <div style=\"float:left; width:60%; text-align:right; padding-top:4px;\">
      <input name=\"cancel\" type=\"button\" value=\"  cancel  \" onClick=\"showDefault2();\">
    </div>
    </td>
  </tr>
</table>
<br />
<table border=\"1\" id=\"InputInfA\"> ";
  
  	if (strtolower($defintion) == "employee"){  
echo "
  <tr>
    <td height=\"25\" colspan=\"6\" bgcolor=\"#F3F3F3\"><b>Employee List</b></td>
  </tr>
  <tr bgcolor=\"#F3F3F3\">
    <td width=\"86\" height=\"25\"><b>Employee ID</b></td>
    <td width=\"171\"><b>Name</b></td>
    <td width=\"146\"><b>Company</b></td>
    <td width=\"160\"><b>Division</b></td>
    <td width=\"139\"><b>Department</b></td>
    <td width=\"139\"><b>Title</b></td>
  </tr>";
	}else{
echo "
  <tr>
    <td height=\"25\" colspan=\"5\" bgcolor=\"#F3F3F3\"><b>Employee List</b></td>
  </tr>
  <tr bgcolor=\"#F3F3F3\">
    <td width=\"86\" height=\"25\"><b>Request ID</b></td>
    <td width=\"171\"><b>Employee ID</b></td>
    <td width=\"171\"><b>Name</b></td>
    <td width=\"139\"><b>Position</b></td>
    <td width=\"139\"><b>Title</b></td>
  </tr>";
	}
		
		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`",$keico_username);
		//echo $division;exit;
		if (empty($page)){
			$position=1;
			$page=1;
		}else{
			$position=($page * $Rlimit)-$Rlimit+1;
		}
		
		if($position > $page) $position=$page;

		$n=0;
		if(strtolower($defintion) == "employee"){
//			$sqlquery="SELECT * FROM `tbempinfa` WHERE `empid` LIKE '%$findid2%' OR `firstname` LIKE '%$findid2%' OR `midname` ";
//			$sqlquery.="LIKE '%$findid2%' OR `lastname` LIKE '%$findid2%' OR `companyid` LIKE '%$findid2%' OR `divisionid` LIKE '%$findid2%' ";
//			$sqlquery.="OR `deptid` LIKE '%$findid2%' OR `titleid` LIKE '%$findid2%' OR `positionid` LIKE '%$findid2%' ORDER BY empid asc";
			
			$sqlquery="SELECT * FROM `tbempinfa` WHERE (".$company.") and (". $division.") and (". $dept.")  and (". $title.") and (".$pos.")";		

			//echo $sqlquery;
			$mysql=sql_query($sqlquery);
			while($data=sql_fetch_array($mysql)){
				$inccolor+=1; $modcolor=$inccolor%2;
			  
				$n++;
			  
				$link="$callphp?action=selectuser&empid=".$data['empid']."&firstname=".$data['firstname']."&midname=".$data['midname']."&lastname=".$data['lastname'];
			  
				if (($inccolor>=$position) && ($inccolor<($position+$Rlimit))){	
					$companys=@explode(",", $data['companyid']);
					$companyid=$companys[1];
				
					$positions=@explode(",", $data['positionid']);
					$positionid=strtolower($positions[1]);
				
					if($positionid=="director"){
						$divisionid="===All Branch===";
						$deptid="===All Branch===";
						$titleid="===All Branch===";
		echo "
		  <tr id=\"list".$n."2\" onClick=\"showDefault2(); ".$form.".action='".$uri."?action=selected&empid=".$data["empid"]."'; ".$form.".submit();\" onMouseOver=\"this.style.cursor='pointer';\" bgcolor=\"#C4FFC4\">";
					}else{
						$divisions=@explode(",", $data['divisionid']);
						$divisionid=$divisions[1];
						$depts=@explode(",", $data['deptid']);
						$deptid=$depts[1];
						$titles=@explode(",", $data['titleid']);
						$titleid=$titles[1];
						//echo $division."-----".$divisionid;exit;
						if($positionid=="head division"){
							$deptid="===All Branch===";
							$titleid="===All Branch===";
echo "
  <tr id=\"list".$n."2\" onClick=\"showDefault2(); ".$form.".action='".$uri."?action=selected&empid=".$data["empid"]."'; ".$form.".submit();\" onMouseOver=\"this.style.cursor='pointer';\" bgcolor=\"#FFFFE1\">";
						}else if($positionid=="head department"){
							$titleid="===All Branch===";
echo "
  <tr id=\"list".$n."2\" onClick=\"showDefault2(); ".$form.".action='".$uri."?action=selected&empid=".$data["empid"]."'; ".$form.".submit();\" onMouseOver=\"this.style.cursor='pointer';\" bgcolor=\"#F0FBFF\">";
						}else if($positionid=="supervisor" || $positionid=="superintendent"){
echo "
  <tr id=\"list".$n."2\" onClick=\"showDefault2(); ".$form.".action=".$uri."?action=selected&empid=".$data["empid"]."'; ".$form.".submit();\" onMouseOver=\"this.style.cursor='pointer';\" bgcolor=\"#F7F0FF\">";
						}else{
echo "
  <tr id=\"list".$n."2\" onClick=\"showDefault2(); ".$form.".action='".$uri."?action=selected&empid=".$data["empid"]."'; ".$form.".submit();\" onMouseOver=\"this.style.cursor='pointer';\" bgcolor=\"#FFFFFF\">";
               	 		}
            		}
                          //echo $form;exit;
					$name=$data['firstname'];
					$name.=(!empty($data['midname']))?" ".$data['midname']:"";
					$name.=(!empty($data['lastname']))?" ".$data['lastname']:"";       
echo "
    <td height=\"25\">".$data["empid"]."<br></td>
	<td>".$name."<br /></td>
	<td>".$companyid."<br /></td>
	<td>".$divisionid."<br /></td>
	<td>".$deptid."<br /></td>
	<td>".$titleid."<br /></td>
  </tr>";
				}
			}		
		}else{

			$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
			$sqlquery="SELECT * FROM `tbrctpersinfa` WHERE `company_dest` = '$companyids'";

			$mysql=sql_query($sqlquery);
			while($data=sql_fetch_array($mysql)){
				$inccolor1+=1; $modcolor1=$inccolor1%2;
			
				$n++;

				$link="$callphp?action=selectuser&empid=".$data['empid']."&firstname=".$data['firstname']."&midname=".$data['midname']."&lastname=".$data['lastname'];
			
				if (($inccolor1>=$position) && ($inccolor1<($position+$Rlimit))){	
					$companys=@explode(",", $data['companyid']);
					$companyid=$companys[1];
					$positions=@explode(",", $data['positionid']);
					$positionid=$positions[1];
					$titles=@explode(",", $data['titleid']);
					$titleid=$titles[1];
					
echo "
  <tr id=\"list".$n."2\" onClick=\"showDefault2(); ".$form.".action='".$uri."?action=selected&empid=".$data["empid"]."'; ".$form.".submit();\" onMouseOver=\"this.style.cursor='pointer';\" bgcolor=\"#FFFFFF\">";
  //    echo $n. "  empid ".$data["empid"];                    
					$name=$data['firstname'];
					$name.=(!empty($data['midname']))?" ".$data['midname']:"";
					$name.=(!empty($data['lastname']))?" ".$data['lastname']:"";
    
echo "
    <td height=\"25\">".$data["requestid"]."<br></td>
    <td>".$data["empid"]."<br></td>
	<td>".$name."<br></td>
	<td>".$positionid."<br></td>
	<td>".$titleid."<br></td>
  </tr>";
				}
			}
		}
	echo "
</table>";
			
		$Rcount=sql_num_rows($mysql);
		$Rpages=ceil($Rcount/$Rlimit);
		$PagingPage=new PagingPage107(intval($Rcount), intval($Rpages), intval($page));
		$PagingPage->setLink("findemp");
		$PagingPage->PrintLinkPage();	
		
	echo "
</div>";
	}
	
	function printListSpv($form){
			global $findid;
		global $keico_username;
		global $order;
		global $sort;
		$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
		
		if($a<>''){
			$idList="srcEMP2";
			$setaction="findemp2";
			$secondaction=1;			
		}else{
			$idList="srcEMP";
			$setaction="findemp";
			$secondaction=0;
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
	
		$myurls=explode("/", $_SERVER["PHP_SELF"]);
		$uris=explode("?", $myurls[count($myurls) - 1]);
		$uri=$uris[0];
		
		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
		
		$FROM="`tbempinfa`";	
		
		$SQLNAME="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
		
		if (($viewallemployee == "c" && $viewnotcomplete == "c") || (strtolower($keico_username) == "admin")){
			$WHERE="`tbempinfa`.`empid` LIKE '%$findid%' OR ".$SQLNAME." LIKE '%$findid%' OR ";
			$WHERE.="`tbempinfa`.`divisionid` LIKE '%$findid%' OR `tbempinfa`.`deptid` LIKE '%$findid%' OR ";
			$WHERE.="`tbempinfa`.`titleid` LIKE '%$findid%' OR `tbempinfa`.`positionid` LIKE '%$findid%'";
		} else if (($viewnotcomplete=="c") && ($viewallemployee!="c")){
			$WHERE="(`tbempinfa`.`companyid`='' OR `tbempinfa`.`divisionid`='' OR `tbempinfa`.`deptid='' ";
			$WHERE.="OR `tbempinfa`.`positionid`<>'' OR `tbempinfa`.`titleid`='' OR ((".$company.") AND (";
			$WHERE.=$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))) AND (";
			$WHERE.="`tbempinfa`.`empid` LIKE '%$findid%' OR ".$SQLNAME." LIKE '%$findid%' OR ";
			$WHERE.="`tbempinfa`.`divisionid` LIKE '%$findid%' OR `tbempinfa`.`deptid` LIKE '%$findid%' OR ";
			$WHERE.="`tbempinfa`.`titleid` LIKE '%$findid%' OR `tbempinfa`.`positionid` LIKE '%$findid%')";
		}else{
			$WHERE="((".$company.") AND (".$division.") AND (".$dept.") AND (".$title.") AND (".$pos.")) ";
			$WHERE.="AND (`tbempinfa`.`empid` LIKE '%$findid%' OR ".$SQLNAME." LIKE '%$findid%' OR ";
			$WHERE.="`tbempinfa`.`divisionid` LIKE '%$findid%' OR `tbempinfa`.`deptid` LIKE '%$findid%' OR ";
			$WHERE.="`tbempinfa`.`titleid` LIKE '%$findid%' OR `tbempinfa`.`positionid` LIKE '%$findid%')";
		}		
		
		$WHERE.=" AND (`tbempinfa`.`empstsid`<>'3,Not Active') ";
		
		if(empty($order)):
			$order="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
			$sort="ASC";
		endif;
		
		$query="select `empid`, ".$SQLNAME." As `fullname`, `companyid`, `divisionid`, `deptid`, `titleid` from ".$FROM." where (".$WHERE.") and (`companyid`='$companyids') and (`empstsid` <> '3,Not Active')";
		
		$listview=new listview();
		$listview->query($query);
		$listview->formname($form);
		$listview->setactions($setaction,$secondaction);
		$listview->keylist(array("supervisor" => "empid"));
		$listview->modelist(1); // 0 show button action, 1 show view only
		$listview->sortlist($order . " " . $sort);
		$listview->captionlist("employee id, fullname, company, division, department, title");
		
		echo "<div id='{$idList}' style=\"display: none; top: 50px; position: absolute;\">";
		echo "<div style=\"text-align: right;\"><img src=\"image/closed.jpg\" onclick=\"showDefault();\" title=\"Close Me\" height=\"30\" width=\"30\"></div>";
		$listview->print_list();
		echo "</div>";

	}
	
	function printListApp($form, $a="",$b=""){
		if($b<>"*"){
			$WHERE="where `tbrctpersinfa`.`requestid`='$b'";
		}else{
			$WHERE="";
		}
	
		$FROM="`tbrctpersinfa`";
		$query="select `tbrctpersinfa`.`empid`, CONCAT(`tbrctpersinfa`.`firstname` , ' ' , `tbrctpersinfa`.`midname` , ' ' , `tbrctpersinfa`.`lastname`) as `name`, `tbrctpersinfa`.`requestid`, `tbrctpersinfa`.`company_dest`, `tbrctpersinfa`.`positionid` from ".$FROM.$WHERE."" ;
		
		if($a<>''){
			$idList="srcEMP2";
			$setaction="findemp2";
			$secondaction=1;
		}else{
			$idList="srcEMP";
			$setaction="findemp";
			$secondaction=0;
		}
		
		$listview=new listview();
		$listview->query($query);
		$listview->formname($form);
		$listview->setactions($setaction,$secondaction);
		$listview->keylist(array("empid" => "empid","name"=>"name","company"=>"company_dest"));
		$listview->modelist(1); // 0 show button action, 1 show view only
		$listview->sortlist($order . " " . $sort);
		$listview->captionlist("Empid, Name, Request Id, Company, Position");
		
		echo "<div id='{$idList}' style=\"display: none; top: 50px; position: absolute;\">";
		echo "<div style=\"text-align: right;\"><img src=\"image/closed.jpg\" onclick=\"showDefault();\" title=\"Close Me\" height=\"30\" width=\"30\"></div>";
		$listview->print_list();
		echo "</div>";
		
	}
	function printListEmpAll($form, $a="",$c=1){
		global $findid;
		global $keico_username;
		global $order;
		global $sort;
		global $companyids;
		global $BROWS;
		
		
		$keico_username=getMyCookies("keico_username");
		if($a<>''){
			$idList="srcEMP2";
			$setaction="findemp2";
			$secondaction=1;		
		}else{
			$idList="srcEMP";
			$setaction="findemp";
			$secondaction=0;
		}
		
		if($_POST['tfind']) $findid = $_POST['tfind']; else $findid = $_POST['tfind2'];
		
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
	
		$myurls=explode("/", $_SERVER["PHP_SELF"]);
		$uris=explode("?", $myurls[count($myurls) - 1]);
		$uri=$uris[0];
		
		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`", $keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
		
		$FROM="`tbempinfa`";	
		
		$SQLNAME="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
		
		if (($viewallemployee == "c" && $viewnotcomplete == "c") || (strtolower($keico_username) == "admin")){
			$WHERE="(`tbempinfa`.`empid` LIKE '%$findid%' OR ".$SQLNAME." LIKE '%$findid%' OR ";
			$WHERE.="`tbempinfa`.`divisionid` LIKE '%$findid%' OR `tbempinfa`.`deptid` LIKE '%$findid%' OR ";
			$WHERE.="`tbempinfa`.`titleid` LIKE '%$findid%' OR `tbempinfa`.`positionid` LIKE '%$findid%') and (".$company.")";
		} else if($BROWS == 1 && strtolower($keico_username) == 'everyone'){
			
			$ACCESS=0;
			$userid=getMyCookies("keico_empid");
			$query="SELECT `empid` FROM `tbempinfa` WHERE `positionid`='SS,Senior Staff' AND `deptid`='SP,Staf Personalia' AND 
				`divisionid`='DPU,Divisi Personalia dan Umum'";
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
				if(strtolower($r["empid"]) == strtolower($userid)){
					$ACCESS=1;
					
					break;	
				}
			}	
			
			$WHERE="(`tbempinfa`.`empid` LIKE '%$findid%' OR ".$SQLNAME." LIKE '%$findid%' OR 
					`tbempinfa`.`divisionid` LIKE '%$findid%' OR `tbempinfa`.`deptid` LIKE '%$findid%' OR 
					`tbempinfa`.`titleid` LIKE '%$findid%' OR `tbempinfa`.`positionid` LIKE '%$findid%') AND 
					(`tbempinfa`.`companyid` LIKE '%$companyids%')";
			
			if($ACCESS != 1){
				$userid=getMyCookies("keico_empid");
				
				$WHERE.=" AND `tbempinfa`.`supervisor`='$userid'";
			}
		} else if (($viewnotcomplete=="c") && ($viewallemployee!="c")){
			$WHERE="(`tbempinfa`.`companyid`='' OR `tbempinfa`.`divisionid`='' OR `tbempinfa`.`deptid='' ";
			$WHERE.="OR `tbempinfa`.`positionid`<>'' OR `tbempinfa`.`titleid`='' OR ((".$company.") AND (";
			$WHERE.=$division.") AND (".$dept.") AND (".$title."))) AND (";
			$WHERE.="`tbempinfa`.`empid` LIKE '%$findid%' OR ".$SQLNAME." LIKE '%$findid%' OR ";
			$WHERE.="`tbempinfa`.`divisionid` LIKE '%$findid%' OR `tbempinfa`.`deptid` LIKE '%$findid%' OR ";
			$WHERE.="`tbempinfa`.`titleid` LIKE '%$findid%' OR `tbempinfa`.`positionid` LIKE '%$findid%')";
		}else{
			
			$WHERE="((".$company.") AND (".$division.") AND (".$dept.") AND (".$title.")) ";
			$WHERE.="AND (`tbempinfa`.`empid` LIKE '%$findid%' OR ".$SQLNAME." LIKE '%$findid%' OR ";
			$WHERE.="`tbempinfa`.`divisionid` LIKE '%$findid%' OR `tbempinfa`.`deptid` LIKE '%$findid%' OR ";
			$WHERE.="`tbempinfa`.`titleid` LIKE '%$findid%' OR `tbempinfa`.`positionid` LIKE '%$findid%')";
		}		
		
		//$WHERE.=" AND (`tbempinfa`.`empstsid` <> '3,Not Active') ";
	
		if(empty($order)):
			$order="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
			$sort="ASC";
		endif;

		$query="select `empid`, ".$SQLNAME." As `fullname`, `companyid`, `divisionid`, `deptid`, `titleid` from ".$FROM." where ".$WHERE;
		
		// echo $query;
		$listview=new listview();
		$listview->query($query);
		$listview->formname($form);
		$listview->setactions($setaction,$secondaction);
		$listview->keylist(array("empid" => "empid","empid2" => "empid"));
		$listview->modelist(1,$c); // 0 show button action, 1 show view only
		$listview->sortlist($order . " " . $sort);
		$listview->captionlist("employee id, fullname, company, division, department, title");
		// echo "Idlist =>".$idList."<br/>";
		echo "<div id='{$idList}' style=\"display: none; top: 50px; position: absolute;\">";
		echo "<div style=\"text-align: right;\"><img src=\"image/closed.jpg\" onclick=\"showDefault();\" title=\"Close Me\" height=\"30\" width=\"30\"></div>";
		$listview->print_list();
		echo "</div>";
	}