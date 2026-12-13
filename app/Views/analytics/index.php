<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="page-header">
    <h1>
        <?= esc($parent_menu ?? 'Dashboard') ?>
        <small>
            <i class="ace-icon fa fa-angle-double-right"></i>
            <?= esc($page_name ?? 'welcome') ?>
        </small>
    </h1>
</div>

<!-- KPI cards -->
<div class="row dash-kpi">
    <div class="col-xs-6 col-sm-6 col-md-3">
        <div class="infobox infobox-blue">
            <div class="infobox-icon"><i class="ace-icon fa fa-cubes"></i></div>
            <div class="infobox-data">
                <span class="infobox-data-number"><?= number_format($kpi['total_skus'] ?? 0) ?></span>
                <span class="infobox-text">Total SKUs</span>
            </div>
        </div>
    </div>
    <div class="col-xs-6 col-sm-6 col-md-3">
        <div class="infobox infobox-green">
            <div class="infobox-icon"><i class="ace-icon fa fa-dollar"></i></div>
            <div class="infobox-data">
                <span class="infobox-data-number">$<?= number_format($kpi['stock_value'] ?? 0) ?></span>
                <span class="infobox-text">Stock Value</span>
            </div>
        </div>
    </div>
    <div class="col-xs-6 col-sm-6 col-md-3">
        <div class="infobox infobox-orange">
            <div class="infobox-icon"><i class="ace-icon fa fa-exclamation-triangle"></i></div>
            <div class="infobox-data">
                <span class="infobox-data-number"><?= number_format($kpi['low_stock'] ?? 0) ?></span>
                <span class="infobox-text">Low Stock</span>
            </div>
        </div>
    </div>
    <div class="col-xs-6 col-sm-6 col-md-3">
        <div class="infobox infobox-red">
            <div class="infobox-icon"><i class="ace-icon fa fa-times-circle"></i></div>
            <div class="infobox-data">
                <span class="infobox-data-number"><?= number_format($kpi['out_of_stock'] ?? 0) ?></span>
                <span class="infobox-text">Out of Stock</span>
            </div>
        </div>
    </div>
</div>

<!-- Charts + low stock -->
<div class="row">
    <div class="col-xs-12 col-md-8">
        <div class="widget-box">
            <div class="widget-header">
                <h4 class="widget-title">
                    <i class="ace-icon fa fa-exchange"></i>
                    Stock Movement (7 days)
                </h4>
            </div>
            <div class="widget-body">
                <div class="widget-main">
                    <div id="chart-movement" style="width:100%; height:260px;"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xs-12 col-md-4">
        <div class="widget-box">
            <div class="widget-header">
                <h4 class="widget-title">
                    <i class="ace-icon fa fa-exclamation-circle"></i>
                    Low Stock Alerts
                </h4>
            </div>
            <div class="widget-body">
                <div class="widget-main padding-8">
                    <ul class="list-unstyled dash-low-stock">
                        <?php foreach (($low_stock ?? []) as $item): ?>
                        <li>
                            <div class="clearfix">
                                <span class="pull-left"><?= esc($item['name']) ?></span>
                                <span class="pull-right">
                                    <strong class="red"><?= (int) $item['qty'] ?></strong>
                                    <small class="grey">/ <?= (int) $item['reorder'] ?></small>
                                </span>
                            </div>
                            <div class="progress progress-mini" style="margin:4px 0 10px;">
                                <div class="progress-bar progress-bar-danger" style="width:<?= max(5, min(100, (int) round($item['qty'] / max(1, $item['reorder']) * 100))) ?>%;"></div>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Categories -->
<div class="row">
    <div class="col-xs-12 col-md-6">
        <div class="widget-box">
            <div class="widget-header">
                <h4 class="widget-title">
                    <i class="ace-icon fa fa-pie-chart"></i>
                    Stock by Category
                </h4>
            </div>
            <div class="widget-body">
                <div class="widget-main">
                    <?php foreach (($categories ?? []) as $cat): ?>
                    <div style="margin-bottom:10px;">
                        <div class="clearfix">
                            <span class="pull-left"><?= esc($cat['name']) ?></span>
                            <span class="pull-right"><?= number_format($cat['qty']) ?></span>
                        </div>
                        <div class="progress progress-mini">
                            <div class="progress-bar progress-bar-success" style="width:<?= (int) $cat['percent'] ?>%;"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xs-12 col-md-6">
        <div class="widget-box">
            <div class="widget-header">
                <h4 class="widget-title">
                    <i class="ace-icon fa fa-clock-o"></i>
                    Recent Movements
                </h4>
            </div>
            <div class="widget-body">
                <div class="widget-main no-padding">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Product</th>
                                    <th>Type</th>
                                    <th class="text-right">Qty</th>
                                    <th class="hidden-xs">User</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (($recent ?? []) as $m): ?>
                                <tr>
                                    <td class="hidden-xs"><?= esc($m['date']) ?></td>
                                    <td><?= esc($m['product']) ?></td>
                                    <td>
                                        <span class="label label-<?= $m['type'] === 'IN' ? 'success' : 'warning' ?>">
                                            <?= esc($m['type']) ?>
                                        </span>
                                    </td>
                                    <td class="text-right"><?= (int) $m['qty'] ?></td>
                                    <td class="hidden-xs"><?= esc($m['user']) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<style>
    .dash-kpi .infobox {
        transition: transform .15s ease, box-shadow .15s ease;
        border-radius: 4px;
    }
    .dash-kpi .infobox:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
    }
    .dash-low-stock li {
        padding: 2px 0;
    }
    @media (max-width: 767px) {
        .dash-kpi .infobox-data-number {
            font-size: 20px;
        }
        .widget-main {
            padding: 8px;
        }
    }
</style>
<script src="<?= asset_url('js/jquery.flot.min.js') ?>"></script>
<script src="<?= js_app_url('analytics') ?>"></script>
<?= $this->endSection() ?>
