import 'package:flutter/cupertino.dart';
import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:gomlamasr/domain/FavoriteStoresViewModel.dart';
// import 'package:gomlamasr/constants/assets.dart';
import 'package:gomlamasr/domain/productViewModel.dart';
import 'package:gomlamasr/domain/storeViewModel.dart';
import 'package:gomlamasr/models/dto/customer_dto.dart';
// import 'package:gomlamasr/domain/storeViewModel.dart';
// import 'package:gomlamasr/domain/storeViewModel.dart';
// import 'package:gomlamasr/models/dto/product.dart';
import 'package:gomlamasr/models/source/local/customer_local_storage.dart';
import 'package:gomlamasr/views/common_widgets/appBar.dart';
import 'package:gomlamasr/views/common_widgets/location_filter_chip.dart';
import 'common_widgets/app/store_banners_section.dart';
import 'package:gomlamasr/views/home.dart';
// import 'package:url_launcher/url_launcher.dart';
// import 'common_widgets/carousel.dart';
import 'package:get/get.dart';
import 'common_widgets/categories_view.dart';
import 'common_widgets/horizontal_product_list.dart';
import 'common_widgets/see_all_view.dart';

import 'package:gomlamasr/domain/categorieViewModel.dart';
import 'package:gomlamasr/models/dto/categorie.dart';
import 'package:gomlamasr/utils/myStates.dart';

class DashboardScreen extends StatefulWidget {
  DashboardScreen({Key? key}) : super(key: key);

  @override
  State<DashboardScreen> createState() => _DashboardScreenState();
}

