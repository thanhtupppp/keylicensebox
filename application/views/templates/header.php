<!DOCTYPE html>
<html lang="en">
<head>
	<title><?php echo $title ?> - LicenseBox</title>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="robots" content="noindex, nofollow">
	<meta name="theme-color" content="#3F51B5">
	<link rel="icon" type="image/png" href="<?php echo base_url(); ?>assets/images/favicon-32x32.png" sizes="32x32"/>
	<link rel="icon" type="image/png" href="<?php echo base_url(); ?>assets/images/favicon-16x16.png" sizes="16x16"/>
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/material-custom.css?v=lb172" />
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/DataTables/css/datatables.min.css"/>
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/DataTables/css/responsive.dataTables.min.css"/>
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/dataTables.bulma.css" />
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/FontAwesome/css/all.min.css"/>
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/JQueryDateTimePicker/jquery.datetimepicker.min.css"/>
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/Select2/css/select2.min.css"/>
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/Dropify/css/dropify.min.css"/>
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/BulmaTagsInput/css/bulma-tagsinput.min.css"/>
	<?php if(($this->router->fetch_class()=='pages')&&($this->router->fetch_method()=='dashboard'||$this->router->fetch_method()=='view')): ?>
		<link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/SimpleBar/css/simplebar.min.css"/>
	<?php endif; ?>
</head>
<body>
