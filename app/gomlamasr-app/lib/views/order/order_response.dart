import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:get/get.dart';
import 'package:gomlamasr/domain/productViewModel.dart';
import 'package:gomlamasr/models/dto/product.dart';
import 'package:gomlamasr/models/source/local/customer_local_storage.dart';
import 'package:gomlamasr/models/source/remote/api.dart';
import 'package:gomlamasr/domain/OrderResponseViewModel.dart';
import 'package:gomlamasr/utils/helper.dart';
import 'package:gomlamasr/views/common_widgets/custom_appbar.dart';
import 'package:intl/intl.dart';
import 'package:share_plus/share_plus.dart';
import 'package:url_launcher/url_launcher.dart';

class OrderResponseScreen extends StatelessWidget {
  OrderResponseScreen({Key? key}) : super(key: key);

  final controller = Get.put(
    OrderResponseViewModel(
      api: Get.find<ApiImpl>(),
      phone: Get.find<CustomerLocalStorage>().getCustomer()!.phone!,
    ),
  );

  String _formatDate(DateTime? date) {
    if (date == null) return '-';
    return DateFormat('yyyy-MM-dd – HH:mm').format(date.toLocal());
  }

  String formatPrice(num value) {
    final formatter = NumberFormat("#,##0.00", "en_US");
    return formatter.format(value);
  }

  double parsePrice(Object? price) {
    if (price == null) return 0;
    if (price is num) return price.toDouble();
    if (price is String) {
      final cleaned = price.replaceAll(',', '').trim();
      return double.tryParse(cleaned) ?? 0;
    }
    return 0;
  }

  String money(Object? value) => formatPrice(parsePrice(value));

  @override
  Widget build(BuildContext context) {
    return AnnotatedRegion<SystemUiOverlayStyle>(
      value: SystemUiOverlayStyle(
        statusBarColor: Get.theme.primaryColor,
        statusBarIconBrightness: Brightness.light,
      ),
      child: SafeArea(
        child: Scaffold(
          backgroundColor: Get.theme.colorScheme.onBackground,
          appBar: CustomAppBar(
            title: "طلباتي السابقة",
            backgroundColor: Get.theme.colorScheme.background,
            textColor: Colors.black87,
            centerTitle: true,
            bottomHeight: 0,
            borderRadius: 0,
            showBackButton: true,
            elevation: 4.0,
            shadowColor: const Color(0xFFDBDBDB),
          ),
          body: Obx(() {
            if (controller.isLoading.value) {
              return const Center(child: CircularProgressIndicator());
            }

            if (controller.errorMessage.value.isNotEmpty) {
              return Center(
                child: Text(
                  controller.errorMessage.value,
                  style: const TextStyle(color: Colors.red, fontSize: 16),
                  textAlign: TextAlign.center,
                ),
              );
            }

            if (controller.orders.isEmpty) {
              return const Center(child: Text('لا يوجد طلبات حالياً'));
            }

            return RefreshIndicator(
              onRefresh: controller.refreshOrders,
              child: ListView.builder(
                padding: const EdgeInsets.all(12),
                itemCount: controller.orders.length,
                itemBuilder: (context, index) {
                  final order = controller.orders[index];

                  final statusColor = HexColor.fromHex(order.status.color);

                  final totalToShow = (parsePrice(order.totalOrderPrice) > 0)
                      ? order.totalOrderPrice
                      : order.totalWithCommission;
                  // final totalToShow =
                  //     (parsePrice(order.totalWithCommission) > 0)
                  //         ? order.totalWithCommission
                  //         : order.totalOrderPrice;

                  return InkWell(
                    borderRadius: BorderRadius.circular(14),
                    onTap: () {
                      Get.to(() => OrderDetailsScreen(order: order));
                    },
                    child: Card(
                      elevation: 1.5,
                      margin: const EdgeInsets.only(bottom: 10),
                      shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(14),
                      ),
                      child: Padding(
                        padding: const EdgeInsets.all(14),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Row(
                              children: [
                                Expanded(
                                  child: Text(
                                    'رقم الطلب: ${order.orderId}',
                                    style: const TextStyle(
                                      fontWeight: FontWeight.bold,
                                      fontSize: 15,
                                    ),
                                  ),
                                ),
                                Container(
                                  padding: const EdgeInsets.symmetric(
                                    horizontal: 10,
                                    vertical: 6,
                                  ),
                                  decoration: BoxDecoration(
                                    color: statusColor.withOpacity(0.12),
                                    borderRadius: BorderRadius.circular(10),
                                  ),
                                  child: Text(
                                    translateOrderStatus(order.status.code),
                                    //   order.status.text,
                                    style: TextStyle(
                                      color: statusColor,
                                      fontWeight: FontWeight.bold,
                                      fontSize: 12,
                                    ),
                                  ),
                                ),
                              ],
                            ),
                            const SizedBox(height: 8),
                            Text(
                              'التاريخ: ${_formatDate(order.createdAt)}',
                              style: const TextStyle(fontSize: 12),
                            ),
                            const SizedBox(height: 6),
                            Text(
                              'الإجمالي: ${money(totalToShow)} ${"currency".tr}',
                              style: const TextStyle(
                                fontWeight: FontWeight.bold,
                                fontSize: 13,
                              ),
                            ),
                          ],
                        ),
                      ),
                    ),
                  );
                },
              ),
            );
          }),
        ),
      ),
    );
  }
}

