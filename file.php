<?php
ini_set("display_errors", 1);
error_reporting(E_ALL);

if (!file_exists("uploads/single")) mkdir("uploads/single", 0777, true);
if (!file_exists("uploads/multiple")) mkdir("uploads/multiple", 0777, true);

if (isset($_POST['delete_image']) && isset($_POST['folder'])) {
    $fileToDelete = $_POST['delete_image'];
    $folder = $_POST['folder'];
    $path = "uploads/$folder/" . $fileToDelete;
    

    if (file_exists($path)) {
        unlink($path);
        echo "<script>alert(' Image deleted successfully');</script>";
    }
}

if (isset($_POST['edit_image']) && isset($_POST['folder'])) {
    $oldImage = $_POST['edit_image'];
    $folder = $_POST['folder'];

    if (isset($_FILES['new_image']) && $_FILES['new_image']['error'] === 0) {
        $file = $_FILES['new_image'];
        $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($fileExt, $allowed) && $file['size'] < 2 * 1024 * 1024) {
            $newFile = uniqid('IMG_', true) . '.' . $fileExt;
            $destination = "uploads/$folder/" . $newFile;
            move_uploaded_file($file['tmp_name'], $destination);

        
            if (file_exists("uploads/$folder/" . $oldImage)) {
                unlink("uploads/$folder/" . $oldImage);
            }

            echo "<script>alert(' Image replaced successfully');</script>";
        } else {
            echo "<script>alert(' Invalid file or too large (max 2MB)');</script>";
        }
    }
}


if (isset($_POST['submit'])) {


    if (!empty($_FILES['single_file']['name'])) {
        $file = $_FILES['single_file'];
        $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($fileExt, $allowed) && $file['error'] === 0 && $file['size'] < 2 * 1024 * 1024) {
            $newFile = uniqid('IMG_', true) . '.' . $fileExt;
            move_uploaded_file($file['tmp_name'], "uploads/single/" . $newFile);
            echo "<h3 style='color:green;'> Single Image Uploaded</h3>";
        }
    }

    
    if (!empty($_FILES["multi_file"]["name"][0])) {
        foreach ($_FILES["multi_file"]["name"] as $key => $value) {
            $fileExt = strtolower(pathinfo($value, PATHINFO_EXTENSION));
            $fileTmp = $_FILES["multi_file"]["tmp_name"][$key];
            $fileSize = $_FILES["multi_file"]["size"][$key];
            $fileError = $_FILES["multi_file"]["error"][$key];
            $allowed = ["jpg", "jpeg", "png", "gif"];

            if (in_array($fileExt, $allowed) && $fileError === 0 && $fileSize < 2 * 1024 * 1024) {
                $newFile = uniqid("IMG_", true) . "." . $fileExt;
                move_uploaded_file($fileTmp, "uploads/multiple/" . $newFile);
            }
        }
        echo "<h3 style='color:green;'> Multiple Images Uploaded</h3>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title> Image Manager</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            margin: 0;
            padding: 30px;
        }

        h2 {
            color: #0d47a1;
            border-left: 5px solid #0d52a1ff;
            padding-left: 10px;
        }

        form.upload {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        input[type=file] {
            border: 1px solid #ccc;
            padding: 10px;
            border-radius: 8px;
            margin-top: 8px;
            width: 100%;
        }

        button {
            background: #0d47a1;
            color: white;
            padding: 10px 16px;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
        }

        button:hover {
            background: #1565c0;
        }

        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 25px;
            margin-top: 25px;
        }

        .image-box {
            background: white;
            border-radius: 12px;
            padding: 15px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .image-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 18px rgba(0,0,0,0.2);
        }

        .image-box img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 10px;
        }

        .btn {
            margin: 5px;
            padding: 6px 12px;
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 14px;
            cursor: pointer;
        }

        .edit-btn { background: #0288d1; }
        .delete-btn { background: #e53935; }
        .edit-btn:hover { background: #0277bd; }
        .delete-btn:hover { background: #c62828; }

        .section-title {
            margin-top: 40px;
            color: #0d47a1;
            font-size: 22px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .file-input { width: 100%; margin-top: 10px; }
    </style>
</head>
<body>

    <h2> Image Upload Manager</h2>

    <form class="upload" action="" method="POST" enctype="multipart/form-data">
        <h3> Single Image Upload:</h3>
        <input type="file" name="single_file" accept="image/*"><br><br>

        <h3> Multiple Image Upload:</h3>
        <input type="file" name="multi_file[]" multiple accept="image/*"><br><br>

        <button type="submit" name="submit">⬆ Upload Images</button>
    </form>

    <h2 class="section-title"> Single Image</h2>
    <div class="gallery">
        <?php
        $singleFiles = glob("uploads/single/*.{jpg,jpeg,png,gif}", GLOB_BRACE);
        if ($singleFiles) {
            foreach ($singleFiles as $image) {
                $fileName = basename($image);
                echo "
                <div class='image-box'>
                    <img src='$image' alt='$fileName'><br>
                    <form method='POST' enctype='multipart/form-data'>
                        <input type='file' name='new_image' class='file-input' accept='image/*'>
                        <input type='hidden' name='edit_image' value='$fileName'>
                        <input type='hidden' name='folder' value='single'>
                        <button type='submit' class='btn edit-btn'> Replace</button>
                    </form>
                    <form method='POST'>
                        <input type='hidden' name='delete_image' value='$fileName'>
                        <input type='hidden' name='folder' value='single'>
                        <button type='submit' class='btn delete-btn'> Delete</button>
                    </form>
                </div>";
            }
        } else {
            echo "<p style='color:gray;'>No single image uploaded yet.</p>";
        }
        ?>
    </div>

    <h2 class="section-title"> Multiple Images</h2>
    <div class="gallery">
        <?php
        $files = glob("uploads/multiple/*.{jpg,jpeg,png,gif}", GLOB_BRACE);
        if ($files) {
            foreach ($files as $image) {
                $fileName = basename($image);
                echo "
                <div class='image-box'>
                    <img src='$image' alt='$fileName'><br>
                    <form method='POST' enctype='multipart/form-data'>
                        <input type='file' name='new_image' class='file-input' accept='image/*'>
                        <input type='hidden' name='edit_image' value='$fileName'>
                        <input type='hidden' name='folder' value='multiple'>
                        <button type='submit' class='btn edit-btn'> Replace</button>
                    </form>
                    <form method='POST'>
                        <input type='hidden' name='delete_image' value='$fileName'>
                        <input type='hidden' name='folder' value='multiple'>
                        <button type='submit' class='btn delete-btn'> Delete</button>
                    </form>
                </div>";
            }
        } else {
            echo "<p style='color:gray;'>No multiple images uploaded yet.</p>";
        }
        ?>
    </div>
</body>
</html>
