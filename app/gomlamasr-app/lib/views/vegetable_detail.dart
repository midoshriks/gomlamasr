import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:get/get.dart';
import 'package:gomlamasr/constants/assets.dart';
import 'package:gomlamasr/domain/cartViewModel.dart';
import 'package:gomlamasr/models/dto/cart.dart';
import 'package:gomlamasr/models/dto/product.dart';
import 'package:gomlamasr/models/source/local/customer_local_storage.dart';
import 'package:gomlamasr/utils/helper.dart';
import 'package:gomlamasr/views/common_widgets/product_info/ProductDescriptionCard.dart';
import 'package:gomlamasr/views/common_widgets/product_info/info_row.dart';
import 'package:gomlamasr/views/common_widgets/product_info/product_attributes_selector.dart';
import 'package:gomlamasr/views/common_widgets/custom_appbar.dart';
import 'package:gomlamasr/views/common_widgets/product_info/ProductImageCarousel.dart';
import 'package:gomlamasr/views/common_widgets/product_info/product_details_widget.dart';
import 'package:gomlamasr/views/common_widgets/product_info/product_overview_widget.dart';
import 'package:gomlamasr/views/merchant_products_screen.dart';
import 'package:intl/intl.dart';
import 'package:shared_preferences/shared_preferences.dart';

class VegetableDetailScreen extends StatefulWidget {
  const VegetableDetailScreen({Key? key}) : super(key: key);

  @override
  State<VegetableDetailScreen> createState() => _VegetableDetailScreenState();
}

class _VegetableDetailScreenState extends State<VegetableDetailScreen> {
  int itemCount = 0;
  final ShoppingCartViewModel cartViewModel = Get.find<ShoppingCartViewModel>();
  final Product product = Get.arguments;
  late List<String> imageUrls;
  Map<int?, int?> selectedAttributes = {};

  /// المفتاح الثابت للمنتج في السلة
  final RxnString cartKey = RxnString();

  String? storeLogo;
  String? storeName;

  Future<void> loadStoreInfo() async {
    final prefs = await SharedPreferences.getInstance();
    final local = CustomerLocalStorage(sharedPreferences: prefs);

    setState(() {
      storeLogo = local.storeLogo;
      storeName = local.storeName;
    });
  }

  String formatPrice(num value) {
    final formatter = NumberFormat("#,##0.##", "en_US"); // ar_EG
    return formatter.format(value);
  }