class OrderDetailsScreen extends StatelessWidget {
  final dynamic order; // OrderResponse
  OrderDetailsScreen({Key? key, required this.order}) : super(key: key);
  final productController = Get.find<ProductViewModel>();

  String _formatDate(DateTime? date) {
    if (date == null) return '-';
    return DateFormat('yyyy-MM-dd – HH:mm').format(date.toLocal());
  }

  String formatPrice(num value) {
    final formatter = NumberFormat("#,##0.00", "en_US");
    return formatter.format(value);
  }

  double parsePrice(Object? price) {
    if (price == null) return 0;
    if (price is num) return price.toDouble();
    if (price is String) {
      final cleaned = price.replaceAll(',', '').trim();
      return double.tryParse(cleaned) ?? 0;
    }
    return 0;
  }

  String money(Object? value) => formatPrice(parsePrice(value));

  String _buildReceiptUrl() {
    final raw = order.receiptUrl?.toString().trim() ?? '';
    if (raw.isEmpty) return '';
    return Uri.encodeFull(raw);
  }

  Future<void> _shareReceiptUrl() async {
    final url = _buildReceiptUrl();

    if (url.isEmpty) {
      Get.snackbar('خطأ', 'رابط الفاتورة غير متاح');
      return;
    }

    // await Share.share(url);
    await Share.share('فاتورة الطلب رقم ${order.orderId}\n$url');
  }

  Future<void> _copyReceiptUrl() async {
    final url = _buildReceiptUrl();

    if (url.isEmpty) {
      Get.snackbar('خطأ', 'رابط الفاتورة غير متاح');
      return;
    }

    await Clipboard.setData(ClipboardData(text: url));
    Get.snackbar('تم', 'تم نسخ رابط الفاتورة');
  }

  Future<void> _openReceiptUrl() async {
    final url = _buildReceiptUrl();

    if (url.isEmpty) {
      Get.snackbar('خطأ', 'رابط الفاتورة غير متاح');
      return;
    }

    final uri = Uri.tryParse(url);

    if (uri == null) {
      Get.snackbar('خطأ', 'رابط الفاتورة غير صالح');
      return;
    }

    try {
      bool opened = false;

      opened = await launchUrl(
        uri,
        mode: LaunchMode.inAppBrowserView,
      );

      if (!opened) {
        opened = await launchUrl(
          uri,
          mode: LaunchMode.externalApplication,
        );
      }

      if (!opened) {
        Get.snackbar('خطأ', 'تعذر فتح رابط الفاتورة');
      }
    } catch (e) {
      Get.snackbar('خطأ', 'حصلت مشكلة أثناء فتح الرابط');
    }
  }

