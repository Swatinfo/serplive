<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div id="error_msg"></div>
    <section class="content-header">
        <h1>
            Company
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">

        <!-- Info boxes -->
        <div class="box box-info">
            <div class="groups form large-9 medium-8 columns content">
                <form id="company_masters" method="post" accept-charset="utf-8">
                    <div style="display:none;"><input type="hidden" name="_method" value="POST"/></div>
                    <?php
                    if (!empty($companies)) {
                        foreach ($companies as $company) {
                            
                        }
                        ?>
                        <div class="form-group">
                            <legend>Edit Company Masters</legend>
                            <div class="input text required">
                                <label for="Company-Name">Company Name</label>
                                <input type="text" name="company_name" class="form-control" value="<?php echo $company->name; ?>" required="required" maxlength="200" id="company_name"/>
                            </div><br>
                            <div class="input text required">
                                <label for="Email">Email</label>
                                <input type="email" name="email" class="form-control" value="<?php echo $company->email; ?>" required="required" maxlength="200" id="email"/>
                            </div><br>
                            <div class="input text required">
                                <label for="Contact-Person">Contact Person</label>
                                <input type="text" name="contact_person" class="form-control" value="<?php echo $company->contact_person; ?>" required="required" id="contact_person"/>
                            </div><br>
                            <div class="input text required">
                                <label for="Phone-Number">Phone Number</label>
                                <input type="text" name="phone_number" class="form-control" value="<?php echo $company->phone_number; ?>" required="required" maxlength="200" id="phone_number"/>
                            </div><br>
                            <div class="input text required">
                                <label for="Fax">Fax</label>
                                <input type="text" name="fax" class="form-control" value="<?php echo $company->fax; ?>" required="required" maxlength="200" id="fax"/>
                            </div><br>
                            <div class="input text required">
                                <label for="Address">Address</label>
                                <input type="text" name="address" class="form-control" value="<?php echo $company->address; ?>" required="required" maxlength="200" id="address"/>
                            </div>
                            <div class="input text required">
                                <label for="Allowed IPs">Allowed IP Addresses for outside access</label>
                                <input type="text" name="allowed_ips" class="form-control" value="<?php echo $company->allowed_ips; ?>"  maxlength="200" id="allowed_ips"/>
                            </div>
                            <input type="hidden" name="id" id="id" value="<?php echo $company->id; ?>">
                        </div>
                </div>
                <div class="box-footer">
                    <a href="<?php echo site_url(); ?>/company_masters" class="btn btn-primary">Back</a> 
                    <button class="btn btn-success" type="button" class="update" id="update">Update</button>
                </div>
                <?php
            } else {
                ?>
                <div class="form-group">
                    <legend>Add Company Masters</legend>
                    <div class="input text required">
                        <label for="Company-Name">Company Name</label>
                        <input type="text" name="company_name" class="form-control" required="required" maxlength="200" id="company_name"/>
                    </div><br>
                    <div class="input text required">
                        <label for="Email">Email</label>
                        <input type="email" name="email" class="form-control" required="required" maxlength="200" id="email"/>
                    </div><br>
                    <div class="input text required">
                        <label for="Contact-Person">Contact Person</label>
                        <input type="text" name="contact_person" class="form-control" required="required" id="contact_person"/>
                    </div><br>
                    <div class="input text required">
                        <label for="Phone-Number">Phone Number</label>
                        <input type="text" name="phone_number" class="form-control" required="required" maxlength="200" id="phone_number"/>
                    </div><br>
                    <div class="input text required">
                        <label for="Fax">Fax</label>
                        <input type="text" name="fax" class="form-control" required="required" maxlength="200" id="fax"/>
                    </div><br>
                    <div class="input text required">
                        <label for="Address">Address</label>
                        <input type="text" name="address" class="form-control" required="required" maxlength="200" id="address"/>
                    </div><br>
                    <div class="input text required">
                        <label for="Allowed IPs">Allowed IP Addresses for outside access</label>
                        <input type="text" name="allowed_ips" class="form-control" value="<?php echo $company->allowed_ips; ?>"  maxlength="200" id="allowed_ips"/>
                    </div>
    <!--                            <input type="radio" name="status" id="status" value="Active" checked="">   Active &nbsp;&nbsp;
            <input type="radio" name="status" id="status" value="OnHold">   OnHold &nbsp;&nbsp;
            <input type="radio" name="status" id="status" value="Deactive">   Deactive &nbsp;&nbsp;-->
                </div>
                <div class="box-footer">
                    <a href="<?php echo site_url(); ?>/company_masters" class="btn btn-primary">Back</a> 
                    <button class="btn btn-success" type="button" class="add" id="add">Submit</button>
                </div>
                <?php
            }
            ?>
            </form>
        </div>
</div>   
</section><!-- /.content -->
</div><!-- /.box -->

<script type="text/javascript">

    $(document).ready(function ()
    {
        /* JQUERY VALIDATIONS */
        $('#company_masters').validate(
                {
                    rules:
                            {
                                company_name:
                                        {
                                            required: true
                                        },
                                email: {
                                    required: true
                                },
                                contact_person: {
                                    required: true
                                },
                                phone_number: {
                                    required: true
                                },
                                address: {
                                    required: true
                                },
                                fax: {
                                    required: true
                                },
                                comment:
                                        {
                                            required: true
                                        }
                            },
                    messages: {
                        company_name: {
                            required: "Company name is required"
                        },
                        email: {
                            required: "Email is required"
                        },
                        contact_person: {
                            required: "Contact person is required"
                        },
                        phone_number: {
                            required: "Phone number is required"
                        },
                        fax: {
                            required: "Fax is required"
                        },
                        address: {
                            required: "Address is required"
                        },
                        comment:
                                {
                                    required: "Reason is required"
                                }
                    },
                    highlight: function (element)
                    {
                        $(element).closest('div').addClass('has-error');
                    },
                    unhighlight: function (element)
                    {
                        $(element).closest('div').removeClass('has-error');
                    },
                    errorElement: 'span',
                    errorClass: 'has-error',
                    errorPlacement: function (error, element)
                    {
                        if (element.parent('.input-group').length) {
                            error.insertAfter(element.parent());
                        } else {
                            error.insertAfter(element);
                        }
                    }
                });
        $("#add").on("click", function ()
        {
            if ($("#company_masters").valid())
            {
                var form = $("#company_masters").serialize();
                $.ajax(
                        {
                            type: 'POST',
                            url: site_url + "/company_masters/insert",
                            data: form,
                            success: function (data)
                            {
                                if (data == 'TRUE')
                                {
                                    window.location = site_url + '/company_masters';
                                }
                                else
                                {
                                    $('#error_msg').html("<div class='alert alert-success alert-dismissible'><h4>The Company Name already exists...</h4></div>");
                                }
                            }
                        });
            }
            else
                return false;
        });
        $("#update").click(function ()
        {
            if ($("#company_masters").valid())
            {
                var id = $("#id").val();
                var update_form = $('#company_masters').serialize() + "&id=" + id;
                $.ajax(
                        {
                            type: 'POST',
                            url: site_url + "/company_masters/update",
                            data: update_form,
                            success: function (data)
                            {
                                if (data == 'TRUE')
                                {
                                    window.location = site_url + '/company_masters';
                                }
                                else
                                {
                                    $('#error_msg').html("<div class='alert alert-success alert-dismissible'><h4>The company name already exists...</h4></div>");
                                }
                            }
                        });
            }
            else
                return false;
        });
    });
</script>