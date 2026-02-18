<?php
if ($viewgraphics==1){

	$name=array("A","A","B","C","D","E","F","G","H");
	$colors = array('AFD8F8','F6BD0F','8BBA00','FF8E46','008E8E','D64646','8E468E','588526','B3AA00','008ED6','9D080D','A186BE','CC6600','FDC689','ABA000','F26D7D','FFF200','0054A6','F7941C','CC3300','006600','663300','6DCFF6'); 

//AWAL DARI PROSES GRAFIK KPI DIVISI*****************************************************************************

  $query="select distinct `divisionid` from `tbempinfa` where `companyid`='$company'";
  //echo $query. "<BR>";
  $mysql=sql_query($query);
  $count_arr_division=0;
  $arr_division=array();
  while($r=sql_fetch_array($mysql)){
	  $count_arr_division++;
	  $arr_division[$count_arr_division]=$r['divisionid'];
	  //echo $arr_division[$count_arr_division];
  }
	  //echo "<BR>";
  
  for ($i_div=1;$i_div<=$count_arr_division;$i_div++) {
	  $division=$arr_division[$i_div];
	  //echo $i."-".$division."<BR>";
	  $div_query="select * from `tbempinfa` where `divisionid`='$division'";
	  //echo $div_query."<BR>";
	  $div_mysql=sql_query($div_query);
	  $emp_count=0;
	  while($r_emp=sql_fetch_array($div_mysql)){
		  $emp_count++;
		  $empid=$r_emp['empid'];
		  //echo $empid."<BR>";

		  //Pencarian Score
		  $y=0;
		  for ($yy=$graphdatepickerYY;$yy<=$graphdatepicker2YY;$yy++) {
			  $y++; $n=0;
			  //$empid="AJ0270.01.12";
			  $query="SELECT * FROM `hr_aprsl`.`tbapr_kpia` WHERE `empid`='$empid' AND substring(assessmentdate,1,4)='$yy' order by `numberapr` asc";
			  $mysql=sql_query($query);
			  while($r=sql_fetch_array($mysql)){
				  $n++;
				  $kpiscore[$y][$n]=explode(",",$r['score']);
				  array_unshift($kpiscore[$y][$n], "0");
				  //if ($y==7){echo "HASIL KPISCORE".$kpiscore[$y][$n][3];}
			  }
		  }
		  //Akhir Pencarian Score
	  
		  $y=0;
		  for ($yy=$graphdatepickerYY;$yy<=$graphdatepicker2YY;$yy++) {
			$y++;
		    $emp_count_division[$y][$i_div]=$emp_count;
			// Ambil dari tabel tbapredita_kpi
			//************************* Belum di filter tahun dan bulan
			$sqlquery="SELECT * FROM `hr_aprsl`.`tbapredita_kpi` WHERE `aprid`='$aprid' order by `numberapr` asc";
			$Rquery=sql_query($sqlquery);
			$counttable=sql_num_rows($Rquery);
			$n=0;
			$ttl_kpivalue[$y]=0;
			$ttl_kpiweight[$y]=0;
			while($data=sql_fetch_array($Rquery)){
			  $n++;
	  
			  $numberapr[$y][$n]=$data['numberapr'];
			  $subweightapr[$y][$n]=$data['subweightapr'];
			  $ttl_kpiweight[$y]+=$subweightapr[$y][$n];
			  $indicatorapr[$y][$n]=$data['indicatorapr'];
			  $arrindicatorapr=explode(",",$data['indicatorapr']);
			  $idkpi[$y][$n]=$arrindicatorapr[0];
			  $namekpi[$y][$n]=$arrindicatorapr[1];
	  
			  $i=0;
			  $ttl_kpisubweight[$y][$n]=0;
			  $ttl_kpiadequacyvalue[$y][$n]=0;
			  $ttl_kpisubvalue[$y][$n]=0;
			  $Tidkpi=$idkpi[$y][$n];
			  
			  //************************* Belum di filter tahun dan bulan
			  $query="select `descrkpi` from `hr_aprsl`.`tbaprkpilista` where `idkpi`='$Tidkpi'";
			  $mysql=sql_query($query);
			  while($r=sql_fetch_array($mysql)){
				  $kpidescr[$n]=$r["descrkpi"];
			  } //from while
	  
			  //************************* Belum di filter tahun dan bulan
			  $query="select * from `hr_aprsl`.`tbaprkpia` where `idkpi`='$Tidkpi' AND substring(datefr,1,4)<='$yy' AND substring(datetl,1,4)>='$yy' order by `numberquest` asc";
			  $mysql=sql_query($query);
			  $countquest[$y][$n]=sql_num_rows($mysql);
			  while($r=sql_fetch_array($mysql)){
				  $i++;
				  $kpiindicator[$y][$n][$i]=$r["kpiindicator"];
				  $kpimainarea[$y][$n][$i]=$r["kpimainarea"];
				  $kpiweight[$y][$n][$i]=$r["kpiweight"];
				  $kpitarget[$y][$n][$i]=$r["kpitarget"];
				  $kpiunit[$y][$n][$i]=$r["kpiunit"];
				  $kpiadequacy[$y][$n][$i]=$r["kpiadequacy"];
				  $ttl_kpisubweight[$y][$n]+=$kpiweight[$y][$n][$i];
				  $kpiscorevalue[$y][$n][$i]=($kpiscore[$y][$n][$i]/$kpitarget[$y][$n][$i])*$kpiweight[$y][$n][$i];
				  $kpiadequacyvalue[$y][$n][$i]=($kpiadequacy[$y][$n][$i]/$kpitarget[$y][$n][$i])*$kpiweight[$y][$n][$i];
				  $ttl_kpisubvalue[$y][$n]+=$kpiscorevalue[$y][$n][$i];
				  $ttl_kpiadequacyvalue[$y][$n]+=$kpiadequacyvalue[$y][$n][$i];
			  } //from while($r=sql_fetch_array($mysql...
			} //from while($data=sql_fetch_array($Rquery)){...
			
			for ($n=1;$n<=$count_arr_division;$n++) {
			  $ttl_kpivalue[$y]+=$ttl_kpisubvalue[$y][$n]*$subweightapr[$y][$n]/$ttl_kpiweight[$y];
			}// for ($n=1;$n<=$count_arr_...
			
			$ttl_kpivalue_division[$y][$i_div]+=$ttl_kpivalue[$y];
			//echo $ttl_kpivalue[$y]."<BR>";
			//echo $yy."<BR>";
		  } //for ($yy=$graphdatepickerYY;$yy<=$graphda...
	  }//while($r_emp=sql_fetch_array...
	  //echo $ttl_kpivalue_division[$y][$i_div]."<BR>";
  }//for ($i_div=1;$i_div<=$...

		for ($i_div=1;$i_div<=$count_arr_division;$i_div++) {
			$y=0;
			for ($yy=$graphdatepickerYY;$yy<=$graphdatepicker2YY;$yy++) {
				$y++;
				$ttl_kpivalue_division[$y][$i_div] = $ttl_kpivalue_division[$y][$i_div] / $emp_count_division[$y][$i_div];
				//echo "Jml : ".$emp_count_division[$y][$i_div]."<BR>";
				//echo $y." ".$ttl_kpivalue_division[$y][$i_div]."<BR>";
			}
			$ttl_kpivalue_company[$y]+=$ttl_kpivalue_division[$y][$i_div];
		}
		
		$ttl_kpivalue_company[$y]=$ttl_kpivalue_company[$y]/($i_div-1);
		  
		  $countyear=$y;

?>

    <table width="958" border="0">
      <tr>
      <td width="363">  
  <p><span id="myChart1Container">Loading FusionCharts!</span>
    <script type="text/javascript">
	$('#myChart1Container').insertFusionCharts({
		swfPath: "Charts/",
		id: "chart1",
		width: "600",
		height: "250",		
		dataFormat: "XMLData",
		wMode: "transparent",
		swpath: "Flash",
		type: "Pie3D",
		type: "Column3D",
		type: "Area2D",
		type: "Line2D",
		type: "Doughnut2D",
		type: "Pie3D",
		data: "<graph caption='Number of Division <?php echo $datepicker2YY;?>' xAxisName='Criteria' yAxisName='Percentase' numberPrefix='' numbersuffix='' enableRotation='0' startingAngle='10' slicingDistance='20'>" +
		<?php 
		$y=$countyear;
		for ($n=1;$n<=$count_arr_division;$n++) { ?>
	"<set name='<?php echo $name[$n]."-".$arr_division[$n]; ?>' value='<?php echo $emp_count_division[$y][$n]; ?>' color='<?php echo $colors[$n+11]; ?>'/>" +
		<?php } ?>
		"</graph>"
	});
	</script>
  </p></td>
    </tr>
</table>

<?php
//AWAL PEMBUATAN GRAFIK KPI ****************************************************************************************
?>

<table width="955" border="0">
  <tr>
    <td align="left" valign="top" bgcolor="#F9F9F9"><left> 1. KEY PERFORMANCE INDICATOR    </left></td>
    </tr>
</table>

  <table width="954" border="0">
    <tr>
    <td width="398" align="left" valign="top">
      <left>
     <p><span id="myChart1Container<?php echo $n; ?>">Loading FusionCharts!</span>
     <script type="text/javascript">
	$('#myChart1Container<?php echo $n; ?>').insertFusionCharts({
		swfPath: "Charts/",
		id: "chart1",
		width: "500",
		height: "300",		
		dataFormat: "XMLData",
		wMode: "transparent",
		swpath: "Flash",
		type: "MSColumn3DLineDY",
		data: "<graph caption='<?php echo "Key Performance Indicator By Division";?>' xAxisName='<?php echo $durationid;?>' PYAxisName='Weight' SYAxisName='Weight' SYAxisMaxValue='110' PYAxisMaxValue='110' showValues='0' numberPrefix='' numberSuffix='' decimalPrecision='0'>" +
   "<categories>" +
	<?php for($y=$graphdatepickerYY;$y<=$graphdatepicker2YY;$y++){?>
      "<category name='<?php echo $y;?>' />" +
	<?php } ?> 
   "</categories>" +
   
    <?php for($n=1;$n<=$count_arr_division;$n++) { ?>
   		"<dataset seriesName='<?php echo $name[$n]."-".$arr_division[$n];?>' color='<?php echo $colors[$n];?>'>" +
		<?php for($y=1;$y<=$countyear;$y++){?>
      		"<set value='<?php echo $ttl_kpivalue_division[$y][$n]?>' />" +
		<?php } ?> 
   		"</dataset>" +
	<?php } ?> 
	
	   "<dataset seriesName='Target' color='<?php echo $colors[$n+1]?>' parentYAxis='S' lineThickness='6'>" +
		<?php for($y=1;$y<=$countyear;$y++){?>
      		"<set value='<?php echo $ttl_kpisubweight[$y][$counttable]?>' />" +
		<?php } ?> 
   		"</dataset>" +
    
   		"<dataset seriesName='Threshold' color='<?php echo $colors[$n+2]?>' parentYAxis='S' lineThickness='6'>" +
		<?php for($y=1;$y<=$countyear;$y++){?>
      		"<set value='<?php echo $ttl_kpiadequacyvalue[$y][$counttable]?>' />" +
		<?php } ?> 
   		"</dataset>" +
"</graph>"
	});

	 </script></p>
      </left></td>
    <td width="546" align="left" valign="middle"><p class="ui-state-error-text">
    
<?php    
//AWAL DARI PROSES GRAFIK KPI DEPARTEMEN *****************************************************************************

  $ttl_kpivalue_division=array();
  $ttl_kpivalue_company=array();
  
  $query="select distinct `deptid` from `tbempinfa` where `companyid`='$company'";
  //echo $query. "<BR>";
  $mysql=sql_query($query);
  $count_arr_division=0;
  $arr_division=array();
  while($r=sql_fetch_array($mysql)){
	  $count_arr_division++;
	  $arr_division[$count_arr_division]=$r['deptid'];
	  //echo $arr_division[$count_arr_division];
  }
	  //echo "<BR>";
  
  for ($i_div=1;$i_div<=$count_arr_division;$i_div++) {
	  $division=$arr_division[$i_div];
	  //echo $i."-".$division."<BR>";
	  $div_query="select * from `tbempinfa` where `deptid`='$division'";
	  //echo $div_query."<BR>";
	  $div_mysql=sql_query($div_query);
	  $emp_count=0;
	  while($r_emp=sql_fetch_array($div_mysql)){
		  $emp_count++;
		  $empid=$r_emp['empid'];
		  //echo $empid."<BR>";

		  //Pencarian Score
		  $y=0;
		  for ($yy=$graphdatepickerYY;$yy<=$graphdatepicker2YY;$yy++) {
			  $y++; $n=0;
			  //$empid="AJ0270.01.12";
			  $query="SELECT * FROM `hr_aprsl`.`tbapr_kpia` WHERE `empid`='$empid' AND substring(assessmentdate,1,4)='$yy' order by `numberapr` asc";
			  $mysql=sql_query($query);
			  while($r=sql_fetch_array($mysql)){
				  $n++;
				  $kpiscore[$y][$n]=explode(",",$r['score']);
				  array_unshift($kpiscore[$y][$n], "0");
				  //if ($y==7){echo "HASIL KPISCORE".$kpiscore[$y][$n][3];}
			  }
		  }
		  //Akhir Pencarian Score
	  
		  $y=0;
		  for ($yy=$graphdatepickerYY;$yy<=$graphdatepicker2YY;$yy++) {
			$y++;
		    $emp_count_division[$y][$i_div]=$emp_count;
			// Ambil dari tabel tbapredita_kpi
			//************************* Belum di filter tahun dan bulan
			$sqlquery="SELECT * FROM `hr_aprsl`.`tbapredita_kpi` WHERE `aprid`='$aprid' order by `numberapr` asc";
			$Rquery=sql_query($sqlquery);
			$counttable=sql_num_rows($Rquery);
			$n=0;
			$ttl_kpivalue[$y]=0;
			$ttl_kpiweight[$y]=0;
			while($data=sql_fetch_array($Rquery)){
			  $n++;
	  
			  $numberapr[$y][$n]=$data['numberapr'];
			  $subweightapr[$y][$n]=$data['subweightapr'];
			  $ttl_kpiweight[$y]+=$subweightapr[$y][$n];
			  $indicatorapr[$y][$n]=$data['indicatorapr'];
			  $arrindicatorapr=explode(",",$data['indicatorapr']);
			  $idkpi[$y][$n]=$arrindicatorapr[0];
			  $namekpi[$y][$n]=$arrindicatorapr[1];
	  
			  $i=0;
			  $ttl_kpisubweight[$y][$n]=0;
			  $ttl_kpiadequacyvalue[$y][$n]=0;
			  $ttl_kpisubvalue[$y][$n]=0;
			  $Tidkpi=$idkpi[$y][$n];
			  
			  //************************* Belum di filter tahun dan bulan
			  $query="select `descrkpi` from `hr_aprsl`.`tbaprkpilista` where `idkpi`='$Tidkpi'";
			  $mysql=sql_query($query);
			  while($r=sql_fetch_array($mysql)){
				  $kpidescr[$n]=$r["descrkpi"];
			  } //from while
	  
			  //************************* Belum di filter tahun dan bulan
			  $query="select * from `hr_aprsl`.`tbaprkpia` where `idkpi`='$Tidkpi' AND substring(datefr,1,4)<='$yy' AND substring(datetl,1,4)>='$yy' order by `numberquest` asc";
			  $mysql=sql_query($query);
			  $countquest[$y][$n]=sql_num_rows($mysql);
			  while($r=sql_fetch_array($mysql)){
				  $i++;
				  $kpiindicator[$y][$n][$i]=$r["kpiindicator"];
				  $kpimainarea[$y][$n][$i]=$r["kpimainarea"];
				  $kpiweight[$y][$n][$i]=$r["kpiweight"];
				  $kpitarget[$y][$n][$i]=$r["kpitarget"];
				  $kpiunit[$y][$n][$i]=$r["kpiunit"];
				  $kpiadequacy[$y][$n][$i]=$r["kpiadequacy"];
				  $ttl_kpisubweight[$y][$n]+=$kpiweight[$y][$n][$i];
				  $kpiscorevalue[$y][$n][$i]=($kpiscore[$y][$n][$i]/$kpitarget[$y][$n][$i])*$kpiweight[$y][$n][$i];
				  $kpiadequacyvalue[$y][$n][$i]=($kpiadequacy[$y][$n][$i]/$kpitarget[$y][$n][$i])*$kpiweight[$y][$n][$i];
				  $ttl_kpisubvalue[$y][$n]+=$kpiscorevalue[$y][$n][$i];
				  $ttl_kpiadequacyvalue[$y][$n]+=$kpiadequacyvalue[$y][$n][$i];
			  } //from while($r=sql_fetch_array($mysql...
			} //from while($data=sql_fetch_array($Rquery)){...
			
			for ($n=1;$n<=$count_arr_division;$n++) {
			  $ttl_kpivalue[$y]+=$ttl_kpisubvalue[$y][$n]*$subweightapr[$y][$n]/$ttl_kpiweight[$y];
			}// for ($n=1;$n<=$count_arr_...
			
			$ttl_kpivalue_division[$y][$i_div]+=$ttl_kpivalue[$y];
			//echo $ttl_kpivalue[$y]."<BR>";
			//echo $yy."<BR>";
		  } //for ($yy=$graphdatepickerYY;$yy<=$graphda...
	  }//while($r_emp=sql_fetch_array...
	  //echo $ttl_kpivalue_division[$y][$i_div]."<BR>";
  }//for ($i_div=1;$i_div<=$...

		for ($i_div=1;$i_div<=$count_arr_division;$i_div++) {
			$y=0;
			for ($yy=$graphdatepickerYY;$yy<=$graphdatepicker2YY;$yy++) {
				$y++;
				$ttl_kpivalue_division[$y][$i_div] = $ttl_kpivalue_division[$y][$i_div] / $emp_count_division[$y][$i_div];
				//echo "Jml : ".$emp_count_division[$y][$i_div]."<BR>";
				//echo $y." ".$ttl_kpivalue_division[$y][$i_div]."<BR>";
			}
			$ttl_kpivalue_company[$y]+=$ttl_kpivalue_division[$y][$i_div];
		}
		
		$ttl_kpivalue_company[$y]=$ttl_kpivalue_company[$y]/($i_div-1);
		  
		  $countyear=$y;

?>

     <p><span id="myChart1Container2<?php echo $n; ?>">Loading FusionCharts!</span>
     <script type="text/javascript">
	$('#myChart1Container2<?php echo $n; ?>').insertFusionCharts({
		swfPath: "Charts/",
		id: "chart1",
		width: "500",
		height: "300",		
		dataFormat: "XMLData",
		wMode: "transparent",
		swpath: "Flash",
		type: "MSColumn3DLineDY",
		data: "<graph caption='<?php echo "Key Performance Indicator By Department";?>' xAxisName='<?php echo $durationid;?>' PYAxisName='Weight' SYAxisName='Weight' SYAxisMaxValue='110' PYAxisMaxValue='110' showValues='0' numberPrefix='' numberSuffix='' decimalPrecision='0'>" +
   "<categories>" +
	<?php for($y=$graphdatepickerYY;$y<=$graphdatepicker2YY;$y++){?>
      "<category name='<?php echo $y;?>' />" +
	<?php } ?> 
   "</categories>" +
   
    <?php for($n=1;$n<=$count_arr_division;$n++) { ?>
   		"<dataset seriesName='<?php echo $name[$n]."-".$arr_division[$n];?>' color='<?php echo $colors[$n+2];?>'>" +
		<?php for($y=1;$y<=$countyear;$y++){?>
      		"<set value='<?php echo $ttl_kpivalue_division[$y][$n]?>' />" +
		<?php } ?> 
   		"</dataset>" +
	<?php } ?> 
	
	   "<dataset seriesName='Target' color='<?php echo $colors[$n+1]?>' parentYAxis='S' lineThickness='6'>" +
		<?php for($y=1;$y<=$countyear;$y++){?>
      		"<set value='<?php echo $ttl_kpisubweight[$y][$counttable]?>' />" +
		<?php } ?> 
   		"</dataset>" +
    
   		"<dataset seriesName='Threshold' color='<?php echo $colors[$n+2]?>' parentYAxis='S' lineThickness='6'>" +
		<?php for($y=1;$y<=$countyear;$y++){?>
      		"<set value='<?php echo $ttl_kpiadequacyvalue[$y][$counttable]?>' />" +
		<?php } ?> 
   		"</dataset>" +
"</graph>"
	});

	 </script></p>
    </p></td>
    </tr>
</table>

<?php  // Ambil dari tabel tbapredita_kpi
	}//if ($viewgraphics==1) 
