function initMap() {
    var map = new google.maps.Map(document.getElementById('map'), {
        zoom: 12,
        center: { lat: -1.95, lng: 30.06 }
    });

    if (typeof houses !== "undefined") {
        houses.forEach(h => {
            new google.maps.Marker({
                position: { lat: parseFloat(h.lat), lng: parseFloat(h.lng) },
                map: map,
                title: h.title
            });
        });
    }

    map.addListener("click", (e) => {
        if (document.getElementById("lat")) {
            document.getElementById("lat").value = e.latLng.lat();
            document.getElementById("lng").value = e.latLng.lng();
        }
    });
}