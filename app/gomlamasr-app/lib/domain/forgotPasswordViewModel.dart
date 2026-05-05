// lib/domain/forgotPasswordViewModel.dart
import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:gomlamasr/models/customer_repo_impl.dart';
import 'package:gomlamasr/models/dto/customer_dto.dart';
import 'package:gomlamasr/models/source/local/customer_local_storage.dart';
import 'package:gomlamasr/models/source/local/store_local_storage.dart';
import 'package:gomlamasr/domain/storeViewModel.dart';

class ForgotPasswordViewModel extends GetxController {
  // ========================================================================
  // Controllers
  // ========================================================================
  final TextEditingController phoneController = TextEditingController();
  final TextEditingController emailController = TextEditingController();
  final TextEditingController codeController = TextEditingController();
  final TextEditingController passwordController = TextEditingController();
  final TextEditingController passwordConfirmController =
      TextEditingController();

  // ========================================================================
  // Observables
  // ========================================================================
  final RxBool isLoading = false.obs;
  final RxBool obscurePassword = true.obs;
  final RxBool obscureConfirm = true.obs;

  // ✅ الطريقة اللي اختارها المستخدم (phone أو email)
  final RxString selectedMethod = 'phone'.obs; // 'phone' or 'email'

  // ✅ الـ phone المحفوظ من الـ response (مطلوب في reset-password)
  // حتى لو المستخدم دخل بالإيميل، السيرفر بيرجع phone_masked
  String _phoneForReset = '';
  String get phoneForReset => _phoneForReset;

  // ✅ رسالة التأكيد (مثلاً: "تم إرسال الكود على a***d@example.com")
  final RxString confirmationMessage = ''.obs;
  final RxString sentVia = ''.obs; // 'whatsapp' or 'email'
  final RxString maskedContact = ''.obs;

  // ========================================================================
  // Dependencies (lazy - safe get)
  // ========================================================================
  CustomerRepoImpl? get _repo {
    try {
      return Get.isRegistered<CustomerRepoImpl>()
          ? Get.find<CustomerRepoImpl>()
          : null;
    } catch (_) {
      return null;
    }
  }

  CustomerLocalStorage? get _localStorage {
    try {
      return Get.isRegistered<CustomerLocalStorage>()
          ? Get.find<CustomerLocalStorage>()
          : null;
    } catch (_) {
      return null;
    }
  }

  StoreLocalStorage? get _storeStorage {
    try {
      return Get.isRegistered<StoreLocalStorage>()
          ? Get.find<StoreLocalStorage>()
          : null;
    } catch (_) {
      return null;
    }
  }

  @override
  void onClose() {
    phoneController.dispose();
    emailController.dispose();
    codeController.dispose();
    passwordController.dispose();
    passwordConfirmController.dispose();
    super.onClose();
  }

  // ✅ مسح كل الحقول لما تفتح الشاشة من الأول
  void clearAll() {
    phoneController.clear();
    emailController.clear();
    codeController.clear();
    passwordController.clear();
    passwordConfirmController.clear();
    _phoneForReset = '';
    confirmationMessage.value = '';
    sentVia.value = '';
    maskedContact.value = '';
    selectedMethod.value = 'phone';
    obscurePassword.value = true;
    obscureConfirm.value = true;
  }

