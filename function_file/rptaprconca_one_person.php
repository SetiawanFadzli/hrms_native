<?php
if ($viewgraphics==1){

	$name=array("A","A","B","C","D","E","F","G","H");
	$colors = array('AFD8F8','F6BD0F','8BBA00','FF8E46','008E8E','D64646','8E468E','588526','B3AA00','008ED6','9D080D','A186BE','CC6600','FDC689','ABA000','F26D7D','FFF200','0054A6','F7941C','CC3300','006600','663300','6DCFF6'); 
	
	process_time_attendance();

	//AWAL DARI PROSES GRAFIK KPI *****************************************************************************
	//Pencarian Score
	$y=0;
	
	for ($yy=$graphdatepickerYY;$yy<=$graphdatepicker2YY;$yy++) {
		$y++; $n=0;
		$query="SELECT * FROM `hr_aprsl`.`tbapr_kpia` WHERE `empid`='$empid' AND substring(assessmentdate,1,4)='$yy' order by `numberapr` asc";
		//if ($y==7) {echo $yy." SQL ".$query." ---- ";}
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
		} //from while
	  } //from while
	} //from for $y
	
	$countyear=$y;

	for ($n=1;$n<=$counttable;$n++) {
	  $ttl_kpivalue[$y]+=$ttl_kpisubvalue[$y][$n]*$subweightapr[$y][$n]/$ttl_kpiweight[$y];
	}

	$query="select * from `hr_aprsl`.`tbaprparamconca` order by `ID` asc";
	$mysql=sql_query($query);
	$countparam=sql_num_rows($mysql);
	$n=0;
	while($r=sql_fetch_array($mysql)){
		$n++;
		$lowparam[$n]=$r['low_value'];
		$hiparam[$n]=$r['height_value'];
		$descrparam[$n]=$r['descr'];
	}

	$conclusion="no data";
	for ($n=1;$n<=$countparam;$n++) {
		if ($ttl_kpivalue[$y]>=$lowparam[$n] && $ttl_kpivalue[$y]!=0 && $hiparam[$n]>0){
			$conclusion=$descrparam[$n];
		}
	}

//AWAL PEMBUATAN GRAFIK KPI ****************************************************************************************
?>
<table width="955" border="0">
  <tr>
    <td align="left" valign="top" bgcolor="#F9F9F9"><left>
      <p>1. KEY PERFORMANCE INDICATOR</p>
    </left></td>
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
		data: "<graph caption='<?php echo "Key Performance Indicator";?>' xAxisName='<?php echo $durationid;?>' PYAxisName='Weight' SYAxisName='Weight' SYAxisMaxValue='110' PYAxisMaxValue='110' showValues='0' numberPrefix='' numberSuffix='' decimalPrecision='0'>" +
   "<categories>" +
	<?php for($y=$graphdatepickerYY;$y<=$graphdatepicker2YY;$y++){?>
      "<category name='<?php echo $y;?>' />" +
	<?php } ?> 
   "</categories>" +
   
    <?php for($n=1;$n<=$counttable;$n++) { ?>
   		"<dataset seriesName='<?php echo $name[$n]."-".$namekpi[$countyear][$n];?>' color='<?php echo $colors[$n];?>'>" +
		<?php for($y=1;$y<=$countyear;$y++){?>
      		"<set value='<?php echo $ttl_kpisubvalue[$y][$n]?>' />" +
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
    <td width="546" align="left" valign="middle"><p class="ui-state-error-text">SCORE : <?php echo $ttl_kpivalue[$countyear];?></p>
      <p class="ui-state-error-text"><strong><?php echo $conclusion; ?></strong></p></td>
    </tr>
</table>

<?php  // Ambil dari tabel tbapredita_kpi
	}//if ($viewgraphics==1) 
//AKHIR DARI PROSES GRAFIK KPI *****************************************************************************
?>

<?php
//AWAL DARI PROSES GRAFIK COMPETENCY *****************************************************************************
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
		} //from while
	  } //from while
	} //from for $y
	
	$countyear=$y;
	$ttl_compvalue[$y]=0;
	for ($n=1;$n<=$counttable;$n++) {
		$ttl_compvalue[$y]+=($ttl_subcompvalue[$y][$n]/$counttable*20/$countquest[$y][$n]);
	}
		
	$query="select * from `hr_aprsl`.`tbaprparamconca` order by `ID` asc";
	$mysql=sql_query($query);
	$countparam=sql_num_rows($mysql);
	$n=0;
	while($r=sql_fetch_array($mysql)){
		$n++;
		$lowparam[$n]=$r['low_value'];
		$hiparam[$n]=$r['height_value'];
		$descrparam[$n]=$r['descr'];
	}
	$conclusion="no data";
	for ($n=1;$n<=$countparam;$n++) {
		if ($ttl_compvalue[$y]>=$lowparam[$n] && $ttl_compvalue[$y]!=0 && $hiparam[$n]>0){
			$conclusion=$descrparam[$n];
		}
	}

//AWAL PEMBUATAN GRAFIK  COMPETENCY ****************************************************************************************
	if ($viewgraphics==1){
?>
<table width="954" border="0">
  <tr>
    <td align="left" valign="top" bgcolor="#F9F9F9"><left>
      <p>2. COMPETENCY PERFORMANCE INDICATOR</p>
    </left></td>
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
		data: "<graph caption='<?php echo "Competency Performance Indicator";?>' xAxisName='<?php echo $durationid;?>' PYAxisName='Weight' SYAxisName='Weight' SYAxisMaxValue='110' PYAxisMaxValue='110' showValues='0' numberPrefix='' numberSuffix='' decimalPrecision='0'>" +
   "<categories>" +
	<?php for($y=$graphdatepickerYY;$y<=$graphdatepicker2YY;$y++){?>
      "<category name='<?php echo $y;?>' />" +
	<?php } ?> 
   "</categories>" +
   
    <?php for($n=1;$n<=$counttable;$n++) { ?>
   		"<dataset seriesName='<?php echo $name[$n]."-".$namecomp[$countyear][$n];?>' color='<?php echo $colors[$n+5];?>'>" +
		<?php for($y=1;$y<=$countyear;$y++){?>
      		"<set value='<?php echo $ttl_subcompvalue[$y][$n]*20/$countquest[$y][$n];?>' />" +
		<?php } ?> 
   		"</dataset>" +
	<?php } ?> 
	
	   "<dataset seriesName='Value' color='<?php echo $colors[$n+1]?>' parentYAxis='S' lineThickness='6'>" +
		<?php for($y=1;$y<=$countyear;$y++){?>
      		"<set value='<?php echo $ttl_subcompvalue[$y][$counttable]*20/$countquest[$y][$counttable];?>' />" +
		<?php } ?> 
   		"</dataset>" +
"</graph>"
	});

	 </script></p>
      </left></td>
    <td width="549" align="left" valign="middle"><p class="ui-state-error-text">SCORE : <?php echo $ttl_compvalue[$countyear];?></p>
      <p class="ui-state-error-text"><strong><?php echo $conclusion; ?></strong></p></td>
    </tr>
</table>


<?php  // Ambil dari tabel tbapredita_comp
	}//if ($viewgraphics==1) 
//AKHIR DARI PROSES GRAFIK  COMPETENCY *****************************************************************************
?>


