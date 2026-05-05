import 'package:flutter/foundation.dart';
import 'package:get/get.dart';
import 'package:gomlamasr/models/dto/cart.dart';
import 'package:gomlamasr/models/source/local/customer_local_storage.dart';
import 'package:shared_preferences/shared_preferences.dart';

const cachedCartItemListKey = 'CACHED_CART_ITEM_LIST';

abstract class CartLocalStorage {
  Future<bool> saveCartItem({required CartItem cartItem});
  Future<bool> removeCartItem({required CartItem cartItem});
  List<CartItem>? loadCartItemList();
  CartItem? loadCartItem({required BigInt cartItemId});
  CartItem? loadCartItemWithAttributes({
    required String productId,
    required Map<int?, int?> selectedAttributes,
  });
  Future<bool> updateCartItem({required CartItem cartItem});
  Future<bool> saveCartItemList(List<CartItem> cartItemList);
}

class CartLocalStorageImpl implements CartLocalStorage {
  final SharedPreferences _sharedPref;
  final CustomerLocalStorage _customerStorage; // 🔹 اعتمدنا على storeId من هنا

  CartLocalStorageImpl({
    required SharedPreferences sharedPreferences,
    required CustomerLocalStorage customerStorage,
  })  : _sharedPref = sharedPreferences,
        _customerStorage = customerStorage;

  // 🔹 المفتاح يحسب نفسه حسب storeId الحالي
  String get _key => 'CACHED_CART_ITEM_LIST_${_customerStorage.storeId ?? "0"}';

  @override
  List<CartItem>? loadCartItemList() {
    final jsonList = _sharedPref.getStringList(_key);
    return jsonList?.map((e) => CartItem.fromRawJson(e)).toList();
  }

  @override
  Future<bool> saveCartItem({required CartItem cartItem}) async {
    final jsonList = _sharedPref.getStringList(_key) ?? [];
    jsonList.add(cartItem.toRawJson());
    return _sharedPref.setStringList(_key, jsonList);
  }

  @override
  Future<bool> removeCartItem({required CartItem cartItem}) async {
    final jsonCartItems = _sharedPref.getStringList(_key);
    if (jsonCartItems == null) return false;

    final items = jsonCartItems.map((e) => CartItem.fromRawJson(e)).toList();

    items.removeWhere((item) =>
        item.id == cartItem.id &&
        mapEquals(item.selectedAttributes, cartItem.selectedAttributes));

    final updated = items.map((e) => e.toRawJson()).toList();

    return _sharedPref.setStringList(_key, updated);
  }

  @override
  CartItem? loadCartItem({required BigInt cartItemId}) {
    final jsonCartItems = _sharedPref.getStringList(_key);
    if (jsonCartItems == null) return null;

    try {
      final items = jsonCartItems.map((e) => CartItem.fromRawJson(e)).toList();
      return items.firstWhereOrNull((item) => item.id == cartItemId.toString());
    } catch (e) {
      return null;
    }
  }

  @override
  CartItem? loadCartItemWithAttributes({
    required String productId,
    required Map<int?, int?> selectedAttributes,
  }) {
    final jsonCartItems = _sharedPref.getStringList(_key);
    if (jsonCartItems == null) return null;

    final items = jsonCartItems.map((e) => CartItem.fromRawJson(e)).toList();

    for (var item in items) {
      if (item.id == productId &&
          mapEquals(item.selectedAttributes, selectedAttributes)) {
        return item;
      }
    }

    return null;
  }

  @override
  Future<bool> updateCartItem({required CartItem cartItem}) async {
    final jsonCartItems = _sharedPref.getStringList(_key);
    if (jsonCartItems == null) return false;

    final items = jsonCartItems.map((e) => CartItem.fromRawJson(e)).toList();

    final index = items.indexWhere((item) =>
        item.id == cartItem.id &&
        mapEquals(item.selectedAttributes, cartItem.selectedAttributes));

    if (index != -1) {
      items[index] = cartItem;
      final updated = items.map((e) => e.toRawJson()).toList();
      return _sharedPref.setStringList(_key, updated);
    }

    return false;
  }

  @override
  Future<bool> saveCartItemList(List<CartItem> cartItemList) {
    final jsonList = cartItemList.map((e) => e.toRawJson()).toList();
    return _sharedPref.setStringList(_key, jsonList);
  }
}

// import 'package:flutter/foundation.dart';
// import 'package:gomlamasr/models/dto/cart.dart';
// import 'package:shared_preferences/shared_preferences.dart';

