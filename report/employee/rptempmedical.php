<?php
	include "function_file/function_paging.php";
	include "function_file/function_getsys.php";
	
	getSystem();
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));
	$ARR_COMP=Cek_Access_Comp($keico_username);
	$ARR_DIV=Cek_Access_Div($keico_username);
	$ARR_DPT=Cek_Access_Dept($keico_username);
			
	
	if($_POST["view"] || $_GET['action']=='change'){	
		$companyid=$_POST["companyid"];
	    $divisionid = $_POST["divisionid"];
		$year=$_POST["year"];
		$deptid = $_POST["deptid"];

	}
		if($_POST['view']){
			
			$where="";
			if(!empty($companyid)){
			   if(!empty($where))$where.=" and ";
			   $where.="`tbempinfa`.`companyid` ='".$companyid."'";	
			}
			if(!empty($divisionid)){
			   if(!empty($where))$where.=" and ";
			   $where.=" `tbempinfa`.`divisionid` ='".$divisionid."'";
					
			}
			if(!empty($deptid)){
			   if(!empty($where))$where.=" and ";
			   $where.=" `tbempinfa`.`deptid` ='".$deptid."'";
			   $dep=explode(",",$deptid);	
			}
			if(!empty($year)){
			   if(!empty($where))$where.=" and ";
			   $where.="`tbempmedicalcheck`.`year`='$year'";	
			}

			setMyCookies("Query_Cek", $where);
			setMyCookies("Tahun_Cek", $year);
			if ($_POST['view']){echo "<script language='javascript'>window.location='".$uri."?menu=rptempmedicalrpt.php'</script>";}
			
			
			
	}

	clearMyCookies("Query_Cek");
	clearMyCookies("Tahun_Cek");
	
	if(empty($year)){$year=date("Y");}
	if(empty($companyid)){$companyid=$companyids;}
	
  	
	// Akhir pendefinisan
?>
<html>
<head>
<title>Employee -> Medical Check Up Report</title>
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
	function cekDate(varID, varID2){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var el2= document.getElementById(varID2);
		var M= el.value.match(re);
		var M2= el2.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
		if(!M2){alert('Date not valid..'); return false;}
		return compareDate("datepicker", "datepicker2");
	}
	
	function compareDate(varID, varID2){
		if(document.getElementById(varID).value > document.getElementById(varID2).value){
			alert('Cek date loan, receive and payment..'); 
			return false;
		}
		
		return showWait();
	}
</script>
</head>

<body id="content" <?php echo $load;?>>
<p class="title_top_content">Medical Check Up Report</p>
<form method="POST" action="<?php echo $uri;?>?menu=rptempmedical.php&action=change" runat="server" name="frmEMP">
<div id='container'>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Filtering Report</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
      <?php
$com=explode(",",$companyid);

$cek_comp=array_search($com[1],$ARR_COMP);
if($cek_comp){
	$companyid=$companyid;
}else {
	$companyid="";
}
?>
        <td width="123" height="27" valign="middle"><strong>Company</strong></td>
        <td width="713"><input type="text" id="companyid" name="companyid" value="<?php echo $companyid;?>" style="width:255px;"  readonly>
          </td>
      </tr>
      <tr>
        <td height="27"><strong>Division</strong></td>
        <td><select name="divisionid" id="divisionid" onChange="frmEMP.submit();">
          <option value="">*</option>
          <?php 
			$sqlquery="SELECT DISTINCT(`divisionid`), `divisionname` FROM `tbtdivisiona` where 
			`branchfrid`='$companyid'";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$cek_div=array_search($data['divisionname'],$ARR_DIV);
				if($cek_div){
				$divs=$data['divisionid'].','.$data['divisionname'];
				$ya=(strtolower($divs) == strtolower($divisionid))?"selected":"";
				echo "<option value='$divs' $ya> ".$data['divisionname']."</option>";
				}
			} 
		?>
        </select></td>
      </tr>
      <tr>
        <td height="27"><strong>Department</strong></td>
        <td><select name="deptid" id="deptid" onChange="frmEMP.submit();">
          <option value="">*</option>
          <?php 
			$sqlquery="SELECT DISTINCT(`deptid`), `deptname` FROM `tbtdepta` where `branchfrid`='$divisionid' and `companyid`='$companyid'";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
			$cek_dpt=array_search($data['deptname'],$ARR_DPT);
				if($cek_dpt){
					$depts=$data['deptid'].','.$data['deptname'];
					$ya=(strtolower($depts) == strtolower($deptid))?"selected":"";
					echo "<option value='$depts' $ya> ".$data['deptname']."</option>";
				}
			} 
		?>
        </select></td>
      </tr>
      <?php 
	        $sqlquery="SELECT * FROM `tbtsubdepta` where `branchfrid`='$deptid' and `divisionid`='$divisionid' and 
			`companyid`='$companyid'";
			//echo $sqlquery;
			$Rquery=sql_query($sqlquery);
			$nums=sql_num_rows($Rquery);
			if($nums > 0){
	  ?><?php }?>
      
        <tr>
          <td height="27"><strong>Year</strong></td>
          <td>
          
           <select name="year" id="year">
        <?php
		$thisyear=date("Y")+1;
			for($k=2000;$k<=$thisyear;$k++){
				$ya=($k==$year)?"selected":"";
				echo "<option value=\"$k\" $ya>$k</option>";
			}
		?>
           </select>
          </td>
        </tr>
      <!--<tr>
        <td height="27"><strong>Project</strong></td>
        <td>
        <select name="projectid" id="projectid">
        <option value="">*</option>
        <?php 
			$query="select * from `tbtprocntrcta` WHERE `statusid` <> '2,Not Active' order by `projectid` asc";
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
				$projct=$r['projectid'];
				$ya=(strtolower($projct) == strtolower($projectid))?"selected":"";
				echo "<option value='$projct' $ya> $projct</option>";
			}
		?>
        </select>
        </td>
      </tr>-->
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:hidden">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" class="title_in_box2">Control And Information Form</td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS">
        <input type="submit" name="view" id="view" class="button_add" value="View Report" />
        <input type="button" name="clear" id="clear" class="button_other" value="Clear" onClick="frmEMP.action='<?php echo $uri; ?>?menu=rptempmedical.php';frmEMP.submit();">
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
<div id="wait" style="position:absolute; display:none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>