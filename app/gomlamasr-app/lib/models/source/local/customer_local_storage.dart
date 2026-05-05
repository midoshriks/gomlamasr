import 'dart:convert';
import 'package:gomlamasr/models/dto/customer_dto.dart';
import 'package:shared_preferences/shared_preferences.dart';

class CustomerLocalStorage {
  final SharedPreferences sharedPreferences;

  static const _kCustomer = 'customer';
  static const _kStoreId = 'store_id';
  static const _kStoreName = 'store_name';
  static const _kStoreLogo = 'store_logo'; // 👈 أضفنا مفتاح جديد
  static const _kStoreAddress = 'store_address'; // 👈 NEW
  static const _kStoreMetaDescription = 'store_meta_description'; // 👈 NEW
  static const _kStoreFacebook_link = 'facebook_link'; // 👈 NEW
  static const _kStoreTelegram_link = 'telegram_link'; // 👈 NEW
  static const _kStoreWhatsapp_link = 'whatsapp_link'; // 👈 NEW
  static const _kToken = 'customer_token'; // 👈 NEW
  // static const _kFavoriteStores = 'favorite_stores'; // 👈 NEW

  CustomerLocalStorage({required this.sharedPreferences});

  /// حفظ بيانات العميل
  Future<void> saveCustomer(CustomerDto customer) async {
    final jsonString = jsonEncode(customer.toJson());
    await sharedPreferences.setString(_kCustomer, jsonString);
    if (customer.token != null) {
      await sharedPreferences.setString(_kToken, customer.token!); // ✅
    }
    if (customer.storeId != null) {
      await sharedPreferences.setInt(_kStoreId, customer.storeId!);
    }
  }

  /// يمكنك تمرير CustomerDto كامل أو فقط storeId حسب الحاجة
  // Future<void> saveCustomer(CustomerDto customer) async {
  //   final jsonString = jsonEncode(customer.toJson());
  //   await sharedPreferences.setString(_kCustomer, jsonString);

  //   if (customer.storeId != null) {
  //     await sharedPreferences.setInt(_kStoreId, customer.storeId!);
  //   }
  // }

  /// حفظ storeId
  Future<void> saveStoreId(int id) async {
    await sharedPreferences.setInt(_kStoreId, id);
  }

  /// حفظ اسم المتجر
  // Future<void> saveStoreDetails(String storeName) async {
  //   await sharedPreferences.setString(_kStoreName, storeName);
  // }

  Future<void> saveStoreDetails(String storeName) async {
    final value = storeName.trim();
    if (value.isEmpty) return;
    await sharedPreferences.setString(_kStoreName, value);
  }

  /// حفظ لوجو المتجر
  Future<void> saveStoreLogo(String? logo) async {
    await sharedPreferences.setString(_kStoreLogo, logo ?? "");
  }

  /// حفظ عنوان المتجر
  Future<void> saveStoreAddress(String? address) async {
    await sharedPreferences.setString(_kStoreAddress, address ?? "");
  }

  /// حفظ meta description
  Future<void> saveStoreMeta(String? meta) async {
    await sharedPreferences.setString(_kStoreMetaDescription, meta ?? "");
  }

  /// حفظ فيسبوك
  Future<void> saveFacebookLink(String? link) async {
    await sharedPreferences.setString(_kStoreFacebook_link, link ?? "");
  }

  /// حفظ تليجرام
  Future<void> saveTelegramLink(String? link) async {
    await sharedPreferences.setString(_kStoreTelegram_link, link ?? "");
  }

  /// حفظ واتساب
  Future<void> saveWhatsappLink(String? link) async {
    await sharedPreferences.setString(_kStoreWhatsapp_link, link ?? "");
  }

  /// استرجاع CustomerDto
  CustomerDto? getCustomer() {
    final jsonString = sharedPreferences.getString(_kCustomer);
    if (jsonString == null) return null;
    return CustomerDto.fromJson(jsonDecode(jsonString));
  }

  // getters
  int? get storeId => sharedPreferences.getInt(_kStoreId);
  set storeId(int? id) {
    if (id != null) {
      sharedPreferences.setInt(_kStoreId, id);
    } else {
      sharedPreferences.remove(_kStoreId);
    }
  }

  String? get storeName => sharedPreferences.getString(_kStoreName);
  set storeName(String? name) {
    if (name != null) {
      sharedPreferences.setString(_kStoreName, name);
    } else {
      sharedPreferences.remove(_kStoreName);
    }
  }

  String? get storeLogo => sharedPreferences.getString(_kStoreLogo); // 👈 مهم
  set storeLogo(String? logo) {
    if (logo != null) {
      sharedPreferences.setString(_kStoreLogo, logo);
    } else {
      sharedPreferences.remove(_kStoreLogo);
    }
  }