<?php
//AWAL DARI PROSES GRAFIK QUESTIONER *****************************************************************************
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
		} //from while
	  } //from while
	} //from for $y
	
	$countyear=$y;
	$ttl_quisvalue[$y]=0;
	for ($n=1;$n<=$counttable;$n++) {
		$ttl_quisvalue[$y]+=($ttl_subquisvalue[$y][$n]/$counttable*20/$countquest[$y][$n]);
	}
		
	$query="select * from `hr_aprsl`.`tbaprparamconca` order by `ID` asc";
	$mysql=sql_query($query);
	$countparam=sql_num_rows($mysql);
	$n=0;
	while($r=sql_fetch_array($mysql)){
		$n++;
		$lowparam[$n]=$r['low_value'];
		$hiparam[$n]=$r['height_value'];
		$descrparam[$n]=$r['descr'];
	}
	
	$conclusion="no data";
	for ($n=1;$n<=$countparam;$n++) {
		if (($ttl_quisvalue[$y]>=$lowparam[$n]) && $ttl_quisvalue[$y]!=0 && $hiparam[$n]>0){
			$conclusion=$descrparam[$n];
		}
	}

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
		data: "<graph caption='<?php echo "Questioner Performance Indicator";?>' xAxisName='<?php echo $durationid;?>' PYAxisName='Weight' SYAxisName='Weight' SYAxisMaxValue='110' PYAxisMaxValue='110' showValues='0' numberPrefix='' numberSuffix='' decimalPrecision='0'>" +
   "<categories>" +
	<?php for($y=$graphdatepickerYY;$y<=$graphdatepicker2YY;$y++){?>
      "<category name='<?php echo $y;?>' />" +
	<?php } ?> 
   "</categories>" +
   
    <?php for($n=1;$n<=$counttable;$n++) { ?>
   		"<dataset seriesName='<?php echo $name[$n]."-".$namequis[$countyear][$n];?>' color='00ff'>" +
		<?php for($y=1;$y<=$countyear;$y++){?>
      		"<set value='<?php echo $ttl_subquisvalue[$y][$n]*20/$countquest[$y][$n];?>' />" +
		<?php } ?> 
   		"</dataset>" +
	<?php } ?> 
	
	   "<dataset seriesName='Value' color='<?php echo $colors[$n+1];?>' parentYAxis='S' lineThickness='6'>" +
		<?php for($y=1;$y<=$countyear;$y++){?>
      		"<set value='<?php echo $ttl_subquisvalue[$y][$counttable]*20/$countquest[$y][$counttable];?>' />" +
		<?php } ?> 
   		"</dataset>" +
"</graph>"
	});

	 </script></p>
      </left></td>
    <td width="550" align="left" valign="middle"><p class="ui-state-error-text">SCORE : <?php echo $ttl_quisvalue[$countyear];?></p>
      <p class="ui-state-error-text"><strong><?php echo $conclusion; ?></strong></p></td>
    </tr>
</table>
  <table width="955" border="0">
    <tr>
      <td align="left" valign="top" bgcolor="#F9F9F9"><left>
        <p>4. POSITION CONGRUENCE INDICATOR</p>
      </left></td>
      </tr>
  </table>
  
  <?php
  
		$Rtitle=explode(",",$title);
		$titleid=$Rtitle[0];

  		$sqlquery="SELECT * FROM `tbttitlea` WHERE `titleid`='$titleid' and `companyid`='$company' and 
		`branchfrid`='$dept' and `division`='$division'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){
			$titlename=$data['titlename'];
			$positionid=$data['positionid'];
		}

  
  ?>
  
  <table width="954" border="0">
    <tr>
      <td colspan="4">=======================================================================================================</td>
      </tr>
    <tr>
      <td bgcolor="#F9F9F9">No.</td>
      <td align="center" bgcolor="#F9F9F9">Category</td>
      <td align="center" bgcolor="#F9F9F9">Necessary</td>
      <td align="center" bgcolor="#F9F9F9">Actual</td>
    </tr>
    <tr>
      <td colspan="4" valign="top">=======================================================================================================</td>
      </tr>
    <tr>
      <td valign="top">1.</td>
      <td valign="top">Duties and Responsibility</td>
      <td align="left" valign="top"><?php
  		$sqlquery="SELECT * FROM `tbttitlea_duties` WHERE `titleid`='$titleid'";
		$Rquery=sql_query($sqlquery);
		$i=0;
		while($data=sql_fetch_array($Rquery)){
			$i++;
			$temp=$data['duties'];
			echo " (".$i.") ".$temp."<BR>";
		}
		if ($i==0) {echo "no data <BR>";}