  // ========================================================================
  // STEP 1A - إرسال الكود بالهاتف
  // ========================================================================
  Future<void> sendCodeByPhone() async {
    final phone = phoneController.text.trim();

    if (phone.isEmpty || phone.length < 11) {
      Get.snackbar('خطأ', 'من فضلك أدخل رقم هاتف صحيح',
          snackPosition: SnackPosition.BOTTOM);
      return;
    }

    final repo = _repo;
    if (repo == null) {
      Get.snackbar('خطأ', 'حدث خطأ في الاتصال',
          snackPosition: SnackPosition.BOTTOM);
      return;
    }

    isLoading.value = true;
    try {
      final res = await repo.forgotPasswordByPhone(phone: phone);

      print('📦 ForgotPassword response: $res');

      // ✅ السيرفر دايماً بيرجع 200 حتى لو الرقم مش موجود (أمان)
      // بنتابع بناءاً على وجود sent_via
      final message = res['message']?.toString() ?? '';
      final via = res['sent_via']?.toString() ?? '';
      final masked = res['masked']?.toString() ?? '';

      if (via.isNotEmpty) {
        // ✅ الكود اتبعت بنجاح
        _phoneForReset = phone;
        sentVia.value = via;
        maskedContact.value = masked;
        confirmationMessage.value = message;

        // ✅ روح لشاشة إدخال الكود
        Get.toNamed('/verify-otp');
      } else {
        // ✅ الرقم مش موجود أو رسالة عامة
        Get.snackbar('تم', message,
            snackPosition: SnackPosition.BOTTOM,
            backgroundColor: Colors.blue.withOpacity(0.2));
      }
    } catch (e) {
      print('❌ sendCodeByPhone error: $e');
      Get.snackbar('خطأ', 'حدث خطأ غير متوقع',
          snackPosition: SnackPosition.BOTTOM);
    } finally {
      isLoading.value = false;
    }
  }

  // ========================================================================
  // STEP 1B - إرسال الكود بالإيميل
  // ========================================================================
  Future<void> sendCodeByEmail() async {
    final email = emailController.text.trim();

    if (email.isEmpty || !GetUtils.isEmail(email)) {
      Get.snackbar('خطأ', 'من فضلك أدخل بريد إلكتروني صحيح',
          snackPosition: SnackPosition.BOTTOM);
      return;
    }

    final repo = _repo;
    if (repo == null) {
      Get.snackbar('خطأ', 'حدث خطأ في الاتصال',
          snackPosition: SnackPosition.BOTTOM);
      return;
    }

    isLoading.value = true;
    try {
      final res = await repo.forgotPasswordByEmail(email: email);
      print('📦 ForgotPasswordEmail response: $res');

      final message = res['message']?.toString() ?? '';
      final via = res['sent_via']?.toString() ?? '';
      final masked = res['masked']?.toString() ?? '';

      if (via == 'email') {
        final phone = res['phone']?.toString() ?? '';
        print('📱 phone from response: $phone');
        _phoneForReset = phone;
        sentVia.value = via;
        maskedContact.value = masked;
        confirmationMessage.value = message;

        Get.toNamed('/verify-otp');
        Get.snackbar('تم', message,
            snackPosition: SnackPosition.BOTTOM,
            backgroundColor: Colors.green.withOpacity(0.2),
            colorText: Colors.black);
      } else {
        Get.snackbar('خطأ', message,
            snackPosition: SnackPosition.BOTTOM,
            backgroundColor: Colors.red.withOpacity(0.2));
      }
    } catch (e) {
      print('❌ sendCodeByEmail error: $e');
      Get.snackbar('خطأ', 'حدث خطأ غير متوقع',
          snackPosition: SnackPosition.BOTTOM);
    } finally {
      isLoading.value = false;
    }
  }