  String? get storeAddress =>
      sharedPreferences.getString(_kStoreAddress); // 👈 NEW
  set storeAddress(String? address) {
    if (address != null) {
      sharedPreferences.setString(_kStoreAddress, address);
    } else {
      sharedPreferences.remove(_kStoreAddress);
    }
  }

  String? get storeMetaDescription =>
      sharedPreferences.getString(_kStoreMetaDescription); // 👈 NEW
  String? get facebookLink => sharedPreferences.getString(_kStoreFacebook_link);
  String? get telegramLink => sharedPreferences.getString(_kStoreTelegram_link);
  String? get whatsappLink => sharedPreferences.getString(_kStoreWhatsapp_link);

  // ✅ أضف getter/token
  String? get token => sharedPreferences.getString(_kToken);
  set token(String? t) {
    if (t != null) {
      sharedPreferences.setString(_kToken, t);
    } else {
      sharedPreferences.remove(_kToken);
    }
  }

  bool hasStoreId() => sharedPreferences.containsKey(_kStoreId);

  /// حذف البيانات
  Future<void> clear() async {
    await sharedPreferences.remove(_kCustomer);
    await sharedPreferences.remove(_kStoreId);
    await sharedPreferences.remove(_kStoreName);
    await sharedPreferences.remove(_kStoreLogo);
    await sharedPreferences.remove(_kStoreAddress); // 👈 NEW
    await sharedPreferences.remove(_kStoreMetaDescription); // 👈 NEW
    await sharedPreferences.remove(_kStoreFacebook_link); // 👈 NEW
    await sharedPreferences.remove(_kStoreTelegram_link); // 👈 NEW
    await sharedPreferences.remove(_kStoreWhatsapp_link); // 👈 NEW
    await sharedPreferences.remove(_kToken); // 👈 NEW
    // await sharedPreferences.remove(_kFavoriteStores); // 👈 NEW
  }

  //  حذف البيانات المتجر
  Future<void> clearStoreOnly() async {
    await sharedPreferences.remove(_kStoreId);
    await sharedPreferences.remove(_kStoreName);
    await sharedPreferences.remove(_kStoreLogo);
    await sharedPreferences.remove(_kStoreAddress);
    await sharedPreferences.remove(_kStoreMetaDescription);
    await sharedPreferences.remove(_kStoreFacebook_link);
    await sharedPreferences.remove(_kStoreTelegram_link);
    await sharedPreferences.remove(_kStoreWhatsapp_link);
  }
}

// ===================== ASSETS CODE ============================

// import 'dart:convert';
// import 'package:gomlamasr/models/dto/customer_dto.dart';
// import 'package:shared_preferences/shared_preferences.dart';

// class CustomerLocalStorage {
//   final SharedPreferences sharedPreferences;
//   static const _kCustomer = 'customer';
//   static const _kStoreId = 'store_id';
//   static const _kStoreName = 'store_name';

//   CustomerLocalStorage({required this.sharedPreferences});

//   /// حفظ كامل الـ Customer كـ JSON
//   Future<void> saveCustomer(CustomerDto customer) async {
//     final jsonString = jsonEncode(customer.toJson());
//     await sharedPreferences.setString(_kCustomer, jsonString);

//     // احفظ storeId منفصلًا أيضاً ليسهل الوصول إليه من Api layer
//     if (customer.storeId != null) {
//       await sharedPreferences.setInt(_kStoreId, customer.storeId!);
//     }
//   }

//   /// حفظ storeId مستقل (لو تريد حفظه مباشرة من الكود الذي يدخل المستخدم)
//   Future<void> saveStoreId(int id) async {
//     await sharedPreferences.setInt(_kStoreId, id);
//   }

//   Future<void> saveStoreDetails(String storeName) async {
//     await sharedPreferences.setString(_kStoreName, storeName);
//   }

//   /// استرجاع CustomerDto كاملاً (أو null)
//   CustomerDto? getCustomer() {
//     final jsonString = sharedPreferences.getString(_kCustomer);
//     if (jsonString == null) return null;
//     final Map<String, dynamic> jsonMap = jsonDecode(jsonString);
//     return CustomerDto.fromJson(jsonMap);
//   }

//   /// هل يوجد StoreId محفوظ؟
//   bool hasStoreId() => sharedPreferences.containsKey(_kStoreId);

//   /// استرجاع StoreId (أو null)
//   int? get storeId => sharedPreferences.getInt(_kStoreId);
//   String? get storeName => sharedPreferences.getString(_kStoreName);

//   /// حذف كامل بيانات العميل + storeId
//   Future<void> clear() async {
//     await sharedPreferences.remove(_kCustomer);
//     await sharedPreferences.remove(_kStoreId);
//   }
// }
