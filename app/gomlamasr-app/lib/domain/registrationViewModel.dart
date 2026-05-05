import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:dio/dio.dart';
import 'package:gomlamasr/domain/cartViewModel.dart';
import 'package:gomlamasr/domain/loginViewModel.dart';
import 'package:gomlamasr/domain/storeViewModel.dart';
import 'package:gomlamasr/models/customer_repo_impl.dart';
import 'package:gomlamasr/models/dto/customer_dto.dart';
import 'package:gomlamasr/models/source/local/categorie_local_storage.dart';
import 'package:gomlamasr/models/source/local/customer_local_storage.dart';
import 'package:gomlamasr/models/source/local/product_local_storage.dart';
import 'package:gomlamasr/models/source/local/store_local_storage.dart';
import 'package:gomlamasr/views/home.dart';
import 'package:gomlamasr/views/auth/login.dart';
import 'package:gomlamasr/views/auth/registration.dart';
import 'package:play_install_referrer/play_install_referrer.dart';
import 'package:shared_preferences/shared_preferences.dart';

class Environment {
  // 'uat' or 'pro'
  // static const String environment = 'uat';
  static const String environment = 'pro';
}

class RegistrationViewModel extends GetxController {
  final CustomerRepoImpl customerRepo;
  final CustomerLocalStorage localStorage;
  final StoreLocalStorage storeLocalStorage;
  final Dio _dio;

  RegistrationViewModel({
    required this.customerRepo,
    required this.localStorage,
    required this.storeLocalStorage,
    Dio? dio,
  }) : _dio = dio ??
            Dio(BaseOptions(baseUrl: 'https://uat-api.gomlamasr.com/api')) {
    _dio.interceptors.add(
      InterceptorsWrapper(
        onRequest: (options, handler) {
          options.queryParameters = {
            ...?options.queryParameters,
            'db': Environment.environment == 'uat' ? 'pro' : 'uat',
          };
          print('📡 LOGIN Request URL: ${options.uri.toString()}');
          handler.next(options);
        },
        onResponse: (response, handler) {
          handler.next(response);
        },
        onError: (DioError error, handler) {
          handler.next(error);
        },
      ),
    );
  }

  // 🧩 Controllers & States
  final TextEditingController storeCodeController = TextEditingController();
  final RxString phoneInternational = ''.obs;
  final RxString phoneToSend = ''.obs;
  final RxBool isLoading = false.obs;

  // ✅ Storage keys
  final String _kCustomer = 'customer';
  final String _kStoreId = 'store_id';
  final String _kStoreName = 'store_name';
  final String _kStoreAddress = 'store_address';
  final String _kStoreMetaDescription = 'store_meta_description';
  final String _kStoreFacebook_link = 'facebook_link';
  final String _kStoreTelegram_link = 'telegram_link';
  final String _kStoreWhatsapp_link = 'whatsapp_link';
  final RxBool hideStoreInput = false.obs;

  // ✅ Controllers الأساسية
  final nameController = TextEditingController();
  final emailController = TextEditingController(); // ✅ جديد
  final phone2Controller = TextEditingController(); // ✅ جديد
  final TextEditingController passwordController = TextEditingController();
  final TextEditingController passwordConfirmController =
      TextEditingController();

  // ✅ Controllers بيانات العنوان
  final streetController = TextEditingController();
  final homeController = TextEditingController();
  final flatController = TextEditingController();
  final noteController = TextEditingController();

  // ✅ Observables
  final RxBool obscurePassword = true.obs;
  final RxBool obscureConfirm = true.obs;
  final Rx<String?> selectedImagePath = Rx<String?>(null);
  final Rx<int?> selectedStateId = Rx<int?>(null); // ✅ جديد
  final Rx<int?> selectedCityId = Rx<int?>(null); // ✅ جديد

  // 🌐 Base URLs
  static const String baseImageUrl = Environment.environment == 'pro'
      ? 'https://gomlamasr.com/uploads/users/store_logo'
      : 'https://staging.gomlamasr.com/uploads/users/store_logo';

  @override
  void onInit() {
    super.onInit();
    // getInstallReferrerData(storeCodeController);
  }

  @override
  void onClose() {
    storeCodeController.dispose();
    nameController.dispose();
    emailController.dispose();
    phone2Controller.dispose();
    passwordController.dispose();
    passwordConfirmController.dispose();
    streetController.dispose();
    homeController.dispose();
    flatController.dispose();
    noteController.dispose();
    super.onClose();
  }

