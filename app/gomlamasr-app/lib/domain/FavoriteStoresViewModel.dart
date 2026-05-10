import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:gomlamasr/domain/cartViewModel.dart';
import 'package:gomlamasr/domain/location_filterViewModel.dart';
import 'package:gomlamasr/domain/storeViewModel.dart';
import 'package:gomlamasr/models/customer_repo_impl.dart';
import 'package:gomlamasr/models/source/local/location_filter_storage.dart';
import 'package:gomlamasr/models/source/local/store_local_storage.dart';
import 'package:gomlamasr/models/source/local/customer_local_storage.dart';
import 'package:gomlamasr/models/source/local/product_local_storage.dart';
import 'package:gomlamasr/models/source/local/categorie_local_storage.dart';
import 'package:gomlamasr/domain/productViewModel.dart';
import 'package:gomlamasr/domain/categorieViewModel.dart';
import 'package:gomlamasr/models/source/remote/api.dart';
import 'package:gomlamasr/utils/app_snackbar.dart';
import 'package:gomlamasr/views/home.dart';
import 'package:shared_preferences/shared_preferences.dart';

class FavoriteStoresViewModel extends GetxController {
  final StoreLocalStorage storeStorage;
  final CustomerLocalStorage customerStorage;
  final ApiImpl api;

  FavoriteStoresViewModel({
    required this.storeStorage,
    required this.customerStorage,
    required this.api,
  });

  final RxBool isLoading = false.obs;
  final RxBool isSyncing = false.obs;
  final RxString currentStoreName = 'جملة مصر'.obs;

  List<Map<String, dynamic>> get favoriteStores =>
      storeStorage.getFavoriteStores();

  String getStoreName(Map store) {
    final candidates = [
      store['store_name'],
      store['store_name_ar'],
      store['store_name_en'],
      store['name'],
    ];
    for (final item in candidates) {
      final value = item?.toString().trim();
      if (value != null && value.isNotEmpty) return value;
    }
    return 'متجر بدون اسم';
  }

  CustomerRepoImpl? _safeGetCustomerRepo() {
    try {
      if (Get.isRegistered<CustomerRepoImpl>()) {
        return Get.find<CustomerRepoImpl>();
      }
      return null;
    } catch (e) {
      return null;
    }
  }

  @override
  void onInit() {
    super.onInit();
    Future.delayed(const Duration(milliseconds: 500), () {
      loadFromServer();
    });
  }

  Future<void> loadFromServer() async {
    final customer = customerStorage.getCustomer();
    final token = customer?.token;
    if (token == null || token.isEmpty) return;

    final repo = _safeGetCustomerRepo();
    if (repo == null) return;

    try {
      isSyncing.value = true;
      final res = await repo.getProfile(token: token);
      final followedShops = res['followed_shops'];
      if (followedShops is List) {
        await storeStorage.syncFollowedShops(followedShops);
        currentStoreName.refresh();
        update();
      }
      print('✅ Synced ${favoriteStores.length} stores from server');
    } catch (e) {
      print('❌ Error syncing favorite stores: $e');
    } finally {
      isSyncing.value = false;
    }
  }

  Future<void> refreshStore() async {
    final storeId = customerStorage.storeId;
    print('refreshStore storeId: $storeId');
    if (storeId == null) return;
    try {
      print(
          'StoreViewModel registered: ${Get.isRegistered<StoreViewModel>()}'); // ← أضف
      if (Get.isRegistered<StoreViewModel>()) {
        final updatedStore = await api.fetchStoreWithBanners(storeId);
        print('refreshStore banners: ${updatedStore.banners.length}');
        Get.find<StoreViewModel>().currentStore.value = updatedStore;
        print(
            'currentStore updated: ${Get.find<StoreViewModel>().currentStore.value?.banners.length}'); // ← أضف

        // ✅ حفظ كل البيانات
        await customerStorage.saveStoreDetails(updatedStore.storeNameEn ?? '');
        await customerStorage.saveStoreLogo(updatedStore.storeLogo);
        await customerStorage.saveStoreAddress(updatedStore.storeAddress);
        await customerStorage.saveStoreMeta(updatedStore.metaDescription);
        await customerStorage.saveWhatsappLink(updatedStore.whatsappLink);
        await customerStorage.saveFacebookLink(updatedStore.facebookLink);
        await customerStorage.saveTelegramLink(updatedStore.telegramLink);
      }
    } catch (e) {
      print('refreshStore error: $e');
    }
  }

