    <p>
<?php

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
				LoadScore($datepickerYY,$datepicker2YY);

				$y=0;
				for ($yy=$datepickerYY;$yy<=$datepicker2YY;$yy++) {
				  $y++;
				  $emp_count_division[$y][$i_div]=$emp_count;
				  // Ambil dari tabel tbapredita_comp
				  //************************* Belum di filter tahun dan bulan
				  $sqlquery="SELECT * FROM `hr_aprsl`.`tbapredita_quis` WHERE `aprid`='$aprid' order by `numberapr` asc";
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
					$query="select `descrquis` from `hr_aprsl`.`tbaprquislista` where `idquis`='$Tidcomp'";
					$mysql=sql_query($query);
					while($r=sql_fetch_array($mysql)){
						$compdescr[$n]=$r["descrquis"];
					} //from while
			
					$ttl_subcompvalue[$y][$n]=0;
			
					//************************* Belum di filter tahun dan bulan
					$query="select * from `hr_aprsl`.`tbaprquisa` where `idquis`='$Tidcomp' AND substring(datefr,1,4)<='$yy' AND substring(datetl,1,4)>='$yy' order by `numberquest` asc";
					//echo $query."<BR>";
					$mysql=sql_query($query);
					$countquest[$y][$n]=sql_num_rows($mysql);
					while($r=sql_fetch_array($mysql)){
						$i++;
						$askdesc[$y][$n][$i]=$r["askdesc"];
						$choice[$y][$n][$i]=$r["choicea"].",".$r["choiceb"].",".$r["choicec"].",".$r["choiced"].",".$r["choicee"];
						$weight[$y][$n][$i]=$r["weighta"].",".$r["weightb"].",".$r["weightc"].",".$r["weightd"].",".$r["weighte"];
						switch ($quisscore[$y][$n][$i]){
							case "a":
									$compeval[$y][$n][$i]="(".$quisscore[$y][$n][$i].") ".$r["choicea"];
									$compvalue[$y][$n][$i]=$r["weighta"];
									break;
							case "b":
									$compeval[$y][$n][$i]="(".$quisscore[$y][$n][$i].") ".$r["choiceb"];
									$compvalue[$y][$n][$i]=$r["weightb"];
									break;
							case "c":
									$compeval[$y][$n][$i]="(".$quisscore[$y][$n][$i].") ".$r["choicec"];
									$compvalue[$y][$n][$i]=$r["weightc"];
									break;
							case "d":
									$compeval[$y][$n][$i]="(".$quisscore[$y][$n][$i].") ".$r["choiced"];
									$compvalue[$y][$n][$i]=$r["weightd"];
									break;
							case "e":
									$compeval[$y][$n][$i]="(".$quisscore[$y][$n][$i].") ".$r["choicee"];
									$compvalue[$y][$n][$i]=$r["weighte"];
									break;
			
						}
						$ttl_subcompvalue[$y][$n]+=$compvalue[$y][$n][$i];
						//echo "H".$compvalue[$y][$n][$i]."<BR>";
						
					} //from while($r=sql_fetch_array($mysql)){ ...
					//echo $empid." Tahun : ".$y." ".$ttl_subcompvalue[$y][$n]."<BR>";
					$ttl_subcompvalue[$y][$n]=$ttl_subcompvalue[$y][$n]/$countquest[$y][$n];
					//echo $y." ".$ttl_subcompvalue[$y][$n]."<BR>";
				  } //from while($data=sql_fetch_array($Rquery)){....

				  for ($n=1;$n<=$counttable;$n++) {
					 $ttl_compvalue[$y]+=$ttl_subcompvalue[$y][$n];
				  }
				  $ttl_compvalue[$y]=$ttl_compvalue[$y]/$counttable;
				  //echo $empid." ".$y." ".$ttl_compvalue[$y]."<BR>";

				  $ttl_compvalue_division[$y][$i_div]+=$ttl_compvalue[$y];

				} //for ($yy=$datepickerYY;$yy<=$datepicker2YY;$yy++) {.....

				//echo $ttl_compvalue_division[$y][$i_div]."<BR>";
	
			}//while($r_emp=sql_fetch_array...

		}//for ($i_div=1;$i_div<=$...

		for ($i_div=1;$i_div<=$count_arr_division;$i_div++) {
			$y=0;
			for ($yy=$datepickerYY;$yy<=$datepicker2YY;$yy++) {
				$y++;
				$ttl_compvalue_division[$y][$i_div] = $ttl_compvalue_division[$y][$i_div] / $emp_count_division[$y][$i_div];
				//echo "Jml : ".$emp_count_division[$y][$i_div]."<BR>";
				//echo $y." ".$ttl_compvalue_division[$y][$i_div]."<BR>";
			}
			$ttl_compvalue_company[$y]+=$ttl_compvalue_division[$y][$i_div];
		}
		
		$ttl_compvalue_company[$y]=$ttl_compvalue_company[$y]/($i_div-1);
		
		$countyear=$y;

		$name=array("A","A","B","C","D","E","F","G","H");
		$colors = array('AFD8F8','F6BD0F','8BBA00','FF8E46','008E8E','D64646','8E468E','588526','B3AA00','008ED6','9D080D','A186BE','CC6600','FDC689','ABA000','F26D7D','FFF200','0054A6','F7941C','CC3300','006600','663300','6DCFF6'); 

	if ($viewgraphics==1){
?>
    </p>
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
	"<set name='<?php echo $name[$n]."-".$arr_division[$n]; ?>' value='<?php echo $emp_count_division[$y][$n]; ?>' color='<?php echo $colors[$n]; ?>'/>" +
		<?php } ?>
		"</graph>"
	});
	</script>
  </p></td>
      <td width="585">    
  <p><span id="myChart1Container0">Loading FusionCharts!</span>
    <script type="text/javascript">
	$('#myChart1Container0').insertFusionCharts({
		swfPath: "Charts/",
		id: "chart1",
		width: "380",
		height: "250",		
		dataFormat: "XMLData",
		wMode: "transparent",
		type: "Bar2D",
		data: "<graph caption='Percentage By KPI Performance Result <?php echo $datepicker2YY;?>' xAxisName='Division' YAxisMaxValue='110' yAxisName='Percentase' numberPrefix='' >" +
		<?php 
		$y=$countyear;
		for ($n=1;$n<=$count_arr_division;$n++) { ?>
		"<set name='<?php echo $name[$n]; ?>' value='<?php echo $ttl_compvalue_division[$y][$n]*20; ?>' color='<?php echo $colors[$n]; ?>'/>" +
		<?php } ?>
		"<set name='' value='' color='<?php echo $colors[$n]; ?>'/>" +
		"<set name='Company' value='<?php echo $ttl_compvalue_company[$y]*20; ?>' color='<?php echo $colors[$n]; ?>'/>" +
		"</graph>"
	});
	</script>
  </p></td>
    </tr>
      <tr>
        <td>&nbsp;</td>
        <td align="center" valign="middle" bgcolor="#F9F9F9"><h3 class="ui-state-error-text"><strong><?php echo $conclusion; ?></strong></h3></td>
      </tr>
    </table>
		
		
    <?php 
		
	for($n=1;$n<=$count_arr_division;$n++) { ?>
  </left>
</p>
</p>
  <table width="959" border="0">
    <tr>
    <td width="364" rowspan="8" align="left" valign="top">
      <left>
        <p><span id="myChart1Container<?php echo $n; ?>">Loading FusionCharts!</span>
          <script type="text/javascript">
	$('#myChart1Container<?php echo $n; ?>').insertFusionCharts({
		swfPath: "Charts/",
		id: "chart1",
		width: "400",
		height: "300",		
		dataFormat: "XMLData",
		wMode: "transparent",
		swpath: "Flash",
		type: "Pie2D",
		type: "Column3D",
		type: "Area2D",
		type: "Line2D",
		type: "Doughnut2D",
		type: "Funnel",
		type: "Bar2D",
		type: "MSColumn3D",
		type: "MSColumn3DLineDY",
		data: "<graph caption='<?php echo $arr_division[$n]?>' xAxisName='<?php echo $durationid?>' PYAxisName='Weight' SYAxisName='Weight' SYAxisMaxValue='110' PYAxisMaxValue='110' showValues='0' numberPrefix='' numberSuffix='' decimalPrecision='0'>" +
   "<categories>" +
	<?php for($y=$datepickerYY;$y<=$datepicker2YY;$y++){?>
      "<category name='<?php echo $y;?>' />" +
	<?php } ?> 
   "</categories>" +
   "<dataset seriesName='Score' color='<?php echo $colors[$n+5];?>'>" +
	<?php for($y=1;$y<=$countyear;$y++){?>
      "<set value='<?php echo $ttl_compvalue_division[$y][$n]*20?>' />" +
	<?php } ?> 
   "</dataset>" +
   "<dataset seriesName='Score Line' color='<?php echo $colors[4];?>' parentYAxis='S' lineThickness='6'>" +
	<?php for($y=1;$y<=$countyear;$y++){?>
      "<set value='<?php echo $ttl_compvalue_division[$y][$n]*20?>' />" +
	<?php } ?> 
   "</dataset>" +
"</graph>"
	});

	      </script></p>
      </left></td>
    <td width="194" align="left" valign="middle">&nbsp;</td>
    <td width="387" align="left" valign="middle">&nbsp;</td>
  </tr>
  <tr>
    <td align="left" valign="middle">&nbsp;</td>
    <td align="left" valign="middle">&nbsp;</td>
  </tr>
  <tr>
    <td align="left" valign="middle">Employee evaluated</td>
    <td align="left" valign="middle"><?php echo $emp_count_division[$countyear][$n];?> person(s)</td>
  </tr>
  <tr>
    <td align="left" valign="middle">Division</td>
    <td align="left" valign="middle"><textarea name="compdescr<?php echo $n; ?>" cols="45" readonly="readonly" id="compdescr<?php echo $n; ?>" style="background:#FFF"><?php echo $arr_division[$n]; ?></textarea></td>
  </tr>
  <tr>
    <td align="left" valign="middle">&nbsp;</td>
    <td align="left" valign="middle">&nbsp;</td>
  </tr>
  <tr>
    <td align="left" valign="middle">&nbsp;</td>
    <td align="left" valign="middle">&nbsp;</td>
  </tr>
  <tr>
    <td align="left" valign="middle">&nbsp;</td>
    <td align="left" valign="middle">&nbsp;</td>
  </tr>
  <tr>
    <td align="left" valign="middle">&nbsp;</td>
    <td align="left" valign="middle">&nbsp;</td>
  </tr>
</table>
<left>
  <?php 
  }//for($n=1;$n<=1;$n++) {
  ?>
</left>

<p>
  <?php
	$y=0;
	for ($yy=$datepickerYY;$yy<=$datepicker2YY;$yy++) {
    $y++;

	for ($n=1;$n<=$counttable;$n++){
?>
  <span style="width:100%; text-align:right; height:25px; padding-top:10px;">
  <input type="hidden" name="counttable" id="counttable" value="<?php echo $counttable;?>" />
  </span> <span style="width:100%; text-align:right; height:25px; padding-top:10px;">
  <input type="hidden" name="countyear" id="countyear" value="<?php echo $countyear;?>" />
  </span></p>
<p>
  <?php  // Ambil dari tabel tbapredita_comp
		}// from for ($n=1;$n<=$countt.....
		}// from for ($y=1;$y<=$county.....
	}//if ($viewgraphics==1) 

  ?>
</p>