  // ✅ مسح كل الحقول (يتستدعى لما نرجع لشاشة التسجيل بعد logout أو من أي مكان)
  void clearFields() {
    storeCodeController.clear();
    nameController.clear();
    emailController.clear();
    phone2Controller.clear();
    passwordController.clear();
    passwordConfirmController.clear();
    streetController.clear();
    homeController.clear();
    flatController.clear();
    noteController.clear();

    phoneInternational.value = '';
    phoneToSend.value = '';
    selectedImagePath.value = null;
    selectedStateId.value = null;
    selectedCityId.value = null;
    obscurePassword.value = true;
    obscureConfirm.value = true;
    isLoading.value = false;
  }

  // ✅ قراءة كود المتجر من Google Play
  Future<void> getInstallReferrerData(
      TextEditingController storeCodeController) async {
    try {
      final prefs = await SharedPreferences.getInstance();
      final isFirstOpen = prefs.getBool('is_first_open') ?? true;
      if (!isFirstOpen) {
        hideStoreInput.value = false;
        return;
      }
      final referrerDetails = await PlayInstallReferrer.installReferrer;
      final referrerString = referrerDetails.installReferrer;

      final storeRegex = RegExp(r'store(?:=|%3D)(\d+)', caseSensitive: false);
      final match = storeRegex.firstMatch(referrerString!);

      if (match != null) {
        await prefs.setBool('is_first_open', false);
        final storeCode = match.group(1)!;
        storeCodeController.text = storeCode;
        hideStoreInput.value = true;
      }
    } catch (e) {
      debugPrint('❌ Error reading install referrer: $e');
    }
  }

  // ✅ تنسيق رقم الهاتف
  void setPhoneInternational(String val) {
    phoneInternational.value = val;
    phoneToSend.value = _formatPhoneForApi(val);
  }

  String _formatPhoneForApi(String intl) {
    var s = intl.trim();
    if (s.isEmpty) return '';
    if (s.startsWith('+20')) return s.replaceFirst('+20', '0');
    if (s.startsWith('+')) return s.substring(1);
    return s;
  }

  // ✅ التحقق من صيغة الإيميل
  bool _isValidEmail(String email) {
    final regex = RegExp(r'^[\w\.-]+@[\w\.-]+\.\w+$');
    return regex.hasMatch(email);
  }

  // ✅ التحقق من المدخلات
  bool _validateInputs() {
    final p = phoneToSend.value;
    final store = storeCodeController.text.trim();
    final password = passwordController.text.trim();
    final confirm = passwordConfirmController.text.trim();
    final email = emailController.text.trim();
    final name = nameController.text.trim();

    if (name.isEmpty) {
      Get.snackbar('خطأ', 'من فضلك أدخل الاسم',
          snackPosition: SnackPosition.BOTTOM);
      return false;
    }
    if (p.isEmpty) {
      Get.snackbar('خطأ', 'من فضلك أدخل رقم الهاتف',
          snackPosition: SnackPosition.BOTTOM);
      return false;
    }
    if (p.length < 11) {
      Get.snackbar('خطأ', 'من فضلك أدخل رقم هاتف صحيح',
          snackPosition: SnackPosition.BOTTOM);
      return false;
    }
    if (email.isEmpty) {
      Get.snackbar('خطأ', 'من فضلك أدخل البريد الإلكتروني',
          snackPosition: SnackPosition.BOTTOM);
      return false;
    }
    if (!_isValidEmail(email)) {
      Get.snackbar('خطأ', 'البريد الإلكتروني غير صحيح',
          snackPosition: SnackPosition.BOTTOM);
      return false;
    }
    if (password.isEmpty || password.length < 6) {
      Get.snackbar('خطأ', 'كلمة المرور لازم تكون 6 أحرف على الأقل',
          snackPosition: SnackPosition.BOTTOM);
      return false;
    }
    if (password != confirm) {
      Get.snackbar('خطأ', 'كلمة المرور مش متطابقة',
          snackPosition: SnackPosition.BOTTOM);
      return false;
    }
    if (store.isEmpty) {
      Get.snackbar('خطأ', 'من فضلك أدخل كود المتجر',
          snackPosition: SnackPosition.BOTTOM);
      return false;
    }
    return true;
  }

