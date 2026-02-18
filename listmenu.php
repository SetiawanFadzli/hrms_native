<?php
	truncate_tbsecmenulista(); //delete all

//*********************************************************************************************
//ORGANIZATION
$modulename="ORGANIZATION"; $mainmenu=""; $submenu=""; $valuemenu="MainOrg.php"; $statusmenu="1module"; $countmenu=0; $imagesmenu="images/IconOrganization.gif"; insert();
  		$mainmenu="ORGANIZATION"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Company"; $valuemenu="organization.php?menu=tbtlistcompanya.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Division"; $valuemenu="organization.php?menu=tbtlistdivisiona.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Department"; $valuemenu="organization.php?menu=tbtlistdepta.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			//$submenu="Title"; $valuemenu="organization.php?menu=tbtlisttitlea.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Position"; $valuemenu="organization.php?menu=tbtlistpositiona.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Group Division"; $valuemenu="organization.php?menu=tbtlistgrdivisiona.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Vision Mission"; $valuemenu="organization.php?menu=tbtlistvisimisia.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Organization Structure"; $valuemenu="organization.php?menu=tbtstructurea.php"; $statusmenu="3sub"; $countmenu+=1; insert();
  		/*$mainmenu="SETTING"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Company Policy"; $valuemenu="tbtlistcomppolicya.php"; $statusmenu="3sub"; $countmenu+=1; insert();*/
  		$mainmenu="SETTING"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Company ID"; $valuemenu="settings.php?menu=tbtlistcompsetting.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			//$submenu="Division ID"; $valuemenu="settings.php?menu=tbtlistdivsetting.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Company Policy"; $valuemenu="settings.php?menu=tbtcompolicyimagea.php"; $statusmenu="3sub"; $countmenu+=1; insert();

//*********************************************************************************************
//EMPLOYEE
$modulename="EMPLOYEE"; $mainmenu=""; $submenu=""; $valuemenu="MainEmp.php"; $statusmenu="1module"; $countmenu=0; $imagesmenu="images/IconEmployee.gif";insert();
  		$mainmenu="EMPLOYEE"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Employee Master Data"; $valuemenu="employee.php?menu=tbemplista.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			//$submenu="Master Personal"; $valuemenu="tbemplistpersa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Employee Salary"; $valuemenu="employee.php?menu=tbemplistsalarya.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Employee Log Data"; $valuemenu="employee.php?menu=tbemplistloga.php"; $statusmenu="3sub"; $countmenu+=1; insert();
		$mainmenu="OTHERS INFORMATION"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();			
			$submenu="Employee Hiring Date"; $valuemenu="employee.php?menu=tbempjoin.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Employee Resign Date"; $valuemenu="employee.php?menu=tbempquit.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Incomplete Data Employee"; $valuemenu="employee.php?menu=tbemplistincompletea.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="My Inbox History"; $valuemenu="employee.php?menu=tbemplistinhist.php"; $statusmenu="3sub"; $countmenu+=1; insert();
		$mainmenu="EMPLOYEE CAREER"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();	
			$submenu="Employee Transfer"; $valuemenu="employee.php?menu=tbemplisttransfera.php"; $statusmenu="3sub"; $countmenu+=1; insert();
		$mainmenu="LETTER of EMPLOYEE"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();	
			$submenu="Memorandum / Mistake"; $valuemenu="employee.php?menu=tbempmemorandum.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Award"; $valuemenu="employee.php?menu=tbempaward.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Resign / Retired"; $valuemenu="employee.php?menu=tbempresreta.php"; $statusmenu="3sub"; $countmenu+=1; insert();
  		$mainmenu="REPORT"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Employee Active"; $valuemenu="employee_report.php?menu=rptempactivea.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Resign / Retired"; $valuemenu="employee_report.php?menu=rptempresret.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Family"; $valuemenu="employee_report.php?menu=rptempfamily.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Contract"; $valuemenu="employee_report.php?menu=rptempappointltra.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Memorandum"; $valuemenu="employee_report.php?menu=rptempmemorandum.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Award"; $valuemenu="employee_report.php?menu=rptempaward.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Training"; $valuemenu="employee_report.php?menu=rptemptraininga.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			//$submenu="Career"; $valuemenu="employee_report.php?menu=rptempcareera.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Equipment"; $valuemenu="employee_report.php?menu=rptempequipmenta.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Mistake"; $valuemenu="employee_report.php?menu=rptempmistakea.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Sick"; $valuemenu="employee_report.php?menu=rptempsicksa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Education"; $valuemenu="employee_report.php?menu=rptempeducationa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Language"; $valuemenu="employee_report.php?menu=rptemplanguagea.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Test Result"; $valuemenu="employee_report.php?menu=rptemprslta.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Others"; $valuemenu="employee_report.php?menu=rptempothera.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Work Experience"; $valuemenu="employee_report.php?menu=rptempexprhista.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Mutation"; $valuemenu="employee_report.php?menu=rptempmutationa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Employee CV"; $valuemenu="employee_report.php?menu=rptempcva.php"; $statusmenu="3sub"; $countmenu+=1; insert();
  		$mainmenu="GRAPHIC"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Manpower"; $valuemenu="employee_graphic.php?menu=graphmanpowera.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Employee Turnover"; $valuemenu="employee_graphic.php?menu=graphturnovera.php"; $statusmenu="3sub"; $countmenu+=1; insert();
  		/*$mainmenu="TABLE"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Fields"; $valuemenu="tbtlistfielda.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Education"; $valuemenu="tbtlisteducationa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Industry"; $valuemenu="tbtlistindustrya.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Specialization"; $valuemenu="tbtlistspecializa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Retire Age"; $valuemenu="tbtretiring.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Role"; $valuemenu="tbtlistrolea.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Skill"; $valuemenu="tbtlistskilla.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Certificate"; $valuemenu="tbtlistCertifica.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Experience"; $valuemenu="tbtlistexperiena.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Language"; $valuemenu="tbtlistlanga.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Health"; $valuemenu="tbtlisthealtha.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Hobby"; $valuemenu="tbtlisthobbya.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Area Environment"; $valuemenu="tbtlistenvirona.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Area Regional"; $valuemenu="tbtlistregiona.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Nationality"; $valuemenu="tbtlistnationa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Ethnic Identity"; $valuemenu="tbtlistethnica.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Import Data MS. Excel"; $valuemenu="tbempimpexca.php"; $statusmenu="3sub"; $countmenu+=1; insert();*/
		$mainmenu="SETTING"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Emp. ID"; $valuemenu="settings.php?menu=tbtlistempsetting.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Field"; $valuemenu="settings.php?menu=tbtlistfielda.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Education"; $valuemenu="settings.php?menu=tbtlisteducationa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Industry"; $valuemenu="settings.php?menu=tbtlistindustrya.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Specialization"; $valuemenu="settings.php?menu=tbtlistspecializa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Retirement"; $valuemenu="settings.php?menu=tbtretiring.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Task"; $valuemenu="settings.php?menu=tbtlistrolea.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Skill"; $valuemenu="settings.php?menu=tbtlistskilla.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Certificate"; $valuemenu="settings.php?menu=tbtlistCertifica.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Experience"; $valuemenu="settings.php?menu=tbtlistexperiena.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Language"; $valuemenu="settings.php?menu=tbtlistlanga.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Health"; $valuemenu="settings.php?menu=tbtlisthealtha.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Hobby"; $valuemenu="settings.php?menu=tbtlisthobbya.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Working Area"; $valuemenu="settings.php?menu=tbtlistenvirona.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Regional Area"; $valuemenu="settings.php?menu=tbtlistregiona.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			// $submenu="Nationality"; $valuemenu="settings.php?menu=tbtlistnationa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Ethnic Identity"; $valuemenu="settings.php?menu=tbtlistethnica.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Warning Letter"; $valuemenu="settings.php?menu=tbtlistwarnleta.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Nation"; $valuemenu="settings.php?menu=tbtlistnegaraa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Province"; $valuemenu="settings.php?menu=tbtlistprovinsia.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="City/District"; $valuemenu="settings.php?menu=tbtlistkotakaba.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Import Data MS. Excel"; $valuemenu="settings.php?menu=tbempimpexca.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Import Data CSV"; $valuemenu="settings.php?menu=tbempimpexca_csv.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Export Data to CSV"; $valuemenu="settings.php?menu=tbempexpexca.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			
