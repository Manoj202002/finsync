<!-- Individual assessee variable start -->
<?php

$aadhaar_num = '';
$edu_qualification = '';
$occupation = '';
$father_name = '';
$spouse_name = '';
$dom = '';



if($get_ind_assesseeInfo->isNotEmpty()){
    foreach ($get_ind_assesseeInfo as $ind_ass_row)    {
                $aadhaar_num = $ind_ass_row->aadhaar_num;
		$edu_qualification = $ind_ass_row->edu_qualification;
		$occupation = $ind_ass_row->occupation;
		$father_name = $ind_ass_row->father_name;
		$spouse_name = $ind_ass_row->spouse_name;
		$dom = $ind_ass_row->dom;
		
        
    }
}


?><!-- Individual assessee variable end -->


<!-- Firm assessee variable start -->
<?php

$firm_regn_no = '';
$firm_regn_date = '';




if($get_firm_assesseeInfo->isNotEmpty()){
    foreach ($get_firm_assesseeInfo as $firm_ass_row)    {
                $firm_regn_no = $firm_ass_row->firm_regn_no;
		$firm_regn_date = $firm_ass_row->firm_regn_date;
		
		
        
    }
}


?>

<?php

$gst = '';
$tan = '';
$iec = '';



/*if($get_firm_entityInfo->isNotEmpty())
{
    foreach ($get_firm_entityInfo as $firm_enty_row)    {
        $gst = $firm_enty_row->gst;
		$tan = $firm_enty_row->tan;
        $iec = $firm_enty_row->iec;
	}
}*/


?>
<!-- Firm assessee variable end -->


<!-- Company assessee variable start -->
<?php

$cin = '';





if($get_comp_assesseeInfo->isNotEmpty())
{
    foreach ($get_comp_assesseeInfo as $comp_ass_row)    {
                $cin = $comp_ass_row->cin;
		
		
        
    }
}


?>

<?php

$c_gst = '';
$tan = '';
$iec = '';



/*if($get_comp_entityInfo->isNotEmpty()){
    foreach ($get_comp_entityInfo as $comp_enty_row)    {
        $c_gst = $comp_enty_row->gst;
		$tan = $comp_enty_row->tan;
        $iec = $comp_enty_row->iec;
	}
}*/


?>

<!-- Company assessee variable end -->

<!-- Trust assessee variable start -->
<?php

$reg_num_12a = '';
$reg_num_80g = '';




if($get_trust_assesseeInfo->isNotEmpty())
{
    foreach ($get_trust_assesseeInfo as $trust_ass_row)
    {
                $reg_num_12a = $trust_ass_row->reg_num_12a;
		$reg_num_80g = $trust_ass_row->reg_num_80g;
		
		
        
    }
}


?>


<?php

$misc_text = '';




if($get_misc_Info->isNotEmpty())
{
    foreach ($get_misc_Info as $misc_row)
    {
                $misc_text = $misc_row->misc_text;
		
		
        
    }
}


?><!-- Individual assessee variable end -->