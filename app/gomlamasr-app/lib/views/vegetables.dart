import 'package:flutter/cupertino.dart';
import 'package:flutter/services.dart';
import 'package:gomlamasr/constants/assets.dart';
import 'package:gomlamasr/views/common_widgets/custom_appbar.dart';
import 'package:gomlamasr/views/common_widgets/loading_indicator.dart';
import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:gomlamasr/domain/productViewModel.dart';
import 'package:gomlamasr/models/dto/product.dart';
import 'package:gomlamasr/utils/myStates.dart';
import 'common_widgets/vegetable_card.dart';

class VegetablesScreen extends StatefulWidget {
  VegetablesScreen({Key? key}) : super(key: key);

  @override
  State<VegetablesScreen> createState() => _VegetablesScreenState();
}

class _VegetablesScreenState extends State<VegetablesScreen> {
  final ProductViewModel productViewModel = Get.find<ProductViewModel>();
  final TextEditingController _searchController = TextEditingController();

  bool isLoading = true;

  @override
  void initState() {
    super.initState();

    WidgetsBinding.instance.addPostFrameCallback((_) async {
      await productViewModel.getAllProductList(1);
      productViewModel.filteredProductList.assignAll(
        productViewModel.productList,
      );

      if (mounted) {
        setState(() {
          isLoading = false;
        });
      }
    });
  }

  @override
  void dispose() {
    _searchController.dispose();
    super.dispose();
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
            title: "products".tr,
            backgroundColor: Get.theme.colorScheme.background,
            textColor: Colors.black87,
            centerTitle: true,
            bottomHeight: 0,
            borderRadius: 0,
            showBackButton: false,
            elevation: 4.0,
            shadowColor: const Color(0xFFDBDBDB),
          ),
          body: isLoading
              ? LoadingIndicator(width: 34, height: 34)
              : Padding(
                  padding: const EdgeInsets.all(16.0),
                  child: Column(
                    children: [
                      TextField(
                        controller: _searchController,
                        onChanged: (query) {
                          productViewModel.searchFromApi(term: query);
                        },
                        decoration: const InputDecoration(
                          hintText: "Search Products...",
                          prefixIcon: Icon(Icons.search),
                          border: OutlineInputBorder(),
                        ),
                      ),
                      const SizedBox(height: 16),
                      Expanded(
                        child: Obx(() {
                          final state = productViewModel.currentState;

                          if (state is LoadingState) {
                            return const Center(
                              child: CircularProgressIndicator(),
                            );
                          } else if (state is FailureState) {
                            return Center(
                              child: Column(
                                mainAxisAlignment: MainAxisAlignment.center,
                                children: [
                                  Image.asset(Assets.imagesEmptyList, scale: 4),
                                  const SizedBox(height: 8),
                                  Text(state.errorMessage),
                                  const SizedBox(height: 8),
                                  ElevatedButton(
                                    onPressed: () =>
                                        productViewModel.getAllProductList(1),
                                    child: const Text("Refresh"),
                                  ),
                                ],
                              ),
                            );
                          } else if (state is LoadedState) {
                            final List<Product> displayList =
                                productViewModel.isSearching.value
                                    ? productViewModel.filteredProductList
                                    : productViewModel.productList;

                            if (displayList.isEmpty) {
                              return const Center(
                                child: Text("No products found."),
                              );
                            }

                            return GridView.builder(
                              controller: ProductViewModel.scrollController,
                              gridDelegate:
                                  const SliverGridDelegateWithFixedCrossAxisCount(
                                crossAxisCount: 2,
                                crossAxisSpacing: 8,
                                mainAxisSpacing: 8,
                                mainAxisExtent: 270,
                              ),
                              itemCount: displayList.length,
                              itemBuilder: (context, index) {
                                return VegetableCardWidget(
                                  product: displayList[index],
                                );
                              },
                            );
                          }

                          return const SizedBox.shrink();
                        }),
                      ),
                    ],
                  ),
                ),
        ),
      ),
    );
  }
}

// ============================= ASSETS CODE LOGC =================================

// import 'package:flutter/cupertino.dart';
// import 'package:flutter/services.dart';
// import 'package:gomlamasr/constants/assets.dart';
// import 'package:gomlamasr/views/common_widgets/custom_appbar.dart';
// import 'package:gomlamasr/views/common_widgets/loading_indicator.dart';
// import 'package:flutter/material.dart';
// import 'package:get/get.dart';
// import 'package:gomlamasr/domain/productViewModel.dart';
// import 'package:gomlamasr/models/dto/product.dart';
// import 'package:gomlamasr/utils/myStates.dart';
// import 'common_widgets/vegetable_card.dart';