  @override
  void initState() {
    super.initState();

    loadStoreInfo();

    // تحضير الصور
    if (product.images != null && product.images!.isNotEmpty) {
      imageUrls = product.images!;
    } else {
      final fallbackImage = product.imagefronturl ??
          'https://gomlamasr.com/uploads/users/banners/1762375460mXKq.jpg';
      imageUrls = [fallbackImage];
    }

    // إذا المنتج موجود بالسلة، نستخدم الاختيارات الحالية
    final existingKey = cartViewModel.buildKeyForProduct(product);
    if (cartViewModel.productCartMap.containsKey(existingKey)) {
      final existingItem = cartViewModel.productCartMap[existingKey]!;
      selectedAttributes =
          Map<int?, int?>.from(existingItem.selectedAttributes ?? {});
      cartKey.value = existingKey;
    }
  }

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
            title: product.productname ?? "????",
            backgroundColor: Get.theme.colorScheme.background,
            textColor: Colors.black87,
            centerTitle: true,
            bottomHeight: 0,
            borderRadius: 0,
            showBackButton: false,
            elevation: 4.0,
            shadowColor: const Color(0xFFDBDBDB),
          ),
          body: Column(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            crossAxisAlignment: CrossAxisAlignment.center,
            children: [
              Expanded(
                flex: 2,
                child: SingleChildScrollView(
                  child: Column(
                    children: [
                      ProductImageCarousel(imageUrls: imageUrls),
                      const SizedBox(height: 10),

                      SingleChildScrollView(
                        child: Padding(
                          padding: const EdgeInsets.all(10),
                          child: Column(
                            children: [
                              ProductDetailsWidget(
                                offerName: product.offerName ?? 'عروض الصيف',
                                price: cleanPrice(product.price?.toString()),
                                regularPrice: cleanPrice(
                                    product.regularPrice?.toString()),
                                discount: product.discount ?? '20',
                                productName: product.productname ?? 'برغر مشوي',
                                offerLimit: product.offerLimit ?? 0,
                                quantity: product.quantity ?? '50',
                                categories: product.brand ?? 'مشويات, سندوتشات',
                                storehouse: product.storehouse ?? 'الرئسية',
                                shopName: product.shopName ?? 'جملة ',
                              ),
                            ],
                          ),
                        ),
                      ),

                      const SizedBox(height: 2),

                      // Attributes Selector
                      if (product.attributes != null &&
                          product.attributes!.isNotEmpty)
                        Padding(
                          padding: const EdgeInsets.all(6),
                          child: Container(
                            padding: const EdgeInsets.all(16),
                            decoration: BoxDecoration(
                              color: Get.theme.colorScheme.background,
                              borderRadius: BorderRadius.circular(12),
                              boxShadow: [
                                BoxShadow(
                                  color: Colors.grey.withOpacity(0.2),
                                  blurRadius: 8,
                                  offset: const Offset(0, 4),
                                ),
                              ],
                            ),
                            child: ProductAttributesSelector(
                              attributes: product.attributes,
                              // selectedAttributes: selectedAttributes,
                              initialSelection: selectedAttributes,
                              onSelectionChanged: (attrs) {
                                setState(() {
                                  selectedAttributes =
                                      Map<int?, int?>.from(attrs);

                                  // إذا المنتج موجود بالسلة، حدثه
                                  if (cartKey.value != null) {
                                    final updatedItem = CartItem(
                                      id: product.id,
                                      productname: product.productname,
                                      price: product.price,
                                      quantity: product.quantity,
                                      itemQuantity: cartViewModel
                                              .productCartMap[cartKey.value]
                                              ?.itemQuantity ??
                                          1,
                                      imagefrontsmallurl:
                                          product.imagefrontsmallurl,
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
                                      selectedAttributes:
                                          Map<int?, int?>.from(attrs),
                                    );
                                    cartKey.value =
                                        cartViewModel.buildKey(updatedItem);
                                    cartViewModel.addToCart(updatedItem);
                                  }
                                });
                              },
                            ),
                          ),
                        ),

                      const SizedBox(height: 2),

                      SingleChildScrollView(
                        child: Padding(
                          padding: const EdgeInsets.all(10),
                          child: InfoRow(
                            text: "14 يوم استرجاع مجاني",
                            icon: Icons.inventory,
                            onArrowPressed: () {
                              print("تم الضغط على أيقونة السهم");
                            },
                          ),
                        ),
                      ),

                      const SizedBox(height: 2),

                      ProductOverviewWidget(
                        sellerImage: (product.storehouse == "main" &&
                                storeLogo != null &&
                                storeLogo!.isNotEmpty)
                            ? "https://gomlamasr.com/uploads/users/store_logo/$storeLogo"
                            : 'assets/images/app_icon2.png',
                        sellerName: product.storehouse == "main"
                            ? 'يباع من ${'app_name'.tr} (${product.shopName ?? ''})'
                            : 'يباع من تاجر ${product.shopName ?? ''}',
                        productDescription: 'وصف المنتج هنا',
                        productRating: 3.6,
                        reviewsCount: 66,
                        partnerSince:
                            product.storehouse == "main" ? '' : '2 سنوات',
                        positiveReviews: '40',
                        lowReturnRate: '12%',
                        linearprogress:
                            product.storehouse == "main" ? '0.9' : '0.6',
                        numberprogress:
                            product.storehouse == "main" ? '90%' : '60%',
                        onSellerTap: product.merchantId != null
                            ? () => Get.to(
                                  () => const MerchantProductsScreen(),
                                  arguments: {
                                    'merchant_id': product.merchantId!,
                                    'merchant_name':
                                        product.shopName ?? 'التاجر',
                                  },
                                )
                            : null,
                      ),

                      const SizedBox(height: 5),

                      SingleChildScrollView(
                        child: Padding(
                          padding: const EdgeInsets.all(10),
                          child: ProductDescriptionCard(
                            title: 'وصف المنتج',
                            description: product.description ?? '',
                          ),
                        ),
                      ),
                    ],
                  ),
                ),
              ),
              Container(
                padding: const EdgeInsets.all(16.0),
                color: Get.theme.colorScheme.background,
                child: Row(
                  children: [
                    Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        const Text(
                          "إجمالي السعر",
                          style: TextStyle(
                              fontSize: 12, fontWeight: FontWeight.bold),
                        ),
                        const SizedBox(height: 4),
                        Obx(() {
                          final map = cartViewModel.productCartMap;
                          final key = cartKey.value;

                          final cartItem = key == null ? null : map[key];

                          final cleanPrice =
                              (cartItem?.price ?? product.price ?? '0')
                                  .toString()
                                  .replaceAll(RegExp(r'[^\d.]'), '');

                          final price = num.tryParse(cleanPrice) ?? 0;

                          return Text(
                            "${formatPrice(price * (cartItem?.itemQuantity ?? 1))} ${'currency'.tr}",
                            style: const TextStyle(
                              fontSize: 16,
                              color: Colors.red,
                              fontWeight: FontWeight.bold,
                            ),
                          );
                        }),
                      ],
                    ),
                    const SizedBox(width: 8),
                    Expanded(
                      child: Obx(() {
                        final map = cartViewModel.productCartMap;
                        final key = cartKey.value;

                        final cartItem = key == null ? null : map[key];

                        return cartItem != null
                            ? _buildCartActions(cartItem)
                            : _buildCartNoActions();
                      }),
                    ),
                  ],
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildCartNoActions() {
    return SizedBox(
      width: double.infinity,
      child: ElevatedButton.icon(
        onPressed: () {
          final item = CartItem(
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
            selectedAttributes: Map<int?, int?>.from(selectedAttributes),
          );

          cartKey.value = cartViewModel.buildKey(item);
          cartViewModel.addToCart(item);
        },
        style: ElevatedButton.styleFrom(
          padding: const EdgeInsets.symmetric(vertical: 14),
          textStyle: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
          shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(48),
          ),
          backgroundColor: Get.theme.primaryColor,
          elevation: 6,
        ),
        icon: const Icon(Icons.add_shopping_cart, color: Colors.white),
        label: const Text(
          "أضف إلى السلة",
          style: TextStyle(color: Colors.white),
        ),
      ),
    );
  }

  Widget _buildCartActions(CartItem cartItem) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.center,
      children: [
        InkResponse(
          onTap: () {
            cartViewModel.removeFromCart(cartItem);
          },
          child: Image.asset(
            Assets.imagesRemoveIcon,
            width: 40,
            height: 40,
          ),
        ),
        const SizedBox(width: 20),
        Text(
          (cartItem.itemQuantity).toString(),
          style: const TextStyle(
            fontSize: 16,
            fontWeight: FontWeight.bold,
          ),
        ),
        const SizedBox(width: 20),
        InkResponse(
          onTap: () {
            cartViewModel.addToCart(cartItem);
          },
          child: Image.asset(
            Assets.imagesAddIcon,
            width: 40,
            height: 40,
          ),
        ),
      ],
    );
  }
}

