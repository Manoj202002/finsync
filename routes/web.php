<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    Front\LoginController,
	Front\DashboardController,
	Front\SuperMaster\UserController,
	Front\SuperMaster\BankMasterController,
	Front\Client\books_personal\financials\EwalletController,
	Front\DesignController,
	Front\Assessees\AssesseesController,
	Front\SuperMaster\ClientCodeController,
	Front\SuperMaster\UserAccountController,
	Front\SuperMaster\InternalUserAccountController,
	Front\SuperMaster\UdinController,
	Front\GroupController,
	Front\UdinTrackerController,
	Front\CommunicationController,
	Front\Client\ClientProfileController,
	Front\Client\books_personal\insurance\LifeController,
	Front\Client\books_personal\insurance\LoanController,
};
//use Illuminate\Support\Facades\Mail;

/*Route::get('/', function () {
    return view('welcome');
});*/

Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'loginProcess'])->name('login.submit');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/design', [DesignController::class, 'index'])->name('design');
// Created by Manoj

#CLIENT VIEW:

Route::get('/clients',function(){
    return view('clients.client_list');
});

Route::get('/super_master/system_user_accounts/demo',function(){
    return view('design.view_one');
});

#BANK MASTER SECTION:
Route::get('/bank_master_view', [BankMasterController::class, 'index'])->name('bank_master_view');

#CLIENT / E-WALLET:
Route::get('/financials/ewallet', [EwalletController::class, 'index'])->name('financials.ewallet.view');
Route::post('/financials/ewallet/store', [EwalletController::class, 'store'])->name('financials.ewallet.store');
Route::post('/financials/ewallet/update/{ewallet_sys_id}', [EwalletController::class, 'update'])->name('financials.ewallet.update'); 
Route::get('/financials/edit_ewallet/{ewallet_sys_id}/{assessee_id}',[EwalletController::class, 'Edit'])->name('financials.ewallet.edit');

Route::get('/financials/ewallet_statements/index/{id}',[EwalletController::class, 'viewTransactions'])->name('financials.ewallet.statements_view');
Route::post('/financials/ewallet_statements/store', [EwalletController::class, 'storeStatement'])->name('financials.ewallet.statement_store');
Route::put('/financials/ewallet_statements/update/{id}', [EwalletController::class, 'updateStatement'])->name('financials.ewallet.statement_update');

Route::post('/financials/ewallet_documents', [EwalletController::class, 'addStatementDocument'])->name('financials.ewallet.document_store');
Route::get('/financials/ewallet/documents/{statement_id}', [EwalletController::class, 'getDocuments'])->name('financials.ewallet.documents_view');
Route::delete('/financials/ewallet/document/delete/{id}', [EwalletController::class, 'deleteDocument'])->name('financials.ewallet.documents_delete');

/* Vignesh ROTES START *******************/ 

Route::get('super_master/bank_master', [BankMasterController::class, 'bankMaster'])->name('bank_master.index');
Route::get('super_master/co_op_master', [BankMasterController::class, 'coOpMaster'])->name('co_op_master.index');
Route::get('super_master/insurance_master', [BankMasterController::class, 'insuranceMaster'])->name('insurance_master.index');
Route::get('super_master/security_master', [BankMasterController::class, 'securityMaster'])->name('security_master.index');

// show
Route::get('super_master/get_institution/{institution}', 
    [BankMasterController::class, 'showInstitution']
)->name('institution.show');


// CREATE
Route::post('super_master/bank_master/add', [BankMasterController::class, 'storeBank'])->name('bank_master.add');
Route::post('super_master/co_op_master/add', [BankMasterController::class, 'storeCoOp'])->name('co_op_master.add');
Route::post('super_master/insurance_master/add', [BankMasterController::class, 'storeInsurance'])->name('insurance_master.add');
Route::post('super_master/security_master/add', [BankMasterController::class, 'storeSecurity'])->name('security_master.add');


// UPDATE
Route::put('super_master/update_bank/{institution}', [BankMasterController::class, 'updateInstitution'])->name('institution.update');

// DELETE
Route::delete('super_master/delete_bank/{institution}', [BankMasterController::class, 'deleteInstitution'])->name('institution.delete');

/* Vignesh ROTES END ***********************/


/* BHARAT ROTES START *********************************/