// class VegetablesScreen extends StatefulWidget {
//   VegetablesScreen({Key? key}) : super(key: key);

//   @override
//   State<VegetablesScreen> createState() => _VegetablesScreenState();
// }

// class _VegetablesScreenState extends State<VegetablesScreen> {
//   final ProductViewModel productViewModel = Get.find<ProductViewModel>();
//   final TextEditingController _searchController = TextEditingController();

//   bool isLoading = true;

//   @override
//   void initState() {
//     super.initState();

//     // تحميل المنتجات عند فتح الشاشة
//     productViewModel.getAllProductList(1).then((_) {
//       // تهيئة قائمة البحث لتكون نفس القائمة الكاملة
//       productViewModel.filteredProductList
//           .assignAll(productViewModel.productList);
//     });

//     // تأخير بسيط لعرض Loading Indicator
//     Future.delayed(Duration(milliseconds: 340), () {
//       setState(() {
//         isLoading = false;
//       });
//     });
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
//             title: "products".tr,
//             backgroundColor: Get.theme.colorScheme.background,
//             textColor: Colors.black87,
//             centerTitle: true,
//             bottomHeight: 0,
//             borderRadius: 0,
//             showBackButton: false,
//             elevation: 4.0,
//             shadowColor: const Color(0xFFDBDBDB),
//           ),
//           body: isLoading
//               ? LoadingIndicator(width: 34, height: 34)
//               : Padding(
//                   padding: const EdgeInsets.all(16.0),
//                   child: Column(
//                     children: [
//                       // 🔍 مربع البحث
//                       TextField(
//                         controller: _searchController,
//                         onChanged: (query) {
//                           // Product Search local
//                           // productViewModel.searchProducts(query);
//                           // Product Search api
//                           productViewModel.searchFromApi(term: query);
//                         },
//                         decoration: InputDecoration(
//                           hintText: "Search Products...",
//                           prefixIcon: Icon(Icons.search),
//                           border: OutlineInputBorder(),
//                         ),
//                       ),
//                       const SizedBox(height: 16),

//                       // 🧱 عرض المنتجات
//                       Expanded(
//                         child: Obx(() {
//                           final state = productViewModel.currentState;

//                           if (state is LoadingState) {
//                             return Center(child: CircularProgressIndicator());
//                           } else if (state is FailureState) {
//                             return Center(
//                               child: Column(
//                                 mainAxisAlignment: MainAxisAlignment.center,
//                                 children: [
//                                   Image.asset(Assets.imagesEmptyList, scale: 4),
//                                   const SizedBox(height: 8),
//                                   Text(state.errorMessage),
//                                   const SizedBox(height: 8),
//                                   ElevatedButton(
//                                     onPressed: () =>
//                                         productViewModel.getAllProductList(1),
//                                     style: TextButton.styleFrom(
//                                       padding: const EdgeInsets.symmetric(
//                                           vertical: 16),
//                                       textStyle: const TextStyle(
//                                           fontSize: 14,
//                                           fontWeight: FontWeight.w500),
//                                       shape: const StadiumBorder(),
//                                       backgroundColor: Get.theme.primaryColor,
//                                     ),
//                                     child: const Text(
//                                       "Refresh",
//                                       style: TextStyle(color: Colors.white),
//                                     ),
//                                   ),
//                                 ],
//                               ),
//                             );
//                           } else if (state is LoadedState) {
//                             // Product Search local
//                             // final List<Product> displayList =
//                             //     _searchController.text.isEmpty
//                             //         ? productViewModel.productList
//                             //         : productViewModel.filteredProductList;
//                             // Product Search api
//                             final List<Product> displayList =
//                                 productViewModel.isSearching.value
//                                     ? productViewModel.filteredProductList
//                                     : productViewModel.productList;

//                             if (displayList.isEmpty) {
//                               return Center(
//                                 child: Text("No products found."),
//                               );
//                             }

//                             return GridView.builder(
//                               controller: ProductViewModel.scrollController,
//                               gridDelegate:
//                                   const SliverGridDelegateWithFixedCrossAxisCount(
//                                 crossAxisCount: 2,
//                                 crossAxisSpacing: 8,
//                                 mainAxisSpacing: 8,
//                                 mainAxisExtent: 270,
//                               ),
//                               itemCount: displayList.length,
//                               itemBuilder: (context, index) {
//                                 return VegetableCardWidget(
//                                   product: displayList[index],
//                                 );
//                               },
//                             );
//                           } else {
//                             return SizedBox.shrink();
//                           }
//                         }),
//                       ),
//                     ],
//                   ),
//                 ),
//         ),
//       ),
//     );
//   }
// }
