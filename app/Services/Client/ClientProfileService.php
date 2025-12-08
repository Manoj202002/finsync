<?php
namespace App\Services\Client;

use Illuminate\Support\Facades\DB;

class ClientProfileService {

	/* ======================================================================
	Helper methods converted from the original CodeIgniter model methods
	(Kept inside controller for one-file conversion — move to Eloquent models
	as you prefer)
	====================================================================== */


	public function assesseeGroupMembersById($assessee_group_code) {
		return DB::table('assessees')->where('assessee_group_code', $assessee_group_code)->pluck('assessee_id')->toArray();
	}	
	
	public function getBkpCheck($user_mail)	{
		// replicates the original raw SQL which searches comma-separated lists.
		$sql = "SELECT team_name FROM team_master WHERE
		team_members = ?
		OR team_lead = ?
		OR team_lead LIKE ?
		OR team_lead LIKE ?
		OR team_lead LIKE ?
		OR team_members = ?
		OR team_members LIKE ?
		OR team_members LIKE ?
		OR team_members LIKE ?";


		$like1 = $user_mail . ',%';
		$like2 = '%,' . $user_mail . ',%';
		$like3 = '%,' . $user_mail;


		$results = DB::select($sql, [$user_mail, $user_mail, $like1, $like2, $like3, $user_mail, $like1, $like2, $like3]);
		return $results; // array of stdClass objects with team_name property
	}


	public function getBkpCheckByTm($assessee_id)	{
		return DB::table('client_service_master')->where('assessee_id', $assessee_id)->get();
	}	
	
	public function getAssesseeInfo($assessee_id){
		return DB::table('assessees')
				->select('assessee_id', 'assessee_name', 'assessee_pan', 'assessee_group_code', 'assessee_type', 'mobile_no', 'email_id', 
						'client_id', 'reference', 'assessee_type_map.assessee_type_desc as assessee_type_desc', 'dob', 'assessed_since', 
						'group_master.group_name as gn', 'rel_ship_mngr', 'category', 'active_inact_status', 'api_client_id')
				->join('assessee_type_map', 'assessees.assessee_type', '=', 'assessee_type_map.assessee_type_code')
				->join('group_master', 'assessees.assessee_group_code', '=', 'group_master.group_code')
				->where('assessee_id', $assessee_id)
				->get();
				//->toArray();
	}	
	
	public function getRelMngrHstry($assessee_id){
		return DB::table('relationship_manager_history')->where('assess_id', $assessee_id)->get();
	}


	public function getAssessProfile($assessee_id){
		//return DB::table('assessee_profie_pic')->where('assessee_id', $assessee_id)->get();
		return DB::table('assessee_profie_pic')->where('assessee_id', $assessee_id)->orderBy('Assessee_profie_pic_id')->first();
	}


	public function getClientActiveInactStatus($assessee_id)	{
		return DB::table('client_active_inactive_history')->where('assessee_id', $assessee_id)->get();
	}


	public function currentStatusRelNdClient($assessee_id)	{
		return DB::table('assessees')->where('assessee_id', $assessee_id)->get();
	}


	public function getRelMngrInfo($rel_ship_mngr)	{
		return DB::table('users')->where('email', $rel_ship_mngr)->get();
	}


	// Attachments
	public function getAttachmentInfo($assessee_id)	{
		return DB::table('attachments')->select('attachment_id', 'attachment_type', 'attachment_link', 'attachment_desc', 'upload_path')
										->where('assessee_id', $assessee_id)->get();
	}


	public function getBusinessAttachmentInfo($assessee_id)	{
		return DB::table('business_attachments')->select('attachment_id', 'attachment_type', 'attachment_link', 'attachment_desc', 'upload_path')
												->where('assessee_id', $assessee_id)->get();
	}

	public function attachmentTypeList()	{
		return DB::table('attachment_types')->get();
	}


	public function attachIndTypeList()	{
		return DB::table('individual_document_type_map')->get();
	}


	public function attachFirmTypeList()	{
		return DB::table('firm_document_type_map')->get();
	}


	public function attachCompTypeList()	{
		return DB::table('comp_document_type_map')->get();
	}


	public function attachTrustTypeList()	{
		return DB::table('trust_document_type_map')->get();
	}


