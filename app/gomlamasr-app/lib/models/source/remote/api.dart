import 'package:dio/dio.dart';
import 'package:gomlamasr/models/dto/categorie.dart';
import 'package:gomlamasr/models/dto/order_response.dart';
import 'package:gomlamasr/models/dto/product.dart';
import 'package:gomlamasr/models/dto/order.dart';
import 'package:gomlamasr/models/dto/store.dart';
import 'package:gomlamasr/models/order_repo_Impl.dart';
import 'package:gomlamasr/models/source/remote/product_api.dart';
import 'package:gomlamasr/models/source/remote/categorie_api.dart';
import 'package:gomlamasr/models/source/remote/order_api.dart';
import 'package:gomlamasr/models/source/local/customer_local_storage.dart';

abstract class Api {
  Api(String appBaseUrl);
  // Future<List<Product>> loadProductList({required int page});
  Future<List<Product>> loadProductList({
    required int page,
    Map<String, dynamic>? locationFilter, // ← أضف
  });
  Future<Product> loadProductById({required BigInt id});
  // Future<List<Product>> ProductsBySubcategory(
  //     {required int subcategoryId, required int page});
  Future<List<Product>> ProductsBySubcategory({
    required int subcategoryId,
    required int page,
    Map<String, dynamic>? locationFilter, // ← أضف
  });
  Future<List<Categorie>> loadCategorieList({required int page});
  Future<Categorie> loadCategorieById({required BigInt id});
  Future<void> createOrder(OrderRequest order);

  // Product Search
  Future<List<Product>> searchProducts({
    required String term,
    int page,
    Map<String, dynamic>? filters,
  });

  // Switch STORES
  Future<List<Store>> fetchStores();

  Future<Store> fetchStoreWithBanners(int storeId);

  // OrderResponse
  Future<List<OrderResponse>> fetchOrdersByPhone({
    required String phone,
  });

  // ✅ جديد
  Future<List<Product>> loadMerchantProducts({
    required int merchantId,
    int page,
  });
}

class ApiImpl implements Api {
  final Dio dio;
  final String appBaseUrl;
  late ProductApi productApi;
  late CategorieApi categorieApi;
  late OrderApi orderApi;
  late OrderRepoImpl orderRepo;
  late CustomerLocalStorage localStorage;

  // Product Search
  @override
  Future<List<Product>> searchProducts({
    required String term,
    int page = 1,
    Map<String, dynamic>? filters,
  }) {
    final basePath = _storePath();
    return productApi.searchProducts(
      storePath: basePath,
      term: term,
      page: page,
      filters: filters,
    );
  }

  ApiImpl(this.appBaseUrl, {required this.localStorage})
      : dio = Dio(BaseOptions(baseUrl: appBaseUrl)) {
    // Print base URL immediately after Dio initialization
    print('📡 Using base URL: ${dio.options.baseUrl}');

    // Add the interceptor
    dio.interceptors.add(
      InterceptorsWrapper(
        onRequest: (options, handler) {
          options.queryParameters = {
            ...?options.queryParameters,
            'db': 'uat',
            // 'db': 'pro',
          };
          // print('📡 Request URL: ${options.uri.toString()}');
          handler.next(options); // Continue to the next handler
        },
        onResponse: (response, handler) {
          // print(
          //     '📡 Response: ${response.statusCode} ${response.requestOptions.uri}');
          handler.next(response); // Continue to the next handler
        },
        onError: (DioError error, handler) {
          // print('❌ Error: ${error.message}');
          handler.next(error); // Continue to the next handler
        },
      ),
    );

    productApi = ProductApi.withDio(dio); // Use the same dio instance
    categorieApi = CategorieApi.withDio(dio); // Use the same dio instance
    orderApi = OrderApi.withDio(dio); // Use the same dio instance
    orderRepo = OrderRepoImpl(
      orderApi: OrderApi.withDio(dio), // Use the same dio instance
      localStorage: localStorage,
    );
  }

  int? get _storeId => localStorage.storeId;

  String _storePath() {
    final id = _storeId;
    if (id == null) {
      throw Exception('storeId not set in local storage');
    }
    return '/store/$id';
  }

  @override
  Future<List<Product>> loadProductList({
    required int page,
    Map<String, dynamic>? locationFilter, // ← أضف
  }) {
    final basePath = _storePath();
    return productApi.loadProductList(
      storePath: basePath,
      page: page,
      locationFilter: locationFilter, // ← أضف
    );
  }

