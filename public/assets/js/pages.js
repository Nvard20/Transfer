/* Page renderers. Each page sets <body data-page="..."> and gets its dynamic parts from Data
   (filled by the server: only what the signed-in user may see). */
(function () {
    var t = App.t;
    var esc = App.esc;

    function el(id) {
        return document.getElementById(id);
    }

    function selectOptions(list, selected, text) {
        return list.map(function (x) {
            return '<option value="' + x.id + '"' + (String(x.id) === String(selected) ? " selected" : "") + ">" + esc(text(x)) + "</option>";
        }).join("");
    }

    function airportName(a) {
        return t(a.nameKey) + " (" + a.code + ")";
    }

    function minPrice(list) {
        var prices = list.map(function (x) { return x.price; }).filter(function (p) { return p > 0; });
        return prices.length ? Math.min.apply(null, prices) : 0;
    }

    function fromText(amount) {
        return amount ? t("pricesFrom", App.price(amount)) : "";
    }

    // Tabs: one per airport + "Tours". current = airport id or "tours"
    function airportTabs(target, current, page) {
        el(target).innerHTML = Data.airports.map(function (a) {
            return '<a class="tab' + (a.id === current ? " active" : "") + '" href="' + page + "?airport=" + a.id + '">' + esc(airportName(a)) + "</a>";
        }).join("") +
            '<a class="tab' + (current === "tours" ? " active" : "") + '" href="' + page + '?airport=tours" data-i18n="tours"></a>';
    }

    function tabFromQuery() {
        var key = App.params().airport;
        return key === "tours" ? "tours" : Number(key) || (Data.airports[0] ? Data.airports[0].id : 1);
    }

    function priceCell(price, editable, href) {
        var text = price ? App.price(price) : (editable ? "+" : "—");
        return '<td class="num">' + (editable ? '<a class="cell-link" href="' + href + '">' + esc(text) + "</a>" : esc(text)) + "</td>";
    }

    function tourTable(editable) {
        var head = '<th data-i18n="tour"></th>' + Data.vehicles.map(function (v) {
            return '<th class="num">' + esc(t(v.nameKey)) + (editable ? "" : ' <small class="muted">' + esc(t("upToPassengers", v.passengers)) + "</small>") + "</th>";
        }).join("");
        var rows = Data.tours.map(function (tour) {
            return "<tr><td><strong>" + esc(t(tour.nameKey)) + "</strong></td>" + Data.vehicles.map(function (v) {
                return priceCell(Data.tourPrice(tour.id, v.id), editable, "/admin/tariffs/edit?tour=" + tour.id + "&vehicle=" + v.id);
            }).join("") + "</tr>";
        }).join("");
        return '<table class="table"><thead><tr>' + head + "</tr></thead><tbody>" + rows + "</tbody></table>";
    }

    function tariffTable(airportId, editable) {
        if (airportId === "tours") {
            return tourTable(editable);
        }
        var head = '<th data-i18n="zone"></th>' + Data.vehicles.map(function (v) {
            return '<th class="num">' + esc(t(v.nameKey)) + (editable ? "" : ' <small class="muted">' + esc(t("upToPassengers", v.passengers)) + "</small>") + "</th>";
        }).join("");
        var rows = Data.zones.map(function (z) {
            return "<tr><td><strong>" + esc(t(z.nameKey)) + "</strong></td>" + Data.vehicles.map(function (v) {
                return priceCell(Data.getPrice(airportId, z.id, v.id), editable, "/admin/tariffs/edit?airport=" + airportId + "&zone=" + z.id + "&vehicle=" + v.id);
            }).join("") + "</tr>";
        }).join("");
        return '<table class="table"><thead><tr>' + head + "</tr></thead><tbody>" + rows + "</tbody></table>";
    }

    function routeText(b) {
        var a = Data.airport(b.airportId);
        var code = a ? a.code : "";
        return b.direction === "Route"
            ? App.place(b) + " → " + b.toAddress
            : b.direction === "Tour"
            ? App.place(b) + " → " + t(Data.tour(b.tourId).nameKey)
            : b.direction === "Arrival" ? code + " → " + App.place(b) : App.place(b) + " → " + code;
    }

    // Booking table; link(b) gives the row's details URL
    function bookingTable(list, link) {
        if (!list.length) {
            return '<div class="empty" data-i18n="noBookings"></div>';
        }
        var rows = list.map(function (b) {
            var href = link(b);
            return '<tr data-href="' + href + '">' +
                '<td><a class="strong-link" href="' + href + '">' + esc(b.code) + "</a></td>" +
                '<td class="nowrap">' + App.fmtDateTime(b.pickupTime) + "</td>" +
                "<td>" + App.dirLabel(b.direction) + "</td>" +
                '<td><span class="route-inline">' + esc(routeText(b)) + "</span>" +
                (b.flightNumber ? '<small class="muted">' + esc(b.flightNumber) + "</small>" : "") + "</td>" +
                '<td class="num">' + b.passengers + "</td>" +
                "<td>" + esc(t(Data.vehicle(b.vehicleId).nameKey)) +
                (b.driverName ? '<small class="muted">' + esc(b.driverName) + "</small>" : "") + "</td>" +
                "<td>" + esc(b.customerName) + "</td>" +
                '<td class="num nowrap">' + App.price(b.price) +
                (b.payment === "Card" ? "<br>" + App.paymentBadge(b.paymentStatus) : "") + "</td>" +
                "<td>" + App.statusBadge(b.status) + "</td></tr>";
        }).join("");
        return '<div class="table-wrap"><table class="table table-hover"><thead><tr>' +
            '<th data-i18n="bookingCode"></th><th data-i18n="dateTime"></th><th data-i18n="direction"></th><th data-i18n="route"></th>' +
            '<th class="num" data-i18n="passengersShort"></th><th data-i18n="vehicle"></th><th data-i18n="customer"></th>' +
            '<th class="num" data-i18n="price"></th><th data-i18n="status"></th>' +
            "</tr></thead><tbody>" + rows + "</tbody></table></div>";
    }

    function adminLink(b) {
        return "/admin/bookings/" + encodeURIComponent(b.code);
    }

    function activeBadge(on) {
        return '<span class="badge ' + (on ? "badge-confirmed" : "badge-cancelled") + '" data-i18n="' + (on ? "active" : "inactive") + '"></span>';
    }

    function sameDay(a, b) {
        return a.getFullYear() === b.getFullYear() && a.getMonth() === b.getMonth() && a.getDate() === b.getDate();
    }

    // <select data-selected="3"> filled with translated names
    function fillSelect(id, list, text) {
        var select = el(id);
        if (select) {
            select.innerHTML = selectOptions(list, select.getAttribute("data-selected"), text);
        }
    }

    function confirmLead(b) {
        var lead = el("confirmLead");
        if (lead) {
            lead.textContent = t("bookingReceivedLead", b.email);
        }
    }

    var pages = {
        // ---------- Public ----------
        home: function () {
            el("qAirport").innerHTML = selectOptions(Data.airports, Data.airports[0] && Data.airports[0].id, airportName);
            el("qHotel").innerHTML = '<option value="" data-i18n="selectHotel"></option>' +
                selectOptions(Data.hotels, "", function (h) { return h.name; }) +
                '<option value="0" data-i18n="otherAddress"></option>' +
                '<option value="map" data-i18n="pickOnMap"></option>';

            // "Pick on map": the point, its zone and address go to /booking with the form
            var form = document.querySelector(".quick-form");
            var picker = MapPicker.attach(el("qMap"), {
                onPick: function (point) {
                    form.elements.Lat.value = point.lat.toFixed(6);
                    form.elements.Lng.value = point.lng.toFixed(6);
                    form.elements.ZoneId.value = point.zoneId;
                    form.elements.Address.value = point.address;
                },
                onAddress: function (address) {
                    form.elements.Address.value = address;
                }
            });
            // "Any route" tab: A (from) and B (to) go to /booking as From*/To* fields
            var routePicker = MapPicker.attachRoute(el("qRoute"), {
                onChange: function (r) {
                    ["from", "to"].forEach(function (name) {
                        var prefix = name === "from" ? "From" : "To";
                        var point = r[name];
                        form.elements[prefix + "Lat"].value = point ? point.lat.toFixed(6) : "";
                        form.elements[prefix + "Lng"].value = point ? point.lng.toFixed(6) : "";
                        form.elements[prefix + "Address"].value = point ? point.address : "";
                    });
                    form.elements.DistanceKm.value = r.km || "";
                }
            });

            // Shows a block and enables its fields, or hides it and disables them (disabled fields are not sent)
            function toggle(id, show) {
                var block = el(id);
                block.hidden = !show;
                block.querySelectorAll("input, select").forEach(function (f) {
                    f.disabled = !show;
                });
            }

            function direction() {
                return form.querySelector('input[name="Direction"]:checked').value;
            }

            function syncQuickForm() {
                var mode = direction();
                var route = mode === "Route";
                var onMap = !route && el("qHotel").value === "map";
                toggle("qAirportField", mode === "Arrival" || mode === "Departure");
                toggle("qHotelField", !route);
                toggle("qTourField", mode === "Tour");
                toggle("qMapField", onMap);
                toggle("qRouteField", route);
                if (onMap) {
                    picker.show();
                }
                if (route) {
                    routePicker.show();
                }
            }

            form.addEventListener("change", function (e) {
                if (e.target.name === "Direction" || e.target === el("qHotel")) {
                    syncQuickForm();
                }
            });
            form.addEventListener("submit", function (e) {
                if (direction() === "Route" && !routePicker.isComplete()) {
                    e.preventDefault();
                    routePicker.showError();
                } else if (direction() !== "Route" && el("qHotel").value === "map" && !picker.hasPoint()) {
                    e.preventDefault();
                    picker.showError();
                }
            });
            el("qDate").value = App.ymd(new Date(Date.now() + 86400000));
            el("qDate").min = App.ymd(new Date());
            el("qFrom").textContent = fromText(minPrice(Data.tariffs));

            el("fleet").innerHTML = Data.vehicles.map(function (v) {
                return '<div class="card fleet-card">' +
                    '<span class="vehicle-icon vehicle-' + v.icon + '">' + App.vehicleIcon(v.icon) + "</span>" +
                    '<h3 data-i18n="' + v.nameKey + '"></h3>' +
                    '<p class="muted" data-i18n="' + v.descKey + '"></p>' +
                    '<div class="vehicle-meta"><span>' + esc(t("upToPassengers", v.passengers)) + "</span><span>" + esc(t("upToLuggage", v.luggage)) + "</span></div>" +
                    '<strong class="fleet-price">' + esc(fromText(minPrice(Data.tariffs.filter(function (x) { return x.vehicleId === v.id; })))) + "</strong>" +
                    "</div>";
            }).join("");

            el("tours").innerHTML = Data.tours.map(function (tour) {
                return '<a class="zone-card" href="/booking?Direction=Tour&TourId=' + tour.id + '">' +
                    '<span class="zone-name" data-i18n="' + tour.nameKey + '"></span>' +
                    '<span class="zone-price">' + esc(fromText(minPrice(Data.tourPrices.filter(function (x) { return x.tourId === tour.id; })))) + "</span></a>";
            }).join("");

            el("qTour").innerHTML = selectOptions(Data.tours, Data.tours[0] && Data.tours[0].id, function (x) { return t(x.nameKey); });
            syncQuickForm();

            el("zones").innerHTML = Data.zones.map(function (z) {
                return '<a class="zone-card" href="/booking?HotelId=0&ZoneId=' + z.id + '">' +
                    '<span class="zone-name" data-i18n="' + z.nameKey + '"></span>' +
                    '<span class="zone-price">' + esc(fromText(minPrice(Data.tariffs.filter(function (x) { return x.zoneId === z.id; })))) + "</span></a>";
            }).join("");
        },

        prices: function () {
            var tab = tabFromQuery();
            airportTabs("airportTabs", tab, "/prices");
            el("pricesTable").innerHTML = tariffTable(tab, false);
            el("tourNote").hidden = tab !== "tours";
            el("bookLink").href = tab === "tours" ? "/booking?Direction=Tour" : "/booking?AirportId=" + tab;
        },

        // Customer's booking: details, pay, cancel
        bookingShow: function () {
            var b = Data.booking;
            App.setTitle(t("booking") + " " + b.code);
            confirmLead(b);
            el("details").innerHTML = App.renderDetails(b);
            // A card booking was just made: go straight to the payment page
            var payForm = el("payForm");
            if (payForm && window.ServerData.autopay) {
                payForm.submit();
            }
        },

        account: function () {
            el("accountTable").innerHTML = bookingTable(Data.bookings, function (b) {
                return "/bookings/" + encodeURIComponent(b.code);
            });
        },

        fakePayment: function () {
            var amount = el("fakeAmount");
            amount.textContent = App.price(Number(amount.getAttribute("data-amount")));
        },

        // ---------- Admin ----------
        dashboard: function () {
            var today = new Date();
            var tomorrow = new Date(Date.now() + 86400000);
            var todayList = Data.bookings.filter(function (b) { return sameDay(b.pickupTime, today); });
            var tomorrowList = Data.bookings.filter(function (b) { return sameDay(b.pickupTime, tomorrow); });
            var stats = Data.stats || {};

            el("statToday").textContent = todayList.length;
            el("statTodayDate").textContent = App.fmtDate(today);
            el("statTomorrow").textContent = tomorrowList.length;
            el("statTomorrowDate").textContent = App.fmtDate(tomorrow);
            el("statNew").textContent = stats.newCount || 0;
            el("statRevenue").textContent = App.price(stats.monthRevenue || 0);
            el("statMonth").textContent = App.monthYear(today);
            el("todayTable").innerHTML = bookingTable(todayList, adminLink);
            el("tomorrowTable").innerHTML = bookingTable(tomorrowList, adminLink);
            el("todayAll").href = "/admin/bookings?from=" + App.ymd(today) + "&to=" + App.ymd(today);
            el("tomorrowAll").href = "/admin/bookings?from=" + App.ymd(tomorrow) + "&to=" + App.ymd(tomorrow);
        },

        // The list is already filtered by the server; here only the filter fields are filled
        bookings: function () {
            var p = App.params();
            el("fStatus").innerHTML = '<option value="" data-i18n="allStatuses"></option>' + Data.statuses.map(function (s) {
                return '<option value="' + s + '"' + (p.status === s ? " selected" : "") + ' data-i18n="status_' + s + '"></option>';
            }).join("");
            el("fFrom").value = p.from || "";
            el("fTo").value = p.to || "";
            el("fSearch").value = p.q || "";
            el("foundCount").textContent = t("foundCount", Data.bookings.length);
            el("bookingsTable").innerHTML = bookingTable(Data.bookings, adminLink);
        },

        adminBooking: function () {
            var b = Data.booking;
            App.setTitle(t("booking") + " " + b.code);
            el("details").innerHTML = App.renderDetails(b);
            el("status").innerHTML = Data.statuses.map(function (s) {
                return '<option value="' + s + '"' + (b.status === s ? " selected" : "") + ' data-i18n="status_' + s + '"></option>';
            }).join("");
            el("driver").innerHTML = '<option value="" data-i18n="noDriver"></option>' +
                selectOptions(Data.drivers, b.driverId, function (d) { return d.name; });
            el("customerName").textContent = b.customerName;
            el("customerPhone").textContent = b.phone;
            el("customerPhone").href = "tel:" + b.phone.replace(/\s/g, "");
            el("customerEmail").textContent = b.email;
            el("customerEmail").href = "mailto:" + b.email;
            el("metaSource").textContent = t("source_" + b.source);
            el("metaCreated").textContent = b.createdAt ? App.fmtDateTime(b.createdAt) : "—";
            el("metaPayment").innerHTML = t("payment_" + b.payment) + (b.payment === "Card" ? " · " + App.paymentBadge(b.paymentStatus) : "");
        },

        zones: function () {
            el("zonesBody").innerHTML = Data.zones.map(function (z) {
                return "<tr><td>" + z.id + "</td><td><strong>" + esc(t(z.nameKey)) + '</strong><br><small class="muted">' +
                    esc(z.lat + ", " + z.lng + " · " + t("kmValue", z.radius)) + "</small></td><td>" + activeBadge(z.active) + "</td>" +
                    '<td class="actions"><a class="btn btn-ghost btn-sm" href="/admin/zones/' + z.id + '/edit" data-i18n="edit"></a></td></tr>';
            }).join("");
        },

        tariffs: function () {
            var tab = tabFromQuery();
            airportTabs("airportTabs", tab, "/admin/tariffs");
            el("tariffTable").innerHTML = tariffTable(tab, true);
        },

        // Price of an airport transfer (airport + zone + car) or of a tour (tour + car)
        tariff: function () {
            fillSelect("airport", Data.airports, airportName);
            fillSelect("zone", Data.zones, function (z) { return t(z.nameKey); });
            fillSelect("tourSelect", Data.tours, function (x) { return t(x.nameKey); });
            fillSelect("vehicle", Data.vehicles, function (v) { return t(v.nameKey); });
            el("priceLabel").textContent = t("price") + " (" + t("currencyAmd") + ")";
        },

        vehicles: function () {
            el("vehiclesBody").innerHTML = Data.vehicles.map(function (v) {
                return '<tr><td><span class="vehicle-icon vehicle-icon-sm vehicle-' + v.icon + '">' + App.vehicleIcon(v.icon) + "</span></td>" +
                    "<td><strong>" + esc(t(v.nameKey)) + '</strong><br><small class="muted">' + esc(t(v.descKey)) + "</small></td>" +
                    '<td class="num">' + v.passengers + '</td><td class="num">' + v.luggage + '</td><td class="num">× ' + v.factor + "</td>" +
                    "<td>" + activeBadge(v.active) + "</td>" +
                    '<td class="actions"><a class="btn btn-ghost btn-sm" href="/admin/vehicles/' + v.id + '/edit" data-i18n="edit"></a></td></tr>';
            }).join("");
        },

        hotels: function () {
            el("hotelsBody").innerHTML = Data.hotels.map(function (h) {
                return "<tr><td><strong>" + esc(h.name) + '</strong><br><small class="muted">' + esc(h.email) + "</small></td>" +
                    "<td>" + esc(t(Data.zone(h.zoneId).nameKey)) + "</td><td>" + esc(h.address) + "</td>" +
                    '<td class="nowrap stars">' + App.stars(h.stars) + "</td>" +
                    "<td>" + (h.partner ? '<span class="badge badge-confirmed" data-i18n="partner"></span>' : '<span class="muted">—</span>') + "</td>" +
                    '<td class="actions"><a class="btn btn-ghost btn-sm" href="/admin/hotels/' + h.id + '/edit" data-i18n="edit"></a></td></tr>';
            }).join("");
        },

        toursList: function () {
            el("toursBody").innerHTML = Data.tours.map(function (x) {
                return "<tr><td>" + x.id + "</td><td><strong>" + esc(t(x.nameKey)) + "</strong></td><td>" + activeBadge(x.active) + "</td>" +
                    '<td class="actions"><a class="btn btn-ghost btn-sm" href="/admin/tours/' + x.id + '/edit" data-i18n="edit"></a></td></tr>';
            }).join("");
        },

        // Edit forms are rendered by the server; only the zone select needs translated names
        adminForm: function () {
            fillSelect("zone", Data.zones, function (z) { return t(z.nameKey); });
        },

        // Hotel select only matters for partner users
        userForm: function () {
            var role = document.querySelector("[data-role-select]");
            var field = document.querySelector("[data-hotel-field]");
            var sync = function () {
                field.hidden = role.value !== "partner";
            };
            role.addEventListener("change", sync);
            sync();
        },

        // ---------- Driver ----------
        driverTrips: function () {
            var open = Data.bookings.filter(function (b) { return ["New", "Confirmed", "InProgress"].indexOf(b.status) >= 0; });
            var done = Data.bookings.filter(function (b) { return open.indexOf(b) < 0; });
            var action = function (b) {
                var next = b.status === "InProgress" ? "Completed" : "InProgress";
                return '<form method="post" action="/driver/trips/' + encodeURIComponent(b.code) + '/status">' + App.csrfField() +
                    '<input type="hidden" name="status" value="' + next + '">' +
                    '<button type="submit" class="btn btn-sm ' + (next === "Completed" ? "btn-accent" : "btn-primary") + '" data-i18n="' +
                    (next === "Completed" ? "completeTrip" : "startTrip") + '"></button></form>';
            };
            var cards = function (list, withActions) {
                if (!list.length) {
                    return '<div class="empty" data-i18n="noTrips"></div>';
                }
                return '<div class="trip-list">' + list.map(function (b) {
                    return '<article class="trip-card">' +
                        '<div class="trip-head"><strong>' + App.fmtDateTime(b.pickupTime) + "</strong> " + App.dirLabel(b.direction) + " " + App.statusBadge(b.status) + "</div>" +
                        '<div class="trip-route">' + esc(routeText(b)) + "</div>" +
                        '<div class="muted small">' + esc(b.address || "") + (b.flightNumber ? " · " + esc(b.flightNumber) : "") + "</div>" +
                        '<div class="trip-meta"><span>' + esc(b.customerName) + '</span> <a href="tel:' + esc(b.phone.replace(/\s/g, "")) + '">' + esc(b.phone) + "</a>" +
                        " · " + esc(t("passengers")) + ": " + b.passengers + " · " + esc(t(Data.vehicle(b.vehicleId).nameKey)) +
                        (b.carPlate ? " · " + esc(b.carPlate) : "") + "</div>" +
                        (b.comment ? '<div class="small">' + esc(b.comment) + "</div>" : "") +
                        '<div class="trip-meta">' + esc(t("payment_" + b.payment)) + (b.payment === "Card" ? " " + App.paymentBadge(b.paymentStatus) : " · " + App.price(b.price)) + "</div>" +
                        (withActions ? '<div class="trip-actions">' + action(b) + "</div>" : "") +
                        "</article>";
                }).join("") + "</div>";
            };
            el("tripsUpcoming").innerHTML = cards(open, true);
            el("tripsDone").innerHTML = cards(done, false);
        },

        // ---------- Partner ----------
        partnerList: function () {
            var h = Data.hotel(Data.user && Data.user.hotelId) || { name: "", address: "" };
            var list = Data.bookings;
            var now = new Date();
            now.setHours(0, 0, 0, 0);

            el("hotelName").textContent = h.name;
            el("hotelAddress").textContent = h.address;
            el("totalCount").textContent = list.length;
            el("upcomingCount").textContent = list.filter(function (b) { return b.pickupTime >= now && b.status !== "Cancelled"; }).length;

            if (!list.length) {
                el("partnerTable").innerHTML = '<div class="empty" data-i18n="noBookings"></div>';
                return;
            }
            el("partnerTable").innerHTML = '<div class="table-wrap"><table class="table table-hover"><thead><tr>' +
                '<th data-i18n="bookingCode"></th><th data-i18n="dateTime"></th><th data-i18n="direction"></th><th data-i18n="guest"></th>' +
                '<th class="num" data-i18n="passengersShort"></th><th data-i18n="vehicle"></th><th class="num" data-i18n="price"></th><th data-i18n="status"></th>' +
                "</tr></thead><tbody>" + list.map(function (b) {
                    var href = "/partner/bookings/" + encodeURIComponent(b.code);
                    return '<tr data-href="' + href + '"><td><a class="strong-link" href="' + href + '">' + esc(b.code) + '</a></td><td class="nowrap">' + App.fmtDateTime(b.pickupTime) + "</td>" +
                        "<td>" + App.dirLabel(b.direction) + "</td>" +
                        "<td>" + esc(b.customerName) + '<br><small class="muted">' + esc(b.phone) + "</small></td>" +
                        '<td class="num">' + b.passengers + "</td><td>" + esc(t(Data.vehicle(b.vehicleId).nameKey)) + "</td>" +
                        '<td class="num nowrap">' + App.price(b.price) + "</td><td>" + App.statusBadge(b.status) + "</td></tr>";
                }).join("") + "</tbody></table></div>";
        },

        partnerConfirmation: function () {
            var b = Data.booking;
            App.setTitle(t("booking") + " " + b.code);
            var lead = el("confirmLead");
            if (lead) {
                lead.textContent = t("partnerBookingLead", b.customerName);
            }
            el("details").innerHTML = App.renderDetails(b);
        }
    };

    App.ready(function () {
        var name = document.body.getAttribute("data-page");
        if (pages[name]) {
            pages[name]();
        }
    });
})();