  // ✅ نافذة تأكيد المتجر
  Future<bool> _showStoreConfirmationDialog(
      String storeName, String? storeLogo) async {
    return await Get.dialog<bool>(
          AlertDialog(
            shape:
                RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
            title: const Text('تأكيد المتجر',
                style: TextStyle(fontWeight: FontWeight.bold)),
            content: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                if (storeLogo != null && storeLogo.isNotEmpty)
                  ClipRRect(
                    borderRadius: BorderRadius.circular(12),
                    child: Image.network(
                      '$baseImageUrl/$storeLogo',
                      height: 100,
                      fit: BoxFit.cover,
                      errorBuilder: (context, error, stackTrace) => Container(
                        height: 100,
                        width: 100,
                        decoration: BoxDecoration(
                          borderRadius: BorderRadius.circular(12),
                          color: Colors.grey[200],
                        ),
                        child: const Icon(Icons.store,
                            size: 50, color: Colors.grey),
                      ),
                    ),
                  ),
                const SizedBox(height: 16),
                Text(
                  'هل تريد المتابعة مع المتجر:\n$storeName ؟',
                  textAlign: TextAlign.center,
                ),
              ],
            ),
            actions: [
              TextButton(
                onPressed: () => Get.back(result: false),
                child: const Text('إلغاء'),
              ),
              ElevatedButton(
                style: ElevatedButton.styleFrom(
                    backgroundColor: Get.theme.primaryColor),
                onPressed: () => Get.back(result: true),
                child:
                    const Text('تأكيد', style: TextStyle(color: Colors.white)),
              ),
            ],
          ),
        ) ??
        false;
  }

  // ✅ التحقق من المتجر من السيرفر
  Future<void> _checkStoreBeforeContinue(int storeId) async {
    try {
      isLoading.value = true;

      final response = await _dio.get('/store/$storeId');
      final store = response.data?['store'];

      if (response.statusCode == 200 && store != null) {
        final storeName = store['store_name_en'] ?? 'اسم المتجر غير معروف';
        final storeLogo = store['store_logo'];
        final storeAddress = store['address'] ?? '';
        final storeMeta = store['meta_description'] ?? '';
        final facebookLink = store['facebook_link'] ?? '';
        final telegramLink = store['telegram_link'] ?? '';
        final whatsappLink = store['whatsapp_link'] ?? '';

        isLoading.value = false;

        final confirmed =
            await _showStoreConfirmationDialog(storeName, storeLogo);

        if (confirmed) {
          isLoading.value = true;
          await storeLocalStorage.addStore(
            code: storeId,
            storeNameEn: storeName,
            storeLogo: storeLogo,
          );

          await localStorage.saveStoreId(storeId);
          await localStorage.saveStoreDetails(storeName);
          await localStorage.saveStoreLogo(storeLogo);
          await localStorage.saveStoreAddress(storeAddress);
          await localStorage.saveStoreMeta(storeMeta);
          await localStorage.saveFacebookLink(facebookLink);
          await localStorage.saveTelegramLink(telegramLink);
          await localStorage.saveWhatsappLink(whatsappLink);

          if (Get.isRegistered<StoreViewModel>()) {
            final storeVM = Get.find<StoreViewModel>();
            storeVM.loadStores();
          }

          _goToDashboard();
          Get.snackbar('تم', 'تم تسجيل دخولك بنجاح',
              backgroundColor: Colors.green.withOpacity(0.2),
              colorText: Colors.black,
              snackPosition: SnackPosition.TOP);
          await Future.delayed(const Duration(seconds: 1));

          // ✅ مسح الحقول بعد نجاح التسجيل
          clearFields();
        }
      } else {
        isLoading.value = false;
        Get.snackbar('خطأ', 'لم يتم العثور على المتجر بهذا الكود',
            snackPosition: SnackPosition.BOTTOM);
        await logout();
      }
    } catch (e) {
      isLoading.value = false;
      Get.snackbar('خطأ في الاتصال', e.toString(),
          snackPosition: SnackPosition.BOTTOM);
    }
  }

  // ✅ إرسال الهاتف وإنشاء العميل
  Future<void> sendPhone() async {
    if (!_validateInputs()) return;

    isLoading.value = true;

    try {
      final storeCodeText = storeCodeController.text.trim();
      final int? inputStoreId =
          storeCodeText.isNotEmpty ? int.tryParse(storeCodeText) : null;

      if (inputStoreId == null) {
        Get.snackbar('خطأ', 'كود المتجر غير صحيح',
            snackPosition: SnackPosition.BOTTOM);
        isLoading.value = false;
        return;
      }

      await localStorage.saveStoreId(inputStoreId);

      // ✅ استدعاء registerCustomer بكل الـ fields الجديدة
      final Map<String, dynamic> res = await customerRepo.registerCustomer(
        phone: phoneToSend.value,
        password: passwordController.text.trim(),
        passwordConfirmation: passwordConfirmController.text.trim(),
        email: emailController.text.trim(), // ✅ جديد
        shopeId: inputStoreId, // ✅ جديد
        name: nameController.text.trim(),
        phone2: phone2Controller.text.trim(),
        imagePath: selectedImagePath.value,
        // ✅ بيانات العنوان
        stateId: selectedStateId.value,
        cityId: selectedCityId.value,
        street: streetController.text.trim(),
        home: homeController.text.trim(),
        flat: flatController.text.trim(),
        note: noteController.text.trim(),
      );

      print('Registration Response: $res');

      // ✅ الـ API بيرجع token + customer + current_shop + followed_shops
      final token = res['token'];
      final customerJson = res['customer'] as Map<String, dynamic>?;
      final errorMsg = res['error'] ?? res['message'];

      if (token != null && customerJson != null) {
        customerJson['token'] = token;
        final customer = CustomerDto.fromJson(customerJson);
        await localStorage.saveCustomer(customer);

        await _checkStoreBeforeContinue(inputStoreId);
      } else {
        final errorCode = res['error_code']?.toString() ?? '';
        final message = res['message']?.toString() ?? 'فشل في إنشاء الحساب';

        switch (errorCode) {
          case 'PHONE_TAKEN':
            Get.snackbar('خطأ', 'رقم الهاتف مسجل بالفعل',
                snackPosition: SnackPosition.BOTTOM,
                backgroundColor: Colors.red.withOpacity(0.1),
                colorText: Colors.red[900]);
            break;
          case 'EMAIL_TAKEN':
            Get.snackbar('خطأ', 'البريد الإلكتروني مسجل بالفعل',
                snackPosition: SnackPosition.BOTTOM,
                backgroundColor: Colors.red.withOpacity(0.1),
                colorText: Colors.red[900]);
            break;
          case 'STORE_NOT_FOUND':
            Get.snackbar('خطأ', 'كود المتجر غير صحيح',
                snackPosition: SnackPosition.BOTTOM,
                backgroundColor: Colors.red.withOpacity(0.1),
                colorText: Colors.red[900]);
            break;
          default:
            Get.snackbar('خطأ', message,
                snackPosition: SnackPosition.BOTTOM,
                backgroundColor: Colors.red.withOpacity(0.1),
                colorText: Colors.red[900]);
        }
      }
    } on DioException catch (dioError) {
      final data = dioError.response?.data;
      final errorCode = data?['error_code']?.toString() ?? '';
      final msg =
          data?['message']?.toString() ?? 'حدث خطأ أثناء الاتصال بالخادم';

      switch (errorCode) {
        case 'PHONE_TAKEN':
          Get.snackbar('خطأ', 'رقم الهاتف مسجل بالفعل',
              snackPosition: SnackPosition.BOTTOM,
              backgroundColor: Colors.red.withOpacity(0.1),
              colorText: Colors.red[900]);
          break;
        case 'EMAIL_TAKEN':
          Get.snackbar('خطأ', 'البريد الإلكتروني مسجل بالفعل',
              snackPosition: SnackPosition.BOTTOM,
              backgroundColor: Colors.red.withOpacity(0.1),
              colorText: Colors.red[900]);
          break;
        case 'STORE_NOT_FOUND':
          Get.snackbar('خطأ', 'كود المتجر غير صحيح',
              snackPosition: SnackPosition.BOTTOM,
              backgroundColor: Colors.red.withOpacity(0.1),
              colorText: Colors.red[900]);
          break;
        default:
          Get.snackbar('خطأ', msg,
              snackPosition: SnackPosition.BOTTOM,
              backgroundColor: Colors.red.withOpacity(0.1),
              colorText: Colors.red[900]);
      }
    } catch (e) {
      Get.snackbar('Error', e.toString(), snackPosition: SnackPosition.BOTTOM);
    } finally {
      isLoading.value = false;
    }
  }

  void _goToDashboard() {
    Get.offAllNamed('/dashboard');
  }

  CustomerDto? get currentCustomer => localStorage.getCustomer();

  // ✅ Logout
  Future<void> logout() async {
    await _clearCustomerData();

    // ✅ مسح حقول Registration قبل أي انتقال
    clearFields();

    Get.offAllNamed('/dashboard');
    HomeScreen.goToPage(0);

    if (Get.isRegistered<LoginViewModel>()) {
      final loginVM = Get.find<LoginViewModel>();
      loginVM.clearFields();
    }
    Get.offAll(() => const LoginScreen(), transition: Transition.fade);
  }

  Future<void> _clearCustomerData() async {
    try {
      final prefs = await SharedPreferences.getInstance();
      final categoryStorage =
          CategorieLocalStorageImpl(sharedPreferences: prefs);
      final productStorage = LocalStorageImpl(sharedPreferences: prefs);

      await categoryStorage.clearCategorieCache();
      await productStorage.clearProductsCache();

      if (Get.isRegistered<ShoppingCartViewModel>()) {
        final cartVM = Get.find<ShoppingCartViewModel>();
        cartVM.clearCart();
      }

      await prefs.remove(_kCustomer);
      await prefs.remove(_kStoreId);
      await prefs.remove(_kStoreName);
      await prefs.remove(_kStoreAddress);
      await prefs.remove(_kStoreMetaDescription);
      await prefs.remove(_kStoreFacebook_link);
      await prefs.remove(_kStoreTelegram_link);
      await prefs.remove(_kStoreWhatsapp_link);
    } catch (e) {
      debugPrint('Error clearing local data: $e');
    }
  }
}
// ================ ASSETS CODE =========================
// import 'package:flutter/material.dart';
// import 'package:get/get.dart';
// import 'package:dio/dio.dart';
// import 'package:gomlamasr/domain/cartViewModel.dart';
// import 'package:gomlamasr/domain/loginViewModel.dart';
// import 'package:gomlamasr/domain/storeViewModel.dart';
// import 'package:gomlamasr/models/customer_repo_impl.dart';
// import 'package:gomlamasr/models/dto/customer_dto.dart';
// import 'package:gomlamasr/models/source/local/categorie_local_storage.dart';
// import 'package:gomlamasr/models/source/local/customer_local_storage.dart';
// import 'package:gomlamasr/models/source/local/product_local_storage.dart';
// import 'package:gomlamasr/models/source/local/store_local_storage.dart';
// import 'package:gomlamasr/views/home.dart';
// import 'package:gomlamasr/views/login.dart';
// import 'package:gomlamasr/views/registration.dart';
// import 'package:play_install_referrer/play_install_referrer.dart';
// import 'package:shared_preferences/shared_preferences.dart';

