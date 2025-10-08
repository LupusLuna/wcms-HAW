<?php global $Wcms ?>
<!DOCTYPE html>
<html lang="<?= $Wcms->get('config', 'siteLang') ?>">
 <head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title><?= $Wcms->get('config', 'siteTitle') ?> - <?= $Wcms->page('title') ?></title>

  <?= $Wcms->css() ?>
  <link rel="stylesheet" href="<?= $Wcms->asset('css/style.css') ?>">
</head>

<body>
<?= $Wcms->settings() ?>
<?= $Wcms->alerts() ?>
  <header class="site-header">
    <div class="container">
      <h1 class="site-title"><?php echo htmlspecialchars($Wcms->siteTitle()); ?></h1>
	<nav>
		<a href="<?= $Wcms->url() ?>">
			<?= $Wcms->siteTitle() ?>
		</a>
		<?= $Wcms->menu() ?>
	</nav>
    </div>
  </header>

  <main class="site-main container">
    <h2><?php echo htmlspecialchars($Wcms->page('title')); ?></h2>
	<?= $Wcms->page('content') ?>

    <!-- Beispiel Tabelle Prüfungstermine -->
    <section class="exam-schedule">
      <h3>Prüfungstermine</h3>
      <table>
        <thead>
          <tr>
            <th>Datum</th>
            <th>Uhrzeit</th>
            <th>Raum</th>
            <th>Thema</th>
            <th>Professor</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>15.10.2025</td>
            <td>09:00 – 11:00</td>
            <td>Gebäude A, Raum 101</td>
            <td>Programmierung 1</td>
            <td>Prof. Dr. Müller</td>
          </tr>
          <tr>
            <td>20.10.2025</td>
            <td>13:00 – 15:00</td>
            <td>Gebäude B, Raum 202</td>
            <td>Datenbanken</td>
            <td>Prof. Dr. Schmidt</td>
          </tr>
        </tbody>
      </table>
    </section>

  </main>
<aside>
    <?= $Wcms->block('subside') ?>
</aside>
  <footer class="site-footer">
    <?= $Wcms->footer() ?>
  </footer>

  <?php echo $Wcms->js(); ?>
  <script src="<?php echo $Wcms->asset('scripts/scripts.js'); ?>"></script>
</body>
</html>
