<?php
include 'template/head.php';
include 'template/nav.php';
include 'template/db.php';


$sql_select = "SELECT c.*, m.name as medicine_name 
               FROM contracts c 
               JOIN medicines m ON c.name_prepare = m.id 
               ORDER BY c.id DESC";


?>

<div class="container">
    <h2>Список контрактов</h2>
    
    <?php if (count($contracts) > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Препарат</th>
                        <th>Кол-во</th>
                        <th>Поставщик</th>
                        <th>Адрес</th>
                        <th>Телефон</th>
                        <th>Дата заказа</th>
                        <th>Статус</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($contracts as $contract): ?>
                        <tr>
                            <td><?= $contract['id'] ?></td>
                            <td><?= htmlspecialchars($contract['medicine_name']) ?></td>
                            <td><?= htmlspecialchars($contract['quantity']) ?></td>
                            <td><?= htmlspecialchars($contract['supplier_name']) ?></td>
                            <td><?= htmlspecialchars($contract['address']) ?></td>
                            <td><?= htmlspecialchars($contract['phone']) ?></td>
                            <td><?= $contract['date_zakaza'] ?></td>
                            <td><span class="badge badge-info"><?= $contract['status'] ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p>Контрактов пока нет.</p>
    <?php endif; ?>
</div>

<?php include 'template/footer.php'; ?>
