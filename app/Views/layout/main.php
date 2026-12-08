<!DOCTYPE html>
<html lang="id">

<?= $this->include('layout/header') ?>

<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed">
<div class="wrapper">

    <?= $this->include('layout/topbar') ?>

    <?= $this->include('layout/sidebar') ?>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0"><?= esc($pageTitle ?? $title ?? 'Dashboard') ?></h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
                            <?php if (! empty($breadcrumb) && is_array($breadcrumb)): ?>
                                <?php foreach ($breadcrumb as $crumb): ?>
                                    <?php if (! empty($crumb['url'])): ?>
                                        <li class="breadcrumb-item"><a href="<?= esc($crumb['url']) ?>"><?= esc($crumb['label']) ?></a></li>
                                    <?php else: ?>
                                        <li class="breadcrumb-item active"><?= esc($crumb['label']) ?></li>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li class="breadcrumb-item active"><?= esc($pageTitle ?? $title ?? 'Dashboard') ?></li>
                            <?php endif; ?>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.content-header -->

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <?= $this->renderSection('content') ?>
            </div>
        </section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->

    <?= $this->include('layout/footer') ?>

</div>
<!-- ./wrapper -->
</body>
</html>
