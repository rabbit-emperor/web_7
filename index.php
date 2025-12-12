<?php
require 'db.php';
$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $name = cleanInput($_POST['name']);
    $category = cleanInput($_POST['category']);
    $price = cleanInput($_POST['price']);
    $email = cleanInput($_POST['email']);
    $desc = cleanInput($_POST['description']);

    if (empty($name) || empty($price) || empty($email)) {
        $error = "Будь ласка, заповніть всі обов'язкові поля.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Невірний формат E-mail.";
    } else {
        $sql = "INSERT INTO products (name, category, price, contact_email, description) VALUES (:name, :cat, :price, :email, :desc)";
        $stmt = $pdo->prepare($sql);
        
        try {
            $stmt->execute([
                ':name' => $name,
                ':cat' => $category,
                ':price' => $price,
                ':email' => $email,
                ':desc' => $desc
            ]);
            $message = "Дані успішно додано!";
        } catch (PDOException $e) {
            $error = "Помилка запису: " . $e->getMessage();
        }
    }
}

include 'header.php'; 
?>

<div class="max-w-lg mx-auto bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-4 text-center">Додати товар</h2>

    <?php if($error): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4"><?= $error ?></div>
    <?php endif; ?>
    <?php if($message): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Назва товару *</label>
            <input type="text" name="name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Категорія</label>
            <select name="category" class="block appearance-none w-full bg-white border border-gray-400 hover:border-gray-500 px-4 py-2 pr-8 rounded shadow leading-tight focus:outline-none focus:shadow-outline">
                <option value="electronics">Електроніка</option>
                <option value="clothing">Одяг</option>
                <option value="home">Дім</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Ціна *</label>
            <input type="number" step="0.01" name="price" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Email для зв'язку *</label>
            <input type="email" name="email" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2">Опис</label>
            <textarea name="description" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"></textarea>
        </div>

        <div class="flex items-center justify-between">
            <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition duration-300" type="submit">
                Зберегти
            </button>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>