// ================================= Assets File ==============================

// import 'package:flutter/material.dart';
// import 'package:flutter/services.dart';
// import 'package:get/get.dart';
// import 'package:gomlamasr/constants/assets.dart';
// import 'package:gomlamasr/domain/cartViewModel.dart';
// import 'package:gomlamasr/models/dto/cart.dart';
// import 'package:gomlamasr/models/dto/product.dart';
// import 'package:gomlamasr/models/source/local/customer_local_storage.dart';
// import 'package:gomlamasr/utils/helper.dart';
// import 'package:gomlamasr/views/common_widgets/product_info/ProductDescriptionCard.dart';
// import 'package:gomlamasr/views/common_widgets/product_info/info_row.dart';
// import 'package:gomlamasr/views/common_widgets/product_info/product_attributes_selector.dart';
// import 'package:gomlamasr/views/common_widgets/custom_appbar.dart';
// import 'package:gomlamasr/views/common_widgets/product_info/ProductImageCarousel.dart';
// import 'package:gomlamasr/views/common_widgets/product_info/product_details_widget.dart';
// import 'package:gomlamasr/views/common_widgets/product_info/product_overview_widget.dart';
// import 'package:intl/intl.dart';
// import 'package:shared_preferences/shared_preferences.dart';

// class VegetableDetailScreen extends StatefulWidget {
//   const VegetableDetailScreen({Key? key}) : super(key: key);

