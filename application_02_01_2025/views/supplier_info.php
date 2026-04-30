 <!-- Content Wrapper. Contains page content -->
 <div class="content-wrapper">
     <!-- Content Header (Page header) -->
     <section class="content-header">
         <h1> Suppliers </h1>
     </section>
     <!-- Main content -->
     <section class="content">
         <!-- Small boxes (Stat box) -->
         <?php
            // foreach ($suppliers as $s) {
            if (!empty($suppliers)) {
            ?>
             <div class="box box-info">
                 <div class="users view large-9 medium-8 columns content">
                     <h3><?php echo $suppliers->name; ?></h3>
                     <table class="table vertical-table">
                         <tr>
                             <th>Name</th>
                             <td><?php echo $suppliers->name; ?></td>
                         </tr>
                         <tr>
                             <th>Email</th>
                             <td><?php echo $suppliers->email; ?></td>
                         </tr>
                         <tr>
                             <th>QA Personal</th>
                             <td><?php echo $suppliers->qa_contact_person; ?></td>
                         </tr>
                         <tr>
                             <th>QA Contact</th>
                             <td><?php echo $suppliers->qa_phone_number; ?></td>
                         </tr>
                         <tr>
                             <th>Commercial Personal</th>
                             <td><?php echo $suppliers->commercial_contact_person; ?></td>
                         </tr>
                         <tr>
                             <th>Commercial Contact</th>
                             <td><?php echo $suppliers->commercial_phone_number; ?></td>
                         </tr>
                         <tr>
                             <th>Address</th>
                             <td><?php echo $suppliers->address; ?></td>
                         </tr>
                         <tr>
                             <th>Status</th>
                             <td>
                                 <?php
                                    if (($suppliers->status) == '1')
                                        echo 'Active';
                                    if (($suppliers->status) == '2')
                                        echo 'OnHold';
                                    if (($suppliers->status) == '0')
                                        echo 'Deactive';
                                    ?>
                             </td>
                         </tr>
                         <tr>
                             <th>Apporved On</th>
                             <td>
                                 <?php
                                    if ($suppliers->approval_date != null) {
                                        echo date("d-M-Y", strtotime($suppliers->approval_date));
                                    } else {
                                        echo "-";
                                    }
                                    ?>
                             </td>
                         </tr>
                         <tr>
                             <th>Created By</th>
                             <td><?php echo $suppliers->username . ' ' . date('d-M-Y H:i:s',  strtotime($suppliers->created)); ?></td>
                         </tr>
                     </table>                     
                 </div>
                 <div class="box">
                     <div class="box-body">

                         <div style="display:none;"></div>

                         <legend>Supplier SLA</legend>
                         <table id="datatable" class="table table-bordered table-striped nowrap">
                             <thead>
                                 <tr>
                                     <th>Last SLA Approval date</th>
                                     <th>Next SLA Revision Date</th>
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
                                                    $documents = $this->Suppliers_model->get_audit_docs($audit->id);
                                                    // echo "<pre>".print_r($documents,true)."</pre>";
                                                    if (!empty($documents)) {
                                                        $file_path = "uploads/suppliers/" . $suppliers->id;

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
                         <a href="<?php echo site_url(); ?>/suppliers" class="btn btn-primary">Back</a>
                     </div>
                 </div>
            </div>
             </div>
         <?php
            }
            ?>
     </section>
 </div>