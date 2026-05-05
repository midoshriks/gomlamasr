import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:dio/dio.dart';
import 'package:gomlamasr/models/customer_repo_impl.dart';
import 'package:gomlamasr/models/dto/customer_dto.dart';
import 'package:gomlamasr/models/source/local/customer_local_storage.dart';
import 'package:gomlamasr/models/source/local/store_local_storage.dart';
import 'package:gomlamasr/domain/storeViewModel.dart';
import 'package:gomlamasr/domain/registrationViewModel.dart';

class LoginViewModel extends GetxController {
  final CustomerLocalStorage localStorage;
  final Dio _dio;

  // ✅ السيمنتشر القديم سيبناه زي ما هو (خلفي التوافق مع helper.dart)
  LoginViewModel({
    required this.localStorage,
    Dio? dio,
  }) : _dio = dio ??
            Dio(BaseOptions(
              baseUrl: 'https://uat-api.gomlamasr.com/api',
              followRedirects: false,
              validateStatus: (status) => status! < 500,
            )) {
    _dio.interceptors.add(InterceptorsWrapper(
      onRequest: (options, handler) {
        options.queryParameters = {
          ...?options.queryParameters,
          'db': Environment.environment == 'uat' ? 'pro' : 'uat',
        };
        print('📡 LOGIN Request URL: ${options.uri.toString()}');
        handler.next(options);
      },
    ));
  }

  final TextEditingController phoneController = TextEditingController();
  final TextEditingController passwordController = TextEditingController();
  final RxBool isLoading = false.obs;
  final RxBool obscurePassword = true.obs;

  @override
  void onInit() {
    super.onInit();
    clearFields();
  }

  @override
  void onClose() {
    phoneController.dispose();
    passwordController.dispose();
    super.onClose();
  }

  void clearFields() {
    phoneController.clear();
    passwordController.clear();
    obscurePassword.value = true;
  }

  String _formatPhone(String phone) {
    var s = phone.trim();
    if (s.startsWith('+20')) return s.replaceFirst('+20', '0');
    return s;
  }

  // ✅ Helpers آمنة للوصول للـ dependencies
  StoreLocalStorage? _safeGetStoreStorage() {
    try {
      if (Get.isRegistered<StoreLocalStorage>()) {
        return Get.find<StoreLocalStorage>();
      }
      print('⚠️ StoreLocalStorage not registered');
      return null;
    } catch (e) {
      print('⚠️ Error getting StoreLocalStorage: $e');
      return null;
    }
  }

  CustomerRepoImpl? _safeGetCustomerRepo() {
    try {
      if (Get.isRegistered<CustomerRepoImpl>()) {
        return Get.find<CustomerRepoImpl>();
      }
      print('⚠️ CustomerRepoImpl not registered');
      return null;
    } catch (e) {
      print('⚠️ Error getting CustomerRepoImpl: $e');
      return null;
    }
  }