//   @override
//   State<VegetableDetailScreen> createState() => _VegetableDetailScreenState();
// }

// class _VegetableDetailScreenState extends State<VegetableDetailScreen> {
//   int itemCount = 0;
//   final ShoppingCartViewModel cartViewModel = Get.find<ShoppingCartViewModel>();
//   final Product product = Get.arguments;
//   late List<String> imageUrls;
//   // List<String> imageUrls = [];
//   Map<int?, int?> selectedAttributes = {};

//   /// ✅ المفتاح الثابت للمنتج في السلة
//   final RxnString cartKey = RxnString();

//   String? storeLogo;
//   String? storeName;

//   Future<void> loadStoreInfo() async {
//     final prefs = await SharedPreferences.getInstance();
//     final local = CustomerLocalStorage(sharedPreferences: prefs);

//     setState(() {
//       storeLogo = local.storeLogo;
//       storeName = local.storeName;
//     });
//   }

//   String formatPrice(num value) {
//     final formatter = NumberFormat("#,##0.##", "en_US"); // ar_EG
//     return formatter.format(value);
//   }

//   @override
//   void initState() {
//     super.initState();

//     loadStoreInfo(); // 👈 تحميل لوجو واسم المتجر

//     if (product.images != null && product.images!.isNotEmpty) {
//       imageUrls = product.images!;
//     } else {
//       final fallbackImage = product.imagefronturl ??
//           'https://gomlamasr.com/uploads/users/banners/1762375460mXKq.jpg';

//       imageUrls = [fallbackImage];
//     }
//   }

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
//             title: product.productname ?? "????",
//             backgroundColor: Get.theme.colorScheme.background,
//             textColor: Colors.black87,
//             centerTitle: true,
//             bottomHeight: 0,
//             borderRadius: 0,
//             showBackButton: false,
//             elevation: 4.0,
//             shadowColor: const Color(0xFFDBDBDB),
//           ),
//           body: Column(
//             mainAxisAlignment: MainAxisAlignment.spaceBetween,
//             crossAxisAlignment: CrossAxisAlignment.center,
//             children: [
//               Expanded(
//                 flex: 2,
//                 child: SingleChildScrollView(
//                   child: Column(
//                     children: [
//                       // Carousel for images
//                       ProductImageCarousel(imageUrls: imageUrls),
//                       // Section product.img & slider & dots

//                       SizedBox(height: 10),

//                       // Section Product Details
//                       SingleChildScrollView(
//                         child: Padding(
//                           padding: const EdgeInsets.all(10),
//                           child: Column(
//                             children: [
//                               ProductDetailsWidget(
//                                 offerName: product.offerName ?? 'عروض الصيف',
//                                 price: cleanPrice(product.price?.toString()),
//                                 regularPrice: cleanPrice(
//                                     product.regularPrice?.toString()),
//                                 discount: product.discount ?? '20',
//                                 productName: product.productname ?? 'برغر مشوي',
//                                 offerLimit: product.offerLimit ?? 0,
//                                 quantity: product.quantity ?? '50',
//                                 categories: product.brand ?? 'مشويات, سندوتشات',
//                                 storehouse: product.storehouse ?? 'الرئسية',
//                                 shopName: product.shopName ?? 'جملة ',
//                               ),
//                               // يمكن إضافة المزيد من الكومبوننتات هنا
//                             ],
//                           ),
//                         ),
//                       ),
//                       // Section Product Details