// class Environment {
//   // 'uat' or 'pro'
//   // static const String environment = 'uat';
//   static const String environment = 'pro';
// }

// class RegistrationViewModel extends GetxController {
//   final CustomerRepoImpl customerRepo;
//   final CustomerLocalStorage localStorage;
//   final StoreLocalStorage storeLocalStorage;
//   final Dio _dio;

//   RegistrationViewModel({
//     required this.customerRepo,
//     required this.localStorage,
//     required this.storeLocalStorage,
//     Dio? dio,
//   })
//   // : _dio = dio ?? Dio();
//   : _dio = dio ??
//             Dio(BaseOptions(baseUrl: 'https://uat-api.gomlamasr.com/api')) {
//     _dio.interceptors.add(
//       InterceptorsWrapper(
//         onRequest: (options, handler) {
//           options.queryParameters = {
//             ...?options.queryParameters,
//             'db': Environment.environment == 'pro' ? 'pro' : 'uat',
//           };
//           print('📡 LOGIN Request URL: ${options.uri.toString()}');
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
//   }

//   // 🧩 Controllers & States
//   final TextEditingController storeCodeController = TextEditingController();
//   final RxString phoneInternational = ''.obs;
//   final RxString phoneToSend = ''.obs;
//   final RxBool isLoading = false.obs;
//   final String _kCustomer = 'customer';
//   final String _kStoreId = 'store_id';
//   final String _kStoreName = 'store_name';
//   final String _kStoreAddress = 'store_address';
//   final String _kStoreMetaDescription = 'store_meta_description';

