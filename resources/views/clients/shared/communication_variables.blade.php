<?php

$mobile_num = '';
$email_id = '';
$whatsapp_num = '';
$landline_num = '';


if($communicationInfo->isNotEmpty())
{
    foreach ($communicationInfo as $commrow)
    {
        $mobile_num = $commrow->mobile_num;
        $email_id = $commrow->email_id;
        $whatsapp_num = $commrow->whatsapp_num;
        $landline_num = $commrow->landline_num;
    }
}


?>