  Future<void> login() async {
    final phone = _formatPhone(phoneController.text);
    final password = passwordController.text.trim();

    print('📱 phone: $phone');
    print('🔑 password length: ${password.length}');

    if (phone.isEmpty || phone.length < 11) {
      Get.snackbar('خطأ', 'من فضلك أدخل رقم هاتف صحيح',
          snackPosition: SnackPosition.BOTTOM);
      return;
    }
    if (password.isEmpty || password.length < 6) {
      // Get.snackbar('خطأ', 'كلمة المرور لازم تكون 6 أحرف على الأقل',
      //     snackPosition: SnackPosition.BOTTOM);
      Get.snackbar(
        'خطأ في كلمة المرور',
        'يجب أن تتكون كلمة المرور من 6 أحرف على الأقل',
        snackPosition: SnackPosition.BOTTOM,
        // backgroundColor: Colors.red.shade800,
        // colorText: Colors.white,
        // icon: const Icon(Icons.lock_outline, color: Colors.white),
        // duration: const Duration(seconds: 3),
        // margin: const EdgeInsets.all(12),
        // borderRadius: 12,
      );
      return;
    }

    isLoading.value = true;
    try {
      final response = await _dio.post(
        '/customer/login',
        data: {
          'phone': phone,
          'password': password,
        },
      );

      print('✅ Login status: ${response.statusCode}');

      if (response.statusCode == 200 && response.data is Map) {
        final data = response.data as Map<String, dynamic>;
        final token = data['token'];
        final customerJson = data['customer'] as Map<String, dynamic>?;

        if (token == null || customerJson == null) {
          _handleErrorResponse(data);
          return;
        }

        // ✅ 1) حفظ الـ customer مع الـ token
        customerJson['token'] = token;
        final customer = CustomerDto.fromJson(customerJson);
        await localStorage.saveCustomer(customer);
        print('✅ Customer saved: ${customer.name}');

        // ✅ 2) sync followed_shops (بطريقة آمنة)
        final followedShops = data['followed_shops'];
        final storeStorage = _safeGetStoreStorage();
        if (followedShops is List && storeStorage != null) {
          try {
            await storeStorage.syncFollowedShops(followedShops);
            print('✅ Synced ${followedShops.length} followed shops');
          } catch (e) {
            print('⚠️ Error syncing followed shops: $e');
          }
        }

        // ✅ 3) حفظ الـ current_shop
        final currentShop = data['current_shop'];
        if (currentShop is Map<String, dynamic>) {
          await _saveCurrentShop(currentShop);
        } else if (followedShops is List && followedShops.isNotEmpty) {
          final firstShop = followedShops.first;
          if (firstShop is Map<String, dynamic>) {
            await _saveCurrentShop(firstShop);
          } else {
            await _askForStoreCode();
          }
        } else {
          await _askForStoreCode();
        }

        Get.snackbar(
          'تم',
          data['message']?.toString() ?? 'تم تسجيل الدخول',
          backgroundColor: Colors.green.withOpacity(0.2),
          colorText: Colors.black,
          snackPosition: SnackPosition.TOP,
        );

        Get.offAllNamed('/dashboard');
      } else {
        _handleErrorResponse(response.data);
      }
    } on DioException catch (e) {
      print('❌ Login DioException: ${e.response?.data}');

      // ✅ مشكلة اتصال
      if (e.type == DioExceptionType.connectionTimeout ||
          e.type == DioExceptionType.receiveTimeout ||
          e.type == DioExceptionType.connectionError) {
        Get.snackbar(
          'خطأ في الاتصال',
          'مفيش اتصال بالإنترنت، تحقق من الشبكة.',
          snackPosition: SnackPosition.BOTTOM,
          backgroundColor: Colors.orange.withOpacity(0.2),
          colorText: Colors.black,
          icon: const Icon(Icons.wifi_off, color: Colors.orange),
        );
      } else {
        _handleErrorResponse(e.response?.data);
      }
    }
    // on DioException catch (e) {
    //   print('❌ Login DioException: ${e.response?.data}');
    //   _handleErrorResponse(e.response?.data);
    // }

    catch (e, stackTrace) {
      print('❌ Login General error: $e');
      print('❌ Stack: $stackTrace');
      Get.snackbar('خطأ', 'حدث خطأ غير متوقع',
          snackPosition: SnackPosition.BOTTOM);
    } finally {
      isLoading.value = false;
    }
  }

