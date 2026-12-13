<div id="sidebar" class="sidebar responsive ace-save-state">
    <script type="text/javascript">try{ace.settings.loadState('sidebar')}catch(e){}</script>

    <div class="sidebar-shortcuts" id="sidebar-shortcuts">
        <div class="sidebar-shortcuts-large" id="sidebar-shortcuts-large">
            <a href="<?= base_url('dashboard') ?>" class="btn btn-info">
                <i class="ace-icon fa fa-tachometer"></i>
            </a>
            <a href="<?= base_url('users') ?>" class="btn btn-warning">
                <i class="ace-icon fa fa-users"></i>
            </a>
            <a href="<?= base_url('app_settings') ?>" class="btn btn-danger">
                <i class="ace-icon fa fa-cogs"></i>
            </a>
            <a href="<?= base_url('roles') ?>" class="btn btn-success">
                <i class="ace-icon fa fa-shield"></i>
            </a>
        </div>
        <div class="sidebar-shortcuts-mini" id="sidebar-shortcuts-mini">
            <span class="btn btn-info"></span>
            <span class="btn btn-warning"></span>
            <span class="btn btn-danger"></span>
            <span class="btn btn-success"></span>
        </div>
    </div>

    <ul class="nav nav-list">
        <li class="main-menu">
            <!-- <a id="main" class="menu-link" href="<?= base_url('dashboard') ?>">
                <i class="menu-icon fa fa-tachometer"></i>
                <span class="menu-text"> Dashboard </span>
            </a>
            <b class="arrow"></b> -->
        </li>

        <?php
        $parent_list = $sidebar['parents'] ?? [];
        $module_list = $sidebar['modules'] ?? [];

        if ($parent_list) {
            foreach ($parent_list as $rowp) {
                $parent_id   = $rowp->id;
                $parent_name = ucwords($rowp->name);
                $parent_icon = $rowp->icon;
                $active_open = strtolower($parent_menu ?? '') === strtolower($rowp->name) ? 'active open' : '';
        ?>
                <li class="main-menu <?= $active_open ?>">
                    <a href="#" class="dropdown-toggle">
                        <i class="menu-icon fa <?= esc($parent_icon) ?>"></i>
                        <span class="menu-text"><?= esc($parent_name) ?></span>
                        <b class="arrow fa fa-angle-down"></b>
                    </a>
                    <b class="arrow"></b>
                    <ul class="submenu">
                        <?php foreach ($module_list as $rowm) {
                            if ((int) $rowm->parent_id !== (int) $parent_id) continue;
                            $active = strtolower($module ?? '') === strtolower($rowm->name) ? 'active' : '';
                            $module_link = base_url(strtolower($rowm->name));
                        ?>
                            <li class="sub-menu <?= $active ?>">
                                <a id="<?= esc($rowm->name) ?>" class="menu-link" href="<?= $module_link ?>">
                                    <i class="menu-icon fa fa-caret-right"></i>
                                    <?= esc(ucwords($rowm->description)) ?>
                                </a>
                                <b class="arrow"></b>
                            </li>
                        <?php } ?>
                    </ul>
                </li>
        <?php
            }
        }
        ?>
    </ul>

    <div class="sidebar-toggle sidebar-collapse" id="sidebar-collapse">
        <i id="sidebar-toggle-icon" class="ace-icon fa fa-angle-double-left ace-save-state"
           data-icon1="ace-icon fa fa-angle-double-left" data-icon2="ace-icon fa fa-angle-double-right"></i>
    </div>
</div>