//*********************************************************************************************
//ATTENDANCE
$modulename="ATTENDANCE"; $mainmenu=""; $submenu=""; $valuemenu="MainTas.php"; $statusmenu="1module"; $countmenu=0; $imagesmenu="images/IconAttendance.gif";insert();
  		$mainmenu="ATTENDANCE"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Early Out Permit"; $valuemenu="attendance.php?menu=tbalistearlyouta.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Late Permit"; $valuemenu="attendance.php?menu=tbalistlatepermita.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Leave Permit"; $valuemenu="attendance.php?menu=tbalistleavepermita.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Manual Input"; $valuemenu="attendance.php?menu=tbalistmanualinputsa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Overtime Letter"; $valuemenu="attendance.php?menu=tbalistovertimea.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Overtime Assignment"; $valuemenu="attendance.php?menu=tbalistovertimea_assign.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			//$submenu="Personal Shift Change"; $valuemenu="attendance.php?menu=tbalistshiftchangea.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Re-Entry Permit"; $valuemenu="attendance.php?menu=tbalistreentrypermita.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Other Leave"; $valuemenu="attendance.php?menu=tbalistotherleavea.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="WFH Request"; $valuemenu="attendance.php?menu=tbalistwforequesta.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			//$submenu="Shift Schedule"; $valuemenu="attendance.php?menu=tbashiftschedulea.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			//$submenu="Time Schedule"; $valuemenu="attendance.php?menu=tbalisttimeschedulea.php"; $statusmenu="3sub"; $countmenu+=1; insert();
		//	$submenu="Attendance Data Correction"; $valuemenu="attendance.php?menu=tbacorrectiona.php"; $statusmenu="3sub"; $countmenu+=1; insert();
  		$mainmenu="ATTENDANCE PROCESS"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Attendance Process"; $valuemenu="attendance.php?menu=tbaprocessa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Attendance Correction"; $valuemenu="attendance.php?menu=tbacorrectiona.php"; $statusmenu="3sub"; $countmenu+=1; insert();
  		$mainmenu="REPORT"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Daily"; $valuemenu="attendance_report.php?menu=rptadailytsa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Weekly"; $valuemenu="attendance_report.php?menu=rptaweeklytsa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Recapitulation"; $valuemenu="attendance_report.php?menu=rptarecapitulationa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Late"; $valuemenu="attendance_report.php?menu=rptadetailcomelatetsa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Leave"; $valuemenu="attendance_report.php?menu=rptadetailleavetsa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Monthly Leave"; $valuemenu="attendance_report.php?menu=rptamonthlyleavetsa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Overtime"; $valuemenu="attendance_report.php?menu=rptaovertimea.php"; $statusmenu="3sub"; $countmenu+=1; insert();
  		$mainmenu="GRAPHIC"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Present"; $valuemenu="attendance_graphic.php?menu=graphpresenta.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Absent"; $valuemenu="attendance_graphic.php?menu=graphabsenta.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Working Hour"; $valuemenu="attendance_graphic.php?menu=graphworkhoura.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Overtime"; $valuemenu="attendance_graphic.php?menu=graphovertimea.php"; $statusmenu="3sub"; $countmenu+=1; insert();
  		$mainmenu="SETTING"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Cut Off"; $valuemenu="settings.php?menu=tbtlistcutoffa.php"; $statusmenu="3sub"; $countmenu+=1; insert();	
			$submenu="Holiday"; $valuemenu="settings.php?menu=tbtlistholidaya.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Project"; $valuemenu="settings.php?menu=tbtlistprojecta.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Overtime Table"; $valuemenu="settings.php?menu=tbpayovertma.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Ramadhan"; $valuemenu="settings.php?menu=tbtlistramadhana.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Late Fines"; $valuemenu="settings.php?menu=tbtlistlatea.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Leave"; $valuemenu="settings.php?menu=tbtlistleavea.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Shift"; $valuemenu="settings.php?menu=tbtshifta.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Standard Working Days"; $valuemenu="settings.php?menu=tbtliststandardworka.php"; $statusmenu="3sub"; $countmenu+=1; insert();	
			$submenu="Import Data"; $valuemenu="settings.php?menu=tbaimpexca.php"; $statusmenu="3sub"; $countmenu+=1; insert();

