<?php
	include "function_file/function_paging.php";
	include "function_file/function_getsys.php";
	getSystem();

	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];

	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["findid"];
		$load="onLoad='showFind();'";		
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];
		setAction();
	}
	if($_POST["view"]){
		$datepicker=$_POST["datepicker"];
		$datepicker2=$_POST["datepicker2"];
		$category=$_POST["category"];
		$ownership=$_POST["ownership"];
		$location=$_POST["location"];
		$condition=$_POST["condition"];
		$toolname=$_POST["toolname"];
		
		setMyCookies("datepicker", $datepicker);
		setMyCookies("datepicker2", $datepicker2);
		setMyCookies("category", $category);
		setMyCookies("ownership", $ownership);
		setMyCookies("location", $location);
		setMyCookies("condition", $condition);
		setMyCookies("toolname", $toolname);
		
		if(!empty($datepicker)){
			$WHERE=" `tbequipsubmita`.`returndatepln` >= '$datepicker'";
		}
		
		if(!empty($datepicker2)){
			if(!empty($WHERE)){
				$WHERE.=" and `tbequipsubmita`.`returndatepln` <= '$datepicker2'";
			}else{
				$WHERE.=" `returndatepln` <= '$datepicker2'";
			}
		}

/*		if(!empty($companyids)){
			if(!empty($WHERE)){
				$WHERE.=" and `tbequipment`.`companyid` = '$companyids'";
			}else{
				$WHERE.=" `tbequipment`.`companyid` = '$companyids'";
			}
		}*/

		if(!empty($category)){
			if(!empty($WHERE)){
				$WHERE.=" and `tbequipsubmita`.`category` = '$category'";
			}else{
				$WHERE.=" `category` = '$category'";
			}
		}

		if(!empty($ownership)){
			if(!empty($WHERE)){
				$WHERE.=" and `tbequipsubmita`.`ownership` = '$ownership'";
			}else{
				$WHERE.=" `ownership` = '$ownership'";
			}
		}
		
		if(!empty($location)){
			if(!empty($WHERE)){
				$WHERE.=" and `location` = '$location'";
			}else{
				$WHERE.=" `location` = '$location'";
			}
		}
		
		if(!empty($condition)){
			if(!empty($WHERE)){
				$WHERE.=" and `condition` = '$condition'";
			}else{
				$WHERE.=" `condition` = '$condition'";
			}
		}
		
		if(!empty($toolname)){
			if(!empty($WHERE)){
				$WHERE.=" and `toolname` = '$toolname'";
			}else{
				$WHERE.=" `toolname` = '$toolname'";
			}
		}
		
		getMyCookies("queryemp", $WHERE);
		setMyCookies("queryemp", $WHERE);
		header("location:".$uri."?menu=rptequiprema.php");
		exit;
	}else{
		$category=getMyCookies("category");
		$ownership=getMyCookies("ownership");
		$location=getMyCookies("location");
		$condition=getMyCookies("condition");
		$toolname=getMyCookies("toolname");
	}
	
	clearMyCookies("queryemp");

	if ($datepicker=="") { 
		$datepicker=date("Y-m-d", strtotime($now.'-14 day'));
	 }

	if ($datepicker2=="") { 
		$datepicker2=date("Y-m-d", strtotime($now.'+14 day'));
	 }

	function setAction(){
		global $requestid;global $empid;global $name;global $company;global $division;global $dept;
		global $title;global $position; global $countemp;
		
		$query="select `empid` from `tbempinfa`";		
		$mysql=sql_query($query);
		$countemp=sql_num_rows($mysql);

		$query="select * from `tbempinfa` where `empid`='$empid'";		
		$mysql=sql_query($query);
		$row=sql_fetch_array($mysql);
		$name=$row['firstname'];
		$name.=(!empty($row['midname']))?" ".$row['midname']:"";
		$name.=(!empty($row['lastname']))?" ".$row['lastname']:"";
		$company=$row['companyid'];
		$position=$row['positionid'];
		$division=$row['divisionid'];
		$dept=$row['deptid'];
		$title=$row['titleid'];
	}
	
	$ArrComp=Cek_Access_Comp($keico_username);
	if(empty($empid)){$empid="*";$name="*";} 
	if (!empty($companyids)){$companyid=$companyids;}
	