  Future<void> _showReceiptActions(BuildContext context) async {
    final url = _buildReceiptUrl();

    if (url.isEmpty) {
      Get.snackbar('خطأ', 'رابط الفاتورة غير متاح');
      return;
    }

    await showModalBottomSheet(
      context: context,
      builder: (_) {
        return SafeArea(
          top: false,
          child: Padding(
            padding: const EdgeInsets.all(16),
            child: Column(
              mainAxisSize: MainAxisSize.min,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text(
                  'الفاتورة',
                  style: TextStyle(fontWeight: FontWeight.bold, fontSize: 16),
                ),
                const SizedBox(height: 10),
                SelectableText(
                  url,
                  style: const TextStyle(fontSize: 12),
                ),
                const SizedBox(height: 12),
                Row(
                  children: [
                    Expanded(
                      child: ElevatedButton.icon(
                        onPressed: () async {
                          Get.back();
                          await _openReceiptUrl();
                        },
                        icon: const Icon(Icons.open_in_new),
                        label: const Text('فتح الفاتورة'),
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 8),
                Row(
                  children: [
                    Expanded(
                      child: OutlinedButton.icon(
                        onPressed: () async {
                          await Clipboard.setData(ClipboardData(text: url));
                          Get.back();
                          Get.snackbar('تم', 'تم نسخ رابط الفاتورة');
                        },
                        icon: const Icon(Icons.copy),
                        label: const Text('نسخ الرابط'),
                      ),
                    ),
                  ],
                ),
              ],
            ),
          ),
        );
      },
    );
  }

  @override
  Widget build(BuildContext context) {
    final statusColor = HexColor.fromHex(order.status.color);

    final subtotalToShow =
        (parsePrice(order.totalOrderProductWithCommissionAndMarketer) > 0)
            ? order.totalOrderProductWithCommissionAndMarketer
            : order.subtotal;
    // final subtotalToShow =
    //     (parsePrice(order.totalOrderProductWithCommission) > 0)
    //         ? order.totalOrderProductWithCommission
    //         : order.subtotal;

    final totalToShow = (parsePrice(order.totalOrderPrice) > 0)
        ? order.totalOrderPrice
        : order.totalWithCommission;
    // final totalToShow = (parsePrice(order.totalWithCommission) > 0)
    //     ? order.totalWithCommission
    //     : order.totalOrderPrice;

    return Scaffold(
      backgroundColor: Get.theme.colorScheme.onBackground,
      appBar: CustomAppBar(
        title: "تفاصيل الطلب",
        backgroundColor: Get.theme.colorScheme.background,
        textColor: Colors.black87,
        centerTitle: true,
        bottomHeight: 0,
        borderRadius: 0,
        showBackButton: true,
        elevation: 2.0,
        shadowColor: const Color(0xFFDBDBDB),
      ),
      body: ListView(
        padding: const EdgeInsets.fromLTRB(12, 12, 12, 90),
        children: [
          Card(
            shape: RoundedRectangleBorder(
              borderRadius: BorderRadius.circular(14),
            ),
            child: Padding(
              padding: const EdgeInsets.all(14),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    children: [
                      Expanded(
                        child: Text(
                          'رقم الطلب: ${order.orderId}',
                          style: const TextStyle(
                            fontWeight: FontWeight.bold,
                            fontSize: 16,
                          ),
                        ),
                      ),
                      Container(
                        padding: const EdgeInsets.symmetric(
                          horizontal: 10,
                          vertical: 6,
                        ),
                        decoration: BoxDecoration(
                          color: statusColor.withOpacity(0.12),
                          borderRadius: BorderRadius.circular(10),
                        ),
                        child: Text(
                          // order.status.text,
                          translateOrderStatus(order.status.code),
                          style: TextStyle(
                            color: statusColor,
                            fontWeight: FontWeight.bold,
                            fontSize: 12,
                          ),
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 8),
                  Text(
                    'التاريخ: ${_formatDate(order.createdAt)}',
                    style: const TextStyle(fontSize: 12),
                  ),
                ],
              ),
            ),
          ),
          Builder(
            builder: (_) {
              final localCustomer =
                  Get.find<CustomerLocalStorage>().getCustomer();

              String pick(String? orderValue, String? localValue) {
                if (orderValue != null && orderValue.trim().isNotEmpty) {
                  return orderValue;
                }
                if (localValue != null && localValue.trim().isNotEmpty) {
                  return localValue;
                }
                return '-';
              }

              return Card(
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(14),
                ),
                child: Padding(
                  padding: const EdgeInsets.all(14),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Text(
                        'بيانات العميل',
                        style: TextStyle(
                          fontWeight: FontWeight.bold,
                          fontSize: 14,
                        ),
                      ),
                      const SizedBox(height: 10),
                      _kv('الاسم', pick(order.name, localCustomer?.name)),
                      _kv('الموبايل', pick(order.phone, localCustomer?.phone)),
                      _kv('موبايل 2',
                          pick(order.phone2, localCustomer?.phone2)),
                      const Divider(height: 18),
                      _kv('الشارع', pick(order.street, localCustomer?.street)),
                      _kv('المنزل', pick(order.home, localCustomer?.home)),
                      _kv('الشقة', pick(order.flat, localCustomer?.flat)),
                    ],
                  ),
                ),
              );
            },
          ),
          Card(
            shape: RoundedRectangleBorder(
              borderRadius: BorderRadius.circular(14),
            ),
            child: Padding(
              padding: const EdgeInsets.all(14),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const Text(
                    'المنتجات',
                    style: TextStyle(fontWeight: FontWeight.bold, fontSize: 14),
                  ),
                  const SizedBox(height: 10),
                  ...order.orderProducts.map<Widget>((p) {
                    return Column(
                      children: [
                        Row(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Expanded(
                              child: FutureBuilder<Product?>(
                                future: productController.getProductById(
                                  BigInt.from(p.productId),
                                ),
                                builder: (context, snapshot) {
                                  final productName =
                                      snapshot.data?.productname;

                                  return Text(
                                    (productName != null &&
                                            productName.trim().isNotEmpty)
                                        ? productName
                                        : 'منتج رقم: ${p.productId}',
                                    style: const TextStyle(
                                      fontWeight: FontWeight.bold,
                                    ),
                                  );
                                },
                              ),
                            ),
                            //   child: Text(
                            //     'منتج رقم: ${p.productId}',
                            //     style: const TextStyle(
                            //       fontWeight: FontWeight.bold,
                            //     ),
                            //   ),
                            // ),
                            Text(
                              'x${p.quantity}',
                              style: const TextStyle(
                                fontWeight: FontWeight.bold,
                              ),
                            ),
                          ],
                        ),
                        const SizedBox(height: 6),
                        // _small(
                        //   'سعر الوحدة: ${money(p.productPrice)} ${"currency".tr}',
                        // ),
                        // _small(
                        //   'إجمالي المنتج: ${money(p.totalProductPriceWithSiteCommission)} ${"currency".tr}',
                        // ),

                        // _small(
                        //   'سعر المنتج: ${money(p.productPrice)} ${"currency".tr}',
                        // ),
                        // _small(
                        //   'عمولة الموقع: ${money(p.siteCommission)} ${"currency".tr}',
                        // ),
                        // _small(
                        //   'عمولة المسوق: ${money(p.commission)} ${"currency".tr}',
                        // ),
                        // _small(
                        //   'سعر الوحدة بعد العمولات: ${money(p.productPrice + p.siteCommission + p.commission)} ${"currency".tr}',
                        // ),

                        _small(
                          'سعر الوحدة: ${money(p.productPrice + p.siteCommission + p.commission)} ${"currency".tr}',
                        ),
                        // _small(
                        //   'الوزن: ',
                        // ),
                        _small(
                          'إجمالي المنتج: ${money(p.totalProductPriceWithSiteCommissionAndMarketer)} ${"currency".tr}',
                        ),
                        const Divider(height: 18),
                      ],
                    );
                  }).toList(),
                ],
              ),
            ),
          ),
          Card(
            shape: RoundedRectangleBorder(
              borderRadius: BorderRadius.circular(14),
            ),
            child: Padding(
              padding: const EdgeInsets.all(14),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const Text(
                    'ملخص الطلب',
                    style: TextStyle(fontWeight: FontWeight.bold, fontSize: 14),
                  ),
                  const SizedBox(height: 10),
                  _kv(
                    'إجمالي المنتجات',
                    '${money(subtotalToShow)} ${"currency".tr}',
                  ),
                  _kv(
                    'الشحن',
                    '${money(order.shipping)} ${"currency".tr}',
                  ),
                  if (parsePrice(order.overweightPrice) > 0)
                    _kv(
                      'الوزن الزائد',
                      '${money(order.overweightPrice)} ${"currency".tr}',
                    ),
                  const Divider(height: 18),
                  Row(
                    children: [
                      const Expanded(
                        child: Text(
                          'الإجمالي',
                          style: TextStyle(
                            fontWeight: FontWeight.bold,
                            fontSize: 16,
                            color: Colors.red,
                          ),
                        ),
                      ),
                      Text(
                        '${money(totalToShow)} ${"currency".tr}',
                        style: const TextStyle(
                          color: Colors.black,
                          fontSize: 16,
                        ),
                      ),
                    ],
                  ),
                ],
              ),
            ),
          ),
        ],
      ),
      // bottomNavigationBar: SafeArea(
      //   top: false,
      //   child: Padding(
      //     padding: const EdgeInsets.all(12),
      //     child: Row(
      //       children: [
      //         Expanded(
      //           child: ElevatedButton.icon(
      //             onPressed: () => _showReceiptActions(context),
      //             icon: const Icon(Icons.receipt_long),
      //             label: const Text('فتح الفاتورة'),
      //           ),
      //         ),
      //         const SizedBox(width: 10),
      //         OutlinedButton.icon(
      //           onPressed: () async {
      //             await Clipboard.setData(
      //               ClipboardData(text: order.orderId.toString()),
      //             );
      //             Get.snackbar('تم', 'تم نسخ رقم الطلب');
      //           },
      //           icon: const Icon(Icons.copy),
      //           label: const Text('نسخ'),
      //         ),
      //       ],
      //     ),
      //   ),
      // ),
      bottomNavigationBar: SafeArea(
        top: false,
        child: Padding(
          padding: const EdgeInsets.all(12),
          child: Row(
            children: [
              Expanded(
                child: ElevatedButton.icon(
                  onPressed: _openReceiptUrl,
                  icon: const Icon(Icons.receipt_long),
                  label: const Text('فتح الفاتورة'),
                ),
              ),
              const SizedBox(width: 10),
              Expanded(
                child: OutlinedButton.icon(
                  style: OutlinedButton.styleFrom(
                    foregroundColor: Get.theme.primaryColor,
                    side: BorderSide(color: Get.theme.primaryColor),
                  ),
                  onPressed: _shareReceiptUrl,
                  icon: const Icon(Icons.share),
                  label: const Text('مشاركة'),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _kv(String k, String v) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 6),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          SizedBox(
            width: 90,
            child: Text(
              k,
              style: const TextStyle(
                fontWeight: FontWeight.w600,
                fontSize: 12,
              ),
            ),
          ),
          Expanded(
            child: Text(
              v,
              style: const TextStyle(fontSize: 12),
            ),
          ),
        ],
      ),
    );
  }

  Widget _small(String t) {
    return Align(
      alignment: Alignment.centerLeft,
      child: Text(
        t,
        style: const TextStyle(fontSize: 12),
      ),
    );
  }
}