//*******************************************************************************************************************************************************************
//ADMIN
$modulename="ADMIN"; $mainmenu=""; $submenu=""; $valuemenu="MainAdm.php"; $statusmenu="1module"; $countmenu=0; $imagesmenu="images/IconAdministration.gif";insert();
  		$mainmenu="ADMINISTRATION"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Management User"; $valuemenu="admin.php?menu=tbsecusrmgta.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Menu Access Security"; $valuemenu="admin.php?menu=tbsecmenuaccessa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Employee Access Security"; $valuemenu="admin.php?menu=tbseccompaccessa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="IP Configuration"; $valuemenu="admin.php?menu=tbseckonipa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
  		$mainmenu="REPORT"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="User Activities"; $valuemenu="admin_report.php?menu=rptsecactivitya.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="User Change"; $valuemenu="admin_report.php?menu=rptsecchangea.php"; $statusmenu="3sub"; $countmenu+=1; insert();
  		$mainmenu="SETTING"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Salary Information Restriction"; $valuemenu="settings.php?menu=tbsecdenyviewa.php"; $statusmenu="3sub"; $countmenu+=1; insert();

//*********************************************************************************************
//MAINTENANCE
$modulename="MAINTENANCE"; $mainmenu=""; $submenu=""; $valuemenu="MainUnder.php"; $statusmenu="1module"; $countmenu=0; $imagesmenu="images/IconMaintenance.gif";insert();
  		$mainmenu="SYSTEM MAINTENANCE"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Backup Data"; $valuemenu="maintenance.php?menu=tbbackupa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Recovery Data"; $valuemenu="maintenance.php?menu=tbrestorea.php"; $statusmenu="3sub"; $countmenu+=1; insert();

//*********************************************************************************************