//   final String _kStoreFacebook_link = 'facebook_link';
//   final String _kStoreTelegram_link = 'telegram_link';
//   final String _kStoreWhatsapp_link = 'whatsapp_link';
//   final RxBool hideStoreInput = false.obs; // ✅ يبدأ ظاهر

//   // ✅ أضف بعد storeCodeController
//   final nameController = TextEditingController();
//   final TextEditingController passwordController = TextEditingController();
//   final TextEditingController passwordConfirmController =
//       TextEditingController();
//   final RxBool obscurePassword = true.obs;
//   final RxBool obscureConfirm = true.obs;
//   final Rx<String?> selectedImagePath = Rx<String?>(null); // ✅ الصورة

//   // 🌐 Base URLs
//   static const String baseImageUrl = Environment.environment == 'pro'
//       ? 'https://gomlamasr.com/uploads/users/store_logo'
//       : 'https://staging.gomlamasr.com/uploads/users/store_logo';

//   // static const String baseApiUrl = 'https://uat-api.gomlamasr.com/api';
//   // static const String baseImageUrl =
//   //     'https://staging.gomlamasr.com/uploads/users/store_logo';

//   @override
//   void onInit() {
//     super.onInit();
//     // getInstallReferrerData(storeCodeController);
//   }

//   @override
//   void onClose() {
//     storeCodeController.dispose();
//     nameController.dispose();
//     passwordController.dispose(); // ✅
//     passwordConfirmController.dispose(); // ✅
//     super.onClose();
//   }

