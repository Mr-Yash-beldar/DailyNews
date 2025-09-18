<?php
require_once 'db.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    http_response_code(400);
    echo 'Invalid id';
    exit;
}

$stmt = $mysqli->prepare('SELECT * FROM daily_news WHERE News_Id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
$stmt->close();
if (!$row) {
    http_response_code(404);
    echo 'News not found';
    exit;
}

function h($s)
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}
$img = $row['News_Banner_Image'] ? 'uploads/' . $row['News_Banner_Image'] : '';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo h($row['News_Title']); ?> - Daily News</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            background: #f7f7f7;
        }

        .hero {
            margin-top: 20px;
        }

        .hero-img {
            width: 100%;
            height: 320px;
            background-size: cover;
            background-position: center;
            background-color: #ddd;
        }

        .meta {
            color: #777;
            margin-top: 8px;
        }

        .content {
            white-space: pre-wrap;
        }
    </style>
</head>

<body>
    <div class="container">
        <nav aria-label="breadcrumb" class="mt-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">News</li>
            </ol>
        </nav>

        <div class="page-header">
            <h2><?php echo h($row['News_Title']); ?></h2>
            <div>
                <span class="badge text-bg-primary"><?php echo h($row['Category']); ?></span>
                <span class="text-muted"> | Date: <?php echo h($row['News_Date']); ?></span>
                <?php if ($row['Region']) {
                    echo ' | <span class="text-muted">Region: ' . h($row['Region']) . '</span>';
                } ?>
                <?php if ($row['Status']) {
                    echo ' | <span class="text-muted">Status: ' . h($row['Status']) . '</span>';
                } ?>
            </div>
            <div class="meta">
                <?php if ($row['CreatedOn']) {
                    echo 'Created: ' . h($row['CreatedOn']);
                } ?>
                <?php if ($row['UpdatedOn']) {
                    echo ' · Updated: ' . h($row['UpdatedOn']);
                } ?>
            </div>
        </div>

        <?php if ($img) { ?>
            <div class="hero">
                <div class="hero-img" style="background-image:url('<?php echo h($img); ?>')"></div>
            </div>
        <?php } ?>

        <div class="card mt-3">
            <div class="card-header">Description</div>
            <div class="card-body content"><?php echo nl2br(h($row['News_Description'])); ?></div>
        </div>

        <p class="mt-3">
            <strong>Language:</strong> <?php echo h($row['Language']); ?>
            <?php if ($row['City']) {
                echo ' | <strong>City:</strong> ' . h($row['City']);
            } ?>
            <?php if ($row['Country']) {
                echo ' | <strong>Country:</strong> ' . h($row['Country']);
            } ?>
        </p>

        <a href="index.php" class="btn btn-secondary">Back</a>
    </div>
</body>

</html>