//OFFICE EQUIPMENT
$modulename="EQUIPMENT"; $mainmenu=""; $submenu=""; $valuemenu="MainEquipment.php"; $statusmenu="1module"; $countmenu=0; $imagesmenu="images/IconEquipment.gif";insert();
  		$mainmenu="OFFICE EQUIPMENT"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Equipment Needed by Employees"; $valuemenu="equipment.php?menu=tbequipneedlista.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Submited Equipment"; $valuemenu="equipment.php?menu=tbequipsubmtlsta.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Returned Equipment"; $valuemenu="equipment.php?menu=tbequipretrnlsta.php"; $statusmenu="3sub"; $countmenu+=1; insert();
  		$mainmenu="REPORT"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="List of Equipment"; $valuemenu="equipment_report.php?menu=rptequipmentflra.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Submited Equipment"; $valuemenu="equipment_report.php?menu=rptequipsubmtflra.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Returned Equipment"; $valuemenu="equipment_report.php?menu=rptequipretrnflra.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Reminder Report"; $valuemenu="equipment_report.php?menu=rptequipremflra.php"; $statusmenu="3sub"; $countmenu+=1; insert();
  		/*$mainmenu="TABLE"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="List of Equipment"; $valuemenu="tbequipmentlist.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Power Resource"; $valuemenu="tbequipresourcelist.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Type of Equipment"; $valuemenu="tbequiptypelist.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Placement Location"; $valuemenu="tbequiplocationlist.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Category of Equipment"; $valuemenu="tbequipcategorylist.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Ownership of Equipment"; $valuemenu="tbequipownershiplist.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Condition of Equipment"; $valuemenu="tbequipcondlist.php"; $statusmenu="3sub"; $countmenu+=1; insert();*/
		$mainmenu="SETTING"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="List of Equipment"; $valuemenu="settings.php?menu=tbequipmentlist.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Resources Of Equipment"; $valuemenu="settings.php?menu=tbequipresourcelist.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Type of Equipment"; $valuemenu="settings.php?menu=tbequiptypelist.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Location Place"; $valuemenu="settings.php?menu=tbequiplocationlist.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Category of Equipment"; $valuemenu="settings.php?menu=tbequipcategorylist.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Ownership of Equipment"; $valuemenu="settings.php?menu=tbequipownershiplist.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Condition of Equipment"; $valuemenu="settings.php?menu=tbequipcondlist.php"; $statusmenu="3sub"; $countmenu+=1; insert();	

//*********************************************************************************************

//PAYROLL
$modulename="PAYROLL"; $mainmenu=""; $submenu=""; $valuemenu="MainPayroll.php"; $statusmenu="1module"; $countmenu=0; $imagesmenu="images/IconPayroll.gif";insert();
		$mainmenu="EXPORT TO e-SPT"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			//$submenu="1721 A1 (Monthly)"; $valuemenu="payroll.php?menu=tbpayempbp.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="BP 1721 A1"; $valuemenu="payroll.php?menu=tbpayempbp.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			
  		$mainmenu="PAYROLL and TAX"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Payroll Calculation"; $valuemenu="payroll.php?menu=tbpayprocessa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Payroll Lock"; $valuemenu="payroll.php?menu=tbpaylockprocessa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			//$submenu="Payroll History"; $valuemenu="payroll.php?menu=tbpayhistory.php"; $statusmenu="3sub"; $countmenu+=1; insert();
  		$mainmenu="EXTERNAL DATA"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Import Data"; $valuemenu="payroll.php?menu=tbpayimportprocessa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
	  	$mainmenu="REPORT"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Salary Slip"; $valuemenu="payroll_report.php?menu=rptpayslipgajia.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="PPH21"; $valuemenu="payroll_report.php?menu=rptpaypph21detaila.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="PPH21 Yearly"; $valuemenu="payroll_report.php?menu=rptpaypph21yearlya.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			//$submenu="Emp.Status"; $valuemenu="payroll_report.php?menu=rptpayempstatusa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			//$submenu="Labour Report"; $valuemenu="rptpaylaboura.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Salary Recapitulation Detail"; $valuemenu="payroll_report.php?menu=rptpayrekapslipa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Bank Payment Instruction"; $valuemenu="payroll_report.php?menu=rptpayinstbanka.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			//$submenu="Cash Payment Instruction"; $valuemenu="payroll_report.php?menu=rptpayinstcasha.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="BPJS"; $valuemenu="payroll_report.php?menu=rptpaybpjsa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Jamsostek"; $valuemenu="payroll_report.php?menu=rptpayjamsosteka.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Detail Employee Salary History"; $valuemenu="payroll_report.php?menu=rptpaydetailslipa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			//$submenu="Monthly Employee Salary History"; $valuemenu="rptpaymonthlyslipa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Annual Employee Salary History"; $valuemenu="payroll_report.php?menu=rptpayannuala.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			// $submenu="SPT Periode"; $valuemenu="payroll_report.php?menu=rptpayspta.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="SPT 1721 A1 (Yearly)"; $valuemenu="payroll_report.php?menu=rptpaysptA1a.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="SPT 1721 A1 Detail"; $valuemenu="payroll_report.php?menu=rptpayspt1721A1deta.php"; $statusmenu="3sub"; $countmenu+=1; insert();
		$mainmenu="GRAPHIC"; $submenu=""; $valuemensu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Salary Graphic"; $valuemenu="payroll_graphic.php?menu=graphsalarya.php"; $statusmenu="3sub"; $countmenu+=1; insert();
  		/*$mainmenu="TABLE"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Grade"; $valuemenu="tbpaylistgradea.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="JOb Grade Category"; $valuemenu="tbpaylistjobgradea.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Group Transaction Table"; $valuemenu="tbpayleveltrka.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="PPh21 Parameters"; $valuemenu="tbpayparama.php"; $statusmenu="3sub"; $countmenu+=1; insert();*/
  		$mainmenu="SETTING"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();		
			$submenu="Grade"; $valuemenu="settings.php?menu=tbpaylistgradea.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Job Allowance"; $valuemenu="settings.php?menu=tbpaylistjobalwa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			// $submenu="Job Grade Category"; $valuemenu="settings.php?menu=tbpaylistjobaa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Group Transaction Table"; $valuemenu="settings.php?menu=tbpaylistleveltrka.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="PPh21 Parameters"; $valuemenu="settings.php?menu=tbpaylistparama.php"; $statusmenu="3sub"; $countmenu+=1; insert();
		
	$modulename="BENEFIT"; $mainmenu=""; $submenu=""; $valuemenu="MainBenefit.php"; $statusmenu="1module"; $countmenu=0; $imagesmenu="images/IconCompensation.gif";insert();
  		$mainmenu="COMPENS AND BENEFIT"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Loan Request"; $valuemenu="benefit.php?menu=tbpaylistloanorda.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Loan Transaction"; $valuemenu="benefit.php?menu=tbpayloantrka.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Other Transaction"; $valuemenu="benefit.php?menu=tbpaylistothertranska.php"; $statusmenu="3sub"; $countmenu+=1; insert();
  		$mainmenu="EXTERNAL DATA"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Import Data"; $valuemenu="benefit.php?menu=tbpayimportbenefita.php"; $statusmenu="3sub"; $countmenu+=1; insert();
  		$mainmenu="REPORT"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Outstanding Loan"; $valuemenu="benefit_report.php?menu=rptpaydetailloana.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Overtime Payment"; $valuemenu="benefit_report.php?menu=rptpayovrtmslipa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
  		$mainmenu="TABLE"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="FEE 13th Table"; $valuemenu="settings.php?menu=tbpaybonusa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			/*$submenu="Loan List Table"; $valuemenu="tbpaylistloanlsta.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			//$submenu="Meal"; $valuemenu="tbpaymeala.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			//$submenu="Overtime Table"; $valuemenu="tbpayovertma.php"; $statusmenu="3sub"; $countmenu+=1; insert();*/
			$submenu="THR Table"; $valuemenu="settings.php?menu=tbpaythra.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			//$submenu="Transport"; $valuemenu="tbpaytransa.php"; $statusmenu="3sub"; $countmenu+=1; insert();*/
  		// $mainmenu="SETTING"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			//$submenu="Bonus Table"; $valuemenu="settings.php?menu=tbpaybonusa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			/*$submenu="Meal Allowance"; $valuemenu="settings.php?menu=tbpaymeala.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Meal Deduction"; $valuemenu="settings.php?menu=tbpaymealdeducta.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Attendance Allowance"; $valuemenu="settings.php?menu=tbpayattda.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Service Allowance"; $valuemenu="settings.php?menu=tbpaymasakerja.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Loan Table"; $valuemenu="settings.php?menu=tbpaylistloanlsta.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="THR Table"; $valuemenu="settings.php?menu=tbpaythra.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Transport Allowance"; $valuemenu="settings.php?menu=tbpaytransa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Transport Deduction"; $valuemenu="settings.php?menu=tbpaytransdeducta.php"; $statusmenu="3sub"; $countmenu+=1; insert();*/

