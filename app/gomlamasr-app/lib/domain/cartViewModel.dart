// =================== ASSETS CODE ========================

import 'package:get/get.dart';
import 'package:gomlamasr/models/dto/cart.dart';
import 'package:gomlamasr/models/dto/product.dart';
import 'package:gomlamasr/models/shopingCart_repo_impl.dart';
import 'package:rxdart/rxdart.dart';
import 'package:flutter/material.dart';

class ShoppingCartViewModel extends GetxController {
  final CartRepository _cartRepository;

  ShoppingCartViewModel({required CartRepository cartRepositoryImpl})
      : _cartRepository = cartRepositoryImpl;

  // ✅ استخدام RxMap مباشرة بدون getter
  final RxMap<String, CartItem> productCartMap = <String, CartItem>{}.obs;

  RxInt cartLength = 0.obs;

  final _cartController = BehaviorSubject<int>.seeded(0);
  Stream<int> get cartUpdates => _cartController.stream;

  @override
  void onClose() {
    _cartController.close();
    super.onClose();
  }

  String buildKey(CartItem cartItem) {
    final attributesKey = (cartItem.selectedAttributes ?? {}).entries.toList()
      ..sort((a, b) => (a.key ?? 0).compareTo(b.key ?? 0));
    final keyString = attributesKey.map((e) => "${e.key}:${e.value}").join(",");
    return "${cartItem.id}__$keyString";
  }

  String buildKeyForProduct(Product product,
      {Map<int?, int?>? selectedAttributes}) {
    final attributesKey = (selectedAttributes ?? {}).entries.toList()
      ..sort((a, b) => (a.key ?? 0).compareTo(b.key ?? 0));
    final keyString = attributesKey.map((e) => "${e.key}:${e.value}").join(",");
    return "${product.id}__$keyString";
  }

  void _updateCartLength() {
    cartLength.value = productCartMap.length;
    _cartController.add(productCartMap.length);
  }

  int getMaxQuantityForCartItem(CartItem cartItem) {
    if (cartItem.attributes == null ||
        cartItem.attributes!.isEmpty ||
        cartItem.selectedAttributes == null ||
        cartItem.selectedAttributes!.isEmpty) {
      return int.tryParse(cartItem.quantity ?? "0") ?? 0;
    }

    List<int> stocks = [];

    cartItem.selectedAttributes!.forEach((attributeId, optionId) {
      final attribute = cartItem.attributes!.firstWhere(
        (a) => a.id == attributeId,
        orElse: () => ProductAttribute(id: 0, name: "", options: []),
      );

      final option = attribute.options?.firstWhere(
        (opt) => opt.id == optionId,
        orElse: () => AttributeOption(id: 0, name: "", stock: 0),
      );

      stocks.add(option?.stock ?? 0);
    });

    return stocks.isEmpty
        ? int.tryParse(cartItem.quantity ?? "0") ?? 0
        : stocks.reduce((a, b) => a < b ? a : b);
  }