Route::get('/assessees/assessees_list', [AssesseesController::class, 'index'])->name('assessees.index');
Route::post('/assessees/get_pan_check', [AssesseesController::class, 'get_pan_check'])->name('assessees.get_pan_check');
Route::post('/assessees/add_assessee', [AssesseesController::class, 'add_assessee'])->name('assessees.add_assessee');

Route::get('/super_master', [DashboardController::class, 'super_master'])->name('dashboard.super_master');

//SuperMaster-ClientCodeMaster
Route::get('/super_master/client_code_master', [ClientCodeController::class, 'index'])->name('client_code_master.index');
Route::post('/super_master/add_cli_seq', [ClientCodeController::class, 'add_cli_seq'])->name('client_code_master.add_cli_seq');
Route::get('/super_master/get_clicode_by_id/{id}', [ClientCodeController::class, 'get_clicode_by_id'])->name('client_code_master.get_clicode_by_id');
Route::post('/super_master/update_cli_seq', [ClientCodeController::class, 'update_cli_seq'])->name('client_code_master.update_cli_seq');
Route::delete('/super_master/delete_cli_seq/{id}', [ClientCodeController::class, 'delete_cli_seq'])->name('client_code_master.delete_cli_seq');

//SuperMaster-UserAccount
Route::get('/super_master/user_accounts', [UserAccountController::class, 'index'])->name('user_account.index');
Route::post('/super_master/add_user_acc', [UserAccountController::class, 'add_user_acc'])->name('user_account.add_user_acc');
Route::get('/super_master/get_user_acc_id/{id}', [UserAccountController::class, 'get_user_acc_id'])->name('user_account.get_user_acc_id');
Route::post('/super_master/edit_user_acc', [UserAccountController::class, 'edit_user_acc'])->name('user_account.edit_user_acc');
Route::delete('/super_master/delete_user_acc/{id}', [UserAccountController::class, 'delete_user_acc'])->name('user_account.delete_user_acc');

//SuperMaster-InternalUserAccount
Route::get('/super_master/system_user_accounts', [InternalUserAccountController::class, 'index'])->name('int_user_account.index');
Route::post('/super_master/add_sys_user_acc', [InternalUserAccountController::class, 'add_sys_user_acc'])->name('int_user_account.add_sys_user_acc');
Route::get('/super_master/get_user_acc_id/{id}', [InternalUserAccountController::class, 'get_user_acc_id'])->name('int_user_account.get_user_acc_id');
Route::post('/super_master/edit_sys_user_acc', [InternalUserAccountController::class, 'edit_sys_user_acc'])->name('int_user_account.edit_sys_user_acc');
Route::delete('/super_master/delete_sys_user_acc/{id}', [InternalUserAccountController::class, 'delete_sys_user_acc'])->name('int_user_account.delete_sys_user_acc');

//SuperMaster-UDIN Fields Master
Route::get('/super_master/partner_doc_type_master', [UdinController::class, 'index'])->name('udin.index');
Route::post('/super_master/add_partner', [UdinController::class, 'add_partner'])->name('udin.add_partner');
Route::get('/super_master/get_partner_by_id/{id}', [UdinController::class, 'get_partner_by_id'])->name('udin.get_partner_by_id');
Route::post('/super_master/edit_partner', [UdinController::class, 'edit_partner'])->name('udin.edit_partner');
Route::delete('/super_master/delete_parner/{id}', [UdinController::class, 'delete_parner'])->name('udin.delete_parner');

Route::post('/super_master/add_doc', [UdinController::class, 'add_doc'])->name('udin.add_doc');
Route::post('/super_master/edit_doc', [UdinController::class, 'edit_doc'])->name('udin.edit_doc');
Route::delete('/super_master/delete_doc/{id}', [UdinController::class, 'delete_doc'])->name('udin.delete_doc');

//Group List
Route::get('/group_list', [GroupController::class, 'index'])->name('group.index');
Route::post('/group/add_group', [GroupController::class, 'add_group'])->name('group.add_group');
Route::post('/group/deactivate_group', [GroupController::class, 'deactivate_group'])->name('group.deactivate_group');
Route::post('/group/activate_group', [GroupController::class, 'activate_group'])->name('group.activate_group');
Route::get('/group_list/act_deact_histry', [GroupController::class, 'act_deact_histry'])->name('group.act_deact_histry');