/// تحويل كود اللون HEX
class HexColor extends Color {
  HexColor(final int hex) : super(hex);

  static Color fromHex(String hexString) {
    final buffer = StringBuffer();
    if (hexString.length == 6 || hexString.length == 7) {
      buffer.write('ff');
    }
    buffer.write(hexString.replaceFirst('#', ''));
    return Color(int.parse(buffer.toString(), radix: 16));
  }
}

// import 'package:flutter/material.dart';
// import 'package:flutter/services.dart';
// import 'package:get/get.dart';
// import 'package:gomlamasr/models/source/local/customer_local_storage.dart';
// import 'package:gomlamasr/models/source/remote/api.dart';
// import 'package:gomlamasr/domain/OrderResponseViewModel.dart';
// import 'package:gomlamasr/utils/helper.dart';
// import 'package:gomlamasr/views/common_widgets/custom_appbar.dart';
// import 'package:intl/intl.dart';
// import 'package:url_launcher/url_launcher.dart';

// class OrderResponseScreen extends StatelessWidget {
//   OrderResponseScreen({Key? key}) : super(key: key);

//   final controller = Get.put(
//     OrderResponseViewModel(
//       api: Get.find<ApiImpl>(),
//       phone: Get.find<CustomerLocalStorage>().getCustomer()!.phone!,
//     ),
//   );

