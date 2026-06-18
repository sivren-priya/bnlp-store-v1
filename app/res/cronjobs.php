<?php

$cronjobs = array();


//$cronjobs['pbx/import'] = '*/15 * * * *';
$cronjobs['sms/trigger'] = '* * * * *';
$cronjobs['payment_due/cache_payment_due'] = '30 9 * * *';

//$cronjobs['delta/index'] = '15 8 * * *';
$cronjobs['delta/index'] = '*/5 * * * *';

// $cronjobs['patch/generate_audit_report'] = '*/10 * * * *';
// $cronjobs['patch/generate_audit_report/application_june/edit'] = '*/40 * * * *';
// $cronjobs['patch/generate_audit_report/application_june/giveloan'] = '*/45 * * * *';
// $cronjobs['patch/generate_audit_report/application_june/add'] = '*/48 * * * *';
// $cronjobs['patch/generate_audit_report/repayment/add'] = '*/50 * * * *';
// $cronjobs['patch/generate_audit_report/repayment/edit'] = '*/55 * * * *';
// $cronjobs['patch/generate_audit_report/payment_due/create_repayment'] = '*/50 * * * *';
// $cronjobs['patch/generate_audit_report/payment_due/edit_repayment'] = '*/55 * * * *';
// $cronjobs['patch/generate_audit_report/payment_due/create_followup'] = '*/15 * * * *';


$cronjobs['application/monthly_dp_submission'] = '15 8 */30 * *';

//$cronjobs['reports/critical_checks'] = '5 3 * * *';

//db backup - must
$cronjobs['db/auto_backup'] = '30 22 * * *';
$cronjobs['reports/submit_failed_mlcb_entries'] = '45 22 * * *';

//$cronjobs['borrower_statement/auto_generate'] = '0 8 * * *';
//$cronjobs['borrower_statement/auto_generate'] = '0 9 * * *';

/* date: 2015-12-29; author: Ryan; note: not yet tested using real cronjob. Only tested thru browser -- URL: index.php/cronjob/run */
/* This should happen each year from 1st Jan - 21st Jan and 1st July to 21st July every year */
$cronjobs['borrower_statement/auto_generate_biannual'] = '0 22 01-21 01,07 *';

// $cronjobs['borrower_statement/bulk_email_borrower_statement'] = '0,30 23 01-21 01,07 *';
$cronjobs['borrower_statement/bulk_email_borrower_statement/3'] = '0,10,20,30,40,50 0-13,15-23 01-30 01,07 *'; //send only 5 SOA's each 10mins
//$cronjobs['borrower_statement/bulk_email_borrower_statement/10'] = '0,5,10,15,20,25,30,35,40,45,50,55 0-13,15-23 01-30 01,07 *'; //send only 5 SOA's each 10mins
//$cronjobs['borrower_statement/bulk_email_borrower_statement/2'] = '* * * * *';

$cronjobs['batch/add_repayment'] = '0 22 * * *';


// $cronjobs['borrower_statement/bulk_email_borrower_statement'] = '0 14 01-30 01,07 *'; // send all queued soa

$cronjobs['reports/zipped_mlcb_loan_dues'] = '0,10 23 01,15 * *'; // MLCB Submission of Loan Due Amounts Every Fortnight