  Future<void> addToCart(CartItem cartItem) async {
    final key = buildKey(cartItem);

    if (productCartMap.isNotEmpty) {
      // final firstItem = productCartMap.values.first;
      final firstItem = productCartMap.values.first;

      // 👇 حطهم هنا
      print("============== DEBUG CART ==============");
      print("NEW storehouse: '${cartItem.storehouse}'");
      print("FIRST storehouse: '${firstItem.storehouse}'");

      print("NEW shopName: '${cartItem.shopName}'");
      print("FIRST shopName: '${firstItem.shopName}'");
      print("=========================================");

      final newStore = (cartItem.storehouse ?? "").trim().toLowerCase();
      final firstStore = (firstItem.storehouse ?? "").trim().toLowerCase();

      final newShop = (cartItem.shopName ?? "").trim().toLowerCase();
      final firstShop = (firstItem.shopName ?? "").trim().toLowerCase();

      // if (cartItem.storehouse == "main" && firstItem.storehouse == "main") {
      if (newStore == "main" && firstStore == "main") {
        // مسموح، لا حاجة لعمل شيء
      } else if (newStore == "private" &&
          firstStore == "private" &&
          newShop.isNotEmpty &&
          newShop == firstShop) {
        // مسموح لأنهما private ونفس المتجر
      } else {
        // أي حالة أخرى → منع الإضافة
        Get.defaultDialog(
          title: "تنبيه",
          middleText:
              "لا يمكنك إضافة منتجات من مخازن أو تجار مختلفين في نفس السلة.\nفضلاً قم بإتمام الطلب الحالي أولاً.",
          titleStyle: TextStyle(fontSize: 20, fontWeight: FontWeight.bold),
          middleTextStyle: TextStyle(fontSize: 16),
          radius: 12,
          confirm: ElevatedButton(
            onPressed: () => Get.back(),
            style: ElevatedButton.styleFrom(
              backgroundColor: Get.theme.primaryColor,
              padding: EdgeInsets.symmetric(horizontal: 25, vertical: 12),
              shape: RoundedRectangleBorder(
                borderRadius: BorderRadius.circular(50),
              ),
            ),
            child: Text(
              "حسناً",
              style: TextStyle(
                  fontSize: 18, color: Get.theme.colorScheme.background),
            ),
          ),
        );

        return;
      }

      // if (cartItem.storehouse != "main") {
      //   if (cartItem.storehouse != firstItem.storehouse) {
      //     Get.defaultDialog(
      //       title: "تنبيه",
      //       middleText:
      //           "لا يمكنك إضافة منتجات من مخازن أو تجار مختلفين في نفس السلة.\nفضلاً قم بإتمام الطلب الحالي أولاً.",
      //       titleStyle: TextStyle(fontSize: 20, fontWeight: FontWeight.bold),
      //       middleTextStyle: TextStyle(fontSize: 16),
      //       radius: 12,
      //       confirm: ElevatedButton(
      //         onPressed: () => Get.back(),
      //         style: ElevatedButton.styleFrom(
      //           backgroundColor: Get.theme.primaryColor,
      //           padding: EdgeInsets.symmetric(horizontal: 25, vertical: 12),
      //           shape: RoundedRectangleBorder(
      //             borderRadius: BorderRadius.circular(50),
      //           ),
      //         ),
      //         child: Text(
      //           "حسناً",
      //           style: TextStyle(
      //               fontSize: 18, color: Get.theme.colorScheme.background),
      //         ),
      //       ),
      //     );

      //     return;
      //   }
      // }

      // if (cartItem.storehouse == "private") {
      //   if ((cartItem.shopName ?? "").trim() !=
      //       (firstItem.shopName ?? "").trim()) {
      //     // print(
      //     //     "cartItem: '${cartItem.shopName?.trim()}', firstItem: '${firstItem.shopName?.trim()}'");

      //     Get.defaultDialog(
      //       title: "تنبيه",
      //       middleText: "تنبيه",
      //       titleStyle: TextStyle(fontSize: 20, fontWeight: FontWeight.bold),
      //       middleTextStyle: TextStyle(fontSize: 16),
      //       radius: 12,
      //       confirm: ElevatedButton(
      //         onPressed: () => Get.back(),
      //         style: ElevatedButton.styleFrom(
      //           backgroundColor: Get.theme.primaryColor,
      //           padding: EdgeInsets.symmetric(horizontal: 25, vertical: 12),
      //           shape: RoundedRectangleBorder(
      //             borderRadius: BorderRadius.circular(50),
      //           ),
      //         ),
      //         child: Text(
      //           "حسناً",
      //           style: TextStyle(
      //               fontSize: 18, color: Get.theme.colorScheme.background),
      //         ),
      //       ),
      //     );

      //     return;
      //   }
      // }
    }

    if (cartItem.attributes != null &&
        cartItem.attributes!.isNotEmpty &&
        (cartItem.selectedAttributes == null ||
            cartItem.selectedAttributes!.isEmpty)) {
      Get.snackbar("خطأ", "لازم تختار الخصائص قبل إضافة المنتج",
          backgroundColor: Colors.red.withOpacity(0.2),
          colorText: Colors.black,
          snackPosition: SnackPosition.BOTTOM);
      return;
    }

    if (productCartMap.containsKey(key)) {
      final existing = productCartMap[key]!;
      final maxQuantity = getMaxQuantityForCartItem(existing);

      if (existing.itemQuantity < maxQuantity) {
        productCartMap[key] = existing.copyWith(
          itemQuantity: existing.itemQuantity + 1,
        );
      } else {
        Get.snackbar(
          "تنبيه",
          " تم طلب أقصى كمية متاحة لهذا المنتج",
          // " تم طلب أقصى كمية متاحة لهذا المنتج هي $maxQuantity",
          backgroundColor: Colors.red.withOpacity(0.2),
          colorText: Colors.black,
          snackPosition: SnackPosition.TOP,
        );
      }
    } else {
      productCartMap[key] = cartItem;
    }

    productCartMap.refresh();
    _updateCartLength();
    await persistCartItems();
  }

  Future<void> removeFromCart(CartItem cartItem) async {
    final key = buildKey(cartItem);

    if (productCartMap.containsKey(key)) {
      final existing = productCartMap[key]!;

      if (existing.itemQuantity > 1) {
        productCartMap[key] =
            existing.copyWith(itemQuantity: existing.itemQuantity - 1);
      } else {
        productCartMap.remove(key);
      }

      productCartMap.refresh();
      _updateCartLength();
      await persistCartItems();
    }
  }

  Future<List<CartItem>> getCartItemList() async {
    final cartItems = await _cartRepository.getCartItemList();
    // productCartMap.clear();

    for (var item in cartItems) {
      productCartMap[buildKey(item)] = item;
    }

    _updateCartLength();
    return cartItems;
  }

  Future<void> persistCartItems() async {
    final safeList = productCartMap.values.map((item) {
      final copyItem = item.copyWith(
        selectedAttributes: item.selectedAttributes?.map(
          (k, v) => MapEntry(k, v),
        ),
      );
      return copyItem;
    }).toList();

    await _cartRepository.saveCartItemList(safeList);
  }

  void clearCart() {
    productCartMap.clear();
    productCartMap.refresh();
    _updateCartLength();
    persistCartItems();
  }

  void removeItem(CartItem cartItem) {
    final key = buildKey(cartItem);
    productCartMap.remove(key);
    productCartMap.refresh();
    _updateCartLength();
    persistCartItems();
  }
}