//   String _formatDate(DateTime? date) {
//     if (date == null) return '-';
//     return DateFormat('yyyy-MM-dd – HH:mm').format(date.toLocal());
//   }

//   String formatPrice(num value) {
//     final formatter = NumberFormat("#,##0.00", "en_US");
//     return formatter.format(value);
//   }

//   double parsePrice(Object? price) {
//     if (price == null) return 0;
//     if (price is num) return price.toDouble();
//     if (price is String) {
//       final cleaned = price.replaceAll(',', '').trim();
//       return double.tryParse(cleaned) ?? 0;
//     }
//     return 0;
//   }

//   String money(Object? value) => formatPrice(parsePrice(value));

//   @override
//   Widget build(BuildContext context) {
//     return AnnotatedRegion<SystemUiOverlayStyle>(
//       value: SystemUiOverlayStyle(
//         statusBarColor: Get.theme.primaryColor,
//         statusBarIconBrightness: Brightness.light,
//       ),
//       child: SafeArea(
//         child: Scaffold(
//           backgroundColor: Get.theme.colorScheme.onBackground,
//           appBar: CustomAppBar(
//             title: "طلباتي السابقة",
//             backgroundColor: Get.theme.colorScheme.background,
//             textColor: Colors.black87,
//             centerTitle: true,
//             bottomHeight: 0,
//             borderRadius: 0,
//             showBackButton: true,
//             elevation: 4.0,
//             shadowColor: const Color(0xFFDBDBDB),
//           ),
//           body: Obx(() {
//             if (controller.isLoading.value) {
//               return const Center(child: CircularProgressIndicator());
//             }

//             if (controller.errorMessage.value.isNotEmpty) {
//               return Center(
//                 child: Text(
//                   controller.errorMessage.value,
//                   style: const TextStyle(color: Colors.red, fontSize: 16),
//                   textAlign: TextAlign.center,
//                 ),
//               );
//             }

//             if (controller.orders.isEmpty) {
//               return const Center(child: Text('لا يوجد طلبات حالياً'));
//             }

//             return RefreshIndicator(
//               onRefresh: controller.refreshOrders,
//               child: ListView.builder(
//                 padding: const EdgeInsets.all(12),
//                 itemCount: controller.orders.length,
//                 itemBuilder: (context, index) {
//                   final order = controller.orders[index];

//                   final statusColor = HexColor.fromHex(order.status.color);

//                   final totalToShow =
//                       (parsePrice(order.totalWithCommission) > 0)
//                           ? order.totalWithCommission
//                           : order.totalOrderPrice;