//                       const SizedBox(height: 2),

//                       // Section AttributesSelector
//                       if (product.attributes != null &&
//                           product.attributes!.isNotEmpty) ...[
//                         SingleChildScrollView(
//                           child: Padding(
//                             padding: const EdgeInsets.all(6),
//                             child: Column(
//                               children: [
//                                 Container(
//                                   padding:
//                                       const EdgeInsets.all(16), // حواف داخلية
//                                   decoration: BoxDecoration(
//                                     color: Get.theme.colorScheme
//                                         .background, // اللون الخلفي
//                                     borderRadius: BorderRadius.circular(
//                                         12), // حواف مستديرة
//                                     boxShadow: [
//                                       BoxShadow(
//                                         color: Colors.grey
//                                             .withOpacity(0.2), // ظل خفيف
//                                         blurRadius: 8,
//                                         offset: const Offset(0, 4),
//                                       ),
//                                     ],
//                                   ),
//                                   child: Column(
//                                     crossAxisAlignment:
//                                         CrossAxisAlignment.start,
//                                     children: [
//                                       // const SizedBox(height: 20),

//                                       // ProductAttributesSelector(
//                                       //   attributes: product.attributes,
//                                       //   onSelectionChanged: (selectedOptions) {
//                                       //     // متابعة التغييرات هنا
//                                       //   },
//                                       // ),
//                                       // ProductAttributesSelector(
//                                       //   attributes: product.attributes,
//                                       //   onSelectionChanged: (selectedOptions) {
//                                       //     setState(() {
//                                       //       selectedAttributes =
//                                       //           selectedOptions;
//                                       //     });
//                                       //   },
//                                       // ),
//                                       // =========
//                                       ProductAttributesSelector(
//                                         attributes: product.attributes,
//                                         onSelectionChanged: (attrs) {
//                                           setState(() {
//                                             /// 🔥 هنا كمان بننسخ للاحتياط
//                                             selectedAttributes =
//                                                 Map<int?, int?>.from(attrs);
//                                           });
//                                         },
//                                       ),
//                                       // =========

//                                       // const SizedBox(height: 20),
//                                     ],
//                                   ),
//                                 ),
//                               ],
//                             ),
//                           ),
//                         ),
//                       ],
//                       // Section AttributesSelector

//                       const SizedBox(height: 2),

//                       // Section Info rolback inventory

//                       SingleChildScrollView(
//                         child: Padding(
//                           padding: const EdgeInsets.all(10),
//                           child: Column(
//                             children: [
//                               InfoRow(
//                                 text: "14 يوم استرجاع مجاني", // النص
//                                 icon: Icons.inventory, // الأيقونة
//                                 onArrowPressed: () {
//                                   // الوظيفة التي ترغب في تنفيذها عند الضغط على الأيقونة
//                                   print("تم الضغط على أيقونة السهم");
//                                 },
//                               ),
//                             ],
//                           ),
//                         ),
//                       ),
//                       // Section Info rolback inventory

//                       const SizedBox(height: 2),

//                       // Section Product Overview Widget

//                       if (product.storehouse == "main" &&
//                           product.storehouse!.isNotEmpty) ...[
//                         ProductOverviewWidget(
//                           sellerImage: 'assets/images/app_icon.png',
//                           sellerName: 'app_name'.tr,
//                           productDescription: 'وصف المنتج هنا',
//                           productRating: 4.6,
//                           reviewsCount: 86,
//                           partnerSince: '',
//                           positiveReviews: '40',
//                           lowReturnRate: '2%',
//                           linearprogress: '0.9',
//                           numberprogress: '90%',
//                         ),
//                       ] else
//                         ProductOverviewWidget(
//                           // sellerImage: 'assets/images/app_icon2.png',
//                           // sellerName: 'اسم المتجر',
//                           sellerImage: storeLogo != null &&
//                                   storeLogo!.isNotEmpty
//                               // pro
//                               ? "https://gomlamasr.com/uploads/users/store_logo/$storeLogo"
//                               // uat
//                               // ? "https://staging.gomlamasr.com/uploads/users/store_logo/$storeLogo"
//                               : 'assets/images/app_icon2.png',
//                           sellerName: storeName ?? 'اسم المتجر',
//                           productDescription: 'وصف المنتج هنا',
//                           productRating: 3.6,
//                           reviewsCount: 66,
//                           partnerSince: '2 سنوات',
//                           positiveReviews: '40',
//                           lowReturnRate: '12%',
//                           linearprogress: '0.6',
//                           numberprogress: '60%',
//                         ),