//   // ✅ قراءة كود المتجر من Google Play
//   Future<void> getInstallReferrerData(
//       TextEditingController storeCodeController) async {
//     try {
//       final prefs = await SharedPreferences.getInstance();
//       final isFirstOpen = prefs.getBool('is_first_open') ?? true;
//       // print("isFirstOpen ${isFirstOpen}");
//       if (!isFirstOpen) {
//         hideStoreInput.value = false; // ✅ إخفاء أو تعطيل الحقل
//         return;
//       }
//       // ✅ الحصول على تفاصيل الـ referrer
//       final referrerDetails = await PlayInstallReferrer.installReferrer;
//       final referrerString = referrerDetails.installReferrer;
//       // final referrerString = 'store=1737';

//       // ✅ استخراج رقم المتجر من الـ referrer
//       final storeRegex = RegExp(r'store(?:=|%3D)(\d+)', caseSensitive: false);
//       final match = storeRegex.firstMatch(referrerString!);

//       if (match != null) {
//         await prefs.setBool('is_first_open', false);
//         final storeCode = match.group(1)!;
//         storeCodeController.text = storeCode;
//         hideStoreInput.value = true; // ✅ إخفاء أو تعطيل الحقل
//       }
//     } catch (e) {
//       debugPrint('❌ Error reading install referrer: $e');
//     }
//   }

//   // ✅ تنسيق رقم الهاتف
//   void setPhoneInternational(String val) {
//     phoneInternational.value = val;
//     phoneToSend.value = _formatPhoneForApi(val);
//   }

//   String _formatPhoneForApi(String intl) {
//     var s = intl.trim();
//     if (s.isEmpty) return '';
//     if (s.startsWith('+20')) return s.replaceFirst('+20', '0');
//     if (s.startsWith('+')) return s.substring(1);
//     return s;
//   }

//   // ✅ التحقق من المدخلات
//   bool _validateInputs() {
//     final p = phoneToSend.value;
//     final store = storeCodeController.text.trim();
//     final password = passwordController.text.trim();
//     final confirm = passwordConfirmController.text.trim();

//     if (p.isEmpty) {
//       Get.snackbar('خطأ', 'من فضلك أدخل رقم الهاتف',
//           snackPosition: SnackPosition.BOTTOM);
//       return false;
//     }
//     if (p.length < 11) {
//       Get.snackbar('خطأ', 'من فضلك أدخل رقم هاتف صحيح',
//           snackPosition: SnackPosition.BOTTOM);
//       return false;
//     }
//     if (password.isEmpty || password.length < 6) {
//       Get.snackbar('خطأ', 'كلمة المرور لازم تكون 6 أحرف على الأقل',
//           snackPosition: SnackPosition.BOTTOM);
//       return false;
//     }
//     if (password != confirm) {
//       Get.snackbar('خطأ', 'كلمة المرور مش متطابقة',
//           snackPosition: SnackPosition.BOTTOM);
//       return false;
//     }
//     if (store.isEmpty) {
//       Get.snackbar('خطأ', 'من فضلك أدخل كود المتجر',
//           snackPosition: SnackPosition.BOTTOM);
//       return false;
//     }
//     return true;
//   }

