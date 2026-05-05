@if (get_user() && get_user()->areas_active)
    <div class="col-lg-3 col-md-12">
        <div class="dropdown-wrapper areas-active">
            <button id="mainBtn">اختر المنطقة</button>
            <div id="dropdown" class="hidden">
                <div class="slider">
                    <!-- Level 2: States -->
                    <div class="level" id="level2">
                        <div class="backBtnStyle" data-back="2">اختر المحافظة</div>
                        <ul id="stateList"></ul>
                    </div>

                    <!-- Level 3: Cities -->
                    <div class="level" id="level3">
                        <button class="backBtn backBtnStyle"><i class="fa fa-arrow-right"></i> اختر البلد </button>
                        <ul id="cityList"></ul>
                    </div>

                    <!-- Level 4: Towns -->
                    <div class="level" id="level4">
                        <button class="backBtn backBtnStyle"><i class="fa fa-arrow-right"></i> اختر المنطقة </button>
                        <ul id="townList"></ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif