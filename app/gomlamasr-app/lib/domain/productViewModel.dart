import 'package:flutter/cupertino.dart';
import 'package:get/get.dart';
import 'package:gomlamasr/models/dto/product.dart';
import 'package:gomlamasr/models/product_repo_Impl.dart';
import 'package:gomlamasr/models/source/local/location_filter_storage.dart';
import 'package:gomlamasr/utils/myStates.dart';
import 'package:shared_preferences/shared_preferences.dart';

class ProductViewModel extends GetxController {
  final ProductRepository _productRepository;

  ProductViewModel({required ProductRepository productRepositoryImpl})
      : _productRepository = productRepositoryImpl;

  final Rx<MyState> _currentState = MyState().obs;
  MyState get currentState => _currentState.value;

  final RxList<Product> _productList = <Product>[].obs;
  List<Product> get productList => _productList;

  final RxInt page = 1.obs;
  final RxList<Product> filteredProductList = <Product>[].obs;
  final RxBool isSearching = false.obs;
  final Rxn<Product> selectedProduct = Rxn<Product>();

  // أضف المتغيرات دي
  final RxBool isLoadingMoreSubcategory = false.obs;
  final RxBool hasMoreSubcategoryProducts = true.obs;
  int _currentSubcategoryPage = 1;
  int _currentSubcategoryId = 0;

  Future<void> getAllProductList(int page) async {
    try {
      _currentState.value = LoadingState();

      // ✅ جيب فلتر الموقع المحفوظ
      final prefs = await SharedPreferences.getInstance();
      final locationFilter = LocationFilterStorage(prefs).toQueryParams();

      final productList = await _productRepository.getAllProductList(
        page: page,
        locationFilter: locationFilter.isNotEmpty ? locationFilter : null,
      );

      // if (productList.isEmpty) {
      //   _currentState.value = FailureState('Data is empty');
      // } else {
      _productList.value = productList;
      _currentState.value = LoadedState(productList);
      // }
    } catch (e) {
      print('Error fetching data in viewModel: $e');
      _currentState.value = FailureState('An error occurred');
    }
  }

  Future<void> searchFromApi({required String term}) async {
    if (term.trim().isEmpty) {
      isSearching.value = false;
      filteredProductList.clear();
      return;
    }

    isSearching.value = true;

    try {
      final results = await _productRepository.searchProducts(
        term: term,
        page: 1,
      );

      filteredProductList.assignAll(results);
    } catch (e) {
      print("searchFromApi error => $e");
      filteredProductList.clear();
    }
  }

  Future<Product?> getProductById(BigInt id) async {
    try {
      final product = await _productRepository.getProductByid(id: id);

      if (product == null || product.id == null || product.id!.isEmpty) {
        selectedProduct.value = null;
        return null;
      }

      selectedProduct.value = product;
      return product;
    } catch (e) {
      print("getProductById error => $e");
      selectedProduct.value = null;
      return null;
    }
  }

  // ✅ أضف الدالة دي
// وفي refreshProducts في الـ ViewModel
  Future<void> refreshProducts() async {
    page.value = 1;
    _productList.clear();
    _currentState.value = LoadingState();
    try {
      final prefs = await SharedPreferences.getInstance();
      final locationFilter = LocationFilterStorage(prefs).toQueryParams();

      await _productRepository.clearCache(); // ← امسح الكاش أولاً

      final list = await _productRepository.getAllProductList(
        page: 1,
        locationFilter: locationFilter.isNotEmpty ? locationFilter : null,
      );

      print('Refreshed products: ${list.length}');
      if (list.isEmpty) {
        _currentState.value = FailureState('Data is empty');
      } else {
        _productList.value = list;
        _currentState.value = LoadedState(list);
      }
    } catch (e) {
      print('refreshProducts error: $e');
      _currentState.value = FailureState('An error occurred');
    }
  }

  // Future<void> getProductsBySubcategory(
  //   int subcategoryId, {
  //   int page = 1,
  // }) async {
  //   _currentState.value = LoadingState();