//   // ✅ نافذة تأكيد المتجر
//   Future<bool> _showStoreConfirmationDialog(
//       String storeName, String? storeLogo) async {
//     return await Get.dialog<bool>(
//           AlertDialog(
//             shape:
//                 RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
//             title: const Text('تأكيد المتجر',
//                 style: TextStyle(fontWeight: FontWeight.bold)),
//             content: Column(
//               mainAxisSize: MainAxisSize.min,
//               children: [
//                 if (storeLogo != null && storeLogo.isNotEmpty)
//                   ClipRRect(
//                     borderRadius: BorderRadius.circular(12),
//                     child: Image.network(
//                       '$baseImageUrl/$storeLogo',
//                       height: 100,
//                       fit: BoxFit.cover,
//                       errorBuilder: (context, error, stackTrace) => Container(
//                         height: 100,
//                         width: 100,
//                         decoration: BoxDecoration(
//                           borderRadius: BorderRadius.circular(12),
//                           color: Colors.grey[200],
//                         ),
//                         child: const Icon(Icons.store,
//                             size: 50, color: Colors.grey),
//                       ),
//                     ),
//                   ),
//                 const SizedBox(height: 16),
//                 Text(
//                   'هل تريد المتابعة مع المتجر:\n$storeName ؟',
//                   textAlign: TextAlign.center,
//                 ),
//               ],
//             ),
//             actions: [
//               TextButton(
//                 onPressed: () => Get.back(result: false),
//                 child: const Text('إلغاء'),
//               ),
//               ElevatedButton(
//                 style: ElevatedButton.styleFrom(
//                     backgroundColor: Get.theme.primaryColor),
//                 onPressed: () => Get.back(result: true),
//                 child:
//                     const Text('تأكيد', style: TextStyle(color: Colors.white)),
//               ),
//             ],
//           ),
//         ) ??
//         false;
//   }

//   // ✅ التحقق من المتجر من السيرفر
//   Future<void> _checkStoreBeforeContinue(int storeId) async {
//     try {
//       isLoading.value = true;

//       final response = await _dio.get('/store/$storeId');
//       // final response = await _dio.get('$baseApiUrl/store/$storeId');
//       final store = response.data?['store'];

//       if (response.statusCode == 200 && store != null) {
//         final storeName =
//             store['store_name_en'] ?? 'اسم المتجر غير معروف'; // update  name
//         // final storeName = store['name'] ?? 'اسم المتجر غير معروف';
//         final storeLogo = store['store_logo'];
//         final storeAddress = store['address'] ?? '';
//         final storeMeta = store['meta_description'] ?? '';
//         final facebookLink = store['facebook_link'] ?? '';
//         final telegramLink = store['telegram_link'] ?? '';
//         final whatsappLink = store['whatsapp_link'] ?? '';

//         isLoading.value = false;

//         final confirmed =
//             await _showStoreConfirmationDialog(storeName, storeLogo);

//         if (confirmed) {
//           isLoading.value = true;
//           // 👇 NEW: إضافة المتجر لقائمة المتاجر المتابعة
//           // await localStorage.addFavoriteStore(
//           //   code: storeId,
//           //   name: storeName,
//           // );
//           await storeLocalStorage.addStore(
//             code: storeId,
//             storeNameEn: storeName,
//             storeLogo: storeLogo,
//           );

//           // 👇 الموجود عندك (سيبه زي ما هو)
//           await localStorage.saveStoreId(storeId);
//           await localStorage.saveStoreDetails(storeName);
//           await localStorage.saveStoreLogo(storeLogo); // 👈 أهم سطر
//           // 👈 السطور اللي كانت ناقصة
//           await localStorage.saveStoreAddress(storeAddress);
//           await localStorage.saveStoreMeta(storeMeta);
//           // 👇 حفظ روابط السوشيال
//           await localStorage.saveFacebookLink(facebookLink);
//           await localStorage.saveTelegramLink(telegramLink);
//           await localStorage.saveWhatsappLink(whatsappLink);

//           // 🔹 تحديث StoreViewModel
//           if (Get.isRegistered<StoreViewModel>()) {
//             final storeVM = Get.find<StoreViewModel>();
//             storeVM.loadStores(); // ✅ جلب المتجر الحالي مع banners
//           }

//           // ✅ هنا نعرض الرسالة ثم الانتقال للداشبورد
//           _goToDashboard();
//           Get.snackbar('تم', 'تم تسجيل دخولك بنجاح',
//               backgroundColor: Colors.green.withOpacity(0.2),
//               colorText: Colors.black,
//               snackPosition: SnackPosition.TOP);
//           await Future.delayed(const Duration(seconds: 1));
//         }
//       } else {
//         isLoading.value = false;
//         Get.snackbar('خطأ', 'لم يتم العثور على المتجر بهذا الكود',
//             snackPosition: SnackPosition.BOTTOM);
//         await logout();
//       }
//     } catch (e) {
//       isLoading.value = false;
//       Get.snackbar('خطأ في الاتصال', e.toString(),
//           snackPosition: SnackPosition.BOTTOM);
//     }
//   }

