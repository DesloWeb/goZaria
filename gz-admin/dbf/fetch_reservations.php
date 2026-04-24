<?php
require_once '../admin-contrl/db.php';

$stmt = $pdo->query("SELECT * FROM reservations ORDER BY created_at DESC");
$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($reservations as $r) {
    echo "<tr>
        <td>{$r['id']}</td>
        <td>{$r['full_name']}</td>
        <td>{$r['phone']}</td>
        <td>{$r['plates']}</td>
        <td>₦{$r['total_price']}</td>
        <td>{$r['status']}</td>
        <td>
            <button class='acceptBtn' data-id='{$r['id']}'
                style='background:green;color:#fff;padding:5px 10px;border:none;border-radius:6px;margin-right:5px'>
                Accept
            </button>
            <button class='rejectBtn' data-id='{$r['id']}'
                style='background:red;color:#fff;padding:5px 10px;border:none;border-radius:6px'>
                Reject
            </button>
        </td>
    </tr>";
}