  @override
  Future<Product> loadProductById({required BigInt id}) async {
    final basePath = _storePath();
    final product =
        await productApi.loadProductById(storePath: basePath, id: id);
    if (product == null) {
      throw Exception('Product not found');
    }
    return product;
  }

  @override
  Future<List<Product>> ProductsBySubcategory({
    required int subcategoryId,
    required int page,
    Map<String, dynamic>? locationFilter, // ← أضف
  }) {
    final basePath = _storePath();
    return productApi.ProductsBySubcategory(
      storePath: basePath,
      subcategoryId: subcategoryId,
      page: page,
      locationFilter: locationFilter, // ← أضف
    );
  }

  @override
  Future<List<Categorie>> loadCategorieList({required int page}) {
    final basePath = _storePath();
    return categorieApi.loadCategorieList(storePath: basePath, page: page);
  }

  @override
  Future<Categorie> loadCategorieById({required BigInt id}) {
    final basePath = _storePath();
    return categorieApi.loadCategorieById(storePath: basePath, id: id);
  }

  @override
  Future<void> createOrder(OrderRequest order) async {
    final basePath = _storePath();
    await orderApi.createOrder(basePath, order);
  }

  @override
  Future<List<Store>> fetchStores() async {
    try {
      final response = await dio.get('/stors/fatch');
      final List data = response.data['data'];
      print('Raw data of first store: ${response.data['data'][0]}');

      return data.map((e) => Store.fromJson(e)).toList();
    } catch (e, st) {
      print('Error fetching stores: $e');
      print('$st');
      return [];
    }
  }

  // OrderResponse
  @override
  Future<List<OrderResponse>> fetchOrdersByPhone({required String phone}) {
    return orderRepo.fetchOrdersByPhone(phone);
  }

  @override
  // دالة جديدة لجلب متجر واحد مع البانرات
  Future<Store> fetchStoreWithBanners(int storeId) async {
    try {
      final response = await dio.get('/store/$storeId');
      final storeData = response.data['store']; // لاحظ 'store' وليس 'data'
      return Store.fromJson(storeData);
    } catch (e) {
      print('Error fetching store with banners: $e');
      throw Exception('Error fetching store with banners');
    }
  }

  // loadMerchantProducts جديد
  @override
  Future<List<Product>> loadMerchantProducts({
    required int merchantId,
    int page = 1,
  }) {
    final basePath = _storePath();
    return productApi.loadMerchantProducts(
      storePath: basePath,
      merchantId: merchantId,
      page: page,
    );
  }
}

// =============================== ASSETS CODE ================================

// import 'package:dio/dio.dart';
// import 'package:gomlamasr/models/dto/categorie.dart';
// import 'package:gomlamasr/models/dto/order_response.dart';
// import 'package:gomlamasr/models/dto/product.dart';
// import 'package:gomlamasr/models/dto/order.dart';
// import 'package:gomlamasr/models/dto/store.dart';
// import 'package:gomlamasr/models/order_repo_Impl.dart';
// import 'package:gomlamasr/models/source/remote/product_api.dart';
// import 'package:gomlamasr/models/source/remote/categorie_api.dart';
// import 'package:gomlamasr/models/source/remote/order_api.dart';
// import 'package:gomlamasr/models/source/local/customer_local_storage.dart';

// abstract class Api {
//   Api(String appBaseUrl);
//   Future<List<Product>> loadProductList({
//     required int page,
//     Map<String, dynamic>? locationFilter,
//   });
//   Future<Product> loadProductById({required BigInt id});
//   Future<List<Product>> ProductsBySubcategory({
//     required int subcategoryId,
//     required int page,
//     Map<String, dynamic>? locationFilter,
//   });
//   Future<List<Categorie>> loadCategorieList({required int page});
//   Future<Categorie> loadCategorieById({required BigInt id});
//   Future<void> createOrder(OrderRequest order);
//   Future<List<Product>> searchProducts({
//     required String term,
//     int page,
//     Map<String, dynamic>? filters,
//   });
//   Future<List<Store>> fetchStores();
//   Future<Store> fetchStoreWithBanners(int storeId);
//   Future<List<OrderResponse>> fetchOrdersByPhone({required String phone});

//   // ✅ جديد
//   Future<List<Product>> loadMerchantProducts({
//     required int merchantId,
//     int page,
//   });
// }

// class ApiImpl implements Api {
//   final Dio dio;
//   final String appBaseUrl;
//   late ProductApi productApi;
//   late CategorieApi categorieApi;
//   late OrderApi orderApi;
//   late OrderRepoImpl orderRepo;
//   late CustomerLocalStorage localStorage;

