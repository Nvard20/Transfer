/* Mock data for the frontend stage. Nothing is saved.
   Later this file is replaced by API calls to the backend. */
(function () {
    var airports = [
        { id: 1, code: "EVN", nameKey: "airport_EVN" },
        { id: 2, code: "LWN", nameKey: "airport_LWN" }
    ];

    // lat/lng = zone center, radius in km. Used to find the zone of a point picked on the map
    var zones = [
        { id: 1, nameKey: "zone_YerevanCenter", active: true, lat: 40.1811, lng: 44.5136, radius: 2.5 },
        { id: 2, nameKey: "zone_YerevanOuter", active: true, lat: 40.1811, lng: 44.5136, radius: 15 },
        { id: 3, nameKey: "zone_Tsaghkadzor", active: true, lat: 40.5326, lng: 44.7206, radius: 6 },
        { id: 4, nameKey: "zone_Sevan", active: true, lat: 40.5560, lng: 45.0030, radius: 25 },
        { id: 5, nameKey: "zone_Dilijan", active: true, lat: 40.7406, lng: 44.8636, radius: 10 },
        { id: 6, nameKey: "zone_Gyumri", active: true, lat: 40.7894, lng: 43.8475, radius: 12 }
    ];

    function distanceKm(lat1, lng1, lat2, lng2) {
        var rad = Math.PI / 180;
        var dLat = (lat2 - lat1) * rad;
        var dLng = (lng2 - lng1) * rad;
        var a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
            Math.cos(lat1 * rad) * Math.cos(lat2 * rad) * Math.sin(dLng / 2) * Math.sin(dLng / 2);
        return 6371 * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    }

    // Smallest zone that contains the point; outside all zones — the closest zone edge
    function zoneByPoint(lat, lng) {
        var best = null;
        var bestScore = Infinity;
        zones.forEach(function (z) {
            var d = distanceKm(lat, lng, z.lat, z.lng);
            var score = d <= z.radius ? z.radius - 1000 : d - z.radius;
            if (score < bestScore) {
                best = z;
                bestScore = score;
            }
        });
        return best;
    }

    var vehicles = [
        { id: 1, nameKey: "vehicle_Sedan", descKey: "vehicle_SedanDesc", icon: "sedan", passengers: 3, luggage: 3, factor: 1, active: true },
        { id: 2, nameKey: "vehicle_Minivan", descKey: "vehicle_MinivanDesc", icon: "minivan", passengers: 7, luggage: 7, factor: 1.6, active: true },
        { id: 3, nameKey: "vehicle_Bus", descKey: "vehicle_BusDesc", icon: "bus", passengers: 18, luggage: 18, factor: 3, active: true }
    ];

    // Tours from the hotel: round trip, driver waits on site. Base price (AMD) × vehicle factor
    var tours = [
        { id: 1, nameKey: "tour_GarniGeghard", base: 25000 },
        { id: 2, nameKey: "tour_KhorVirap", base: 22000 },
        { id: 3, nameKey: "tour_Echmiadzin", base: 15000 },
        { id: 4, nameKey: "tour_Sevan", base: 28000 },
        { id: 5, nameKey: "tour_Dilijan", base: 40000 },
        { id: 6, nameKey: "tour_Tatev", base: 70000 }
    ];

    // Any route A → B: price by distance (AMD) × vehicle factor.
    // Road distance comes from the map (OSRM); straight line × roadFactor is the fallback when it is unknown
    var routeTariff = { base: 3000, perKm: 250, min: 5000, roadFactor: 1.3 };

    function hotel(id, name, zoneId, address, stars, partner) {
        return {
            id: id,
            name: name,
            zoneId: zoneId,
            address: address,
            stars: stars,
            partner: partner,
            phone: "+374 10 " + (500000 + id * 1111),
            email: "info@" + name.toLowerCase().replace(/\s/g, "") + ".example"
        };
    }

    var hotels = [
        hotel(1, "Republic Square Suites", 1, "Amiryan 4, Yerevan", 5, true),
        hotel(2, "Cascade Boutique Hotel", 1, "Tamanyan 12, Yerevan", 4, true),
        hotel(3, "Kentron Plaza", 1, "Abovyan 30, Yerevan", 4, false),
        hotel(4, "Ararat View Hotel", 2, "Davtashen 3rd district 8, Yerevan", 3, false),
        hotel(5, "Tsaghkadzor Pines Resort", 3, "Orbeli 21, Tsaghkadzor", 4, true),
        hotel(6, "Sevan Shore Hotel", 4, "Sevan peninsula, Sevan", 4, false),
        hotel(7, "Dilijan Forest Lodge", 5, "Getapnya 15, Dilijan", 4, false),
        hotel(8, "Gyumri Old Town Inn", 6, "Rustaveli 40, Gyumri", 3, true)
    ];

    // Base price per airport and zone (AMD) × vehicle factor
    var basePrices = {
        1: [6000, 8000, 22000, 25000, 35000, 50000],
        2: [50000, 52000, 60000, 62000, 55000, 5000]
    };
    var tariffs = [];
    airports.forEach(function (a) {
        zones.forEach(function (z) {
            vehicles.forEach(function (v) {
                tariffs.push({
                    airportId: a.id,
                    zoneId: z.id,
                    vehicleId: v.id,
                    price: Math.round(basePrices[a.id][z.id - 1] * v.factor / 500) * 500
                });
            });
        });
    });

    function byId(list, id) {
        id = Number(id);
        return list.find(function (x) { return x.id === id; }) || null;
    }

    function getPrice(airportId, zoneId, vehicleId) {
        var t = tariffs.find(function (x) {
            return x.airportId === Number(airportId) && x.zoneId === Number(zoneId) && x.vehicleId === Number(vehicleId);
        });
        return t ? t.price : 0;
    }

    function tourPrice(tourId, vehicleId) {
        var tour = byId(tours, tourId);
        var v = byId(vehicles, vehicleId);
        return tour && v ? Math.round(tour.base * v.factor / 500) * 500 : 0;
    }

    // a, b = { lat, lng }; roadKm = driving distance from the map, if known.
    // Km for the price, 1 decimal. A road value far off the straight line (e.g. edited URL) is ignored.
    function routeKm(a, b, roadKm) {
        var straight = distanceKm(Number(a.lat), Number(a.lng), Number(b.lat), Number(b.lng));
        var road = Number(roadKm);
        var km = road > 0 && road >= straight * 0.95 && road <= straight * 5 + 2
            ? road
            : straight * routeTariff.roadFactor;
        return Math.round(km * 10) / 10;
    }

    function routePrice(km, vehicleId) {
        var v = byId(vehicles, vehicleId);
        if (!v || !km) {
            return 0;
        }
        var amd = Math.max(routeTariff.min, routeTariff.base + km * routeTariff.perKm) * v.factor;
        return Math.round(amd / 500) * 500;
    }

    var DIRECTIONS = ["Arrival", "Departure", "Route", "Tour"];

    // Builds a booking object from form fields (as in the query string)
    function buildBooking(p, source, code) {
        var airport = byId(airports, p.AirportId) || airports[0];
        var direction = DIRECTIONS.indexOf(p.Direction) >= 0 ? p.Direction : "Arrival";
        var route = direction === "Route" && p.FromLat && p.ToLat
            ? { from: { lat: Number(p.FromLat), lng: Number(p.FromLng) }, to: { lat: Number(p.ToLat), lng: Number(p.ToLng) } }
            : null;
        if (direction === "Route" && !route) {
            direction = "Arrival";
        }
        var h = !route && Number(p.HotelId) > 0 ? byId(hotels, p.HotelId) : null;
        var zone = route ? zoneByPoint(route.from.lat, route.from.lng) : (byId(zones, h ? h.zoneId : (p.ZoneId || 1)) || zones[0]);
        var vehicle = byId(vehicles, p.VehicleTypeId) || vehicles[0];
        var date = p.Date || new Date(Date.now() + 86400000).toISOString().slice(0, 10);
        var time = p.Time || "12:00";
        var tour = direction === "Tour" ? (byId(tours, p.TourId) || tours[0]) : null;
        var km = route ? routeKm(route.from, route.to, p.DistanceKm) : null;
        var price = tour ? tourPrice(tour.id, vehicle.id)
            : route ? routePrice(km, vehicle.id)
            : getPrice(airport.id, zone.id, vehicle.id);

        return {
            code: code || "TRF-" + (2000 + Math.floor(Math.random() * 8000)),
            direction: direction,
            tourId: tour ? tour.id : null,
            airportId: airport.id,
            hotelId: h ? h.id : null,
            hotelName: h ? h.name : "",
            address: h ? h.address : (route ? (p.FromAddress || "") : (p.Address || "")),
            lat: route ? route.from.lat : (!h && p.Lat ? Number(p.Lat) : null),
            lng: route ? route.from.lng : (!h && p.Lng ? Number(p.Lng) : null),
            toAddress: route ? (p.ToAddress || "") : "",
            toLat: route ? route.to.lat : null,
            toLng: route ? route.to.lng : null,
            distanceKm: km,
            zoneId: zone.id,
            pickupTime: new Date(date + "T" + time),
            flightNumber: tour || route ? "" : (p.FlightNumber || ""),
            passengers: Number(p.Passengers) || 1,
            luggage: tour ? 0 : (Number(p.Luggage) || 0),
            vehicleId: vehicle.id,
            price: price,
            customerName: p.CustomerName || "",
            email: p.Email || "",
            phone: p.Phone || "",
            comment: p.Comment || "",
            payment: p.PaymentMethod === "Card" ? "Card" : "Cash",
            status: "New",
            source: source || "Website",
            createdAt: new Date()
        };
    }

    // Seeded random so the mock list is the same on every page
    function seeded(seed) {
        return function () {
            seed = (seed * 16807) % 2147483647;
            return (seed - 1) / 2147483646;
        };
    }

    var bookings = [];
    (function seed() {
        var names = ["Anna Petrosyan", "John Smith", "Maria Ivanova", "Lukas Becker", "Sofia Rossi", "Armen Hakobyan", "Emily Clark", "Davit Sargsyan"];
        var flights = ["SU 1860", "FZ 711", "W6 4561", "QR 2071", "LO 731", "A9 251", "OS 641", "TK 380"];
        var statuses = ["New", "Confirmed", "Confirmed", "InProgress", "Completed", "Cancelled"];
        var rnd = seeded(7);
        var pick = function (arr) { return arr[Math.floor(rnd() * arr.length)]; };
        var today = new Date();
        today.setHours(0, 0, 0, 0);

        for (var i = 0; i < 28; i++) {
            var dayOffset = (i % 10) - 4;
            var h = pick(hotels);
            var pax = 1 + Math.floor(rnd() * 8);
            var v = vehicles.find(function (x) { return x.passengers >= pax; });
            var name = names[i % names.length];
            var d = new Date(today.getTime() + dayOffset * 86400000);
            var hh = String(Math.floor(rnd() * 24)).padStart(2, "0");
            var mm = String(Math.floor(rnd() * 4) * 15).padStart(2, "0");
            var status = dayOffset < 0 ? (i % 7 === 0 ? "Cancelled" : "Completed") : pick(statuses);

            var b = buildBooking({
                Direction: i % 5 === 2 ? "Tour" : (i % 3 === 0 ? "Departure" : "Arrival"),
                TourId: 1 + (i % tours.length),
                AirportId: h.zoneId === 6 && rnd() < 0.5 ? 2 : 1,
                HotelId: h.id,
                Date: d.getFullYear() + "-" + String(d.getMonth() + 1).padStart(2, "0") + "-" + String(d.getDate()).padStart(2, "0"),
                Time: hh + ":" + mm,
                FlightNumber: pick(flights),
                Passengers: pax,
                Luggage: pax,
                VehicleTypeId: v.id,
                CustomerName: name,
                Email: name.toLowerCase().replace(" ", ".") + "@mail.example",
                Phone: "+374 9" + (1 + Math.floor(rnd() * 8)) + " " + (100000 + Math.floor(rnd() * 899999)),
                PaymentMethod: rnd() < 0.5 ? "Cash" : "Card"
            }, h.partner && i % 2 === 0 ? "Partner" : "Website", "TRF-" + (1001 + i));

            b.status = status;
            b.createdAt = new Date(b.pickupTime.getTime() - (1 + Math.floor(rnd() * 19)) * 86400000);
            bookings.push(b);
        }
        bookings.sort(function (a, b) { return a.pickupTime - b.pickupTime; });
    })();

    window.Data = {
        airports: airports,
        zones: zones,
        vehicles: vehicles,
        hotels: hotels,
        tours: tours,
        tariffs: tariffs,
        bookings: bookings,
        statuses: ["New", "Confirmed", "InProgress", "Completed", "Cancelled"],
        partnerHotelId: 1,
        airport: function (id) { return byId(airports, id); },
        zone: function (id) { return byId(zones, id); },
        zoneByPoint: zoneByPoint,
        vehicle: function (id) { return byId(vehicles, id); },
        hotel: function (id) { return byId(hotels, id); },
        tour: function (id) { return byId(tours, id); },
        getPrice: getPrice,
        tourPrice: tourPrice,
        routeTariff: routeTariff,
        routeKm: routeKm,
        routePrice: routePrice,
        buildBooking: buildBooking,
        findBooking: function (code, email) {
            if (!code) {
                return null;
            }
            var b = bookings.find(function (x) { return x.code.toLowerCase() === String(code).trim().toLowerCase(); });
            if (b && email != null && b.email.toLowerCase() !== String(email).trim().toLowerCase()) {
                return null;
            }
            return b || null;
        }
    };
})();
