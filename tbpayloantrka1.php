<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	getSystem();

	$valuemenu="tbpayloantrka.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Payroll Loan Transaction";	
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	function HakAccess($id){  
		global $access; 
		global $keico_username;
	
		$query="select * from `hr_sec`.`tbsecusernamea` where `username`='".$keico_username."'";
		$mysql=@mysql_query($query);
		$r=@mysql_fetch_array($mysql);
		$secure=$r["grpcompaccessa"];
		if(strtolower($secure) == "admin"){
			$access=1;
		}else{
			$query="select * from `hr_emp`.`tbempinfa` where `empid`='$id'";
			$mysql=@mysql_query($query);
			$r=@mysql_fetch_array($mysql);
			$mycomp=@explode(",", $r['companyid']);
			$mydiv=@explode(",", $r['divisionid']);
			$mytitle=@explode(",", $r['titleid']);
			$mydept=@explode(",", $r['deptid']);
			$positions=@explode(",", $r['positionid']);
			$position=$positions[1];
			
			$SQL="select * from `hr_sec`.`tbsecusernamea` inner join `hr_sec`.`tbseccompaccessa` on ";
			$SQL.="`hr_sec`.`tbsecusernamea`.`grpcompaccessa` = `hr_sec`.`tbseccompaccessa`.`grpcompaccessa` where ";
			$SQL.="`hr_sec`.`tbsecusernamea`.`username` = '$keico_username'";
			
			$company=array();
			$n=0;
			$query=$SQL." and `hr_sec`.`tbseccompaccessa`.`sectionstatus`='company'";
			$mysql=@mysql_query($query);
			while($r=@mysql_fetch_array($mysql)){
				$n++;
				$company[$n]=$r['sectionname'];
			}
				
			$division=array();
			$n=0;
			$query=$SQL." and `hr_sec`.`tbseccompaccessa`.`sectionstatus`='division'";
			$mysql=@mysql_query($query);
			while($r=@mysql_fetch_array($mysql)){
				$n++;
				$division[$n]=$r['sectionname'];
			}
					
			$dept=array();
			$n=0;
			$query=$SQL." and `hr_sec`.`tbseccompaccessa`.`sectionstatus`='dept'";
			$mysql=@mysql_query($query);
			while($r=@mysql_fetch_array($mysql)){
				$n++;
				$dept[$n]=$r['sectionname'];
			}
				
			$title=array();
			$n=0;
			$query=$SQL." and `hr_sec`.`tbseccompaccessa`.`sectionstatus`='title'";
			$mysql=@mysql_query($query);
			while($r=@mysql_fetch_array($mysql)){
				$n++;
				$title[$n]=$r['sectionname'];
			}
			
			$fndcompany=intval(array_search($mycomp[1],$company));
			if($fndcompany==0 || empty($fndcompany)){
				$access=0;
			}else{
				if(strtolower($position)=="director"){
					$access=1;
				}else{
					$fnddivision=array_search($mydiv[1],$division);			
					if($fnddivision==0 || empty($fnddivision)){
						$access=0;
					}else{
						if (strtolower($position)=="head division"){
							$access=1;
						}else{
							$fnddept=array_search($mydept[1],$dept);
							if($fnddept==0 || empty($fnddept)){
								$access=0;
							}else{
								if (strtolower($position)=="head department" || strtolower($position)=="manager" || strtolower($position)=="project manager" || strtolower($position)=="commissioning site leader" || strtolower($position)=="superintendent" || strtolower($position)=="supervisor"){
									$access=1;
								}else{
									$fndtitle=array_search($mytitle[1],$title);
									if($fndtitle==0 || empty($fndtitle)){
										$access=0;
									}else{
										$access=1;
									} // end if fndtitle
								}
							} // end if fnddept
						}
					} // end if fnddivision
				}
			} // end if fndcompany
		}		
	}
	
	$from_month=(!empty($_POST["from_month"]))?$_POST["from_month"]:date("m");
	$from_years=(!empty($_POST["from_years"]))?$_POST["from_years"]:date("Y");
	$dt=$from_years."-".$from_month."-$cut2";
	
	if($_POST["view"]){
		$process=array();
		$datepay=array();
		$idemp=array();
		$payment=array();
		$letternum=array();
		$typeloan=array();
		$installment=array();
		$descr=array();
		$noactive=array();
		$readonly=array();
					
		$no=0;
		
		$sql="select distinct(`empid`) from `hr_pay`.`tbpayloanorda` order by `empid` asc";
		$exe=@mysql_query($sql);
		while($rexe=@mysql_fetch_array($exe)){
			$dt2=$rexe['dtstartpay'];
			$id=$rexe['empid'];
			
			$query="select * from `hr_pay`.`tbpayloanorda` where `empid`='$id' and `dtstartpay` between '$dt2' and '$dt' order by `empid` asc";			
			$mysql=@mysql_query($query);
			while($r=@mysql_fetch_array($mysql)){			
				$during=intval($r['installment']);
				$datefr=$r['dtstartpay'];
				$empid=$r['empid']; 
				$letternum=$r['letternum'];
				$loantype=$r['loantype'];
						
				$y=substr($r['dtstartpay'], 0, 4);
				$m=substr($r['dtstartpay'], 5, 2);
				$d=substr($r['dtstartpay'], 8, 2);
				$datetl=date("Y-m-d", mktime(0, 0, 0, $m + $during-1, $cut1, $y));
						
				HakAccess($empid);
				
				if($access==1){
					if($dt >= $datefr && $dt <= $datetl){
						$cekvalid=1;
					}else{
						$cekvalid=1;
						
						$query2="select * from `hr_pay`.`tbpayloantrka` where `empid` = '$empid' and `letternum` = ";
						$query2.="'$letternum' and `loantype` = '$loantype' and `processed`='c' order by `dtofpay` desc";
						$mysql2=@mysql_query($query2);
						while($r2=@mysql_fetch_array($mysql2)){
							if(($during < intval($r2['payseq']) + 1) && ($r2['dtofpay'] < $dt)){
								$cekvalid=0;	
								break;
							}
						}
					}
				}else{
					$access=0;	
				}
						
				if($cekvalid == 1){
					$no++;
							
					$query2="select * from `hr_pay`.`tbpayloantrka` where `empid` = '$empid' and `letternum` = ";
					$query2.="'$letternum' and `loantype` = '$loantype' and `processed` = 'c' and `dtofpay` >= '$dt'";
					$mysql2=@mysql_query($query2);
					$r2=@mysql_fetch_array($mysql2);
					if($r2){
						$noactive[$no]=1;
					}else if(substr($dt, 0, 7) < date("Y-m")){
						$noactive[$no]=1;
					}else{
						$noactive[$no]=0;
					}			
					
					$query2="select * from `hr_pay`.`tbpayloantrka` where `empid` = '$empid' and `letternum` = ";
					$query2.="'$letternum' and `processed` = 'c' and `loantype` = '$loantype' and `dtofpay` = '$dt'";
					$mysql2=@mysql_query($query2);
					$r2=@mysql_fetch_array($mysql2);
					if($r2){
						$process[$no]=(strtolower($r2['processed']) == "c")?"c":"u";
						$percent=round((floatval(decrypt($r['totalloan'])) * intval($r['interest'])) / 100);
						$datepay[$no]=$dt;
						$idemp[$no]=$empid;
						$readonly[$no]=1;
								
						$query3="select * from `hr_emp`.`tbempinfa` where `empid` = '$empid'";
						$mysql3=@mysql_query($query3);
						$r3=@mysql_fetch_array($mysql3);
						$name[$no]=$r3['firstname'];
						$name[$no].=(!empty($r3['midname']))?" ".$r3['midname']:"";
						$name[$no].=(!empty($r3['lastname']))?" ".$r3['lastname']:"";
								
						if(floatval(decrypt($r['totalloan'])) == 0 || $during == 0){
							$payment[$no]=0;
						}else{
							$payment[$no]=(floatval(decrypt($r['totalloan'])) + $percent) / intval($during);
							$payment[$no]=number_format($payment[$no], 0, ".", ",");
						}
													
						$numletter[$no]=$letternum;
						$typeloan[$no]=$loantype;
						$installment[$no]=intval($r2['payseq']);
						$descr[$no]=$r2['descr'];
					}else{				
						$percent=round((floatval(decrypt($r['totalloan'])) * intval($r['interest'])) / 100);
						$datepay[$no]=$dt;
						$idemp[$no]=$empid;
								
						$query3="select * from `hr_emp`.`tbempinfa` where `empid` = '$empid'";
						$mysql3=@mysql_query($query3);
						$r3=@mysql_fetch_array($mysql3);
						$name[$no]=$r3['firstname'];
						$name[$no].=(!empty($r3['midname']))?" ".$r3['midname']:"";
						$name[$no].=(!empty($r3['lastname']))?" ".$r3['lastname']:"";
								
						if(floatval(decrypt($r['totalloan'])) == 0 || $during == 0){
							$payment[$no]=0;
						}else{
							$payment[$no]=round((floatval(decrypt($r['totalloan'])) + $percent) / intval($during));
							$payment[$no]=number_format($payment[$no], 0, ".", ",");
						}
								
						$numletter[$no]=$letternum;
						$typeloan[$no]=$loantype;
								
						$query2="select * from `hr_pay`.`tbpayloantrka` where `empid` = '$empid' and `letternum` = ";
						$query2.="'$letternum' and `loantype` = '$loantype' and `dtofpay` <= '$dt' order by `dtofpay` desc";
						$mysql2=@mysql_query($query2);
						$r2=@mysql_fetch_array($mysql2);
						if($r2){
							if(strtolower($r2['processed']) == 'c')
								$installment[$no]=intval($r2['payseq']) + 1;
							else
								$installment[$no]=intval($r2['payseq']);
						}else{
							$installment[$no]=1;
						}					
								
						$query2="select * from `hr_pay`.`tbpayloantrka` where `empid` = '$empid' and `letternum` = ";
						$query2.="'$letternum' and `loantype` = '$loantype' and `dtofpay` = '$dt' order by `dtofpay` desc";
						$mysql2=@mysql_query($query2);
						$r2=@mysql_fetch_array($mysql2);
						$descr[$no]=$r2['descr'];
					}
				}
			}
		}
	}else if($_POST["process"]){
		$no=$_POST["no"];
		for ($i=1;$i<=$no;$i++){
			if($_POST["cekpro".$i]=='c'){
				$processs=$_POST["cekpro".$i];
			}else{
				$processs=($_POST["process".$i] == "on")?"c":"u";
			}
			
			if(strtolower($processs)=="c") {
				$noactive[$i]=1;
				$readonlys=1; 
			}else{
				$noactive[$i]=0;
				$readonlys=0; 
			}
			
			$datepays=$_POST["datepay".$i];	$empids=$_POST["empid".$i];	$payments=$_POST["payment".$i];
			$letternums=$_POST["numletter".$i];	$loantypes=$_POST["loantype".$i]; $installments=$_POST["installment".$i];
			$descrs=$_POST["descr".$i];	$names=$_POST["name".$i]; $noactives=$_POST["noactive".$i];
			
			$paymentss=@explode(",", $payments);
			$pymnt="";
			for($j=0; $j<count($paymentss); $j++){
				$pymnt.=$paymentss[$j];
			}
			
			$payments=encrypt($pymnt);
			$paymentss=number_format(floatval($pymnt), 0, ".", ",");
			
			$query="select * from `hr_pay`.`tbpayloantrka` where `empid`='$empids' and `loantype`='$loantypes' and ";
			$query.="`letternum`='$letternums' and `dtofpay`='$datepays'";
			$mysql=@mysql_query($query);
			$r=@mysql_fetch_array($mysql);
			if(!$r){
				if((!empty($descrs) && strtolower($processs) != 'c') || strtolower($processs) == 'c'){
					$query="insert into `hr_pay`.`tbpayloantrka` (`empid`, `name`, `letternum`, `loantype`, `dtofpay`, ";
					$query.="`payamnt`, `payseq`, `descr`, `processed`, `username`, `updated`) values ('$empids', '$names', ";
					$query.="'$letternums', '$loantypes', '$datepays', '$payments', '$installments', '$descrs', '$processs', ";
					$query.="'$keico_username', '$now')";
					
					@mysql_query($query);
				}
			}else{
				$query="update `hr_pay`.`tbpayloantrka` set `empid`='$empids', `name`='$names', `letternum`='$letternums', ";
				$query.="`loantype`='$loantypes', `dtofpay`='$datepays', `payamnt`='$payments', `payseq`='$installments', ";
				$query.="`descr`='$descrs', `processed`='$processs', `username`='$keico_username', `updated`='$now' where ";
				$query.="`empid`='$empids' and `loantype`='$loantypes' and `letternum`='$letternums' and `dtofpay`='$datepays'";
				
				@mysql_query($query);
			}
			
			$process[$i]=$processs;$datepay[$i]=$datepays;$idemp[$i]=$empids;$payment[$i]=$paymentss;
			$numletter[$i]=$letternums;$typeloan[$i]=$loantypes;$installment[$i]=$installments;
			$descr[$i]=$descrs;$readonly[$i]=$readonlys;$name[$i]=$names;
		}
		
		$msg="Has been process...";
	}