//*********************************************************************************************
//REIMBURSE
/*$modulename="REIMBURSE"; $mainmenu=""; $submenu=""; $valuemenu="MainReimburs.php"; $statusmenu="1module"; $countmenu=0; $imagesmenu="images/IconReimburse.gif";insert();
 		$mainmenu="REIMBURSEMENT"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Reimbursement Request"; $valuemenu="reimburse.php?menu=tbpaylistreimbursea.php"; $statusmenu="3sub"; $countmenu+=1; insert();
  		$mainmenu="EXTERNAL DATA"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Import Data"; $valuemenu="reimburse.php?menu=tbpayimportreimbursea.php"; $statusmenu="3sub"; $countmenu+=1; insert();
  		$mainmenu="REPORT"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Reimbursement Approval"; $valuemenu="reimburse_report.php?menu=rptpayreceivea.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Reimbursement Rejection"; $valuemenu="reimburse_report.php?menu=rptpayrejecta.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="List of Medical"; $valuemenu="reimburse_report.php?menu=rptreimbursemedicala.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="List of Hospital"; $valuemenu="reimburse_report.php?menu=rptreimbursehospitala.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="List of Other"; $valuemenu="reimburse_report.php?menu=rptreimburseothera.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="List of Transport"; $valuemenu="reimburse_report.php?menu=rptreimbursetransa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
  		/*$mainmenu="TABLE"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Medical Table"; $valuemenu="tbpaymedicala.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Hospital Table"; $valuemenu="tbpayhospitala.php"; $statusmenu="3sub"; $countmenu+=1; insert();
  		$mainmenu="SETTING"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Medical Table"; $valuemenu="settings.php?menu=tbpaymedicala.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Hospital Table"; $valuemenu="settings.php?menu=tbpayhospitala.php"; $statusmenu="3sub"; $countmenu+=1; insert();*/

