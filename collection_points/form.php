<?php
// The form itself. create.php and edit.php both use it.
$campuses = array("Pekan", "Gambang");
$statuses = array("open", "closed");

if (isset($errors["save"]))
{
    echo "<div class='alert alert-danger'>" . e($errors["save"]) . "</div>";
}
?>
<!-- novalidate turns off the browser's own messages, so our messages are shown -->
<form method="post" id="point-form" onsubmit="return checkForm()" novalidate>
  <div class="form-group">
    <label for="name">Name</label>
    <input type="text" class="form-control" id="name" name="name" value="<?php echo e($point["name"]); ?>">
    <small class="text-danger" id="name-error"><?php show_error($errors, "name"); ?></small>
  </div>
  <div class="form-group">
    <label for="campus">Campus</label>
    <select class="form-control" id="campus" name="campus">
      <option value="">Choose a campus</option>
      <?php
      foreach ($campuses as $value)
      {
          if ($point["campus"] == $value)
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
    <small class="text-danger" id="campus-error"><?php show_error($errors, "campus"); ?></small>
  </div>
  <div class="form-group">
    <label for="address">Address</label>
    <input type="text" class="form-control" id="address" name="address" value="<?php echo e($point["address"]); ?>">
    <small class="text-danger" id="address-error"><?php show_error($errors, "address"); ?></small>
  </div>
  <button type="button" class="btn btn-info" id="find-button" onclick="findAddress()">Find address</button>
  <p class="text-muted" id="find-message">Find the address, or click the exact place on the map.</p>
  <div id="map" class="map mb-2"></div>
  <div class="row">
    <div class="form-group col-md-6">
      <label for="latitude">Latitude</label>
      <input type="text" class="form-control" id="latitude" name="latitude" value="<?php echo e($point["latitude"]); ?>">
    </div>
    <div class="form-group col-md-6">
      <label for="longitude">Longitude</label>
      <input type="text" class="form-control" id="longitude" name="longitude" value="<?php echo e($point["longitude"]); ?>">
    </div>
  </div>
  <small class="text-danger" id="location-error"><?php show_error($errors, "location"); ?></small>
  <div class="form-group">
    <label for="status">Status</label>
    <select class="form-control" id="status" name="status">
      <?php
      foreach ($statuses as $value)
      {
          if ($point["status"] == $value)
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
    <small class="text-danger"><?php show_error($errors, "status"); ?></small>
  </div>
  <input type="submit" class="btn btn-success" value="Save">
  <a class="btn btn-secondary" href="index.php">Cancel</a>
</form>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="../js/point_form.js"></script>
