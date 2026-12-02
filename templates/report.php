<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Складские остатки</title>
    <style>
        body {
            margin: 10px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            border: 1px solid lightgray;
            padding: 10px;
        }

        th {
            background: #eaeaea;
        }

        .error {
            color: red;
        }
    </style>
</head>
<body>

<h1>Складские остатки товаров</h1>

<table>
    <thead>
        <tr>
            <th>Артикул</th>
            <th>Название</th>
            <?php foreach (ProductReport::WAREHOUSES as $warehouse): ?>
                <th><?= htmlspecialchars($warehouse) ?></th>
            <?php endforeach; ?>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($report as $product): ?>
            <tr>
                <td><?= htmlspecialchars($product['sku']) ?></td>
                <?php if (isset($product['error'])): ?>
                    <td colspan="<?= count(ProductReport::WAREHOUSES) + 1 ?>" class="error">
                        <?= htmlspecialchars($product['error']) ?>
                    </td>
                <?php else: ?>
                    <td><?= htmlspecialchars($product['name']) ?></td>
                    <?php foreach (ProductReport::WAREHOUSES as $warehouse): ?>
                        <td><?= (int) $product['stocks'][$warehouse] ?></td>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
