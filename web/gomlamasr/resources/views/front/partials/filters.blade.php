<aside class="col-lg-3" id="sidebar_fixed">
    <form action="" method="GET" id="filter_form">
        @if(request()->has('term'))
           <input type="hidden" value="{{request()->term}}" name="term">
        @endif
        <div class="filter_col">
            <div class="inner_bt"><a href="#" class="open_filters"><i class="ti-close"></i></a></div>
            @if(isset($category)&&count($category->subcategories))            
            <div class="filter_type version_2">
            <h4><a href="#filter_1" data-toggle="collapse" class="opened">{{__('Subcategories')}}</a></h4>
                <div class="collapse show" id="filter_1">
                    <ul>
                        @foreach($category->subcategories as $subcategory)
                        <li class="category_filter">
                            <label class="container_check">
                                <span>{{$subcategory->name}}</span>
                                <input type="checkbox" name="categories[]" value="{{$subcategory['id']}}">
                                <span class="checkmark"></span>
                            </label>
                        </li>
                        @endforeach
                    </ul>
                </div>
                <!-- /filter_type -->
            </div>
            @endif

            @if(isset($filter_categories)&&count($filter_categories))            
            <div class="filter_type version_2">
            <h4><a href="#filter_1" data-toggle="collapse" class="opened">{{__('Categories')}}</a></h4>
                <div class="collapse show" id="filter_1">
                    <ul>
                        @foreach($filter_categories as $category)
                        <li class="category_filter">
                            <label class="container_check">
                                <span>{{$category->name}}</span> 
                                <input type="checkbox" name="categories[]" value="{{$category['id']}}">
                                <span class="checkmark"></span>
                            </label>
                        </li>
                        @endforeach
                    </ul>
                </div>
                <!-- /filter_type -->
            </div>
            @endif

            @if(isset($filter_brands)&&count($filter_brands))
            <!-- /filter_type -->
            <div class="filter_type version_2">
                <h4><a href="#filter_3" data-toggle="collapse" class="opened">{{__('Brands')}}</a></h4>
                <div class="collapse @if(request()->has('brands')) show @endif" id="filter_3">
                    <ul>
                        @foreach($filter_brands as $brand)
                            <li class="brand_filter">
                                <label class="container_check">
                                    <span>{{$brand['name']}}</span>
                                    <input type="checkbox" name="brands[]" value="{{$brand['id']}}">
                                    <span class="checkmark"></span>
                                </label>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif
            <!-- /filter_type -->
            <div class="filter_type version_2">
                <h4><a href="#filter_4" data-toggle="collapse" class="opened">{{__('Price')}}</a></h4>
                <div class="collapse @if(request()->has('prices')) show @endif" id="filter_4">
                    <ul>
                        <li class="price_filter">
                            <label class="container_check">
                                <span>{{formated_price(0)}} — {{formated_price(50)}}</span>
                                <input type="checkbox" name="prices[]" value="0-50">
                                <span class="checkmark"></span>
                            </label>
                        </li>
                        <li class="price_filter">
                            <label class="container_check">
                                <span>{{formated_price(50)}} — {{formated_price(100)}}</span>
                                <input type="checkbox" name="prices[]" value="50-100">
                                <span class="checkmark"></span>
                            </label>
                        </li>
                        <li class="price_filter">
                            <label class="container_check">
                                <span>{{formated_price(100)}} — {{formated_price(150)}}</span>
                                <input type="checkbox" name="prices[]" value="100-150">
                                <span class="checkmark"></span>
                            </label>
                        </li>
                        <li class="price_filter">
                            <label class="container_check">
                                <span>{{formated_price(150)}} — {{formated_price(200)}}</span>
                                <input type="checkbox" name="prices[]" value="150-200">
                                <span class="checkmark"></span>
                            </label>
                        </li>
                    </ul>
                </div>
            </div>
            <!-- /filter_type -->
            <div class="buttons">
                {{-- <a style="cursor:pointer" class="btn_1" onclick="document.getElementById('filter_form').submit()">{{__('Filter')}}</a>  --}}
                <input class="btn_1"  type="submit" value="{{__('Filter')}}">
                <a style="cursor:pointer" class="btn_1 gray reset_filter">{{__('Reset')}}</a>
            </div>
        </div>
    </form>
</aside>