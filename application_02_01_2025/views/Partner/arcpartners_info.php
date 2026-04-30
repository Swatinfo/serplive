 <!-- Content Wrapper. Contains page content -->
 <div class="content-wrapper">
     <!-- Content Header (Page header) -->
     <section class="content-header">
         <h1> Client Vendors </h1>
     </section>
     <!-- Main content -->
     <section class="content">
         <!-- Small boxes (Stat box) -->
         <?php
            if (!empty($partners)) {
            ?>
             <div class="users view large-9 medium-8 columns content">
                 <h3><?php echo $partners->name; ?></h3>
                 <div class="box box-info">
                     <table class="table vertical-table">
                         <tr>
                             <th>Client Vendor Code</th>
                             <td><?php echo $partners->partner_code; ?></td>
                         </tr>
                         <tr>
                             <th>Name</th>
                             <td><?php echo $partners->name; ?></td>
                         </tr>
                         <tr>
                             <th>Email</th>
                             <td><?php echo $partners->email; ?></td>
                         </tr>
                         <tr>
                             <th>Address</th>
                             <td><?php echo $partners->address; ?></td>
                         </tr>
                         <tr>
                             <th>QA Contact</th>
                             <td><?php echo $partners->qa_contact_person; ?></td>
                         </tr>
                         <tr>
                             <th>QA Phone Number</th>
                             <td><?php echo $partners->qa_phone_number; ?></td>
                         </tr>
                         <tr>
                             <th>Commercial Contact</th>
                             <td><?php echo $partners->commercial_contact_person; ?></td>
                         </tr>
                         <tr>
                             <th>Commercial Phone Number</th>
                             <td><?php echo $partners->commercial_phone_number; ?></td>
                         </tr>
                         <tr>
                             <th>Apporved On</th>
                             <td>
                                 <?php
                                    if ($partners->approval_date != null) {
                                        echo date("d-M-Y", strtotime($partners->approval_date));
                                    } else {
                                        echo "-";
                                    }
                                    ?>
                             </td>
                         </tr>
                         <tr>
                             <th>Status</th>
                             <td>
                                 <?php
                                    if (($partners->status) == '1')
                                        echo 'Active';
                                    if (($partners->status) == '2')
                                        echo 'OnHold';
                                    if (($partners->status) == '0')
                                        echo 'Deactive';
                                    ?>
                             </td>
                         </tr>
                         <tr>
                             <th>Created By</th>
                             <td><?php echo $partners->username . ' ' . date('d-M-Y H:i:s',  strtotime($partners->created)); ?></td>
                         </tr>
                     </table>
                 </div>




                 <div class="box">
                     <div class="box-body">

                         <div style="display:none;"></div>

                         <legend>Client Vendor Verification</legend>
                         <table id="datatable" class="table table-bordered table-striped nowrap">
                             <thead>
                                 <tr>
                                     <th>Last Verification date</th>
                                     <th>Next Verification Date</th>
                                     <!-- <th>Next Revision Date</th> -->
                                     <th>Supporting Files</th>
                                     <th>Created By</th>
                                 </tr>
                             </thead>
                             <tbody>
                                 <?php
                                    if (!empty($audit_records)) {
                                        foreach ($audit_records as $audit) {
                                    ?>
                                         <tr>
                                             <!--<td><?php // echo $audit->id;                 
                                                        ?></td>-->
                                             <td><?php echo date('d-M-Y', strtotime($audit->last_audit_date)); ?></td>
                                             <td><?php echo date('d-M-Y', strtotime($audit->next_audit_date)); ?></td>
                                             <!-- <td><?php //echo date('d-M-Y', strtotime($audit->next_revision_date)); ?></td> -->
                                             <td>
                                                 
                                                 <?php
                                                    $documents = $this->Partners_model->get_audit_docs($audit->id);
                                                    // echo "<pre>".print_r($documents,true)."</pre>";
                                                    if (!empty($documents)) {
                                                        $file_path = "uploads/partners/" . $partners->id;

                                                        foreach ($documents as $doc) {
                                                            echo '<a href="' . base_url($file_path . "/" . $doc->name . '" download="' . $doc->name) . '">' . $doc->name . '<br/> Download</a><br /> ';
                                                        }
                                                    }
                                                    ?>

                                             </td>
                                             <td><?php echo $audit->username . ' ' . date('d-M-Y H:i:s', strtotime($audit->created)); ?></td>
                                         </tr>
                                 <?php }
                                    } ?>
                             </tbody>
                         </table>
                     </div>
                     <div class="box-footer">
                         <a href="<?php echo site_url(); ?>/partners" class="btn btn-primary">Back</a>
                     </div>
                 </div>

             </div>
         <?php
            }
            ?>
     </section>
 </div>