class _DashboardScreenState extends State<DashboardScreen>
    with AutomaticKeepAliveClientMixin {
  final CategorieViewModel categorieViewModel = Get.find<CategorieViewModel>();
  final ProductViewModel productViewModel = Get.find<ProductViewModel>();
  // final customer = Get.find<CustomerLocalStorage>().getCustomer();
  CustomerDto? _customer;

  // Product Search api
  final TextEditingController _searchController = TextEditingController();
  OverlayEntry? _searchOverlay;
  final LayerLink _layerLink = LayerLink();

  // Product Search api
  void _showSearchOverlay() {
    if (_searchOverlay != null) return;
    _searchOverlay = OverlayEntry(
      builder: (context) {
        return Positioned(
          width: MediaQuery.of(context).size.width - 32,
          child: CompositedTransformFollower(
            link: _layerLink,
            offset: const Offset(0, 60),
            child: Material(
              elevation: 8,
              borderRadius: BorderRadius.circular(8),
              child: Obx(() {
                final products = productViewModel.filteredProductList;

                return Container(
                  constraints: const BoxConstraints(maxHeight: 300),
                  decoration: BoxDecoration(
                    color: Colors.white,
                    borderRadius: BorderRadius.circular(8),
                  ),
                  child: products.isEmpty
                      ? const Padding(
                          padding: EdgeInsets.all(16),
                          child: Text("No products found"),
                        )
                      : ListView.builder(
                          shrinkWrap: true,
                          itemCount: products.length,
                          itemBuilder: (context, index) {
                            final product = products[index];
                            return ListTile(
                              dense: true,
                              title: Text(product.productname ?? ''),
                              onTap: () {
                                _removeSearchOverlay();
                                _searchController.clear();
                                productViewModel.isSearching.value = false;
                                Get.toNamed("/details", arguments: product);
                              },
                            );
                          },
                        ),
                );
              }),
            ),
          ),
        );
      },
    );

    Overlay.of(context).insert(_searchOverlay!);
  }

  // Product Search api
  void _removeSearchOverlay() {
    _searchOverlay?.remove();
    _searchOverlay = null;
  }

  int selectedCategoryIndex = 0;
  int selectedCategoryInde = Get.arguments != null &&
          (Get.arguments as Map<String, dynamic>).containsKey('selectedIndex')
      ? (Get.arguments as Map<String, dynamic>)['selectedIndex'] as int
      : 0;

  DateTime? _lastBackPressed; // لإدارة الضغط مرتين للخروج

  @override
  bool get wantKeepAlive => true;

  @override
  void initState() {
    super.initState();
    // WidgetsBinding.instance.addPostFrameCallback((_) {
    //   categorieViewModel.getAllCategories();
    // });
    // _customer =
    //     Get.find<CustomerLocalStorage>().getCustomer(); // ← السطر الجديد بس
    // WidgetsBinding.instance.addPostFrameCallback((_) {
    //   categorieViewModel.getAllCategories();
    //   productViewModel.getAllProductList(1);
    // });
    _customer = Get.find<CustomerLocalStorage>().getCustomer();
  }

  @override
  void dispose() {
    _removeSearchOverlay();
    _searchController.dispose();
    super.dispose();
  }

  // ✅ أضف الدالة دي كاملة
  Future<void> _onRefresh() async {
    // 1. reload customer من الـ local storage
    setState(() {
      _customer = Get.find<CustomerLocalStorage>().getCustomer();
    });

    // 2. refresh store + banners
    if (Get.isRegistered<FavoriteStoresViewModel>()) {
      await Get.find<FavoriteStoresViewModel>().refreshStore();
    }
    // 3. refresh categories
    await categorieViewModel.refreshCategories();

    // 4. refresh products
    await productViewModel.refreshProducts();
  }

  @override
  Widget build(BuildContext context) {
    super.build(context);

    return WillPopScope(
      onWillPop: () async {
        final now = DateTime.now();
        if (_lastBackPressed == null ||
            now.difference(_lastBackPressed!) > const Duration(seconds: 2)) {
          _lastBackPressed = now;
          Get.snackbar(
            "الخروج",
            "اضغط مرة أخرى للخروج",
            snackPosition: SnackPosition.BOTTOM,
            backgroundColor: Colors.black87,
            colorText: Colors.white,
            margin: const EdgeInsets.all(16),
            duration: const Duration(seconds: 2),
          );
          return false; // لا يغلق التطبيق الآن
        }
        return true; // يغلق التطبيق عند الضغط الثاني
      },
      child: AnnotatedRegion<SystemUiOverlayStyle>(
        value: SystemUiOverlayStyle(
          statusBarColor: Get.theme.primaryColor, // لون الـ StatusBar
          statusBarIconBrightness: Brightness.light, // أيقونات بيضاء
        ),
        child: SafeArea(
          child: Scaffold(
            backgroundColor: Get.theme.colorScheme.onBackground,
            appBar: MyAppBar(),
            body: RefreshIndicator(
              onRefresh: _onRefresh,
              color: Get.theme.primaryColor,
              child: SingleChildScrollView(
                keyboardDismissBehavior:
                    ScrollViewKeyboardDismissBehavior.onDrag,
                child: Column(
                  children: [
                    // Product Search api
                    Padding(
                      padding: const EdgeInsets.all(16),
                      child: CompositedTransformTarget(
                        link: _layerLink,
                        child: TextField(
                          controller: _searchController,
                          onChanged: (query) {
                            if (query.isEmpty) {
                              _removeSearchOverlay();
                              return;
                            }

                            productViewModel.searchFromApi(term: query);
                            _showSearchOverlay();
                          },
                          textAlignVertical: TextAlignVertical.center,
                          decoration: InputDecoration(
                            filled: true,
                            fillColor: Colors.white,
                            border: OutlineInputBorder(
                              borderRadius: BorderRadius.circular(8),
                            ),
                            prefixIcon: const Icon(Icons.search,
                                color: Color(0xff2382AA)),
                            hintText: "What_are_u_looking_for".tr + '!',
                          ),
                        ),
                      ),
                    ),

                    // ✅ أضف هنا مباشرة:
                    LocationFilterChipRow(
                      onFilterChanged: () {
                        productViewModel.getAllProductList(1);
                      },
                    ),
                    // widgets Banners
                    // Padding(
                    //   padding: const EdgeInsets.fromLTRB(0, 8, 0, 8),
                    //   child: StoreBannersCarousel(
                    //     bannerUrls: [
                    //       'https://gomlamasr.com/uploads/users/banners/1746365401Xq7K.jpg',
                    //       'https://gomlamasr.com/uploads/users/banners/1746365367wwTG.jpg',
                    //       'https://gomlamasr.com/uploads/users/banners/1746365385mizh.jpg',
                    //       'https://gomlamasr.com/uploads/users/banners/17463654543tZL.jpg',
                    //     ],
                    //   ),
                    //   // child: Carousel(),
                    // ),

                    // widgets Banners
                    const StoreBannersSection(),

                    // widgets categories
                    Padding(
                      padding: const EdgeInsets.symmetric(horizontal: 16.0),
                      child: SeeAllView(
                        name: "categories".tr,
                        onTapAction: () => HomeScreen.goToPage(1),
                      ),
                    ),
                    SizedBox(height: 21),

                    // new show cart design
                    Padding(
                      padding: const EdgeInsets.symmetric(horizontal: 16),
                      child: SizedBox(
                        height: 140, // ارتفاع مناسب للصورة + الاسم
                        child: Obx(() {
                          final state = categorieViewModel.currentState;

                          if (state is LoadingState) {
                            return const Center(
                                child: CircularProgressIndicator());
                          } else if (state is LoadedState) {
                            final List<Categorie> cats =
                                state.data as List<Categorie>;
                            return ListView.builder(
                              scrollDirection: Axis.horizontal,
                              itemCount: cats.length,
                              itemBuilder: (context, index) {
                                final category = cats[index];
                                return Hero(
                                  tag: 'category_${category.id}_$index',
                                  child: CategoriesView(
                                    imagePath: category.imagefrontsmallurl ??
                                        'assets/images/organic.png',
                                    catName: category.name,
                                    isSelected: selectedCategoryInde == index,
                                    onTap: () {
                                      Get.toNamed("/category", arguments: {
                                        'categoryName': category.name,
                                        'categoryIndex': index,
                                      });
                                    },
                                  ),
                                );
                              },
                            );
                            // ✅ بعد
                          } else if (state is FailureState) {
                            return Center(
                              child: GestureDetector(
                                onTap: () =>
                                    categorieViewModel.refreshCategories(),
                                child: Column(
                                  mainAxisAlignment: MainAxisAlignment.center,
                                  children: [
                                    Icon(Icons.refresh_rounded,
                                        color: Get.theme.primaryColor,
                                        size: 32),
                                    const SizedBox(height: 8),
                                    Text(
                                      'اضغط لإعادة التحميل',
                                      style: TextStyle(
                                        color: Get.theme.primaryColor,
                                        fontSize: 13,
                                        fontWeight: FontWeight.w500,
                                      ),
                                    ),
                                  ],
                                ),
                              ),
                            );
                          } else {
                            return const SizedBox.shrink();
                          }
                        }),
                      ),
                    ),

                    // new show cart design
                    SizedBox(height: 25),
                    Padding(
                      padding: const EdgeInsets.symmetric(horizontal: 16.0),
                      child: SeeAllView(
                        name: "last_viewed".tr + '🔥',
                        onTapAction: () => Get.toNamed("/vegetables"),
                      ),
                    ),
                    SizedBox(height: 17),
                    Padding(
                      padding: const EdgeInsets.only(left: 16),
                      child: Container(
                        height: 270, // length cart
                        child:
                            HorizontalProductList(page: 1, isSecondList: false),
                      ),
                    ),
                    SizedBox(height: 16),
                  ],
                ),
              ),
            ),
          ),
        ),
      ),
    );
  }
}
