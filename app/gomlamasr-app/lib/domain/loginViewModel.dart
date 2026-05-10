import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:dio/dio.dart';
import 'package:gomlamasr/models/customer_repo_impl.dart';
import 'package:gomlamasr/models/dto/customer_dto.dart';
import 'package:gomlamasr/models/source/local/customer_local_storage.dart';
import 'package:gomlamasr/models/source/local/store_local_storage.dart';
import 'package:gomlamasr/domain/storeViewModel.dart';
import 'package:gomlamasr/domain/registrationViewModel.dart';
import 'package:gomlamasr/utils/app_snackbar.dart';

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
          'db': Environment.environment == 'pro' ? 'pro' : 'uat',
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
      // Get.snackbar('خطأ', 'من فضلك أدخل رقم هاتف صحيح',
      //     snackPosition: SnackPosition.BOTTOM);
      AppSnackbar.warning('من فضلك أدخل رقم هاتف صحيح');
      return;
    }
    if (password.isEmpty || password.length < 6) {
      // Get.snackbar(
      //   'خطأ في كلمة المرور',
      //   'يجب أن تتكون كلمة المرور من 6 أحرف على الأقل',
      //   snackPosition: SnackPosition.BOTTOM,
      // );
      AppSnackbar.warning('يجب أن تتكون كلمة المرور من 6 أحرف على الأقل');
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

        // Get.snackbar(
        //   'تم',
        //   data['message']?.toString() ?? 'تم تسجيل الدخول',
        //   backgroundColor: Colors.green.withOpacity(0.2),
        //   colorText: Colors.black,
        //   snackPosition: SnackPosition.TOP,
        // );
        AppSnackbar.success(data['message']?.toString() ?? 'تم تسجيل الدخول');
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
        // Get.snackbar(
        //   'خطأ في الاتصال',
        //   'مفيش اتصال بالإنترنت، تحقق من الشبكة.',
        //   snackPosition: SnackPosition.BOTTOM,
        //   backgroundColor: Colors.orange.withOpacity(0.2),
        //   colorText: Colors.black,
        //   icon: const Icon(Icons.wifi_off, color: Colors.orange),
        // );
        AppSnackbar.warning('مفيش اتصال بالإنترنت، تحقق من الشبكة.');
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
      // Get.snackbar('خطأ', 'حدث خطأ غير متوقع',
      //     snackPosition: SnackPosition.BOTTOM);
      AppSnackbar.error('حدث خطأ غير متوقع');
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
                // Get.snackbar('خطأ', 'من فضلك أدخل كود المتجر',
                //     snackPosition: SnackPosition.BOTTOM);
                AppSnackbar.error('من فضلك أدخل كود المتجر');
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
        // Get.snackbar('خطأ', 'كود المتجر غير صحيح',
        //     snackPosition: SnackPosition.BOTTOM);
        AppSnackbar.error('كود المتجر غير صحيح');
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
        // Get.snackbar(
        //   'تم',
        //   'تم تحديد المتجر بنجاح',
        //   backgroundColor: Colors.green.withOpacity(0.2),
        //   colorText: Colors.black,
        //   snackPosition: SnackPosition.TOP,
        // );
        AppSnackbar.success('تم تحديد المتجر بنجاح');
      } else {
        // Get.snackbar('خطأ', 'لم يتم العثور على المتجر بهذا الكود',
        //     snackPosition: SnackPosition.BOTTOM);
        AppSnackbar.error('لم يتم العثور على المتجر بهذا الكود');
        await _askForStoreCode();
      }
    } catch (e) {
      print('❌ Error changing shop: $e');
      // Get.snackbar('خطأ', 'حدث خطأ أثناء جلب بيانات المتجر',
      //     snackPosition: SnackPosition.BOTTOM);
      AppSnackbar.error('حدث خطأ أثناء جلب بيانات المتجر');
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

    // Get.snackbar('خطأ', message,
    //     snackPosition: SnackPosition.BOTTOM,
    //     backgroundColor: Colors.red.withOpacity(0.2),
    //     colorText: Colors.black);
    AppSnackbar.error(message);
  }
}