  // ✅ حفظ المتجر الحالي من current_shop
  Future<void> _saveCurrentShop(Map<String, dynamic> shop) async {
    try {
      final dynamic rawId = shop['id'] ?? shop['code'];
      final int? storeId = rawId is int
          ? rawId
          : (rawId != null ? int.tryParse(rawId.toString()) : null);

      if (storeId == null) {
        print('⚠️ Current shop has no valid id');
        await _askForStoreCode();
        return;
      }

      final String storeName = (shop['store_name'] ??
              shop['store_name_en'] ??
              shop['name'] ??
              'متجر بدون اسم')
          .toString();

      final String storeAddress =
          (shop['store_address'] ?? shop['address'] ?? '').toString();

      await localStorage.saveStoreId(storeId);
      await localStorage.saveStoreDetails(storeName);
      await localStorage.saveStoreAddress(storeAddress);

      print('✅ Current shop saved: $storeName (id: $storeId)');

      // ✅ جلب التفاصيل الإضافية
      await _fetchAndSaveStoreExtras(storeId);

      if (Get.isRegistered<StoreViewModel>()) {
        final storeVM = Get.find<StoreViewModel>();
        storeVM.loadStores();
      }
    } catch (e) {
      print('❌ Error saving current shop: $e');
    }
  }

  // ✅ جلب تفاصيل إضافية (logo, meta, social links)
  Future<void> _fetchAndSaveStoreExtras(int storeId) async {
    try {
      final response = await _dio.get('/store/$storeId');
      final store = response.data?['store'];

      if (response.statusCode == 200 && store != null) {
        final storeLogo = store['store_logo'];
        final storeMeta = store['meta_description'] ?? '';
        final facebookLink = store['facebook_link'] ?? '';
        final telegramLink = store['telegram_link'] ?? '';
        final whatsappLink = store['whatsapp_link'] ?? '';

        if (storeLogo != null) {
          await localStorage.saveStoreLogo(storeLogo);
        }
        await localStorage.saveStoreMeta(storeMeta);
        await localStorage.saveFacebookLink(facebookLink);
        await localStorage.saveTelegramLink(telegramLink);
        await localStorage.saveWhatsappLink(whatsappLink);

        // ✅ ضيف في الـ local followed_shops لو مش موجود
        final storeStorage = _safeGetStoreStorage();
        if (storeStorage != null) {
          try {
            await storeStorage.addStore(
              code: storeId,
              storeNameEn: store['store_name_en']?.toString() ??
                  store['name']?.toString() ??
                  'متجر',
              storeLogo: storeLogo?.toString(),
            );
          } catch (e) {
            print('⚠️ Error adding to favorite stores: $e');
          }
        }

        print('✅ Store extras saved');
      }
    } catch (e) {
      print('⚠️ Error fetching store extras: $e');
    }
  }