  // ========================================================================
  // STEP 2 - التحقق من الكود + تغيير الباسورد
  // ========================================================================
  Future<void> resetPassword() async {
    final code = codeController.text.trim();
    final password = passwordController.text;
    final confirm = passwordConfirmController.text;

    final phone = _phoneForReset.isNotEmpty
        ? _phoneForReset
        : phoneController.text.trim();

    if (phone.isEmpty || phone.length < 11) {
      Get.snackbar('خطأ', 'من فضلك أدخل رقم الهاتف',
          snackPosition: SnackPosition.BOTTOM);
      return;
    }

    if (code.length != 6) {
      Get.snackbar('خطأ', 'الكود لازم يكون 6 أرقام',
          snackPosition: SnackPosition.BOTTOM);
      return;
    }

    if (password.length < 6) {
      Get.snackbar('خطأ', 'كلمة المرور لازم تكون 6 أحرف على الأقل',
          snackPosition: SnackPosition.BOTTOM);
      return;
    }

    if (password != confirm) {
      Get.snackbar('خطأ', 'كلمة المرور وتأكيدها غير متطابقين',
          snackPosition: SnackPosition.BOTTOM);
      return;
    }

    final repo = _repo;
    if (repo == null) {
      Get.snackbar('خطأ', 'حدث خطأ في الاتصال',
          snackPosition: SnackPosition.BOTTOM);
      return;
    }

    isLoading.value = true;
    try {
      final res = await repo.resetPassword(
        phone: phone,
        code: code,
        password: password,
        passwordConfirmation: confirm,
      );

      print('📦 ResetPassword response: $res');

      final token = res['token']?.toString();
      final customerJson = res['customer'];
      final message = res['message']?.toString() ?? 'تم تغيير كلمة المرور';

      if (token != null && customerJson is Map<String, dynamic>) {
        // ✅ 1) حفظ الـ customer مع الـ token
        customerJson['token'] = token;
        final customer = CustomerDto.fromJson(customerJson);
        await _localStorage?.saveCustomer(customer);
        print('✅ Reset: Customer saved: ${customer.name}');

        // ✅ 2) جيب البروفايل من السيرفر عشان نحصل على current_shop و followed_shops
        await _loadStoresAfterReset(token);

        Get.snackbar('تم ✅', message,
            backgroundColor: Colors.green.withOpacity(0.2),
            colorText: Colors.black,
            snackPosition: SnackPosition.TOP);

        // ✅ روح للـ dashboard مباشرة
        clearAll();
        Get.offAllNamed('/dashboard');
      } else {
        // ✅ خطأ من السيرفر (كود غلط أو انتهت صلاحيته)
        final errorMsg =
            res['message']?.toString() ?? res['error']?.toString() ?? 'حدث خطأ';
        Get.snackbar('خطأ', errorMsg,
            snackPosition: SnackPosition.BOTTOM,
            backgroundColor: Colors.red.withOpacity(0.2),
            colorText: Colors.black);
      }
    } catch (e) {
      print('❌ resetPassword error: $e');
      Get.snackbar('خطأ', 'حدث خطأ غير متوقع',
          snackPosition: SnackPosition.BOTTOM);
    } finally {
      isLoading.value = false;
    }
  }

  // ========================================================================
  // ✅ بعد الـ reset - نجيب المتاجر من السيرفر (زي الـ login)
  // ========================================================================
  Future<void> _loadStoresAfterReset(String token) async {
    try {
      final repo = _repo;
      final localStorage = _localStorage;
      final storeStorage = _storeStorage;

      if (repo == null || localStorage == null) return;

      // ✅ جيب البروفايل من السيرفر
      final profileRes = await repo.getProfile(token: token);
      print('✅ Reset: Profile response keys: \${profileRes.keys}');

      // ✅ حفظ الـ followed_shops
      final followedShops = profileRes['followed_shops'];
      if (followedShops is List && storeStorage != null) {
        try {
          await storeStorage.syncFollowedShops(followedShops);
          print('✅ Reset: Synced \${followedShops.length} followed shops');
        } catch (e) {
          print('⚠️ Reset: Error syncing followed shops: \$e');
        }
      }

      // ✅ حفظ الـ current_shop
      final currentShop = profileRes['current_shop'];
      if (currentShop is Map<String, dynamic>) {
        await _saveCurrentShop(currentShop, localStorage);
      } else if (followedShops is List && followedShops.isNotEmpty) {
        // لو مفيش current_shop، خد أول متجر من followed
        final firstShop = followedShops.first;
        if (firstShop is Map<String, dynamic>) {
          await _saveCurrentShop(firstShop, localStorage);
        }
      }

      // ✅ reload StoreViewModel عشان يحمل البانرات والمنتجات
      if (Get.isRegistered<StoreViewModel>()) {
        Get.find<StoreViewModel>().loadStores();
        print('✅ Reset: StoreViewModel.loadStores() called');
      }
    } catch (e) {
      print('❌ Reset: Error loading stores after reset: \$e');
      // حتى لو فشل، التطبيق هيشتغل - بس ممكن يكون مفيش بانرات
    }
  }

