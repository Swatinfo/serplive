<?php
if ($include_footerjs) {
    $versions = $this->Company_masters_model->get_version();

    if (!empty($versions)) {
        $version = $versions->version;
    } else {
        $version = "1.0";
    }
    ?>

    <footer class="footer main-footer">

        <div class="pull-right hidden-xs">

            <b>Version</b> <?php echo $version; ?>

        </div>
        <script>
            var currentTime = new Date()
            var year = currentTime.getFullYear()
            document.write('<strong>Copyright &copy; 2016-' + year + ' <a href="http://swatinfosystem.com">Swat Info System</a>.</strong> All rights reserved');
        </script>
        <!--<strong>Copyright &copy; 2016-2017 <a href="http://swatinfosystem.com">Swat Info System</a>.</strong> All rights reserved.-->

    </footer>

    <?php
}
?>

</body>

</html>