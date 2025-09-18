<?php
require_once "db.php";

$action = isset($_POST['action']) ? $_POST['action'] : (isset($_GET['action']) ? $_GET['action'] : '');

switch ($action) {
    case "list":
        fetchNews($mysqli);
        break;
    case "get":
        getNews($mysqli);
        break;
    case "add":
        addNews($mysqli);
        break;
    case "edit":
        editNews($mysqli);
        break;
    case "delete":
        deleteNews($mysqli);
        break;
    default:
        echo json_encode(["status" => "error", "message" => "Invalid action"]);
        break;
}


function fetchNews(mysqli $mysqli)
{
    $search = $_POST['search'] ?? '';
    $category = $_POST['category'] ?? '';
    $status = $_POST['status'] ?? '';
    $page = isset($_POST['page']) ? (int) $_POST['page'] : 1;
    $limit = 3;
    $offset = ($page - 1) * $limit;

    $where = [];
    $types = '';
    $values = [];

    if ($search !== '') {
        $where[] = 'News_Title LIKE ?';
        $types .= 's';
        $values[] = "%{$search}%";
    }
    if ($category !== '') {
        $where[] = 'Category = ?';
        $types .= 's';
        $values[] = $category;
    }
    if ($status !== '') {
        $where[] = 'Status = ?';
        $types .= 's';
        $values[] = $status;
    }

    $whereSql = count($where) ? (' WHERE ' . implode(' AND ', $where)) : '';

    // Count total
    $sqlCount = "SELECT COUNT(*) as cnt FROM daily_news" . $whereSql;
    $stmt = $mysqli->prepare($sqlCount);
    if ($stmt === false) {
        echo json_encode(["status" => "error", "message" => $mysqli->error]);
        return;
    }
    if ($types !== '') {
        $stmt->bind_param($types, ...$values);
    }
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();
    $totalRecords = (int) ($row['cnt'] ?? 0);
    $stmt->close();

    // Fetch page rows
    $sql = "SELECT * FROM daily_news" . $whereSql . " ORDER BY News_Date DESC LIMIT ? OFFSET ?";
    $stmt = $mysqli->prepare($sql);
    if ($stmt === false) {
        echo json_encode(["status" => "error", "message" => $mysqli->error]);
        return;
    }
    $types2 = $types . 'ii';
    $values2 = array_merge($values, [$limit, $offset]);
    $stmt->bind_param($types2, ...$values2);
    $stmt->execute();
    $res = $stmt->get_result();
    $rows = $res->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    echo json_encode([
        "status" => "success",
        "data" => $rows,
        "totalRecords" => $totalRecords,
        "limit" => $limit
    ]);
}

function getNews(mysqli $mysqli)
{
    $id = (int) ($_POST['id'] ?? 0);
    $stmt = $mysqli->prepare("SELECT * FROM daily_news WHERE News_Id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();
    $stmt->close();

    if ($row) {
        echo json_encode(["status" => "success", "data" => $row]);
    } else {
        echo json_encode(["status" => "error", "message" => "Record not found"]);
    }
}

function addNews(mysqli $mysqli)
{
    $title = $_POST['News_Title'] ?? '';
    $desc = $_POST['News_Description'] ?? '';
    $category = $_POST['Category'] ?? '';
    $date = $_POST['News_Date'] ?? '';
    $region = $_POST['Region'] ?? '';
    $status = $_POST['Status'] ?? 'Active';
    $lang = $_POST['Language'] ?? '';
    $city = $_POST['City'] ?? '';
    $country = $_POST['Country'] ?? '';

    if ($title === '' || $desc === '' || $category === '' || $date === '') {
        echo json_encode(["status" => "error", "message" => "Required fields are missing"]);
        return;
    }

    $imageName = handleImageUpload();

    $stmt = $mysqli->prepare("INSERT INTO daily_news 
        (News_Title, News_Description, News_Banner_Image, Category, News_Date, Region, Status, Language, City, Country, CreatedBy, IsActive) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Admin', 1)");
    $stmt->bind_param('ssssssssss', $title, $desc, $imageName, $category, $date, $region, $status, $lang, $city, $country);
    $stmt->execute();
    $stmt->close();

    echo json_encode(["status" => "success", "message" => "News added successfully"]);
}

function editNews(mysqli $mysqli)
{
    $id = (int) ($_POST['News_Id'] ?? 0);
    $title = $_POST['News_Title'] ?? '';
    $desc = $_POST['News_Description'] ?? '';
    $category = $_POST['Category'] ?? '';
    $date = $_POST['News_Date'] ?? '';
    $region = $_POST['Region'] ?? '';
    $status = $_POST['Status'] ?? 'Active';
    $lang = $_POST['Language'] ?? '';
    $city = $_POST['City'] ?? '';
    $country = $_POST['Country'] ?? '';

    if ($id === 0 || $title === '' || $desc === '' || $category === '' || $date === '') {
        echo json_encode(["status" => "error", "message" => "Required fields are missing"]);
        return;
    }

    $imageName = handleImageUpload();

    if ($imageName) {
        $stmt = $mysqli->prepare("UPDATE daily_news SET 
            News_Title=?, News_Description=?, News_Banner_Image=?, Category=?, News_Date=?, Region=?, Status=?, Language=?, City=?, Country=?, UpdatedBy='Admin' 
            WHERE News_Id=?");
        $stmt->bind_param('ssssssssssi', $title, $desc, $imageName, $category, $date, $region, $status, $lang, $city, $country, $id);
    } else {
        $stmt = $mysqli->prepare("UPDATE daily_news SET 
            News_Title=?, News_Description=?, Category=?, News_Date=?, Region=?, Status=?, Language=?, City=?, Country=?, UpdatedBy='Admin' 
            WHERE News_Id=?");
        $stmt->bind_param('sssssssssi', $title, $desc, $category, $date, $region, $status, $lang, $city, $country, $id);
    }
    $stmt->execute();
    $stmt->close();

    echo json_encode(["status" => "success", "message" => "News updated successfully"]);
}

function deleteNews(mysqli $mysqli)
{
    $id = (int) ($_POST['id'] ?? 0);
    if ($id === 0) {
        echo json_encode(["status" => "error", "message" => "Invalid ID"]);
        return;
    }
    $stmt = $mysqli->prepare("DELETE FROM daily_news WHERE News_Id=?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
    echo json_encode(["status" => "success", "message" => "News deleted successfully"]);
}

function handleImageUpload()
{
    if (isset($_FILES['News_Banner_Image']) && $_FILES['News_Banner_Image']['error'] == 0) {
        $fileTmp = $_FILES['News_Banner_Image']['tmp_name'];
        $fileName = time() . "_" . basename($_FILES['News_Banner_Image']['name']);
        $fileSize = $_FILES['News_Banner_Image']['size'];
        $fileType = mime_content_type($fileTmp);

        $allowedTypes = ['image/jpeg', 'image/png'];
        if (!in_array($fileType, $allowedTypes)) {
            echo json_encode(["status" => "error", "message" => "Invalid file type"]);
            exit;
        }
        if ($fileSize > 5 * 1024 * 1024) {
            echo json_encode(["status" => "error", "message" => "File size exceeds 5MB"]);
            exit;
        }

        $uploadDir = "uploads/";
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        move_uploaded_file($fileTmp, $uploadDir . $fileName);

        return $fileName;
    }
    return null;
}
?>