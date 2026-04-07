<?php
$sidebar = 'services_rules';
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
            <div class="panel panel-default">
                <div class="panel-body">
					<? if (isset($access[2]) && $access[2]) { ?><a class="btn btn-success m-bot15" data-toggle="modal"
                                              data-target="#addModal"><i class="glyphicon glyphicon-plus"></i> Ավելացնել
                        նորը</a><? } ?>
                    <div class="ckbox ckbox-success pull-right">
                        <input type="checkbox"
                               id="checkboxSuccess" <?= isset($_SESSION['deleted']) && $_SESSION['deleted'] === true ? 'checked' : '' ?> >
                        <label for="checkboxSuccess">Ցուցադրել ջնջվածները</label>
                    </div>
                    <div class="table-responsive">
                        <table border="0" cellspacing="5" cellpadding="5" style="margin-bottom: 10px;">
                            <tbody>
                            <tr>
                                <td style="padding-right:6px">From</td>
                                <td><input style="width: 43px; border-radius: 3px; border: 1px solid #CCCCCC;"
                                           type="text" class="min" name="min"></td>
                                <td style="width: 13px;"></td>
                                <td style="padding-right:6px">To</td>
                                <td><input style="width: 43px; border-radius: 3px; border: 1px solid #CCCCCC;"
                                           type="text" class="max" name="max"></td>
                            </tr>

                            </tbody>
                        </table>
                        <table class="table table-hover table-bordered" id="table2">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Խումբ</th>
                                <th>Հասանելի խումբ</th>
                                <th>Ամսաթիվ</th>
                                <th><i class="fa fa-trash-o"></i></th>
                            </tr>
                            </thead>
                            <tbody>
							<?php
							$checkDeleted = '1=1';
							if(isset($_SESSION['deleted']) && $_SESSION['deleted']=== false) {
							    $checkDeleted = 'A.deleted = 0';
                            }
							$shops = mysql_query("SELECT A.*, SG.title as group_title, SGR.title as rule_title  FROM `services_rules` A LEFT JOIN services_group SG ON A.group_id = SG.id LEFT JOIN services_group SGR ON A.rule_group_id = SGR.id WHERE ". $checkDeleted);
							$index = 1;
							while ($shop = mysql_fetch_array($shops)) {
								?>
                                <tr data-id="<?= $shop['id']; ?>" class="<? echo $shop['deleted'] ? 'deleted ' : '';
								echo $access[3] ? '' : 'no-permission'; ?>">
                                    <td><?= $index; ?></td>
                                    <td data-type="name"><?= $shop['group_title']; ?></td>
                                    <td data-type="name"><?= $shop['rule_title']; ?></td>
                                    <td data-type="name"><?= $shop['create_date']; ?></td>
                                    <td><? if ($access[4]) { ?><a
                                            class="btn-delete btn btn-xs btn-<?= $shop['deleted'] ? 'info' : 'danger'; ?>">
                                            <i class="<?= $shop['deleted'] ? 'fa fa-undo' : 'glyphicon glyphicon-remove'; ?>"></i>
                                            </a><? } ?></td>
                                </tr>
								<? $index += 1;
							} ?>
                            </tbody>
                        </table>
                    </div>
                </div><!-- panel-body -->
            </div><!-- panel -->
        </div><!-- contentpanel -->
    </div><!-- mainpanel -->
</section>
<!-- Modal Edit-->
<div class="modal fade" id="delModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Ջնջել խանութը</h4>
            </div>
            <div class="modal-body">
                Դուք համոզված ե՞ք ջնջել
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Չեղարկել</button>
                <button type="button" class="btn btn-danger action-btn" data-action="del" data-table="services_rules">Ջնջել
                </button>
            </div>
        </div><!-- modal-content -->
    </div><!-- modal-dialog -->
</div><!-- modal -->
<div class="modal fade" id="recModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Վերականգնել խանութը</h4>
            </div>
            <div class="modal-body">
                Դուք համոզված ե՞ք վերականգնել
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Չեղարկել</button>
                <button type="button" class="btn btn-info action-btn" data-action="del" data-table="services_rules">Վերականգնել
                </button>
            </div>
        </div><!-- modal-content -->
    </div><!-- modal-dialog -->
