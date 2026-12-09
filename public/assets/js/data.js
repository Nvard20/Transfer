/* Data for the page scripts. It comes from the server (window.ServerData, see app/Services/FrontendData.php);
   this file only adds the lookup and price helpers. Prices shown here are a preview:
   the server calculates the saved price itself (app/Services/PricingService.php). */
(function () {
    var S = window.ServerData || {};

    // Names of zones, cars, tours and airports come from the database under keys like "db.zone.3"
    ["hy", "en", "ru"].forEach(function (lang) {
        window.I18N[lang] = Object.assign(window.I18N[lang] || {}, (S.i18n || {})[lang] || {});
    });

    var airports = S.airports || [];
    var zones = S.zones || [];
    var vehicles = S.vehicles || [];
    var hotels = S.hotels || [];
    var tours = S.tours || [];
    var tariffs = S.tariffs || [];
    var tourPrices = S.tourPrices || [];
    var routeTariff = S.routeTariff || { base: 3000, perKm: 250, min: 5000, roadFactor: 1.3 };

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
            if (!z.active) {
                return;
            }
            var d = distanceKm(lat, lng, z.lat, z.lng);
            var score = d <= z.radius ? z.radius - 1000 : d - z.radius;
            if (score < bestScore) {
                best = z;
                bestScore = score;
            }
        });
        return best;
    }

    function byId(list, id) {
        id = Number(id);
        return list.find(function (x) { return x.id === id; }) || null;
    }

    // An item a booking refers to may be inactive now and not in the list: keep its name working
    function orStub(item, type, id) {
        if (item || !id) {
            return item;
        }
        return { id: Number(id), nameKey: "db." + type + "." + id, descKey: "db." + type + "." + id + ".desc", code: "", factor: 1, passengers: 0, luggage: 0, icon: "sedan", active: false };
    }

    function getPrice(airportId, zoneId, vehicleId) {
        var t = tariffs.find(function (x) {
            return x.airportId === Number(airportId) && x.zoneId === Number(zoneId) && x.vehicleId === Number(vehicleId);
        });
        return t ? t.price : 0;
    }

    function tourPrice(tourId, vehicleId) {
        var t = tourPrices.find(function (x) {
            return x.tourId === Number(tourId) && x.vehicleId === Number(vehicleId);
        });
        return t ? t.price : 0;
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

    // Dates come as "YYYY-MM-DDTHH:mm:ss" in the site's time zone
    function toDate(value) {
        return value ? new Date(value) : null;
    }

    function prepare(b) {
        if (!b) {
            return null;
        }
        b.pickupTime = toDate(b.pickupTime);
        b.createdAt = toDate(b.createdAt);
        return b;
    }

    window.Data = {
        airports: airports,
        zones: zones,
        vehicles: vehicles,
        hotels: hotels,
        tours: tours,
        tariffs: tariffs,
        tourPrices: tourPrices,
        bookings: (S.bookings || []).map(prepare),
        booking: prepare(S.booking),
        statuses: S.statuses || ["New", "Confirmed", "InProgress", "Completed", "Cancelled"],
        user: S.user || null,
        drivers: S.drivers || [],
        stats: S.stats || null,
        airport: function (id) { return orStub(byId(airports, id), "airport", id); },
        zone: function (id) { return orStub(byId(zones, id), "zone", id); },
        zoneByPoint: zoneByPoint,
        vehicle: function (id) { return orStub(byId(vehicles, id), "vehicle", id); },
        hotel: function (id) { return byId(hotels, id); },
        tour: function (id) { return orStub(byId(tours, id), "tour", id); },
        getPrice: getPrice,
        tourPrice: tourPrice,
        routeTariff: routeTariff,
        routeKm: routeKm,
        routePrice: routePrice
    };
})();
