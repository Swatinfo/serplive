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
<script>
    /*
    function extend(a, b) {
        for (var key in b)
            if (b.hasOwnProperty(key))
                a[key] = b[key];
        return a;
    }
    */

    // keep default js alert to use in specific cases
    window.legacyAlert = window.alert;

    // types alert and confirm: "success", "error", "warning", "info", "question". Default: "warning"
    // overwrite default js alert
    window.alert = function(msg, title, type, params) {
        var title = (title == null) ? 'Warning' : title;
        var type = (type == null) ? 'warning' : type;
        swal($.extend({
            title: title,
            text: msg,
            type: type
        }, params || {}));
    };

    // keep default js alert to use in specific cases
    window.legacyConfirm = window.confirm;

    window.confirm = function(msg, title, type, func_if_yes, func_if_cancel, params) {
        var title = (title == null) ? 'Confirmation' : title;
        var type = (type == null) ? 'warning' : type;
        swal($.extend({
            title: title,
            text: msg,
            type: type,
            showCancelButton: true,
            cancelButtonText: "Cancel",
            confirmButtonText: "Ok",
            allowEscapeKey: false,
            allowOutsideClick: false
        }, params || {})).then(function(isConfirm) {
            if (isConfirm && func_if_yes instanceof Function) {
                func_if_yes();
            }
        }, function(dismiss) {
            // dismiss can be 'cancel', 'overlay', 'close', 'timer'
            if (dismiss === 'cancel' && func_if_cancel instanceof Function) {
                func_if_cancel()
            }
        })
    };
</script>
</body>

</html>