//AKHIR DARI PROSES GRAFIK KPI *****************************************************************************
?>

<?php

  $ttl_kpivalue_division=array();
  $ttl_kpivalue_company=array();
  
//AWAL DARI PROSES GRAFIK COMPETENCY DIVISI*****************************************************************************
  $query="select distinct `divisionid` from `tbempinfa` where `companyid`='$company'";
  //echo $query. "<BR>";
  $mysql=sql_query($query);
  $count_arr_division=0;
  $arr_division=array();
  while($r=sql_fetch_array($mysql)){
	  $count_arr_division++;
	  $arr_division[$count_arr_division]=$r['divisionid'];
	  //echo $arr_division[$count_arr_division];
  }
	  //echo "<BR>";
  
  for ($i_div=1;$i_div<=$count_arr_division;$i_div++) {
	  $division=$arr_division[$i_div];
	  //echo $i."-".$division."<BR>";
	  $div_query="select * from `tbempinfa` where `divisionid`='$division'";
	  //echo $div_query."<BR>";
	  $div_mysql=sql_query($div_query);
	  $emp_count=0;
	  while($r_emp=sql_fetch_array($div_mysql)){
		  $emp_count++;
		  $empid=$r_emp['empid'];
		  //echo $empid."<BR>";

		  //Pencarian Score
		  $y=0;
		  for ($yy=$graphdatepickerYY;$yy<=$graphdatepicker2YY;$yy++) {
			  $y++; $n=0;
			  $query="SELECT * FROM `hr_aprsl`.`tbapr_compa` WHERE `empid`='$empid' AND substring(assessmentdate,1,4)='$yy' order by `numberapr` asc";
			  $mysql=sql_query($query);
			  while($r=sql_fetch_array($mysql)){
				  $n++;
				  $compscore[$y][$n]=explode(",",$r['score']);
				  array_unshift($compscore[$y][$n], "0");
			  }
		  }
	  
		  //Akhir Pencarian Score
		  $y=0;
		  for ($yy=$graphdatepickerYY;$yy<=$graphdatepicker2YY;$yy++) {
			$y++;
		    $emp_count_division[$y][$i_div]=$emp_count;
			// Ambil dari tabel tbapredita_comp
			//************************* Belum di filter tahun dan bulan
			$sqlquery="SELECT * FROM `hr_aprsl`.`tbapredita_comp` WHERE `aprid`='$aprid' order by `numberapr` asc";
			$Rquery=sql_query($sqlquery);
			$counttable=sql_num_rows($Rquery);
			$n=0;
			$ttl_compvalue[$y]=0;
			while($data=sql_fetch_array($Rquery)){
			  $n++;
	  
			  $numberapr[$y][$n]=$data['numberapr'];
			  $subweightapr[$y][$n]=$data['subweightapr'];
			  $indicatorapr[$y][$n]=$data['indicatorapr'];
			  $arrindicatorapr=explode(",",$data['indicatorapr']);
			  $idcomp[$y][$n]=$arrindicatorapr[0];
			  $namecomp[$y][$n]=$arrindicatorapr[1];
	  
			  $i=0;
			  $Tidcomp=$idcomp[$y][$n];
			  
			  //************************* Belum di filter tahun dan bulan
			  $query="select `descrcomp` from `hr_aprsl`.`tbaprcomplista` where `idcomp`='$Tidcomp'";
			  $mysql=sql_query($query);
			  while($r=sql_fetch_array($mysql)){
				  $compdescr[$n]=$r["descrcomp"];
			  } //from while
	  
			  $ttl_subcompvalue[$y][$n]=0;
	  
			  //************************* Belum di filter tahun dan bulan
			  $query="select * from `hr_aprsl`.`tbaprcompa` where `idcomp`='$Tidcomp' AND substring(datefr,1,4)<='$yy' AND substring(datetl,1,4)>='$yy' order by `numberquest` asc";
			  $mysql=sql_query($query);
			  $countquest[$y][$n]=sql_num_rows($mysql);
			  while($r=sql_fetch_array($mysql)){
				  $i++;
				  $askdesc[$y][$n][$i]=$r["askdesc"];
				  $choice[$y][$n][$i]=$r["choicea"].",".$r["choiceb"].",".$r["choicec"].",".$r["choiced"].",".$r["choicee"];
				  $weight[$y][$n][$i]=$r["weighta"].",".$r["weightb"].",".$r["weightc"].",".$r["weightd"].",".$r["weighte"];
				  switch ($compscore[$y][$n][$i]){
					  case "a":
							  $compeval[$y][$n][$i]="(".$compscore[$y][$n][$i].") ".$r["choicea"];
							  $compvalue[$y][$n][$i]=$r["weighta"];
							  break;
					  case "b":
							  $compeval[$y][$n][$i]="(".$compscore[$y][$n][$i].") ".$r["choiceb"];
							  $compvalue[$y][$n][$i]=$r["weightb"];
							  break;
					  case "c":
							  $compeval[$y][$n][$i]="(".$compscore[$y][$n][$i].") ".$r["choicec"];
							  $compvalue[$y][$n][$i]=$r["weightc"];
							  break;
					  case "d":
							  $compeval[$y][$n][$i]="(".$compscore[$y][$n][$i].") ".$r["choiced"];
							  $compvalue[$y][$n][$i]=$r["weightd"];
							  break;
					  case "e":
							  $compeval[$y][$n][$i]="(".$compscore[$y][$n][$i].") ".$r["choicee"];
							  $compvalue[$y][$n][$i]=$r["weighte"];
							  break;
	  
				  }
				  $ttl_subcompvalue[$y][$n]+=$compvalue[$y][$n][$i];
			  } //from while($r=sql_fetch_array($my..
			} //from while($data=sql_fetch_array($Rquery)){...
			for ($n=1;$n<=$counttable;$n++) {
			   $ttl_compvalue[$y]+=$ttl_subcompvalue[$y][$n];
			}
			$ttl_compvalue[$y]=$ttl_compvalue[$y]/$counttable;
			//echo $empid." ".$y." ".$ttl_compvalue[$y]."<BR>";

			$ttl_compvalue_division[$y][$i_div]+=$ttl_compvalue[$y];
		  } //from for ($yy=$graphdatepickerYY;$yy<=$graphdatepicker2...

	}//while($r_emp=sql_fetch_array...

 }//for ($i_div=1;$i_div<=$...

	for ($i_div=1;$i_div<=$count_arr_division;$i_div++) {
		$y=0;
		for ($yy=$graphdatepickerYY;$yy<=$graphdatepicker2YY;$yy++) {
			$y++;
			$ttl_compvalue_division[$y][$i_div] = $ttl_compvalue_division[$y][$i_div] / $emp_count_division[$y][$i_div];
			//echo "Jml : ".$emp_count_division[$y][$i_div]."<BR>";
			//echo $y." ".$ttl_compvalue_division[$y][$i_div]."<BR>";
		}
		$ttl_compvalue_company[$y]+=$ttl_compvalue_division[$y][$i_div];
	}
	
	$ttl_compvalue_company[$y]=$ttl_compvalue_company[$y]/($i_div-1);
	
	$countyear=$y;