  // ✅ نافذة طلب كود المتجر
  Future<void> _askForStoreCode() async {
    final storeCodeInputController = TextEditingController();

    final storeCode = await Get.dialog<String>(
      AlertDialog(
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
        title: const Text('إدخال كود المتجر',
            style: TextStyle(fontWeight: FontWeight.bold)),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            const Text('من فضلك أدخل كود المتجر للمتابعة'),
            const SizedBox(height: 16),
            TextField(
              controller: storeCodeInputController,
              keyboardType: TextInputType.number,
              autofocus: true,
              decoration: InputDecoration(
                labelText: 'كود المتجر',
                hintText: 'مثال: 1737',
                border: OutlineInputBorder(
                  borderRadius: BorderRadius.circular(12),
                ),
                prefixIcon: const Icon(Icons.store),
              ),
            ),
          ],
        ),
        actions: [
          ElevatedButton(
            style: ElevatedButton.styleFrom(
                backgroundColor: Get.theme.primaryColor),
            onPressed: () {
              final code = storeCodeInputController.text.trim();
              if (code.isEmpty) {
                Get.snackbar('خطأ', 'من فضلك أدخل كود المتجر',
                    snackPosition: SnackPosition.BOTTOM);
                return;
              }
              Get.back(result: code);
            },
            child: const Text('تأكيد', style: TextStyle(color: Colors.white)),
          ),
        ],
      ),
      barrierDismissible: false,
    );

    if (storeCode != null && storeCode.isNotEmpty) {
      final storeId = int.tryParse(storeCode);
      if (storeId != null) {
        await _changeShopOnServer(storeId);
      } else {
        Get.snackbar('خطأ', 'كود المتجر غير صحيح',
            snackPosition: SnackPosition.BOTTOM);
        await _askForStoreCode();
      }
    }
  }

  // ✅ تغيير المتجر على السيرفر
  Future<void> _changeShopOnServer(int storeId) async {
    try {
      final customer = localStorage.getCustomer();
      final token = customer?.token;

      if (token == null || token.isEmpty) {
        print('⚠️ No token for change-shop');
        await localStorage.saveStoreId(storeId);
        await _fetchAndSaveStoreExtras(storeId);
        return;
      }

      final customerRepo = _safeGetCustomerRepo();
      if (customerRepo == null) {
        // ✅ fallback - لو الـ repo مش موجود، احفظ محلياً بس
        await localStorage.saveStoreId(storeId);
        await _fetchAndSaveStoreExtras(storeId);
        return;
      }

      final res = await customerRepo.changeShop(
        token: token,
        shopeId: storeId,
        shopeNawId: storeId,
      );

      final currentShop = res['current_shop'];
      if (currentShop is Map<String, dynamic>) {
        await _saveCurrentShop(currentShop);
        Get.snackbar(
          'تم',
          'تم تحديد المتجر بنجاح',
          backgroundColor: Colors.green.withOpacity(0.2),
          colorText: Colors.black,
          snackPosition: SnackPosition.TOP,
        );
      } else {
        Get.snackbar('خطأ', 'لم يتم العثور على المتجر بهذا الكود',
            snackPosition: SnackPosition.BOTTOM);
        await _askForStoreCode();
      }
    } catch (e) {
      print('❌ Error changing shop: $e');
      Get.snackbar('خطأ', 'حدث خطأ أثناء جلب بيانات المتجر',
          snackPosition: SnackPosition.BOTTOM);
      await _askForStoreCode();
    }
  }

  void _handleErrorResponse(dynamic responseData) {
    String message = 'فشل في تسجيل الدخول';

    if (responseData is Map<String, dynamic>) {
      final errorCode = responseData['error_code']; // ✅ جديد

      // ✅ تمييز بين أنواع الأخطاء
      switch (errorCode) {
        case 'PHONE_NOT_FOUND':
          message = 'رقم الهاتف غير مسجل، تحقق من الرقم أو سجل حساب جديد.';
          break;
        case 'WRONG_PASSWORD':
          message = 'كلمة المرور خطاء، حاول مرة تانية.';
          break;
        default:
          // ✅ باقي الأخطاء زي ما هي
          if (responseData['errors'] != null && responseData['errors'] is Map) {
            try {
              final errors = responseData['errors'] as Map<String, dynamic>;
              final firstField = errors.keys.first;
              final firstError = errors[firstField];
              if (firstError is List && firstError.isNotEmpty) {
                message = firstError.first.toString();
              } else if (firstError is String) {
                message = firstError;
              }
            } catch (e) {
              print('⚠️ Error parsing errors: $e');
            }
          }
          if (message == 'فشل في تسجيل الدخول' &&
              responseData['message'] != null) {
            message = responseData['message'].toString();
          }
      }
    } else if (responseData is String) {
      if (responseData.contains('Redirecting')) {
        message = 'خطأ في الاتصال بالخادم - تحقق من الإنترنت';
      } else {
        message = 'رقم الهاتف أو كلمة المرور غير صحيحة';
      }
    }

    Get.snackbar('خطأ', message,
        snackPosition: SnackPosition.BOTTOM,
        backgroundColor: Colors.red.withOpacity(0.2),
        colorText: Colors.black);
  }

  // void _handleErrorResponse(dynamic responseData) {
  //   String message = 'فشل في تسجيل الدخول';

  //   if (responseData is Map<String, dynamic>) {
  //     if (responseData['errors'] != null && responseData['errors'] is Map) {
  //       try {
  //         final errors = responseData['errors'] as Map<String, dynamic>;
  //         final firstField = errors.keys.first;
  //         final firstError = errors[firstField];

  //         if (firstError is List && firstError.isNotEmpty) {
  //           message = firstError.first.toString();
  //         } else if (firstError is String) {
  //           message = firstError;
  //         }
  //       } catch (e) {
  //         print('⚠️ Error parsing errors: $e');
  //       }
  //     }

  //     if (message == 'فشل في تسجيل الدخول' && responseData['message'] != null) {
  //       message = responseData['message'].toString();
  //     }
  //   } else if (responseData is String) {
  //     if (responseData.contains('Redirecting')) {
  //       message = 'خطأ في الاتصال بالخادم - تحقق من الإنترنت';
  //     } else {
  //       message = 'رقم الهاتف أو كلمة المرور غير صحيحة';
  //     }
  //   }

  //   Get.snackbar('خطأ', message,
  //       snackPosition: SnackPosition.BOTTOM,
  //       backgroundColor: Colors.red.withOpacity(0.2),
  //       colorText: Colors.black);
  // }
}
// ==================================================

