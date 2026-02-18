<?php
	include "function_file/function_paging.php";
	include "function_file/function_getsys.php";
	include "function_file/function_cookies.php";
	getSystem();
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================	
	
	if($_POST["view"]){		
		$companyid=$_POST["companyid"];
		$dept=$_POST["deptid"];
		$year=$_POST['year'];
		setMyCookies("companyid", $companyid);
		setMyCookies("criteria", "salary graph");
		//setMyCookies("dept", $dept);
		setMyCookies("year", $year);
		header("location:".$uri."?menu=graphsalaryagrp.php&department=$dept");
		
	}else if($_GET['action']=="change"){
		$empid=$_GET["empid"];	
		$deptid=str_replace("*","",$_POST["deptid"]);
	}
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	if (!empty($companyids)){$companyid=$companyids;}
?>
<html>
<head>
<title>Employee -> Language Report</title>
<?php echo $grabber; ?>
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
		wait.visibility="visible";
		wait.top="75px";
		content.visibility="hidden";
		container.visibility="hidden";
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
</head><body id="content" <?php echo $load;?>>
<p class="title_top_content">Salary Graphic</p>
<form method="POST" action="<?php echo $uri;?>?menu=graphsalarya.php&action=change" runat="server" name="frmEMP">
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
        <td width="123" height="27"><strong>Company</strong></td>
        <td width="713">
			<?php
				if(strtolower(getMyCookies("keico_username"))=="everyone"){
			?>
					<input type="text" name="companyid" id="companyid" value="<?php echo $companyids;?>" readonly="readonly" size="34"/>
			<?php
				}else{
			?>
					<select name="companyid" id="companyid" onChange="frmPayroll.submit();">
					  <?php 
						$comp= explode(",",$companyids);
						$i=0;
						
						if (!empty($companyid)){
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
		</td>
      </tr>
      <tr>
        <td height="27"><strong>Department</strong></td>
        <td><select name="deptid" id="deptid" onChange="frmPayroll.submit();">
        <option value="">*</option>
        <?php 
			$sqlquery="SELECT * FROM `tbtdepta` where `companyid`='$companyid'";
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
        </select></td>
      </tr>
      <tr>
        <td height="27" valign="middle"><strong>Year</strong></td>
        <td><select name="year" id="year">
          <?php 
		  	//dapatkan minimum tahun masuk
		  	$query="select min(hiredate) as tahunmin from `tbempinfa`";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			if ($r){
				$min_thn=substr($r['tahunmin'],0,4);
			}
		  	$max_thn=date('Y');
		  
			for($i=$min_thn;$i<=$max_thn;$i++){	
				if($i==date('Y')) $ya="selected"; else $ya="";
				echo "<option value='$i' $ya> $i</option>";
			}
		?>
        </select></td>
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
        <input type="button" name="clear" id="clear" class="button_other" value="Clear" onClick="frmEMP.action='rptemplanguagea.php'; frmEMP.submit();">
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
<div id="wait" style="position:absolute; visibility:hidden; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>