  Future<void> switchStore(Map store) async {
    final dynamic rawCode = store['code'] ?? store['id'];
    if (rawCode == null) {
      Get.snackbar('خطأ', 'بيانات المتجر غير صحيحة');
      return;
    }

    final int code =
        rawCode is int ? rawCode : int.tryParse(rawCode.toString()) ?? 0;
    if (code == 0) {
      Get.snackbar('خطأ', 'كود المتجر غير صحيح');
      return;
    }

    final String storeName = getStoreName(store);
    final String? storeLogo = store['store_logo']?.toString();

    try {
      isLoading.value = true;

      // 1) استدعاء السيرفر لتغيير المتجر
      final customer = customerStorage.getCustomer();
      final token = customer?.token;
      if (token != null && token.isNotEmpty) {
        final repo = _safeGetCustomerRepo();
        if (repo != null) {
          try {
            await repo.changeShop(
              token: token,
              shopeId: code,
              shopeNawId: code,
            );
          } catch (e) {
            print('⚠️ Change shop API call error: $e');
          }
        }
      }

      // 2) حفظ بيانات المتجر محلياً
      await customerStorage.saveStoreId(code);
      await customerStorage.saveStoreDetails(storeName);
      currentStoreName.value = customerStorage.storeName ?? 'جملة مصر';
      if (storeLogo != null && storeLogo.isNotEmpty) {
        await customerStorage.saveStoreLogo(storeLogo);
      }

      // 3) مسح الكاشات
      if (Get.isRegistered<LocalStorageImpl>()) {
        await Get.find<LocalStorageImpl>().clearProductsCache();
      }
      if (Get.isRegistered<CategorieLocalStorageImpl>()) {
        await Get.find<CategorieLocalStorageImpl>().clearCategorieCache();
      }

      // ✅ 4) مسح السلة لما المتجر يتبدل
      if (Get.isRegistered<ShoppingCartViewModel>()) {
        Get.find<ShoppingCartViewModel>().clearCart();
      }

      // ✅ 5) تصفير الـ ViewModels
      if (Get.isRegistered<ProductViewModel>()) {
        final prodVM = Get.find<ProductViewModel>();
        prodVM.page.value = 1;
        prodVM.filteredProductList.clear(); // ← موجود خلاص ✅
        prodVM.selectedProduct.value = null;
        prodVM.isSearching.value = false; // ← أضف هذا
      }
      if (Get.isRegistered<CategorieViewModel>()) {
        Get.find<CategorieViewModel>().page.value = 1;
      }

      // ✅ أضف هنا
      if (Get.isRegistered<LocationFilterViewModel>()) {
        final filterVM = Get.find<LocationFilterViewModel>();
        filterVM.hasFilter.value = false;
        filterVM.filterLabel.value = '';
        filterVM.selectedState.value = null;
        filterVM.selectedCity.value = null;
      }
      final prefs = await SharedPreferences.getInstance();
      await LocationFilterStorage(prefs).clearFilter();

      // 6) الانتقال للداشبورد
      Get.offAllNamed('/dashboard');
      HomeScreen.goToPage(0);

      // 7) تحديث currentStore في StoreViewModel عشان البانرات تتغير
      // if (Get.isRegistered<StoreViewModel>()) {
      //   try {
      //     final updatedStore = await api.fetchStoreWithBanners(code);
      //     Get.find<StoreViewModel>().currentStore.value = updatedStore;
      //   } catch (e) {
      //     print('⚠️ Error updating currentStore: $e');
      //   }
      // }

      // 7) تحديث currentStore في StoreViewModel عشان البانرات تتغير
      if (Get.isRegistered<StoreViewModel>()) {
        try {
          final updatedStore = await api.fetchStoreWithBanners(code);
          Get.find<StoreViewModel>().currentStore.value = updatedStore;

          // ✅ احفظ من الـ API مش من الـ map — ده اللي فيه البيانات الكاملة
          await customerStorage
              .saveStoreDetails(updatedStore.storeNameEn ?? '');
          await customerStorage.saveStoreLogo(updatedStore.storeLogo);
          await customerStorage.saveStoreAddress(updatedStore.storeAddress);
          await customerStorage.saveStoreMeta(updatedStore.metaDescription);
          await customerStorage.saveWhatsappLink(updatedStore.whatsappLink);
          await customerStorage.saveFacebookLink(updatedStore.facebookLink);
          await customerStorage.saveTelegramLink(updatedStore.telegramLink);
        } catch (e) {
          print('⚠️ Error updating currentStore: $e');
        }
      }

      // 8) إعادة تحميل الداتا
      if (Get.isRegistered<CategorieViewModel>()) {
        await Get.find<CategorieViewModel>().refreshCategories();
      }
      if (Get.isRegistered<ProductViewModel>()) {
        await Get.find<ProductViewModel>().getAllProductList(1);
      }

      // Get.snackbar(
      //   'تم التبديل',
      //   'أنت الآن تتصفح $storeName',
      //   snackPosition: SnackPosition.BOTTOM,
      //   backgroundColor: Colors.green.withOpacity(0.2),
      //   colorText: Colors.black,
      // );
      // ✅ نجاح
      AppSnackbar.success('أنت الآن تتصفح $storeName');
    } catch (e) {
      print('switchStore error => $e');
      // Get.snackbar(
      //   'خطأ',
      //   'حدث خطأ أثناء تبديل المتجر',
      //   snackPosition: SnackPosition.BOTTOM,
      //   backgroundColor: Colors.red.withOpacity(0.15),
      //   colorText: Colors.black,
      // );
      // ✅ الجديد
      AppSnackbar.error('حدث خطأ أثناء تبديل المتجر');
    } finally {
      isLoading.value = false;
    }
  }

