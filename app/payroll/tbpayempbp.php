<?php
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	include "function_file/function_crypt.php";
	getSystem();
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	
	$s="SELECT * FROM `tbempinfa`";
	$q=sql_query($s);
	
	while($d=sql_fetch_array($q)){
		$arremp[$d['empid']]=array("firstname"=>$d['firstname'],"midname"=>$d['midname'],"lastname"=>$d['lastname'],"deptid"=>$d['deptid']);
	}
	
	$empid=str_replace("*","",$_POST["empid"]);
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$load="onLoad='changePeriode()'";
  	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind(); changePeriode();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$from_month=$_POST["from_month"];
		$from_years=$_POST["from_years"];
		$companyid=$_POST['companyid'];
		$deptid=$_POST['deptid'];	
		$titleid=$_POST['titleid'];
		$separator=$_POST['separator'];
		$rectification=intval($_POST['rectification']);
		$page=1;
	}else if($_GET["action"]=="change"){
		$empid=$_POST["empid"];	
		$from_month=$_POST["from_month"];
		$from_years=$_POST["from_years"];
		$deptid=$_POST['deptid'];
		$titleid=$_POST['titleid'];
		$separator=$_POST['separator'];
		$rectification=intval($_POST['rectification']);
	}
	
	if (isset($_POST['view'])){	
		$empid=str_replace("*", "", $_POST["empid"]);	
		$from_month=str_replace("*", "", $_POST["from_month"]);
		$from_years=str_replace("*", "", $_POST["from_years"]);
		$deptid=str_replace("*", "", $_POST['deptid']);
		$titleid=str_replace("*", "", $_POST['titleid']);
		$separator=$_POST['separator'];
		$rectification=intval($_POST['rectification']);
		
		$param="empid=$empid&month=$from_month&years=$from_years&company=$companyid&dept=$deptid&title=$titleid";
		$param.="&separator=$separator&rectification=$rectification";
		
		echo "<script>window.open('app/payroll/export_file/spt1721a1.php?" . $param . "', '_blank')</script>";
	}
	
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$sql=sql_query($query);
	$r=sql_fetch_array($sql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	if(empty($empid)){$empid="*";$name="*";} 
		
	if(empty($from_month)) $from_month=date("m"); 
	if(empty($from_years)) $from_years=date("Y"); 
	
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	if (!empty($companyids)) $companyid=$companyids;
	if (empty($separator)) $separator=";";
	if (empty($rectification)) $rectification=0;
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Payroll -> Export Employee 1721 A1 (Monthly)</title>
<?php echo $grabber; ?>
<script language="javascript">	
	function changeBG(varID, varEvent){
		var IDBG=document.getElementById(varID);
		
		if (parseInt(varEvent)==1){
			IDBG.style.background="#F5F5F5";
		}else{
			IDBG.style.background="#FFFFFF";
		}
	}
	
	function showWait(){
		var wait=document.getElementById("wait").style;
		var content=document.getElementById("content").style;
		var container=document.getElementById("container").style;
		wait.visibility="visible";
		wait.top="75px";
		content.visibility="hidden";
		container.visibility="hidden";
	}
	
	function showDefault(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP").style.display="block";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.display="none";	
		document.getElementById("srcEMP").style.display="block";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
	
	
</script>
</head>

<body id="content" <?php echo $load;?>>
<p class="title_top_content">Export Employee 1721 A1 (Monthly)</p>
<form name="frmPayroll" action="<?php echo $uri; ?>?menu=tbpayempbp.php&action=change" method="post">
<div id='container'>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="123" height="27"><strong>Employee ID</strong></td>
        <td width="713">
		
			<?php
				if(strtolower(getMyCookies("keico_username"))=="everyone"){
					$empid=getMyCookies("keico_empid");
				}
			?>
			
			<input name="empid" type="text" value="<?php echo $empid; ?>" size="25" readonly style="background:#FFF"/>
			
			<?php
				if(strtolower(getMyCookies("keico_username"))<>"everyone"){
			?>
			
					<input type="button" name="searchemp" id="search" value="search" onClick="showFind()" />
			<?php
				}
			?>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Name</strong></td>
        <td>
		<?php
			if(strtolower(getMyCookies("keico_username"))=="everyone"){
				$firstname=$arremp[$empid]['firstname'];
				$midname=$arremp[$empid]['midname'];
				$lastname=$arremp[$empid]['lastname'];
				
				$name=$firstname ." ". $midname . " " .$lastname;
			}
		?>
        <input name="name" type="text" id="name" size="37" readonly value="<?php echo $name;?>" style="background:#FFF">
        </td>
      </tr>
      <tr>
        <td height="27" valign="middle"><strong>Company</strong></td>
        <td><span style="padding:0">
			<?php
				if(strtolower(getMyCookies("keico_username"))=="everyone"){
					list($cid,$cname)=explode(",",$companyids);
			?> 
					<input type="text" name="companyid" id="companyid" value="<?php echo $cname;?>" size="34" readonly="readonly"/>
			<?php
				}else{
			?>
					  <select name="companyid" id="companyid" onChange="frmEMP.submit();">
					  <?php 
						echo $companyids;
						$comp= explode(",",$companyids);
						$i=0;
						
						if (!empty($companyids)){
							$sqlquery="SELECT * FROM `tbtcompanya` where companyid='$comp[$i]'";
						}else{
							$sqlquery="SELECT * FROM `tbtcompanya`";
							?><option value="" >*</option><?php
						}
						
						$Rquery=sql_query($sqlquery);
						while($data=sql_fetch_array($Rquery)){ 
							$compName=$data['companyname'];
							$companys=$data['companyid'].','.$data['companyname'];
							$find=array_search($compName,$ArrComp);
							if($find){
								$ya=(strtolower($companys) == strtolower($companyid))?"selected":"";
								echo "<option value='$companys' $ya> $compName</option>";
							}
						}
					?>
					</select>
			<?php
				}
			?>
        </span></td>
      </tr>
      <tr>
        <td height="27" valign="middle"><strong>Department</strong></td>
        <td>
		<?php
			if(strtolower(getMyCookies("keico_username"))=="everyone"){
		?>
				<input type="text" name="deptid" value="<?php echo $arremp[$empid]['deptid'];?>" readonly="readonly" size="34"/>
		<?php
			}else{
		?>
				<select name="deptid" id="deptid" onChange="frmPayroll.submit();">
				<option value="">*</option>
				<?php 
					$sqlquery="SELECT * FROM `tbtdepta` where `companyid`='$companyid' ";
					$Rquery=sql_query($sqlquery);
					while($data=sql_fetch_array($Rquery)){ 
						$deptName=$data['deptname'];
						$depts=$data['deptid'].','.$data['deptname'];
						$ono=array_search($deptName,$ArrDept);
						if($ono){
							$ya=(strtolower($depts) == strtolower($deptid))?"selected":"";
							echo "<option value='$depts' $ya> ".$data['deptname']."</option>";
						}
					} 
				?>
				</select>
		<?php
			}
		?>
        </td>
      </tr>
      <tr style="display:none">
        <td height="27"><strong>Title</strong></td>
        <td>
          <select name="titleid" id="titleid">
            <option value="">*</option>
            <?php 
			$sqlquery="SELECT * FROM `tbttitlea` where `branchfrid`='$deptid' and `companyid`='$companyid' ";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$titleName=$data['titlename'];
				$titles=$data['titleid'].','.$data['titlename'];
				$iso=array_search($titleName,$ArrTitle);
				if($iso){
					$ya=(strtolower($titles) == strtolower($titleid))?"selected":"";
					echo "<option value='$titles' $ya> ".$data['titlename']."</option>";
				}
			} 
		?>
            </select>
          </td>
      </tr>
      <tr>
        <td height="27" scope="row"><strong>Year</strong></td>
        <td><!--<select class="textbox" name="from_month">
          <?php
			/*for($i=1;$i<=12;$i++){
				if($i==$from_month) $ya="selected"; else $ya="";
				echo "<option value=\"$i\" $ya> ".date('F', mktime(0,0,0,$i,1))."</option>";      
			}*/
		  ?>
        </select class="textbox"> -->
        
        <select class="textbox" name="from_years">
          <?php
	  	for($i=1995;$i<=date("Y") + 1;$i++){
			if($i==$from_years) $ya="selected"; else $ya="";
            echo "<option value=\"$i\" $ya> $i</option>";			
		}
		?>
        </select class="textbox"></td>
      </tr>
      <tr>
        <td height="27" scope="row"><strong>Separator</strong></td>
        <td><select class="textbox" name="separator">
          <?php
		    $myarr=array("," => "Comma ( , )", ";" => "Semicolon ( ; )");
			foreach($myarr as $key => $value){
				if($key == $separator) $ya="selected"; else $ya="";
				echo "<option value=\"".$key."\" $ya> ".$value."</option>";      
			}
		  ?>
        </select class="textbox">
        </td>
      </tr>
      <tr>
        <td height="27" scope="row"><strong>Rectification</strong></td>
        <td>
        	<input type="text" name="rectification" value="<?php echo $rectification; ?>" size="1" style="text-align: right;">
        </td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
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
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS">
        <input type="submit" name="view" id="view" value="Export" onClick="showWait();" class="button_add" />
        <input type="button" name="clear" id="clear" value="Clear" onClick="window.location='<?php echo $uri; ?>?menu=tbpayempbp.php';" class="button_delete" />
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
  
  <div style="color: red; font-weight: bold; font-style: italic; margin-top: 20px;">
  	* When the file storage does not appear, Please turn on your popup browser first.
  </div>
</div>
<?php printListEmpAll("frmPayroll");?>
</form>
<div id="wait" style="position:absolute; display: none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>