//UDIN-Tracker
Route::get('/udin_tracker', [UdinTrackerController::class, 'index'])->name('udin_tracker.index');
Route::post('/udin_tracker/udin_trkr_add', [UdinTrackerController::class, 'udin_trkr_add'])->name('udin_tracker.udin_trkr_add');
Route::get('/udin_tracker/get_udin_by_id/{id}', [UdinTrackerController::class, 'get_udin_by_id'])->name('udin.get_udin_by_id');
Route::post('/udin_tracker/udin_trkr_edit', [UdinTrackerController::class, 'udin_trkr_edit'])->name('udin_tracker.udin_trkr_edit');
Route::post('/udin_tracker/render_table', [UdinTrackerController::class, 'render_table'])->name('udin_tracker.render_table');

//CommunicationMaster
Route::get('/communication_master', [CommunicationController::class, 'index'])->name('communication.index');
Route::post('/communication_master/sent_email_communi', [CommunicationController::class, 'sent_email_communi'])->name('communication.sent_email_communi');
Route::get('/communication_master/get_communi_id/{id}', [CommunicationController::class, 'get_communi_id'])->name('communication.get_communi_id');
Route::post('/communication_master/edit_master', [CommunicationController::class, 'edit_master'])->name('communication.edit_master');
Route::delete('/communication_master/del_communi_id/{id}', [CommunicationController::class, 'del_communi_id'])->name('communication.del_communi_id');
Route::post('/communication_master/send_updates_master', [CommunicationController::class, 'send_updates_master'])->name('communication.send_updates_master');
Route::get('/communication_master/view_recrds', [CommunicationController::class, 'view_recrds'])->name('communication.view_recrds');
Route::post('/communication_master/get_attach_fr_rcrds', [CommunicationController::class, 'get_attach_fr_rcrds'])->name('communication.get_attach_fr_rcrds');
//Client Profile
Route::post('/assessees/update_finyear', [ClientProfileController::class, 'update_finyear'])->name('client.update_finyear');
Route::get('/assessees/view_assessee/{id}', [ClientProfileController::class, 'index'])->name('client.view_assessee');
Route::get('/assessees/edit_assessee/{id}', [ClientProfileController::class, 'edit_assessee'])->name('client.edit_assessee');
Route::post('/assessees/edit_assessee_info', [ClientProfileController::class, 'edit_assessee_info'])->name('client.edit_assessee_info');
Route::post('/assessees/profile_pic', [ClientProfileController::class, 'profile_pic'])->name('client.profile_pic');
Route::get('/assessees/edit_realtionship_manager/{id}', [ClientProfileController::class, 'edit_realtionship_manager'])->name('client.edit_realtionship_manager');
Route::post('/assessees/update_realtionship_manager', [ClientProfileController::class, 'update_realtionship_manager'])->name('client.update_realtionship_manager');
Route::post('/assessees/update_client_status', [ClientProfileController::class, 'update_client_status'])->name('client.update_client_status');
Route::post('/assessees/add_assessee_alt_communication', [ClientProfileController::class, 'add_assessee_alt_communication'])->name('client.add_assessee_alt_communication');
Route::get('/assessees/edit_assessee_alt_communication/{id}', [ClientProfileController::class, 'edit_assessee_alt_communication'])->name('client.edit_assessee_alt_communication');
Route::post('/assessees/edit_assessee_alt_communication_info', [ClientProfileController::class, 'edit_assessee_alt_communication_info'])->name('client.edit_assessee_alt_communication_info');
Route::post('/assessees/add_assessee_per_address', [ClientProfileController::class, 'add_assessee_per_address'])->name('client.add_assessee_per_address');
Route::get('/assessees/edit_assessee_per_address/{id}', [ClientProfileController::class, 'edit_assessee_per_address'])->name('client.edit_assessee_per_address');
Route::post('/assessees/edit_assessee_per_address_info', [ClientProfileController::class, 'edit_assessee_per_address_info'])->name('client.edit_assessee_per_address_info');
Route::post('/assessees/add_assessee_corres_address', [ClientProfileController::class, 'add_assessee_corres_address'])->name('client.add_assessee_corres_address');
Route::get('/assessees/edit_assessee_cor_address/{id}', [ClientProfileController::class, 'edit_assessee_cor_address'])->name('client.edit_assessee_cor_address');
Route::post('/assessees/edit_assessee_cor_address_info', [ClientProfileController::class, 'edit_assessee_cor_address_info'])->name('client.edit_assessee_cor_address_info');
Route::post('/assessees/individual/add', [ClientProfileController::class, 'individual_add'])->name('client.individual_assessees.add');
Route::get('/assessees/edit_indvidual_assessee/{id}', [ClientProfileController::class, 'edit_indvidual_assessee'])->name('client.edit_indvidual_assessee');
Route::post('/assessees/edit_indvidual_assessee_info', [ClientProfileController::class, 'edit_indvidual_assessee_info'])->name('client.edit_indvidual_assessee_info');
Route::post('/assessees/firm/add', [ClientProfileController::class, 'firm_add'])->name('client.firm.add');
Route::get('/assessees/edit_firm_assessee/{id}', [ClientProfileController::class, 'edit_firm_assessee'])->name('client.edit_firm_assessee');
Route::post('/assessees/edit_firm_assessee_info', [ClientProfileController::class, 'edit_firm_assessee_info'])->name('client.edit_firm_assessee_info');

