/* ---------- Map setup (starts at UMPSA Pekan) ---------- */

const map = L.map("map").setView([3.541, 103.43], 16);

L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
    attribution: "&copy; OpenStreetMap contributors"
}).addTo(map);

let marker = null;


/* ---------- Show the details of the chosen item ---------- */

function setText(id, text) {
    document.getElementById(id).textContent = text;
}

function showItem() {
    const select = document.getElementById("item_id");
    const option = select.options[select.selectedIndex];
    const details = document.getElementById("details");

    // Remove the old marker first
    if (marker) {
        marker.remove();
        marker = null;
    }

    // Nothing chosen, so hide the details
    if (!option.value) {
        details.classList.add("d-none");
        return;
    }

    const item = option.dataset;

    setText("description", item.description);
    setText("category", "Category: " + item.category);
    setText("condition", "Condition: " + item.condition);
    setText("expiry", item.expiry ? "Expiry date: " + item.expiry : "");
    setText("place", "Collect at: " + item.place);
    details.classList.remove("d-none");

    const position = [item.lat, item.lng];
    marker = L.marker(position).addTo(map);
    map.setView(position, 17);
}


/* ---------- Check the form before sending ---------- */

function checkRequest() {
    const item = document.getElementById("item_id").value;
    const message = document.getElementById("message").value.trim();

    let error = "";

    if (!item) {
        error = "Choose an item from the list.";
    } else if (message.length < 5 || message.length > 255) {
        error = "Your message must be 5 to 255 characters.";
    }

    document.getElementById("form-error").textContent = error;

    return error === "";
}


// Show the details again if the page reloads with an item selected
showItem();