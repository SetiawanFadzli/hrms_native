<?php
	session_start();
	
	function cek_Table(){		
		// Memasukan nama table yang ingin diperiksa berikut dengan databasenya		
		$tblname=array("");
		
		for ($i=0;$i<count($tblname);$i++){
			for ($j=0;$j<count($tblname[key($tblname)]);$j++){
				//  Lakukan pemeriksaan table yang sudah didaftarkan sebelumnya
				$query="SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = '".key($tblname)."' AND table_name = ";
				$query.="'".$tblname[key($tblname)][$j]."'";
				$mysql=sql_query($query);
				$r=sql_fetch_array($mysql);
				if ($r[0]==0){
					
				}
			}
			
			next($tblname);
		}
	}	
	
	function cek_Fields(){
	}
	

	function add_Fields($db, $column, $column_attr){
        
    }

?>