  // ✅ حفظ بيانات المتجر الحالي
  Future<void> _saveCurrentShop(
    Map<String, dynamic> shop,
    CustomerLocalStorage localStorage,
  ) async {
    try {
      final dynamic rawId = shop['id'] ?? shop['code'];
      final int? storeId = rawId is int
          ? rawId
          : (rawId != null ? int.tryParse(rawId.toString()) : null);

      if (storeId == null) return;

      final String storeName = (shop['store_name'] ??
              shop['store_name_en'] ??
              shop['name'] ??
              'متجر')
          .toString();
      final String storeAddress =
          (shop['store_address'] ?? shop['address'] ?? '').toString();

      await localStorage.saveStoreId(storeId);
      await localStorage.saveStoreDetails(storeName);
      await localStorage.saveStoreAddress(storeAddress);

      print('✅ Reset: Current shop saved: \$storeName (id: \$storeId)');
    } catch (e) {
      print('❌ Reset: Error saving current shop: \$e');
    }
  }
}
// ===============================================================

// // lib/domain/forgotPasswordViewModel.dart
// import 'package:flutter/material.dart';
// import 'package:get/get.dart';
// import 'package:gomlamasr/models/customer_repo_impl.dart';
// import 'package:gomlamasr/models/dto/customer_dto.dart';
// import 'package:gomlamasr/models/source/local/customer_local_storage.dart';
// import 'package:gomlamasr/models/source/local/store_local_storage.dart';
// import 'package:gomlamasr/domain/storeViewModel.dart';

// class ForgotPasswordViewModel extends GetxController {
//   // ========================================================================
//   // Controllers
//   // ========================================================================
//   final TextEditingController phoneController = TextEditingController();
//   final TextEditingController emailController = TextEditingController();
//   final TextEditingController codeController = TextEditingController();
//   final TextEditingController passwordController = TextEditingController();
//   final TextEditingController passwordConfirmController =
//       TextEditingController();

//   // ========================================================================
//   // Observables
//   // ========================================================================
//   final RxBool isLoading = false.obs;
//   final RxBool obscurePassword = true.obs;
//   final RxBool obscureConfirm = true.obs;

//   // ✅ الطريقة اللي اختارها المستخدم (phone أو email)
//   final RxString selectedMethod = 'phone'.obs; // 'phone' or 'email'

//   // ✅ الـ phone المحفوظ من الـ response (مطلوب في reset-password)
//   // حتى لو المستخدم دخل بالإيميل، السيرفر بيرجع phone_masked
//   String _phoneForReset = '';
//   String get phoneForReset => _phoneForReset;

//   // ✅ رسالة التأكيد (مثلاً: "تم إرسال الكود على a***d@example.com")
//   final RxString confirmationMessage = ''.obs;
//   final RxString sentVia = ''.obs; // 'whatsapp' or 'email'
//   final RxString maskedContact = ''.obs;

//   // ========================================================================
//   // Dependencies (lazy - safe get)
//   // ========================================================================
//   CustomerRepoImpl? get _repo {
//     try {
//       return Get.isRegistered<CustomerRepoImpl>()
//           ? Get.find<CustomerRepoImpl>()
//           : null;
//     } catch (_) {
//       return null;
//     }
//   }

//   CustomerLocalStorage? get _localStorage {
//     try {
//       return Get.isRegistered<CustomerLocalStorage>()
//           ? Get.find<CustomerLocalStorage>()
//           : null;
//     } catch (_) {
//       return null;
//     }
//   }

//   StoreLocalStorage? get _storeStorage {
//     try {
//       return Get.isRegistered<StoreLocalStorage>()
//           ? Get.find<StoreLocalStorage>()
//           : null;
//     } catch (_) {
//       return null;
//     }
//   }

//   @override
//   void onClose() {
//     phoneController.dispose();
//     emailController.dispose();
//     codeController.dispose();
//     passwordController.dispose();
//     passwordConfirmController.dispose();
//     super.onClose();
//   }

//   // ✅ مسح كل الحقول لما تفتح الشاشة من الأول
//   void clearAll() {
//     phoneController.clear();
//     emailController.clear();
//     codeController.clear();
//     passwordController.clear();
//     passwordConfirmController.clear();
//     _phoneForReset = '';
//     confirmationMessage.value = '';
//     sentVia.value = '';
//     maskedContact.value = '';
//     selectedMethod.value = 'phone';
//     obscurePassword.value = true;
//     obscureConfirm.value = true;
//   }

//   // ========================================================================
//   // STEP 1A - إرسال الكود بالهاتف
//   // ========================================================================
//   Future<void> sendCodeByPhone() async {
//     final phone = phoneController.text.trim();

