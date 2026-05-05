import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:gomlamasr/domain/cartViewModel.dart';
import 'package:gomlamasr/domain/storeViewModel.dart';
import 'package:gomlamasr/models/dto/cart.dart';
import 'package:gomlamasr/models/dto/order.dart';
import 'package:gomlamasr/models/order_repo_Impl.dart';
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

        Get.snackbar(
          'تم بنجاح ✅',
          'تم إرسال الطلب بنجاح',
          backgroundColor: Colors.green.withOpacity(0.2),
          colorText: Colors.black,
          snackPosition: SnackPosition.BOTTOM,
        );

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
        Get.snackbar(
          'خطأ ❌',
          'فشل في إرسال الطلب: $e',
          backgroundColor: Colors.red.withOpacity(0.2),
          colorText: Colors.black,
          snackPosition: SnackPosition.BOTTOM,
        );
      });

      Get.back();
    }
  }
}
// ================== ASSETS CODE ====================

// import 'package:flutter/material.dart';
// import 'package:get/get.dart';
// import 'package:gomlamasr/domain/cartViewModel.dart';
// import 'package:gomlamasr/models/dto/cart.dart';
// import 'package:gomlamasr/models/dto/order.dart';
// import 'package:gomlamasr/models/order_repo_Impl.dart';
// import 'package:gomlamasr/utils/myStates.dart';
// import 'package:gomlamasr/views/home.dart';

// class OrderViewModel extends GetxController {
//   final OrderRepoImpl _orderRepo;

//   OrderViewModel({required OrderRepoImpl orderRepo}) : _orderRepo = orderRepo;

//   // الحالة الحالية للـ UI (تحميل - نجاح - فشل)
//   Rx<MyState> _currentState = Rx(MyState());
//   MyState get currentState => _currentState.value;

//   // قائمة المنتجات اللي هتروح في الأوردر
//   RxList<CartItem> orderItems = <CartItem>[].obs;

//   // نسخ المنتجات من الكارت للأوردر
//   void setOrderFromCart(List<CartItem> cartItems) {
//     orderItems.value = cartItems.map((e) => e.copy()).toList();
//   }

//   void clearOrder() {
//     orderItems.clear();
//   }

//   /// إعادة الحالة الافتراضية
//   void resetState() {
//     _currentState.value = MyState();
//   }

//   // إرسال الطلب للـ API
//   Future<void> createOrder(OrderRequest order) async {
//     _currentState.value = LoadingState(); // حالة التحميل

//     try {
//       await _orderRepo.createOrder(order);
//       _currentState.value = SuccessState();

//       // تأجيل أي تغييرات بعد انتهاء build الحالي
//       WidgetsBinding.instance.addPostFrameCallback((_) {
//         clearOrder();
//         Get.find<ShoppingCartViewModel>().clearCart();

//         Get.snackbar(
//           'تم بنجاح ✅',
//           'تم إرسال الطلب بنجاح',
//           backgroundColor: Colors.green.withOpacity(0.2),
//           colorText: Colors.black,
//           snackPosition: SnackPosition.BOTTOM,
//         );

//         // الانتقال للصفحة الرئيسية
//         Get.offAllNamed('/dashboard');
//         HomeScreen.goToPage(0);
//       });
//     } catch (e) {
//       _currentState.value = FailureState(e.toString());

//       WidgetsBinding.instance.addPostFrameCallback((_) {
//         Get.snackbar(
//           'خطأ ❌',
//           'فشل في إرسال الطلب: $e',
//           backgroundColor: Colors.red.withOpacity(0.2),
//           colorText: Colors.black,
//           snackPosition: SnackPosition.BOTTOM,
//         );
//       });

//       // final cartVM = Get.find<ShoppingCartViewModel>();
//       // cartVM.getCartItemList();
//       Get.back();
//       // Get.offAllNamed('/cart');
//     }
//   }
// }
