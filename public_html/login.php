
<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="shortcut icon" href="images/favicon.png" type="image/png">

    <title>Galaxy Group</title>

    <link href="css/style.default.css" rel="stylesheet">
</head>

<body class="signin">

<!-- Preloader -->
<div id="preloader">
    <div id="status"><i class="fa fa-spinner fa-spin"></i></div>
</div>

<section>

    <div class="signinpanel">
        <form method="post" action="ajax.php">
            <h4 class="nomargin">Մուտք</h4>
            <!-- <p class="mt5 mb20">Login to access your account.</p> -->

            <input type="text" class="form-control uname" placeholder="Մուտքանուն" name="username"/>
            <input type="password" class="form-control pword" placeholder="Գաղտնաբառ" name="password"/>
            <button type="submit" class="btn btn-success btn-block">Մուտք</button>
        </form>

        <div class="signup-footer">
            <!-- <div class="pull-left">
                &copy; 2015. All Rights Reserved.
            </div> -->
            <div class="pull-right">
                Created By: Smart Production LLC
            </div>
        </div>

    </div><!-- signin -->

</section>


<script src="js/jquery-1.10.2.min.js"></script>
<script src="js/jquery-migrate-1.2.1.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/modernizr.min.js"></script>
<script src="js/retina.min.js"></script>

<script src="js/custom.js"></script>

</body>
</html>