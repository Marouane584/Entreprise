<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<div class="dashboard-header">
    <div>
        <span class="eyebrow">RegimeAliment</span>
        <h2>Tableau de bord administrateur</h2>
        <p>Surveillez les indicateurs clés et accédez rapidement à chaque module de gestion.</p>
    </div>
</div>

<div class="grid">
    <div class="card"><div class="label">Utilisateurs</div><div class="kpi"><?= esc((string) $stats['users']) ?></div></div>
    <div class="card gold"><div class="label">Utilisateurs Gold</div><div class="kpi"><?= esc((string) $stats['gold_users']) ?></div></div>
    <div class="card"><div class="label">Codes disponibles</div><div class="kpi"><?= esc((string) $stats['codes']) ?></div></div>
    <div class="card"><div class="label">Regimes</div><div class="kpi"><?= esc((string) $stats['regimes']) ?></div></div>
    <div class="card"><div class="label">Activites</div><div class="kpi"><?= esc((string) $stats['activites']) ?></div></div>
    <div class="card revenue"><div class="label">Ventes regimes</div><div class="kpi"><?= esc((string) $stats['sales']) ?></div></div>
    <div class="card revenue"><div class="label">Revenus regimes</div><div class="kpi"><?= esc(number_format((float) $stats['revenue'], 0, ',', ' ')) ?> Ar</div></div>
    <div class="card gold"><div class="label">Revenus Gold</div><div class="kpi"><?= esc(number_format((float) $stats['gold_revenue'], 0, ',', ' ')) ?> Ar</div></div>
</div>

<div class="charts">
    <div class="section">
        <h2>Graphique des revenus mensuels</h2>
        <div class="chart-box"><canvas id="revenueMonthlyChart"></canvas></div>
    </div>
    <div class="section">
        <h2>Graphique des codes wallet par statut</h2>
        <div class="chart-box"><canvas id="codeStatusChart"></canvas></div>
    </div>
</div>

<div class="tables">
    <div class="section">
        <h2>Revenus par regime</h2>
        <table>
            <thead>
                <tr><th>Regime</th><th>Revenu</th><th>Visualisation</th></tr>
            </thead>
            <tbody>
                <?php
                    $maxRevenue = 1.0;
                    if (!empty($revenueByRegime)) {
                        $maxRevenue = max(array_map(static fn($r) => (float) ($r['revenue'] ?? 0), $revenueByRegime));
                        if ($maxRevenue <= 0) {
                            $maxRevenue = 1.0;
                        }
                    }
                ?>
                <?php foreach ($revenueByRegime as $regime): ?>
                    <?php $width = ((float) $regime['revenue'] / $maxRevenue) * 100; ?>
                    <tr>
                        <td><strong><?= esc((string) $regime['nom']) ?></strong></td>
                        <td><?= esc(number_format((float) $regime['revenue'], 2, ',', ' ')) ?> Ar</td>
                        <td>
                            <div class="bar-wrap"><div class="bar" style="width: <?= esc((string) round($width, 2)) ?>%"></div></div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="section">
        <h2>Utilisateurs par objectif</h2>
        <table>
            <thead>
                <tr><th>Objectif</th><th>Nombre</th><th>Part</th></tr>
            </thead>
            <tbody>
                <?php $totalObj = array_sum(array_map(static fn($o) => (int) $o['count'], $usersByObjectif)); ?>
                <?php foreach ($usersByObjectif as $obj): ?>
                    <?php $pct = $totalObj > 0 ? ((int) $obj['count'] / $totalObj) * 100 : 0; ?>
                    <tr>
                        <td><?= esc((string) $obj['objectif']) ?></td>
                        <td><strong><?= esc((string) $obj['count']) ?></strong></td>
                        <td><?= esc((string) round($pct, 1)) ?>%</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="section">
    <h2>Tableau croise: objectif utilisateur x objectif regime achete</h2>
    <table class="cross">
        <thead>
            <tr>
                <th>Objectif utilisateur \ regime</th>
                <?php foreach ($objectifLabels as $key => $label): ?>
                    <th><?= esc((string) $label) ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($objectifLabels as $userKey => $userLabel): ?>
                <tr>
                    <td><strong><?= esc((string) $userLabel) ?></strong></td>
                    <?php foreach ($objectifLabels as $regimeKey => $unused): ?>
                        <td><?= esc((string) ($crossTable[$userKey][$regimeKey] ?? 0)) ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const monthlyLabels = <?= json_encode($monthlyLabels ?? []) ?>;
    const monthlyRevenue = <?= json_encode($monthlyRevenue ?? []) ?>;
    const codeStatus = <?= json_encode($codeStatus ?? []) ?>;

    const revenueCtx = document.getElementById('revenueMonthlyChart');
    if (revenueCtx) {
        new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: monthlyLabels,
                datasets: [{
                    label: 'Revenus (Ar)',
                    data: monthlyRevenue,
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37,99,235,0.15)',
                    fill: true,
                    tension: 0.3,
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });
    }

    const statusCtx = document.getElementById('codeStatusChart');
    if (statusCtx) {
        const labels = ['Disponible', 'Utilise', 'Invalide'];
        const values = [codeStatus.disponible || 0, codeStatus.utilise || 0, codeStatus.invalide || 0];
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels,
                datasets: [{
                    data: values,
                    backgroundColor: ['#16a34a', '#f59e0b', '#ef4444'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } }
            }
        });
    }
</script>

<?= $this->endSection() ?>
