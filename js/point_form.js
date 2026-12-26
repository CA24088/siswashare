// ---------- Part 1: check the form before it is sent ----------
function checkForm()
{
  var name = document.getElementById("name").value.trim();
  var campus = document.getElementById("campus").value;
  var address = document.getElementById("address").value.trim();
  var latitude = document.getElementById("latitude").value.trim();
  var longitude = document.getElementById("longitude").value.trim();
  var valid = true;

  // Clear the old messages first.
  document.getElementById("name-error").innerHTML = "";
  document.getElementById("campus-error").innerHTML = "";
  document.getElementById("address-error").innerHTML = "";
  document.getElementById("location-error").innerHTML = "";

  if (name.length < 3 || name.length > 100)
  {
    document.getElementById("name-error").innerHTML = "Name must be 3 to 100 characters.";
    valid = false;
  }
  if (campus == "")
  {
    document.getElementById("campus-error").innerHTML = "Choose a campus.";
    valid = false;
  }
  if (address.length < 5 || address.length > 255)
  {
    document.getElementById("address-error").innerHTML = "Address must be 5 to 255 characters.";
    valid = false;
  }
  if (latitude == "" || longitude == "" || isNaN(latitude) || isNaN(longitude))
  {
    document.getElementById("location-error").innerHTML = "Choose a location on the map.";
    valid = false;
  }
  else if (latitude < 0.8 || latitude > 7.5 || longitude < 99 || longitude > 120)
  {
    document.getElementById("location-error").innerHTML = "The location must be in Malaysia.";
    valid = false;
  }

  return valid;   // false stops the form from being sent
}

// ---------- Part 2: the map ----------
var map = null;
var marker = null;

// Fills the latitude and longitude boxes and moves the marker.
function setPlace(latitude, longitude)
{
  document.getElementById("latitude").value = Number(latitude).toFixed(6);
  document.getElementById("longitude").value = Number(longitude).toFixed(6);
  if (map != null)
  {
    if (marker == null)
    {
      marker = L.marker([latitude, longitude]).addTo(map);
    }
    else
    {
      marker.setLatLng([latitude, longitude]);
    }
    map.setView([latitude, longitude], 16);
  }
}

function mapClicked(event)
{
  setPlace(event.latlng.lat, event.latlng.lng);
}

function showMap()
{
  map = L.map("map").setView([3.63, 103.27], 10);   // between Pekan and Gambang
  L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
    maxZoom: 19,
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
  }).addTo(map);
  map.on("click", mapClicked);

  // On the edit page the boxes already have values, so show them.
  var latitude = document.getElementById("latitude").value;
  var longitude = document.getElementById("longitude").value;
  if (latitude != "" && longitude != "" && !isNaN(latitude) && !isNaN(longitude))
  {
    setPlace(latitude, longitude);
  }
}

// L is made by Leaflet. If Leaflet did not load, show a message instead.
if (typeof L == "undefined")
{
  document.getElementById("find-message").innerHTML = "The map could not load. You can type the latitude and longitude instead.";
}
else
{
  showMap();
}

// ---------- Part 3: ask the Nominatim API for the address ----------
function findAddress()
{
  var address = document.getElementById("address").value.trim();
  if (address.length < 5)
  {
    document.getElementById("find-message").innerHTML = "Type an address first.";
    return;
  }
  document.getElementById("find-button").disabled = true;
  document.getElementById("find-message").innerHTML = "Searching...";

  var url = "https://nominatim.openstreetmap.org/search?format=json&limit=1&countrycodes=my&q=" + encodeURIComponent(address);

  // Send the address, read the reply, then show it. If anything fails, run searchFailed.
  fetch(url).then(readReply).then(showResult).catch(searchFailed);

  // Nominatim allows one search per second, so wait before the next one.
  setTimeout(enableButton, 1000);
}

function readReply(response)
{
  if (!response.ok)
  {
    throw "Bad response";
  }
  return response.json();
}

function showResult(results)
{
  if (results.length == 0)
  {
    document.getElementById("find-message").innerHTML = "Address not found. Click the place on the map instead.";
  }
  else
  {
    setPlace(results[0].lat, results[0].lon);
    document.getElementById("find-message").innerHTML = "Found. Click the map if the pin is not exact.";
  }
}

function searchFailed()
{
  document.getElementById("find-message").innerHTML = "The address search is not working now. Click the place on the map instead.";
}

function enableButton()
{
  document.getElementById("find-button").disabled = false;
}
