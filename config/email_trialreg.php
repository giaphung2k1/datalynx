<?php
/*
 * --------------------------------
 * EMAIL
* --------------------------------
 * In this section we declare parameters for configuration
 * send email using php
 * --------------------------------
 *VARIABLE EXPLANATION
 * --------------------------------
 * protocol: Mail sending protocol
 * smtp_host: Host sending mail
 * smtp_port: Port
 * smtp_user: Email account login name
 * smtp_pass: Password of the email sending account
 * smtp_port: Port
 * mailtype: Email content format
 * charset: Mail content character code (UTF-8)
 */

 $config['email_trialreg'] = Array(
    'protocol' => 'smtp',
    'smtp_host' => 'smtp.office365.com',
    'smtp_port' => 587,
    'smtp_user' => 'support@datalynx.com.au',
    'smtp_fullname'=>'Datalynx Support Team',
    'smtp_pass' => 'Missing$2%4711',
    'stmp_secure'=>'tls',
    'smtp_timeout' => '7',
    'mailtype' => 'html',
    'charset' => 'UTF-8'
);


?>
