import 'dart:convert';
import 'package:shared_preferences/shared_preferences.dart';

class StoreLocalStorage {
  final SharedPreferences sharedPreferences;

  static const _kFavoriteStores = 'favorite_stores';

  StoreLocalStorage({required this.sharedPreferences});

  List<Map<String, dynamic>> getFavoriteStores() {
    final jsonString = sharedPreferences.getString(_kFavoriteStores);
    if (jsonString == null) return [];
    return List<Map<String, dynamic>>.from(jsonDecode(jsonString));
  }

  Future<void> saveFavoriteStores(List<Map<String, dynamic>> stores) async {
    await sharedPreferences.setString(
      _kFavoriteStores,
      jsonEncode(stores),
    );
  }

  Future<void> addStore({
    required int code,
    required String storeNameEn,
    String? storeLogo,
  }) async {
    final name = storeNameEn.trim();
    if (name.isEmpty) return;

    final stores = getFavoriteStores();
    if (stores.any((s) => s['code'] == code)) return;

    stores.add({
      'code': code,
      'store_name_en': name,
      'store_logo': storeLogo,
    });

    await saveFavoriteStores(stores);
  }

  Future<void> removeStore(int code) async {
    final stores = getFavoriteStores();
    stores.removeWhere((s) => s['code'] == code);
    await saveFavoriteStores(stores);
  }

  bool hasStores() => getFavoriteStores().isNotEmpty;

  Future<void> clear() async {
    await sharedPreferences.remove(_kFavoriteStores);
  }

  // ✅ NEW - تزامن المتاجر المتابعة مع اللي جاي من السيرفر (followed_shops)
  /// بياخد List جاية من الـ API response (key: followed_shops) ويحولها لصيغة الـ local
  /// بيمسح الـ local القديم ويحط اللي جاي من السيرفر (السيرفر هو المصدر)
  Future<void> syncFollowedShops(List<dynamic>? followedShops) async {
    if (followedShops == null || followedShops.isEmpty) {
      // لو السيرفر مرجعش متاجر، سيب الـ local زي ما هو (احتياطي لو في مشكلة في الشبكة)
      return;
    }

    final List<Map<String, dynamic>> normalizedStores = [];

    for (final shop in followedShops) {
      if (shop is! Map) continue;
      final shopMap = Map<String, dynamic>.from(shop);

      // ✅ استخراج الـ ID - السيرفر بيرجعه كـ id
      final dynamic idRaw = shopMap['id'] ?? shopMap['code'];
      final int? code = idRaw is int
          ? idRaw
          : (idRaw != null ? int.tryParse(idRaw.toString()) : null);
      if (code == null) continue;

      // ✅ استخراج الاسم - السيرفر بيرجعه كـ store_name
      final String storeName = (shopMap['store_name'] ??
              shopMap['store_name_en'] ??
              shopMap['name'] ??
              '')
          .toString()
          .trim();
      if (storeName.isEmpty) continue;

      // ✅ الـ logo قد يكون موجود أو لا
      final String? storeLogo = shopMap['store_logo']?.toString();

      normalizedStores.add({
        'code': code,
        'store_name_en': storeName,
        'store_logo': storeLogo,
        // بيانات إضافية للاستفادة منها في الشاشة (اختياري)
        if (shopMap['store_address'] != null)
          'store_address': shopMap['store_address'],
        if (shopMap['state'] != null) 'state': shopMap['state'],
        if (shopMap['city'] != null) 'city': shopMap['city'],
      });
    }

    if (normalizedStores.isNotEmpty) {
      await saveFavoriteStores(normalizedStores);
    }
  }
}

// =====================================================================

// import 'dart:convert';
// import 'package:shared_preferences/shared_preferences.dart';

// class StoreLocalStorage {
//   final SharedPreferences sharedPreferences;

//   static const _kFavoriteStores = 'favorite_stores';

//   StoreLocalStorage({required this.sharedPreferences});

//   List<Map<String, dynamic>> getFavoriteStores() {
//     final jsonString = sharedPreferences.getString(_kFavoriteStores);
//     if (jsonString == null) return [];
//     return List<Map<String, dynamic>>.from(jsonDecode(jsonString));
//   }

//   Future<void> saveFavoriteStores(List<Map<String, dynamic>> stores) async {
//     await sharedPreferences.setString(
//       _kFavoriteStores,
//       jsonEncode(stores),
//     );
//   }

//   // Future<void> addStore({
//   //   required int code,
//   //   required String storeNameEn,
//   //   String? storeLogo,
//   // }) async {
//   //   final stores = getFavoriteStores();
//   //   if (stores.any((s) => s['code'] == code)) return;

//   //   stores.add({
//   //     'code': code,
//   //     'store_name_en': storeNameEn, // ✅ نفس اسم الـ API
//   //     'store_logo': storeLogo, // ✅ جديد
//   //   });

//   //   await saveFavoriteStores(stores);
//   // }

//   Future<void> addStore({
//     required int code,
//     required String storeNameEn,
//     String? storeLogo,
//   }) async {
//     final name = storeNameEn.trim();
//     if (name.isEmpty) return;

//     final stores = getFavoriteStores();
//     if (stores.any((s) => s['code'] == code)) return;

//     stores.add({
//       'code': code,
//       'store_name_en': name,
//       'store_logo': storeLogo,
//     });

//     await saveFavoriteStores(stores);
//   }

//   Future<void> removeStore(int code) async {
//     final stores = getFavoriteStores();
//     stores.removeWhere((s) => s['code'] == code);
//     await saveFavoriteStores(stores);
//   }

//   bool hasStores() => getFavoriteStores().isNotEmpty;

//   Future<void> clear() async {
//     await sharedPreferences.remove(_kFavoriteStores);
//   }
// }
