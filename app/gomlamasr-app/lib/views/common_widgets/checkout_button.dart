import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:gomlamasr/constants/assets.dart';
import 'package:gomlamasr/domain/cartViewModel.dart';
import 'package:gomlamasr/domain/orderViewModel.dart';
import 'package:gomlamasr/utils/helper.dart';
import 'package:gomlamasr/views/home.dart';
import 'package:gomlamasr/views/order/order_screen.dart';
import 'package:lottie/lottie.dart';

class CheckoutButton extends StatelessWidget {
  final ShoppingCartViewModel cartViewModel;
  final OrderViewModel orderViewModel;
  final double height;
  final double borderRadius;

  double getCartTotal() {
    double total = 0;
    cartViewModel.productCartMap.values.forEach((item) {
      final price = cleanPrice(item.price?.toString()) is String
          ? double.tryParse(cleanPrice(item.price!.toString())) ?? 0
          : 0;
      total += price * item.itemQuantity;
    });
    return total;
  }

  const CheckoutButton({
    Key? key,
    required this.cartViewModel,
    required this.orderViewModel,
    this.height = 70,
    this.borderRadius = 40,
  }) : super(key: key);

  @override
  Widget build(BuildContext context) {
    return Obx(() {
      final cartItemList = cartViewModel.productCartMap.values.toList();
      double total = getCartTotal();

      return Container(
        padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
        decoration: BoxDecoration(
          color: Colors.white,
        ),
        child: Row(
          children: [
            // ===== زر أحمر طويل مثل الصورة =====
            Expanded(
              child: GestureDetector(
                onTap: cartItemList.isEmpty
                    ? null
                    : () {
                        Future.microtask(() {
                          orderViewModel.setOrderFromCart(cartItemList);
                        });
                        _showSuccessDialog(context);
                      },
                child: Container(
                  height: 55,
                  decoration: BoxDecoration(
                    color: cartItemList.isEmpty
                        ? Colors.grey
                        : Get.theme.primaryColor,
                    borderRadius: BorderRadius.circular(40),
                  ),
                  alignment: Alignment.center,
                  child: const Text(
                    "إتمام الشراء",
                    style: TextStyle(
                      color: Colors.white,
                      fontSize: 18,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                ),
              ),
            ),

            const SizedBox(width: 10),

            // ===== جزء السعر على اليمين =====
            Column(
              crossAxisAlignment: CrossAxisAlignment.end,
              children: [
                const Text(
                  "إجمالي السعر",
                  style: TextStyle(
                    fontSize: 14,
                    color: Colors.black87,
                    fontWeight: FontWeight.bold,
                  ),
                ),
                const SizedBox(height: 4),
                Row(
                  children: [
                    Text(
                      "${total.toStringAsFixed(2)}",
                      style: const TextStyle(
                        color: Colors.red,
                        fontSize: 18,
                        fontWeight: FontWeight.bold,
                      ),
                    ),
                    const SizedBox(width: 4),
                    Text(
                      "جنيه",
                      style: TextStyle(
                        fontSize: 14,
                        color: Colors.grey.shade800,
                      ),
                    )
                  ],
                ),
              ],
            ),
          ],
        ),
      );
    });
  }

  void _showSuccessDialog(BuildContext context) {
    showDialog(
      context: context,
      barrierDismissible: true,
      builder: (_) => AlertDialog(
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(16),
        ),
        contentPadding:
            const EdgeInsets.symmetric(horizontal: 20, vertical: 10),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            Lottie.asset(
              Assets.imagesDeveloperCoffe,
              width: 150,
              height: 150,
              repeat: true,
            ),
            const SizedBox(height: 10),
            Text(
              "checkout_success_message".tr,
              style: TextStyle(
                fontSize: 16,
                color: Get.isDarkMode ? Colors.white70 : Colors.black87,
              ),
              textAlign: TextAlign.center,
            ),
          ],
        ),
        actionsAlignment: MainAxisAlignment.center,
        actions: [
          Row(
            children: [
              SizedBox(
                width: MediaQuery.of(context).size.width *
                    0.29, // 30% of total width
                child: TextButton(
                  onPressed: () {
                    print(Get.isDialogOpen);
                    Get.back();
                    HomeScreen.goToPage(0); // هذا سينقلك إلى الصفحة الرئيسية
                  },
                  child: const Text('متابعة التسوق'),
                ),
              ),
              const SizedBox(width: 5),
              Expanded(
                // Makes the second button take the remaining space
                child: ElevatedButton(
                  style: ElevatedButton.styleFrom(
                    backgroundColor: Get.theme.primaryColor,
                  ),
                  onPressed: () {
                    if (Get.isDialogOpen == true) Get.back();
                    Future.delayed(const Duration(milliseconds: 100), () {
                      Get.to(() => OrderScreen());
                    });
                  },
                  child: const Text(
                    'إتمام الطلب',
                    style: TextStyle(color: Colors.white),
                  ),
                ),
              ),
            ],
          ),
        ],
      ),
    );
  }
}