Route::post('/assessees/company/add', [ClientProfileController::class, 'company_add'])->name('client.company.add');
Route::get('/assessees/edit_company_assessee/{id}', [ClientProfileController::class, 'edit_company_assessee'])->name('client.edit_company_assessee');
Route::post('/assessees/edit_company_assessee_info', [ClientProfileController::class, 'edit_company_assessee_info'])->name('client.edit_company_assessee_info');

Route::post('/assessees/trust/add', [ClientProfileController::class, 'trust_add'])->name('client.trust.add');
Route::get('/assessees/edit_trust_assessee/{id}', [ClientProfileController::class, 'edit_trust_assessee'])->name('client.edit_trust_assessee');
Route::post('/assessees/edit_trust_assessee_info', [ClientProfileController::class, 'edit_trust_assessee_info'])->name('client.edit_trust_assessee_info');

Route::post('/assessees/attachments/do_upload', [ClientProfileController::class, 'do_upload'])->name('client.attachments.do_upload');
Route::delete('/assessees/delete_attachment/{id}', [ClientProfileController::class, 'delete_attachment'])->name('client.delete_attachment');

Route::post('/assessees/attachments/business_doc_upload', [ClientProfileController::class, 'business_doc_upload'])->name('client.attachments.business_doc_upload');
Route::delete('/assessees/delete_attachment_bus/{id}', [ClientProfileController::class, 'delete_attachment_bus'])->name('client.delete_attachment_bus');

Route::post('/assessees/add_tan_info', [ClientProfileController::class, 'add_tan_info'])->name('client.add_tan_info');
Route::post('/assessees/add_gst_info', [ClientProfileController::class, 'add_gst_info'])->name('client.add_gst_info');
Route::post('/assessees/add_iec_info', [ClientProfileController::class, 'add_iec_info'])->name('client.add_iec_info');

Route::get('/assessees/edit_tan/{assessee_id}/{tan_id}', [ClientProfileController::class, 'edit_tan'])->name('client.edit_tan');
Route::post('/assessees/edit_tan_info', [ClientProfileController::class, 'edit_tan_info'])->name('client.edit_tan_info');

Route::get('/assessees/edit_gst/{assessee_id}/{gst_id}', [ClientProfileController::class, 'edit_gst'])->name('client.edit_gst');
Route::post('/assessees/edit_gst_info', [ClientProfileController::class, 'edit_gst_info'])->name('client.edit_gst_info');

Route::get('/assessees/edit_iec/{assessee_id}/{iec_id}', [ClientProfileController::class, 'edit_iec'])->name('client.edit_iec');
Route::post('/assessees/edit_iec_info', [ClientProfileController::class, 'edit_iec_info'])->name('client.edit_iec_info');

Route::post('/assessees/add_misc_details', [ClientProfileController::class, 'add_misc_details'])->name('client.add_misc_details');
Route::get('/assessees/edit_misc_details/{id}', [ClientProfileController::class, 'edit_misc_details'])->name('client.edit_misc_details');
Route::post('/assessees/edit_misc_details_info', [ClientProfileController::class, 'edit_misc_details_info'])->name('client.edit_misc_details_info');


//Client - Books Personal / Insurance
Route::get('/insurance/life_insurance/{assessee_id}', [LifeController::class, 'life_insurance'])->name('client.insurance.life');
Route::post('/insurance/add_policy', [LifeController::class, 'add_policy'])->name('client.insurance.add_policy');
Route::get('/insurance/life_insurance_details/{assessee_id}/{policy_id}', [LifeController::class, 'life_insurance_details'])->name('client.life_insurance_details');
Route::post('/insurance/life_ins_doc_upload', [LifeController::class, 'life_ins_doc_upload'])->name('client.life_ins_doc_upload');
Route::delete('/insurance/delete_life_doc/{id}', [LifeController::class, 'delete_life_doc'])->name('client.delete_life_doc');

