<?php
require 'db.php';

$orderBy = "created_at"; 
if (isset($_GET['sort'])) {
    if ($_GET['sort'] == 'price') $orderBy = "price";
    if ($_GET['sort'] == 'name') $orderBy = "name";
}

$sql = "SELECT * FROM products ORDER BY $orderBy DESC";
$stmt = $pdo->query($sql);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'header.php';
?>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold">Список товарів</h1>
    
    <div>
        <span class="mr-2 font-semibold">Сортувати за:</span>
        <a href="?sort=name" class="bg-gray-200 hover:bg-gray-300 px-3 py-1 rounded text-sm mr-2">Назвою</a>
        <a href="?sort=price" class="bg-gray-200 hover:bg-gray-300 px-3 py-1 rounded text-sm mr-2">Ціною</a>
        <a href="?sort=date" class="bg-gray-200 hover:bg-gray-300 px-3 py-1 rounded text-sm">Датою</a>
    </div>
</div>

<div class="overflow-x-auto bg-white rounded-lg shadow">
    <table class="min-w-full leading-normal">
        <thead>
            <tr>
                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Назва</th>
                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Категорія</th>
                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Ціна</th>
                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Email</th>
                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Дата створення</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $row): ?>
            <tr>
                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                    <p class="text-gray-900 whitespace-no-wrap font-bold"><?= htmlspecialchars($row['name']) ?></p>
                </td>
                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                    <span class="relative inline-block px-3 py-1 font-semibold text-green-900 leading-tight">
                        <span aria-hidden class="absolute inset-0 bg-green-200 opacity-50 rounded-full"></span>
                        <span class="relative"><?= htmlspecialchars($row['category']) ?></span>
                    </span>
                </td>
                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                    <p class="text-gray-900 whitespace-no-wrap"><?= htmlspecialchars($row['price']) ?> грн</p>
                </td>
                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                    <p class="text-gray-900 whitespace-no-wrap"><?= htmlspecialchars($row['contact_email']) ?></p>
                </td>
                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                    <p class="text-gray-500 whitespace-no-wrap"><?= $row['created_at'] ?></p>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>