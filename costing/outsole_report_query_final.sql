
select distinct col from (
select * from (
  select outsole_id,
    outsole_part_no,
	ELEMENT,
	element +'_'+col col, 
    convert(nvarchar(100),value) value
  from
  (
  SELECT outsole_id, ELEMENT+'_'+  CAST(ROW_NUMBER() OVER(PARTITION BY outsole_part_no,element ORDER BY outsole_part_no,element) AS varchar(100)) AS ELEMENT,
   outsole_part_no, a_material, b_quantity, c_unit_price, d_cost FROM (
   select outsole_id,
	outsole_part_no,
case 
when SUBSTRING(material,1,2) ='46' then 'HEEL'
when SUBSTRING(material,1,2) ='47' then 'TPR'
when SUBSTRING(material,1,2) ='48' then 'WELT'
when SUBSTRING(material,1,2) in('08','09') then 'FOOTBED'
when SUBSTRING(material,1,2) ='27' then 'IMPORT'
ELSE 'OTHERS' END element, material a_material, quantity b_quantity, unit_price c_unit_price, cost d_cost
    from tbl_cost_outsole_dtls
	) Z
  ) src
  unpivot
  (
    value
    for col in (b_quantity, c_unit_price, d_cost)
  ) unpiv
 
    UNION ALL 
select distinct outsole_id,
    outsole_part_no,
	ELEMENT,
	element +'_'+col col, 
    value
  from
  (
  SELECT outsole_id, ELEMENT+'_'+  CAST(ROW_NUMBER() OVER(PARTITION BY outsole_part_no,element ORDER BY outsole_part_no,element) AS varchar(100)) AS ELEMENT,
   outsole_part_no, a_material, b_quantity, c_unit_price, d_cost FROM (
   select outsole_id,
	outsole_part_no,
case 
when SUBSTRING(material,1,2) ='46' then 'HEEL'
when SUBSTRING(material,1,2) ='47' then 'TPR'
when SUBSTRING(material,1,2) ='48' then 'WELT'
when SUBSTRING(material,1,2) in('08','09') then 'FOOTBED'
when SUBSTRING(material,1,2) ='27' then 'IMPORT'
ELSE 'OTHERS' END element, material a_material, quantity b_quantity, unit_price c_unit_price, cost d_cost
    from tbl_cost_outsole_dtls
	) Z
  ) src
  unpivot
  (
    value
    for col in (a_material)
  ) unpiv
) o
) p


