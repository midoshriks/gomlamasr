import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:get/get.dart';
import 'package:gomlamasr/constants/assets.dart';
import 'package:gomlamasr/domain/productViewModel.dart';
import 'package:gomlamasr/domain/categorieViewModel.dart';
import 'package:gomlamasr/models/dto/product.dart';
import 'package:gomlamasr/models/dto/categorie.dart';
import 'package:gomlamasr/utils/myStates.dart';
import 'package:gomlamasr/views/common_widgets/location_filter_chip.dart';
import 'package:gomlamasr/views/common_widgets/vegetable_card.dart';
import 'package:gomlamasr/views/common_widgets/shimmer_widgets.dart';
import 'package:gomlamasr/views/common_widgets/modern_app_bar.dart';
import 'package:lottie/lottie.dart';

class CategoryPage extends StatefulWidget {
  @override
  State<CategoryPage> createState() => _CategoryPageState();
}

class _CategoryPageState extends State<CategoryPage>
    with AutomaticKeepAliveClientMixin {
  final ProductViewModel _productVM = Get.find<ProductViewModel>();
  final CategorieViewModel _catVM = Get.find<CategorieViewModel>();
  final args = Get.arguments;

  // reactive بدل setState
  final RxInt selectedCategoryIndex = 0.obs;
  final RxInt selectedSubCategoryIndex = 0.obs;

  final ScrollController _scrollCtrl = ScrollController();
  final ScrollController _productsScrollCtrl = ScrollController();
  final List<GlobalKey> _pillKeys = [];

  bool _didInitialScroll = false;

  @override
  void initState() {
    super.initState();
    selectedCategoryIndex.value = args?['categoryIndex'] ?? 0;

    WidgetsBinding.instance.addPostFrameCallback((_) {
      _catVM.getAllCategories().then((_) {
        final state = _catVM.currentState;
        if (state is LoadedState) {
          final cats = state.data as List<Categorie>;
          if (cats.isNotEmpty && selectedCategoryIndex.value < cats.length) {
            final subCats = cats[selectedCategoryIndex.value].subcategories;
            print("subCats.length = ${subCats[0].id}");
            if (subCats.isNotEmpty) {
              _productVM.getProductsBySubcategory(subCats[0].id);
            } else {
              _productVM.getProductsBySubcategory(
                  cats[selectedCategoryIndex.value].id);
            }
          }
        }
      });
    });

    _productsScrollCtrl.addListener(() {
      if (_productsScrollCtrl.position.pixels >=
          _productsScrollCtrl.position.maxScrollExtent - 300) {
        _productVM.loadMoreSubcategoryProducts();
      }
    });
  }

  @override
  void dispose() {
    _scrollCtrl.dispose();
    _productsScrollCtrl.dispose();
    super.dispose();
  }

  void _fixSelectedIndex(List<Categorie> cats) {
    if (cats.isEmpty) {
      selectedCategoryIndex.value = 0;
      selectedSubCategoryIndex.value = 0;
      return;
    }
    if (selectedCategoryIndex.value >= cats.length) {
      selectedCategoryIndex.value = 0;
      selectedSubCategoryIndex.value = 0;
    }
  }

  void _scrollToIndex(int index) {
    if (index < 0 || index >= _pillKeys.length) return;
    final ctx = _pillKeys[index].currentContext;
    if (ctx != null) {
      Scrollable.ensureVisible(
        ctx,
        duration: const Duration(milliseconds: 400),
        alignment: 0.5,
        curve: Curves.easeInOut,
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    super.build(context);
    return AnnotatedRegion<SystemUiOverlayStyle>(
      value: SystemUiOverlayStyle(
        statusBarColor: Get.theme.primaryColor, // لون الـ StatusBar
        statusBarIconBrightness: Brightness.light, // أيقونات بيضاء
      ),
      child: SafeArea(
        child: Scaffold(
          backgroundColor: Get.theme.colorScheme.onBackground,
          appBar: CategoryAppBar(
            centerContent: Obx(() {
              final state = _catVM.currentState;
              if (state is LoadingState) {
                return ShimmerWidgets.categoryPillsShimmer();
              }
              if (state is LoadedState) {
                final cats = state.data as List<Categorie>;
                _fixSelectedIndex(cats);

                if (_pillKeys.length != cats.length) {
                  _pillKeys
                    ..clear()
                    ..addAll(List.generate(cats.length, (_) => GlobalKey()));
                }

                if (!_didInitialScroll) {
                  _didInitialScroll = true;
                  WidgetsBinding.instance.addPostFrameCallback((_) {
                    _scrollToIndex(selectedCategoryIndex.value);
                  });
                }

                return SingleChildScrollView(
                  controller: _scrollCtrl,
                  scrollDirection: Axis.horizontal,
                  child: Row(
                    children: cats.asMap().entries.map((entry) {
                      final i = entry.key;
                      final cat = entry.value;
                      return Padding(
                        padding:
                            EdgeInsets.only(right: i < cats.length - 1 ? 4 : 0),
                        child: Obx(() => CategoryPill(
                              key: _pillKeys[i],
                              text: cat.name,
                              isSelected: selectedCategoryIndex.value == i,
                              onTap: () {
                                selectedCategoryIndex.value = i;
                                selectedSubCategoryIndex.value = 0;

                                final subCats =
                                    cats[selectedCategoryIndex.value]
                                        .subcategories;
                                if (subCats.isNotEmpty) {
                                  _productVM
                                      .getProductsBySubcategory(subCats[0].id);
                                } else {
                                  _productVM.getProductsBySubcategory(cat.id);
                                }

                                _scrollToIndex(i);
                              },
                            )),
                      );
                    }).toList(),
                  ),
                );
              }
              if (state is FailureState) {
                return GestureDetector(
                  onTap: _catVM.getAllCategories,
                  child: Row(
                    mainAxisSize: MainAxisSize.min,
                    children: const [
                      Icon(Icons.refresh, color: Colors.white, size: 20),
                      SizedBox(width: 8),
                      Text('Tap to retry',
                          style: TextStyle(color: Colors.white)),
                    ],
                  ),
                );
              }
              return const SizedBox.shrink();
            }),
          ),
          body: Column(
            children: [
              // ✅ هنا الصح
              LocationFilterChipRow(
                onFilterChanged: () {
                  final state = _catVM.currentState;
                  if (state is LoadedState) {
                    final cats = state.data as List<Categorie>;
                    if (cats.isNotEmpty &&
                        selectedCategoryIndex.value < cats.length) {
                      final subCats =
                          cats[selectedCategoryIndex.value].subcategories;
                      if (subCats.isNotEmpty) {
                        _productVM.getProductsBySubcategory(
                          subCats[selectedSubCategoryIndex.value].id,
                        );
                      } else {
                        _productVM.getProductsBySubcategory(
                          cats[selectedCategoryIndex.value].id,
                        );
                      }
                    }
                  }
                },
              ),
              // Subcategories
              Container(
                height: 50,
                decoration: BoxDecoration(
                  color: Colors.white,
                  border: Border(
                    bottom: BorderSide(
                      color: Colors.grey.withOpacity(0.3),
                      width: 1,
                    ),
                  ),
                ),
                child: Obx(() {
                  final state = _catVM.currentState;
                  if (state is LoadedState) {
                    final cats = state.data as List<Categorie>;
                    if (cats.isNotEmpty &&
                        selectedCategoryIndex.value < cats.length) {
                      final subCats =
                          cats[selectedCategoryIndex.value].subcategories;
                      if (subCats.isEmpty) {
                        return const Center(
                          child: Text("لا توجد أقسام فرعية"),
                        );
                      }
                      return ListView.separated(
                        scrollDirection: Axis.horizontal,
                        padding: const EdgeInsets.symmetric(
                            horizontal: 16, vertical: 8),
                        itemCount: subCats.length,
                        separatorBuilder: (_, __) => const SizedBox(width: 12),
                        itemBuilder: (_, i) {
                          final s = subCats[i];
                          return Obx(() => SubCategoryPill(
                                text: s.name,
                                isSelected: selectedSubCategoryIndex.value == i,
                                onTap: () {
                                  selectedSubCategoryIndex.value = i;
                                  _productVM.getProductsBySubcategory(s.id);
                                },
                              ));
                        },
                      );
                    }
                  }
                  return ShimmerWidgets.subcategoryPillsShimmer();
                }),
              ),
              // Products
              Expanded(
                child: Padding(
                  padding: const EdgeInsets.symmetric(horizontal: 6),
                  child: Obx(() {
                    final state = _productVM.currentState;
                    if (state is LoadingState) {
                      return ShimmerWidgets.productGridShimmer();
                    }
                    if (state is LoadedState) {
                      final products = state.data as List<Product>;
                      if (products.isEmpty) {
                        return Center(
                          child: Column(
                            mainAxisSize: MainAxisSize.min,
                            children: [
                              Lottie.asset(
                                Assets.imagesEmptyBox,
                                width: 250,
                                height: 250,
                                repeat: false,
                              ),
                              const SizedBox(height: 16),
                              const Text(
                                "لا توجد منتجات متاحة",
                                style: TextStyle(
                                    fontSize: 16, fontWeight: FontWeight.w500),
                              ),
                            ],
                          ),
                        );
                      }
                      return GridView.builder(
                        controller: _productsScrollCtrl, // ← أضف
                        padding: const EdgeInsets.all(8),
                        physics: const BouncingScrollPhysics(
                          parent: AlwaysScrollableScrollPhysics(),
                        ),
                        gridDelegate:
                            const SliverGridDelegateWithFixedCrossAxisCount(
                          crossAxisCount: 2, // 3 منتجات في الصف
                          crossAxisSpacing: 4, // مسافة أفقية بين العناصر
                          mainAxisSpacing: 4, // مسافة عمودية بين العناصر
                          mainAxisExtent: 250, // الارتفاع الثابت لكل كارت
                        ),
                        itemCount:
                            products.length + 1, // ← +1 للـ loading indicator
                        itemBuilder: (_, i) {
                          // آخر item — loading indicator
                          if (i == products.length) {
                            return Obx(() =>
                                _productVM.isLoadingMoreSubcategory.value
                                    ? const Center(
                                        child: CircularProgressIndicator())
                                    : const SizedBox.shrink());
                          }
                          return VegetableCardWidget(product: products[i]);
                        },
                        // itemCount: products.length, // عدد العناصر من القائمة
                        // itemBuilder: (_, i) {
                        //   final product = products[i];
                        //   return VegetableCardWidget(product: product);
                        // },
                      );
                    }
                    if (state is FailureState) {
                      return Center(
                        child: Column(
                          mainAxisAlignment: MainAxisAlignment.center,
                          children: [
                            const Icon(Icons.error_outline,
                                size: 64, color: Colors.grey),
                            const SizedBox(height: 16),
                            Text('Error loading products: ${state.error}'),
                            const SizedBox(height: 16),
                            ElevatedButton(
                              onPressed: () =>
                                  _productVM.getProductsBySubcategory(1),
                              child: const Text('Retry'),
                            ),
                          ],
                        ),
                      );
                    }
                    return ShimmerWidgets.productGridShimmer();
                  }),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  @override
  bool get wantKeepAlive => true;
}

// ====== UI Widgets ======
class CategoryPill extends StatelessWidget {
  final String text;
  final bool isSelected;
  final VoidCallback? onTap;
  const CategoryPill({
    Key? key,
    required this.text,
    required this.isSelected,
    this.onTap,
  }) : super(key: key);

  @override
  Widget build(BuildContext context) {
    return GestureDetector(
      onTap: onTap,
      child: Container(
        padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 6),
        decoration: BoxDecoration(
          border: Border(
            bottom: BorderSide(
              color: isSelected ? Colors.white : Colors.transparent,
              // color: isSelected ? Get.theme.primaryColor : Colors.transparent,
              width: 3,
            ),
          ),
        ),
        child: Text(
          text,
          style: TextStyle(
            color: isSelected ? Colors.white : Colors.grey[400],
            fontSize: 18,
            fontWeight: isSelected ? FontWeight.w600 : FontWeight.w500,
            shadows: isSelected
                ? [
                    Shadow(
                        offset: Offset(0, 1),
                        blurRadius: 2,
                        color: Colors.black26)
                  ]
                : null,
          ),
        ),
      ),
    );
  }
}

class SubCategoryPill extends StatelessWidget {
  final String text;
  final bool isSelected;
  final VoidCallback? onTap;
  const SubCategoryPill({
    Key? key,
    required this.text,
    required this.isSelected,
    this.onTap,
  }) : super(key: key);

  @override
  Widget build(BuildContext context) {
    return GestureDetector(
      onTap: onTap,
      child: Container(
        padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
        decoration: BoxDecoration(
          color: isSelected ? Get.theme.primaryColor : Colors.grey[200],
          borderRadius: BorderRadius.circular(20),
        ),
        child: Text(
          text,
          style: TextStyle(
            color: isSelected ? Colors.white : Colors.grey[600],
            fontSize: 12,
            fontWeight: FontWeight.w500,
          ),
        ),
      ),
    );
  }
}