//*********************************************************************************************
//APPRAISAL
$modulename="APPRAISAL"; $mainmenu=""; $submenu=""; $valuemenu="MainAppraisal.php"; $statusmenu="1module"; $countmenu=0; $imagesmenu="images/IconAppraisal.gif";insert();
  		$mainmenu="APPRAISAL"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			//$submenu="KPI - Key Performance"; $valuemenu="appraisal.php?menu=tbapr_kpilista.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Competency Performance"; $valuemenu="appraisal.php?menu=tbapr_complista.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Employee Questionnaire"; $valuemenu="appraisal.php?menu=tbapr_quislista.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			//$submenu="Attendance Performance"; $valuemenu="appraisal.php?menu=tbapr_attlista.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			//$submenu="Log History Performance"; $valuemenu="appraisal.php?menu=tbapr_loglista.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			//$submenu="Position Congruence Performance"; $valuemenu="appraisal.php?menu=tbapr_titlelista.php"; $statusmenu="3sub"; $countmenu+=1; insert();
  		$mainmenu="REPORT"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			//$submenu="KPI Report"; $valuemenu="appraisal_report.php?menu=rptaprkpia.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			//$submenu="Competency Report"; $valuemenu="appraisal_report.php?menu=rptaprcompa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			// $submenu="Emp. Questioner Report"; $valuemenu="appraisal_report.php?menu=rptaprquisa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			// $submenu="Summary Report"; $valuemenu="appraisal_report.php?menu=rptaprconca.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			//$submenu="Incongruity Report"; $valuemenu="appraisal_report.php?menu=rptaprinconca.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Employee Appraisal Report"; $valuemenu="appraisal_report.php?menu=rptempappa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Employee Evaluator Report"; $valuemenu="appraisal_report.php?menu=rptempappa_evaluator.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Employee Competency Report"; $valuemenu="appraisal_report.php?menu=rptempcompa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Appraisal Recapitulation Report"; $valuemenu="appraisal_report.php?menu=rptrecapappa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
  		/*$mainmenu="TABLE"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Key Performance Editor"; $valuemenu="tbaprkpilista.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Competency Editor"; $valuemenu="tbaprcomplista.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Questionnaire Editor"; $valuemenu="tbaprquislista.php"; $statusmenu="3sub"; $countmenu+=1; insert();*/
			//$submenu="Appraisal Editor"; $valuemenu="tbapreditlista.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			//$submenu="Unit Table"; $valuemenu="tbaprlistunita.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			//$submenu="Conclusion Table"; $valuemenu="tbaprparamconca.php"; $statusmenu="3sub"; $countmenu+=1; insert();
  		$mainmenu="SETTING"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Evaluator Editor"; $valuemenu="settings.php?menu=tbaprevaa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			// $submenu="KPI Editor"; $valuemenu="settings.php?menu=tbaprkpilista.php"; $statusmenu="3sub"; $countmenu+=1; insert();
		$submenu="Competency Editor"; $valuemenu="settings.php?menu=tbaprcomplista.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Questionnaire Editor"; $valuemenu="settings.php?menu=tbaprquislista.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Set Aprraisal Periode"; $valuemenu="settings.php?menu=tbapreditlista.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			//$submenu="Appraisal Editor"; $valuemenu="settings.php?menu=tbapreditlista.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			//$submenu="Unit Table"; $valuemenu="settings.php?menu=tbaprlistunita.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			/*$submenu="Summary Table"; $valuemenu="settings.php?menu=tbaprparamconca.php"; $statusmenu="3sub"; $countmenu+=1; insert();*/
			$submenu="Questionnaire Type"; $valuemenu="settings.php?menu=tbaprquistypelista.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			

//*********************************************************************************************
//TRAINING
$modulename="TRAINING"; $mainmenu=""; $submenu=""; $valuemenu="MainTraining.php"; $statusmenu="1module"; $countmenu=0; $imagesmenu="images/IconTraining.gif";insert();
	  	$mainmenu="EMP. TRAINING"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();			
			$submenu="Training Request"; $valuemenu="training.php?menu=tbtralistrequesta.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			//$submenu="Training Plan"; $valuemenu="tbtralistplana.php"; $statusmenu="3sub"; $countmenu+=1; insert();*/
			// $submenu="Training Attendance"; $valuemenu="training.php?menu=tbtraattsa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			// $submenu="Training Pre-Evaluation"; $valuemenu="training.php?menu=tbtrapraevalattendeea.php"; $statusmenu="3sub"; $countmenu+=1; insert();			
			$submenu="Training Conclusion"; $valuemenu="training.php?menu=tbtraevalattendeea.php"; $statusmenu="3sub"; $countmenu+=1; insert();
	  	$mainmenu="REPORT"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Training Attendance"; $valuemenu="training_report.php?menu=rpttraattsa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Training Conclusion"; $valuemenu="training_report.php?menu=rpttraevala.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Training Request"; $valuemenu="training_report.php?menu=rpttrarequesta.php"; $statusmenu="3sub"; $countmenu+=1; insert();	
	  	/*$mainmenu="TABLE"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();			
			$submenu="Training Evaluation"; $valuemenu="tbtralistevala.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Training Purpose"; $valuemenu="tbtralistpurposea.php"; $statusmenu="3sub"; $countmenu+=1; insert();*/
		/*$mainmenu="SETTING"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Training type"; $valuemenu="tbtralisttypea.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Training Provider"; $valuemenu="tbtralistprovidera.php"; $statusmenu="3sub"; $countmenu+=1; insert();			
			$submenu="Mentor List"; $valuemenu="tbtralistmentora.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Training Category"; $valuemenu="tbtralistcategorya.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Training List"; $valuemenu="tbtralistlista.php"; $statusmenu="3sub"; $countmenu+=1; insert();
		$mainmenu="SETTINGS"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Training Type"; $valuemenu="settings.php?menu=tbtralisttypea.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Training Provider"; $valuemenu="settings.php?menu=tbtralistprovidera.php"; $statusmenu="3sub"; $countmenu+=1; insert();			
			$submenu="Training Mentor"; $valuemenu="settings.php?menu=tbtralistmentora.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Training Category"; $valuemenu="settings.php?menu=tbtralistcategorya.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Training List"; $valuemenu="settings.php?menu=tbtralistlista.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Training Pre-Evaluation"; $valuemenu="settings.php?menu=tbtralistpraevala.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Training Evaluation"; $valuemenu="settings.php?menu=tbtralistevala.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Training Purpose"; $valuemenu="settings.php?menu=tbtralistpurposea.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Training Conclusion"; $valuemenu="settings.php?menu=tbtraparamconca.php"; $statusmenu="3sub"; $countmenu+=1; insert();*/