//     if (phone.isEmpty || phone.length < 11) {
//       Get.snackbar('خطأ', 'من فضلك أدخل رقم هاتف صحيح',
//           snackPosition: SnackPosition.BOTTOM);
//       return;
//     }

//     final repo = _repo;
//     if (repo == null) {
//       Get.snackbar('خطأ', 'حدث خطأ في الاتصال',
//           snackPosition: SnackPosition.BOTTOM);
//       return;
//     }

//     isLoading.value = true;
//     try {
//       final res = await repo.forgotPasswordByPhone(phone: phone);

//       print('📦 ForgotPassword response: $res');

//       // ✅ السيرفر دايماً بيرجع 200 حتى لو الرقم مش موجود (أمان)
//       // بنتابع بناءاً على وجود sent_via
//       final message = res['message']?.toString() ?? '';
//       final via = res['sent_via']?.toString() ?? '';
//       final masked = res['masked']?.toString() ?? '';

//       if (via.isNotEmpty) {
//         // ✅ الكود اتبعت بنجاح
//         _phoneForReset = phone;
//         sentVia.value = via;
//         maskedContact.value = masked;
//         confirmationMessage.value = message;

//         // ✅ روح لشاشة إدخال الكود
//         Get.toNamed('/verify-otp');
//       } else {
//         // ✅ الرقم مش موجود أو رسالة عامة
//         Get.snackbar('تم', message,
//             snackPosition: SnackPosition.BOTTOM,
//             backgroundColor: Colors.blue.withOpacity(0.2));
//       }
//     } catch (e) {
//       print('❌ sendCodeByPhone error: $e');
//       Get.snackbar('خطأ', 'حدث خطأ غير متوقع',
//           snackPosition: SnackPosition.BOTTOM);
//     } finally {
//       isLoading.value = false;
//     }
//   }

//   // ========================================================================
//   // STEP 1B - إرسال الكود بالإيميل
//   // ========================================================================
//   Future<void> sendCodeByEmail() async {
//     final email = emailController.text.trim();

//     if (email.isEmpty || !GetUtils.isEmail(email)) {
//       Get.snackbar('خطأ', 'من فضلك أدخل بريد إلكتروني صحيح',
//           snackPosition: SnackPosition.BOTTOM);
//       return;
//     }

//     final repo = _repo;
//     if (repo == null) {
//       Get.snackbar('خطأ', 'حدث خطأ في الاتصال',
//           snackPosition: SnackPosition.BOTTOM);
//       return;
//     }

//     isLoading.value = true;
//     try {
//       final res = await repo.forgotPasswordByEmail(email: email);

//       print('📦 ForgotPasswordEmail response: $res');

//       final message = res['message']?.toString() ?? '';
//       final via = res['sent_via']?.toString() ?? '';
//       final masked = res['masked']?.toString() ?? '';
//       // ✅ مهم جداً - الـ phone_masked بيجي في الـ response لو بعتنا بالإيميل
//       // السيرفر بيحفظ الكود بالـ phone ومحتاجينه في reset
//       final phoneMasked = res['phone_masked']?.toString() ?? '';

//       if (via == 'email') {
//         // ✅ السيرفر مش بيرجع الـ phone كاملاً لأسباب أمنية
//         // هنحفظ الإيميل عشان نعرف المستخدم يعمل reset
//         // الحل: نبعت الإيميل في reset-password بدل الهاتف
//         // لكن الـ backend محتاج phone - يبقى نحتاج نسأل المستخدم رقمه
//         // أو نستخدم phone_masked كـ hint

//         // ✅ هنا: لو السيرفر رجع phone مخزن - استخدمه
//         // لو لأ - المستخدم هيدخل رقمه في شاشة الـ OTP
//         sentVia.value = via;
//         maskedContact.value = masked;
//         confirmationMessage.value = message;

//         // ✅ روح لشاشة إدخال الكود مع hint إن المستخدم يدخل رقمه
//         Get.toNamed('/verify-otp');

