
<aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
        <!-- Sidebar user panel -->
        <div class="user-panel">
            <div class="pull-left image">
                <img src="<?php echo base_url()?>/dist/img/user2-160x160.jpg" class="img-circle" alt="User Image">
            </div>
            <div class="pull-left info">
                <p><?php echo newSession()->sup_name;?></p>
                <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
            </div>
        </div>

        <!-- sidebar menu: : style can be found in sidebar.less -->
        <ul class="sidebar-menu" data-widget="tree">
            <li class="header">MAIN NAVIGATION</li>
<!--            <li class="active">-->
<!--                <a href="--><?php //echo base_url('Super_admin/Dashboard')?><!--">-->
<!--                    <i class="fa fa-dashboard"></i> <span>Dashboard</span>-->
<!--                </a>-->
<!--            </li>-->


            <li >
                <a href="<?php echo base_url('Super_admin/Shops')?>">
                    <i class="fa  fa-list-alt"></i> <span>Shops</span>
                </a>
            </li>

            <li>
                <a href="<?php echo base_url('Super_admin/License')?>">
                    <i class="fa  fa-list-alt"></i> <span>License</span>
                </a>
            </li>

            <li>
                <a href="<?php echo base_url('Super_admin/Settings')?>">
                    <i class="fa fa fa-gears"></i> <span>Settings</span>
                </a>
            </li>

            <li>
                <a href="<?php echo base_url('Super_admin/General_settings')?>">
                    <i class="fa fa fa-gears"></i> <span>General Settings</span>
                </a>
            </li>


        </ul>
    </section>
    <!-- /.sidebar -->
</aside>