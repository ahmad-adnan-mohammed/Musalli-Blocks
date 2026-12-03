<?php

$pageTitle = "Customer | musalli ERP";
$currentPage = 'customers';

require_once "../../includes/layouts/layout-start.php";
require_once "customer.logic.php";

// Fetch all customers
$stmt = $pdo->query("
    SELECT *
    FROM customers
    ORDER BY customer_name ASC
");

$customers = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
      

 <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Customers</h2>
            <?=
            Button::make([
                'text'=>'Add Customers',
                'type'=>'primary',
                'icon'=>'bi-plus-lg',
                'url'=> BASE_URL.'/customers/create.php'
            ]);
            ?>
    
     
    </div>
        
        <table class="table table-bordered table-hover bg-white">

        <thead class="table-dark">
            <tr>
                <th>Code</th>
                <th>Customer</th>
                <th>Contact Person</th>
                <th>Phone</th>
                <th>Type</th>
                <th>Credit Limit</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

        <?php if(count($customers) > 0): ?>

            <?php foreach($customers as $customer): ?>

            <tr>

                <td><?= htmlspecialchars($customer['customer_code']) ?></td>

                <td><?= htmlspecialchars($customer['customer_name']) ?></td>

                <td><?= htmlspecialchars($customer['contact_person']) ?></td>

                <td><?= htmlspecialchars($customer['phone']) ?></td>

                <td><?= htmlspecialchars($customer['customer_type']) ?></td>

                <td>₦<?= number_format($customer['credit_limit'], 2) ?></td>

                <td><?= htmlspecialchars($customer['status']) ?></td>
                
                <td>
                    
                    <?=
            Button::make([
                'text'=>'view',
                'type'=>'info',
                'url'=> BASE_URL.'/customers/view.php?id='.$customer['id'],
            ]);
            ?>
                
                <?=
            Button::make([
                'text'=>'edit',
                'type'=>'warning',
                'url'=> BASE_URL.'/customers/edit.php?id='.$customer['id'],
            ]);
            ?>
                </td>

            </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>

                <td colspan="7" class="text-center text-muted">

                    No customers found.

                </td>

            </tr>

        <?php endif; ?>

        </tbody>

    </table>

<?php

require_once "../../includes/layouts/layout-end.php";

?>