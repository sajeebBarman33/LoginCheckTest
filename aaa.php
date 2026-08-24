

<?php
/*$file_path='bom_img/10562_5994053171a2b_SD02.jpg';
$local_pd = '../pd/bom_img/';

$filename="10562_5994053171a2b_SD02.jpg";

if(file_exists($local_pd.$filename)){
	echo "file ache";
}else{
	echo "file ani";
}*/


$conn=odbc_connect("odbc_gdsdb", "sa", "admin@123");

$qry="select * from material_list
				where PART_NO in (
				'27-IW236103-X-LX-324-A',
				'27-IM344101-X-LT-324-X',
				'27-IM336102-X-LX-NAT-A',
				'27-GM113101-X-LX-BLK-X',
				'27-IW114101-P1-XL-302-A',
				'27-IW241101-X-XX-BLK-X',
				'27-IM291101-X-XX-501-A',
				'27-IM337104-B1-LX-NAT-A',
				'27-IM337105-B1-LX-507-A',
				'27-IM337103-X-LX-NAT-A',
				'27-IM289101-X-TX-NAT-X',
				'27-IM289102-X-TX-NAT-X',
				'27-IW190101-X-XX-OHT-X',
				'27-A4854-101-X-XX-BLK-B',
				'27-IM299105-B1-TX-BLK-X')";

$r=odbc_exec($conn, $qry);

$x=array();
while($row=odbc_fetch_array($r)){
$x[]=$row;
}
print_r($x);
 echo json_encode($x);


?>