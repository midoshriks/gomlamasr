import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:gomlamasr/domain/cartViewModel.dart';
import 'package:gomlamasr/domain/categorieViewModel.dart';
import 'package:gomlamasr/domain/productViewModel.dart';
import 'package:gomlamasr/models/dto/store.dart';
// import 'package:gomlamasr/models/shopingCart_repo_impl.dart';
import 'package:gomlamasr/models/source/local/categorie_local_storage.dart';
import 'package:gomlamasr/models/source/local/product_local_storage.dart';
import 'package:gomlamasr/models/source/remote/api.dart';
import 'package:gomlamasr/models/source/local/customer_local_storage.dart';
import 'package:gomlamasr/views/home.dart';

class StoreViewModel extends GetxController {
  final Api api;
  final CustomerLocalStorage localStorage;

  StoreViewModel({
    required this.api,
    required this.localStorage,
  });

  var stores = <Store>[].obs;
  var currentStore = Rxn<Store>();
  var loading = false.obs;

  @override
  void onInit() {
    super.onInit();
    loadStores();
  }

  void loadStores() async {
    try {
      loading(true);

      final fetchedStores = await api.fetchStores();
      stores.value = fetchedStores;

      final savedStoreId = localStorage.storeId;

      if (savedStoreId != null) {
        currentStore.value = await api.fetchStoreWithBanners(savedStoreId);
        final s = currentStore.value;
        if (s != null) {
          await localStorage.saveStoreDetails(s.storeNameEn ?? '');
          await localStorage.saveStoreLogo(s.storeLogo);
          await localStorage.saveStoreAddress(s.storeAddress);
          await localStorage.saveStoreMeta(s.metaDescription);
          await localStorage.saveWhatsappLink(s.whatsappLink);
          await localStorage.saveFacebookLink(s.facebookLink);
          await localStorage.saveTelegramLink(s.telegramLink);
        }
      } else if (fetchedStores.isNotEmpty) {
        currentStore.value =
            await api.fetchStoreWithBanners(fetchedStores.first.id);
        // ✅ أضف هنا
        final s = currentStore.value;
        if (s != null) {
          await localStorage.saveStoreDetails(s.storeNameEn ?? '');
          await localStorage.saveStoreLogo(s.storeLogo);
          await localStorage.saveStoreAddress(s.storeAddress);
          await localStorage.saveStoreMeta(s.metaDescription);
          await localStorage.saveWhatsappLink(s.whatsappLink);
          await localStorage.saveFacebookLink(s.facebookLink);
          await localStorage.saveTelegramLink(s.telegramLink);
        }
      }

      print("المتجر الحالي: ${currentStore.value?.storeNameEn}");
      print("عدد البانرات: ${currentStore.value?.banners.length}");
    } finally {
      loading(false);
    }
  }

  Future<void> switchStore(Store store) async {
    loading(true);

    localStorage.storeId = store.id;
    localStorage.storeName = store.storeNameEn;
    localStorage.storeAddress = store.storeAddress;
    localStorage.storeLogo = store.storeLogo;

    await localStorage.saveStoreAddress(store.storeAddress);
    await localStorage.saveStoreMeta(store.metaDescription);
    await localStorage.saveWhatsappLink(store.whatsappLink);
    await localStorage.saveFacebookLink(store.facebookLink);
    await localStorage.saveTelegramLink(store.telegramLink);

    // ✅ مسح السلة لما المتجر يتبدل
    if (Get.isRegistered<ShoppingCartViewModel>()) {
      Get.find<ShoppingCartViewModel>().clearCart();
    }

    if (Get.isRegistered<LocalStorageImpl>()) {
      await Get.find<LocalStorageImpl>().clearProductsCache();
    }
    if (Get.isRegistered<CategorieLocalStorageImpl>()) {
      await Get.find<CategorieLocalStorageImpl>().clearCategorieCache();
    }

    final updatedStore = await api.fetchStoreWithBanners(store.id);

    if (Get.isRegistered<CategorieViewModel>()) {
      final catVM = Get.find<CategorieViewModel>();
      catVM.page.value = 1;
      await catVM.refreshCategories();
    }
    if (Get.isRegistered<ProductViewModel>()) {
      final prodVM = Get.find<ProductViewModel>();
      prodVM.page.value = 1;
      await prodVM.getAllProductList(1);
    }

    loading(false);

    // ✅ تحديث currentStore قبل الانتقال عشان البانرات تتغير
    currentStore.value = updatedStore;

    Get.offAllNamed('/dashboard');
    HomeScreen.goToPage(0);

    Get.snackbar(
      'تم تغيير المتجر',
      'أنت الآن في ${updatedStore.storeNameEn}',
      snackPosition: SnackPosition.BOTTOM,
      backgroundColor: Colors.green.withOpacity(0.2),
      colorText: Colors.black,
    );
  }
}