// import 'package:dio/dio.dart';
// import 'package:flutter/material.dart';
// import 'package:get/get.dart';
// import 'package:gomlamasr/models/dto/customer_dto.dart';
// import 'package:gomlamasr/models/source/local/customer_local_storage.dart';
// import 'package:gomlamasr/domain/registrationViewModel.dart';
// import 'package:gomlamasr/domain/storeViewModel.dart';
// import 'package:shared_preferences/shared_preferences.dart';

// class LoginViewModel extends GetxController {
//   final CustomerLocalStorage localStorage;
//   final Dio _dio;

//   LoginViewModel({required this.localStorage, Dio? dio})
//       : _dio = dio ??
//             Dio(BaseOptions(
//               baseUrl: 'https://uat-api.gomlamasr.com/api',
//               followRedirects:
//                   false, // ✅ منع الـ redirect عشان نشوف الخطأ الحقيقي
//               validateStatus: (status) =>
//                   status! < 500, // ✅ قبول كل الـ status codes تحت 500
//             )) {
//     _dio.interceptors.add(InterceptorsWrapper(
//       onRequest: (options, handler) {
//         // ✅ إضافة db parameter لكل request
//         options.queryParameters = {
//           ...?options.queryParameters,
//           'db': Environment.environment == 'pro' ? 'pro' : 'uat',
//         };
//         print('📡 LOGIN Request URL: ${options.uri.toString()}');
//         handler.next(options);
//       },
//     ));
//   }

//   final TextEditingController phoneController = TextEditingController();
//   final TextEditingController passwordController = TextEditingController();
//   final RxBool isLoading = false.obs;
//   final RxBool obscurePassword = true.obs;

//   @override
//   void onInit() {
//     super.onInit();
//     // ✅ مسح الحقول عند فتح الشاشة
//     clearFields();
//   }

//   @override
//   void onClose() {
//     phoneController.dispose();
//     passwordController.dispose();
//     super.onClose();
//   }

//   // ✅ مسح الحقول
//   void clearFields() {
//     phoneController.clear();
//     passwordController.clear();
//     obscurePassword.value = true;
//   }

//   String _formatPhone(String phone) {
//     var s = phone.trim();
//     if (s.startsWith('+20')) return s.replaceFirst('+20', '0');
//     return s;
//   }

//   Future<void> login() async {
//     final phone = _formatPhone(phoneController.text);
//     final password = passwordController.text.trim();

//     print('📱 phone: $phone');
//     print('🔑 password: $password');
//     print('🌐 url: ${_dio.options.baseUrl}/customer/login');

//     if (phone.isEmpty || phone.length < 11) {
//       Get.snackbar('خطأ', 'من فضلك أدخل رقم هاتف صحيح',
//           snackPosition: SnackPosition.BOTTOM);
//       return;
//     }
//     if (password.isEmpty || password.length < 6) {
//       Get.snackbar('خطأ', 'كلمة المرور لازم تكون 6 أحرف على الأقل',
//           snackPosition: SnackPosition.BOTTOM);
//       return;
//     }

