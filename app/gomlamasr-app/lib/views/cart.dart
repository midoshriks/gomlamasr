import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:get/get.dart';
import 'package:gomlamasr/constants/assets.dart';
import 'package:gomlamasr/domain/cartViewModel.dart';
import 'package:gomlamasr/domain/orderViewModel.dart';
import 'package:gomlamasr/views/common_widgets/cart_item.dart';
import 'package:gomlamasr/views/common_widgets/checkout_button.dart';
import 'package:gomlamasr/views/common_widgets/custom_appbar.dart';
import 'package:lottie/lottie.dart';

class CartScreen extends StatelessWidget {
  CartScreen({Key? key}) : super(key: key);

  final ShoppingCartViewModel cartViewModel = Get.find<ShoppingCartViewModel>();
  final OrderViewModel orderViewModel = Get.find<OrderViewModel>();

  @override
  Widget build(BuildContext context) {
    return AnnotatedRegion<SystemUiOverlayStyle>(
      value: SystemUiOverlayStyle(
        statusBarColor: Get.theme.colorScheme.background,
        statusBarIconBrightness: Brightness.light,
      ),
      child: SafeArea(
        child: Scaffold(
          backgroundColor: Get.theme.colorScheme.onBackground,
          appBar: CustomAppBar(
            title: "cart_title".tr,
            backgroundColor: Get.theme.colorScheme.background,
            textColor: Colors.black87,
            centerTitle: true,
            bottomHeight: 0,
            borderRadius: 0,
            showBackButton: false,
            elevation: 4.0,
            shadowColor: const Color(0xFFDBDBDB),
          ),
          body: Padding(
            padding: const EdgeInsets.all(8.0),
            child: Obx(() {
              final cartItemList = cartViewModel.productCartMap.values.toList();

              if (cartItemList.isEmpty) {
                return Center(
                  child: Column(
                    mainAxisAlignment: MainAxisAlignment.center,
                    children: [
                      Lottie.asset(
                        Assets.imagesEmptyBox,
                        width: 250,
                        height: 250,
                        repeat: false,
                      ),
                      const SizedBox(height: 16),
                      Text(
                        textAlign: TextAlign.center,
                        "cart_empty_message".tr,
                        style:
                            const TextStyle(fontSize: 18, color: Colors.grey),
                      ),
                    ],
                  ),
                );
              }

              return ListView.builder(
                padding:
                    const EdgeInsets.symmetric(horizontal: 4, vertical: 10),
                physics: const BouncingScrollPhysics(),
                itemCount: cartItemList.length,
                itemBuilder: (context, index) {
                  final item = cartItemList[index];
                  return Container(
                    margin: const EdgeInsets.symmetric(vertical: 10),
                    decoration: BoxDecoration(
                      color: Colors.white,
                      borderRadius: BorderRadius.circular(16),
                      boxShadow: [
                        BoxShadow(
                          color: const Color(0xFFDBDBDB).withOpacity(0.6),
                          blurRadius: 10,
                          offset: const Offset(0, 5),
                        ),
                      ],
                    ),
                    child: Padding(
                      padding: const EdgeInsets.symmetric(
                          horizontal: 10, vertical: 8),
                      child: Row(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Expanded(child: CartItemWidget(item: item)),
                          IconButton(
                            icon: const Icon(Icons.delete,
                                color: Colors.redAccent),
                            onPressed: () {
                              cartViewModel.removeItem(item);
                            },
                          ),
                        ],
                      ),
                    ),
                  );
                },
              );
            }),
          ),
          // ---------- زر الدفع مثبت أسفل الشاشة ----------
          bottomNavigationBar: Obx(() {
            final hasItems = cartViewModel.productCartMap.isNotEmpty;
            return Visibility(
              visible: hasItems,
              child: Padding(
                padding: const EdgeInsets.all(8.0),
                child: SizedBox(
                  height: 70, // ارتفاع ثابت للزر
                  child: CheckoutButton(
                    cartViewModel: cartViewModel,
                    orderViewModel: orderViewModel,
                  ),
                ),
              ),
            );
          }),
        ),
      ),
    );
  }
}