// const cachedCartItemListKey = 'CACHED_CART_ITEM_LIST';

// abstract class CartLocalStorage {
//   Future<bool> saveCartItem({required CartItem cartItem});
//   Future<bool> removeCartItem({required CartItem cartItem});
//   List<CartItem>? loadCartItemList();
//   CartItem? loadCartItem({required BigInt cartItemId});
//   CartItem? loadCartItemWithAttributes({
//     required String productId,
//     required Map<int?, int?> selectedAttributes,
//   });
//   Future<bool> updateCartItem({required CartItem cartItem});
//   Future<bool> saveCartItemList(List<CartItem> cartItemList);
// }

// class CartLocalStorageImpl implements CartLocalStorage {
//   final SharedPreferences _sharedPref;
//   final String _key;

//   CartLocalStorageImpl({
//     required SharedPreferences sharedPreferences,
//   })  : _sharedPref = sharedPreferences,
//         _key = cachedCartItemListKey;

//   @visibleForTesting
//   static String getKeyToList(int page) {
//     return '${cachedCartItemListKey}_$page';
//   }

//   @override
//   List<CartItem>? loadCartItemList() {
//     final jsonList = _sharedPref.getStringList(_key);
//     return jsonList?.map((e) => CartItem.fromRawJson(e)).toList();
//   }

//   @override
//   Future<bool> saveCartItem({required CartItem cartItem}) async {
//     final jsonList = _sharedPref.getStringList(_key) ?? [];
//     jsonList.add(cartItem.toRawJson());
//     return _sharedPref.setStringList(_key, jsonList);
//   }

//   @override
//   Future<bool> removeCartItem({required CartItem cartItem}) async {
//     final jsonCartItems = _sharedPref.getStringList(_key);
//     if (jsonCartItems == null) return false;

//     final items = jsonCartItems.map((e) => CartItem.fromRawJson(e)).toList();

//     items.removeWhere((item) =>
//         item.id == cartItem.id &&
//         mapEquals(item.selectedAttributes, cartItem.selectedAttributes));

//     final updated = items.map((e) => e.toRawJson()).toList();

//     return _sharedPref.setStringList(_key, updated);
//   }

//   @override
//   CartItem? loadCartItem({required BigInt cartItemId}) {
//     final jsonCartItems = _sharedPref.getStringList(_key);
//     if (jsonCartItems == null) return null;

//     try {
//       return jsonCartItems.map((e) => CartItem.fromRawJson(e)).firstWhere(
//             (item) => item.id == cartItemId.toString(),
//             orElse: () => CartItem(
//                 id: "",
//                 imagefrontsmallurl: "",
//                 imagefronturl: "",
//                 productname: "",
//                 itemQuantity: 0,
//                 quantity: '',
//                 price: '',
//                 categories: ''),
//           );
//     } catch (e) {
//       return null;
//     }
//   }

//   CartItem? loadCartItemWithAttributes({
//     required String productId,
//     required Map<int?, int?> selectedAttributes,
//   }) {
//     final jsonCartItems = _sharedPref.getStringList(_key);
//     if (jsonCartItems == null) return null;

//     final items = jsonCartItems.map((e) => CartItem.fromRawJson(e)).toList();

//     for (var item in items) {
//       if (item.id == productId &&
//           mapEquals(item.selectedAttributes, selectedAttributes)) {
//         return item;
//       }
//     }

//     return null; // ✅ هنا نرجع null بأمان
//   }

//   @override
//   Future<bool> updateCartItem({required CartItem cartItem}) async {
//     final jsonCartItems = _sharedPref.getStringList(_key);
//     if (jsonCartItems == null) return false;

//     final items = jsonCartItems.map((e) => CartItem.fromRawJson(e)).toList();

//     final index = items.indexWhere((item) =>
//         item.id == cartItem.id &&
//         mapEquals(item.selectedAttributes, cartItem.selectedAttributes));

//     if (index != -1) {
//       items[index] = cartItem;
//       final updated = items.map((e) => e.toRawJson()).toList();
//       return _sharedPref.setStringList(_key, updated);
//     }

//     return false;
//   }

//   @override
//   Future<bool> saveCartItemList(List<CartItem> cartItemList) {
//     final jsonList = cartItemList.map((e) => e.toRawJson()).toList();
//     return _sharedPref.setStringList(_key, jsonList);
//   }
// }