//                       // Section Product Overview Widget

//                       const SizedBox(height: 5),

//                       // Section ProductDescriptionCard
//                       SingleChildScrollView(
//                         child: Padding(
//                           padding: const EdgeInsets.all(10),
//                           child: Column(
//                             children: [
//                               ProductDescriptionCard(
//                                 title: 'وصف المنتج',
//                                 description: product.description ?? '',
//                               ),
//                               // يمكن إضافة المزيد من الويدجتس هنا
//                             ],
//                           ),
//                         ),
//                       ),
//                       // Section ProductDescriptionCard
//                     ],
//                   ),
//                 ),
//               ),
//               Container(
//                 padding: const EdgeInsets.all(16.0),
//                 color: Get.theme.colorScheme.background,
//                 child: Row(
//                   children: [
//                     Column(
//                       crossAxisAlignment: CrossAxisAlignment.start,
//                       children: [
//                         const Text(
//                           "إجمالي السعر",
//                           style: TextStyle(
//                               fontSize: 12, fontWeight: FontWeight.bold),
//                         ),
//                         const SizedBox(height: 4),
//                         // Obx(() {
//                         //   final key = cartViewModel.buildKey(
//                         //     CartItem(
//                         //       id: product.id,
//                         //       selectedAttributes:
//                         //           selectedAttributes, // اختيارات المستخدم
//                         //       itemQuantity: 1,
//                         //     ),
//                         //   );
//                         //   final cartItem = cartViewModel.productCartMap[key];

//                         //   final cleanPrice =
//                         //       (cartItem?.price ?? product.price ?? '0')
//                         //           .toString()
//                         //           .replaceAll(RegExp(r'[^\d.]'), '');
//                         //   final price = num.tryParse(cleanPrice) ?? 0;
//                         //   // final total = price * (cartItem?.itemQuantity ?? 1);

//                         //   final totalFormatted = formatPrice(
//                         //       price * (cartItem?.itemQuantity ?? 1));

//                         //   return Text(
//                         //     "$totalFormatted " + "currency".tr,
//                         //     style: const TextStyle(
//                         //       fontSize: 16,
//                         //       color: Colors.red,
//                         //       fontWeight: FontWeight.bold,
//                         //     ),
//                         //   );
//                         // }),
//                         /// السعر
//                         Obx(() {
//                           final map = cartViewModel.productCartMap;
//                           final key = cartKey.value;

//                           final cartItem = key == null ? null : map[key];

//                           final cleanPrice =
//                               (cartItem?.price ?? product.price ?? '0')
//                                   .toString()
//                                   .replaceAll(RegExp(r'[^\d.]'), '');

//                           final price = num.tryParse(cleanPrice) ?? 0;

//                           return Text(
//                             "${formatPrice(price * (cartItem?.itemQuantity ?? 1))} ${'currency'.tr}",
//                             style: const TextStyle(
//                               fontSize: 16,
//                               color: Colors.red,
//                               fontWeight: FontWeight.bold,
//                             ),
//                           );
//                         }),
//                       ],
//                     ),
//                     const SizedBox(width: 8),
//                     Expanded(
//                       // child: Obx(() {
//                       //   final key = cartViewModel.buildKey(
//                       //     CartItem(
//                       //       id: product.id,
//                       //       selectedAttributes: selectedAttributes,
//                       //       itemQuantity: 1,
//                       //     ),
//                       //   );
//                       //   final cartItem = cartViewModel.productCartMap[key];
//                       //   return cartItem != null
//                       //       ? _buildCartActions(cartItem)
//                       //       : _buildCartNoActions();
//                       // }),
//                       child: Obx(() {
//                         final map = cartViewModel.productCartMap;
//                         final key = cartKey.value;

