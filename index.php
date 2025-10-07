<?php
include('config.php');

$conn->query("UPDATE visitors SET fld_count = fld_count + 1 WHERE fld_id = 1");
$res = $conn->query("SELECT fld_count FROM visitors WHERE fld_id = 1");
$rowv = $res->fetch_assoc();
$visitor_count = $rowv['fld_count'];

$where = "is_deleted = 0";
if (!empty($_GET['category'])) {
    $cat = $_GET['category'];
    $where .= " AND category='$cat'";
}
if (!empty($_GET['life'])) {
    $life = $_GET['life'];
    $where .= " AND life_expectancy='$life'";
}

$order = "ORDER BY created_at DESC";
if (!empty($_GET['sort'])) {
    if ($_GET['sort'] == 'alpha') {
        $order = "ORDER BY name ASC";
    }
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("UPDATE tbl_animal SET is_deleted = 1 WHERE id = $id");
    header("Location: index.php");
    exit;
}

$result = $conn->query("SELECT * FROM tbl_animal WHERE $where $order");
?>

<!DOCTYPE html>
<html>
<head>
<title>Animal Listing</title>
<style>
body{font-family:Arial;margin:30px;}
table{border-collapse:collapse;width:100%;}
th,td{border:1px solid #ccc;padding:8px;text-align:left;}
img{height:60px;}
form{margin-bottom:20px;}
a{text-decoration:none;color:blue;}
a:hover{text-decoration:underline;}
</style>
</head>
<body>

<h2>Animal List</h2>
<p><b>Visitors:</b> <?php echo $visitor_count; ?></p>
<a href="submission.php">+ Add New Animal</a>

<form method="get">
  <label>Filter by Category:</label>
  <select name="category">
    <option value="">All</option>
    <option value="herbivores" <?php if(!empty($_GET['category']) && $_GET['category']=='herbivores') echo 'selected'; ?>>Herbivores</option>
    <option value="omnivores" <?php if(!empty($_GET['category']) && $_GET['category']=='omnivores') echo 'selected'; ?>>Omnivores</option>
    <option value="carnivores" <?php if(!empty($_GET['category']) && $_GET['category']=='carnivores') echo 'selected'; ?>>Carnivores</option>
  </select>

  <label>Filter by Life Expectancy:</label>
  <select name="life">
    <option value="">All</option>
    <option value="0-1 year" <?php if(!empty($_GET['life']) && $_GET['life']=='0-1 year') echo 'selected'; ?>>0-1 year</option>
    <option value="1-5 years" <?php if(!empty($_GET['life']) && $_GET['life']=='1-5 years') echo 'selected'; ?>>1-5 years</option>
    <option value="5-10 years" <?php if(!empty($_GET['life']) && $_GET['life']=='5-10 years') echo 'selected'; ?>>5-10 years</option>
    <option value="10+ years" <?php if(!empty($_GET['life']) && $_GET['life']=='10+ years') echo 'selected'; ?>>10+ years</option>
  </select>

  <label>Sort By:</label>
  <select name="sort">
    <option value="">Latest</option>
    <option value="alpha" <?php if(!empty($_GET['sort']) && $_GET['sort']=='alpha') echo 'selected'; ?>>Alphabetical</option>
  </select>

  <input type="submit" value="Apply">
</form>

<table>
<tr>
  <th>Photo</th>
  <th>Name</th>
  <th>Category</th>
  <th>Description</th>
  <th>Life Expectancy</th>
  <th>Options</th>
</tr>

<?php if ($result->num_rows > 0) { ?>
  <?php while($row = $result->fetch_assoc()) { ?>
  <tr>
    <td><img src="uploads/<?php echo $row['image']; ?>"></td>
    <td><?php echo htmlspecialchars($row['name']); ?></td>
    <td><?php echo htmlspecialchars($row['category']); ?></td>
    <td><?php echo htmlspecialchars($row['description']); ?></td>
    <td><?php echo htmlspecialchars($row['life_expectancy']); ?></td>
    <td>
      <a href="submission.php?edit=<?php echo $row['id']; ?>">Edit</a> |
      <a href="index.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('You want to delete this record?');">Delete</a>
    </td>
  </tr>
  <?php } ?>
<?php } else { ?>
  <tr><td colspan="6">No animals found.</td></tr>
<?php } ?>

</table>
</body>
</html>