  Future<void> removeStore(int code) async {
    final currentStoreId = customerStorage.storeId;
    try {
      final customer = customerStorage.getCustomer();
      final token = customer?.token;
      final customerId = customer?.id;
      if (token != null && token.isNotEmpty && customerId != null) {
        final repo = _safeGetCustomerRepo();
        if (repo != null) {
          await repo.unfollowStore(
            token: token,
            storeId: code,
            customerId: customerId,
          );
        }
      }
    } catch (e) {
      print('⚠️ Unfollow error: $e');
    }

    await storeStorage.removeStore(code);
    update();

    if (currentStoreId != code) return;

    await customerStorage.clearStoreOnly();

    if (Get.isRegistered<LocalStorageImpl>()) {
      await Get.find<LocalStorageImpl>().clearProductsCache();
    }
    if (Get.isRegistered<CategorieLocalStorageImpl>()) {
      await Get.find<CategorieLocalStorageImpl>().clearCategorieCache();
    }
    // ✅ مسح السلة عند حذف المتجر
    if (Get.isRegistered<ShoppingCartViewModel>()) {
      Get.find<ShoppingCartViewModel>().clearCart();
    }
    if (Get.isRegistered<ProductViewModel>()) {
      final prodVM = Get.find<ProductViewModel>();
      prodVM.page.value = 1;
      prodVM.filteredProductList.clear();
      prodVM.selectedProduct.value = null;
    }
    if (Get.isRegistered<CategorieViewModel>()) {
      Get.find<CategorieViewModel>().page.value = 1;
    }

    final stores = storeStorage.getFavoriteStores();
    if (stores.isNotEmpty) {
      await switchStore(stores.first);
    } else {
      Get.offAllNamed('/registration');
      HomeScreen.goToPage(0);
    }
  }
}

// ============================= ASSETS CODE LOGC =================================