//AWAL PEMBUATAN GRAFIK  COMPETENCY ****************************************************************************************
	if ($viewgraphics==1){
?>
<table width="954" border="0">
  <tr>
    <td align="left" valign="top" bgcolor="#F9F9F9"><left>      2. COMPETENCY PERFORMANCE INDICATOR    </left></td>
    </tr>
</table>
  <table width="954" border="0">
    <tr>
    <td width="395" align="left" valign="top">
      <left>
        <p><span id="myChart1Container_comp">Loading FusionCharts!</span>
          <script type="text/javascript">
	$('#myChart1Container_comp').insertFusionCharts({
		swfPath: "Charts/",
		id: "chart1",
		width: "500",
		height: "300",		
		dataFormat: "XMLData",
		wMode: "transparent",
		swpath: "Flash",
		type: "MSColumn3DLineDY",
		data: "<graph caption='<?php echo "Competency Performance Indicator By Division";?>' xAxisName='<?php echo $durationid;?>' PYAxisName='Weight' SYAxisName='Weight' SYAxisMaxValue='' PYAxisMaxValue='' showValues='0' numberPrefix='' numberSuffix='' decimalPrecision='0'>" +
   "<categories>" +
	<?php for($y=$graphdatepickerYY;$y<=$graphdatepicker2YY;$y++){?>
      "<category name='<?php echo $y;?>' />" +
	<?php } ?> 
   "</categories>" +
   
    <?php for($n=1;$n<=$count_arr_division;$n++) { ?>
   		"<dataset seriesName='<?php echo $name[$n]."-".$arr_division[$n];?>' color='<?php echo $colors[$n+4];?>'>" +
		<?php for($y=1;$y<=$countyear;$y++){?>
      		"<set value='<?php echo $ttl_compvalue_division[$y][$n]?>' />" +
		<?php } ?> 
   		"</dataset>" +
	<?php } ?> 
	
	   "<dataset seriesName='Trent' color='<?php echo $colors[$n+1]?>' parentYAxis='S' lineThickness='6'>" +
		<?php for($y=1;$y<=$countyear;$y++){?>
      		"<set value='<?php echo $ttl_compvalue_division[$y][1];?>' />" +
		<?php } ?> 
   		"</dataset>" +
"</graph>"
	});

	 </script></p>
      </left></td>
    <td width="549" align="left" valign="middle">

<?php
//AWAL DARI PROSES GRAFIK COMPETENCY DEPARTMENT*****************************************************************************

  $ttl_kpivalue_division=array();
  $ttl_kpivalue_company=array();
  
  $query="select distinct `deptid` from `tbempinfa` where `companyid`='$company'";
  //echo $query. "<BR>";
  $mysql=sql_query($query);
  $count_arr_division=0;
  $arr_division=array();
  while($r=sql_fetch_array($mysql)){
	  $count_arr_division++;
	  $arr_division[$count_arr_division]=$r['deptid'];
	  //echo $arr_division[$count_arr_division];
  }
	  //echo "<BR>";
  
  for ($i_div=1;$i_div<=$count_arr_division;$i_div++) {
	  $division=$arr_division[$i_div];
	  //echo $i."-".$division."<BR>";
	  $div_query="select * from `tbempinfa` where `deptid`='$division'";
	  //echo $div_query."<BR>";
	  $div_mysql=sql_query($div_query);
	  $emp_count=0;
	  while($r_emp=sql_fetch_array($div_mysql)){
		  $emp_count++;
		  $empid=$r_emp['empid'];
		  //echo $empid."<BR>";

		  //Pencarian Score
		  $y=0;
		  for ($yy=$graphdatepickerYY;$yy<=$graphdatepicker2YY;$yy++) {
			  $y++; $n=0;
			  $query="SELECT * FROM `hr_aprsl`.`tbapr_compa` WHERE `empid`='$empid' AND substring(assessmentdate,1,4)='$yy' order by `numberapr` asc";
			  $mysql=sql_query($query);
			  while($r=sql_fetch_array($mysql)){
				  $n++;
				  $compscore[$y][$n]=explode(",",$r['score']);
				  array_unshift($compscore[$y][$n], "0");
			  }
		  }
	  
		  //Akhir Pencarian Score
		  $y=0;
		  for ($yy=$graphdatepickerYY;$yy<=$graphdatepicker2YY;$yy++) {
			$y++;
		    $emp_count_division[$y][$i_div]=$emp_count;
			// Ambil dari tabel tbapredita_comp
			//************************* Belum di filter tahun dan bulan
			$sqlquery="SELECT * FROM `hr_aprsl`.`tbapredita_comp` WHERE `aprid`='$aprid' order by `numberapr` asc";
			$Rquery=sql_query($sqlquery);
			$counttable=sql_num_rows($Rquery);
			$n=0;
			$ttl_compvalue[$y]=0;
			while($data=sql_fetch_array($Rquery)){
			  $n++;
	  
			  $numberapr[$y][$n]=$data['numberapr'];
			  $subweightapr[$y][$n]=$data['subweightapr'];
			  $indicatorapr[$y][$n]=$data['indicatorapr'];
			  $arrindicatorapr=explode(",",$data['indicatorapr']);
			  $idcomp[$y][$n]=$arrindicatorapr[0];
			  $namecomp[$y][$n]=$arrindicatorapr[1];
	  
			  $i=0;
			  $Tidcomp=$idcomp[$y][$n];
			  
			  //************************* Belum di filter tahun dan bulan
			  $query="select `descrcomp` from `hr_aprsl`.`tbaprcomplista` where `idcomp`='$Tidcomp'";
			  $mysql=sql_query($query);
			  while($r=sql_fetch_array($mysql)){
				  $compdescr[$n]=$r["descrcomp"];
			  } //from while
	  
			  $ttl_subcompvalue[$y][$n]=0;
	  
			  //************************* Belum di filter tahun dan bulan
			  $query="select * from `hr_aprsl`.`tbaprcompa` where `idcomp`='$Tidcomp' AND substring(datefr,1,4)<='$yy' AND substring(datetl,1,4)>='$yy' order by `numberquest` asc";
			  $mysql=sql_query($query);
			  $countquest[$y][$n]=sql_num_rows($mysql);
			  while($r=sql_fetch_array($mysql)){
				  $i++;
				  $askdesc[$y][$n][$i]=$r["askdesc"];
				  $choice[$y][$n][$i]=$r["choicea"].",".$r["choiceb"].",".$r["choicec"].",".$r["choiced"].",".$r["choicee"];
				  $weight[$y][$n][$i]=$r["weighta"].",".$r["weightb"].",".$r["weightc"].",".$r["weightd"].",".$r["weighte"];
				  switch ($compscore[$y][$n][$i]){
					  case "a":
							  $compeval[$y][$n][$i]="(".$compscore[$y][$n][$i].") ".$r["choicea"];
							  $compvalue[$y][$n][$i]=$r["weighta"];
							  break;
					  case "b":
							  $compeval[$y][$n][$i]="(".$compscore[$y][$n][$i].") ".$r["choiceb"];
							  $compvalue[$y][$n][$i]=$r["weightb"];
							  break;
					  case "c":
							  $compeval[$y][$n][$i]="(".$compscore[$y][$n][$i].") ".$r["choicec"];
							  $compvalue[$y][$n][$i]=$r["weightc"];
							  break;
					  case "d":
							  $compeval[$y][$n][$i]="(".$compscore[$y][$n][$i].") ".$r["choiced"];
							  $compvalue[$y][$n][$i]=$r["weightd"];
							  break;
					  case "e":
							  $compeval[$y][$n][$i]="(".$compscore[$y][$n][$i].") ".$r["choicee"];
							  $compvalue[$y][$n][$i]=$r["weighte"];
							  break;
	  
				  }
				  $ttl_subcompvalue[$y][$n]+=$compvalue[$y][$n][$i];
			  } //from while($r=sql_fetch_array($my..
			} //from while($data=sql_fetch_array($Rquery)){...
			for ($n=1;$n<=$counttable;$n++) {
			   $ttl_compvalue[$y]+=$ttl_subcompvalue[$y][$n];
			}
			$ttl_compvalue[$y]=$ttl_compvalue[$y]/$counttable;
			//echo $empid." ".$y." ".$ttl_compvalue[$y]."<BR>";

			$ttl_compvalue_division[$y][$i_div]+=$ttl_compvalue[$y];
		  } //from for ($yy=$graphdatepickerYY;$yy<=$graphdatepicker2...

	}//while($r_emp=sql_fetch_array...

 }//for ($i_div=1;$i_div<=$...

	for ($i_div=1;$i_div<=$count_arr_division;$i_div++) {
		$y=0;
		for ($yy=$graphdatepickerYY;$yy<=$graphdatepicker2YY;$yy++) {
			$y++;
			$ttl_compvalue_division[$y][$i_div] = $ttl_compvalue_division[$y][$i_div] / $emp_count_division[$y][$i_div];
			//echo "Jml : ".$emp_count_division[$y][$i_div]."<BR>";
			//echo $y." ".$ttl_compvalue_division[$y][$i_div]."<BR>";
		}
		$ttl_compvalue_company[$y]+=$ttl_compvalue_division[$y][$i_div];
	}
	
	$ttl_compvalue_company[$y]=$ttl_compvalue_company[$y]/($i_div-1);
	
	$countyear=$y;
?>    

        <p><span id="myChart1Container_comp2">Loading FusionCharts!</span>
          <script type="text/javascript">
	$('#myChart1Container_comp2').insertFusionCharts({
		swfPath: "Charts/",
		id: "chart1",
		width: "500",
		height: "300",		
		dataFormat: "XMLData",
		wMode: "transparent",
		swpath: "Flash",
		type: "MSColumn3DLineDY",
		data: "<graph caption='<?php echo "Competency Performance Indicator By Department";?>' xAxisName='<?php echo $durationid;?>' PYAxisName='Weight' SYAxisName='Weight' SYAxisMaxValue='' PYAxisMaxValue='' showValues='0' numberPrefix='' numberSuffix='' decimalPrecision='0'>" +
   "<categories>" +
	<?php for($y=$graphdatepickerYY;$y<=$graphdatepicker2YY;$y++){?>
      "<category name='<?php echo $y;?>' />" +
	<?php } ?> 
   "</categories>" +
   
    <?php for($n=1;$n<=$count_arr_division;$n++) { ?>
   		"<dataset seriesName='<?php echo $name[$n]."-".$arr_division[$n];?>' color='<?php echo $colors[$n+10];?>'>" +
		<?php for($y=1;$y<=$countyear;$y++){?>
      		"<set value='<?php echo $ttl_compvalue_division[$y][$n]?>' />" +
		<?php } ?> 
   		"</dataset>" +
	<?php } ?> 
	
	   "<dataset seriesName='Trent' color='<?php echo $colors[$n+1]?>' parentYAxis='S' lineThickness='6'>" +
		<?php for($y=1;$y<=$countyear;$y++){?>
      		"<set value='<?php echo $ttl_compvalue_division[$y][1];?>' />" +
		<?php } ?> 
   		"</dataset>" +
"</graph>"
	});

	 </script></p>


    </td>
    </tr>
</table>


<?php  // Ambil dari tabel tbapredita_comp
	}//if ($viewgraphics==1) 
