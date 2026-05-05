// lib/utils/helper.dart
import 'package:get/get.dart';
import 'package:gomlamasr/domain/FavoriteStoresViewModel.dart';
import 'package:gomlamasr/domain/cartViewModel.dart';
import 'package:gomlamasr/domain/categorieViewModel.dart';
import 'package:gomlamasr/domain/forgotPasswordViewModel.dart'; // ✅ جديد
import 'package:gomlamasr/domain/locationViewModel.dart';
import 'package:gomlamasr/domain/location_filterViewModel.dart';
import 'package:gomlamasr/domain/loginViewModel.dart';
import 'package:gomlamasr/domain/orderViewModel.dart';
import 'package:gomlamasr/domain/productViewModel.dart';
import 'package:gomlamasr/domain/registrationViewModel.dart';
import 'package:gomlamasr/domain/storeViewModel.dart';
import 'package:gomlamasr/models/customer_repo_impl.dart';
import 'package:gomlamasr/models/product_repo_Impl.dart';
import 'package:gomlamasr/models/categorie_repo_Impl.dart';
import 'package:gomlamasr/models/shopingCart_repo_impl.dart';
import 'package:gomlamasr/models/source/local/cart_local_storage.dart';
import 'package:gomlamasr/models/source/local/customer_local_storage.dart';
import 'package:gomlamasr/models/source/local/product_local_storage.dart';
import 'package:gomlamasr/models/source/local/categorie_local_storage.dart';
import 'package:gomlamasr/models/source/local/store_local_storage.dart';
import 'package:gomlamasr/models/source/remote/api.dart';
import 'package:lottie/lottie.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:gomlamasr/constants/appConstants.dart';

Future initDependencies() async {
  final sharedPreferences = await SharedPreferences.getInstance();

  // ========================
  // ✅ تسجيل Storages
  // ========================
  Get.put(LocalStorageImpl(sharedPreferences: sharedPreferences));
  Get.put(StoreLocalStorage(sharedPreferences: sharedPreferences));

  if (!Get.isRegistered<CustomerLocalStorage>()) {
    Get.put(CustomerLocalStorage(sharedPreferences: sharedPreferences));
  }

  final customerStorage = Get.find<CustomerLocalStorage>();
  Get.put(
    CartLocalStorageImpl(
      sharedPreferences: sharedPreferences,
      customerStorage: customerStorage,
    ),
  );

  Get.put(CategorieLocalStorageImpl(sharedPreferences: sharedPreferences));

  // ========================
  // ✅ تسجيل API
  // ========================
  Get.put(ApiImpl(
    AppConstants.BASE_URL,
    localStorage: Get.find<CustomerLocalStorage>(),
  ));

  // ========================
  // ✅ تسجيل Repositories
  // ========================
  Get.put(CustomerRepoImpl(api: Get.find<ApiImpl>()));
  Get.put(ProductRepositoryImpl(
    api: Get.find<ApiImpl>(),
    localStorage: Get.find<LocalStorageImpl>(),
  ));

  Get.put(CartRepositoryImpl(
    cartLocalStorage: Get.find<CartLocalStorageImpl>(),
  ));

  Get.put(CategorieRepositoryImpl(
    api: Get.find<ApiImpl>(),
    localStorage: Get.find<CategorieLocalStorageImpl>(),
  ));

  // ========================
  // ✅ تسجيل ViewModels
  // ========================
  Get.put(
    RegistrationViewModel(
      customerRepo: Get.find<CustomerRepoImpl>(),
      localStorage: Get.find<CustomerLocalStorage>(),
      storeLocalStorage: Get.find<StoreLocalStorage>(),
    ),
    permanent: true,
  );

  Get.put(
    LoginViewModel(
      localStorage: Get.find<CustomerLocalStorage>(),
    ),
    permanent: true,
  );

  // ✅ ForgotPasswordViewModel (جديد)
  Get.put(
    ForgotPasswordViewModel(),
    permanent: true,
  );

  Get.put(ProductViewModel(
    productRepositoryImpl: Get.find<ProductRepositoryImpl>(),
  ));

  Get.put(
    ShoppingCartViewModel(
      cartRepositoryImpl: Get.find<CartRepositoryImpl>(),
    ),
    permanent: true,
  );

  Get.put(CategorieViewModel(
    categoryRepositoryImpl: Get.find<CategorieRepositoryImpl>(),
  ));

  Get.put(
    StoreViewModel(
      api: Get.find<ApiImpl>(),
      localStorage: Get.find<CustomerLocalStorage>(),
    ),
    permanent: true,
  );

  Get.put(OrderViewModel(
    orderRepo: Get.find<ApiImpl>().orderRepo,
  ));

  // ========================
  // ✅ تسجيل FavoriteStoresViewModel
  // ========================
  if (!Get.isRegistered<FavoriteStoresViewModel>()) {
    Get.put(
      FavoriteStoresViewModel(
        storeStorage: Get.find<StoreLocalStorage>(),
        customerStorage: Get.find<CustomerLocalStorage>(),
        api: Get.find<ApiImpl>(),
      ),
      permanent: true,
    );
  }

  // LocationViewModel عشان الفلتر بالمحافظة/المدينة
  Get.put(LocationViewModel(), permanent: true);
  Get.put(LocationFilterViewModel(), permanent: true);
}

