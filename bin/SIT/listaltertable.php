<?php
	/* ======================================================================================================
	---------------------------------------------------------------------------------------------------------
	Author 	: Rahim Pulungan
	Code	: PHP 5
	Title	: Alter Table
	---------------------------------------------------------------------------------------------------------
	
	Formula Alter Table:
	1. Menambahkan kolom (field) baru kedalam table
		alter_table_add_column($tableName, $columnName, $dataType, $dbName);
		CONTOH:
			alter_table_add_column('tbempinfa', 'infoLeave', 'CHAR(20)', 'hr_emp');
			
	2. Merubah kolom (field) yang sudah terdaftar dalam table
		alter_table_change_column($tableName, $oldColumnName, $newColumnName, $dataType, $dbName);
		CONTOH:
			alter_table_change_column('tbempinfa', 'infoLeave', 'countLeave', 'CHAR(20)', 'hr_emp');
			
	3. Merubah Data Type kolom (field) yang sudah terdaftar dalam table
		alter_table_change_type($tableName, $columnName, $dataType, $dbName);
		CONTOH:
			alter_table_change_type('tbempinfa', 'infoLeave', 'VARCHAR(20)', 'hr_emp');
			
	4. Menghapus kolom (field) yang sudah terdaftar dalam table
		alter_table_drop_column($tableName, $columnName, $dbName);
		CONTOH:
			alter_table_drop_column('tbempinfa', 'infoLeave', 'hr_emp');
	====================================================================================================== */
	
	$SCRIPTSQL=""; // Harus ada dan ditaruh paling atas diantara script script lainnya
	
	/* MASUKAN SCRIPT DISINI */		
	// alter_table_add_column('tbempinfa', 'masakerja_allw', 'VARCHAR(50)', 'hr_hrms'); // Sudah diproses pada tanggal 2015-02-16 10:57:22
	// alter_table_add_column('tbempinfa', 'additional_allw', 'VARCHAR(50)', 'hr_hrms'); // Sudah diproses pada tanggal 2015-02-16 10:59:39
	// alter_table_add_column('tbrctjobsvacancya', 'request_name', 'VARCHAR(50)', 'hr_hrms'); // Sudah diproses pada tanggal 2015-02-25 10:20:47
	// alter_table_add_column('tbrctjobsvacancya', 'title_rq', 'VARCHAR(50)', 'hr_hrms'); // Sudah diproses pada tanggal 2015-02-25 10:21:58
	// alter_table_add_column('tbrctinterviewa', 'interview_step', 'VARCHAR(50)', 'hr_hrms'); // Sudah diproses pada tanggal 2015-02-25 10:41:18
	// alter_table_add_column('tbrctinterviewa', 'status', 'VARCHAR(50)', 'hr_hrms'); // Sudah diproses pada tanggal 2015-02-25 10:43:50
	//  alter_table_add_column('tbrctinterviewa', 'description', 'VARCHAR(50)', 'hr_hrms'); // Sudah diproses pada tanggal 2015-02-27 10:22:59
	// alter_table_add_column('tbrctassfacanswa', 'resultvalue', 'VARCHAR(50)', 'hr_hrms'); // Sudah diproses pada tanggal 2015-02-27 11:02:37
	// alter_table_add_column('tbrctassfacanswa', 'resultconclu', 'VARCHAR(50)', 'hr_hrms'); // Sudah diproses pada tanggal 2015-02-27 11:02:37
	// alter_table_add_column('tbrctassfacanswa', 'resultstatus', 'VARCHAR(50)', 'hr_hrms'); // Sudah diproses pada tanggal 2015-02-27 11:04:37
	// alter_table_change_column('tbrctrequesta', 'requestid', 'requestid', 'VARCHAR(50)', 'hr_emp'); // Sudah diproses pada tanggal 2015-02-27 14:33:46
	// $tableName="tbrctmanpowerplanninga"; // Sudah diproses pada tanggal 2015-03-05 10:07:30
	// $dbName="hr_hrms"; // Sudah diproses pada tanggal 2015-03-05 10:07:30
	// $scriptField=array(array("NAME" => "mpp_id", "TYPE" => "VARCHAR(20)", "NULL" => true, "AUTO" => false), ; // Sudah diproses pada tanggal 2015-03-05 10:07:30
	// array("NAME" => "mpp_name", "TYPE" => "VARCHAR(35)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-03-05 10:07:30
	// array("NAME" => "mpp_month_fr", "TYPE" => "VARCHAR(35)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-03-05 10:07:30
	// array("NAME" => "mpp_month_tl", "TYPE" => "VARCHAR(35)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-03-05 10:07:30
	// array("NAME" => "mpp_year_fr", "TYPE" => "VARCHAR(35)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-03-05 10:07:30
	// array("NAME" => "mpp_companyid", "TYPE" => "VARCHAR(35)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-03-05 10:07:30
	// array("NAME" => "mpp_divisionid", "TYPE" => "VARCHAR(35)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-03-05 10:07:30
	// array("NAME" => "mpp_deptid", "TYPE" => "VARCHAR(35)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-03-05 10:07:30
	// array("NAME" => "mpp_titleid", "TYPE" => "VARCHAR(35)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-03-05 10:07:30
	// array("NAME" => "username", "TYPE" => "VARCHAR(35)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-03-05 10:07:30
	// array("NAME" => "updated", "TYPE" => "DATE", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-03-05 10:07:30
	// array("NAME" => "status", "TYPE" => "VARCHAR(35)", "NULL" => true, "AUTO" => false)); // Sudah diproses pada tanggal 2015-03-05 10:07:30
	// $primaryField=""; // Sudah diproses pada tanggal 2015-03-05 10:07:30
	// create_table($tableName, $dbName, $scriptField, $primaryField); // Sudah diproses pada tanggal 2015-03-05 10:07:30
	// alter_table_add_column('tbrctmanpowerplanninga', 'mpp_year_tl', 'CHAR(20)', 'hr_emp'); // Sudah diproses pada tanggal 2015-03-05 10:16:44
	// alter_table_change_column('tbempcertificatea', 'certificate', 'certificate', 'VARCHAR(100)', 'hr_emp'); // Sudah diproses pada tanggal 2015-03-12 16:14:31
	// alter_table_add_column('tbtsys_accessa', 'user_type', 'CHAR(20)', 'hr_hrms'); // Sudah diproses pada tanggal 2015-03-13 14:47:07
	//  $tableName="tbtraconna"; // Sudah diproses pada tanggal 2015-04-08 14:33:24
	//  $dbName="hr_hrms"; // Sudah diproses pada tanggal 2015-04-08 14:33:24
	//  $scriptField=array(array("NAME" => "noletter", "TYPE" => "INT", "NULL" => true, "AUTO" => true), ; // Sudah diproses pada tanggal 2015-04-08 14:33:24
	// array("NAME" => "attendee", "TYPE" => "VARCHAR(35)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-04-08 14:33:24
	// array("NAME" => "trainingid", "TYPE" => "VARCHAR(35)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-04-08 14:33:24
	// array("NAME" => "conclusion", "TYPE" => "TEXT", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-04-08 14:33:24
	// array("NAME" => "updated", "TYPE" => "DATE", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-04-08 14:33:24
	// array("NAME" => "username", "TYPE" => "VARCHAR(35)", "NULL" => true, "AUTO" => false)); // Sudah diproses pada tanggal 2015-04-08 14:33:24
	// $primaryField="noletter"; // Sudah diproses pada tanggal 2015-04-08 14:33:24
	// create_table($tableName, $dbName, $scriptField, $primaryField); // Sudah diproses pada tanggal 2015-04-08 14:33:24
	// $tableName="tbtraupload"; // Sudah diproses pada tanggal 2015-04-08 14:33:24
	// $dbName="hr_hrms"; // Sudah diproses pada tanggal 2015-04-08 14:33:24
	// $scriptField=array(array("NAME" => "ID", "TYPE" => "INT", "NULL" => true, "AUTO" => true),; // Sudah diproses pada tanggal 2015-04-08 14:33:24
	// array("NAME" => "USER_CODE", "TYPE" => "VARCHAR(20)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-04-08 14:33:24
	// array("NAME" => "FILE_NAME", "TYPE" => "VARCHAR(200)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-04-08 14:33:24
	// array("NAME" => "FILE_SIZE", "TYPE" => "VARCHAR(200)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-04-08 14:33:24
	// array("NAME" => "FILE_TYPE", "TYPE" => "VARCHAR(200)", "NULL" => true, "AUTO" => false)); // Sudah diproses pada tanggal 2015-04-08 14:33:24
	// $primaryField="ID"; // Sudah diproses pada tanggal 2015-04-08 14:33:24
	// create_table($tableName, $dbName, $scriptField, $primaryField); // Sudah diproses pada tanggal 2015-04-08 14:33:24
	// alter_table_add_column('tbtraupload', 'TRAINING_CODE', 'VARCHAR(100)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-08 14:33:24
	// alter_table_add_column('tbtrarequesta', 'approved2', 'VARCHAR(100)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-08 14:33:24
	// alter_table_add_column('tbtrarequesta', 'acc2', 'VARCHAR(100)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-08 14:33:24
	// alter_table_add_column('tbtrarequesta', 'date_acc2', 'VARCHAR(100)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-08 14:33:24
	//  alter_table_add_column('tbrctrequesta', 'approved2', 'VARCHAR(100)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-09 12:40:21
	//  alter_table_add_column('tbrctrequesta', 'acc2', 'VARCHAR(100)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-09 12:40:21
	//  alter_table_add_column('tbrctrequesta', 'date_acc2', 'VARCHAR(100)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-09 12:40:21
	//  $tableName="tbapptype"; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	//  $dbName="hr_hrms_emi"; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	//  $scriptField=array(array("NAME" => "type_id", "TYPE" => "VARCHAR(20)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// array("NAME" => "type_name", "TYPE" => "VARCHAR(100)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// array("NAME" => "username", "TYPE" => "VARCHAR(200)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// array("NAME" => "updated", "TYPE" => "DATE", "NULL" => true, "AUTO" => false)); // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// $primaryField="type_id"; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// create_table($tableName, $dbName, $scriptField, $primaryField); // Sudah diproses pada tanggal 2015-04-10 12:07:27
	//  alter_table_execute(); // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// /* ======================================================================================================; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// ANOTHER LIBRABRY; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// ========================================================================================================; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// 1. Untuk Menambahkan Table; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// create_table($tableName, $dbName, $scriptField, $primaryField); // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// KETERANGAN:; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// -$tableName diisikan nama table yang ingin ditambahkan kedalam database; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// -$dbName diisikan nama table yang ingin ditambahkan kedalam database; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// -$scriptField berupa array field yang ingin dimasukan pada table; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// CONTOH:; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// $field1=array("NAME" => "empid", "TYPE" => "VARCHAR(20)", "NULL" => true, "AUTO" => false); // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// $field2=array("NAME" => "firstname", "TYPE" => "VARCHAR(35)", "NULL" => true, "AUTO" => false); // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// $scriptField=array($field1, $field2); // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// -$primaryField (OPTIONAL) diisikan nama field yang ingin dijadikan PRIMARY KEY; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// Apabila lebih dari satu yang akan dijadikan PRIMARY KEY maka diseparate dengan `,`; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// CONTOH:; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// "field1, field2"; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// CONTOH:; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// $tableName="tbempinfa"; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// $dbName="hr_emp"; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// $scriptField=array(array("NAME" => "empid", "TYPE" => "VARCHAR(20)", "NULL" => true, "AUTO" => false), ; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	//    array("NAME" => "firstname", "TYPE" => "VARCHAR(35)", "NULL" => true, "AUTO" => false); // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// $primaryField="empid"; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// create_table($tableName, $dbName, $scriptField, $primaryField); // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// 2. Untuk Menghapus Table; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// drop_table($tableName, $dbName); // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// KETERANGAN:; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// -$tableName diisikan nama table yang ingin ditambahkan kedalam database; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// -$dbName diisikan nama table yang ingin ditambahkan kedalam database; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// CONTOH:; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// $tableName="tbempinfa"; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// $dbName="hr_emp"; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// drop_table($tableName, $dbName); // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// alter_table_add_column('tbaprquisa', 'choicef', 'VARCHAR(120)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-10 15:10:47
	// alter_table_add_column('tbaprquisa', 'choiceg', 'VARCHAR(120)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-10 15:10:47
	// alter_table_add_column('tbaprquisa', 'weightf', 'VARCHAR(120)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-10 15:10:47
	// alter_table_add_column('tbaprquisa', 'weightg', 'VARCHAR(120)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-10 15:10:47
	//  alter_table_add_column('tbaprquisa', 'quest_type', 'VARCHAR(120)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-10 15:47:43
	//  alter_table_add_column('tbaprquisa', 'quest_name', 'VARCHAR(120)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-10 15:47:43
	// ====================================================================================================== */; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// $tableName="tbapptype"; // Sudah diproses pada tanggal 2015-04-14 16:42:43
	// $dbName="hr_hrms_emi"; // Sudah diproses pada tanggal 2015-04-14 16:42:43
	// drop_table($tableName, $dbName); // Sudah diproses pada tanggal 2015-04-14 16:42:43
	// $tableName="tbaprtypea"; // Sudah diproses pada tanggal 2015-04-14 16:47:19
	//   $dbName="hr_hrms_emi"; // Sudah diproses pada tanggal 2015-04-14 16:47:19
	//   $scriptField=array(array("NAME" => "type_id", "TYPE" => "VARCHAR(20)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-04-14 16:47:19
	// array("NAME" => "type_name", "TYPE" => "VARCHAR(100)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-04-14 16:47:19
	// array("NAME" => "username", "TYPE" => "VARCHAR(200)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-04-14 16:47:19
	// array("NAME" => "updated", "TYPE" => "DATE", "NULL" => true, "AUTO" => false)); // Sudah diproses pada tanggal 2015-04-14 16:47:19
	// $primaryField="type_id"; // Sudah diproses pada tanggal 2015-04-14 16:47:19
	//  create_table($tableName, $dbName, $scriptField, $primaryField); // Sudah diproses pada tanggal 2015-04-14 16:47:19
	//  alter_table_change_type('tbapredita_quis', 'numberapr', 'VARCHAR(20)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-15 11:17:45
	// alter_table_add_column('tbaprtypea', 'aveValue', 'CHAR(20)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-15 15:55:06
	// alter_table_add_column('tbemptraininga', 'idtraining', 'VARCHAR(20)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-21 14:10:20
	// alter_table_add_column('tbaprempstata', 'idtraining', 'VARCHAR(20)', 'hr_hrms_emi');
	//  $tableName="tbaprempstata"; // Sudah diproses pada tanggal 2015-04-22 09:25:16
	//  $dbName="hr_hrms_emi"; // Sudah diproses pada tanggal 2015-04-22 09:25:16
	//  $scriptField=array(array("NAME" => "empid", "TYPE" => "VARCHAR(30)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-04-22 09:25:16
	// array("NAME" => "dateapr", "TYPE" => "DATE", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-04-22 09:25:16
	// array("NAME" => "username", "TYPE" => "VARCHAR(200)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-04-22 09:25:16
	// array("NAME" => "updated", "TYPE" => "DATE", "NULL" => true, "AUTO" => false)); // Sudah diproses pada tanggal 2015-04-22 09:25:16
	// $primaryField=""; // Sudah diproses pada tanggal 2015-04-22 09:25:16
	//  create_table($tableName, $dbName, $scriptField, $primaryField); // Sudah diproses pada tanggal 2015-04-22 09:25:16
	// alter_table_add_column('tbaprempstata', 'aprid', 'VARCHAR(50)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-22 09:46:50
	// alter_table_add_column('tbempinfa', 'statapr', 'DATE', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-22 09:57:27
	 alter_table_add_column('tbempinfa', 'aprName', 'VARCHAR(50)', 'hr_hrms');
	 alter_table_add_column('tbrctrequesta', 'education', 'VARCHAR(50)', 'hr_hrms'); 
	 alter_table_add_column('tbrctrequesta', 'education', 'VARCHAR(50)', 'hr_hrms'); 
	 alter_table_add_column('tbrctrequesta', 'jobPlace', 'VARCHAR(50)', 'hr_hrms'); 
	 alter_table_add_column('tbrctrequesta', 'gender', 'VARCHAR(50)', 'hr_hrms'); 
	 alter_table_add_column('tbrctrequesta', 'gender_YearsMin', 'VARCHAR(50)', 'hr_hrms'); 
	 alter_table_add_column('tbrctrequesta', 'sectorExp', 'VARCHAR(50)', 'hr_hrms'); 
	 alter_table_add_column('tbrctrequesta', 'sectorExp_YearsMin', 'VARCHAR(50)', 'hr_hrms'); 
	 alter_table_add_column('tbrctpersinfa', 'firstTitle', 'VARCHAR(50)', 'hr_hrms'); 
	 alter_table_add_column('tbrctpersinfa', 'lastTitle', 'VARCHAR(50)', 'hr_hrms');
	 alter_table_add_column('tbrctpersinfa', 'homeHp2', 'VARCHAR(50)', 'hr_hrms'); 
	 alter_table_add_column('tbrctpersinfa', 'education_Q1', 'TEXT', 'hr_hrms'); 
	 alter_table_add_column('tbrctpersinfa', 'education_Q2', 'TEXT', 'hr_hrms'); 
	 alter_table_add_column('tbrctpersinfa', 'add_Q1', 'VARCHAR(50)', 'hr_hrms');
	 alter_table_add_column('tbrctpersinfa', 'add_Q2', 'VARCHAR(50)', 'hr_hrms'); 
	 alter_table_add_column('tbrctpersinfa', 'add_Q3', 'TEXT', 'hr_hrms'); 
	 alter_table_add_column('tbrctpersinfa', 'add_Q4', 'TEXT', 'hr_hrms');
	 alter_table_add_column('tbrctpersinfa', 'add_Q5', 'TEXT', 'hr_hrms'); 
	 alter_table_add_column('tbrctpersinfa', 'add_Q6', 'TEXT', 'hr_hrms'); 
	 alter_table_add_column('tbrctpersinfa', 'add_Q7', 'TEXT', 'hr_hrms'); 
	 alter_table_add_column('tbrctpersinfa', 'add_Q8', 'TEXT', 'hr_hrms'); 
	 alter_table_add_column('tbrctpersinfa', 'add_Q9', 'TEXT', 'hr_hrms'); 
	 alter_table_add_column('tbrctpersinfa', 'add_Q10', 'TEXT', 'hr_hrms'); 
	 alter_table_add_column('tbrctpersinfa', 'add_Q11', 'TEXT', 'hr_hrms'); 
	 alter_table_add_column('tbrctpersinfa', 'citizenAddress', 'TEXT', 'hr_hrms');
	 alter_table_add_column('tbrctpersinfa', 'citizenHomeHp', 'TEXT', 'hr_hrms');
	 alter_table_add_column('tbrctpersinfa', 'citizenFax', 'TEXT', 'hr_hrms'); 
	 alter_table_add_column('tbrcttraininga', 'certificate', 'VARCHAR(10)', 'hr_hrms'); 
		$tableName="tbrctorganizna";
		$dbName="hr_hrms"; 
		$scriptField=array(array("NAME" => "empid", "TYPE" => "VARCHAR(30)", "NULL" => true, "AUTO" => false),
		array("NAME" => "organizationName", "TYPE" => "VARCHAR(100)", "NULL" => true, "AUTO" => false),
		array("NAME" => "year", "TYPE" => "VARCHAR(30)", "NULL" => true, "AUTO" => false),
		array("NAME" => "position", "TYPE" => "VARCHAR(30)", "NULL" => true, "AUTO" => false),
		array("NAME" => "organizationType", "TYPE" => "VARCHAR(30)", "NULL" => true, "AUTO" => false));
		$primaryField=""; 
		create_table($tableName, $dbName, $scriptField, $primaryField); 
		alter_table_add_column('tbrctlanguagea', 'speaking', 'VARCHAR(10)', 'hr_hrms'); 
		alter_table_add_column('tbrctlanguagea', 'writing', 'VARCHAR(10)', 'hr_hrms');
		alter_table_add_column('tbrctlanguagea', 'reading', 'VARCHAR(10)', 'hr_hrms'); 
		alter_table_add_column('tbrctskillsa', 'level', 'VARCHAR(30)', 'hr_hrms'); 
		alter_table_add_column('tbrctfamilya', 'position', 'VARCHAR(30)', 'hr_hrms');
		alter_table_add_column('tbrctfamilya', 'statusInfo', 'VARCHAR(30)', 'hr_hrms');
		alter_table_add_column('tbrctexprhista', 'firstposition', 'VARCHAR(30)', 'hr_hrms'); 
		alter_table_add_column('tbrctpersinfa', 'allowance', 'VARCHAR(30)', 'hr_hrms');
		alter_table_add_column('tbrctpersinfa', 'maritalDate', 'Date', 'hr_hrms');
		alter_table_add_column('tbrctassfacanswa', 'reason1', 'TEXT', 'hr_hrms');
		alter_table_add_column('tbrctassfacanswa', 'reason2', 'TEXT', 'hr_hrms');
		alter_table_add_column('tbrctassfacanswa', 'reason3', 'TEXT', 'hr_hrms'); 
		alter_table_add_column('tbrctassfacanswa', 'reason4', 'TEXT', 'hr_hrms');
		alter_table_add_column('tbrctassfacanswa', 'otherPosition', 'VARCHAR(30)', 'hr_hrms'); 
		$tableName="tbrctdocaa"; 
		$dbName="hr_hrms";
		$scriptField=array(array("NAME" => "empid", "TYPE" => "VARCHAR(30)", "NULL" => true, "AUTO" => false),
			array("NAME" => "appraiserid", "TYPE" => "VARCHAR(100)", "NULL" => true, "AUTO" => false),
			array("NAME" => "titleid", "TYPE" => "VARCHAR(100)", "NULL" => true, "AUTO" => false),
			array("NAME" => "positionid", "TYPE" => "VARCHAR(100)", "NULL" => true, "AUTO" => false),
			array("NAME" => "updated", "TYPE" => "DATE", "NULL" => true, "AUTO" => false),
			array("NAME" => "username", "TYPE" => "VARCHAR(100)", "NULL" => true, "AUTO" => false),
			array("NAME" => "answer1_level", "TYPE" => "VARCHAR(100)", "NULL" => true, "AUTO" => false),
			array("NAME" => "answer2_level", "TYPE" => "VARCHAR(100)", "NULL" => true, "AUTO" => false),
			array("NAME" => "answer3_level", "TYPE" => "VARCHAR(100)", "NULL" => true, "AUTO" => false));
		$primaryField=""; 
		create_table($tableName, $dbName, $scriptField, $primaryField);
		alter_table_change_type('tbrctinterviewa', 'company_dest', 'VARCHAR(100)', 'hr_hrms'); 
	/* AKHIR SCRIPT */

	alter_table_execute(); // Harus ada dan ditaruh paling bawah diantara script script lainnya



	/* ======================================================================================================
	ANOTHER LIBRABRY
	========================================================================================================
	1. Untuk Menambahkan Table
		create_table($tableName, $dbName, $scriptField, $primaryField)
	
	KETERANGAN:
		-$tableName diisikan nama table yang ingin ditambahkan kedalam database
		-$dbName diisikan nama table yang ingin ditambahkan kedalam database
		-$scriptField berupa array field yang ingin dimasukan pada table
			CONTOH:
				$field1=array("NAME" => "empid", "TYPE" => "VARCHAR(20)", "NULL" => true, "AUTO" => false);
				$field2=array("NAME" => "firstname", "TYPE" => "VARCHAR(35)", "NULL" => true, "AUTO" => false);
				$scriptField=array($field1, $field2);
		-$primaryField (OPTIONAL) diisikan nama field yang ingin dijadikan PRIMARY KEY
			Apabila lebih dari satu yang akan dijadikan PRIMARY KEY maka diseparate dengan `,`
			CONTOH:
				"field1, field2"

	CONTOH:
		$tableName="tbempinfa";
		$dbName="hr_emp";
		$scriptField=array(array("NAME" => "empid", "TYPE" => "VARCHAR(20)", "NULL" => true, "AUTO" => false), 
				   array("NAME" => "firstname", "TYPE" => "VARCHAR(35)", "NULL" => true, "AUTO" => false);
		$primaryField="empid";
		create_table($tableName, $dbName, $scriptField, $primaryField);

	2. Untuk Menghapus Table
		drop_table($tableName, $dbName)

	KETERANGAN:
		-$tableName diisikan nama table yang ingin ditambahkan kedalam database
		-$dbName diisikan nama table yang ingin ditambahkan kedalam database

	CONTOH:
		$tableName="tbempinfa";
		$dbName="hr_emp";
		drop_table($tableName, $dbName);
	====================================================================================================== */