?></td>
      <td align="left" valign="top">&nbsp;</td>
    </tr>
    <tr>
      <td colspan="4" valign="top">------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</td>
      </tr>
    <tr>
      <td valign="top">2.</td>
      <td valign="top">Healhty & Physical</td>
      <td align="left" valign="top"><?php
  		$sqlquery="SELECT * FROM `tbttitlea_healthy` WHERE `titleid`='$titleid'";
		$Rquery=sql_query($sqlquery);
		$i=0;
		while($data=sql_fetch_array($Rquery)){
			$i++;
			$temp=$data['Healthy'];
			echo " (".$i.") ".$temp."<BR>";
		}
		if ($i==0) {echo "no data <BR>";}
?></td>
      <td align="left" valign="top">&nbsp;</td>
    </tr>
    <tr>
      <td colspan="4" valign="top">------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</td>
      </tr>
    <tr>
      <td width="44" valign="top">3.</td>
      <td width="174" valign="top"> Education</td>
      <td width="324" align="left" valign="top">
<?php
  		$sqlquery="SELECT * FROM `tbttitlea_educat` WHERE `titleid`='$titleid'";
		$Rquery=sql_query($sqlquery);
		$i=0;
		while($data=sql_fetch_array($Rquery)){
			$i++;
			$temp=$data['educat'];
			echo " (".$i.") ".$temp."<BR>";
		}
		if ($i==0) {echo "no data <BR>";}
?>
      </td>
      <td width="394" align="left" valign="top"><p>
        <?php
  		$sqlquery="SELECT * FROM `tbempeducationa` WHERE `empid`='$empid'";
		$Rquery=sql_query($sqlquery);
		$i=0;
		$impcnt=0;
		$improve="";
		while($data=sql_fetch_array($Rquery)){
			$i++;
			$temp=$data['eduid']." / ".$data['schooln']." / From ".$data['datefr']." until ".$data['datetl'];
			echo " (".$i.") ".$temp."<BR>";
			
			if ($data['datetl']>=$graphdatepicker && $data['datetl']<=$graphdatepicker2) {
					$impcnt++;
					$improve.="(".$impcnt.") "."Education : ".$temp."<BR>";
					$improve.="-----------------------------------------------------------------------------------------------<BR>";
			}
		}
		if ($i==0) {echo "no data <BR>";}
?>
      </p></td>
    </tr>
    <tr>
      <td colspan="4" valign="top">------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</td>
      </tr>
    <tr>
      <td valign="top">4.</td>
      <td valign="top">Training</td>
      <td align="left" valign="top">&nbsp;</td>
      <td align="left" valign="top">
	  <?php
  		$sqlquery="SELECT * FROM `tbemptraininga` WHERE `empid`='$empid'";
		$Rquery=sql_query($sqlquery);
		$i=0;
		while($data=sql_fetch_array($Rquery)){
			$i++;
			$temp=$data['topic']." / ".$data['provider']." / From ".$data['datefr']." until ".$data['datetl'];
			echo " (".$i.") ".$temp."<BR>";
			if ($data['datetl']>=$graphdatepicker && $data['datetl']<=$graphdatepicker2) {
					$impcnt++;
					$improve.="(".$impcnt.") "."Training : ".$temp."<BR>";
					$improve.="-----------------------------------------------------------------------------------------------<BR>";
			}
		}
		if ($i==0) {echo "no data <BR>";}
?></td>
    </tr>
    <tr>
      <td colspan="4" valign="top">------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</td>
      </tr>
    <tr>
      <td valign="top">5.</td>
      <td valign="top">Certificate</td>
      <td align="left" valign="top">