// ========================
// Lottie و Price Helpers
// ========================
Future<LottieComposition?> customDecoder(List<int> bytes) {
  return LottieComposition.decodeZip(bytes, filePicker: (files) {
    return files.firstWhereOrNull(
        (f) => f.name.startsWith('animations/') && f.name.endsWith('.json'));
  });
}

String cleanPrice(String? priceString) {
  if (priceString == null || priceString.isEmpty) {
    return '0';
  }
  final clean = priceString.replaceAll(RegExp(r'[^\d.]'), '');
  final price = num.tryParse(clean);
  return price?.toString() ?? '0';
}

String translateOrderStatus(int code) {
  switch (code) {
    case 1:
      return 'order_pending'.tr;
    case 2:
      return 'order_canceled'.tr;
    case 3:
      return 'order_delivered'.tr;
    case 4:
      return 'order_hold'.tr;
    case 5:
      return 'order_confirmed'.tr;
    case 6:
      return 'order_sending'.tr;
    case 7:
      return 'order_price_receiving'.tr;
    case 8:
      return 'order_warehouse_income'.tr;
    case 9:
      return 'order_replacing'.tr;
    case 10:
      return 'order_delivered_merchant'.tr;
    case 11:
      return 'order_ready_delivery'.tr;
    case 12:
      return 'order_duplicate'.tr;
    case 13:
      return 'order_customer_refused'.tr;
    default:
      return 'order_unknown'.tr;
  }
}
// =======================================================

// import 'package:get/get.dart';
// import 'package:gomlamasr/domain/FavoriteStoresViewModel.dart';
// import 'package:gomlamasr/domain/cartViewModel.dart';
// import 'package:gomlamasr/domain/categorieViewModel.dart';
// import 'package:gomlamasr/domain/loginViewModel.dart';
// import 'package:gomlamasr/domain/orderViewModel.dart';
// import 'package:gomlamasr/domain/productViewModel.dart';
// import 'package:gomlamasr/domain/registrationViewModel.dart';
// import 'package:gomlamasr/domain/storeViewModel.dart';
// import 'package:gomlamasr/models/customer_repo_impl.dart';
// import 'package:gomlamasr/models/product_repo_Impl.dart';
// import 'package:gomlamasr/models/categorie_repo_Impl.dart';
// import 'package:gomlamasr/models/shopingCart_repo_impl.dart';
// import 'package:gomlamasr/models/source/local/cart_local_storage.dart';
// import 'package:gomlamasr/models/source/local/customer_local_storage.dart';
// import 'package:gomlamasr/models/source/local/product_local_storage.dart';
// import 'package:gomlamasr/models/source/local/categorie_local_storage.dart';
// import 'package:gomlamasr/models/source/local/store_local_storage.dart';
// import 'package:gomlamasr/models/source/remote/api.dart';
// import 'package:lottie/lottie.dart';
// import 'package:shared_preferences/shared_preferences.dart';
// import 'package:gomlamasr/constants/appConstants.dart';

// Future initDependencies() async {
//   final sharedPreferences = await SharedPreferences.getInstance();

//   // ========================
//   // ✅ تسجيل Storages مباشرة (متاحة فورًا)
//   // ========================
//   Get.put(LocalStorageImpl(sharedPreferences: sharedPreferences));
//   Get.put(StoreLocalStorage(sharedPreferences: sharedPreferences));

//   if (!Get.isRegistered<CustomerLocalStorage>()) {
//     Get.put(CustomerLocalStorage(sharedPreferences: sharedPreferences));
//   }

//   // تسجيل CartLocalStorageImpl بعد ما يكون CustomerLocalStorage موجود
//   final customerStorage = Get.find<CustomerLocalStorage>();
//   Get.put(
//     CartLocalStorageImpl(
//       sharedPreferences: sharedPreferences,
//       customerStorage: customerStorage,
//     ),
//   );

//   Get.put(CategorieLocalStorageImpl(sharedPreferences: sharedPreferences));

//   // ========================
//   // ✅ تسجيل API
//   // ========================
//   Get.put(ApiImpl(
//     AppConstants.BASE_URL,
//     localStorage: Get.find<CustomerLocalStorage>(),
//   ));

//   // ========================
//   // ✅ تسجيل Repositories
//   // ========================
//   Get.put(CustomerRepoImpl(api: Get.find<ApiImpl>()));
//   Get.put(ProductRepositoryImpl(
//     api: Get.find<ApiImpl>(),
//     localStorage: Get.find<LocalStorageImpl>(),
//   ));