//         Get.snackbar('تم', message,
//             snackPosition: SnackPosition.TOP,
//             backgroundColor: Colors.green.withOpacity(0.2),
//             colorText: Colors.black);
//       } else {
//         // رسالة عامة (الإيميل مش موجود)
//         Get.snackbar('تم', message,
//             snackPosition: SnackPosition.BOTTOM,
//             backgroundColor: Colors.blue.withOpacity(0.2));
//       }
//     } catch (e) {
//       print('❌ sendCodeByEmail error: $e');
//       Get.snackbar('خطأ', 'حدث خطأ غير متوقع',
//           snackPosition: SnackPosition.BOTTOM);
//     } finally {
//       isLoading.value = false;
//     }
//   }

//   // ========================================================================
//   // STEP 2 - التحقق من الكود + تغيير الباسورد
//   // ========================================================================
//   Future<void> resetPassword() async {
//     final code = codeController.text.trim();
//     final password = passwordController.text;
//     final confirm = passwordConfirmController.text;

//     // ✅ التحقق من رقم الهاتف (لو بعت بالإيميل، المستخدم لازم يدخل رقمه)
//     final phone = _phoneForReset.isNotEmpty
//         ? _phoneForReset
//         : phoneController.text.trim();

//     if (phone.isEmpty || phone.length < 11) {
//       Get.snackbar('خطأ', 'من فضلك أدخل رقم الهاتف',
//           snackPosition: SnackPosition.BOTTOM);
//       return;
//     }

//     if (code.length != 6) {
//       Get.snackbar('خطأ', 'الكود لازم يكون 6 أرقام',
//           snackPosition: SnackPosition.BOTTOM);
//       return;
//     }

//     if (password.length < 6) {
//       Get.snackbar('خطأ', 'كلمة المرور لازم تكون 6 أحرف على الأقل',
//           snackPosition: SnackPosition.BOTTOM);
//       return;
//     }

//     if (password != confirm) {
//       Get.snackbar('خطأ', 'كلمة المرور وتأكيدها غير متطابقين',
//           snackPosition: SnackPosition.BOTTOM);
//       return;
//     }

//     final repo = _repo;
//     if (repo == null) {
//       Get.snackbar('خطأ', 'حدث خطأ في الاتصال',
//           snackPosition: SnackPosition.BOTTOM);
//       return;
//     }

//     isLoading.value = true;
//     try {
//       final res = await repo.resetPassword(
//         phone: phone,
//         code: code,
//         password: password,
//         passwordConfirmation: confirm,
//       );

//       print('📦 ResetPassword response: $res');

//       final token = res['token']?.toString();
//       final customerJson = res['customer'];
//       final message = res['message']?.toString() ?? 'تم تغيير كلمة المرور';

//       if (token != null && customerJson is Map<String, dynamic>) {
//         // ✅ السيرفر رجع token + customer → تسجيل دخول تلقائي
//         customerJson['token'] = token;
//         final customer = CustomerDto.fromJson(customerJson);
//         await _localStorage?.saveCustomer(customer);

//         // ✅ Sync المتاجر لو موجودين
//         if (Get.isRegistered<StoreViewModel>()) {
//           Get.find<StoreViewModel>().loadStores();
//         }

//         Get.snackbar('تم ✅', message,
//             backgroundColor: Colors.green.withOpacity(0.2),
//             colorText: Colors.black,
//             snackPosition: SnackPosition.TOP);

//         // ✅ روح للـ dashboard مباشرة (مش محتاج login تاني)
//         clearAll();
//         Get.offAllNamed('/dashboard');
//       } else if (res['error'] != null || res['message'] != null) {
//         // ✅ خطأ من السيرفر (كود غلط أو انتهت صلاحيته)
//         final errorMsg =
//             res['message']?.toString() ?? res['error']?.toString() ?? 'حدث خطأ';
//         Get.snackbar('خطأ', errorMsg,
//             snackPosition: SnackPosition.BOTTOM,
//             backgroundColor: Colors.red.withOpacity(0.2),
//             colorText: Colors.black);
//       }
//     } catch (e) {
//       print('❌ resetPassword error: $e');
//       Get.snackbar('خطأ', 'حدث خطأ غير متوقع',
//           snackPosition: SnackPosition.BOTTOM);
//     } finally {
//       isLoading.value = false;
//     }
//   }
// }