<?php
  		$sqlquery="SELECT * FROM `tbttitlea_certific` WHERE `titleid`='$titleid'";
		$Rquery=sql_query($sqlquery);
		$i=0;
		while($data=sql_fetch_array($Rquery)){
			$i++;
			$temp=$data['certific'];
			echo " (".$i.") ".$temp."<BR>";
		}
		if ($i==0) {echo "no data <BR>";}
?>
	</td>
      <td align="left" valign="top"><?php
  		$sqlquery="SELECT * FROM `tbempcertificatea` WHERE `empid`='$empid'";
		$Rquery=sql_query($sqlquery);
		$i=0;
		while($data=sql_fetch_array($Rquery)){
			$i++;
			$temp =$data['certificate']." / ".$data['yearfr'];
			echo " (".$i.") ".$temp ."<BR>";
			if ($data['yearfr']>=$graphdatepicker && $data['yearfr']<=$graphdatepicker2) {
					$impcnt++;
					$improve.="(".$impcnt.") "."Certification : ".$temp."<BR>";
					$improve.="-----------------------------------------------------------------------------------------------<BR>";
			}
		}
		if ($i==0) {echo "no data <BR>";}
?></td>
    </tr>
    <tr>
      <td colspan="4" valign="top">------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</td>
      </tr>
    <tr>
      <td valign="top">6.</td>
      <td valign="top">Languange</td>
      <td align="left" valign="top">
<?php
  		$sqlquery="SELECT * FROM `tbttitlea_lang` WHERE `titleid`='$titleid'";
		$Rquery=sql_query($sqlquery);
		$i=0;
		while($data=sql_fetch_array($Rquery)){
			$i++;
			$temp=$data['language'];
			echo " (".$i.") ".$temp."<BR>";
		}
		if ($i==0) {echo "no data <BR>";}
?>
      </td>
      <td align="left" valign="top"><?php
  		$sqlquery="SELECT * FROM `tbemplanguagea` WHERE `empid`='$empid'";
		$Rquery=sql_query($sqlquery);
		$i=0;
		while($data=sql_fetch_array($Rquery)){
			$i++;
			$temp =$data['langid']." / ".$data['authority'];
			echo " (".$i.") ".$temp ."<BR>";
			if ($data['updated']>=$graphdatepicker && $data['updated']<=$graphdatepicker2) {
					$impcnt++;
					$improve.="(".$impcnt.") "."Language : ".$temp." / Update ".$data['updated']."<BR>";
					$improve.="-----------------------------------------------------------------------------------------------<BR>";
			}
		}
		if ($i==0) {echo "no data <BR>";}
?></td>
    </tr>
    <tr>
      <td colspan="4" valign="top">------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</td>
      </tr>
    <tr>
      <td valign="top">7.</td>
      <td valign="top">Skill</td>
      <td align="left" valign="top">
<?php
  		$sqlquery="SELECT * FROM `tbttitlea_skill` WHERE `titleid`='$titleid'";
		$Rquery=sql_query($sqlquery);
		$i=0;
		while($data=sql_fetch_array($Rquery)){
			$i++;
			$temp=$data['skill'];
			echo " (".$i.") ".$temp."<BR>";
		}
		if ($i==0) {echo "no data <BR>";}
?>
      </td>
      <td align="left" valign="top"><?php
  		$sqlquery="SELECT * FROM `tbempskillsa` WHERE `empid`='$empid'";
		$Rquery=sql_query($sqlquery);
		$i=0;
		while($data=sql_fetch_array($Rquery)){
			$i++;
			$temp =$data['skills'];
			echo " (".$i.") ".$temp ."<BR>";
			if ($data['updated']>=$graphdatepicker && $data['updated']<=$graphdatepicker2) {
					$impcnt++;
					$improve.="(".$impcnt.") "."Skill : ".$temp." / Update ".$data['updated']."<BR>";
					$improve.="-----------------------------------------------------------------------------------------------<BR>";
			}
		}
		if ($i==0) {echo "no data <BR>";}