//   // CartRepositoryImpl يجب أن يأتي بعد CartLocalStorageImpl
//   Get.put(CartRepositoryImpl(
//     cartLocalStorage: Get.find<CartLocalStorageImpl>(),
//   ));

//   Get.put(CategorieRepositoryImpl(
//     api: Get.find<ApiImpl>(),
//     localStorage: Get.find<CategorieLocalStorageImpl>(),
//   ));

//   // ========================
//   // ✅ تسجيل ViewModels
//   // ========================
//   Get.put(
//       RegistrationViewModel(
//         customerRepo: Get.find<CustomerRepoImpl>(),
//         localStorage: Get.find<CustomerLocalStorage>(),
//         storeLocalStorage: Get.find<StoreLocalStorage>(), // مهم جدًا
//       ),
//       permanent: true);
//   // LoginViewMode
//   Get.put(
//       LoginViewModel(
//         localStorage: Get.find<CustomerLocalStorage>(),
//       ),
//       permanent: true);
//   // Get.put(
//   //   LoginViewModel(
//   //     localStorage: Get.find<CustomerLocalStorage>(),
//   //     storeLocalStorage: Get.find<StoreLocalStorage>(), // ✅ جديد
//   //     // customerRepo: Get.find<CustomerRepoImpl>(), // ✅ جديد
//   //   ),
//   //   permanent: true,
//   // );

//   Get.put(ProductViewModel(
//     productRepositoryImpl: Get.find<ProductRepositoryImpl>(),
//   ));

//   // ShoppingCartViewModel مسجل بشكل دائم
//   Get.put(
//     ShoppingCartViewModel(
//       cartRepositoryImpl: Get.find<CartRepositoryImpl>(),
//     ),
//     permanent: true,
//   );

//   Get.put(CategorieViewModel(
//     categoryRepositoryImpl: Get.find<CategorieRepositoryImpl>(),
//   ));

//   Get.put(
//     StoreViewModel(
//       api: Get.find<ApiImpl>(),
//       localStorage: Get.find<CustomerLocalStorage>(),
//     ),
//     permanent: true,
//   );

//   Get.put(OrderViewModel(
//     orderRepo: Get.find<ApiImpl>().orderRepo,
//   ));

//   // ========================
//   // ✅ تسجيل FavoriteStoresViewModel
//   // ========================
//   if (!Get.isRegistered<FavoriteStoresViewModel>()) {
//     Get.put(
//       FavoriteStoresViewModel(
//         storeStorage: Get.find<StoreLocalStorage>(),
//         customerStorage: Get.find<CustomerLocalStorage>(),
//         api: Get.find<ApiImpl>(),
//       ),
//       permanent: true,
//     );
//   }
//   // if (Get.isRegistered<FavoriteStoresViewModel>()) {
//   //   Get.delete<FavoriteStoresViewModel>(force: true);
//   // }

//   // Get.put(
//   //   FavoriteStoresViewModel(
//   //     storeStorage: Get.find<StoreLocalStorage>(),
//   //     customerStorage: Get.find<CustomerLocalStorage>(),
//   //     api: Get.find<ApiImpl>(),
//   //   ),
//   //   permanent: true,
//   // );
// }

// // ========================
// // Lottie و Price Helpers
// // ========================
// Future<LottieComposition?> customDecoder(List<int> bytes) {
//   return LottieComposition.decodeZip(bytes, filePicker: (files) {
//     return files.firstWhereOrNull(
//         (f) => f.name.startsWith('animations/') && f.name.endsWith('.json'));
//   });
// }

// String cleanPrice(String? priceString) {
//   if (priceString == null || priceString.isEmpty) {
//     return '0';
//   }

//   final clean = priceString.replaceAll(RegExp(r'[^\d.]'), '');
//   final price = num.tryParse(clean);

//   return price?.toString() ?? '0';
// }

// String translateOrderStatus(int code) {
//   switch (code) {
//     case 1:
//       return 'order_pending'.tr;
//     case 2:
//       return 'order_canceled'.tr;
//     case 3:
//       return 'order_delivered'.tr;
//     case 4:
//       return 'order_hold'.tr;
//     case 5:
//       return 'order_confirmed'.tr;
//     case 6:
//       return 'order_sending'.tr;
//     case 7:
//       return 'order_price_receiving'.tr;
//     case 8:
//       return 'order_warehouse_income'.tr;
//     case 9:
//       return 'order_replacing'.tr;
//     case 10:
//       return 'order_delivered_merchant'.tr;
//     case 11:
//       return 'order_ready_delivery'.tr;
//     case 12:
//       return 'order_duplicate'.tr;
//     case 13:
//       return 'order_customer_refused'.tr;
//     default:
//       return 'order_unknown'.tr;
//   }
// }