//                   return InkWell(
//                     borderRadius: BorderRadius.circular(14),
//                     onTap: () {
//                       Get.to(() => OrderDetailsScreen(order: order));
//                     },
//                     child: Card(
//                       elevation: 1.5,
//                       margin: const EdgeInsets.only(bottom: 10),
//                       shape: RoundedRectangleBorder(
//                         borderRadius: BorderRadius.circular(14),
//                       ),
//                       child: Padding(
//                         padding: const EdgeInsets.all(14),
//                         child: Column(
//                           crossAxisAlignment: CrossAxisAlignment.start,
//                           children: [
//                             Row(
//                               children: [
//                                 Expanded(
//                                   child: Text(
//                                     'رقم الطلب: ${order.orderId}',
//                                     style: const TextStyle(
//                                       fontWeight: FontWeight.bold,
//                                       fontSize: 15,
//                                     ),
//                                   ),
//                                 ),
//                                 Container(
//                                   padding: const EdgeInsets.symmetric(
//                                       horizontal: 10, vertical: 6),
//                                   decoration: BoxDecoration(
//                                     color: statusColor.withOpacity(0.12),
//                                     borderRadius: BorderRadius.circular(10),
//                                   ),
//                                   child: Text(
//                                     order.status.text,
//                                     style: TextStyle(
//                                       color: statusColor,
//                                       fontWeight: FontWeight.bold,
//                                       fontSize: 12,
//                                     ),
//                                   ),
//                                 ),
//                               ],
//                             ),
//                             const SizedBox(height: 8),
//                             Text(
//                               'التاريخ: ${_formatDate(order.createdAt)}',
//                               style: const TextStyle(fontSize: 12),
//                             ),
//                             const SizedBox(height: 6),
//                             Text(
//                               'الإجمالي: ${money(totalToShow)} ${"currency".tr}',
//                               style: const TextStyle(
//                                 fontWeight: FontWeight.bold,
//                                 fontSize: 13,
//                               ),
//                             ),
//                           ],
//                         ),
//                       ),
//                     ),
//                   );
//                 },
//               ),
//             );
//           }),
//         ),
//       ),
//     );
//   }
// }

// class OrderDetailsScreen extends StatelessWidget {
//   final dynamic order; // OrderResponse
//   const OrderDetailsScreen({Key? key, required this.order}) : super(key: key);

//   String _formatDate(DateTime? date) {
//     if (date == null) return '-';
//     return DateFormat('yyyy-MM-dd – HH:mm').format(date.toLocal());
//   }

//   String _safeText(String? v, {String fallback = '-'}) {
//     if (v == null || v.trim().isEmpty) return fallback;
//     return v;
//   }

//   String formatPrice(num value) {
//     final formatter = NumberFormat("#,##0.00", "en_US");
//     return formatter.format(value);
//   }

//   double parsePrice(Object? price) {
//     if (price == null) return 0;
//     if (price is num) return price.toDouble();
//     if (price is String) {
//       final cleaned = price.replaceAll(',', '').trim();
//       return double.tryParse(cleaned) ?? 0;
//     }
//     return 0;
//   }

//   String money(Object? value) => formatPrice(parsePrice(value));

//   String _buildPdfUrl() => order.receiptUrl ?? '';

//   Future<void> _openPdfUrl(BuildContext context) async {
//     final url = _buildPdfUrl();

//     if (url.trim().isEmpty) {
//       Get.snackbar('خطأ', 'رابط الفاتورة غير متاح');
//       return;
//     }

//     await showModalBottomSheet(
//       context: context,
//       builder: (_) {
//         return SafeArea(
//           top: false,
//           child: Padding(
//             padding: const EdgeInsets.all(16),
//             child: Column(
//               mainAxisSize: MainAxisSize.min,
//               crossAxisAlignment: CrossAxisAlignment.start,
//               children: [
//                 const Text(
//                   'تحميل PDF',
//                   style: TextStyle(fontWeight: FontWeight.bold, fontSize: 16),
//                 ),
//                 const SizedBox(height: 10),
//                 SelectableText(
//                   url,
//                   style: const TextStyle(fontSize: 12),
//                 ),
//                 const SizedBox(height: 12),
//                 Row(
//                   children: [
//                     Expanded(
//                       child: ElevatedButton.icon(
//                         onPressed: () async {
//                           await Clipboard.setData(ClipboardData(text: url));
//                           Get.back();
//                           Get.snackbar('تم', 'تم نسخ رابط الـ PDF');
//                         },
//                         icon: const Icon(Icons.copy),
//                         label: const Text('نسخ الرابط'),
//                       ),
//                     ),
//                   ],
//                 ),
//                 const SizedBox(height: 8),
//                 Row(
//                   children: [
//                     Expanded(
//                       child: OutlinedButton.icon(
//                         onPressed: () async {
//                           final uri = Uri.tryParse(url);
//                           if (uri == null) {
//                             Get.snackbar('خطأ', 'الرابط غير صالح');
//                             return;
//                           }

//                           try {
//                             if (await canLaunchUrl(uri)) {
//                               await launchUrl(
//                                 uri,
//                                 mode: LaunchMode.externalApplication,
//                               );
//                             } else {
//                               Get.snackbar('خطأ', 'مش قادر أفتح الرابط');
//                             }
//                           } catch (_) {
//                             Get.snackbar('خطأ', 'حصلت مشكلة أثناء فتح الرابط');
//                           }
//                         },
//                         icon: const Icon(Icons.open_in_new),
//                         label: const Text('فتح الرابط'),
//                       ),
//                     ),
//                   ],
//                 ),
//               ],
//             ),
//           ),
//         );
//       },
//     );
//   }

