<?php
$file = "tickets.json";
$upload_dir = "uploads/";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Load existing tickets
    $tickets = [];
    if (file_exists($file)) {
        $json = file_get_contents($file);
        $tickets = json_decode($json, true) ?? [];
    }

    // 1. Handle ticket deletion (and delete its attached image if it exists)
    if (isset($_POST["delete_id"])) {
        $delete_id = $_POST["delete_id"];
        $remaining = [];

        foreach ($tickets as $ticket) {
            if ($ticket["id"] === $delete_id) {
                if (!empty($ticket["image"])) {
                    $img_path = $upload_dir . basename($ticket["image"]);
                    if (file_exists($img_path)) {
                        unlink($img_path);
                    }
                }
            } else {
                $remaining[] = $ticket;
            }
        }

        file_put_contents($file, json_encode($remaining, JSON_PRETTY_PRINT));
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

    // 3. Handle optional image upload
    $image_path = "";
    if (isset($_FILES["item_image"]) && $_FILES["item_image"]["error"] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES["item_image"]["error"] !== UPLOAD_ERR_OK) {
            die("Image upload failed. Please try a smaller image.");
        }

        $allowed_ext = ["jpg", "jpeg", "png", "gif", "webp"];
        $ext = strtolower(pathinfo($_FILES["item_image"]["name"], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed_ext) || getimagesize($_FILES["item_image"]["tmp_name"]) === false) {
            die("Invalid file type. Please upload an image (JPG, PNG, GIF, or WEBP).");
        }

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $new_filename = uniqid("img_") . "." . $ext;
        $destination = $upload_dir . $new_filename;

        if (move_uploaded_file($_FILES["item_image"]["tmp_name"], $destination)) {
            $image_path = $destination;
        }
    }

    $new_ticket = [
        "id"          => uniqid(),
        "user_name"   => $user_name,
        "whatsapp"    => $whatsapp,
        "lost_item"   => $lost_item,
        "description" => $description,
        "image"       => $image_path,
        "created_at"  => date("Y-m-d H:i")
    ];

    $tickets[] = $new_ticket;
    file_put_contents($file, json_encode($tickets, JSON_PRETTY_PRINT));

    header("Location: index.html#tickets");
    exit;
}
?>
