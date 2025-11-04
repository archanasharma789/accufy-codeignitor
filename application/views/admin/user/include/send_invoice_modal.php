<div id="sendInvoiceModal_<?php echo html_escape($invoice->id) ?>" class="modal fade invoice_modal" tabindex="-1" role="dialog" aria-labelledby="vcenter" aria-hidden="true">
    <div class="modal-dialog modal-dialog-zoom modal-md">
        <form id="send-invoice-form" method="post" class="validate-form send-invoice-form" action="<?php echo base_url('admin/invoice/send')?>" role="form" novalidate>
            <div class="modal-content modal-md">
                <div class="modal-header">
                    <h4 class="modal-title" id="vcenter"><?php echo trans('send-invoice') ?></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <div class="modal-body">

                    <!-- Invoice To -->
                    <div class="form-group row">
                        <label class="col-sm-3 text-right control-label col-form-label"><?php echo trans('invoice-to') ?></label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="email_to" value="<?php echo helper_get_customer($invoice->customer)->email ?>" required>
                        </div>
                    </div>

                    <!-- Subject -->
                    <div class="form-group row">
                        <label class="col-sm-3 text-right control-label col-form-label"><?php echo trans('subject') ?></label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="subject" value="<?php echo trans('invoice') ?> #<?php echo html_escape($invoice->number) ?> <?php echo trans('from') ?> <?php echo user()->name ?>">
                        </div>
                    </div>

                    <!-- Message -->
                    <div class="form-group row">
                        <label class="col-sm-3 text-right control-label col-form-label"><?php echo trans('message') ?></label>
                        <div class="col-sm-9">
                            <textarea class="form-control" name="message"></textarea>
                        </div>
                    </div>

                    <!-- Send Copy to Myself -->
                    <div class="form-group row mt-10">
                        <div class="col-sm-3"></div>
                        <div class="col-sm-9">
                            <input type="checkbox" id="md_checkbox_22" class="filled-in chk-col-blue" value="1" name="is_myself">
                            <label for="md_checkbox_22"> <?php echo trans('send-a-copy-to-myself-at') ?> <b><?php echo user()->email ?></b></label>
                            <input type="hidden" name="email_myself" value="<?php echo user()->email ?>">
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <!-- CSRF token -->
                    <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                    <input type="hidden" name="send_invoice_id" value="<?php echo html_escape($invoice->id) ?>">
                    <input type="hidden" name="customer_id" value="<?php echo html_escape($invoice->customer) ?>">

                    <button type="submit" class="submit_btn btn btn-info rounded waves-effect pull-right"><?php echo trans('send') ?></button>
                    <button type="button" class="btn btn-default rounded waves-effect pull-right" data-dismiss="modal"><?php echo trans('close') ?></button>

                    <button type="button" id="testEmailBtn" class="btn btn-info">Test Email</button>
                </div>
            </div>
        </form>
    </div>

    <script>
    $(document).ready(function () {

        $('#testEmailBtn').click(function(e){
            e.preventDefault();

            var $modal = $(this).closest('.invoice_modal');

            var invoiceId  = $modal.find('input[name="send_invoice_id"]').val();
            var customerId = $modal.find('input[name="customer_id"]').val();
            var emailTo    = $modal.find('input[name="email_to"]').val();
            var subject    = 'Test Invoice Email';
            var message    = 'This is a test email from send_invoice_modal';

            var csrfName = $modal.find('input[name="<?php echo $this->security->get_csrf_token_name(); ?>"]').attr('name');
            var csrfHash = $modal.find('input[name="<?php echo $this->security->get_csrf_token_name(); ?>"]').val();

            // Disable button while sending
            $(this).prop('disabled', true).text('Sending...');

            $.ajax({
                url: '<?php echo base_url("admin/invoice/test_email"); ?>',
                type: 'POST',
                data: {
                    send_invoice_id: invoiceId,
                    customer_id: customerId,
                    email_to: emailTo,
                    subject: subject,
                    message: message,
                    [csrfName]: csrfHash
                },
                success: function(res){
                    var resultBox = $modal.find('#testEmailResult');
                    if(resultBox.length === 0){
                        resultBox = $('<div id="testEmailResult" class="mt-2"></div>');
                        $modal.find('#testEmailBtn').after(resultBox);
                    }
                    resultBox.html('<div class="alert alert-success">✅ ' + res + '</div>');
                },
                error: function(xhr){
                    var resultBox = $modal.find('#testEmailResult');
                    if(resultBox.length === 0){
                        resultBox = $('<div id="testEmailResult" class="mt-2"></div>');
                        $modal.find('#testEmailBtn').after(resultBox);
                    }
                    resultBox.html('<div class="alert alert-danger">❌ Failed: ' + xhr.responseText + '</div>');
                },
                complete: function(){
                    $modal.find('#testEmailBtn').prop('disabled', false).text('Test Email');
                }
            });
        });

    });
    </script>
</div>