?>
<html>
<head>
<title>Employee -> Training Report</title>
<?php echo $grabber;?>
<script language="javascript">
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

	function showWait(){
		var wait=document.getElementById("wait").style;
		var content=document.getElementById("content").style;
		var container=document.getElementById("container").style;
		wait.display="block";
		wait.top="75px";
		content.display="none";
		container.display="none";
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
<p class="title_top_content">Reminder Report</p>
<form method="POST" action="<?php echo $uri;?>?menu=rptequipremflra.php" runat="server" name="frmEMP">
<div id='container'>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
      </tr>
<td height="27" valign="middle"><strong>Company</strong></td>
        <td>
		<?php
			if(strtolower(getMyCookies("keico_username"))=="everyone"){
		?>
				<input type="text" name="companyid" id="companyid" value="<?php echo $companyids;?>" readonly="readonly" size="34"/>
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
							echo "<option value='$companys' $ya> $companys</option>";
						}
					}
				?>
				</select>
		<?php
			}
		?>
        </td>
      <tr>
        <td height="27" valign="middle"><strong>Date</strong></td>
        <td><?php
				if(strtolower($keico_username)!="everyone"){
			?>
          <input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
          <img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
          <?php
				}else{
					echo "<input type=\"text\" name=\"datepicker\" size=\"22\" value=\"$datepicker\" style=\"background:#FFF;\" readonly />";
				}
		    ?>
			<strong>to</strong>
          <?php
				if(strtolower($keico_username)!="everyone"){
			?>
          <input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
          <img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top">
          <?php
				}else{
					echo "<input type=\"text\" name=\"datepicker\" size=\"22\" value=\"$datepicker\" style=\"background:#FFF;\" readonly />";
				}
		    ?></td>
      </tr>
      <tr>
        <td width="123" height="27" valign="middle"><strong>Category</strong></td>
        <td width="713">
          <select name="category" id="category">
            <option value="">*</option>
            <?php 
			$sqlquery="SELECT DISTINCT `category` FROM `tbequipment`";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				echo "<option value='".$data['category']."' > ".$data['category']."</option>";
			} 
		?>
            </select>
          </td>
      </tr>
      <tr>
        <td height="27"><strong>Owership</strong></td>
        <td>
        <select name="ownership" id="ownership">
        <option value="">*</option>
        <?php 
			$sqlquery="SELECT DISTINCT `ownership` FROM `tbequipsubmita`";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				echo "<option value='".$data['ownership']."' > ".$data['ownership']."</option>";
			} 
		?>
        </select>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Location</strong></td>
        <td>
        <select name="location" id="location">
        <option value="">*</option>
        <?php 
			$sqlquery="SELECT DISTINCT `location` FROM `tbequipsubmita`";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				echo "<option value='".$data['location']."' > ".$data['location']."</option>";
			} 
		?>
        </select>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Condition</strong></td>
        <td>
        <select name="condition" id="condition">
        <option value="">*</option>
        <?php 
			$sqlquery="SELECT DISTINCT `condition` FROM `tbequipsubmita`";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				echo "<option value='".$data['condition']."' > ".$data['condition']."</option>";
			} 
		?>
        </select>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Tool Name</strong></td>
        <td>
        <select class="textbox" name="toolname" id="toolname">
        <option value="">*</option>
        <?php 
			$sqlquery="SELECT DISTINCT `toolname` FROM `tbequipsubmita`";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				echo "<option value='".$data['toolname']."' > ".$data['toolname']."</option>";
			} 
		?>
        </select>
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
        <input type="submit" name="view" id="view" class="button_add" value="View Report" onClick="showWait();" />
        <input type="button" name="clear" id="clear" class="button_other" value="Clear" onClick="frmEMP.action='<?php echo $uri; ?>?menu=rptequipremflra.php';frmEMP.submit();">
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</div>
<?php printListEmp("frmEMP");?>
</form>
<div id="wait" style="position:absolute; display: none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>