<?php
$sidebar='settings';
include('config.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charshop="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="">
  <meta name="author" content="">
  <link rel="shortcut icon" href="images/favicon.png" type="image/png">

  <title>Galaxy Group</title>

  <link href="css/style.default.css" rel="stylesheet">
  <link href="css/jquery.datatables.css" rel="stylesheet">
  <link href="css/ajaxupload/style.css" rel="stylesheet">
</head>
<body>
<!-- Preloader -->
<div id="preloader">
    <div id="status"><i class="fa fa-spinner fa-spin"></i></div>
</div>
<section>
  <? include("sidebar.php"); ?>
  <!-- leftpanel -->
  <div class="mainpanel">
    <? include("header.php"); ?>
    <!-- headerbar -->
    <div class="contentpanel">         
        <div class="panel panel-default in">
          <div class="panel-heading">
            <h4 class="panel-title">Կարգավորումներ</h4>
          </div>
          <div class="panel-body panel-body-nopadding">
            <form id="updateSet" class="form-horizontal form-bordered">
          <?$settings = mysql_fetch_array(mysql_query("SELECT * FROM `settings`"));?>
            <div class="form-group">
              <label class="col-sm-3 control-label">Host:</label>
              <div class="col-sm-6">
                <input type="text" class="form-control mysql-data" data-type="host" value="<?=$settings['host'];?>">
              </div>
            </div>
            <div class="form-group">
              <label class="col-sm-3 control-label">Port:</label>
              <div class="col-sm-6">
                <input type="text" class="form-control mysql-data" data-type="port" value="<?=$settings['port'];?>">
              </div>
            </div>                  
            <div class="form-group">
              <label class="col-sm-3 control-label">Username:</label>
              <div class="col-sm-6">
                <input type="text" class="form-control mysql-data" data-type="username" value="<?=$settings['username'];?>">
              </div>
            </div>
            <div class="form-group">
              <label class="col-sm-3 control-label">Password:</label>
              <div class="col-sm-6">
                <input type="text" class="form-control mysql-data" data-type="pass" value="<?=$settings['pass'];?>">
              </div>
            </div> 
            <div class="form-group">
              <label class="col-sm-3 control-label">From Email:</label>
              <div class="col-sm-6">
                <input type="text" class="form-control mysql-data" data-type="from_email" value="<?=$settings['from_email'];?>">
              </div>
            </div> 
            <div class="form-group">
              <label class="col-sm-3 control-label">From Name:</label>
              <div class="col-sm-6">
                <input type="text" class="form-control mysql-data" data-type="from_name" value="<?=$settings['from_name'];?>">
              </div>
            </div>  
            </form>                
          </div><!-- panel-body -->
          <div class="panel-footer">
            <div class="col-sm-6 col-sm-offset-3">
              <button class="btn btn-warning action-btn hide" data-action="edit" data-table="settings"></button>
              <button type="button" class="btn btn-success saveSettings">Հաստատել</button>
            </div>
          </div><!-- panel-footer -->
        </div><!-- panel-default -->          
    </div><!-- contentpanel -->  
  </div><!-- mainpanel -->
</section>
<script src="js/jquery-1.10.2.min.js"></script>
<script src="js/jquery-migrate-1.2.1.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/modernizr.min.js"></script>
<script src="js/jquery.sparkline.min.js"></script>
<script src="js/toggles.min.js"></script>
<script src="js/retina.min.js"></script>
<script src="js/jquery.cookies.js"></script>

<script src="js/custom.js"></script>
<script src="js/common.js"></script>
</body>
</html>