</div><!-- modal -->
<!-- Modal Add-->
<div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Ավելացնել նոր Ծառայություն</h4>
            </div>
            <div class="modal-body">
                <form class="form">
                    <div class="form-group">
                        <label class="col-sm-4 control-label">Խումբ</label>
                        <div class="col-sm-8">
                            <select data-type="group_id" class="form-control mysql-data">
	                            <?php
	                            $sql = "SELECT * FROM services_group WHERE deleted = 0";
	                            $groupSelect = mysql_query($sql);
	                            while ($groupsSelect = mysql_fetch_array($groupSelect)){ ?>
		                            <option value="<?=$groupsSelect['id']?>"><?=$groupsSelect['title']?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-4 control-label">Խումբ</label>
                        <div class="col-sm-8">
                            <select data-type="rule_group_id" class="form-control mysql-data">
				                <?php
				                $sql = "SELECT * FROM services_group WHERE deleted = 0";
				                $groupSelect = mysql_query($sql);
				                while ($groupsSelect = mysql_fetch_array($groupSelect)){ ?>
                                    <option value="<?=$groupsSelect['id']?>"><?=$groupsSelect['title']?></option>
				                <?php } ?>
                            </select>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Չեղարկել</button>
                <button type="button" class="btn btn-success action-btn" data-action="add" data-table="services_rules">Հաստատել
                </button>
            </div>
        </div><!-- modal-content -->
    </div><!-- modal-dialog -->
</div><!-- modal -->
<!-- Modal Edit-->
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Փոփոխել խանութը</h4>
            </div>
            <div class="modal-body">
                <form class="form">
                    <div class="form-group">
                        <label class="col-sm-4 control-label">Խումբ</label>
                        <div class="col-sm-8">
                            <select data-type="group_id" class="form-control mysql-data">
					            <?php
					            $sql = "SELECT * FROM services_group WHERE deleted = 0";
					            $groupSelect = mysql_query($sql);
					            while ($groupsSelect = mysql_fetch_array($groupSelect)){ ?>
                                    <option value="<?=$groupsSelect['id']?>"><?=$groupsSelect['title']?></option>
					            <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-4 control-label">Խումբ</label>
                        <div class="col-sm-8">
                            <select data-type="rule_group_id" class="form-control mysql-data">
					            <?php
					            $sql = "SELECT * FROM services_group WHERE deleted = 0";
					            $groupSelect = mysql_query($sql);
					            while ($groupsSelect = mysql_fetch_array($groupSelect)){ ?>
                                    <option value="<?=$groupsSelect['id']?>"><?=$groupsSelect['title']?></option>
					            <?php } ?>
                            </select>
                        </div>
                    </div>
                </form>            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Չեղարկել</button>
                <button type="button" class="btn btn-warning action-btn" data-action="edit" data-table="services_rules">
                    Հաստատել
                </button>
            </div>
        </div><!-- modal-content -->
    </div><!-- modal-dialog -->
</div><!-- modal -->
<script src="js/jquery-1.10.2.min.js"></script>
<script src="js/jquery-migrate-1.2.1.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/modernizr.min.js"></script>
<script src="js/jquery.sparkline.min.js"></script>
<script src="js/toggles.min.js"></script>
<script src="js/retina.min.js"></script>
<script src="js/jquery.cookies.js"></script>

<script src="js/jquery.datatables.min.js"></script>
<script src="js/DT_bootstrap.js"></script>
<script src="js/chosen.jquery.min.js"></script>
<script src="js/ajaxupload-min.js"></script>
<script type="text/javascript">
    $.fn.dataTable.ext.search.push(
        function (settings, data, dataIndex) {
            var min = parseInt($('.min').val(), 10);
            var max = parseInt($('.max').val(), 10);
            var index = parseFloat(data[0]);

            if ((isNaN(min) && isNaN(max)) ||
                (isNaN(min) && index <= max) ||
                (min <= index && isNaN(max)) ||
                (min <= index && index <= max)) {
                return true;
            }
            return false;
        }
    );
</script>
<script src="js/custom.js"></script>
<script src="js/common.js"></script>

</body>
</html>