//*********************************************************************************************
//JOB PLANNING
/*$modulename="JOB PLANNING"; $mainmenu=""; $submenu=""; $valuemenu=""; $statusmenu="1module"; $countmenu=0; insert();
		 $mainmenu="JOB PLANNING"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Job Description"; $valuemenu="tbplanlistjobdesca.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Employee Job Planning"; $valuemenu="tbplanlistjobplana.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Employee Job Progress"; $valuemenu="tbplanprogressa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Employee Job Valuation"; $valuemenu="tbplanvaluationa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
		$mainmenu="REPORT"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Job Description"; $valuemenu="rptplanjobdesca.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Job Details"; $valuemenu="rptplandetailsa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Job Planning"; $valuemenu="rptplanjobplana.php"; $statusmenu="3sub"; $countmenu+=1; insert();*/

//*********************************************************************************************
//RECRUITMENT
$modulename="RECRUITMENT"; $mainmenu=""; $submenu=""; $valuemenu="MainRecruit.php"; $statusmenu="1module"; $countmenu=0; $imagesmenu="images/IconRecruitment.gif";insert();
		$mainmenu="EMP. RECRUITMENT"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Employee Request"; $valuemenu="recruitment.php?menu=tbrctlistrequesta.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			//$submenu="Job Vacancy"; $valuemenu="recruitment.php?menu=tbrctlistjobsvacancya.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Job Vacancy"; $valuemenu="recruitment.php?menu=tbrctlistvacancy.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Applicant Form"; $valuemenu="recruitment.php?menu=tbrctlista.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			//$submenu="Appropriate Applicant"; $valuemenu="tbrctlistappra.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			// $submenu="Interview Schedule"; $valuemenu="recruitment.php?menu=tbrctschedulea.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			// $submenu="Interview Form"; $valuemenu="recruitment.php?menu=tbrctlistintforma.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Applicant Documents"; $valuemenu="recruitment.php?menu=tbrctlistdoca.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			
		$mainmenu="Interview Process"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();	
			$submenu="Psychology Factors"; $valuemenu="recruitment.php?menu=tbrctlistphya.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Assessment Factors"; $valuemenu="recruitment.php?menu=tbrctlistassa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
		$mainmenu="EXTERNAL"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Export To Employee"; $valuemenu="recruitment.php?menu=tbrcttoempa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
		// $mainmenu="REPORT"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();			
			// $submenu="Request Recruitment"; $valuemenu="recruitment_report.php?menu=rptrctrequesta.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			//$submenu="Assessment Applicant"; $valuemenu="tbrctlistassa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			// $submenu="Applicant Statistic"; $valuemenu="recruitment_report.php?menu=rptrctstaaplica.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			// $submenu="Psychology Factors"; $valuemenu="recruitment_report.php?menu=rptrctfhysfac.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			// $submenu="Applicant Rank"; $valuemenu="recruitment_report.php?menu=rptrctgradappta.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			// $submenu="Applicant Report"; $valuemenu="recruitment_report.php?menu=rptappreport.php"; $statusmenu="3sub"; $countmenu+=1; insert();
		/*$mainmenu="TABLE"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Assessment Factors"; $valuemenu="tbrctassfaca.php"; $statusmenu="3sub"; $countmenu+=1; insert();*/
		 // $mainmenu="SETTING"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			// $submenu="Assessment Factors"; $valuemenu="settings.php?menu=tbrctassfaca.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			// $submenu="Interview Setting"; $valuemenu="settings.php?menu=tblistrctsetinterview.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			// $submenu="Man Power Periode"; $valuemenu="settings.php?menu=tblistrctmanpowerprd.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			// $submenu="Psychology Character"; $valuemenu="settings.php?menu=tblistrctphycha.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			
	
