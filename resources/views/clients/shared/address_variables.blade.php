<?php

$line_1 = '';
$line_2 = '';
$line_3 = '';
$city = '';
$state = '';
$pincode = '';
$country = '';
$is_corr_addr_same = '';


if($addressInfo->isNotEmpty()){
    foreach ($addressInfo as $adrsrow)    {
        $line_1 = $adrsrow->line_1;
		$line_2 = $adrsrow->line_2;
		$line_3 = $adrsrow->line_3;
		$city = $adrsrow->city;
		$state = $adrsrow->state;
		$pincode = $adrsrow->pincode;
		$country = $adrsrow->country;
		$is_corr_addr_same = $adrsrow->is_corr_addr_same;
        
    }
}

$cor_line_1 = '';
$line_2 = '';
$line_3 = '';
$city = '';
$state = '';
$pincode = '';
$country = '';



if($corraddressInfo->isNotEmpty()){
    foreach ($corraddressInfo as $cor_adrsrow)    {
        $cor_line_1 = $cor_adrsrow->cor_line_1;
		$line_2 = $cor_adrsrow->line_2;
		$line_3 = $cor_adrsrow->line_3;
		$city = $cor_adrsrow->city;
		$state = $cor_adrsrow->state;
		$pincode = $cor_adrsrow->pincode;
		$country = $cor_adrsrow->country;
		
        
    }
}

?>