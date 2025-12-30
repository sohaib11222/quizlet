<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>quizyall</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Custom CSS -->
    <?php
    // Load path configuration
    require_once __DIR__ . '/../config/paths.php';
    // Always use absolute path for CSS to work with clean URLs
    $css_path = css_url('style.css');
    ?>
    <style>
        :root {
            --base-path: '<?php echo $BASE_PATH; ?>';
            --auth-bg-image: url('<?php echo image_url('QZ_Auth_LightV2.d6b0ba3d.png'); ?>');
        }
    </style>
    <link rel="stylesheet" href="<?php echo $css_path; ?>?v=<?php echo time(); ?>">
</head>