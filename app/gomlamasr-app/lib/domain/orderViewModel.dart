import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:gomlamasr/domain/cartViewModel.dart';
import 'package:gomlamasr/domain/storeViewModel.dart';
import 'package:gomlamasr/models/dto/cart.dart';
import 'package:gomlamasr/models/dto/order.dart';
import 'package:gomlamasr/models/order_repo_Impl.dart';
import 'package:gomlamasr/utils/app_snackbar.dart';
import 'package:gomlamasr/utils/myStates.dart';
import 'package:gomlamasr/views/home.dart';

class OrderViewModel extends GetxController {
  final OrderRepoImpl _orderRepo;

  OrderViewModel({required OrderRepoImpl orderRepo}) : _orderRepo = orderRepo;

  Rx<MyState> _currentState = Rx(MyState());
  MyState get currentState => _currentState.value;

  RxList<CartItem> orderItems = <CartItem>[].obs;

  void setOrderFromCart(List<CartItem> cartItems) {
    orderItems.value = cartItems.map((e) => e.copy()).toList();
  }

  void clearOrder() {
    orderItems.clear();
  }

  void resetState() {
    _currentState.value = MyState();
  }

  Future<void> createOrder(OrderRequest order) async {
    _currentState.value = LoadingState();

    try {
      await _orderRepo.createOrder(order);
      _currentState.value = SuccessState();

      WidgetsBinding.instance.addPostFrameCallback((_) {
        clearOrder();
        Get.find<ShoppingCartViewModel>().clearCart();

        // Get.snackbar(
        //   'تم بنجاح ✅',
        //   'تم إرسال الطلب بنجاح',
        //   backgroundColor: Colors.green.withOpacity(0.2),
        //   colorText: Colors.black,
        //   snackPosition: SnackPosition.BOTTOM,
        // );
        AppSnackbar.success('تم إرسال الطلب بنجاح');

        // ✅ الانتقال للصفحة الرئيسية
        Get.offAllNamed('/dashboard');
        HomeScreen.goToPage(0);

        // ✅ إعادة تحميل بيانات المتجر (الشعار، البانرات، إلخ)
        // ده بيحل مشكلة "بيطير الصورة بتاعت العمل"
        if (Get.isRegistered<StoreViewModel>()) {
          final storeVM = Get.find<StoreViewModel>();
          storeVM.loadStores();
        }
      });
    } catch (e) {
      _currentState.value = FailureState(e.toString());

      WidgetsBinding.instance.addPostFrameCallback((_) {
        // Get.snackbar(
        //   'خطأ ❌',
        //   'فشل في إرسال الطلب: $e',
        //   backgroundColor: Colors.red.withOpacity(0.2),
        //   colorText: Colors.black,
        //   snackPosition: SnackPosition.BOTTOM,
        // );
        AppSnackbar.error('فشل في إرسال الطلب: $e');
      });

      Get.back();
    }
  }
}