?></td>
    </tr>
    <tr>
      <td colspan="4" valign="top">------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</td>
      </tr>
    <tr>
      <td valign="top">8.</td>
      <td valign="top">Experience</td>
      <td align="left" valign="top"><?php
  		$sqlquery="SELECT * FROM `tbttitlea_experien` WHERE `titleid`='$titleid'";
		$Rquery=sql_query($sqlquery);
		$i=0;
		while($data=sql_fetch_array($Rquery)){
			$i++;
			$temp=$data['experien'];
			echo " (".$i.") ".$temp."<BR>";
		}
		if ($i==0) {echo "no data <BR>";}
?></td>
      <td align="left" valign="top"><?php
  		$sqlquery="SELECT * FROM `tbempexprhista` WHERE `empid`='$empid'";
		$Rquery=sql_query($sqlquery);
		$i=0;
		while($data=sql_fetch_array($Rquery)){
			$i++;
			$temp =$data['company']." / ".$data['datefr']."-".$data['datetl'];
			echo " (".$i.") ".$temp ."<BR>";
			if ($data['datetl']>=$graphdatepicker && $data['datetl']<=$graphdatepicker2) {
					$impcnt++;
					$improve.="(".$impcnt.") "."Experience : ".$temp."<BR>";
					$improve.="-----------------------------------------------------------------------------------------------<BR>";
			}
		}
		if ($i==0) {echo "no data <BR>";}
?></td>
    </tr>
    <tr>
      <td colspan="4" valign="top">------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</td>
      </tr>
    <tr>
      <td valign="top">&nbsp;</td>
      <td valign="top">&nbsp;</td>
      <td align="left" valign="top">&nbsp;</td>
      <td align="left" valign="top">&nbsp;</td>
    </tr>
    <tr>
      <td valign="top">&nbsp;</td>
      <td valign="top">&nbsp;</td>
      <td align="left" valign="top">&nbsp;</td>
      <td align="left" valign="top">&nbsp;</td>
    </tr>
  </table>
  <table width="955" border="0">
    <tr>
      <td align="left" valign="top" bgcolor="#F9F9FA"><left>
        <p>5. LOG HISTORY IMPROVEMENT PERFORMANCE <?php echo " ( ".$graphdatepicker2YY." - ".$graphdatepickerYY." )";?></p>
      </left></td>
    </tr>
  </table>
  <table width="955" border="0">
    <tr>
      <td width="37">&nbsp;</td>
      <td width="908"><?php if ($improve!=""){
		  			echo $improve;
	  			}else{
					echo "no information of the duration of that date";
				}
		  ?></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
  </table>
  <table width="955" border="0">
    <tr>
      <td align="left" valign="top" bgcolor="#F9F9F9"><left>
        <p>6. ATTENDANCE PERFORMANCE</p>
      </left></td>
    </tr>
