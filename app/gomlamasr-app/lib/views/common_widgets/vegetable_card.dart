import 'package:cached_network_image/cached_network_image.dart';
import 'package:flutter/material.dart';
import 'package:get/get.dart';
// import 'package:gomlamasr/constants/assets.dart';
import 'package:gomlamasr/domain/cartViewModel.dart';
import 'package:gomlamasr/models/dto/cart.dart';
import 'package:gomlamasr/models/dto/product.dart';
import 'package:gomlamasr/utils/helper.dart';

// Helper function to extract numeric value from price string
double _parsePrice(String? priceStr) {
  if (priceStr == null || priceStr.isEmpty) return 0.0;
  // Remove currency symbols and extract numbers
  String numericStr = priceStr.replaceAll(RegExp(r'[^\d.]'), '');
  return double.tryParse(numericStr) ?? 0.0;
}

// Helper function to extract discount percentage
int _parseDiscount(String? discountStr) {
  if (discountStr == null || discountStr.isEmpty) return 0;
  // Extract numbers from discount string
  String numericStr = discountStr.replaceAll(RegExp(r'[^\d]'), '');
  return int.tryParse(numericStr) ?? 0;
}

class VegetableCardWidget extends StatelessWidget {
  final Product product;
  VegetableCardWidget({
    Key? key,
    required this.product,
  }) : super(key: key);

  final ShoppingCartViewModel cartViewModel = Get.find<ShoppingCartViewModel>();
  bool _isLoaded = false;

