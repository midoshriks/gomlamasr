import 'package:dio/dio.dart';
import 'package:gomlamasr/models/dto/product.dart';

class ProductApi {
  final Dio _dio;

  ProductApi.withDio(this._dio);
  Future<List<Product>> loadProductList({
    required String storePath,
    required int page,
    Map<String, dynamic>? locationFilter,
  }) async {
    try {
      // ✅ لو في فلتر موقع → روح لـ search endpoint
      final hasFilter = locationFilter != null && locationFilter.isNotEmpty;
      final endpoint =
          hasFilter ? '$storePath/products/search' : '$storePath/products';

      final response = await _dio.get(
        endpoint,
        queryParameters: {
          'page': page,
          'page_size': 20,
          'fields':
              'id,product_name,image_front_url,image_front_small_url,brand,storehouse,shop_name,offer_name,offer_limit,description,price,regularPrice,discount,categories,quantity,manufacturing_places,images,attributes',
          if (hasFilter) 'term': '', // ← search محتاج term
          if (hasFilter) ...locationFilter, // ← selected_type + city_id etc
        },
      );

      final List<Product> products = (response.data['products'] as List)
          .map((e) => Product.fromMap(Map<String, dynamic>.from(e)))
          .where((p) =>
              p.imagefronturl != null &&
              p.productname != null &&
              p.id != null &&
              p.productname!.isNotEmpty)
          .toList();

      print("API رجّع ${products.length} منتج صالح");
      return products;
    } on DioException catch (e) {
      print("خطأ من الـ API: ${e.response?.data ?? e.message}");
      return [];
    }
  }

  Future<Product?> loadProductById({
    required String storePath,
    required BigInt id,
  }) async {
    try {
      final response = await _dio.get(
        '$storePath/products/$id',
      );

      print("loadProductById id => $id");
      print("loadProductById response => ${response.data}");

      final data = response.data;

      if (data == null) return null;

      if (data is Map<String, dynamic>) {
        if (data['data'] is Map<String, dynamic>) {
          return Product.fromMap(
            Map<String, dynamic>.from(data['data']),
          );
        }

        if (data['product'] is Map<String, dynamic>) {
          return Product.fromMap(
            Map<String, dynamic>.from(data['product']),
          );
        }

        if (data['results'] is List && (data['results'] as List).isNotEmpty) {
          final first = (data['results'] as List).first;
          if (first is Map<String, dynamic>) {
            return Product.fromMap(Map<String, dynamic>.from(first));
          }
        }

        if (data.containsKey('id')) {
          return Product.fromMap(Map<String, dynamic>.from(data));
        }
      }

      return null;
    } on DioException catch (e) {
      if (e.response != null) {
        print("loadProductById api error => ${e.response?.data}");
      } else {
        print("loadProductById dio error => ${e.message}");
      }
      return null;
    } catch (e) {
      print("loadProductById parse error => $e");
      return null;
    }
  }

  // Future<List<Product>> ProductsBySubcategory({
  //   required String storePath,
  //   required int subcategoryId,
  //   int page = 1,
  //   Map<String, dynamic>? locationFilter, // ← أضف
  // }) async {
  //   try {
  //     final hasFilter = locationFilter != null && locationFilter.isNotEmpty;
  //     final endpoint = hasFilter
  //         ? '$storePath/products/search'
  //         : '$storePath/subcategories/$subcategoryId';

  //     final response = await _dio.get(
  //       endpoint,
  //       queryParameters: {
  //         'page': page,
  //         'page_size': 20,
  //         if (!hasFilter)
  //           'fields':
  //               'id,product_name,image_front_url,image_front_small_url,brand,storehouse,shop_name,offer_name,offer_limit,description,price,regularPrice,discount,categories,quantity,manufacturing_places,images,attributes',
  //         if (hasFilter) 'term': '',
  //         if (hasFilter) 'subcategory_id': subcategoryId,
  //         if (hasFilter) ...locationFilter,
  //       },
  //     );

  //     final List rawList = hasFilter
  //         ? (response.data['products'] as List? ?? [])
  //         : (response.data['data']?['products'] as List? ?? []);

  //     return rawList
  //         .map((e) => Product.fromMap(Map<String, dynamic>.from(e)))
  //         .where((p) =>
  //             p.imagefronturl != null &&
  //             p.productname != null &&
  //             p.id != null &&
  //             p.productname!.isNotEmpty)
  //         .toList();
  //   } on DioException catch (e) {
  //     print("خطأ: ${e.response?.data ?? e.message}");
  //     return [];
  //   }
  // }

  // ✅ بعد
  Future<List<Product>> ProductsBySubcategory({
    required String storePath,
    required int subcategoryId,
    int page = 1,
    Map<String, dynamic>? locationFilter,
  }) async {
    try {
      final response = await _dio.get(
        '$storePath/subcategories/$subcategoryId', // ← دايماً نفس الـ endpoint
        queryParameters: {
          'page': page,
          'page_size': 20, // ← بدل 50
          'fields':
              'id,product_name,image_front_url,image_front_small_url,brand,storehouse,shop_name,offer_name,offer_limit,description,price,regularPrice,discount,categories,quantity,manufacturing_places,images,attributes',
          ...?locationFilter, // ← لو في فلتر يتبعت مع نفس الـ endpoint
        },
      );

      final List rawList = response.data['data']?['products'] as List? ?? [];

      return rawList
          .map((e) => Product.fromMap(Map<String, dynamic>.from(e)))
          .where((p) =>
              p.imagefronturl != null &&
              p.productname != null &&
              p.id != null &&
              p.productname!.isNotEmpty)
          .toList();
    } on DioException catch (e) {
      print("خطأ: ${e.response?.data ?? e.message}");
      return [];
    }
  }

  Future<List<Product>> searchProducts({
    required String storePath,
    required String term,
    int page = 1,
    Map<String, dynamic>? filters,
  }) async {
    try {
      final response = await _dio.get(
        '$storePath/products/search',
        queryParameters: {
          'term': term,
          'page': page,
          ...?filters,
        },
      );

      final List<Product> products = (response.data['products'] as List)
          .map((e) => Product.fromMap(Map<String, dynamic>.from(e)))
          .toList();

      return products;
    } on DioException catch (e) {
      print('Search API Error: ${e.response?.data}');
      return [];
    }
  }
}

// ============================= ASSETS CODE LOGC =================================
