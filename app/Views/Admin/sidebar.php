
<aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
        <!-- Sidebar user panel -->
        <div class="user-panel" style="min-height: 65px;">
            <div class="pull-left image">
<!--                <img src="--><?php //echo base_url()?><!--/dist/img/user2-160x160.jpg" class="img-circle" alt="User Image">-->
                <?php $imglogo =  no_image_view('/uploads/schools/'.logo_image(),'/uploads/schools/no_image_logo.jpg',logo_image()); ?>
                <img src="<?php echo $imglogo; ?>" class="" alt="User Image">
            </div>
            <div class="pull-left info">
                <p><?php echo newSession()->name;?></p>
                <a href="#" ><i class="fa fa-circle text-success"></i> Online</a>
            </div>
        </div>

        <!-- sidebar menu: : style can be found in sidebar.less -->
        <ul class="sidebar-menu" data-widget="tree">
            <li class="header">MAIN NAVIGATION</li>
            <?php $role_id = newSession()->role;?>


            <li class="treeview Active">

                <?php
                    echo add_main_ajax_based_menu_with_permission('Dashboard', '/Admin/Dashboard', $role_id, 'fa fa-dashboard', '/Admin/DashboardAjax');
                ?>
            </li>

            <li class="treeview">
                <a href="#" >
                    <i class="fa fa-list-alt"></i>
                    <span>Sales</span>
                    <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
                </a>
                <ul class="treeview-menu">
                    <?php echo add_main_ajax_based_menu_with_permission('Sales List', '/Admin/Sales', $role_id, 'fa fa-circle-o', '/Admin/Sales_ajax'); ?>
                    <?php echo add_main_ajax_based_menu_with_permission('Return  Sales', '/Admin/Return_sale', $role_id, 'fa fa-circle-o', '/Admin/Return_sale_ajax'); ?>
                    <?php echo add_main_ajax_based_menu_with_permission('Invoice', '/Admin/Invoice', $role_id, 'fa fa-circle-o', '/Admin/Invoice_ajax'); ?>
                </ul>
            </li>

            <li class="treeview">
                <a href="#" >
                    <i class="fa fa-list-alt"></i>
                    <span>Purchase </span>
                    <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
                </a>
                <ul class="treeview-menu">
                    <?php echo add_main_ajax_based_menu_with_permission('Purchase', '/Admin/Purchase', $role_id, 'fa fa-circle-o', '/Admin/Purchase_ajax'); ?>
                </ul>
            </li>

            <li class="treeview">
                <a href="#" >
                    <i class="fa fa-list-alt"></i>
                    <span>Transaction</span>
                    <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
                </a>
                <ul class="treeview-menu">
                    <?php echo add_main_ajax_based_menu_with_permission('Process Transaction', '/Admin/Transaction/create', $role_id, 'fa fa-circle-o', '/Admin/Transaction_ajax/create'); ?>
                    <?php echo add_main_ajax_based_menu_with_permission('Transaction List', '/Admin/Transaction', $role_id, 'fa fa-circle-o', '/Admin/Transaction_ajax'); ?>
                </ul>
            </li>

            <li class="treeview">
                <a href="#" >
                    <i class="fa fa-list-alt"></i>
                    <span>Stock</span>
                    <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
                </a>
                <ul class="treeview-menu">
                    <?php echo add_main_ajax_based_menu_with_permission('Stores', '/Admin/Stores', $role_id, 'fa fa-circle-o', '/Admin/Stores_ajax'); ?>
                    <?php echo add_main_ajax_based_menu_with_permission('Products', '/Admin/Products', $role_id, 'fa fa-circle-o', '/Admin/Products_ajax'); ?>
                    <?php echo add_main_ajax_based_menu_with_permission('Product Category', '/Admin/Product_category', $role_id, 'fa fa-circle-o', '/Admin/Product_category_ajax'); ?>
                    <?php echo add_main_ajax_based_menu_with_permission('Brand', '/Admin/Brand', $role_id, 'fa fa-circle-o', '/Admin/Brand_ajax'); ?>
                </ul>
            </li>

            <li class="treeview">
                <a href="#" >
                    <i class="fa fa-list-alt"></i>
                    <span>Ledger</span>
                    <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
                </a>
                <ul class="treeview-menu">
                    <?php echo add_main_ajax_based_menu_with_permission('Cash Ledger', '/Admin/Ledger_nagodan', $role_id, 'fa fa-circle-o', '/Admin/Ledger_nagodan_ajax'); ?>
                    <?php echo add_main_ajax_based_menu_with_permission('Bank Ledger', '/Admin/Ledger_bank', $role_id, 'fa fa-circle-o', '/Admin/Ledger_bank_ajax'); ?>
                    <?php echo add_main_ajax_based_menu_with_permission('Account Head Ledger', '/Admin/Ledger_loan', $role_id, 'fa fa-circle-o', '/Admin/Ledger_loan_ajax'); ?>
                    <?php echo add_main_ajax_based_menu_with_permission('Customer Ledger', '/Admin/Ledger', $role_id, 'fa fa-circle-o', '/Admin/Ledger_ajax'); ?>
                    <?php echo add_main_ajax_based_menu_with_permission('Supplier Ledger', '/Admin/Ledger_suppliers', $role_id, 'fa fa-circle-o', '/Admin/Ledger_suppliers_ajax'); ?>
                    <?php echo add_main_ajax_based_menu_with_permission('Purchase Ledger', '/Admin/Ledger_purchase', $role_id, 'fa fa-circle-o', '/Admin/Ledger_purchase_ajax'); ?>
                    <?php echo add_main_ajax_based_menu_with_permission('Sale Ledger', '/Admin/Ledger_sales', $role_id, 'fa fa-circle-o', '/Admin/Ledger_sales_ajax'); ?>
                    <?php echo add_main_ajax_based_menu_with_permission('Ledger Stock', '/Admin/Ledger_stock', $role_id, 'fa fa-circle-o', '/Admin/Ledger_stock_ajax'); ?>
                    <?php echo add_main_ajax_based_menu_with_permission('Ledger Expense', '/Admin/Ledger_expense', $role_id, 'fa fa-circle-o', '/Admin/Ledger_expense_ajax'); ?>
                    <?php echo add_main_ajax_based_menu_with_permission('Ledger Profit', '/Admin/Ledger_profit', $role_id, 'fa fa-circle-o', '/Admin/Ledger_profit_ajax'); ?>
                    <?php echo add_main_ajax_based_menu_with_permission('Ledger Capital', '/Admin/Ledger_capital', $role_id, 'fa fa-circle-o', '/Admin/Ledger_capital_ajax'); ?>
                    <?php echo add_main_ajax_based_menu_with_permission('Ledger Vat', '/Admin/Ledger_vat', $role_id, 'fa fa-circle-o', '/Admin/Ledger_vat_ajax'); ?>
                    <?php echo add_main_ajax_based_menu_with_permission('Ledger other sales', '/Admin/Ledger_other_sales', $role_id, 'fa fa-circle-o', '/Admin/Ledger_other_sales_ajax'); ?>

                    <?php echo add_main_ajax_based_menu_with_permission('Discount Ledger', '/Admin/Ledger_discount', $role_id, 'fa fa-circle-o', '/Admin/Ledger_discount_ajax'); ?>
                </ul>
            </li>

            <?php echo add_main_ajax_based_menu_with_permission('Daily Book', '/Admin/Daily_book', $role_id, 'fa fa-list-alt', '/Admin/Daily_book_ajax'); ?>



            <li><?php echo add_main_ajax_based_menu_with_permission('Trial Balance', '/Admin/Trial_balance', $role_id, 'fa fa-list-alt', '/Admin/Trial_balance_ajax'); ?> </li>

            <li class="treeview">
                <a href="#" >
                    <i class="fa fa-list-alt"></i>
                    <span>Report</span>
                    <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
                </a>
                <ul class="treeview-menu">
                    <?php echo add_main_ajax_based_menu_with_permission('Balance Report', '/Admin/Balance_report', $role_id, 'fa fa-circle-o', '/Admin/Balance_report_ajax'); ?>
                    <?php echo add_main_ajax_based_menu_with_permission('Stock Report', '/Admin/Stock_report', $role_id, 'fa fa-circle-o', '/Admin/Stock_report_ajax'); ?>
                    <?php echo add_main_ajax_based_menu_with_permission('Sale Report', '/Admin/Sales_report', $role_id, 'fa fa-circle-o', '/Admin/Sales_report_ajax'); ?>
                    <?php echo add_main_ajax_based_menu_with_permission('Purchase Report', '/Admin/Purchase_report', $role_id, 'fa fa-circle-o', '/Admin/Purchase_report_ajax'); ?>
                    <?php echo add_main_ajax_based_menu_with_permission('Accounts Receivable', '/Admin/Acquisition_due', $role_id, 'fa fa-circle-o', '/Admin/Acquisition_due_ajax'); ?>
                    <?php echo add_main_ajax_based_menu_with_permission('Accounts Payable', '/Admin/Owe_amount', $role_id, 'fa fa-circle-o', '/Admin/Owe_amount_ajax'); ?>

                </ul>
            </li>

            <li class="treeview">
                <a href="#" >
                    <i class="fa fa-list-alt"></i>
                    <span>Customer </span>
                    <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
                </a>
                <ul class="treeview-menu">
                    <?php echo add_main_ajax_based_menu_with_permission('Customer type', '/Admin/Customer_type', $role_id, 'fa fa-circle-o', '/Admin/Customer_type_ajax'); ?>

                    <?php echo add_main_ajax_based_menu_with_permission('Customers', '/Admin/Customers', $role_id, 'fa fa-circle-o', '/Admin/Customers_ajax'); ?>
                </ul>
            </li>

            <?php echo add_main_ajax_based_menu_with_permission('Suppliers', '/Admin/Suppliers', $role_id, 'fa fa-list-alt', '/Admin/Suppliers_ajax'); ?>

            <?php echo add_main_ajax_based_menu_with_permission('Account Head', '/Admin/Loan_provider', $role_id, 'fa fa-list-alt', '/Admin/Loan_provider_ajax'); ?>

            <li class="treeview">
                <a href="#" >
                    <i class="fa fa-list-alt"></i>
                    <span>Bank</span>
                    <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
                </a>
                <ul class="treeview-menu">
                    <?php echo add_main_ajax_based_menu_with_permission('Bank', '/Admin/Bank', $role_id, 'fa fa-circle-o', '/Admin/Bank_ajax'); ?>
                    <?php echo add_main_ajax_based_menu_with_permission('Deposit', '/Admin/Bank_deposit', $role_id, 'fa fa-circle-o', '/Admin/Bank_deposit_ajax'); ?>
                    <?php echo add_main_ajax_based_menu_with_permission('Withdraw', '/Admin/Bank_withdraw', $role_id, 'fa fa-circle-o', '/Admin/Bank_withdraw_ajax'); ?>
                    <?php echo add_main_ajax_based_menu_with_permission('Chaque', '/Admin/Chaque', $role_id, 'fa fa-circle-o', '/Admin/Chaque_ajax'); ?>
                </ul>
            </li>

            <li class="treeview">
                <a href="#" >
                    <i class="fa fa-list-alt"></i>
                    <span>Employee</span>
                    <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
                </a>
                <ul class="treeview-menu">
                    <?php echo add_main_ajax_based_menu_with_permission('Employee', '/Admin/Employee', $role_id, 'fa fa-circle-o', '/Admin/Employee_ajax'); ?>
                    <?php echo add_main_ajax_based_menu_with_permission('Salary', '/Admin/Ledger_employee', $role_id, 'fa fa-circle-o', '/Admin/Ledger_employee_ajax'); ?>
                </ul>
            </li>

            <li class="treeview">
                <a href="#" >
                    <i class="fa fa-list-alt"></i>
                    <span>Users </span>
                    <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
                </a>
                <ul class="treeview-menu">
                    <?php echo add_main_ajax_based_menu_with_permission('Users', '/Admin/User', $role_id, 'fa fa-circle-o', '/Admin/User_ajax'); ?>

                    <?php echo add_main_ajax_based_menu_with_permission('Users Role', '/Admin/Role', $role_id, 'fa fa-circle-o', '/Admin/Role_ajax'); ?>
                </ul>
            </li>


            <?php echo add_main_ajax_based_menu_with_permission('Settings', '/Admin/Settings', $role_id, 'fa fa-gears', '/Admin/Settings_ajax'); ?>


            <?php echo add_main_ajax_based_menu_with_permission('Previous Data Show', '/Admin/Previous_data_show', $role_id, 'fa fa-list-alt', '/Admin/Previous_data_show_ajax'); ?>



        </ul>
    </section>
    <!-- /.sidebar -->
</aside>