//   @override
//   Widget build(BuildContext context) {
//     final statusColor = HexColor.fromHex(order.status.color);

//     final subtotalToShow =
//         (parsePrice(order.totalOrderProductWithCommission) > 0)
//             ? order.totalOrderProductWithCommission
//             : order.subtotal;

//     final totalToShow = (parsePrice(order.totalWithCommission) > 0)
//         ? order.totalWithCommission
//         : order.totalOrderPrice;

//     return Scaffold(
//       backgroundColor: Get.theme.colorScheme.onBackground,
//       appBar: CustomAppBar(
//         title: "تفاصيل الطلب",
//         backgroundColor: Get.theme.colorScheme.background,
//         textColor: Colors.black87,
//         centerTitle: true,
//         bottomHeight: 0,
//         borderRadius: 0,
//         showBackButton: true,
//         elevation: 2.0,
//         shadowColor: const Color(0xFFDBDBDB),
//       ),

//       // ✅ خلي المحتوى يعمل scroll عادي، وسيب مساحة تحت عشان الزرار الثابت
//       body: ListView(
//         padding: const EdgeInsets.fromLTRB(12, 12, 12, 90),
//         children: [
//           // Header
//           Card(
//             shape: RoundedRectangleBorder(
//               borderRadius: BorderRadius.circular(14),
//             ),
//             child: Padding(
//               padding: const EdgeInsets.all(14),
//               child: Column(
//                 crossAxisAlignment: CrossAxisAlignment.start,
//                 children: [
//                   Row(
//                     children: [
//                       Expanded(
//                         child: Text(
//                           'رقم الطلب: ${order.orderId}',
//                           style: const TextStyle(
//                             fontWeight: FontWeight.bold,
//                             fontSize: 16,
//                           ),
//                         ),
//                       ),
//                       Container(
//                         padding: const EdgeInsets.symmetric(
//                             horizontal: 10, vertical: 6),
//                         decoration: BoxDecoration(
//                           color: statusColor.withOpacity(0.12),
//                           borderRadius: BorderRadius.circular(10),
//                         ),
//                         child: Text(
//                           order.status.text,
//                           style: TextStyle(
//                             color: statusColor,
//                             fontWeight: FontWeight.bold,
//                             fontSize: 12,
//                           ),
//                         ),
//                       ),
//                     ],
//                   ),
//                   const SizedBox(height: 8),
//                   Text(
//                     'التاريخ: ${_formatDate(order.createdAt)}',
//                     style: const TextStyle(fontSize: 12),
//                   ),
//                 ],
//               ),
//             ),
//           ),

//           // Customer (مع fallback من local storage)
//           Builder(
//             builder: (_) {
//               final localCustomer =
//                   Get.find<CustomerLocalStorage>().getCustomer();

//               String pick(String? orderValue, String? localValue) {
//                 if (orderValue != null && orderValue.trim().isNotEmpty) {
//                   return orderValue;
//                 }
//                 if (localValue != null && localValue.trim().isNotEmpty) {
//                   return localValue;
//                 }
//                 return '-';
//               }

//               return Card(
//                 shape: RoundedRectangleBorder(
//                   borderRadius: BorderRadius.circular(14),
//                 ),
//                 child: Padding(
//                   padding: const EdgeInsets.all(14),
//                   child: Column(
//                     crossAxisAlignment: CrossAxisAlignment.start,
//                     children: [
//                       const Text(
//                         'بيانات العميل',
//                         style: TextStyle(
//                             fontWeight: FontWeight.bold, fontSize: 14),
//                       ),
//                       const SizedBox(height: 10),
//                       _kv('الاسم', pick(order.name, localCustomer?.name)),
//                       _kv('الموبايل', pick(order.phone, localCustomer?.phone)),
//                       _kv('موبايل 2',
//                           pick(order.phone2, localCustomer?.phone2)),
//                       const Divider(height: 18),
//                       _kv('الشارع', pick(order.street, localCustomer?.street)),
//                       _kv('المنزل', pick(order.home, localCustomer?.home)),
//                       _kv('الشقة', pick(order.flat, localCustomer?.flat)),
//                     ],
//                   ),
//                 ),
//               );
//             },
//           ),

