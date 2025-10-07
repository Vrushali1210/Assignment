<?php
include('config.php');
$msg = "";

$edit_id = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$edit_data = [];

if ($edit_id > 0) {
    $res = mysqli_query($conn, "SELECT * FROM tbl_animal WHERE id=$edit_id AND is_deleted=0");
    $edit_data = mysqli_fetch_assoc($res);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $life = $_POST['life_expectancy'];
    $captcha = $_POST['captcha'];
    $ans = $_POST['ans'];
    $hidden_id = $_POST['hidden_id'];

    if ($captcha != $ans) {
        $msg = "Captcha incorrect. Please try again.";
    } else {
      
        $img_name = "";
        if (!empty($_FILES['image']['name'])) {
            $img_name = time() . "_" . $_FILES['image']['name'];
            move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $img_name);
        }

        if (!empty($hidden_id)) {
            if ($img_name == "" && isset($_POST['old_image'])) {
                $img_name = $_POST['old_image'];
            }
            $sql = "UPDATE tbl_animal 
                    SET name='$name', category='$category', image='$img_name',
                        description='$description', life_expectancy='$life'
                    WHERE id=$hidden_id";
        } else {

            $sql = "INSERT INTO tbl_animal (name, category, image, description, life_expectancy, is_deleted)
                    VALUES ('$name', '$category', '$img_name', '$description', '$life', 0)";
        }

        if (mysqli_query($conn, $sql)) {
            header("Location: index.php");
            exit;
        } else {
            $msg = "Error: " . mysqli_error($conn);
        }
    }
}

$a = rand(1, 9);
$b = rand(1, 9);
$sum = $a + $b;
?>

<!DOCTYPE html>
<html>
<head>
<title>Animal Submission</title>
<style>
body{
    font-family:Arial;
    margin:30px;
}
form{
    width:500px;
    padding:20px;
    border:1px solid #ccc;
}
input,textarea,select{
    width:100%;
    padding:8px;
    margin-bottom:10px;
    }
</style>
</head>
<body>

<h2><?php echo ($edit_id > 0) ? "Edit Animal Information" : "Add Animal Information"; ?></h2>
<p style="color:red;"><?php echo $msg; ?></p>

<form method="post" enctype="multipart/form-data">
  <label>Name of Animal:</label>
  <input type="text" name="name" required value="<?php echo isset($edit_data['name']) ? $edit_data['name'] : ''; ?>">

  <label>Category:</label>
  <select name="category" required>
    <option value="">--Select--</option>
    <option value="herbivores" <?php if(isset($edit_data['category']) && $edit_data['category']=='herbivores') echo 'selected'; ?>>Herbivores</option>
    <option value="omnivores" <?php if(isset($edit_data['category']) && $edit_data['category']=='omnivores') echo 'selected'; ?>>Omnivores</option>
    <option value="carnivores" <?php if(isset($edit_data['category']) && $edit_data['category']=='carnivores') echo 'selected'; ?>>Carnivores</option>
  </select>

  <label>Image:</label>
  <?php if(!empty($edit_data['image'])) { ?>
    <img src="uploads/<?php echo $edit_data['image']; ?>" height="60"><br>
    <input type="hidden" name="old_image" value="<?php echo $edit_data['image']; ?>">
  <?php } ?>
  <input type="file" name="image" accept="image/*" <?php echo ($edit_id==0)?'required':''; ?>>

  <label>Description:</label>
  <textarea name="description" required><?php echo isset($edit_data['description']) ? $edit_data['description'] : ''; ?></textarea>

  <label>Life Expectancy:</label>
  <select name="life_expectancy" required>
    <option value="0-1 year" <?php if(isset($edit_data['life_expectancy']) && $edit_data['life_expectancy']=='0-1 year') echo 'selected'; ?>>0-1 year</option>
    <option value="1-5 years" <?php if(isset($edit_data['life_expectancy']) && $edit_data['life_expectancy']=='1-5 years') echo 'selected'; ?>>1-5 years</option>
    <option value="5-10 years" <?php if(isset($edit_data['life_expectancy']) && $edit_data['life_expectancy']=='5-10 years') echo 'selected'; ?>>5-10 years</option>
    <option value="10+ years" <?php if(isset($edit_data['life_expectancy']) && $edit_data['life_expectancy']=='10+ years') echo 'selected'; ?>>10+ years</option>
  </select>

  <label>Captcha: <?php echo $a . " + " . $b . " = ?"; ?></label>
  <input type="text" name="captcha" required>
  <input type="hidden" name="ans" value="<?php echo $sum; ?>">

  <input type="hidden" name="hidden_id" value="<?php echo isset($edit_data['id']) ? $edit_data['id'] : ''; ?>">

  <input type="submit" value="<?php echo ($edit_id>0) ? 'Update' : 'Submit'; ?>">
</form>

</body>
</html>
