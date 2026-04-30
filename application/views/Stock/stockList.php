<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1>Stock Management</h1>
        </div>
    </div>
    <section class="content">
        <div class="container-fluid">
            <div class="row mb-3">

                <div class="col-md-3">
                    <label for="product_filter">Filter by Product</label>
                    <select id="product_filter" name="product_filter" class="form-control select2">
                        <option value="">All Products</option>

                        <?php
                        foreach ($client_products as $cp) {

                            echo '<option value=' . $cp->id . '>' . $cp->client_code . "-" . $cp->product_code . "-" . $cp->name . ' ' . $cp->strength . $cp->short_name . '</option>';
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="client_filter">Filter by Client</label>
                    <select id="client_filter" name="client_filter" class="form-control select2">
                        <option value="">All Clients</option>

                        <?php
                        foreach ($clients as $client) {

                            echo '<option value=' . $client->id . '>' . $client->client_code . '-' . $client->name . '</option>';
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="status_filter">Filter by Status</label>
                    <select id="status_filter" name="status_filter" class="form-control select2">
                        <option value="">All Statuses</option>
                        <?php foreach ($statuses as $status): ?>
                            <option value="<?= $status->id ?>"><?= $status->name ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-2">
                    <label for="locations">Locations</label>
                    <select name="locations_filter[]" id="locations_filter" class="form-control select2 locations_filter" multiple minimum="0" maximum="0">
                        <?php foreach ($locations as $location): ?>
                            <option value="<?= $location->id ?>"><?= $location->name ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">

                    <?php
                    if ($permissions->add_rec === '1' || $this->session->userdata('is_sys_admin') === '1' || $this->session->userdata('group_name') === 'Administration') { ?>
                        <br />
                        <a href="<?php echo site_url(); ?>/ProductStock/add_stock" class="btn btn-primary">Add In Stock</a>
                        <!-- <a href="<?php echo site_url(); ?>/ProductStock/remove_stock" class="btn btn-danger">Add Out Stock</a> -->
                    <?php } ?>
                </div>
            </div>
        </div>
        <div class="box">
            <div class="box-body">
                <table id="grouped_stock_table" class="table table-bordered table-striped" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>Action</th>
                            <th class="nowrap">Ref. No</th>
                            <th class="nowrap">Status</th>
                            <th>Client</th>
                            <th>Product</th>
                            <th>Batch<br />No</th>
                            <th>Pack<br />Size</th>
                            <th>Expiry<br />As Per<br />Pack</th>
                            <th>Expiry<br />Date</th>
                            <th>Total Number<br />of Boxes</th>
                            <th>No of<br />Unit/Box</th>

                            <th>Total<br />Units</th>
                            <th>Total<br />Available<br />Units</th>
                            <th>Boxes<br />Per Pallet</th>
                            <th>Total<br />Pallets</th>

                            <th>Created By</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>Action</th>
                            <th>Ref. No</th>
                            <th>Status</th>
                            <th>Client</th>
                            <th>Product</th>
                            <th>Batch<br />No</th>
                            <th>Pack<br />Size</th>
                            <th>Expiry<br />As Per<br />Pack</th>
                            <th>Expiry<br />Date</th>
                            <th>Total Number <br />of Boxes</th>
                            <th>No of<br />Unit/Box</th>

                            <th>Total<br />Units</th>
                            <th>Total<br />Available<br />Units</th>
                            <th>Boxes<br />Per Pallet</th>
                            <th>Total<br />Pallets</th>

                            <th>Created By</th>
                        </tr>
                    </tfoot>
                </table>
            </div>

        </div>
    </section>
</div>
<div id="fade-wrapper"></div>
<style>
    #fade-wrapper {
        display: none;
        position: fixed;
        height: 100vh;
        width: 100vw;
        background: rgba(0, 0, 0, 0.5);
    }
</style>

<script>
    $(document).ready(function() {
        // Initialize Select2
        $('#product_filter').select2({
            // placeholder: "Select product",
            allowClear: true
        });
        $('#client_filter').select2({
            // placeholder: "Select client",
            allowClear: true
        });
        $('#status_filter').select2({
            // placeholder: "Select status",
            allowClear: true
        });
        $('#locations_filter').select2({
            // placeholder: "Select location",
            allowClear: true
        });

        $(document).on('click', '.print_unit_label', function(e) {

            e.preventDefault();
            $('.print_unit_label').attr({
                'disabled': 'disabled'
            });
            var id = $(this).attr('data-id');
            var qty = $(this).attr('data-qty');
            var dataRefNo = $(this).attr('data-ref-no');

            var locationRedirect = $(this).attr('href');

            async function dialogBox(id) {
                const {
                    value: commentInput,
                    isConfirmed,
                    isDismissed,
                } = await Swal.fire({
                    title: "Are you sure?",
                    text: "You want to print unit label?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: '#DD6B55',
                    confirmButtonText: 'Yes, I am sure!',
                    cancelButtonText: "No, cancel it!",
                    reverseButtons: true,
                    input: 'text',
                    inputLabel: 'Please enter your comment ‍',
                    inputPlaceholder: 'Enter comment',
                    inputAttributes: {
                        autocomplete: 'off',
                        autocomplete: 'none'
                    },
                    inputValue: dataRefNo + " unit label printed",
                    inputValidator: (value) => {
                        if (!value) {
                            return "You need to write something!";
                        }
                    }
                })

                if (isConfirmed) {

                    $.ajax({
                        type: "POST",
                        dataType: 'JSON',
                        url: site_url + "/ProductStock/print_unit_label",
                        data: {
                            'id': id,
                            'commentInput': commentInput,
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    title: "Label printing",
                                    text: "Unit label printed successfully",
                                    icon: "success",
                                    showConfirmButton: true
                                }).then((result) => {
                                    window.open(locationRedirect, '_blank');
                                    location.reload();
                                });
                            } else {
                                Swal.fire({
                                    title: "Unit label not printed",
                                    text: "An error occurred while printing unit label.",
                                    icon: "error",
                                    showConfirmButton: true
                                }).then((result) => {
                                    location.reload();
                                });
                            }

                        }
                    });
                } else if (isDismissed) {
                    $('.print_unit_label').removeAttr('disabled');
                }
            }
            dialogBox(id)


        });

        $(document).on('click', '.print_pallet_label', function(e) {

            e.preventDefault();
            $('.print_pallet_label').attr({
                'disabled': 'disabled'
            });
            var id = $(this).attr('data-id');
            var qty = $(this).attr('data-qty');
            var dataRefNo = $(this).attr('data-ref-no');

            var locationRedirect = $(this).attr('href');

            async function dialogBox(id) {
                const {
                    value: commentInput,
                    isConfirmed,
                    isDismissed,
                } = await Swal.fire({
                    title: "Are you sure?",
                    text: "You want to print pallet label?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: '#DD6B55',
                    confirmButtonText: 'Yes, I am sure!',
                    cancelButtonText: "No, cancel it!",
                    reverseButtons: true,
                    input: 'text',
                    inputLabel: 'Please enter your comment ‍',
                    inputPlaceholder: 'Enter comment',
                    inputAttributes: {
                        autocomplete: 'off',
                        autocomplete: 'none'
                    },
                    inputValue: dataRefNo + " pallet label printed",
                    inputValidator: (value) => {
                        if (!value) {
                            return "You need to write something!";
                        }
                    }
                })

                if (isConfirmed) {

                    $.ajax({
                        type: "POST",
                        dataType: 'JSON',
                        url: site_url + "/ProductStock/print_pallet_label",
                        data: {
                            'id': id,
                            'commentInput': commentInput,
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    title: "Label printing",
                                    text: "Pallet label printed successfully",
                                    icon: "success",
                                    showConfirmButton: true
                                }).then((result) => {
                                    window.open(locationRedirect, '_blank');
                                    location.reload();
                                });
                            } else {
                                Swal.fire({
                                    title: "Pallet label not printed",
                                    text: "An error occurred while printing pallet label.",
                                    icon: "error",
                                    showConfirmButton: true
                                }).then((result) => {
                                    location.reload();
                                });
                            }

                        }
                    });
                } else if (isDismissed) {
                    $('.print_pallet_label').removeAttr('disabled');
                }
            }
            dialogBox(id)



        });

        $(document).on('click', '.hold_stock', function(e) {


            e.preventDefault();
            $('.hold_stock').attr({
                'disabled': 'disabled'
            });
            var id = $(this).attr('data-id');
            var qty = $(this).attr('data-qty');
            var dataRefNo = $(this).attr('data-ref-no');


            async function dialogBox(id) {
                const {
                    value: commentInput,
                    isConfirmed,
                    isDismissed,
                } = await Swal.fire({
                    title: "Are you sure?",
                    text: "You want to on hold stock?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: '#DD6B55',
                    confirmButtonText: 'Yes, I am sure!',
                    cancelButtonText: "No, cancel it!",
                    reverseButtons: true,
                    input: 'text',
                    inputLabel: 'Please enter your comment ‍',
                    inputPlaceholder: 'Enter comment',
                    inputAttributes: {
                        autocomplete: 'off',
                        autocomplete: 'none'
                    },
                    inputValue: dataRefNo + " stock on hold",
                    inputValidator: (value) => {
                        if (!value) {
                            return "You need to write something!";
                        }
                    }
                })

                if (isConfirmed) {

                    $.ajax({
                        type: "POST",
                        dataType: 'JSON',
                        url: site_url + "/ProductStock/hold_stock",
                        data: {
                            'id': id,
                            'commentInput': commentInput,
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    title: "Stock on hold",
                                    text: "Stock on hold successfully",
                                    icon: "success",
                                    showConfirmButton: true
                                }).then((result) => {

                                    location.reload();
                                });
                            } else {
                                Swal.fire({
                                    title: "Stock not on hold",
                                    text: "An error occurred while changing stock status to hold.",
                                    icon: "error",
                                    showConfirmButton: true
                                }).then((result) => {

                                    location.reload();
                                });
                            }

                        }
                    });
                } else if (isDismissed) {
                    $('.hold_stock').removeAttr('disabled');
                }
            }
            dialogBox(id)
        });


        $(document).on('click', '.quarantine_stock', function(e) {


            e.preventDefault();
            $('.quarantine_stock').attr({
                'disabled': 'disabled'
            });
            var id = $(this).attr('data-id');
            var qty = $(this).attr('data-qty');
            var dataRefNo = $(this).attr('data-ref-no');


            async function dialogBox(id) {
                const {
                    value: commentInput,
                    isConfirmed,
                    isDismissed,
                } = await Swal.fire({
                    title: "Are you sure?",
                    text: "You want to quarantine stock?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: '#DD6B55',
                    confirmButtonText: 'Yes, I am sure!',
                    cancelButtonText: "No, cancel it!",
                    reverseButtons: true,
                    input: 'text',
                    inputLabel: 'Please enter your comment ‍',
                    inputPlaceholder: 'Enter comment',
                    inputAttributes: {
                        autocomplete: 'off',
                        autocomplete: 'none'
                    },
                    inputValue: dataRefNo + " stock quarantined",
                    inputValidator: (value) => {
                        if (!value) {
                            return "You need to write something!";
                        }
                    }
                })

                if (isConfirmed) {

                    $.ajax({
                        type: "POST",
                        dataType: 'JSON',
                        url: site_url + "/ProductStock/quarantine_stock",
                        data: {
                            'id': id,
                            'commentInput': commentInput,
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    title: "Stock quarantined",
                                    text: "Stock quarantined successfully",
                                    icon: "success",
                                    showConfirmButton: true
                                }).then((result) => {

                                    location.reload();
                                });
                            } else {
                                Swal.fire({
                                    title: "Stock not quarantined",
                                    text: "An error occurred while changing stock status to quarantined.",
                                    icon: "error",
                                    showConfirmButton: true
                                }).then((result) => {

                                    location.reload();
                                });
                            }

                        }
                    });
                } else if (isDismissed) {
                    $('.quarantine_stock').removeAttr('disabled');
                }
            }
            dialogBox(id)
        });



        $(document).on('click', '.approve_stock', function(e) {

            e.preventDefault();
            $('.approve_stock').attr({
                'disabled': 'disabled'
            });
            var id = $(this).attr('data-id');
            var qty = $(this).attr('data-qty');
            var dataRefNo = $(this).attr('data-ref-no');

            async function dialogBox(id) {
                const {
                    value: commentInput,
                    isConfirmed,
                    isDismissed,
                } = await Swal.fire({
                    title: "Are you sure?",
                    text: "You want to approve stock?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: '#DD6B55',
                    confirmButtonText: 'Yes, I am sure!',
                    cancelButtonText: "No, cancel it!",
                    reverseButtons: true,
                    input: 'text',
                    inputLabel: 'Please enter your comment ‍',
                    inputPlaceholder: 'Enter comment',
                    inputAttributes: {
                        autocomplete: 'off',
                        autocomplete: 'none'
                    },
                    inputValue: dataRefNo + " stock approved",

                    inputValidator: (value) => {
                        if (!value) {
                            return "You need to write something!";
                        }
                    }
                })

                if (isConfirmed) {

                    $.ajax({
                        type: "POST",
                        dataType: 'JSON',
                        url: site_url + "/ProductStock/approve_stock",
                        data: {
                            'id': id,
                            'commentInput': commentInput,
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    title: "Stock approved",
                                    text: "Stock approved successfully",
                                    icon: "success",
                                    showConfirmButton: true
                                }).then((result) => {

                                    location.reload();
                                });
                            } else {
                                Swal.fire({
                                    title: "Stock bot approved",
                                    text: "An error occurred while changing stock status to approved.",
                                    icon: "error",
                                    showConfirmButton: true
                                }).then((result) => {

                                    location.reload();
                                });
                            }

                        }
                    });
                } else if (isDismissed) {
                    $('.approve_stock').removeAttr('disabled');
                }
            }
            dialogBox(id)


        });

        $(document).on('click', '.reject_stock', function(e) {

            e.preventDefault();
            $('.reject_stock').attr({
                'disabled': 'disabled'
            });
            var id = $(this).attr('data-id');
            var qty = $(this).attr('data-qty');
            var dataRefNo = $(this).attr('data-ref-no');

            async function dialogBox(id) {
                const {
                    value: commentInput,
                    isConfirmed,
                    isDismissed,
                } = await Swal.fire({
                    title: "Are you sure?",
                    text: "You want to reject stock?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: '#DD6B55',
                    confirmButtonText: 'Yes, I am sure!',
                    cancelButtonText: "No, cancel it!",
                    reverseButtons: true,
                    input: 'text',
                    inputLabel: 'Please enter your comment ‍',
                    inputPlaceholder: 'Enter comment',
                    inputAttributes: {
                        autocomplete: 'off',
                        autocomplete: 'none'
                    },
                    inputValue: dataRefNo + " stock rejected",
                    inputValidator: (value) => {
                        if (!value) {
                            return "You need to write something!";
                        }
                    }
                })

                if (isConfirmed) {

                    $.ajax({
                        type: "POST",
                        dataType: 'JSON',
                        url: site_url + "/ProductStock/reject_stock",
                        data: {
                            'id': id,
                            'commentInput': commentInput,
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    title: "Stock rejected",
                                    text: "Stock rejected successfully",
                                    icon: "success",
                                    showConfirmButton: true
                                }).then((result) => {

                                    location.reload();
                                });
                            } else {
                                Swal.fire({
                                    title: "Stock not rejected",
                                    text: "An error occurred while changing stock status to rejected.",
                                    icon: "error",
                                    showConfirmButton: true
                                }).then((result) => {

                                    location.reload();
                                });
                            }

                        }
                    });
                } else if (isDismissed) {
                    $('.reject_stock').removeAttr('disabled');
                }
            }
            dialogBox(id)
        });

        $(document).on('click', '.discard_stock', function(e) {


            e.preventDefault();
            $('.discard_stock').attr({
                'disabled': 'disabled'
            });
            var id = $(this).attr('data-id');
            var qty = $(this).attr('data-qty');
            var dataRefNo = $(this).attr('data-ref-no');

            async function dialogBox(id) {
                const {
                    value: commentInput,
                    isConfirmed,
                    isDismissed,
                } = await Swal.fire({
                    title: "Are you sure?",
                    text: "You want to discarded stock?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: '#DD6B55',
                    confirmButtonText: 'Yes, I am sure!',
                    cancelButtonText: "No, cancel it!",
                    reverseButtons: true,
                    input: 'text',
                    inputLabel: 'Please enter your comment ‍',
                    inputPlaceholder: 'Enter comment',
                    inputAttributes: {
                        autocomplete: 'off',
                        autocomplete: 'none'
                    },
                    inputValue: dataRefNo + " stock discarded",
                    inputValidator: (value) => {
                        if (!value) {
                            return "You need to write something!";
                        }
                    }
                })

                if (isConfirmed) {

                    $.ajax({
                        type: "POST",
                        dataType: 'JSON',
                        url: site_url + "/ProductStock/discard_stock",
                        data: {
                            'id': id,
                            'commentInput': commentInput,
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    title: "Stock discarded",
                                    text: "Stock discarded successfully",
                                    icon: "success",
                                    showConfirmButton: true
                                }).then((result) => {

                                    location.reload();
                                });
                            } else {
                                Swal.fire({
                                    title: "Stock not discarded",
                                    text: "An error occurred while changing stock status to discarded.",
                                    icon: "error",
                                    showConfirmButton: true
                                }).then((result) => {

                                    location.reload();
                                });
                            }

                        }
                    });
                } else if (isDismissed) {
                    $('.discard_stock').removeAttr('disabled');
                }
            }
            dialogBox(id)

        });


        $(document).on('click', '.release_stock', function(e) {

            e.preventDefault();
            $('.release_stock').attr({
                'disabled': 'disabled'
            });
            var id = $(this).attr('data-id');
            var qty = $(this).attr('data-qty');
            var dataRefNo = $(this).attr('data-ref-no');

            async function dialogBox(id) {
                const {
                    value: commentInput,
                    isConfirmed,
                    isDismissed,
                } = await Swal.fire({
                    title: "Are you sure?",
                    text: "You want to release stock?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: '#DD6B55',
                    confirmButtonText: 'Yes, I am sure!',
                    cancelButtonText: "No, cancel it!",
                    reverseButtons: true,
                    input: 'text',
                    inputLabel: 'Please enter your comment ‍',
                    inputPlaceholder: 'Enter comment',
                    inputAttributes: {
                        autocomplete: 'off',
                        autocomplete: 'none'
                    },
                    inputValue: dataRefNo + " stock released",
                    inputValidator: (value) => {
                        if (!value) {
                            return "You need to write something!";
                        }
                    }
                })

                if (isConfirmed) {

                    $.ajax({
                        type: "POST",
                        dataType: 'JSON',
                        url: site_url + "/ProductStock/release_stock",
                        data: {
                            'id': id,
                            'commentInput': commentInput,
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    title: "Stock release",
                                    text: "Stock release successfully",
                                    icon: "success",
                                    showConfirmButton: true
                                }).then((result) => {

                                    location.reload();
                                });
                            } else {
                                Swal.fire({
                                    title: "Stock not release",
                                    text: "An error occurred while changing stock status to released.",
                                    icon: "error",
                                    showConfirmButton: true
                                }).then((result) => {

                                    location.reload();
                                });
                            }

                        }
                    });
                } else if (isDismissed) {
                    $('.release_stock').removeAttr('disabled');
                }
            }
            dialogBox(id)


        });

        $(document).on('click', '.ship_stock', function(e) {
            e.preventDefault();
            var id = $(this).attr('data-id');
            var locationRedirect = $(this).attr('href');
            window.location.href = locationRedirect;

        });


        /* $(document).on('click', '.recall_stock', function(e) {
                    e.preventDefault();

                    $('.recall_stock').attr({
                        'disabled': 'disabled'
                    });
                    var id = $(this).attr('data-id');
                    swal({
                            title: "Are you sure?",
                            text: "You want to Recall Stock?",
                            type: "warning",
                            showCancelButton: true,
                            confirmButtonColor: '#DD6B55',
                            confirmButtonText: 'Yes, I am sure!',
                            cancelButtonText: "No, cancel it!",
                            closeOnConfirm: false,
                            closeOnCancel: true
                        },
                        function(isConfirm) {
                            if (isConfirm) {

                                $.ajax({
                                    type: "POST",
                                    dataType: 'JSON',
                                    url: site_url + "/ProductStock/recall_stock",
                                    data: {
                                        'id': id,
                                    },
                                    success: function(response) {
                                        if (response.success) {
                                            swal({
                                                title: "Stock Recalled",
                                                text: "Stock Recalled successfully",
                                                type: "success",
                                                showConfirmButton: true
                                            }, function() {
                                                location.reload();
                                            });
                                        } else {
                                            swal({
                                                title: "Stock Not Recalled",
                                                text: "An error occurred while changing stock status to Recalled.",
                                                type: "warning",
                                                showConfirmButton: true
                                            }, function() {
                                                location.reload();
                                            });
                                        }

                                    }
                                });
                            } else {
                                $('.recall_stock').removeAttr('disabled');
                            }
                        });
                });
        */


        // Initialize DataTable with server-side processing
        var table = "";

        function getAjaxData() {
            table = $('#grouped_stock_table').DataTable({
                "bProcessing": true,
                "processing": true,
                "bServerSide": true,
                autoWidth: false,
                "deferRender": true,
                'bDestroy': true,
                "bInfo": true,
                "bJQueryUI": true,
                "sServerMethod": "POST",
                "sAjaxSource": site_url + "ProductStock/getAjaxTable",
                "fnServerData": function(sSource, aoData, fnCallback, oSettings) {
                    oSettings.jqXHR = $.ajax({
                        "dataType": 'json',
                        "type": "POST",
                        "url": sSource,
                        "data": aoData,
                        "success": fnCallback
                    });
                },
                "fnPreDrawCallback": function() {
                    $('#fade-wrapper').fadeIn();
                },
                "fnDrawCallback": function(oSettings) {
                    total_rows = (oSettings._iRecordsTotal);
                    $('#fade-wrapper').fadeOut();
                },
                "fnServerParams": function(aoData) {
                    //                alert('')
                    aoData.push({
                        "name": "product_id",
                        "value": $('#product_filter').val()
                    });
                    aoData.push({
                        "name": "client_id",
                        "value": $('#client_filter').val()
                    });
                    aoData.push({
                        "name": "status_id",
                        "value": $('#status_filter').val()
                    });
                    aoData.push({
                        "name": "locations",
                        "value": $('#locations_filter').val()
                    });
                },
                "iDisplayLength": 50,
                "aLengthMenu": [
                    [10, 25, 50, 100, 200, -1],
                    [10, 25, 50, 100, 200, "All"]
                ],
                "aoColumnDefs": [{
                        "bSortable": false,
                        "aTargets": [0]
                    },
                    {
                        "bSearchable": false,
                        "aTargets": [0, 8, 9, 10, 11, 12, 13]
                    }
                ],
                columns: [{
                        data: 'action',
                        searchable: false,
                        orderable: false,
                        className: 'prelinewrap'
                    },
                    {
                        data: 'stock_reference_no',
                        className: 'nowrap'
                    },
                    {
                        data: 'status_name',
                        className: 'nowrap'
                    },
                    {
                        data: 'client_name',
                        className: 'nowrap'
                    },
                    {
                        data: 'product_name',
                        className: 'nowrap'
                    },
                    {
                        data: 'batch_no',
                        className: 'nowrap'
                    },
                    {
                        data: 'pack_size'
                    },
                    {
                        data: 'actual_expiry',
                        className: 'nowrap'
                    },
                    {
                        data: 'expiry_date',
                        className: 'nowrap'
                    },
                    {
                        data: 'total_no_of_boxes',
                        className: 'nowrap'
                    },
                    {
                        data: 'no_unit_per_box',
                        className: 'nowrap'
                    },

                    {
                        data: 'total_units',
                        className: 'nowrap'
                    },
                    {
                        data: 'total_available_units',
                        className: 'nowrap'
                    },
                    {
                        data: 'boxes_per_pallet',
                        className: 'nowrap'
                    },
                    {
                        data: 'total_pallets',
                        className: 'nowrap'
                    },

                    {
                        data: 'created_by'
                    }
                ],
                "language": [{
                    "processing": "<span class='glyphicon glyphicon-refresh glyphicon-refresh-animate'></span>"
                }],
                "scrollX": 2100,
                dom: 'lBfrtip',
                buttons: [{
                        extend: 'copy',
                        exportOptions: {
                            columns: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15]
                        }
                    },
                    {
                        extend: 'csv',
                        exportOptions: {
                            columns: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15]
                        }
                    },
                    {
                        extend: 'excel',
                        exportOptions: {
                            columns: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15]

                        }
                    }
                ]
            });

        }
        getAjaxData();
        // Redraw the table on filter change
        $('#product_filter, #status_filter').change(function() {
            table.ajax.reload();
            // getAjaxData();
        });
        $('#client_filter').change(function() {
            table.ajax.reload();
            // getAjaxData();
        });

        $('#locations_filter').on('select2:select', function(e) {

            table.ajax.reload();
        });
        $("#locations_filter").on("select2:unselecting", function(e) {

            table.ajax.reload();
        });


    });
</script>