  @override
  Widget build(BuildContext context) {
    // final currentPrice = _parsePrice(product.price);
    // final regularPrice = _parsePrice(product.regularPrice);
    final discountPercent = _parseDiscount(product.discount);
    final String imageUrl = (product.imagefronturl != null &&
            product.imagefronturl!.isNotEmpty &&
            !product.imagefronturl!.contains("no-image.jpg"))
        ? product.imagefronturl!
        : 'https://gomlamasr.com/assets/front/img/no-image.jpg';

    return Material(
      color: Colors.transparent,
      child: InkWell(
        onTap: () => Get.toNamed('/details', arguments: product),
        borderRadius: BorderRadius.circular(16),
        splashColor: Get.theme.primaryColor.withValues(alpha: 0.1),
        highlightColor: Get.theme.primaryColor.withValues(alpha: 0.05),
        child: AnimatedContainer(
          duration: Duration(milliseconds: 200),
          curve: Curves.easeInOut,
          decoration: BoxDecoration(
            gradient: LinearGradient(
              begin: Alignment.topLeft,
              end: Alignment.bottomRight,
              colors: [
                Colors.white,
                Colors.grey.withValues(alpha: 0.02),
              ],
            ),
            borderRadius: BorderRadius.circular(16),
            border: Border.all(
              color: Colors.grey.withValues(alpha: 0.15),
              width: 1,
            ),
            boxShadow: [
              BoxShadow(
                color: Colors.black.withValues(alpha: 0.08),
                blurRadius: 12,
                offset: Offset(0, 6),
                spreadRadius: 0,
              ),
              BoxShadow(
                color: Colors.black.withValues(alpha: 0.04),
                blurRadius: 6,
                offset: Offset(0, 2),
                spreadRadius: 0,
              ),
            ],
          ),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              // Product Image with Discount Badge
              Expanded(
                flex: 3,
                child: Stack(
                  children: [
                    Container(
                      width: double.infinity,
                      decoration: BoxDecoration(
                        borderRadius:
                            BorderRadius.vertical(top: Radius.circular(16)),
                        gradient: LinearGradient(
                          begin: Alignment.topLeft,
                          end: Alignment.bottomRight,
                          colors: [
                            Colors.grey[50]!,
                            Colors.grey[100]!,
                          ],
                        ),
                      ),
                      child: ClipRRect(
                        borderRadius:
                            BorderRadius.vertical(top: Radius.circular(16)),
                        child: Hero(
                          tag: product.id!,
                          child: product.imagefronturl != null &&
                                  product.imagefronturl!.isNotEmpty
                              ? AspectRatio(
                                  aspectRatio:
                                      1, // تحافظ على نسبة مربعة (يمكن تعدل حسب الحاجة)
                                  child: CachedNetworkImage(
                                    // imageUrl: product.imagefronturl!,
                                    imageUrl: imageUrl,
                                    fit: BoxFit.cover,
                                    filterQuality: FilterQuality.high,
                                    placeholder: (context, url) => Center(
                                        child: CircularProgressIndicator()),
                                    errorWidget: (context, url, error) => Icon(
                                      Icons.shopping_basket_outlined,
                                      color: Colors.grey[400],
                                      size: 36,
                                    ),

                                    // fit: _isLoaded
                                    //     ? BoxFit.cover
                                    //     : BoxFit.contain,
                                    // filterQuality: FilterQuality.high,
                                    // placeholder: (context, url) => Container(
                                    //   decoration: BoxDecoration(
                                    //     gradient: LinearGradient(
                                    //       colors: [
                                    //         Colors.grey[200]!,
                                    //         Colors.grey[300]!
                                    //       ],
                                    //     ),
                                    //   ),
                                    //   child: const Center(
                                    //     child: CircularProgressIndicator(
                                    //       strokeWidth: 2,
                                    //     ),
                                    //   ),
                                    // ),
                                    // errorWidget: (context, url, error) =>
                                    //     Container(
                                    //   decoration: BoxDecoration(
                                    //     gradient: LinearGradient(
                                    //       begin: Alignment.topLeft,
                                    //       end: Alignment.bottomRight,
                                    //       colors: [
                                    //         Colors.grey[200]!,
                                    //         Colors.grey[300]!
                                    //       ],
                                    //     ),
                                    //   ),
                                    //   child: Icon(
                                    //     Icons.shopping_basket_outlined,
                                    //     color: Colors.grey[400],
                                    //     size: 36,
                                    //   ),
                                    // ),
                                    imageBuilder: (context, imageProvider) {
                                      // الصورة اتحملت بالكامل، نغير fit لـ cover
                                      if (!_isLoaded) {
                                        WidgetsBinding.instance
                                            .addPostFrameCallback((_) {});
                                      }
                                      return Image(
                                        image: imageProvider,
                                        fit: BoxFit.cover,
                                      );
                                    },
                                    fadeInDuration:
                                        const Duration(milliseconds: 400),
                                  ),
                                )
                              : Container(
                                  decoration: BoxDecoration(
                                    gradient: LinearGradient(
                                      begin: Alignment.topLeft,
                                      end: Alignment.bottomRight,
                                      colors: [
                                        Colors.grey[200]!,
                                        Colors.grey[300]!
                                      ],
                                    ),
                                  ),
                                  child: Icon(
                                    Icons.shopping_basket_outlined,
                                    color: Colors.grey[400],
                                    size: 36,
                                  ),
                                ),
                        ),
                      ),
                    ),
                    // Modern Discount Badge
                    if (discountPercent > 0)
                      Positioned(
                        top: 8,
                        left: 8,
                        child: Container(
                          padding:
                              EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                          decoration: BoxDecoration(
                            gradient: LinearGradient(
                              colors: discountPercent >= 20
                                  ? [Colors.red[400]!, Colors.red[600]!]
                                  : [Colors.orange[400]!, Colors.orange[600]!],
                            ),
                            borderRadius: BorderRadius.circular(12),
                            boxShadow: [
                              BoxShadow(
                                color: (discountPercent >= 20
                                        ? Colors.red
                                        : Colors.orange)
                                    .withValues(alpha: 0.3),
                                blurRadius: 8,
                                offset: Offset(0, 2),
                              ),
                            ],
                          ),
                          child: Text(
                            '-${discountPercent}%',
                            style: TextStyle(
                              color: Colors.white,
                              fontSize: 10,
                              fontWeight: FontWeight.w700,
                              letterSpacing: 0.2,
                            ),
                          ),
                        ),
                      ),
                    // Modern Add Button
                    Positioned(
                      bottom: 8,
                      right: 8,
                      // child: Obx(() {
                      //   final cartItem = cartViewModel
                      //           .productCartMap[product.id.toString()] ??
                      //       null;
                      //   return cartItem != null && cartItem.id == product.id
                      //       ? _buildModernCartActions(cartItem)
                      //       : _buildModernAddButton();
                      // }),
                      child: Obx(() {
                        final key = cartViewModel.buildKeyForProduct(product);
                        final cartItem = cartViewModel.productCartMap[key];

                        return cartItem != null
                            ? _buildModernCartActions(cartItem)
                            : _buildModernAddButton();
                      }),
                    ),
                  ],
                ),
              ),

              // Modern Product Info
              Expanded(
                flex: 2,
                child: Container(
                  padding: EdgeInsets.all(10), // mido
                  decoration: BoxDecoration(
                    color: Colors.white,
                    borderRadius:
                        BorderRadius.vertical(bottom: Radius.circular(16)),
                    border: Border(
                      top: BorderSide(
                        color: Colors.grey.withValues(alpha: 0.1),
                        width: 1,
                      ),
                    ),
                  ),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      // Modern Product Name with adaptive sizing
                      Expanded(
                        flex: 2,
                        child: Container(
                          width: double.infinity,
                          child: LayoutBuilder(
                            builder: (context, constraints) {
                              String name =
                                  product.productname ?? 'Unknown Product';
                              double fontSize;
                              if (name.length > 30) {
                                fontSize = 11;
                              } else if (name.length > 20) {
                                fontSize = 13;
                              } else {
                                fontSize = 14;
                              }
                              return Text(
                                name,
                                style: TextStyle(
                                  fontSize: fontSize,
                                  fontWeight: FontWeight.w600,
                                  color: Colors.black87,
                                  height: 1.3,
                                  letterSpacing: 0.1,
                                ),
                                maxLines: 2,
                                overflow: TextOverflow.ellipsis,
                              );
                            },
                          ),
                        ),
                      ),

                      // Modern Price Section with enhanced styling
                      Column(
                        crossAxisAlignment:
                            CrossAxisAlignment.start, // مهم جداً
                        children: [
                          if (discountPercent != null &&
                              discountPercent != 0) ...[
                            // السعر القديم بخط مائل
                            Transform.translate(
                              offset: Offset(0, 0),
                              child: Stack(
                                alignment:
                                    AlignmentDirectional.centerStart, // مهم
                                children: [
                                  Text(
                                    cleanPrice(
                                            product.regularPrice?.toString()) +
                                        " " +
                                        "currency".tr,
                                    style: TextStyle(
                                      fontSize: 12,
                                      color: Colors.grey.withOpacity(0.6),
                                    ),
                                  ),

                                  // الخط المائل فوق السعر
                                  Transform.rotate(
                                    angle: 0,
                                    child: Container(
                                      width: 40,
                                      height: 1.2,
                                      color: Colors.grey.withOpacity(0.3),
                                    ),
                                  ),
                                ],
                              ),
                            ),
                          ],

                          SizedBox(height: 2),

                          // السعر الحالي
                          Transform.translate(
                            offset: Offset(0, -4),
                            child: Text(
                              cleanPrice(product.price?.toString()) +
                                  " " +
                                  "currency".tr,
                              style: TextStyle(
                                fontSize: 18,
                                fontWeight: FontWeight.bold,
                                color: Colors.black,
                              ),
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
        ),
      ),
    );
  }

  Widget _buildModernCartActions(CartItem cartItem) {
    return Container(
      padding: EdgeInsets.symmetric(horizontal: 8, vertical: 4),
      decoration: BoxDecoration(
        gradient: LinearGradient(
          // colors: [Colors.green[400]!, Colors.green[600]!],
          colors: [Get.theme.primaryColor, Get.theme.primaryColor],
        ),
        borderRadius: BorderRadius.circular(20),
        boxShadow: [
          BoxShadow(
            // color: Colors.green.withValues(alpha: 0.3),
            color: Get.theme.primaryColor.withValues(alpha: 0.3),
            blurRadius: 8,
            offset: Offset(0, 2),
          ),
        ],
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Material(
            color: Colors.transparent,
            child: InkWell(
              onTap: () {
                cartViewModel.removeFromCart(cartItem);
              },
              borderRadius: BorderRadius.circular(12),
              child: Container(
                width: 24,
                height: 24,
                decoration: BoxDecoration(
                  color: Colors.white.withValues(alpha: 0.9),
                  borderRadius: BorderRadius.circular(12),
                ),
                child: Icon(
                  Icons.remove,
                  // color: Colors.green[700],
                  color: Get.theme.primaryColor,
                  size: 16,
                ),
              ),
            ),
          ),
          Padding(
            padding: EdgeInsets.symmetric(horizontal: 10),
            child: Text(
              (cartItem.itemQuantity).toString(),
              style: TextStyle(
                fontSize: 12,
                fontWeight: FontWeight.w700,
                color: Colors.white,
              ),
            ),
          ),
          Material(
            color: Colors.transparent,
            child: InkWell(
              onTap: () {
                cartViewModel.addToCart(cartItem);
              },
              borderRadius: BorderRadius.circular(12),
              child: Container(
                width: 24,
                height: 24,
                decoration: BoxDecoration(
                  color: Colors.white.withValues(alpha: 0.9),
                  borderRadius: BorderRadius.circular(12),
                ),
                child: Icon(
                  Icons.add,
                  // color: Colors.green[700],
                  color: Get.theme.primaryColor,
                  size: 16,
                ),
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildModernAddButton() {
    return Material(
      color: Colors.transparent,
      child: InkWell(
        onTap: () {
          if (product.attributes != null && product.attributes!.isNotEmpty) {
            Get.toNamed('/details', arguments: product);
            return;
          }
          cartViewModel.addToCart(CartItem(
            id: product.id,
            productname: product.productname,
            price: product.price,
            quantity: product.quantity,
            itemQuantity: 1,
            imagefrontsmallurl: product.imagefrontsmallurl,
            imagefronturl: product.imagefronturl,
            categories: product.categories,
            brand: product.brand,
            description: product.description,
            discount: product.discount,
            images: product.images,
            storehouse: product.storehouse,
            shopName: product.shopName,
            offerLimit: product.offerLimit,
            offerName: product.offerName,
            attributes: product.attributes,
            regularPrice: product.regularPrice,
            selectedAttributes: {},
          ));
        },
        borderRadius: BorderRadius.circular(16),
        splashColor: Colors.green[200],
        child: Container(
          width: 32,
          height: 32,
          decoration: BoxDecoration(
            gradient: LinearGradient(
              colors: [Get.theme.primaryColor, Get.theme.primaryColor],
            ),
            borderRadius: BorderRadius.circular(16),
            boxShadow: [
              BoxShadow(
                color: Get.theme.primaryColor.withValues(alpha: 0.3),
                blurRadius: 8,
                offset: Offset(0, 2),
              ),
            ],
          ),
          child: Icon(
            Icons.add,
            color: Colors.white,
            size: 18,
          ),
        ),
      ),
    );
  }
}
