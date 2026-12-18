<?php

namespace Nottingham\CustomRecordNaming;

require_once APP_PATH_LIBRARIES . "phpqrcode/lib/full/qrlib.php";

// Only encode a survey link issued for this project.
if ( ! isset( $_GET['hash'] ) || ! is_string( $_GET['hash'] ) ||
     ! preg_match( '/^[a-zA-Z0-9_\-]{1,64}$/', $_GET['hash'] ) )
{
	exit;
}
$q = $module->query( 'SELECT 1 FROM redcap_surveys_participants sp JOIN redcap_surveys s ' .
                     'ON s.survey_id = sp.survey_id WHERE sp.hash = ? AND s.project_id = ? LIMIT 1',
                     [ $_GET['hash'], $module->getProjectId() ] );
if ( ! $q->fetch_assoc() )
{
	exit;
}

// Output QR code image
\QRcode::png(APP_PATH_SURVEY_FULL . '?s=' . $_GET['hash'] . '&_dag=' . $_GET['_dag'], false, 'H', 3);