//     isLoading.value = true;
//     try {
//       final response = await _dio.post(
//         '/customer/login',
//         data: {
//           'phone': phone,
//           'password': password,
//         },
//       );

//       print('✅ Response status: ${response.statusCode}');
//       print('✅ Response data type: ${response.data.runtimeType}');
//       print('✅ Response data: ${response.data}');

//       // ✅ التأكد من إن الـ response ناجح
//       if (response.statusCode == 200 && response.data is Map) {
//         final data = response.data;
//         final customerData = data['customer'] as Map<String, dynamic>;
//         customerData['token'] =
//             data['token']; // ✅ دمج الـ token مع الـ customer

//         final customer = CustomerDto.fromJson(customerData);
//         await localStorage.saveCustomer(customer);

//         // 🔹 جلب آخر متجر كان المستخدم مسجل فيه
//         await _loadLastStoreData();

//         Get.snackbar('تم', data['message'] ?? 'تم تسجيل الدخول',
//             backgroundColor: Colors.green.withOpacity(0.2),
//             colorText: Colors.black,
//             snackPosition: SnackPosition.TOP);

//         Get.offAllNamed('/dashboard');
//       } else if (response.statusCode == 302) {
//         // ✅ Redirect - معناه في مشكلة في الـ URL
//         Get.snackbar('خطأ', 'خطأ في الاتصال بالخادم',
//             snackPosition: SnackPosition.BOTTOM);
//       } else {
//         // ✅ أي status code تاني
//         _handleErrorResponse(response.data);
//       }
//     } on DioException catch (e) {
//       print('❌ DioException: ${e.response?.statusCode}');
//       print('❌ Response data type: ${e.response?.data.runtimeType}');
//       print('❌ Response data: ${e.response?.data}');

//       // ✅ معالجة الأخطاء بشكل صحيح
//       String message = 'فشل في تسجيل الدخول';

//       if (e.response?.data != null) {
//         final responseData = e.response!.data;

//         // ✅ تأكد إن الـ response هو Map مش String (HTML)
//         if (responseData is Map<String, dynamic>) {
//           // جرب تاخد الرسالة من errors أولاً
//           if (responseData['errors'] != null && responseData['errors'] is Map) {
//             try {
//               final errors = responseData['errors'] as Map<String, dynamic>;
//               // خد أول error من أول field
//               final firstField = errors.keys.first;
//               final firstError = errors[firstField];

//               if (firstError is List && firstError.isNotEmpty) {
//                 message = firstError.first.toString();
//               } else if (firstError is String) {
//                 message = firstError;
//               }
//             } catch (parseError) {
//               print('⚠️ Error parsing errors: $parseError');
//             }
//           }

//           // لو مفيش errors، خد الـ message مباشرة
//           if (message == 'فشل في تسجيل الدخول' &&
//               responseData['message'] != null) {
//             message = responseData['message'].toString();
//           }
//         } else if (responseData is String) {
//           // ✅ لو الـ response HTML (redirect)
//           if (responseData.contains('Redirecting')) {
//             message = 'خطأ في الاتصال بالخادم - تحقق من الإنترنت';
//           } else {
//             message = 'رقم الهاتف أو كلمة المرور غير صحيحة';
//           }
//         }
//       }

//       Get.snackbar('خطأ', message,
//           snackPosition: SnackPosition.BOTTOM,
//           backgroundColor: Colors.red.withOpacity(0.2),
//           colorText: Colors.black);
//     } catch (e) {
//       print('❌ General Exception: $e');
//       Get.snackbar('خطأ', e.toString(), snackPosition: SnackPosition.BOTTOM);
//     } finally {
//       isLoading.value = false;
//     }
//   }

