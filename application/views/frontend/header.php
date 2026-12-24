<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="shortcut icon" href="assets/theme/images/eprap-icon.png">

    <title><?php echo getSettingItem( 'SiteTitle' ); ?></title>
    <meta name="description" content="Plab Manager" />
    <meta name="keywords" content="Plab Manager" />

    <base href="<?php echo base_url(); ?>" />
    <link rel="icon" href="assets/theme/images/eprap-icon.png">

    <link href="https://fonts.googleapis.com/css?family=Philosopher:400,400i,700,700i&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="assets/lib/bootstrap/css/bootstrap.min.css" type='text/css' media='all' />
    <link rel="stylesheet" href='assets/lib/font-awesome/font-awesome.min.css' type='text/css' media='all' />
    <link rel="stylesheet" href="assets/theme/css/layout.css">
    <link rel="stylesheet" href="assets/theme/css/style.css">
    <link rel="stylesheet" href="assets/admin/dist/css/color.css">
    <link rel="stylesheet" href="assets/theme/css/my_account.css">
    <link rel="stylesheet" href="assets/admin/dist/css/color-scheme.css">
    <link rel="stylesheet" href="assets/theme/css/responsive.css">
    <link rel="stylesheet" href="assets/lib/ajax.css">
    <link rel="stylesheet" href="assets/lib/loader/jquery.loading.min.css">
    <link href="assets/lib/toast/toastr.css" rel="stylesheet" type="text/css" />

    <link rel="stylesheet" href="assets/lib/plugins/select2/select2.min.css">
    <!--<link rel="stylesheet" type="text/css" href="assets/theme/css/owl.carousel.min.css">-->
    <!--<link rel="stylesheet" type="text/css" href="assets/theme/css/owl.theme.default.min.css">-->

    <script src="assets/lib/plugins/jQuery/jquery-2.2.3.min.js" type="text/javascript"></script>
    <script src="assets/lib/bootstrap/js/bootstrap.min.js" type="text/javascript"></script>

    <link rel="stylesheet" href="assets/lib/plugins/datepicker/datepicker3.css">
    <link href="https://fonts.googleapis.com/css2?family=Fira+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Purple skin: keep this after all other CSS -->
    <link rel="stylesheet" href="assets/theme/css/theme.css?v=<?= filemtime(FCPATH . 'assets/theme/css/theme.css'); ?>">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/holder/2.9.6/holder.min.js" type="text/javascript"></script>

    <script>(function(w){w.fpr=w.fpr||function(){w.fpr.q = w.fpr.q||[];w.fpr.q[arguments[0]=='set'?'unshift':'push'](arguments);};})(window);
        fpr("init", {cid:"5a6hgk3l"});
        fpr("click");
    </script>
    <script src="https://cdn.firstpromoter.com/fpr.js" async></script>

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-4SE9JP8LD2"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'G-4SE9JP8LD2');
    </script>
</head>
<?php $display_none = $display_none ?? ''; ?>
<body class="ep-page<?= strpos($display_none, 'style=') === 0 ? ' ep-embedded' : ''; ?>">

<header class="ep-header" <?= $display_none; ?>>
    <a class="ep-logo" href="https://www.eprap.com/"><img src="assets/theme/images/logo.png" alt="ePRAP"></a>
    <ul class="ep-nav" id="ep-nav">
        <?php foreach (student_top_links() as $item): ?>
            <li<?= $item['active'] ? ' class="is-active"' : ''; ?>><a href="<?= $item['url']; ?>"><?= $item['label']; ?></a></li>
        <?php endforeach; ?>
        <?php if (getLoginStudentData('student_id')): ?>
            <li class="ep-drawer-only"><a href="<?= site_url('student-messages/find-a-study-partner'); ?>">Find A Study Partner</a></li>
        <?php endif; ?>
    </ul>
    <?php if (getLoginStudentData('student_id')): ?>
        <a class="ep-header-cta" href="<?= site_url('student-messages/find-a-study-partner'); ?>"><i class="fa fa-users" aria-hidden="true"></i> Find A Study Partner</a>
    <?php endif; ?>
    <?php $this->load->view('frontend/font_size'); ?>
    <button class="ep-burger" type="button" aria-label="Menu" aria-expanded="false"><i class="fa fa-bars" aria-hidden="true"></i></button>
</header>