//                         final cartItem = key == null ? null : map[key];

//                         return cartItem != null
//                             ? _buildCartActions(cartItem)
//                             : _buildCartNoActions();
//                       }),
//                     ),
//                   ],
//                 ),
//               ),
//             ],
//           ),
//         ),
//       ),
//     );
//   }

//   Widget _buildCartNoActions() {
//     return SizedBox(
//       width: double.infinity, // يمتد بعرض الشاشة
//       child: ElevatedButton.icon(
//         // onPressed: () {
//         //   cartViewModel.addToCart(
//         //     CartItem(
//         //       id: product.id,
//         //       productname: product.productname,
//         //       price: product.price,
//         //       quantity: product.quantity,
//         //       itemQuantity: 1,
//         //       imagefrontsmallurl: product.imagefrontsmallurl,
//         //       imagefronturl: product.imagefronturl,
//         //       categories: product.categories,
//         //       brand: product.brand,
//         //       description: product.description,
//         //       discount: product.discount,
//         //       images: product.images,
//         //       storehouse: product.storehouse,
//         //       offerLimit: product.offerLimit,
//         //       offerName: product.offerName,
//         //       attributes: product.attributes,
//         //       regularPrice: product.regularPrice,
//         //       // selectedAttributes: selectedAttributes,
//         //       selectedAttributes: Map<int?, int?>.from(selectedAttributes),
//         //     ),
//         //   );
//         // },
//         onPressed: () {
//           final item = CartItem(
//             id: product.id,
//             productname: product.productname,
//             price: product.price,
//             quantity: product.quantity,
//             itemQuantity: 1,
//             imagefrontsmallurl: product.imagefrontsmallurl,
//             imagefronturl: product.imagefronturl,
//             categories: product.categories,
//             brand: product.brand,
//             description: product.description,
//             discount: product.discount,
//             images: product.images,
//             storehouse: product.storehouse,
//             offerLimit: product.offerLimit,
//             offerName: product.offerName,
//             attributes: product.attributes,
//             regularPrice: product.regularPrice,
//             selectedAttributes: Map<int?, int?>.from(selectedAttributes),
//           );

//           cartKey.value = cartViewModel.buildKey(item); // 🔥 مهم
//           cartViewModel.addToCart(item);
//         },

//         style: ElevatedButton.styleFrom(
//           padding: const EdgeInsets.symmetric(vertical: 14),
//           textStyle: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
//           shape: RoundedRectangleBorder(
//             borderRadius: BorderRadius.circular(48), // حواف مستديرة
//           ),
//           backgroundColor: Get.theme.primaryColor,
//           elevation: 6, // ظل خفيف
//         ),
//         icon: const Icon(Icons.add_shopping_cart, color: Colors.white),
//         label: const Text(
//           "أضف إلى السلة",
//           style: TextStyle(color: Colors.white),
//         ),
//       ),
//     );
//   }

//   Widget _buildCartActions(CartItem cartItem) {
//     return Row(
//       mainAxisAlignment: MainAxisAlignment.center,
//       children: [
//         InkResponse(
//           onTap: () {
//             cartViewModel.removeFromCart(cartItem);
//           },
//           child: Image.asset(
//             Assets.imagesRemoveIcon,
//             width: 40,
//             height: 40,
//           ),
//         ),
//         const SizedBox(width: 20),
//         Text(
//           (cartItem.itemQuantity).toString(),
//           style: const TextStyle(
//             fontSize: 16,
//             fontWeight: FontWeight.bold,
//           ),
//         ),
//         const SizedBox(width: 20),
//         InkResponse(
//           onTap: () {
//             cartViewModel.addToCart(cartItem);
//           },
//           child: Image.asset(
//             Assets.imagesAddIcon,
//             width: 40,
//             height: 40,
//           ),
//         ),
//       ],
//     );
//   }
// }
