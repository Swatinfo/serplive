<!DOCTYPE html>
<html>
    <head>
        <title>Report Table</title>
        <style>
            @page { margin-top: 210px;
                    margin-bottom: 50px;
                    margin-right: 14px;
                    margin-left: 20px;
                    counter-reset: page;
            }
            /*            .footer {
                            border-top: 1px solid black;
                            width: 100%;
                            text-align: center;
                            position: fixed;
                            font-size: 12px;
                            bottom: 60px;
                        }
                        .footer .pagenum:before {
                            content:  counter(page) ;
                        }*/
            .header { position: fixed; top: -180px; left: 0px; right: 8px; height: 210px;  }
            table {
                border-collapse: collapse;
                padding-bottom: 2px;
            }
            table, td, th {
                border: 2px solid black;
            }
            body {
                margin-top:5px;
                margin-left:1px;
                margin-right: 0px;
                padding: 5px;
                padding-bottom: 20px;
                /*border: 2px solid black;*/
            }
            /*#pageNumber { content: counter(page) }*/
        </style>
    </head>
    <body>
        <div class="content-wrapper">

            <!-- Main content -->
            <section class="content">
                <!-- Info boxes -->
                <div class="box box-info">
                    <div class="groups form large-9 medium-8 columns content">
                        <?php
//                echo print_r($training_user, true);
//                echo print_r($trainings, true);
                        ?>
                        <div style=" padding:20px; text-align:center; border: 10px solid #787878;text-align: center;vertical-align: middle;line-height: 35px;">
                            <div style="  padding:20px; text-align:center; border: 5px solid #787878;">
                                <div style="font-size:50px; font-weight:bold;margin-top:35px;">Certificate of Completion</div>
                                <br><br>
                                <span style="font-size:25px"><i>This is to certify that</i></span>
                                <br><br>
                                <span style="font-size:30px"><b><?php echo ucfirst($training_user->first_name) . " " . ucfirst($training_user->last_name); ?></b></span><br/><br/>
                                <span style="font-size:25px"><i>has completed the training on</i></span> <br/><br/>
                                <span style="font-size:30px"><?php echo $trainings->name; ?></span> <br/><br/>

                                <span style="font-size:25px"><i>dated</i></span><br>

                                <div style="font-size:30px;margin-bottom:35px;"><?php echo date('d-m-Y', strtotime($training_user->completed_date)); ?></div>
                                <div style="width:100%;text-align: center;">
                                    <div style="font-size:18px;font-weight:bold;margin-left:15px;margin-top:5px;margin-bottom:5px;"><img width="140px" src="<?php echo base_url('/images/logo_arc_pdf.jpg'); ?>" /></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>



            </section>
            <!-- /.content -->
        </div>
    </body>
</html>