//AKHIR DARI PROSES GRAFIK  COMPETENCY *****************************************************************************
?>


<?php
//AWAL DARI PROSES GRAFIK QUESTIONER DIVISI *****************************************************************************

  $ttl_kpivalue_division=array();
  $ttl_kpivalue_company=array();
  
		$query="select distinct `divisionid` from `tbempinfa` where `companyid`='$company'";
		//echo $query. "<BR>";
		$mysql=sql_query($query);
		$count_arr_division=0;
		$arr_division=array();
		while($r=sql_fetch_array($mysql)){
			$count_arr_division++;
			$arr_division[$count_arr_division]=$r['divisionid'];
			//echo $arr_division[$count_arr_division];
		}
			//echo "<BR>";
		
		for ($i_div=1;$i_div<=$count_arr_division;$i_div++) {
			$division=$arr_division[$i_div];
			//echo $i."-".$division."<BR>";
			$div_query="select * from `tbempinfa` where `divisionid`='$division'";
			//echo $div_query."<BR>";
			$div_mysql=sql_query($div_query);
			$emp_count=0;
			while($r_emp=sql_fetch_array($div_mysql)){
				$emp_count++;
				$empid=$r_emp['empid'];
				//echo $empid."<BR>";

				//Pencarian Score
				$y=0;
				for ($yy=$graphdatepickerYY;$yy<=$graphdatepicker2YY;$yy++) {
					$y++; $n=0;
					$query="SELECT * FROM `hr_aprsl`.`tbapr_quisa` WHERE `empid`='$empid' AND substring(assessmentdate,1,4)='$yy' order by `numberapr` asc";
					$mysql=sql_query($query);
					while($r=sql_fetch_array($mysql)){
						$n++;
						$quisscore[$y][$n]=explode(",",$r['score']);
						array_unshift($quisscore[$y][$n], "0");
					}
				}
				//Akhir Pencarian Score
				$y=0;
				for ($yy=$graphdatepickerYY;$yy<=$graphdatepicker2YY;$yy++) {
				  $y++;
				  $emp_count_division[$y][$i_div]=$emp_count;
				  // Ambil dari tabel tbapredita_quis
				  //************************* Belum di filter tahun dan bulan
				  $sqlquery="SELECT * FROM `hr_aprsl`.`tbapredita_quis` WHERE `aprid`='$aprid' order by `numberapr` asc";
				  $Rquery=sql_query($sqlquery);
				  $counttable=sql_num_rows($Rquery);
				  $n=0;
				  $ttl_quisvalue[$y]=0;
				  while($data=sql_fetch_array($Rquery)){
					$n++;
			
					$numberapr[$y][$n]=$data['numberapr'];
					$subweightapr[$y][$n]=$data['subweightapr'];
					$indicatorapr[$y][$n]=$data['indicatorapr'];
					$arrindicatorapr=explode(",",$data['indicatorapr']);
					$idquis[$y][$n]=$arrindicatorapr[0];
					$namequis[$y][$n]=$arrindicatorapr[1];
			
					$i=0;
					$Tidquis=$idquis[$y][$n];
					
					//************************* Belum di filter tahun dan bulan
					$query="select `descrquis` from `hr_aprsl`.`tbaprquislista` where `idquis`='$Tidquis'";
					$mysql=sql_query($query);
					while($r=sql_fetch_array($mysql)){
						$quisdescr[$n]=$r["descrquis"];
					} //from while
			
					$ttl_subquisvalue[$y][$n]=0;
			
					//************************* Belum di filter tahun dan bulan
					$query="select * from `hr_aprsl`.`tbaprquisa` where `idquis`='$Tidquis' AND substring(datefr,1,4)<='$yy' AND substring(datetl,1,4)>='$yy' order by `numberquest` asc";
					$mysql=sql_query($query);
					$countquest[$y][$n]=sql_num_rows($mysql);
					while($r=sql_fetch_array($mysql)){
						$i++;
						$askdesc[$y][$n][$i]=$r["askdesc"];
						$choice[$y][$n][$i]=$r["choicea"].",".$r["choiceb"].",".$r["choicec"].",".$r["choiced"].",".$r["choicee"];
						$weight[$y][$n][$i]=$r["weighta"].",".$r["weightb"].",".$r["weightc"].",".$r["weightd"].",".$r["weighte"];
						switch ($quisscore[$y][$n][$i]){
							case "a":
									$quiseval[$y][$n][$i]="(".$quisscore[$y][$n][$i].") ".$r["choicea"];
									$quisvalue[$y][$n][$i]=$r["weighta"];
									break;
							case "b":
									$quiseval[$y][$n][$i]="(".$quisscore[$y][$n][$i].") ".$r["choiceb"];
									$quisvalue[$y][$n][$i]=$r["weightb"];
									break;
							case "c":
									$quiseval[$y][$n][$i]="(".$quisscore[$y][$n][$i].") ".$r["choicec"];
									$quisvalue[$y][$n][$i]=$r["weightc"];
									break;
							case "d":
									$quiseval[$y][$n][$i]="(".$quisscore[$y][$n][$i].") ".$r["choiced"];
									$quisvalue[$y][$n][$i]=$r["weightd"];
									break;
							case "e":
									$quiseval[$y][$n][$i]="(".$quisscore[$y][$n][$i].") ".$r["choicee"];
									$quisvalue[$y][$n][$i]=$r["weighte"];
									break;
			
						}
						$ttl_subquisvalue[$y][$n]+=$quisvalue[$y][$n][$i];
					} //from while($r=sql_fetch_array($my..
				  } //from while($data=sql_fetch_array($Rquery)){...
				  for ($n=1;$n<=$counttable;$n++) {
					 $ttl_quisvalue[$y]+=$ttl_subquisvalue[$y][$n];
				  }
				  $ttl_quisvalue[$y]=$ttl_quisvalue[$y]/$counttable;
				  //echo $empid." ".$y." ".$ttl_quisvalue[$y]."<BR>";
	  
				  $ttl_quisvalue_division[$y][$i_div]+=$ttl_quisvalue[$y];
				} //from for ($yy=$graphdatepickerYY;$yy<=$graphdatepicker2...
	  
		  }//while($r_emp=sql_fetch_array...
	  
	   }//for ($i_div=1;$i_div<=$...
	  
		  for ($i_div=1;$i_div<=$count_arr_division;$i_div++) {
			  $y=0;
			  for ($yy=$graphdatepickerYY;$yy<=$graphdatepicker2YY;$yy++) {
				  $y++;
				  $ttl_quisvalue_division[$y][$i_div] = $ttl_quisvalue_division[$y][$i_div] / $emp_count_division[$y][$i_div];
				  //echo "Jml : ".$emp_count_division[$y][$i_div]."<BR>";
				  //echo $y." ".$ttl_quisvalue_division[$y][$i_div]."<BR>";
			  }
			  $ttl_quisvalue_company[$y]+=$ttl_quisvalue_division[$y][$i_div];
		  }
		  
		  $ttl_quisvalue_company[$y]=$ttl_quisvalue_company[$y]/($i_div-1);
		  
	$countyear=$y;

