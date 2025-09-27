<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'db-con.php';
$in = "this is in in the Page";
$errors = [];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $Catogery_name = trim($_POST['Catogery-Name']);
    $Meta_Title = trim($_POST['Meta-Title']);
    $Meta_Keyword = trim($_POST['Meta-Keyword']);
    $Meta_Description = trim($_POST['Meta-Description']);
    $status = trim($_POST['status']);
    $catogery_id = mt_rand(111111, 999999);
    $slug  = slug($Catogery_name);
    // Validation
    if (empty($Catogery_name) || empty($Meta_Title) || empty($Meta_Keyword) || empty($Meta_Description)) {
        $errors[] = "One of the fields become empty";
        //     $_SESSION['errors'] = $errors;
        // header("Location: add-catogery.php");
    }
    if (strlen($Catogery_name) > 100 || strlen($Meta_Title) > 100 || strlen($Meta_Description) > 500) {
        $errors[] = "please not enter grater values";
        //     $_SESSION['errors'] = $errors;
        // header("Location: add-catogery.php");
    }
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header("Location: add-catogery.php");
        exit();
    }
    if (empty($errors)) {

        $stmt = $con->prepare("INSERT INTO ecom_category (`Catogery-Name`, `Meta-Title`, `Meta-Keyword`,`catogery-id`, `Meta-Description`,`State`, `slug-url`) VALUES(?,?,?,?,?,?,?)");
        $stmt->bind_param("sssssss", $Catogery_name, $Meta_Title, $Meta_Keyword, $catogery_id, $Meta_Description, $status, $slug);
        if ($stmt->execute()) {
            // echo "Data inserted sucessfully";
            $_SESSION['exe'] = "The Data inserted sucessfully";
            header("Location: add-catogery.php");
        }
        $stmt->close();
        $con->close();
        exit();
    }
}
// function for slug parameter
function slug($text)
{
    // replace non letter or digits by -
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);

    // transliterate
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);

    // remove unwanted characters
    $text = preg_replace('~[^-\w]+~', '', $text);

    // trim
    $text = trim($text, '-');

    // remove duplicate -
    $text = preg_replace('~-+~', '-', $text);

    // lowercase
    $text = strtolower($text);

    if (empty($text)) {
        return 'n-a';
    }

    return $text;
}
?>

<!-- $sql = "INSERT INTO `ecom_category` (`id`, `Catogery-Name`, `Meta-Title`, `Meta-Keyword`, `catogery-id`, `Meta-Description`, `State`, `slug-url`, `added-on`) VALUES ('saad1', 'saad2', 'saad3', '25', 'desc',1,'saad ullah');
";  -->