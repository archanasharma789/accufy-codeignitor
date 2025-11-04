<div class="content-wrapper">

    <!-- Content Header (Breadcrumb) -->
    <?php include "include/breadcrumb.php"; ?>

    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">

                <!-- Sidebar inside page (optional) -->
                <div class="col-md-4">
                    <div class="card card-body">
                        <ul class="nav nav-pills flex-column" id="emailTab" role="tablist">
                            <li class="nav-item mt-2">
                                <a class="nav-link active" href="#">
                                    <i class="fa fa-users mr-2"></i><?php echo trans('send-email'); ?>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Main form -->
                <div class="col-md-8 pl-4">
                    <div class="card card-body">

                        <!-- Flash messages -->
                        <?php if($this->session->flashdata('success')): ?>
                            <div class="alert alert-success">
                                <?php echo $this->session->flashdata('success'); ?>
                            </div>
                        <?php endif; ?>
                        <?php if($this->session->flashdata('error')): ?>
                            <div class="alert alert-danger">
                                <?php echo $this->session->flashdata('error'); ?>
                            </div>
                        <?php endif; ?>

                        <!-- Send Email Form -->
                        <form method="post" action="<?php echo base_url('admin/send_email/send'); ?>" role="form">

                            <div class="form-group">
                                <label><?php echo trans('user-type'); ?></label>
                                <select name="user_type" class="form-control" required>
                                    <option value="all"><?php echo trans('all-users'); ?></option>
                                    <option value="free"><?php echo trans('free-trial-users'); ?></option>
                                    <option value="paid"><?php echo trans('paid-users'); ?></option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label><?php echo trans('subject'); ?></label>
                                <input type="text" name="subject" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label><?php echo trans('message'); ?></label>
                                <textarea name="message" rows="8" class="form-control" required></textarea>
                            </div>

                            <!-- CSRF token -->
                            <input type="hidden" name="<?php echo $this->security->get_csrf_token_name();?>"
                                    value="<?php echo $this->security->get_csrf_hash();?>">

                            <button type="submit" class="btn btn-primary btn-lg btn-block mt-3">
                                <?php echo trans('send-email'); ?>
                            </button>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

</div>

<?php $this->load->view('admin/include/footer'); ?>
