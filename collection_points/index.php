<?php
require_once "../includes/db.php";
require_once "../includes/auth.php";

// 1. Read the search boxes. An empty box means "show all".
$keyword = "";
$campus = "";
$status = "";
if (isset($_GET["keyword"]))
{
    $keyword = trim($_GET["keyword"]);
}
if (isset($_GET["campus"]))
{
    $campus = $_GET["campus"];
}
if (isset($_GET["status"]))
{
    $status = $_GET["status"];
}

// 2. Get the matching records. An empty box becomes '%%', which matches everything.
$strSQL = "SELECT * FROM collection_points
           WHERE (name LIKE ? OR address LIKE ?) AND campus LIKE ? AND status LIKE ?
           ORDER BY campus, name";
$like_keyword = "%" . $keyword . "%";
$like_campus = "%" . $campus . "%";
$like_status = "%" . $status . "%";

$points = array();
$rs = false;
$stmt = mysqli_prepare($conn, $strSQL);
if ($stmt)
{
    mysqli_stmt_bind_param($stmt, "ssss", $like_keyword, $like_keyword, $like_campus, $like_status);
    mysqli_stmt_execute($stmt);
    $rs = mysqli_stmt_get_result($stmt);
}
if ($rs)
{
    while ($row = mysqli_fetch_array($rs, MYSQLI_ASSOC))
    {
        $points[] = $row;
    }
}

$campuses = array("Pekan", "Gambang");
$statuses = array("open", "closed");
$base = "../";
$page_title = "Collection points";
require "../includes/header.php";
?>
<h1 class="h3">Collection points</h1>
<p class="text-muted">Drop off items you no longer need, or collect items from other students, at these places.
  Reusing items means less waste at move-out time (SDG 12: Responsible Consumption and Production).</p>
<?php
if (is_admin())
{
    echo "<p><a class='btn btn-success' href='create.php'>Add point</a></p>";
}
?>

<form method="get">
  <div class="row">
    <div class="col-md-5 mb-2">
      <input type="text" class="form-control" name="keyword" placeholder="Name or address"
             aria-label="Name or address" value="<?php echo e($keyword); ?>">
    </div>
    <div class="col-md-3 mb-2">
      <select class="form-control" name="campus" aria-label="Campus">
        <option value="">All campuses</option>
        <?php
        foreach ($campuses as $value)
        {
            if ($campus == $value)
            {
                echo "<option selected>$value</option>";
            }
            else
            {
                echo "<option>$value</option>";
            }
        }
        ?>
      </select>
    </div>
    <div class="col-md-2 mb-2">
      <select class="form-control" name="status" aria-label="Status">
        <option value="">Any status</option>
        <?php
        foreach ($statuses as $value)
        {
            if ($status == $value)
            {
                echo "<option selected>$value</option>";
            }
            else
            {
                echo "<option>$value</option>";
            }
        }
        ?>
      </select>
    </div>
    <div class="col-md-2 mb-2">
      <input type="submit" class="btn btn-primary btn-block" value="Search">
    </div>
  </div>
</form>

<?php
// 3. Show an error, a "no results" message, or the map and the table.
if (!$rs)
{
    echo "<div class='alert alert-danger'>Sorry, the collection points could not be loaded.</div>";
}
elseif (count($points) == 0)
{
    echo "<div class='alert alert-info'>No collection points match your search. <a href='index.php'>Show all</a></div>";
}
else
{
?>
  <div id="map" class="map mb-2"></div>
  <p id="map-message" class="text-danger"></p>
  <div class="table-responsive">
    <table class="table table-striped">
      <thead>
        <tr>
          <th>Name</th>
          <th>Campus</th>
          <th>Address</th>
          <th>Status</th>
          <?php
          if (is_admin())
          {
              echo "<th>Actions</th>";
          }
          ?>
        </tr>
      </thead>
      <tbody>
      <?php
      foreach ($points as $row)
      {
          echo "<tr>";
          echo "<td>" . e($row["name"]) . "</td>";
          echo "<td>" . e($row["campus"]) . "</td>";
          echo "<td>" . e($row["address"]) . "</td>";
          echo "<td>" . e($row["status"]) . "</td>";
          if (is_admin())
          {
              $id = $row["id"];
              echo "<td>";
              echo "<a class='btn btn-sm btn-warning' href='edit.php?id=$id'>Edit</a> ";
              echo "<form method='post' action='delete.php' class='d-inline' onsubmit='return confirmDelete()'>";
              echo "<input type='hidden' name='id' value='$id'>";
              echo "<input type='submit' class='btn btn-sm btn-danger' value='Delete'>";
              echo "</form>";
              echo "</td>";
          }
          echo "</tr>";
      }
      ?>
      </tbody>
    </table>
  </div>
  <script>
    // Give the PHP array to JavaScript, so the map can use it.
    var points = <?php echo json_encode($points, JSON_HEX_TAG); ?>;
  </script>
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script src="../js/points_map.js"></script>
<?php
}
require "../includes/footer.php";
mysqli_close($conn);
?>