?>
<html>
<head>
<title>Benefit -> Monthly Loan Transaction</title>
<link type="text/css" media="screen" rel="stylesheet" href="style/style.css" />
<script language="javascript">
function checkAll(){
	varCount=parseInt(document.getElementById("no").value);
	
	for (i=1;i<=varCount;i++){
		var box=document.getElementById("process"+i);
		if (box != null){
			document.getElementById("process"+i).checked = true;
		}
	}
}

function uncheckAll(){
	varCount=parseInt(document.getElementById("no").value);
	
	for (i=1;i<=varCount;i++){
		var box=document.getElementById("process"+i);
		if (box != null){
			document.getElementById("process"+i).checked = false;
		}
	}
}
</script>
</head>

<body>
<p><span class="organization">Payroll -&gt; Loan Transaction</span></p>
        <form method="POST" action="tbpayloantrka.php" name="frmLoan">
            <table width="930" height="84" border="0">
                <tr>
                    <th valign="top" class="asADS" scope="row"><div style="float:left">Month&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                  <select class="textbox" name="from_month">
                    <?php
						for($i=1;$i<=12;$i++){
							$ya=($from_month + 0 == $i)?"selected":"";
							$month=(strlen($i) == 1)?"0".$i:$i;
							$nmmonth=date("F", mktime(0, 0, 0, $i, 1, 1980));
							echo "<option value='$month' $ya> $nmmonth</option>";
						}
					?>
                  </select class="textbox">
                    <select class="textbox" name="from_years">
                      <?php
						for ($i=1980;$i<=date("Y")+5;$i++)
						{
							$ya=($i == $from_years)?"selected":"";
							echo  "<option value='$i' $ya> $i</option>";
						}
  					    ?>
                  </select class="textbox">
                  &nbsp;&nbsp;&nbsp;
                  <input type="submit" name="view" value="  view  " id="view"/>
                  </div>
                  <div style="float:right; width:500px; color:#000; line-height:18px; color:#F00;">
                  Note :<br />
                  <div style="width:30px; height:18px; float:left;"></div><div style="background:#DFEBFF; width:30px; height:18px; float:left;"></div><div style="height:18px; float:left;"><strong>&nbsp;&nbsp;&nbsp;&nbsp;Locked, but notice can be process if process no checked</strong></div>
                  </div>                  
                  </th>
                </tr>
            </table>
            <div onClick="checkAll()" onMouseOver="this.style.cursor='pointer'" title="Check All" style="float:left; width:100px; text-align:left;">
            <img src='image/check.jpg' width='15' align='top' />&nbsp;&nbsp;Check All
            </div>				
            <div onClick="uncheckAll()" onMouseOver="this.style.cursor='pointer'" title="unCheck All" style="float:left; width:100px;">
            &nbsp;&nbsp;<img src='image/uncheck.gif' width='14' align='top' />&nbsp;&nbsp;UnCheck All
            </div>
            <div style="clear:both"></div>
            <br />
            <div style="max-height:500px;overflow:auto">
          <table border="1" cellspacing="2" cellpadding="2">
          <tr bgcolor="#F3F3F3">
            <td width="35" height="25" align="center" style="padding:0"><strong>No</strong></td>
            <td width="60" align="center" style="padding:0"><strong>Process</strong></td>
            <td width="68"><strong>Date Pay</strong></td>
            <td width="78"><strong>Emp ID</strong></td>
            <td width="128"><strong>Name</strong></td>
            <td width="93"><strong>Letter Number</strong></td>
            <td width="128"><strong>Loan Type</strong></td>
            <td width="78"><strong>Payment</strong></td>
            <td width="68"><strong>Installment</strong></td>
            <td width="163"><strong>Notice</strong></td>
          </tr>
          <?php
		  	for($i=1;$i<=$no;$i++){
		  ?>
          <tr <?php if($noactive[$i]==1){echo "bgcolor='#DFEBFF'";}else{echo "bgcolor='#FFFFFF'";}?>>
            <td height="63" valign="top" style="padding-top:3px"><?php echo $i;?><input name="noactive<?php echo $i;?>" type="hidden" value="<?php echo $noactive[$i];?>"><input name="cekpro<?php echo $i;?>" type="hidden" value="<?php echo $process[$i];?>"><input name="readonly<?php echo $i;?>" type="hidden" value="<?php echo $readonly[$i];?>"></td>
            <td align="center" valign="top" style="padding-top:3px">
            <?php
				if($noactive[$i]==1){
			?>
            <input type="checkbox" name="process" id="process" disabled <?php if(strtolower($process[$i]=='c')){echo "checked";}?>><input name="process<?php echo $i;?>" type="hidden" value="<?php echo $process[$i];?>">
            <?php
				}else{
			?>
            <input type="checkbox" name="process<?php echo $i;?>" id="process<?php echo $i;?>" <?php if(strtolower($process[$i]=='c')){echo "checked";}?>>
            <?php
				}
			?>      
            </td>
            <td valign="top" style="padding:0; padding-top:3px">
            <input name="datepay<?php echo $i;?>" type="text" id="datepay<?php echo $i;?>" size="13" value="<?php echo $datepay[$i];?>" style='background:#FFFFFF' readonly>
            </td>
            <td valign="top" style="padding:0; padding-top:3px">
            <input name="empid<?php echo $i;?>" type="text" id="empid<?php echo $i;?>" size="15" value="<?php echo $idemp[$i];?>" style='background:#FFFFFF' readonly>
            </td>
            <td valign="top" style="padding:0; padding-top:3px">
            <input name="name<?php echo $i;?>" type="text" id="name<?php echo $i;?>" size="25" value="<?php echo $name[$i];?>" style='background:#FFFFFF' readonly>
            </td>
            <td valign="top" style="padding:0; padding-top:3px">
            <input name="numletter<?php echo $i;?>" type="text" id="numletter<?php echo $i;?>" size="18" value="<?php echo $numletter[$i];?>" style='background:#FFFFFF' readonly>
            </td>
            <td valign="top" style="padding:0; padding-top:3px">
            <input name="loantype<?php echo $i;?>" type="text" id="loantype<?php echo $i;?>" size="25" value="<?php echo $typeloan[$i];?>" style='background:#FFFFFF' readonly>
            </td>
            <td valign="top" style="padding:0; padding-top:3px">
            <input name="payment<?php echo $i;?>" type="text" id="payment<?php echo $i;?>" size="15" value="<?php echo $payment[$i];?>" style='background:#FFFFFF; text-align:right;' readonly>
            </td>
            <td valign="top" style="padding:0; padding-top:3px">
            <input name="installment<?php echo $i;?>" type="text" id="installment<?php echo $i;?>" size="13" value="<?php echo $installment[$i];?>" style='background:#FFFFFF; text-align:center' readonly>
            </td>
            <td valign="top" style="padding:0; padding-top:3px">
            <textarea name="descr<?php echo $i;?>" cols="20" rows="2" id="descr<?php echo $i;?>" <?php if ($readonly[$i]==1){echo "style='background:#FFFFFF' readonly";}?> onKeyPress="return NotCharSpecial(event)"><?php echo $descr[$i];?></textarea>
            </td>
          </tr>
          <?php
		  	}
		  ?>
        </table>
        <input name="no" id="no" type="hidden" value="<?php echo $no;?>">
        </div>
        <br />
        <div onClick="checkAll()" onMouseOver="this.style.cursor='pointer'" title="Check All" style="float:left; width:100px; text-align:left;">
		<img src='image/check.jpg' width='15' align='top' />&nbsp;&nbsp;Check All
		</div>				
		<div onClick="uncheckAll()" onMouseOver="this.style.cursor='pointer'" title="unCheck All" style="float:left; width:100px;">
		&nbsp;&nbsp;<img src='image/uncheck.gif' width='14' align='top' />&nbsp;&nbsp;UnCheck All
		</div>
        <br /><br /><br />
        <?php
        	if($no > 0){
		?>
        <input name="process" type="submit" value="   process   " id="process">
        <?php 
			}
			
			if(!empty($msg)){
				echo "&nbsp;&nbsp;&nbsp;&nbsp;<span style='color:#F00;'>$msg</span>";
			}
		?>
        </form>
</body>
</html>