//           // Products
//           Card(
//             shape: RoundedRectangleBorder(
//               borderRadius: BorderRadius.circular(14),
//             ),
//             child: Padding(
//               padding: const EdgeInsets.all(14),
//               child: Column(
//                 crossAxisAlignment: CrossAxisAlignment.start,
//                 children: [
//                   const Text(
//                     'المنتجات',
//                     style: TextStyle(fontWeight: FontWeight.bold, fontSize: 14),
//                   ),
//                   const SizedBox(height: 10),
//                   ...order.orderProducts.map<Widget>((p) {
//                     return Column(
//                       children: [
//                         Row(
//                           crossAxisAlignment: CrossAxisAlignment.start,
//                           children: [
//                             Expanded(
//                               child: Text(
//                                 'منتج رقم: ${p.productId}',
//                                 style: const TextStyle(
//                                   fontWeight: FontWeight.bold,
//                                 ),
//                               ),
//                             ),
//                             Text(
//                               'x${p.quantity}',
//                               style:
//                                   const TextStyle(fontWeight: FontWeight.bold),
//                             ),
//                           ],
//                         ),
//                         const SizedBox(height: 6),
//                         _small(
//                             'سعر الوحدة: ${money(p.productPrice)} ${"currency".tr}'),
//                         _small(
//                             'إجمالي المنتج: ${money(p.totalProductPriceWithSiteCommission)} ${"currency".tr}'),
//                         const Divider(height: 18),
//                       ],
//                     );
//                   }).toList(),
//                 ],
//               ),
//             ),
//           ),

//           // Summary
//           Card(
//             shape: RoundedRectangleBorder(
//               borderRadius: BorderRadius.circular(14),
//             ),
//             child: Padding(
//               padding: const EdgeInsets.all(14),
//               child: Column(
//                 crossAxisAlignment: CrossAxisAlignment.start,
//                 children: [
//                   const Text(
//                     'ملخص الطلب',
//                     style: TextStyle(fontWeight: FontWeight.bold, fontSize: 14),
//                   ),
//                   const SizedBox(height: 10),
//                   _kv(
//                     'إجمالي المنتجات',
//                     '${money(subtotalToShow)} ${"currency".tr}',
//                   ),
//                   _kv(
//                     'الشحن',
//                     '${money(order.shipping)} ${"currency".tr}',
//                   ),
//                   if (parsePrice(order.overweightPrice) > 0)
//                     _kv(
//                       'الوزن الزائد',
//                       '${money(order.overweightPrice)} ${"currency".tr}',
//                     ),
//                   const Divider(height: 18),
//                   Row(
//                     children: [
//                       const Expanded(
//                         child: Text(
//                           'الإجمالي',
//                           style: TextStyle(
//                             fontWeight: FontWeight.bold,
//                             fontSize: 16,
//                             color: Colors.red,
//                           ),
//                         ),
//                       ),
//                       Text(
//                         '${money(totalToShow)} ${"currency".tr}',
//                         style: const TextStyle(
//                           color: Colors.black,
//                           fontSize: 16,
//                         ),
//                       ),
//                     ],
//                   ),
//                 ],
//               ),
//             ),
//           ),
//         ],
//       ),

//       // ✅ الزرار ثابت تحت + SafeArea عشان ما يدخلش تحت أزرار النظام
//       bottomNavigationBar: SafeArea(
//         top: false,
//         child: Padding(
//           padding: const EdgeInsets.all(12),
//           child: Row(
//             children: [
//               Expanded(
//                 child: ElevatedButton.icon(
//                   onPressed: () => _openPdfUrl(context),
//                   icon: const Icon(Icons.picture_as_pdf),
//                   label: const Text('تحميل PDF'),
//                 ),
//               ),
//               const SizedBox(width: 10),
//               OutlinedButton.icon(
//                 onPressed: () async {
//                   await Clipboard.setData(
//                     ClipboardData(text: order.orderId.toString()),
//                   );
//                   Get.snackbar('تم', 'تم نسخ رقم الطلب');
//                 },
//                 icon: const Icon(Icons.copy),
//                 label: const Text('نسخ'),
//               ),
//             ],
//           ),
//         ),
//       ),
//     );
//   }

//   Widget _kv(String k, String v) {
//     return Padding(
//       padding: const EdgeInsets.only(bottom: 6),
//       child: Row(
//         crossAxisAlignment: CrossAxisAlignment.start,
//         children: [
//           SizedBox(
//             width: 90,
//             child: Text(
//               k,
//               style: const TextStyle(fontWeight: FontWeight.w600, fontSize: 12),
//             ),
//           ),
//           Expanded(
//             child: Text(
//               v,
//               style: const TextStyle(fontSize: 12),
//             ),
//           ),
//         ],
//       ),
//     );
//   }

//   Widget _small(String t) {
//     return Align(
//       alignment: Alignment.centerLeft,
//       child: Text(
//         t,
//         style: const TextStyle(fontSize: 12),
//       ),
//     );
//   }
// }

// /// تحويل كود اللون HEX
// class HexColor extends Color {
//   HexColor(final int hex) : super(hex);

//   static Color fromHex(String hexString) {
//     final buffer = StringBuffer();
//     if (hexString.length == 6 || hexString.length == 7) buffer.write('ff');
//     buffer.write(hexString.replaceFirst('#', ''));
//     return Color(int.parse(buffer.toString(), radix: 16));
//   }
// }
