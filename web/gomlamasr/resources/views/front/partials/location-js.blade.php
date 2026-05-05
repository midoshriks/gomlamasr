@push('scripts')
    <script>
        function setCookie(name, value, days = 30) {
            let expires = "";
            if (days) {
                let date = new Date();
                date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
                expires = "; expires=" + date.toUTCString();
            }
            document.cookie = `${name}=${value}${expires}; path=/; SameSite=Lax`;
        }


        function getCookie(name) {
            let nameEQ = name + "=";
            let ca = document.cookie.split(';');
            for (let i = 0; i < ca.length; i++) {
                let c = ca[i];
                while (c.charAt(0) === ' ') c = c.substring(1, c.length);
                if (c.indexOf(nameEQ) === 0) return c.substring(nameEQ.length, c.length);
            }
            return null;
        }

        // Utility to clear one cookie
        function clearCookie(name) {
            document.cookie = name + "=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
        }

        $(function() {
            const data = @json($states_array);


            const stateId = getCookie("state_id");
            const cityId = getCookie("city_id");
            const areaId = getCookie("area_id");

            if (stateId) {
                let state = data.find(s => s.id == stateId);
                if (state) {
                    let btnText = state.name;
                    if (cityId) {
                        let city = state.cities.find(c => c.id == cityId);
                        if (city) {
                            btnText += ` ← ${city.name}`;
                            if (areaId) {
                                let area = city.areas.find(a => a.id == areaId);
                                if (area) {
                                    btnText += ` ← ${area.name}`;
                                }
                            }
                        }
                    }
                    $("#mainBtn").text(btnText);
                }
            }

            const dropdown = $("#dropdown");
            const mainBtn = $("#mainBtn");
            const slider = $(".slider");

            const stateList = $("#stateList");
            const cityList = $("#cityList");
            const areaList = $("#townList"); // renamed for clarity

            // Data

            let selectedStateId = null;
            let selectedCityId = null;
            let selectedAreaId = null;
            let selectedType = null;
            let currentLevel = 0; // 0=States, 1=Cities, 2=Areas

            // Show dropdown
            mainBtn.click(function() {
                dropdown.toggleClass("hidden");
                currentLevel = 0;
                updateSlider();
                renderStates();
            });

            // Render states
            function renderStates() {
                stateList.empty();

                // Clear Selection item
                $("<li>")
                    .text("كل المحافظات")
                    .css({
                        color: "red",
                        cursor: "pointer"
                    })
                    .click(function() {
                        clearCookie("state_id");
                        clearCookie("city_id"); // also clear deeper levels
                        clearCookie("area_id");
                        clearCookie("selected_type");
                        dropdown.addClass("hidden");
                        window.location.reload();
                    })
                    .appendTo(stateList);

                Object.entries(data).forEach(function([index, state]) {
                    let li = $("<li>").attr("data-type", 'state').attr("data-id", state.id);
                    let span = $("<span>").text(state.name);
                    if (Object.keys(state.cities).length > 0) {
                        $("<i>").addClass("fa fa-angle-left").css({
                            "float": "left"
                        }).appendTo(span);
                    }

                    li.append(span).click(function() {
                        selectedStateId = state.id;
                        selectedType = 'state';
                        setCookie("state_id", selectedStateId);
                        setCookie("selected_type", selectedType);
                        document.cookie =
                            `XSRF-TOKEN=${$('meta[name="csrf-token"]').attr('content')}; path=/; SameSite=Lax`;
                        if (Object.keys(state.cities).length > 0) {
                            renderCities(index);
                            nextLevel();
                        } else {
                            mainBtn.text(state.name);
                            dropdown.addClass("hidden");
                            window.location.reload();
                        }
                    });

                    stateList.append(li);
                });
            }

            // Render cities
            function renderCities(stateIdx) {

                cityList.empty();
                // Clear Selection item
                $("<li>")
                    .text("كل البلاد")
                    .css({
                        color: "red",
                        cursor: "pointer"
                    })
                    .click(function() {
                        clearCookie("city_id"); // also clear deeper levels
                        clearCookie("area_id");
                        dropdown.addClass("hidden");
                        window.location.reload();
                    })
                    .appendTo(cityList);

                Object.entries(data[stateIdx]['cities']).forEach(function([index, city]) {
                    let li = $("<li>").attr("data-type", 'city').attr("data-id", city.id);
                    let span = $("<span>").text(city.name);
                    if (city.areas.length > 0) {
                        $("<i>").addClass("fa fa-angle-left").css({
                            "float": "left"
                        }).appendTo(span);
                    }
                    li.append(span).click(function() {
                        selectedType = 'city';
                        selectedCityId = city.id;
                        setCookie("city_id", selectedCityId);
                        setCookie("selected_type", selectedType);
                        if (city.areas.length > 0) {
                            renderAreas(stateIdx, index);
                            nextLevel();
                        } else {
                            mainBtn.text(`${data[stateIdx].name} ← ${city.name}`);
                            dropdown.addClass("hidden");
                            window.location.reload();

                        }
                    });

                    cityList.append(li);
                });
            }

            // Render areas
            function renderAreas(stateIdx, cityIdx) {
                areaList.empty();
                // Clear Selection item
                $("<li>")
                    .text("كل المناطق")
                    .css({
                        color: "red",
                        cursor: "pointer"
                    })
                    .click(function() {
                        clearCookie("area_id");
                        dropdown.addClass("hidden");
                            window.location.reload();

                    })
                    .appendTo(areaList);
                data[stateIdx]['cities'][cityIdx]['areas'].forEach(function(area) {
                    $("<li>")
                        .attr("data-type", 'area')
                        .attr("data-id", area.id)
                        .text(area.name)
                        .click(function() {
                            selectedAreaId = area.id;
                            selectedType = 'area';
                            setCookie("area_id", selectedAreaId);
                            setCookie("selected_type", selectedType);
                            mainBtn.text(
                                `${data[stateIdx].name} ← ${data[stateIdx]['cities'][cityIdx].name} ← ${area.name}`
                            );
                            dropdown.addClass("hidden");
                            window.location.reload();
                        })
                        .appendTo(areaList);

                });
            }

            // Move to next level
            function nextLevel() {
                currentLevel++;
                updateSlider();
            }

            // Update slider (RTL)
            function updateSlider() {
                slider.css("transform", `translateX(${currentLevel * 100}%)`);
            }

            // Back button
            $(".backBtn").click(function() {
                if (currentLevel > 0) {
                    currentLevel--;
                    updateSlider();
                }
            });
        });
    </script>
@endpush