Route::post('/insurance/add_life_ins_statement/', [LifeController::class, 'add_life_ins_statement'])->name('client.add_life_ins_statement');
Route::get('/insurance/transactions/{assessee_id}/{bank_id}', [LifeController::class, 'transactions'])->name('client.life_insurance.transactions');
Route::get('/insurance/get_life_ins_statement_by_id/{bank_id}', [LifeController::class, 'get_life_ins_statement_by_id'])->name('client.get_life_ins_statement_by_id');
Route::post('/insurance/get_life_ins_all_stmnt', [LifeController::class, 'get_life_ins_all_stmnt'])->name('client.get_life_ins_all_stmnt');
Route::post('/insurance/edit_life_ins_statement', [LifeController::class, 'edit_life_ins_statement'])->name('client.edit_life_ins_statement');
Route::post('/insurance/get_life_ins_stmnt_doc', [LifeController::class, 'get_life_ins_stmnt_doc'])->name('client.get_life_ins_stmnt_doc');
Route::post('/insurance/life_ins_add_stmnt_doc', [LifeController::class, 'life_ins_add_stmnt_doc'])->name('client.life_ins_add_stmnt_doc');
Route::delete('/insurance/life_ins_doc_delete/{id}', [LifeController::class, 'life_ins_doc_delete'])->name('client.life_ins_doc_delete');

Route::put('insurance/update_policy/{assessee_id}/{policy_id}', [LifeController::class, 'update_policy'])
    ->name('client.insurance.update_policy');
	
//Client - Books Personal / Insurance - Loan
Route::get('/insurance/loan_insurance/{assessee_id}', [LoanController::class, 'loan_insurance'])->name('client.insurance.loan');
Route::post('/insurance/add_loan', [LoanController::class, 'add_loan'])->name('client.insurance.add_loan');
Route::get('/insurance/loan_details/{assessee_id}/{loan_id}', [LoanController::class, 'loan_details'])->name('client.loan_details');
Route::post('/insurance/loan_doc_upload', [LoanController::class, 'loan_doc_upload'])->name('client.loan_doc_upload');
Route::delete('/insurance/delete_loan_doc/{id}', [LoanController::class, 'delete_loan_doc'])->name('client.delete_loan_doc');

Route::put('insurance/update_loan/{assessee_id}/{loan_id}', [LoanController::class, 'update_loan'])->name('client.insurance.update_loan');

Route::get('/insurance/loan_transactions/{assessee_id}/{loan_id}', [LoanController::class, 'transactions'])->name('client.loan_insurance.transactions');
Route::post('/insurance/add_loan_ins_statement/', [LoanController::class, 'add_loan_ins_statement'])->name('client.add_loan_ins_statement');
Route::get('/insurance/get_loan_ins_statement_by_id/{loan_id}', [LoanController::class, 'get_loan_ins_statement_by_id'])->name('client.get_loan_ins_statement_by_id');
Route::post('/insurance/get_loan_ins_all_stmnt', [LoanController::class, 'get_loan_ins_all_stmnt'])->name('client.get_loan_ins_all_stmnt');
Route::post('/insurance/edit_loan_ins_statement', [LoanController::class, 'edit_loan_ins_statement'])->name('client.edit_loan_ins_statement');
Route::post('/insurance/get_loan_ins_stmnt_doc', [LoanController::class, 'get_loan_ins_stmnt_doc'])->name('client.get_loan_ins_stmnt_doc');
Route::post('/insurance/loan_ins_add_stmnt_doc', [LoanController::class, 'loan_ins_add_stmnt_doc'])->name('client.loan_ins_add_stmnt_doc');
Route::delete('/insurance/loan_ins_doc_delete/{id}', [LoanController::class, 'loan_ins_doc_delete'])->name('client.loan_ins_doc_delete');

/*Route::get('/test-mail', function () {
    try {
        Mail::raw('This is a test email from Laravel!', function ($message) {
            $message->to('sivabharath1986@gmail.com')
                    ->subject('Laravel Test Email');
        });

        return 'Mail sent successfully!';
    } catch (\Exception $e) {
        return 'Mail failed: '.$e->getMessage();
    }
});*/

/* BHARAT ROTES END *********************************/