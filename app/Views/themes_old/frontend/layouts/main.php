<!DOCTYPE html>
<html>
<head>

    <title><?= $title ?? 'TOA Fantacalcio' ?></title>

</head>
<body>

    <nav style="padding:1rem;background:#4A1525;">
        <a href="/" style="color:#fff;margin-right:1rem;text-decoration:none;">Home</a>
        <a href="/leagues" style="color:#fff;margin-right:1rem;text-decoration:none;">Leghe</a>
        <a href="/teams" style="color:#fff;margin-right:1rem;text-decoration:none;">Squadre</a>
        <a href="/matchdays" style="color:#fff;text-decoration:none;">Giornate</a>
    </nav>

    <?= $this->renderSection('content') ?>

</body>
</html>