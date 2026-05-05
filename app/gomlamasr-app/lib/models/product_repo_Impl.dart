import 'package:gomlamasr/models/dto/product.dart';
import 'package:gomlamasr/models/source/local/product_local_storage.dart';
import 'package:gomlamasr/models/source/remote/api.dart';

class ProductRepositoryImpl implements ProductRepository {
  final Api _api;
  final LocalStorage _localStorage;

  ProductRepositoryImpl({
    required Api api,
    required LocalStorage localStorage,
  })  : _api = api,
        _localStorage = localStorage;

  // في ProductRepositoryImpl — غيّر الـ method كلها:
  @override
  Future<List<Product>> getAllProductList({
    required int page,
    Map<String, dynamic>? locationFilter, // ← أضف
  }) async {
    // ⚠️ لو في locationFilter، bypass الكاش عشان الفلتر يشتغل
    if (locationFilter == null || locationFilter.isEmpty) {
      final cachedList = _localStorage.loadProductList(page: page);
      if (cachedList.isNotEmpty) return cachedList;
    }

    final fetchedList = await _api.loadProductList(
      page: page,
      locationFilter: locationFilter, // ← أضف
    );

    if (locationFilter == null || locationFilter.isEmpty) {
      await _localStorage.saveProductList(page: page, list: fetchedList);
    }

    return fetchedList;
  }

  @override
  Future<Product?> getProductByid({required BigInt id}) async {
    final cachedProduct = _localStorage.loadProductById(id: id);
    if (cachedProduct != null) {
      return cachedProduct;
    }

    final fetchedProduct = await _api.loadProductById(id: id);

    if (fetchedProduct != null) {
      await _localStorage.saveProductById(id: id, product: fetchedProduct);
    }

    return fetchedProduct;
  }

  Product? removeProductByid({required BigInt id}) {
    return _localStorage.removeProductById(id: id);
  }

  @override
  Future<List<Product>> searchProducts({
    required String term,
    int page = 1,
    Map<String, dynamic>? filters,
  }) async {
    return await _api.searchProducts(
      term: term,
      page: page,
      filters: filters,
    );
  }

  Future<void> clearCache() async {
    await _localStorage.clearProductsCache();
  }

  @override
  Future<List<Product>> getProductsBySubcategory({
    required int subcategoryId,
    required int page,
    Map<String, dynamic>? locationFilter, // ← أضف
  }) async {
    return await _api.ProductsBySubcategory(
      subcategoryId: subcategoryId,
      page: page,
      locationFilter: locationFilter, // ← أضف
    );
  }
}

abstract class ProductRepository {
  // Future<List<Product>> getAllProductList({required int page});
  Future<List<Product>> getAllProductList({
    required int page,
    Map<String, dynamic>? locationFilter, // ← أضف
  });
  Future<Product?> getProductByid({required BigInt id});
  Future<List<Product>> getProductsBySubcategory({
    required int subcategoryId,
    required int page,
    Map<String, dynamic>? locationFilter, // ← أضف
  });

  Future<List<Product>> searchProducts({
    required String term,
    int page,
    Map<String, dynamic>? filters,
  });
  Future<void> clearCache();
}

// ============================= ASSETS CODE LOGC =================================