//   // 🔹 جلب بيانات آخر متجر كان المستخدم مسجل فيه
//   Future<void> _loadLastStoreData() async {
//     try {
//       final prefs = await SharedPreferences.getInstance();
//       final lastStoreId = prefs.getInt('store_id');

//       print('🏪 Last Store ID: $lastStoreId');

//       if (lastStoreId != null && lastStoreId > 0) {
//         // ✅ جلب بيانات المتجر من السيرفر
//         final response = await _dio.get('/store/$lastStoreId');
//         final store = response.data?['store'];

//         if (response.statusCode == 200 && store != null) {
//           final storeName = store['store_name_en'] ?? 'اسم المتجر غير معروف';
//           final storeLogo = store['store_logo'];
//           final storeAddress = store['address'] ?? '';
//           final storeMeta = store['meta_description'] ?? '';
//           final facebookLink = store['facebook_link'] ?? '';
//           final telegramLink = store['telegram_link'] ?? '';
//           final whatsappLink = store['whatsapp_link'] ?? '';

//           // ✅ حفظ بيانات المتجر
//           await localStorage.saveStoreId(lastStoreId);
//           await localStorage.saveStoreDetails(storeName);
//           await localStorage.saveStoreLogo(storeLogo);
//           await localStorage.saveStoreAddress(storeAddress);
//           await localStorage.saveStoreMeta(storeMeta);
//           await localStorage.saveFacebookLink(facebookLink);
//           await localStorage.saveTelegramLink(telegramLink);
//           await localStorage.saveWhatsappLink(whatsappLink);

//           print('✅ Store data loaded: $storeName');

//           // 🔹 تحديث StoreViewModel
//           if (Get.isRegistered<StoreViewModel>()) {
//             final storeVM = Get.find<StoreViewModel>();
//             storeVM.loadStores();
//           }
//         } else {
//           print('⚠️ Store not found, store_id: $lastStoreId');
//           // ✅ المتجر مش موجود - اطلب كود متجر جديد
//           await _askForStoreCode();
//         }
//       } else {
//         print('⚠️ No last store found');
//         // ✅ مفيش متجر محفوظ - اطلب كود المتجر
//         await _askForStoreCode();
//       }
//     } catch (e) {
//       print('❌ Error loading store data: $e');
//       // ✅ لو فشل جلب المتجر - اطلب كود متجر جديد
//       await _askForStoreCode();
//     }
//   }

//   // ✅ نافذة طلب كود المتجر
//   Future<void> _askForStoreCode() async {
//     final storeCodeInputController = TextEditingController();

//     final storeCode = await Get.dialog<String>(
//       AlertDialog(
//         shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
//         title: const Text('إدخال كود المتجر',
//             style: TextStyle(fontWeight: FontWeight.bold)),
//         content: Column(
//           mainAxisSize: MainAxisSize.min,
//           children: [
//             const Text('من فضلك أدخل كود المتجر للمتابعة'),
//             const SizedBox(height: 16),
//             TextField(
//               controller: storeCodeInputController,
//               keyboardType: TextInputType.number,
//               autofocus: true,
//               decoration: InputDecoration(
//                 labelText: 'كود المتجر',
//                 hintText: 'مثال: 1737',
//                 border: OutlineInputBorder(
//                   borderRadius: BorderRadius.circular(12),
//                 ),
//                 prefixIcon: const Icon(Icons.store),
//               ),
//             ),
//           ],
//         ),
//         actions: [
//           ElevatedButton(
//             style: ElevatedButton.styleFrom(
//                 backgroundColor: Get.theme.primaryColor),
//             onPressed: () {
//               final code = storeCodeInputController.text.trim();
//               if (code.isEmpty) {
//                 Get.snackbar('خطأ', 'من فضلك أدخل كود المتجر',
//                     snackPosition: SnackPosition.BOTTOM);
//                 return;
//               }
//               Get.back(result: code);
//             },
//             child: const Text('تأكيد', style: TextStyle(color: Colors.white)),
//           ),
//         ],
//       ),
//       barrierDismissible: false,
//     );

