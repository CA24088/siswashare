// Asks the user before a collection point is deleted.
function confirmDelete()
{
  return confirm("Delete this collection point?");
}

// Shows every collection point on one map. "points" comes from index.php.
function showMap()
{
  var map = L.map("map");
  var tiles = L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
    maxZoom: 19,
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
  });
  tiles.on("tileerror", tileProblem);
  tiles.addTo(map);

  var places = [];
  for (var i = 0; i < points.length; i++)
  {
    var place = [points[i].latitude, points[i].longitude];
    // textContent, not innerHTML, because an admin typed the name.
    var label = document.createElement("span");
    label.textContent = points[i].name + " (" + points[i].status + ")";
    L.marker(place).addTo(map).bindPopup(label);
    places[i] = place;
  }
  map.fitBounds(places, { maxZoom: 16, padding: [30, 30] });
}

function tileProblem()
{
  document.getElementById("map-message").innerHTML = "Some map pictures could not load. The list below still works.";
}

// L is made by Leaflet. If Leaflet did not load, show a message instead.
if (typeof L == "undefined")
{
  document.getElementById("map-message").innerHTML = "The map could not load. The list below still works.";
}
else
{
  showMap();
}