  //   try {
  //     // ✅ جيب فلتر الموقع
  //     final prefs = await SharedPreferences.getInstance();
  //     final locationFilter = LocationFilterStorage(prefs).toQueryParams();

  //     final subcategoryProducts =
  //         await _productRepository.getProductsBySubcategory(
  //       subcategoryId: subcategoryId,
  //       page: page,
  //       locationFilter: locationFilter.isNotEmpty ? locationFilter : null,
  //     );

  //     _currentState.value = LoadedState(subcategoryProducts);
  //   } catch (e) {
  //     _currentState.value = FailureState(e.toString());
  //   }
  // }

  // ✅ عدّل getProductsBySubcategory
  Future<void> getProductsBySubcategory(
    int subcategoryId, {
    int page = 1,
    bool append = false,
  }) async {
    // لو subcategory جديد — reset
    if (subcategoryId != _currentSubcategoryId) {
      _currentSubcategoryId = subcategoryId;
      _currentSubcategoryPage = 1;
      hasMoreSubcategoryProducts.value = true;
    }

    if (!append) _currentState.value = LoadingState();

    try {
      final prefs = await SharedPreferences.getInstance();
      final locationFilter = LocationFilterStorage(prefs).toQueryParams();

      final newProducts = await _productRepository.getProductsBySubcategory(
        subcategoryId: subcategoryId,
        page: page,
        locationFilter: locationFilter.isNotEmpty ? locationFilter : null,
      );

      // لو رجع أقل من 20 يبقى خلصت المنتجات
      if (newProducts.length < 20) {
        hasMoreSubcategoryProducts.value = false;
      }

      if (append && _currentState.value is LoadedState) {
        final current =
            (_currentState.value as LoadedState).data as List<Product>;
        _currentState.value = LoadedState([...current, ...newProducts]);
      } else {
        _currentState.value = LoadedState(newProducts);
      }
    } catch (e) {
      _currentState.value = FailureState(e.toString());
    }
  }

  // ✅ أضف دالة load more
  Future<void> loadMoreSubcategoryProducts() async {
    if (isLoadingMoreSubcategory.value) return;
    if (!hasMoreSubcategoryProducts.value) return;

    isLoadingMoreSubcategory.value = true;
    _currentSubcategoryPage++;

    await getProductsBySubcategory(
      _currentSubcategoryId,
      page: _currentSubcategoryPage,
      append: true,
    );

    isLoadingMoreSubcategory.value = false;
  }

  Future<List<Product>> getMerchantProducts({
    required int merchantId,
    int page = 1,
  }) async {
    return await _productRepository.getMerchantProducts(
      merchantId: merchantId,
      page: page,
    );
  }

  static final ScrollController scrollController = ScrollController();

  @override
  void onInit() {
    super.onInit();

    scrollController.addListener(() async {
      if (scrollController.position.maxScrollExtent ==
              scrollController.offset &&
          page.value < 11) {
        if (_currentState.value is LoadedState) {
          final dynamic stateData = (_currentState.value as LoadedState).data;

          if (stateData is List<Product>) {
            List<Product> existingList = stateData;
            page.value += 1;

            // ✅ جيب الفلتر عشان الـ pagination يحافظ عليه
            final prefs = await SharedPreferences.getInstance();
            final locationFilter = LocationFilterStorage(prefs).toQueryParams();

            final newList = await _productRepository.getAllProductList(
              page: page.value,
              locationFilter: locationFilter.isNotEmpty ? locationFilter : null,
            );

            final updatedList = existingList + newList;
            (_currentState.value as LoadedState).data = updatedList.toList();
            _productList.value = updatedList;

            print("updated list length => ${updatedList.length}");
          }
        }
      }
    });
  }

  @override
  void onClose() {
    _currentState.close();
    scrollController.dispose();
    super.onClose();
  }
}

// ============================= ASSETS CODE LOGC =================================