//AWAL PEMBUATAN GRAFIK QUESTIONER ****************************************************************************************
	if ($viewgraphics==1){

?>
<table width="956" border="0">
  <tr>
    <td align="left" valign="top" bgcolor="#F9F9F9"><left>
      <p>3. QUESTIONER SURVEY INDICATOR</p>
    </left></td>
    </tr>
</table>
  <table width="956" border="0">
    <tr>
    <td width="396" align="left" valign="top">
      <left>
        <p><span id="myChart1Container_quis">Loading FusionCharts!</span>
          <script type="text/javascript">
	$('#myChart1Container_quis').insertFusionCharts({
		swfPath: "Charts/",
		id: "chart1",
		width: "500",
		height: "300",		
		dataFormat: "XMLData",
		wMode: "transparent",
		swpath: "Flash",
		type: "MSColumn3DLineDY",
		data: "<graph caption='<?php echo "Questioner Performance Indicator";?>' xAxisName='<?php echo $durationid;?>' PYAxisName='Weight' SYAxisName='Weight' SYAxisMaxValue='' PYAxisMaxValue='' showValues='0' numberPrefix='' numberSuffix='' decimalPrecision='0'>" +
   "<categories>" +
	<?php for($y=$graphdatepickerYY;$y<=$graphdatepicker2YY;$y++){?>
      "<category name='<?php echo $y;?>' />" +
	<?php } ?> 
   "</categories>" +
   
    <?php for($n=1;$n<=$count_arr_division;$n++) { ?>
   		"<dataset seriesName='<?php echo $name[$n]."-".$arr_division[$n];?>' color='<?php echo $colors[$n+6];?>'>" +
		<?php for($y=1;$y<=$countyear;$y++){?>
      		"<set value='<?php echo $ttl_quisvalue_division[$y][$n]?>' />" +
		<?php } ?> 
   		"</dataset>" +
	<?php } ?> 
	
	   "<dataset seriesName='Trent' color='<?php echo $colors[$n+1]?>' parentYAxis='S' lineThickness='6'>" +
		<?php for($y=1;$y<=$countyear;$y++){?>
      		"<set value='<?php echo $ttl_quisvalue_division[$y][1];?>' />" +
		<?php } ?> 
   		"</dataset>" +
"</graph>"
	});

	 </script></p>
      </left></td>
    <td width="550" align="left" valign="middle"><p class="ui-state-error-text">
    
<?php
//AWAL DARI PROSES GRAFIK QUESTIONER DEPARTEMEN *****************************************************************************

  $ttl_kpivalue_division=array();
  $ttl_kpivalue_company=array();
  
  $query="select distinct `deptid` from `tbempinfa` where `companyid`='$company'";
  //echo $query. "<BR>";
  $mysql=sql_query($query);
  $count_arr_division=0;
  $arr_division=array();
  while($r=sql_fetch_array($mysql)){
	  $count_arr_division++;
	  $arr_division[$count_arr_division]=$r['deptid'];
	  //echo $arr_division[$count_arr_division];
  }
	  //echo "<BR>";
  
  for ($i_div=1;$i_div<=$count_arr_division;$i_div++) {
	  $division=$arr_division[$i_div];
	  //echo $i."-".$division."<BR>";
	  $div_query="select * from `tbempinfa` where `deptid`='$division'";
			//echo $i."-".$division."<BR>";
			$div_query="select * from `tbempinfa` where `divisionid`='$division'";
			//echo $div_query."<BR>";
			$div_mysql=sql_query($div_query);
			$emp_count=0;
			while($r_emp=sql_fetch_array($div_mysql)){
				$emp_count++;
				$empid=$r_emp['empid'];
				//echo $empid."<BR>";

				//Pencarian Score
				$y=0;
				for ($yy=$graphdatepickerYY;$yy<=$graphdatepicker2YY;$yy++) {
					$y++; $n=0;
					$query="SELECT * FROM `hr_aprsl`.`tbapr_quisa` WHERE `empid`='$empid' AND substring(assessmentdate,1,4)='$yy' order by `numberapr` asc";
					$mysql=sql_query($query);
					while($r=sql_fetch_array($mysql)){
						$n++;
						$quisscore[$y][$n]=explode(",",$r['score']);
						array_unshift($quisscore[$y][$n], "0");
					}
				}
				//Akhir Pencarian Score
				$y=0;
				for ($yy=$graphdatepickerYY;$yy<=$graphdatepicker2YY;$yy++) {
				  $y++;
				  $emp_count_division[$y][$i_div]=$emp_count;
				  // Ambil dari tabel tbapredita_quis
				  //************************* Belum di filter tahun dan bulan
				  $sqlquery="SELECT * FROM `hr_aprsl`.`tbapredita_quis` WHERE `aprid`='$aprid' order by `numberapr` asc";
				  $Rquery=sql_query($sqlquery);
				  $counttable=sql_num_rows($Rquery);
				  $n=0;
				  $ttl_quisvalue[$y]=0;
				  while($data=sql_fetch_array($Rquery)){
					$n++;
			
					$numberapr[$y][$n]=$data['numberapr'];
					$subweightapr[$y][$n]=$data['subweightapr'];
					$indicatorapr[$y][$n]=$data['indicatorapr'];
					$arrindicatorapr=explode(",",$data['indicatorapr']);
					$idquis[$y][$n]=$arrindicatorapr[0];
					$namequis[$y][$n]=$arrindicatorapr[1];
			
					$i=0;
					$Tidquis=$idquis[$y][$n];
					
					//************************* Belum di filter tahun dan bulan
					$query="select `descrquis` from `hr_aprsl`.`tbaprquislista` where `idquis`='$Tidquis'";
					$mysql=sql_query($query);
					while($r=sql_fetch_array($mysql)){
						$quisdescr[$n]=$r["descrquis"];
					} //from while
			
					$ttl_subquisvalue[$y][$n]=0;
			
					//************************* Belum di filter tahun dan bulan
					$query="select * from `hr_aprsl`.`tbaprquisa` where `idquis`='$Tidquis' AND substring(datefr,1,4)<='$yy' AND substring(datetl,1,4)>='$yy' order by `numberquest` asc";
					$mysql=sql_query($query);
					$countquest[$y][$n]=sql_num_rows($mysql);
					while($r=sql_fetch_array($mysql)){
						$i++;
						$askdesc[$y][$n][$i]=$r["askdesc"];
						$choice[$y][$n][$i]=$r["choicea"].",".$r["choiceb"].",".$r["choicec"].",".$r["choiced"].",".$r["choicee"];
						$weight[$y][$n][$i]=$r["weighta"].",".$r["weightb"].",".$r["weightc"].",".$r["weightd"].",".$r["weighte"];
						switch ($quisscore[$y][$n][$i]){
							case "a":
									$quiseval[$y][$n][$i]="(".$quisscore[$y][$n][$i].") ".$r["choicea"];
									$quisvalue[$y][$n][$i]=$r["weighta"];
									break;
							case "b":
									$quiseval[$y][$n][$i]="(".$quisscore[$y][$n][$i].") ".$r["choiceb"];
									$quisvalue[$y][$n][$i]=$r["weightb"];
									break;
							case "c":
									$quiseval[$y][$n][$i]="(".$quisscore[$y][$n][$i].") ".$r["choicec"];
									$quisvalue[$y][$n][$i]=$r["weightc"];
									break;
							case "d":
									$quiseval[$y][$n][$i]="(".$quisscore[$y][$n][$i].") ".$r["choiced"];
									$quisvalue[$y][$n][$i]=$r["weightd"];
									break;
							case "e":
									$quiseval[$y][$n][$i]="(".$quisscore[$y][$n][$i].") ".$r["choicee"];
									$quisvalue[$y][$n][$i]=$r["weighte"];
									break;
			
						}
						$ttl_subquisvalue[$y][$n]+=$quisvalue[$y][$n][$i];
					} //from while($r=sql_fetch_array($my..
				  } //from while($data=sql_fetch_array($Rquery)){...
				  for ($n=1;$n<=$counttable;$n++) {
					 $ttl_quisvalue[$y]+=$ttl_subquisvalue[$y][$n];
				  }
				  $ttl_quisvalue[$y]=$ttl_quisvalue[$y]/$counttable;
				  //echo $empid." ".$y." ".$ttl_quisvalue[$y]."<BR>";
	  
				  $ttl_quisvalue_division[$y][$i_div]+=$ttl_quisvalue[$y];
				} //from for ($yy=$graphdatepickerYY;$yy<=$graphdatepicker2...
	  
		  }//while($r_emp=sql_fetch_array...
	  
	   }//for ($i_div=1;$i_div<=$...
	  
		  for ($i_div=1;$i_div<=$count_arr_division;$i_div++) {
			  $y=0;
			  for ($yy=$graphdatepickerYY;$yy<=$graphdatepicker2YY;$yy++) {
				  $y++;
				  $ttl_quisvalue_division[$y][$i_div] = $ttl_quisvalue_division[$y][$i_div] / $emp_count_division[$y][$i_div];
				  //echo "Jml : ".$emp_count_division[$y][$i_div]."<BR>";
				  //echo $y." ".$ttl_quisvalue_division[$y][$i_div]."<BR>";
			  }
			  $ttl_quisvalue_company[$y]+=$ttl_quisvalue_division[$y][$i_div];
		  }
		  
		  $ttl_quisvalue_company[$y]=$ttl_quisvalue_company[$y]/($i_div-1);
		  
	$countyear=$y;
    
?>

      <left>
        <p><span id="myChart1Container_quis2">Loading FusionCharts!</span>
          <script type="text/javascript">
	$('#myChart1Container_quis2').insertFusionCharts({
		swfPath: "Charts/",
		id: "chart1",
		width: "500",
		height: "300",		
		dataFormat: "XMLData",
		wMode: "transparent",
		swpath: "Flash",
		type: "MSColumn3DLineDY",
		data: "<graph caption='<?php echo "Questioner Performance Indicator";?>' xAxisName='<?php echo $durationid;?>' PYAxisName='Weight' SYAxisName='Weight' SYAxisMaxValue='' PYAxisMaxValue='' showValues='0' numberPrefix='' numberSuffix='' decimalPrecision='0'>" +
   "<categories>" +
	<?php for($y=$graphdatepickerYY;$y<=$graphdatepicker2YY;$y++){?>
      "<category name='<?php echo $y;?>' />" +
	<?php } ?> 
   "</categories>" +
   
    <?php for($n=1;$n<=$count_arr_division;$n++) { ?>
   		"<dataset seriesName='<?php echo $name[$n]."-".$arr_division[$n];?>' color='<?php echo $colors[$n+8];?>'>" +
		<?php for($y=1;$y<=$countyear;$y++){?>
      		"<set value='<?php echo $ttl_quisvalue_division[$y][$n]?>' />" +
		<?php } ?> 
   		"</dataset>" +
	<?php } ?> 
	
	   "<dataset seriesName='Trent' color='<?php echo $colors[$n+1]?>' parentYAxis='S' lineThickness='6'>" +
		<?php for($y=1;$y<=$countyear;$y++){?>
      		"<set value='<?php echo $ttl_quisvalue_division[$y][1];?>' />" +
		<?php } ?> 
   		"</dataset>" +
"</graph>"
	});

	 </script></p>
      </left>
          
    </p></td>
    </tr>
</table>
  
  <p>
   <?php if ($viewgraphics==2){ ?>
		<script language="Javascript1.2">
		<!--
		var message = "Print";
		function printpage() {
		window.print();  
		}

		document.write("<a href=\"#\" onClick=\"printpage()\">print</a>");

		//-->
		</script>
<?php
	}//if ($viewgraphics==2) 
?>
	
  </p>
  <p>&nbsp;</p>


<?php  // Ambil dari tabel tbapredita_Quis
	}//if ($viewgraphics==1) 
//AKHIR DARI PROSES GRAFIK QUESTIONER *****************************************************************************
?>

