// lib/domain/forgotPasswordViewModel.dart
import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:gomlamasr/models/customer_repo_impl.dart';
import 'package:gomlamasr/models/dto/customer_dto.dart';
import 'package:gomlamasr/models/source/local/customer_local_storage.dart';
import 'package:gomlamasr/models/source/local/store_local_storage.dart';
import 'package:gomlamasr/domain/storeViewModel.dart';
import 'package:gomlamasr/utils/app_snackbar.dart';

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

  final RxString selectedMethod = 'phone'.obs; // 'phone' or 'email'

  String _phoneForReset = '';
  String get phoneForReset => _phoneForReset;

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
      AppSnackbar.error('من فضلك أدخل رقم هاتف صحيح');
      return;
    }

    final repo = _repo;
    if (repo == null) {
      AppSnackbar.error('حدث خطأ في الاتصال');
      return;
    }

    isLoading.value = true;
    try {
      final res = await repo.forgotPasswordByPhone(phone: phone);

      print('📦 ForgotPassword response: $res');

      final message = res['message']?.toString() ?? '';
      final via = res['sent_via']?.toString() ?? '';
      final masked = res['masked']?.toString() ?? '';

      if (via.isNotEmpty) {
        _phoneForReset = phone;
        sentVia.value = via;
        maskedContact.value = masked;
        confirmationMessage.value = message;

        Get.toNamed('/verify-otp');
      } else {
        AppSnackbar.info(message, title: 'تم');
      }
    } catch (e) {
      print('❌ sendCodeByPhone error: $e');
      AppSnackbar.error('حدث خطأ غير متوقع');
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
      AppSnackbar.error('من فضلك أدخل بريد إلكتروني صحيح');
      return;
    }

    final repo = _repo;
    if (repo == null) {
      AppSnackbar.error('حدث خطأ في الاتصال');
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
        AppSnackbar.success(message, title: 'تم');
      } else {
        AppSnackbar.error(message);
      }
    } catch (e) {
      print('❌ sendCodeByEmail error: $e');
      AppSnackbar.error('حدث خطأ غير متوقع');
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
      AppSnackbar.error('من فضلك أدخل رقم الهاتف');
      return;
    }

    if (code.length != 6) {
      AppSnackbar.error('الكود لازم يكون 6 أرقام');
      return;
    }

    if (password.length < 6) {
      AppSnackbar.error('كلمة المرور لازم تكون 6 أحرف على الأقل');
      return;
    }

    if (password != confirm) {
      AppSnackbar.error('كلمة المرور وتأكيدها غير متطابقين');
      return;
    }

    final repo = _repo;
    if (repo == null) {
      AppSnackbar.error('حدث خطأ في الاتصال');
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
        customerJson['token'] = token;
        final customer = CustomerDto.fromJson(customerJson);
        await _localStorage?.saveCustomer(customer);
        print('✅ Reset: Customer saved: ${customer.name}');

        await _loadStoresAfterReset(token);

        AppSnackbar.success(message, title: 'تم');

        clearAll();
        Get.offAllNamed('/dashboard');
      } else {
        final errorMsg =
            res['message']?.toString() ?? res['error']?.toString() ?? 'حدث خطأ';
        AppSnackbar.error(errorMsg);
      }
    } catch (e) {
      print('❌ resetPassword error: $e');
      AppSnackbar.error('حدث خطأ غير متوقع');
    } finally {
      isLoading.value = false;
    }
  }

  // ========================================================================
  // بعد الـ reset - نجيب المتاجر من السيرفر (زي الـ login)
  // ========================================================================
  Future<void> _loadStoresAfterReset(String token) async {
    try {
      final repo = _repo;
      final localStorage = _localStorage;
      final storeStorage = _storeStorage;

      if (repo == null || localStorage == null) return;

      final profileRes = await repo.getProfile(token: token);
      print('✅ Reset: Profile response keys: \${profileRes.keys}');

      final followedShops = profileRes['followed_shops'];
      if (followedShops is List && storeStorage != null) {
        try {
          await storeStorage.syncFollowedShops(followedShops);
          print('✅ Reset: Synced \${followedShops.length} followed shops');
        } catch (e) {
          print('⚠️ Reset: Error syncing followed shops: \$e');
        }
      }

      final currentShop = profileRes['current_shop'];
      if (currentShop is Map<String, dynamic>) {
        await _saveCurrentShop(currentShop, localStorage);
      } else if (followedShops is List && followedShops.isNotEmpty) {
        final firstShop = followedShops.first;
        if (firstShop is Map<String, dynamic>) {
          await _saveCurrentShop(firstShop, localStorage);
        }
      }

      if (Get.isRegistered<StoreViewModel>()) {
        Get.find<StoreViewModel>().loadStores();
        print('✅ Reset: StoreViewModel.loadStores() called');
      }
    } catch (e) {
      print('❌ Reset: Error loading stores after reset: \$e');
    }
  }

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
