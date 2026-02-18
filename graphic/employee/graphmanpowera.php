<?php
	include "function_file/function_getsys.php";
	//require "function_file/function_CekAccess.php";

	getSystem();
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($_POST["view"]){		
		$companyid=$_POST["companyid"];
		$criteria=$_POST["criteria"];
		$datepicker=$_POST["datepicker"];
		$datepicker2=$_POST["datepicker2"];
		
		setMyCookies("companyid", $companyid);
		setMyCookies("criteria", $criteria);
		
		
		header("location:".$uri."?menu=graphmanpoweragrp.php&startdate=$datepicker&enddate=$datepicker2");
	}
	
	// Pendefinisian tgl
	$dtinc=(date("d") > $cut1)?0:1;
	$ArrComp=Cek_Access_Comp($keico_username);
  	if(empty($datepicker)){$datepicker=date("Y-m-d", mktime(0, 0, 0, date("m") - $dtinc, $cut1, date("Y")));}
  	if(empty($datepicker2)){$datepicker2=date("Y-m-d", mktime(0, 0, 0, date("m") + (1 - $dtinc), $cut2, date("Y")));}

	// Akhir pendefinisan
?>
<html>
<head>
<title>Employee -> Language Report</title>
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
<p class="title_top_content">Manpower Graphic</p>
<form method="POST" action="<?php echo $uri;?>?menu=graphmanpowera.php" runat="server" name="frmEMP">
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
					<input type="text" name="companyid" id="companyid" value="<?php echo $companyids;?>" size="34" readonly="readonly"/>
			<?php
				}else{
			?>
					<select name="companyid" id="companyid">
					  <?php 
						//echo $companyids;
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
								echo "<option value='$companys' $ya>$compName</option>";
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
        <td height="27"><strong>Criteria</strong></td>
        <td><select name="criteria" id="criteria">
          <option value="Division">Division</option>
          <option value="Department">Department</option>
          <option value="Title">Title</option>
          <option value="Education">Education</option>
          <option value="Gender">Gender</option>
        </select></td>
      </tr>
      <tr>
        <td height="27" valign="middle" style="visibility:hidden"><strong>Periode</strong></td>
        <td style="visibility:hidden"><input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();">
          <img src="image/iconCalendar.gif" alt="" width="20" height="20" align='top' onClick="document.getElementById('datepicker').focus();" onMouseOver="this.style.cursor='pointer'"> &nbsp;&nbsp;&nbsp;<strong>To</strong> &nbsp;&nbsp;&nbsp;
          <input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();">
          <img src="image/iconCalendar.gif" alt="" width="20" height="20" align='top' onClick="document.getElementById('datepicker2').focus();" onMouseOver="this.style.cursor='pointer'"></td>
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
        <input type="submit" name="view" id="view" value="  View Report  " onClick="showWait();" class="button_add" />
        <input type="button" name="clear" id="clear" value="   clear   " onClick="frmEMP.action='<?php echo $uri;?>?menu=graphmanpowera.php';frmEMP.submit();" class="button_other">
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