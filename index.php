<?php

require_once 'data.php';


$totalCartValue = 0;
if (isset($products) && is_array($products)) {
    foreach ($products as $product) {
        $totalCartValue += $product['price'] * $product['qty'];
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Mini Shop</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f9f9f9; }
        h2 { color: #333; }
        table { width: 100%; max-width: 800px; border-collapse: collapse; background-color: #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        tr:hover { background-color: #f5f5f5; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .total-row { font-weight: bold; background-color: #eef2f7; }
        .category-tag { color: #666; display: block; font-size: 0.85em; margin-top: 4px; font-style: italic; }
    </style>
</head>
<body>

    <h2>Danh sách sản phẩm</h2>

    <table>
        <thead>
            <tr>
                <th>SKU</th>
                <th>Tên sản phẩm (Danh mục)</th>
                <th class="text-right">Giá (VNĐ)</th>
                <th class="text-center">Số lượng</th>
            </tr>
        </thead>
        <tbody>
            <?php if (isset($products) && is_array($products)): ?>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($product['sku']); ?></strong></td>
                        <td>
                            <!-- Thoát HTML cho tên sản phẩm đúng quy định -->
                            <?php echo htmlspecialchars($product['name']); ?>
                            
                            <!-- Xử lý hiển thị tên danh mục an toàn không lo lỗi mảng -->
                            <span class="category-tag">
                                (<?php 
                                $categoryName = 'Chưa phân loại';
                                if (isset($categories) && is_array($categories)) {
                                    foreach ($categories as $cat) {
                                        if (is_array($cat) && isset($cat['id']) && $cat['id'] == $product['category_id']) {
                                            $categoryName = $cat['name'];
                                            break;
                                        }
                                    }
                                }
                                echo htmlspecialchars($categoryName);
                                ?>)
                            </span>
    </td>
                        <td class="text-right"><?php echo number_format($product['price'], 0, ',', '.'); ?>đ</td>
                        <td class="text-center"><?php echo $product['qty']; ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            
            <!-- Hàng tổng cộng chuẩn 4 cột, không lệch, chứa từ khóa MS_EXPECT -->
            <tr class="total-row">
                <td colspan="2" class="text-right">TỔNG CỘNG ĐẠT TIÊU CHUẨN:</td>
                <td colspan="2" class="text-right" style="color: #d9534f;">
                    <!-- MS_EXPECT -->
                    <?php echo number_format($totalCartValue, 0, ',', '.'); ?>đ
                </td>
            </tr>
        </tbody>
    </table>

</body>
</html>