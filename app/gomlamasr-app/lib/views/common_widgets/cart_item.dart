import 'package:cached_network_image/cached_network_image.dart';
import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:gomlamasr/constants/assets.dart';
import 'package:gomlamasr/domain/cartViewModel.dart';
import 'package:gomlamasr/utils/helper.dart';
import '../../models/dto/cart.dart';
import 'package:intl/intl.dart';

class CartItemWidget extends StatefulWidget {
  final CartItem item;

  CartItemWidget({Key? key, required this.item}) : super(key: key);

  @override
  _CartItemWidgetState createState() => _CartItemWidgetState();
}

class _CartItemWidgetState extends State<CartItemWidget> {
  final ShoppingCartViewModel cartViewModel = Get.find<ShoppingCartViewModel>();

  String formatPrice(num value) {
    final formatter = NumberFormat("#,##0.##", "en_US"); // ar_EG
    return formatter.format(value);
  }

  // حول السعر لأي نوع رقمي بغض النظر عن كونه String أو int أو double
  double parsePrice(Object? price) {
    if (price == null) return 0;
    if (price is double) return price;
    if (price is int) return price.toDouble();
    if (price is String) return double.tryParse(price) ?? 0;
    return 0;
  }

  @override
  Widget build(BuildContext context) {
    // ================================
    // ⭐ السعر الإجمالي = سعر القطعة × الكمية
    // ================================

    final double pricePerItem =
        parsePrice(cleanPrice(widget.item.price?.toString()));
    final double totalPrice = pricePerItem * widget.item.itemQuantity;

    // صورة المنتج
    final String validImageUrl = (widget.item.imagefronturl != null &&
            widget.item.imagefronturl!.isNotEmpty &&
            !widget.item.imagefronturl!.contains("no-image.jpg"))
        ? widget.item.imagefronturl!
        : 'https://gomlamasr.com/assets/front/img/no-image.jpg'; // صورة افتراضية

    bool _isNavigating = false;
    return InkWell(
      // onTap: () => Get.toNamed('/details', arguments: widget.item),
      onTap: () {
        if (!_isNavigating) {
          _isNavigating = true;
          Get.toNamed('/details', arguments: widget.item)!.then((_) {
            _isNavigating = false;
          });
        }
      },
      child: Container(
        padding: const EdgeInsets.symmetric(vertical: 16),
        child: Column(
          children: [
            Row(
              crossAxisAlignment: CrossAxisAlignment.center,
              children: [
                Container(
                  height: 60,
                  width: 60,
                  decoration: const BoxDecoration(
                    shape: BoxShape.circle,
                    color: Color(0xffE9F5FA),
                  ),
                  child: ClipOval(
                    child: CachedNetworkImage(
                      imageUrl: validImageUrl,
                      width: 60,
                      height: 60,
                      fit: BoxFit.cover,
                      placeholder: (context, url) =>
                          const Center(child: CircularProgressIndicator()),
                      errorWidget: (context, url, error) => Image.asset(
                        Assets.imagesEmptyBox, // الصورة البديلة المحلية
                        fit: BoxFit.cover,
                      ),
                    ),
                  ),
                ),
                // Container(
                //   height: 60,
                //   width: 60,
                //   decoration: const BoxDecoration(
                //     shape: BoxShape.circle,
                //     color: Color(0xffE9F5FA),
                //   ),
                //   child: ClipOval(
                //     child: CachedNetworkImage(
                //       imageUrl: widget.item.imagefronturl ?? "",
                //       width: 60,
                //       height: 60,
                //       fit: BoxFit.cover,
                //       errorWidget: (context, url, error) => Image.asset(
                //         Assets.imagesEmptyBox,
                //         fit: BoxFit.cover,
                //       ),
                //     ),
                //   ),
                // ),
                const SizedBox(width: 12),

                // الاسم + السعر الإجمالي
                Expanded(
                  flex: 2,
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        widget.item.productname ?? "اسم المنتج",
                        maxLines: 1,
                        overflow: TextOverflow.ellipsis,
                        style: const TextStyle(fontSize: 15),
                      ),
                      const SizedBox(height: 6),

                      // -------------------------
                      // ⭐ السعر الإجمالي المعروض
                      // -------------------------
                      Text(
                        // "${cleanPrice(totalPrice.toString())} ${'currency'.tr}",
                        "${formatPrice(totalPrice)} ${'currency'.tr}",
                        style: const TextStyle(
                          color: Color(0xffFF324B),
                          fontSize: 15,
                          fontWeight: FontWeight.bold,
                        ),
                      ),

                      // ⭐ لو عايز يظهر تحتها: (27 × 2 = 54)
                      Text(
                        // "(${cleanPrice(pricePerItem.toString())} × ${widget.item.itemQuantity})",
                        "(${formatPrice(pricePerItem)} × ${widget.item.itemQuantity})",
                        style: const TextStyle(
                          color: Colors.grey,
                          fontSize: 12,
                        ),
                      ),
                    ],
                  ),
                ),

                const SizedBox(width: 8),

                // أزرار التحكم في الكمية
                Container(
                  padding:
                      const EdgeInsets.symmetric(horizontal: 6, vertical: 6),
                  decoration: BoxDecoration(
                    color: const Color(0xffE9F5FA),
                    borderRadius: BorderRadius.circular(24),
                  ),
                  child: Row(
                    children: [
                      GestureDetector(
                        onTap: () => cartViewModel.removeFromCart(widget.item),
                        child: Image.asset(Assets.imagesRemoveIcon,
                            width: 26, height: 26),
                      ),
                      const SizedBox(width: 8),
                      Text(
                        widget.item.itemQuantity.toString(),
                        style: const TextStyle(
                            fontSize: 16, fontWeight: FontWeight.bold),
                      ),
                      const SizedBox(width: 8),
                      GestureDetector(
                        onTap: () => cartViewModel.addToCart(widget.item),
                        child: Image.asset(Assets.imagesAddIcon,
                            width: 26, height: 26),
                      ),
                    ],
                  ),
                )
              ],
            ),

            const SizedBox(height: 12),

            // الخصائص
            Wrap(
              spacing: 20,
              crossAxisAlignment: WrapCrossAlignment.center,
              children: widget.item.attributes != null
                  ? widget.item.attributes!.map((attribute) {
                      final selectedOptionId =
                          widget.item.selectedAttributes?[attribute.id] ??
                              attribute.options!.first.id;

                      return Row(
                        mainAxisSize: MainAxisSize.min,
                        children: [
                          Text("${attribute.name ?? ''}: "),
                          DropdownButton<int>(
                            value: selectedOptionId,
                            items: attribute.options!
                                .map((option) => DropdownMenuItem<int>(
                                      value: option.id,
                                      child: Text(option.name ?? ''),
                                    ))
                                .toList(),
                            onChanged: (value) {
                              if (value != null) {
                                setState(() {
                                  widget.item.selectedAttributes ??= {};
                                  widget.item
                                          .selectedAttributes![attribute.id] =
                                      value;
                                });
                              }
                            },
                          ),
                        ],
                      );
                    }).toList()
                  : [],
            ),
          ],
        ),
      ),
    );
  }
}