</table>
  <table width="956" border="0">
    <tr>
      <td width="805">      <left>
        <p><span id="myChart1Container_att<?php echo $n; ?>">Loading FusionCharts!</span>
          <script type="text/javascript">
	$('#myChart1Container_att<?php echo $n; ?>').insertFusionCharts({
		swfPath: "Charts/",
		id: "chart1",
		width: "950",
		height: "300",		
		dataFormat: "XMLData",
		wMode: "transparent",
		swpath: "Flash",
		type: "MSColumn3DLineDY",
		data: "<graph caption='<?php echo "Time Performance Indicator ".$startdate1." - ".$datepicker2;?>' xAxisName='Monthly' PYAxisName='Days' SYAxisName='Value' SYAxisMaxValue='30' PYAxisMaxValue='30' showValues='0' numberPrefix='' numberSuffix='' decimalPrecision='0'>" +
   "<categories>" +
	<?php for($i=1;$i<=12;$i++){?>
      "<category name='<?php echo $startdate[$i];?>' />" +
	<?php } ?> 
   "</categories>" +
   
   		"<dataset seriesName='Present' color='00FF'>" +
		<?php for($i=1;$i<=12;$i++){?>
      		"<set value='<?php echo $masuk[$i]?>' />" +
		<?php } ?> 
   		"</dataset>" +

   		"<dataset seriesName='Absent' color='D64646'>" +
		<?php for($i=1;$i<=12;$i++){?>
      		"<set value='<?php echo $tdk_masuk[$i];?>' />" +
		<?php } ?> 
   		"</dataset>" +

   		"<dataset seriesName='Late' color='F6BD0F'>" +
		<?php for($i=1;$i<=12;$i++){?>
      		"<set value='<?php echo $late[$i];?>' />" +
		<?php } ?> 
   		"</dataset>" +

   		"<dataset seriesName='Off day' color='006600'>" +
		<?php for($i=1;$i<=12;$i++){?>
      		"<set value='<?php echo $lbr_kerja[$i];?>' />" +
		<?php } ?> 
   		"</dataset>" +

   		"<dataset seriesName='Holiday' color='6DCFF6'>" +
		<?php for($i=1;$i<=12;$i++){?>
      		"<set value='<?php echo $hari_libur[$i];?>' />" +
		<?php } ?> 
   		"</dataset>" +

	
	   "<dataset seriesName='Overtime' color='008E8E' parentYAxis='S' lineThickness='6'>" +
		<?php for($i=1;$i<=12;$i++){?>
      		"<set value='<?php echo $vt_overtime[$i]?>' />" +
		<?php } ?> 
   		"</dataset>" +
    
"</graph>"
	});

	 </script></p>
      </left></td>
      <td width="141">&nbsp;</td>
    </tr>
  </table>
  <table width="954" border="0">
    <tr>
      <td colspan="10">=======================================================================================================</td>
      </tr>
    <tr>
      <td width="89" align="center" valign="top" bgcolor="#F9F9F9">Month</td>
      <td width="205" align="center" valign="top" bgcolor="#F9F9F9">Present</td>
      <td width="205" align="center" valign="top" bgcolor="#F9F9F9"><p>Present (hour)</p></td>
      <td width="646" align="center" valign="top" bgcolor="#F9F9F9">Present at holiday</td>
      <td width="646" align="center" valign="top" bgcolor="#F9F9F9">Absent</td>
      <td width="646" align="center" valign="top" bgcolor="#F9F9F9">Late</td>
      <td width="646" align="center" valign="top" bgcolor="#F9F9F9">Overtime</td>
      <td width="646" align="center" valign="top" bgcolor="#F9F9F9">Not Complete</td>
      <td width="646" align="center" valign="top" bgcolor="#F9F9F9">Off day</td>
      <td width="646" align="center" valign="top" bgcolor="#F9F9F9">Holiday</td>
    </tr>
    <tr>
      <td colspan="10">=======================================================================================================</td>
      </tr>
	<?php for($i=1;$i<=12;$i++){?>
    <tr>
      <td align="center"><?php  echo $startdate[$i];?></td>
      <td align="center"><?php echo ($masuk[$i]<=0.1?0:$masuk[$i]);?></td>
      <td align="center"><?php echo $tot_jam_kerja[$i];?></td>
      <td align="center"><?php echo ($masuklibur[$i]<=0.1?0:$masuklibur[$i]);?></td>
      <td align="center"><?php echo ($tdk_masuk[$i]<=0.1?0:$tdk_masuk[$i]);?></td>
      <td align="center"><?php echo ($late[$i]<=0.1?0:$late[$i]);?></td>
      <td align="center"><?php echo $real_overtime[$i];?></td>
      <td align="center"><?php echo ($tdk_lengkap[$i]<=0.1?0:$tdk_lengkap[$i]);?></td>
      <td align="center"><?php echo ($lbr_kerja[$i]<=0.1?0:$lbr_kerja[$i]);?></td>
      <td align="center"><?php echo ($hari_libur[$i]<=0.1?0:$hari_libur[$i]);?></td>
    </tr>
    <tr>
      <td colspan="10">------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</td>
      </tr>
    <?php } ?>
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