//*********************************************************************************************
//NOTIFICATION
$modulename="NOTIFICATION"; $mainmenu=""; $submenu=""; $valuemenu="MainNotifi.php"; $statusmenu="1module"; $countmenu=0; $imagesmenu="images/IconNotification.gif";insert();
		$mainmenu="NOTIFICATION"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Emp. Contract"; $valuemenu="notification.php?menu=ntfempappointltra2.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Emp. Birthday"; $valuemenu="notification.php?menu=ntfempbirtha.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Emp. Retirement"; $valuemenu="notification.php?menu=ntfempretire.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="New Employement"; $valuemenu="notification.php?menu=ntfnewempa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
		$mainmenu="E-MAIL & SMS"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Send E-Mail"; $valuemenu="notification.php?menu=tbnotiemaila.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Send SMS"; $valuemenu="notification.php?menu=tbnotismsa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="E-Mail Status"; $valuemenu="notification.php?menu=tbnotistslista.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="SMS Status"; $valuemenu="notification.php?menu=tbnotistslstsma.php"; $statusmenu="3sub"; $countmenu+=1; insert();
		/*$mainmenu="SETTING"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Announcement"; $valuemenu="tbtlistannouncementa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Email Setting"; $valuemenu="tbnotiseta.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="SMS Setting"; $valuemenu="tbnotisetsmsa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Email Host"; $valuemenu="tbnotihostlista.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="SMS Gateway"; $valuemenu="gammu/index.php"; $statusmenu="3sub"; $countmenu+=1; insert();*/
		$mainmenu="SETTING"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Announcement"; $valuemenu="settings.php?menu=tbtlistannouncementa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Email Setting"; $valuemenu="settings.php?menu=tbnotiseta.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="SMS Setting"; $valuemenu="settings.php?menu=tbnotisetsmsa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Email Host"; $valuemenu="settings.php?menu=tbnotihostlista.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="SMS Gateway"; $valuemenu="gammu/index.php"; $statusmenu="3sub"; $countmenu+=1; insert();	
	
			
//untuk menu controller
/*$modulename="CONTROLLER"; $mainmenu=""; $submenu=""; $valuemenu=""; $statusmenu="1module"; $countmenu=0; insert();
  		$mainmenu="CONTROLLER"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Access Authorization"; $valuemenu="tbtaccessusera.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Access Log"; $valuemenu="tbtaccessloga.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Controller"; $valuemenu="tbtsetipa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Date Time"; $valuemenu="tbtdatetimea.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Function Key"; $valuemenu="tbtfka.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="ramadhan"; $valuemenu="tbtholsenda.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Timezone"; $valuemenu="tbttimezonea.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="User Management"; $valuemenu="tbtusermanagementa.php"; $statusmenu="3sub"; $countmenu+=1; insert();*/

//untuk menu setting
$modulename="SETTINGS"; $mainmenu=""; $submenu=""; $valuemenu="MainSettings.php"; $statusmenu="1module"; $countmenu=0; $imagesmenu="images/SettingsNew.png";insert();
  		$mainmenu="ATTRIBUTE TABLE"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Bank"; $valuemenu="settings.php?menu=tbtlistbanka.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Currency"; $valuemenu="settings.php?menu=tbtlistcurrencya.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Chat"; $valuemenu="settings.php?menu=tbtlistchata.php"; $statusmenu="3sub"; $countmenu+=1; insert();
  		$mainmenu="CONTROLLER"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="User Access Authorization"; $valuemenu="settings.php?menu=tbtaccessusera.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Access Log"; $valuemenu="settings.php?menu=tbtaccessloga.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Controller"; $valuemenu="settings.php?menu=tbtsetipa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Date Time"; $valuemenu="settings.php?menu=tbtdatetimea.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Function Key"; $valuemenu="settings.php?menu=tbtfka.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Holiday"; $valuemenu="settings.php?menu=tbtholsenda.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="Timezone"; $valuemenu="settings.php?menu=tbttimezonea.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			$submenu="User Management"; $valuemenu="settings.php?menu=tbtusermanagementa.php"; $statusmenu="3sub"; $countmenu+=1; insert();
  		$mainmenu="EXTERNAL"; $submenu=""; $valuemenu=""; $statusmenu="2main"; $countmenu=0; insert();
			$submenu="Import Data MS. Excel"; $valuemenu="settings.php?menu=tbtimpexca.php"; $statusmenu="3sub"; $countmenu+=1; insert();
			
	function insert() {
		global $modulename;global $mainmenu;global $submenu;global $valuemenu;global $statusmenu;global $countmenu;global $imagesmenu;
		
		$sqlquery="INSERT INTO `tbsecmenulista`(`modulename`, `mainmenu`, `submenu`, `valuemenu`, `statusmenu`, ";
		$sqlquery.="`imagesmenu`, `countmenu`) VALUES ('$modulename','$mainmenu','$submenu','$valuemenu','$statusmenu',";
		$sqlquery.="'$imagesmenu','$countmenu')";		
		$hasil=sql_query($sqlquery);
		sql_free_result($hasil);
		
		if ($hasil)
			$msg="Save process success..";
		else
			$msg="Save process fail..";
	}
	
	function truncate_tbsecmenulista() {
		$sqlquery="TRUNCATE TABLE `tbsecmenulista`";
		$hasil=sql_query($sqlquery);
		sql_free_result($hasil);
	}
?>