	public function attachAopTypeList()	{
		return DB::table('aop_document_type_map')->get();
	}


	public function attachOtherTypeList()	{
		return DB::table('othr_document_type_map')->get();
	}
	
	public function getAddressInfo($assessee_id)	{
		return DB::table('addresses')
		->select('address_id', 'line_1', 'line_2', 'line_3', 'city', 'state', 'pincode', 'country', 'is_corr_addr_same')
		->where('assessee_id', $assessee_id)
		->get();
	}


	public function getCorrceAddressInfo($assessee_id)	{
		return DB::table('corr_addresses')
		->select('address_id', 'cor_line_1 as cor_line_1', 'line_2', 'line_3', 'city', 'state', 'pincode', 'country')
		->where('assessee_id', $assessee_id)
		->get();
	}


	public function getIndAssesseeInfo($assessee_id)	{
		return DB::table('individual_assessee_info')
		->select('assessee_id', 'aadhaar_num', 'edu_qualification', 'occupation', 'father_name', 'spouse_name', 'dom')
		->where('assessee_id', $assessee_id)
		->get();
	}


	public function getFirmAssesseeInfo($assessee_id)	{
		return DB::table('firm_assessee_info')
		->select('assessee_id', 'firm_regn_no', 'firm_regn_date')
		->where('assessee_id', $assessee_id)
		->get();
	}	
	
	public function getBusinessEntityInfo($assessee_id)	{
		return DB::table('business_entity_details')
		->select('assessee_id', 'gst', 'tan', 'iec')
		->where('assessee_id', $assessee_id)
		->get();
	}


	public function getTanEntityInfo($assessee_id)	{
		return DB::table('tan_entity_details')
		->select('assessee_id', 'tsys_id', 'tan')
		->where('assessee_id', $assessee_id)
		->get();
	}


	public function getGstEntityInfo($assessee_id)	{
		return DB::table('gst_entity_details')
		->select('assessee_id', 'gsys_id', 'gst')
		->where('assessee_id', $assessee_id)
		->get();
	}


	public function getIecEntityInfo($assessee_id)	{
		return DB::table('iec_entity_details')
		->select('assessee_id', 'isys_id', 'iec')
		->where('assessee_id', $assessee_id)
		->get();
	}	
	
	public function getCompAssesseeInfo($assessee_id)	{
		return DB::table('company_assessee_info')
		->select('assessee_id', 'cin')
		->where('assessee_id', $assessee_id)
		->get();
	}


	public function getCompEntityInfo($assessee_id)	{
		return DB::table('company_entity_details')
		->select('assessee_id', 'gst', 'tan', 'iec')
		->where('assessee_id', $assessee_id)
		->get();
	}


	public function getTrustAssesseeInfo($assessee_id)	{
		return DB::table('trust_assessee_info')
		->select('assessee_id', 'reg_num_12a', 'reg_num_80g')
		->where('assessee_id', $assessee_id)
		->get();
	}


	public function getCommInfo($assessee_id)	{
		return DB::table('communication')
		->select('mobile_num', 'email_id', 'whatsapp_num', 'landline_num')
		->where('assessee_id', $assessee_id)
		->get();
	}	
	
	public function activeInactiveStatusBlock($assessee_id)	{
		return DB::table('assessees')
		->where('assessee_id', $assessee_id)
		->get();
	}


	public function getMiscInfo($assessee_id)	{
		return DB::table('assessee_miscellaneous_info')
		->select('assessee_id', 'misc_text')
		->where('assessee_id', $assessee_id)
		->get();
	}	
	
    public function getTanEntityInfoById($tan_id)    {
        return DB::table('tan_entity_details')->select('assessee_id', 'tsys_id', 'tan')->where('tsys_id', $tan_id)->get();
    }	
	
    public function getGstEntityInfoById($gst_id)    {
        return DB::table('gst_entity_details')->select('assessee_id', 'gsys_id', 'gst')->where('gsys_id', $gst_id)->get(); 
    }	
	
    public function getIecEntityInfoById($iec_id)    {
        return DB::table('iec_entity_details')->select('assessee_id', 'isys_id', 'iec')->where('isys_id', $iec_id)->get(); 
    }


}