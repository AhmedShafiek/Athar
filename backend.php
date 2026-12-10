<?php
$file = "tickets.json";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Load existing tickets
    $tickets = [];
    if (file_exists($file)) {
        $json = file_get_contents($file);
        $tickets = json_decode($json, true) ?? [];
    }

    // 1. Handle ticket deletion
    if (isset($_POST["delete_id"])) {
        $delete_id = $_POST["delete_id"];
        $tickets = array_values(array_filter($tickets, function ($ticket) use ($delete_id) {
            return $ticket["id"] !== $delete_id;
        }));

        file_put_contents($file, json_encode($tickets, JSON_PRETTY_PRINT));
        exit;
    }

    // 2. Handle new ticket creation
    $user_name   = trim($_POST["user_name"] ?? "");
    $whatsapp    = trim($_POST["whatsapp"] ?? "");
    $lost_item   = trim($_POST["lost_item"] ?? "");
    $description = trim($_POST["description"] ?? "");

    if ($user_name === "" || $whatsapp === "" || $lost_item === "") {
        die("Please fill in all required fields.");
    }

    $new_ticket = [
        "id"          => uniqid(),
        "user_name"   => $user_name,
        "whatsapp"    => $whatsapp,
        "lost_item"   => $lost_item,
        "description" => $description,
        "created_at"  => date("Y-m-d H:i")
    ];

    $tickets[] = $new_ticket;
    file_put_contents($file, json_encode($tickets, JSON_PRETTY_PRINT));

    header("Location: index.html#tickets");
    exit;
}
?>