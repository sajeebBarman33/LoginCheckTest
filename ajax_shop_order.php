
<?php

require('admin/connection.php');
require('include/function_common.php');

$cwd_date=trim($_GET["cwd_date"]);
$order_id=trim($_GET["order_id"]);
$table="view_for_shop_order_process";

$cust_code=ReturnFieldValue("tbl_released_order_om","order_id=$order_id","cust_code");

$ord_season=ReturnFieldValue("tbl_released_order_om","order_id=$order_id","ord_season");
$ord_season_year=ReturnFieldValue("tbl_released_order_om","order_id=$order_id","ord_season_year");
$season=$ord_season.$ord_season_year;

if($cwd_date=='' || $season=='')
{
echo "";
 }else{
//echo shop_order_generate($table,$cust_code,$cwd_date);
echo shop_order_generate_season_predefined($table,$cust_code,$cwd_date,$season);
}



function shop_order_generate($table,$cust_code,$cwd_date){
	
					include('admin/connection.php');
					
					/*** GET MAX Shop order no
					**/
					$cwd_yy='';
					$cwd_mm='';
					$season='';
					$season_year='';
					$preFix4=1000;
					$sl=0;
					$prev_cust_code='';
					$prev_pwd_date='';
					$season='';
					$prop_shop_order_no='';
					$max_val=1000;
					
					/***
					
					**/
						$cwd_yy=date('y',strtotime($cwd_date));
						$cwd_mm=date('m',strtotime($cwd_date));
						if($cwd_mm>3 and $cwd_mm<10){
								$season="AW";
							}else{
								$season="SS";
							}
	
						if($cwd_mm>9 and $cwd_mm<=12){
							$cwd_yy=$cwd_yy+1;
						}
					

						$season_year=$season.$cwd_yy;
						
					
					if(SeekRecord($table,"cust_code='$cust_code' AND cwd_date='$cwd_date' and shop_order_no<>'' ")==true)
					{
					
						$sql="select  max(convert(int,SUBSTRING([shop_order_no], 1, 4))) as max_val from $table WHERE cust_code='$cust_code' AND cwd_date='$cwd_date' and len(shop_order_no)>10";
										$rs=odbc_exec($conn_db,$sql);
										while(odbc_fetch_row($rs)){
										$max_val=odbc_result($rs,"max_val");
										}
						//SUBSTRING(shop_order_no,  CHARINDEX('-', shop_order_no) + 1, LEN(shop_order_no) - CHARINDEX('-', shop_order_no) - CHARINDEX('-', REVERSE(shop_order_no)))
						
						$sql="select  max(convert(int,SUBSTRING(shop_order_no,  CHARINDEX('-', shop_order_no) + 1, LEN(shop_order_no) - CHARINDEX('-', shop_order_no) - CHARINDEX	('-', REVERSE(shop_order_no))))) as max_val from $table WHERE cust_code='$cust_code' AND cwd_date='$cwd_date' and shop_order_no like '$max_val%'";
										$rs=odbc_exec($conn_db,$sql);
										$sl=odbc_result($rs,"max_val");
										$sl=$sl+1;
							
					}else{
					
								if(SeekRecord($table,"[shop_order_no] like '%$season_year'")==false){
									$max_val="1001";
									$sl=1;
								}else{
									
									$sql="select  max(convert(int,SUBSTRING([shop_order_no], 1, 4))) as max_val from $table WHERE shop_order_no like '%$season_year'";
										$rs=odbc_exec($conn_db,$sql);
										$max_val=odbc_result($rs,"max_val");
										$max_val=$max_val+1;
										$sl=1;
								}
					
					
					}
					
					$prop_shop_order_no=$max_val.'-'.$sl.'-'.$season_year;					
					
					return $prop_shop_order_no;

					
}


function shop_order_generate_season_predefined($table,$cust_code,$cwd_date,$season){
	
					include('admin/connection.php');
					
					/*** GET MAX Shop order no	**/
					
					$cwd_yy='';
					$cwd_mm='';
					$season_year='';
					$preFix4=1000;
					$sl=0;
					$prev_cust_code='';
					$prev_pwd_date='';
					$prop_shop_order_no='';
					$max_val=1000;
					
					$season_year=$season;

					// AND ord_season+ CAST(ord_season_year AS varchar(5))
						
					
					if(SeekRecord($table,"cust_code='$cust_code' AND cwd_date='$cwd_date' and shop_order_no<>'' AND ord_season+ CAST(ord_season_year AS varchar(5))='$season'")==true)
					{
					
						$sql="select  max(convert(int,SUBSTRING([shop_order_no], 1, 4))) as max_val from $table WHERE cust_code='$cust_code' AND cwd_date='$cwd_date' and len(shop_order_no)>10 AND ord_season+ CAST(ord_season_year AS varchar(5))='$season'";
										$rs=odbc_exec($conn_db,$sql);
										while(odbc_fetch_row($rs)){
										$max_val=odbc_result($rs,"max_val");
										}
						//SUBSTRING(shop_order_no,  CHARINDEX('-', shop_order_no) + 1, LEN(shop_order_no) - CHARINDEX('-', shop_order_no) - CHARINDEX('-', REVERSE(shop_order_no)))
						
						$sql="select  max(convert(int,SUBSTRING(shop_order_no,  CHARINDEX('-', shop_order_no) + 1, LEN(shop_order_no) - CHARINDEX('-', shop_order_no) - CHARINDEX	('-', REVERSE(shop_order_no))))) as max_val from $table WHERE cust_code='$cust_code' AND cwd_date='$cwd_date' and shop_order_no like '$max_val%'";
							$rs=odbc_exec($conn_db,$sql);
							$sl=odbc_result($rs,"max_val");
							$sl=$sl+1;
							
					}else{
					
						if(SeekRecord($table,"[shop_order_no] like '%$season_year'")==false){
							$max_val="1001";
							$sl=1;
						}else{
							
							$sql="select  max(convert(int,SUBSTRING([shop_order_no], 1, 4))) as max_val from $table WHERE shop_order_no like '%$season_year'";
								$rs=odbc_exec($conn_db,$sql);
								$max_val=odbc_result($rs,"max_val");
								$max_val=$max_val+1;
								$sl=1;
						}
					}
					
					$prop_shop_order_no=$max_val.'-'.$sl.'-'.$season_year;					
					
					return $prop_shop_order_no;

					/*get max shop*/
					
}


?>