//   @override
//   Future<List<Product>> searchProducts({
//     required String term,
//     int page = 1,
//     Map<String, dynamic>? filters,
//   }) {
//     final basePath = _storePath();
//     return productApi.searchProducts(
//       storePath: basePath,
//       term: term,
//       page: page,
//       filters: filters,
//     );
//   }

//   ApiImpl(this.appBaseUrl, {required this.localStorage})
//       : dio = Dio(BaseOptions(baseUrl: appBaseUrl)) {
//     print('📡 Using base URL: ${dio.options.baseUrl}');

//     dio.interceptors.add(
//       InterceptorsWrapper(
//         onRequest: (options, handler) {
//           options.queryParameters = {
//             ...?options.queryParameters,
//             'db': 'uat',
//           };
//           handler.next(options);
//         },
//         onResponse: (response, handler) {
//           handler.next(response);
//         },
//         onError: (DioError error, handler) {
//           handler.next(error);
//         },
//       ),
//     );

//     productApi = ProductApi.withDio(dio);
//     categorieApi = CategorieApi.withDio(dio);
//     orderApi = OrderApi.withDio(dio);
//     orderRepo = OrderRepoImpl(
//       orderApi: OrderApi.withDio(dio),
//       localStorage: localStorage,
//     );
//   }

//   int? get _storeId => localStorage.storeId;

//   String _storePath() {
//     final id = _storeId;
//     if (id == null) {
//       throw Exception('storeId not set in local storage');
//     }
//     return '/store/$id';
//   }

//   @override
//   Future<List<Product>> loadProductList({
//     required int page,
//     Map<String, dynamic>? locationFilter,
//   }) {
//     final basePath = _storePath();
//     return productApi.loadProductList(
//       storePath: basePath,
//       page: page,
//       locationFilter: locationFilter,
//     );
//   }

//   @override
//   Future<Product> loadProductById({required BigInt id}) async {
//     final basePath = _storePath();
//     final product =
//         await productApi.loadProductById(storePath: basePath, id: id);
//     if (product == null) {
//       throw Exception('Product not found');
//     }
//     return product;
//   }

//   @override
//   Future<List<Product>> ProductsBySubcategory({
//     required int subcategoryId,
//     required int page,
//     Map<String, dynamic>? locationFilter,
//   }) {
//     final basePath = _storePath();
//     return productApi.ProductsBySubcategory(
//       storePath: basePath,
//       subcategoryId: subcategoryId,
//       page: page,
//       locationFilter: locationFilter,
//     );
//   }

//   @override
//   Future<List<Categorie>> loadCategorieList({required int page}) {
//     final basePath = _storePath();
//     return categorieApi.loadCategorieList(storePath: basePath, page: page);
//   }

//   @override
//   Future<Categorie> loadCategorieById({required BigInt id}) {
//     final basePath = _storePath();
//     return categorieApi.loadCategorieById(storePath: basePath, id: id);
//   }

//   @override
//   Future<void> createOrder(OrderRequest order) async {
//     final basePath = _storePath();
//     await orderApi.createOrder(basePath, order);
//   }

//   @override
//   Future<List<Store>> fetchStores() async {
//     try {
//       final response = await dio.get('/stors/fatch');
//       final List data = response.data['data'];
//       print('Raw data of first store: ${response.data['data'][0]}');
//       return data.map((e) => Store.fromJson(e)).toList();
//     } catch (e, st) {
//       print('Error fetching stores: $e');
//       print('$st');
//       return [];
//     }
//   }

//   @override
//   Future<List<OrderResponse>> fetchOrdersByPhone({required String phone}) {
//     return orderRepo.fetchOrdersByPhone(phone);
//   }

//   @override
//   Future<Store> fetchStoreWithBanners(int storeId) async {
//     try {
//       final response = await dio.get('/store/$storeId');
//       final storeData = response.data['store'];
//       return Store.fromJson(storeData);
//     } catch (e) {
//       print('Error fetching store with banners: $e');
//       throw Exception('Error fetching store with banners');
//     }
//   }

//   // ✅ جديد
//   @override
//   Future<List<Product>> loadMerchantProducts({
//     required int merchantId,
//     int page = 1,
//   }) {
//     final basePath = _storePath();
//     return productApi.loadMerchantProducts(
//       storePath: basePath,
//       merchantId: merchantId,
//       page: page,
//     );
//   }
// }
