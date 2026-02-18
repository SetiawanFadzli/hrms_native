<?php
	include "function_file/function_paging.php";
	include "function_file/function_getsys.php";

	getSystem();
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];

	//buat dapetin company
	 $companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));
	//============================
	
	$yuid=getMyCookies("keico_empid");
	
	$s="SELECT * FROM `tbempinfa`";
	$q=sql_query($s);
	while($d=sql_fetch_array($q)){
		$arremp[$d['empid']]=array("divisionid"=>$d['divisionid'],"deptid"=>$d['deptid'],"positionid"=>$d['positionid']);
	}
	
	if(@$_POST["view"] || @$_GET["action"] == "change"){
		$companyid=$_POST["companyid"];
		$divisionid=$_POST["divisionid"];
		$deptid=$_POST["deptid"];
		$titleid=$_POST["titleid"];
		$positionid=$_POST["positionid"];
        $month=$_POST["month"];
        $year=$_POST["year"];
        $date=$year . "-" . $month . "-" . $cut1;

		if(!empty($companyids)){
			$companyid = $companyids;
		}		
		
		if(!empty($companyid)){
			if(!empty($WHERE)){
				$WHERE.=" and `companyid` = '$companyid'";
			}else{
				$WHERE.=" `companyid` = '$companyid'";
			}
		}
		
		if(!empty($deptid)){
			if(!empty($WHERE)){
				$WHERE.=" and `deptid` = '$deptid'";
			}else{
				$WHERE.=" `deptid` = '$deptid'";
			}
		}
		
		if(!empty($titleid)){
			if(!empty($WHERE)){
				$WHERE.=" and `titleid` = '$titleid'";
			}else{
				$WHERE.=" `titleid` = '$titleid'";
			}
		}
		
		if(!empty($positionid)){
			if(!empty($WHERE)){
				$WHERE.=" and `positionid` = '$positionid'";
			}else{
				$WHERE.=" `positionid` = '$positionid'";
			}
		}

        if(!empty($WHERE)) $WHERE.=" and ";
		$WHERE.="`tbempinfa`.`resigndate` >=  '$datet'";

		if($_POST['view']){
			setMyCookies("queryemp", $WHERE);
		
			header("location:".$uri."?menu=rptempactivearpt.php");
			exit;
		}
	}
	
	clearMyCookies("queryemp");
?>
<html>
<head>
<title>Employee -> Active Report</title>
<?php echo $grabber;?>
<script language="javascript" type="text/javascript">
	$(function() {
		$( "#datet" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datet" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datet21" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datet2" ).datepicker( "option", "showAnim", "slideDown" );
	});
	
	function cekDate(varID){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
	}
	function showWait(){
		var wait=document.getElementById("wait").style;
		var content=document.getElementById("content").style;
		var container=document.getElementById("container").style;
		wait.visibility="block";
		wait.top="75px";
		content.display="none";
		container.display="none";
	}
	
	function showDefault(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP").style.display="none";	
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
<p class="title_top_content">Active Report</p>
<form method="POST" action="<?php echo $uri;?>?menu=rptempactivea.php&action=change" runat="server" name="frmEMP">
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
                $comp= explode(",", $companyids);
                $sqlquery="SELECT * FROM `tbtcompanya` where companyid='" . $comp[0] . "'";
                $Rquery=sql_query($sqlquery);
                while($data=sql_fetch_array($Rquery)){
                    $company=$data['companyid'] . ',' . $data['companyname'];
                    $ya=(strtolower($company) == strtolower($companyids))? " selected": "";
                    echo "<option value='$companys'{$ya}>$company</option>";
                }
            ?>
            </select>
		<?php
			}
		?>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Division</strong></td>
        <td>
		<?php
			if(strtolower(getMyCookies("keico_username"))=="everyone"){
		?>
            <input type="text" name="divisionid" id="divisionid" value="<?php echo $arremp[$empid]["divisionid"];?>" readonly="readonly" size="34" />
		<?php
			}else{
		?>
            <select name="divisionid" id="divisionid" onChange="frmEMP.submit();">
                <option value="">*</option>
                <?php
                $sqlquery="SELECT * FROM `tbtdivisiona` where `branchfrid`='$companyids'";
                $Rquery=sql_query($sqlquery);
                while($data=sql_fetch_array($Rquery)){
                    $key=$data['divisionid'] . ',' . $data['divisionname'];

                    $ya=(strtolower($key) == strtolower($divisionid))? " selected": "";

                    echo "<option value='$key'{$ya}>$key</option>";
                }
                ?>
            </select>
		<?php
			}
		?>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Department</strong></td>
        <td>
		<?php
			if(strtolower(getMyCookies("keico_username"))=="everyone"){
		?>
				<input type="text" name="deptid" id="deptid" value="<?php echo $arremp[$empid]["deptid"];?>" readonly="readonly" size="34"/>
		<?php
			}else{
		?>	
				<select name="deptid" id="deptid" onChange="frmEMP.submit();">
				<option value="">*</option>
				<?php 
					$sqlquery="SELECT * FROM `tbtdepta` where `branchfrid`='$divisionid' and `companyid`='$companyids' ";
					$Rquery=sql_query($sqlquery);
					while($data=sql_fetch_array($Rquery)){
                        $key=$data['deptid'] . ',' . $data['deptname'];

                        $ya=(strtolower($key) == strtolower($deptid))? " selected": "";

                        echo "<option value='$key'{$ya}>$key</option>";
					} 
				?>
				</select>
		<?php
			}
		?>	
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Position</strong></td>
        <td>
		<?php
			if(strtolower(getMyCookies("keico_username"))=="everyone"){
		?>
				<input type="text" name="titleid" id="titleid" value="<?php echo $arremp[$empid]["positionid"];?>" readonly="readonly" size="34"/>
		<?php
			}else{
		?>
                <select name="titleid" id="titleid">
                    <option value="">*</option>
                    <?php
                    $sqlquery="SELECT * FROM `tbtpositiona` WHERE `companyid`='$companyids' ORDER BY `positionid` ASC";
                    $Rquery=sql_query($sqlquery);
                    while($data=sql_fetch_array($Rquery)){
                        $key=$data['positionid'] . ',' . $data['descr'];
                        $ya=(strtolower($key) == strtolower($titleid))? " selected": "";
                        echo "<option value='$key'{$ya}>$key</option>";
                    }
                    ?>
                </select>
		<?php
			}
		?>
        </td>
      </tr>
      <tr>
        <td height="25"><strong>Date</strong></td>
        <td>
            <select name="month">
            <?php
            $month=$month == ""? date("m") + 0: $month;
            for($i=1; $i <= 12; $i++){
                $d=sprintf("%02d", $i);
                $m=date("F", mktime(0, 0, 0, $i, 1, 1980));

                $ya=$i == $month? " selected": "";

                echo "<option value=\"$i\"{$ya}>$m</option>";
            }
            ?>
            </select>
            <select name="year">
                <?php
                $year=$year == ""? date("Y") + 0: $year;
                for($i=1980; $i <= date("Y") + 3; $i++){
                    $ya=$i == $year? " selected": "";

                    echo "<option value=\"$i\"{$ya}>$i</option>";
                }
                ?>
            </select>
        </td>
      </tr>
      <tr>
        <td height="37" colspan="2"></td>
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
        <input type="reset" name="rest" id="reset" class="button_other" value="Clear" /></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</div>
<?php printListEmp("frmEMP");?>
</form>
<div id="wait" style="position:absolute; display:none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>