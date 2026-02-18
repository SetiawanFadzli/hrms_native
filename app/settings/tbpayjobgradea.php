<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	getSystem();
	
	
	$valuemenu="tbpaylistjobgradea.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Table JobGrade";
	$catcode=$_GET['id'];
	//echo $gradeid;
	if($arrmenuread[$fndmenu]!="c"){header("location:".$_SERVER["PHP_SELF"]."?menu=tbpaylistjobgradea.php");exit();}
	
	if($_POST["save"]){
		$catcode=$_POST['catcode'];
		$catname=$_POST['catname'];
		$gramem=$_POST['gramem'];
		//$currname=$_POST['currname'];
		save();
		
	}else{
		if (empty($catcode)){
				$catcode = getMyCookies("gradedatts");
			}
		$sqlquery="SELECT * FROM `tbpayjobgradea` WHERE `catcode`='$catcode'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){
			$catcode=$data['catcode'];
			$catname=$data['catname'];
			$gramem=$data['gramem'];
		}
	}
	
	function save() {
		global $keico_username;
		global $now;
		global $msg;
		global $gradeid;
		global $gradea;
		global $descr;
		global $updated;
		global $username;
		global $fndmenu;
		global $arrmenuupd;
		global $arrmenuwrt;
		global $hal;
		global $query;
		global $num;
		global $amount;
		
		global $catcode;
		global $catname;
		global $gramem;
		
		
		$amounts=explode(",", $gradea);
		$amount="";
		for($i=0;$i<count($amounts);$i++){
			$amount.=$amounts[$i];
		}
	
		if (getMyCookies("gradedatts")!=""){ 	
		
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$keyid=getMyCookies("gradedatts");
				if(strtolower($keyid) != strtolower($gradeid)) {
					cekID($gradeid);
					if($num > 0) {
						echo "<script language='javascript'>alert('Grade ID has used by another Grade in list..');</script>";
						$msg="Save process fail.. Grade ID has used by another Grade in list..";
						
					}else{
						deleteROW($keyid);
						insertROW();
					}
				}else{					
					deleteROW($keyid);
					insertROW();
				}
				
				$aktif=1;
			}else{
				$msg="You don't have access to update data..";	
				echo "<script language='javascript'>alert('You don`t have access to update data..');</script>";
			}
		}else{  
				
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				cekID($langid);
				if($num > 0) {
					echo "<script language='javascript'>alert('Grade ID has used by another Grade in list..');</script>";
					$msg="Save process fail.. Grade ID has used by another Grade in list..";
				}else{
					
					insertROW();
					$aktif=0;
				}
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
		   
		$hasil=sql_query($query);
		
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $gradeid);
				}else{
					Log_User("Update", $hal, getMyCookies("gradedatts")." => ".$gradeid);
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbpaylistjobgradea.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}
	
	function insertROW(){
		global $keico_username;
		global $now;
		global $msg;
		global $gradeid;
		global $gradea;
		global $descr;
		global $updated;
		global $username;
		global $fndmenu;
		global $arrmenuupd;
		global $arrmenuwrt;
		global $query;
		global $num;
		global $amount;
		global $currname;
		
		global $catcode;
		global $catname;
		global $gramem;
		
		$query="INSERT INTO `tbpayjobgradea` (`catcode`, `catname`, `gramem`,`updated`, `username`) ";
		$query.="VALUES ('$catcode', '$catname','$gramem','$now','$keico_username')";
	}
	
	function deleteROW($id){
		$query="delete from `tbpayjobgradea` where `catcode` = '$id'";
		sql_query($query);
	}
	
	function cekID($id){
		global $num;
		
		$Rquery="select * from `tbpaygradea` where `gradeid` = '$id'";
		$mysql=sql_query($Rquery);
		$num=sql_num_rows($mysql);
	}
?>
<html>
<head>
<title>Payroll -> Grade</title>
<?php echo $grabber; ?>
<script language="javascript">	
	function tanyasave(){
		var frm=document.forms["frmPayroll"];
		var catcode=frm.catcode.value.replace(" ","");
		var catname=frm.catname.value.replace(" ","");
		if (catcode!="" || catname!=""){
			if(confirm("Do yo want to save data ?")){
				return true;
			}else{
				return false;
			}
		}else{			
			alert('Required is empty..');
			return false;
		}
	}
	function pindah1()
	{
		
		var sel_list;

		for (i=0; i<document.frmPayroll.sel.length; i++)
		{
			
			if(document.frmPayroll.sel[i].selected)
			{
				sel_list = sel_list + document.frmPayroll.sel[i].text + "\n";
			}
		}
		document.getElementById("ta").value = sel_list;
	}
	
	
	function pindah2(a)
	{
		document.getElementById("ta").value = "";
	}
	
	
	function show_sel(a){
	  var selected = "";
	  for (var i=0; i<a.options.length; i++){
		if (a.options[i].selected){
		  selected += a.options[i].text + "\n"; 
		}
	  }
	  document.getElementById("ta").value = selected + "\n";
	}
	function show_sel2(a){
	  var selected = "";
	  for (var i=0; i<a.options.length; i++){
		if (a.options[i].selected){
		  selected += a.options[i].text + "\n"; 
		}
	  }
	  document.getElementById("ta2").value = selected;
	}
</script>
</head>

<body>
<p class="title_top_content">Job Grade Category</p>
<form method="POST" name="frmPayroll" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpayjobgradea.php">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="4" class="title_in_box1">Sorting Method</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="113" height="27"><strong><span class="asADS">Category </span>Code</strong></td>
        <td colspan="3">
        <input name="catcode" type="text" id="catcode" value="<?php echo $catcode; ?>"/>
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
        </td>
      </tr>
      <tr>
        <td height="27" valign="top"><strong><span class="asADS">Category </span> Name</strong></td>
        <td colspan="3">
        <input name="catname" type="text" id="catname" value="<?php echo $catname; ?>"/>
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
        </td>
      </tr>
      <tr>
      <td height="27"><strong>Grade Member</strong></td>
          <td width="53"><select name="sel" height="30px" multiple id="lsbox" style="height:auto; width:100px" <?php echo $styleprovider;?> ondblclick="show_sel(this)">
            <?php
			$query="select * from `tbpaygradea`";
			$mys=sql_query($query);
			while ($r=sql_fetch_array($mys)){
				echo "<option value=\"".$r['gradeid']."\" $ya> ".$r['descr']."</option>";
			}
		?>
          </select>
          </td>
          <td width="46">
            <input type="button" value=">>" onClick="pindah1()">
            <input type="button" value="<<" onClick="pindah2()">
           </td>
           <td width="612">
            <textarea cols="30" rows="3" readonly id="ta" name="gramem"><?php echo $gramem;?>
            </textarea></td>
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
          <th height="5" class="asADS" scope="row"></th>
        </tr>
        <tr>
          <td class="asADS">
            <input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave()">
            <input type="submit" name="reload" class="button_other" value="Reload">
            <input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpaylistjobgradea.php'">
            <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
            <span style="color:#F00000;font-weight:bold"><br /><br />
              &nbsp;&nbsp;&nbsp;* = Required</span>
          </td>
        </tr>
        <tr>
          <th height="5" class="asADS" scope="row"></th>
        </tr>
      </table>
    </div>
</form>
</body>
</html>

