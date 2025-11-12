<?php
// Set $base BEFORE including this file:
//   root pages: $base = '';
//   subfolder pages: $base = '..';
if (!isset($base)) { $base = ''; }
if (!isset($page_title)) { $page_title = 'VIT Store'; }
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title><?php echo htmlspecialchars($page_title); ?></title>
  <link rel="stylesheet" href="<?php echo $base; ?>/assets/css/style.css">
</head>
<body>
<?php include __DIR__ . '/navbar.php'; ?>
<div class="container">
