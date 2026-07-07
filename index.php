<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>
<main class="p-4" style="margin-left: 250px;">
    <!-- Bannière -->
    <div class="banner-brand rounded-4 shadow-sm p-5 text-center">
        <h1 class="banner-title">Omega Informatique Consulting</h1>
        <p class="banner-subtitle mt-3">Solutions Stratégiques en Marketing Digital & Pilotage de Performance</p>
        <div class="text-gold-shadow">OMEGA INFORMATIQUE CONSULTING</div>
    </div>

    <!-- Présentation -->
    <section class="mb-5">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 shadow-sm p-4">
                    <h5 class="text-primary"><i class="bi bi-graph-up-arrow"></i> Performance</h5>
                    <p class="small text-muted">Suivi en temps réel de vos KPIs pour une prise de décision agile.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm p-4">
                    <h5 class="text-primary"><i class="bi bi-people"></i> Ciblage</h5>
                    <p class="small text-muted">Atteignez les bons prospects au bon moment via une segmentation avancée.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm p-4">
                    <h5 class="text-primary"><i class="bi bi-shield-check"></i> Automatisation</h5>
                    <p class="small text-muted">Gagnez en productivité sur vos campagnes et publications récurrentes.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Galerie des Publications -->
    <h4 class="mb-3 text-secondary"><i class="bi bi-images me-2"></i>Galerie des Publications</h4>
    <div class="row g-3 mb-5">
        <?php
        $dir = __DIR__ . '/assets/img/';
        if (is_dir($dir)) {
            $files = array_diff(scandir($dir), array('.', '..', 'imagewsl'));
            foreach($files as $file):
                if (preg_match('/\.(jpg|jpeg|png)$/i', $file)): ?>
                <div class="col-md-2">
                    <div class="card shadow-sm border-0 h-100">
                        <img src="/assets/img/<?= $file ?>" class="card-img-top" style="height:100px; object-fit:cover;">
                    </div>
                </div>
            <?php endif; endforeach;
        }
        ?>
    </div>

    <!-- Planning Éditorial -->
    <div class="card shadow-sm p-4 border-0 rounded-4 mb-5">
        <h5 class="mb-3 fw-bold text-secondary"><i class="bi bi-calendar-event me-2"></i>Planning Éditorial</h5>
        <div id="calendar" style="min-height: 400px;"></div>
    </div>
</main>

<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js'></script>
<script>
  document.addEventListener('DOMContentLoaded', () => {
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
      initialView: 'dayGridMonth',
      events: '/modules/planning/api.php',
      height: 'auto',
      headerToolbar: { left: 'prev,next today', center: 'title', right: 'dayGridMonth,timeGridWeek' }
    });
    calendar.render();
  });
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