//   // ✅ إرسال الهاتف وإنشاء العميل
//   Future<void> sendPhone() async {
//     if (!_validateInputs()) return;

//     isLoading.value = true;

//     try {
//       final storeCodeText = storeCodeController.text.trim();
//       final int? inputStoreId =
//           storeCodeText.isNotEmpty ? int.tryParse(storeCodeText) : null;

//       if (inputStoreId != null) {
//         await localStorage.saveStoreId(inputStoreId);
//       }

//       final Map<String, dynamic> res = await customerRepo.registerCustomer(
//         phone: phoneToSend.value,
//         password: passwordController.text.trim(),
//         passwordConfirmation: passwordConfirmController.text.trim(),
//         name: nameController.text.trim(),
//         imagePath: selectedImagePath.value,
//       );

//       print('Registration Response: $res');

//       // ✅ الـ API بيرجع token + customer
//       final token = res['token'];
//       final customerJson = res['customer'] as Map<String, dynamic>?;
//       final errorMsg = res['error'] ?? res['message'];

//       if (token != null && customerJson != null) {
//         // ✅ ضيف الـ token جوه الـ customer
//         customerJson['token'] = token;
//         final customer = CustomerDto.fromJson(customerJson);
//         await localStorage.saveCustomer(customer);

//         await _checkStoreBeforeContinue(inputStoreId ?? 0);
//       } else {
//         // ✅ لو في errors من الـ validation
//         final errors = res['errors'];
//         String message = 'فشل في إنشاء الحساب';
//         if (errors != null && errors is Map) {
//           message = errors.values.first[0].toString();
//         } else if (errorMsg != null) {
//           message = errorMsg.toString();
//         }
//         Get.snackbar('خطأ', message, snackPosition: SnackPosition.BOTTOM);
//       }
//     } on DioException catch (dioError) {
//       final msg = dioError.response?.data?['message']?.toString() ??
//           'حدث خطأ أثناء الاتصال بالخادم';
//       Get.snackbar('خطأ في الاتصال', msg, snackPosition: SnackPosition.BOTTOM);
//     } catch (e) {
//       Get.snackbar('Error', e.toString(), snackPosition: SnackPosition.BOTTOM);
//     } finally {
//       isLoading.value = false;
//     }
//   }

//   void _goToDashboard() {
//     Get.offAllNamed('/dashboard');
//   }

//   CustomerDto? get currentCustomer => localStorage.getCustomer();

//   // ✅ Logout يرجع لشاشة Login
//   Future<void> logout() async {
//     await _clearCustomerData();

//     Get.offAllNamed('/dashboard');
//     HomeScreen.goToPage(0);

//     // ✅ مسح حقول Login قبل الانتقال
//     if (Get.isRegistered<LoginViewModel>()) {
//       final loginVM = Get.find<LoginViewModel>();
//       loginVM.clearFields();
//     }
//     // ✅ الرجوع لشاشة Login
//     Get.offAll(() => const LoginScreen(), transition: Transition.fade);
//   }

//   Future<void> _clearCustomerData() async {
//     try {
//       final prefs = await SharedPreferences.getInstance();
//       final categoryStorage =
//           CategorieLocalStorageImpl(sharedPreferences: prefs);
//       final productStorage = LocalStorageImpl(sharedPreferences: prefs);

//       await categoryStorage.clearCategorieCache();
//       await productStorage.clearProductsCache();

//       if (Get.isRegistered<ShoppingCartViewModel>()) {
//         final cartVM = Get.find<ShoppingCartViewModel>();
//         cartVM.clearCart();
//       }

//       await prefs.remove(_kCustomer);
//       await prefs.remove(_kStoreId);
//       await prefs.remove(_kStoreName);
//       await prefs.remove(_kStoreAddress);
//       await prefs.remove(_kStoreMetaDescription);
//       await prefs.remove(_kStoreFacebook_link);
//       await prefs.remove(_kStoreTelegram_link);
//       await prefs.remove(_kStoreWhatsapp_link);
//     } catch (e) {
//       debugPrint('Error clearing local data: $e');
//     }
//   }
// }