//     if (storeCode != null && storeCode.isNotEmpty) {
//       final storeId = int.tryParse(storeCode);
//       if (storeId != null) {
//         await _fetchAndSaveStoreData(storeId);
//       } else {
//         Get.snackbar('خطأ', 'كود المتجر غير صحيح',
//             snackPosition: SnackPosition.BOTTOM);
//         await _askForStoreCode(); // إعادة السؤال
//       }
//     }
//   }

//   // ✅ جلب وحفظ بيانات المتجر
//   Future<void> _fetchAndSaveStoreData(int storeId) async {
//     try {
//       isLoading.value = true;

//       final response = await _dio.get('/store/$storeId');
//       final store = response.data?['store'];

//       if (response.statusCode == 200 && store != null) {
//         final storeName = store['store_name_en'] ?? 'اسم المتجر غير معروف';
//         final storeLogo = store['store_logo'];
//         final storeAddress = store['address'] ?? '';
//         final storeMeta = store['meta_description'] ?? '';
//         final facebookLink = store['facebook_link'] ?? '';
//         final telegramLink = store['telegram_link'] ?? '';
//         final whatsappLink = store['whatsapp_link'] ?? '';

//         // ✅ حفظ بيانات المتجر
//         await localStorage.saveStoreId(storeId);
//         await localStorage.saveStoreDetails(storeName);
//         await localStorage.saveStoreLogo(storeLogo);
//         await localStorage.saveStoreAddress(storeAddress);
//         await localStorage.saveStoreMeta(storeMeta);
//         await localStorage.saveFacebookLink(facebookLink);
//         await localStorage.saveTelegramLink(telegramLink);
//         await localStorage.saveWhatsappLink(whatsappLink);

//         print('✅ Store data saved: $storeName');

//         // 🔹 تحديث StoreViewModel
//         if (Get.isRegistered<StoreViewModel>()) {
//           final storeVM = Get.find<StoreViewModel>();
//           storeVM.loadStores();
//         }

//         Get.snackbar('تم', 'تم تحديد المتجر بنجاح',
//             backgroundColor: Colors.green.withOpacity(0.2),
//             colorText: Colors.black,
//             snackPosition: SnackPosition.TOP);
//       } else {
//         Get.snackbar('خطأ', 'لم يتم العثور على المتجر بهذا الكود',
//             snackPosition: SnackPosition.BOTTOM);
//         await _askForStoreCode(); // إعادة السؤال
//       }
//     } catch (e) {
//       Get.snackbar('خطأ', 'حدث خطأ أثناء جلب بيانات المتجر',
//           snackPosition: SnackPosition.BOTTOM);
//       print('❌ Error fetching store: $e');
//       await _askForStoreCode(); // إعادة السؤال
//     } finally {
//       isLoading.value = false;
//     }
//   }

//   // ✅ دالة مساعدة لمعالجة الأخطاء
//   void _handleErrorResponse(dynamic responseData) {
//     String message = 'فشل في تسجيل الدخول';

//     if (responseData is Map<String, dynamic>) {
//       if (responseData['errors'] != null && responseData['errors'] is Map) {
//         try {
//           final errors = responseData['errors'] as Map<String, dynamic>;
//           final firstField = errors.keys.first;
//           final firstError = errors[firstField];

//           if (firstError is List && firstError.isNotEmpty) {
//             message = firstError.first.toString();
//           } else if (firstError is String) {
//             message = firstError;
//           }
//         } catch (e) {
//           print('⚠️ Error parsing errors: $e');
//         }
//       }

//       if (message == 'فشل في تسجيل الدخول' && responseData['message'] != null) {
//         message = responseData['message'].toString();
//       }
//     }

//     Get.snackbar('خطأ', message,
//         snackPosition: SnackPosition.BOTTOM,
//         backgroundColor: Colors.red.withOpacity(0.2),
//         colorText: Colors.black);
//   }
// }
