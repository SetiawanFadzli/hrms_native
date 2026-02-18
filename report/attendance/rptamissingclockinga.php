<?php
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	include "function_file/function_processa.php";
	getSystem();
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//if (!empty($companyids)){$companyid=$companyids;}
	//===========================
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if ($_POST['preview'] || $_GET['action']=='change'){	
		$empid = str_replace("*", "", $_POST['empid']);
		$firstname = $_POST['name'];
		$deptid =  str_replace("*", "", $_POST['deptid']);
		$titleid =  str_replace("*", "", $_POST['titleid']);	
		$companyid =  str_replace("*", "", $_POST['companyid']);
		$divisionid =  str_replace("*", "", $_POST['divisionid']);	
		$subdeptid =  str_replace("*", "", $_POST['subdeptid']);
		$poolid=	str_replace("*", "", $_POST['poolid']);
		
	
		$datepicker =$_POST['datepicker'];
		$datepicker2 =$_POST['datepicker2'];
		
		$startdate=$datepicker;
		$enddate=$datepicker2;
		
		if($_POST['preview']){
		
		//hapus dulu rptdaily_tsa sesuai yang login
		//$sqlR="DELETE from `rpt_dailytsa` where username='$keico_username'";
		//$RqueryR=sql_query($sqlR);
	//===========================================================================================================================		
			
		if($_POST["rollback"] == "on"):
			ExecuteData("daily");
		endif;		
		
		$sql="SELECT * FROM `rpt_dailytsa` WHERE `username`='$keico_username' and ";
		$sql.="`descr`='Record Not Found' ORDER BY `datem` ASC";
		$exe=sql_query($sql);
		$num=sql_num_rows($exe);
		
		
		echo "<script type=\"text/javascript\">";/*
  		if(!empty($num)){
			echo "var stile = \"top=150, left=250, width=\" + screen.width + \", height=\" + screen.height + \" status=no, menubar=no, toolbar=no scrollbar=no\";	
		
    		window.open('tbalistntfmissingclocka.php', '', stile);";	
		}*/	
		
		echo "window.location='attendance.php?menu=tbalistntfmissingclocka.php';
		</script>";
		exit;	
		}
	}else if($_POST["clear"]){
		$empid = "*";$name = "*";$deptid = "";$titleid = "";$companyid = "";$divisionid = "";$subdeptid="";$poolid="";
	}else{
		$empid = $_POST['empid'];$name = $_POST['name'];$deptid = $_POST['deptid'];$titleid = $_POST['titleid'];	
		$companyid = $_POST['companyid'];$divisionid = $_POST['divisionid'];$subdeptid=$_POST['subdeptid'];$poolid=$_POST['poolid'];
	}
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$page=1;
	}
	
	if(strtolower($keico_username)=="everyone")$empid=getMyCookies("keico_empid");
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	if(empty($empid) || trim($empid)=="*"){ $name="*"; $empid="*";}

	// Pendefinisian tgl
  	if(empty($datepicker)){$datepicker=date("Y-m-d");}
  	if(empty($datepicker2)){$datepicker2=date("Y-m-d");}
	// Akhir Pendefinisian tgl
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	if(empty($empid)){$empid="*";$name="*";} 
	if (!empty($companyids)){$companyid=$companyids;}
?>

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
			alert('Cek date from and date until..'); 
			return false;
		}
		
		return showWait();
	}
	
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
<body id="content" <?php echo $load;?>>
<p class="title_top_content">Missing Clocking Data Report</p>
<form method="POST" action="<?php echo $uri; ?>?menu=rptamissingclockinga.php?&action=change" name="frmTAS">
<div id='container'>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Sorting Method</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="123" height="27"><strong>Employee ID</strong></td>
        <td width="713">
		<?php
			if(strtolower($keico_username) != "everyone"){
		?>
        <input name="empid" type="text" style="background:#FFF" value="<?php echo $empid; ?>" readonly>
        <input type="button" name="searchemp" id="search" value="search" onClick="showFind()">
        <?php
			}else{
		?>
        <input name="empid" type="text" value="<?php echo $empid; ?>" readonly style="background:#FFF">
        <?php
			}
		?>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Name</strong></td>
        <td>
        <input name="name" type="text" id="name" size="37" readonly value="<?php echo $name;?>" style="background:#FFF">
        </td>
      </tr>
       <tr>
        <td height="27" valign="middle"><strong>Company</strong></td>
        <td>
        <select name="companyid" id="companyid" onChange="frmTAS.submit();">
          <?php 
		  	echo $companyids;
			$comp= explode(",",$companyids);
			$i=0;
			
			if (!empty($companyids)){
				$query="SELECT * FROM `tbtcompanya` where companyid='$comp[$i]'";
			}else{
				$query="SELECT * FROM `tbtcompanya`";
				?><option value="" >*</option><?php
			}
			
			$Rquery=sql_query($query);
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
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Division</strong></td>
        <td>
        <select name="divisionid" id="divisionid" onChange="frmTAS.submit();">
        <option value="">*</option>
        <?php 
			$sqlquery="SELECT DISTINCT(`divisionid`), `divisionname` FROM `tbtdivisiona` where 
			`branchfrid`='$companyid'";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$divs=$data['divisionid'].','.$data['divisionname'];
				$ya=(strtolower($divs) == strtolower($divisionid))?"selected":"";
				echo "<option value='$divs' $ya> ".$data['divisionname']."</option>";
			} 
		?>
        </select>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Department</strong></td>
        <td>
        <select name="deptid" id="deptid" onChange="frmTAS.submit();">
        <option value="">*</option>
        <?php 
			$sqlquery="SELECT DISTINCT(`deptid`), `deptname` FROM `tbtdepta` where `branchfrid`='$divisionid' and `companyid`='$companyid'";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$depts=$data['deptid'].','.$data['deptname'];
				$ya=(strtolower($depts) == strtolower($deptid))?"selected":"";
				echo "<option value='$depts' $ya> ".$data['deptname']."</option>";
			} 
		?>
        </select>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Position</strong></td>
        <td>
          <select name="titleid" id="titleid">
            <option value="">*</option>
            <?php 
			$id=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
			$sqlquery="SELECT DISTINCT(`titleid`), `titlename` FROM `tbttitlea` WHERE `companyid`='$id' ORDER BY `titlename` ASC";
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
      <?php 
	        $sqlquery="SELECT * FROM `tbtpoola`";
			$Rquery=sql_query($sqlquery);
			$nums=sql_num_rows($Rquery);
			if($nums > 0){
	  ?>
      <tr>
        <td height="27"><strong>Pool</strong></td>
        <td>
        <select name="titleid" id="titleid">
            <option value="">*</option>
            <?php 
			$id=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
			$sqlquery="SELECT DISTINCT(`titleid`), `titlename` FROM `tbttitlea` WHERE `companyid`='$id' ORDER BY `titlename` ASC";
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
      </tr><?php }?>
     
      <tr>
        <td height="27"><strong>Date</strong></td>
        <td>
        <input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align='top'> 
        &nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp; 
        <input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align='top'>
        </td>
      </tr>
      <tr>
        <td height="27"></td>
        <td><input type="checkbox" name="rollback" id="rollback"/>&nbsp; Rollback Process</td>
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
        <input type="submit" name="preview" id="preview" class="button_add" value="View Data" onClick="return cekDate('datepicker', 'datepicker2');"/ />
        <input type="submit" name="clear" id="clear" class="button_other" value="Clear">
        <input name="tag" type="hidden" id="tag" value="overtimereport">
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</div>
<?php printListEmp("frmTAS");?>
</form>
<div id="wait" style="position:absolute; display: none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
