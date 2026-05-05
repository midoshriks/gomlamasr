import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:gomlamasr/constants/assets.dart';
import 'package:gomlamasr/domain/productViewModel.dart';
import 'package:gomlamasr/models/dto/product.dart';
import 'package:gomlamasr/utils/myStates.dart';
import 'package:gomlamasr/views/common_widgets/vegetable_card.dart';

class HorizontalProductList extends StatefulWidget {
  final int page;
  final bool isSecondList;

  const HorizontalProductList({
    Key? key,
    required this.page,
    required this.isSecondList,
  }) : super(key: key);

  @override
  State<HorizontalProductList> createState() => _HorizontalProductListState();
}

class _HorizontalProductListState extends State<HorizontalProductList> {
  final ProductViewModel productViewModel = Get.find<ProductViewModel>();

  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      productViewModel.getAllProductList(widget.page);
    });
  }

  @override
  Widget build(BuildContext context) {
    final loadingWidget = SizedBox(
      height: 240,
      child: ListView.builder(
        scrollDirection: Axis.horizontal,
        itemCount: 6,
        itemBuilder: (context, index) {
          return Row(
            children: [
              Container(
                decoration: BoxDecoration(
                  color: Colors.grey[200],
                  borderRadius: BorderRadius.circular(8),
                ),
                width: (MediaQuery.of(context).size.width / 2) - 34,
                height: 240,
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    Container(
                      height: 150,
                      width: double.infinity,
                      decoration: BoxDecoration(
                        color: Colors.grey[300],
                        borderRadius: const BorderRadius.vertical(
                          top: Radius.circular(8),
                        ),
                      ),
                    ),
                    Padding(
                      padding: const EdgeInsets.all(8),
                      child: Column(
                        mainAxisSize: MainAxisSize.min,
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Container(
                            height: 12,
                            width: double.infinity,
                            color: Colors.grey[300],
                          ),
                          const SizedBox(height: 4),
                          Container(
                            height: 10,
                            width: 60,
                            color: Colors.grey[300],
                          ),
                          const SizedBox(height: 4),
                          Container(
                            height: 14,
                            width: 80,
                            color: Colors.grey[300],
                          ),
                        ],
                      ),
                    ),
                  ],
                ),
              ),
              const SizedBox(width: 8),
            ],
          );
        },
      ),
    );

    return RepaintBoundary(
      child: Obx(() {
        final state = productViewModel.currentState;

        if (state is LoadingState) {
          return loadingWidget;
        } else if (state is LoadedState) {
          final loadedData = state.data;

          if (loadedData is! List<Product>) {
            return loadingWidget;
          }

          List<Product> productList = loadedData;

          if (productList.isEmpty) {
            return SizedBox(
              height: 240,
              child: Center(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    Image.asset(
                      Assets.imagesEmptyList,
                      scale: 4,
                    ),
                    const SizedBox(height: 8),
                    const Text("No products found"),
                  ],
                ),
              ),
            );
          }

          if (widget.isSecondList) {
            productList = productList.reversed.toList();
          }

          return SizedBox(
            height: 240,
            child: ListView.builder(
              scrollDirection: Axis.horizontal,
              itemCount: productList.length > 20 ? 20 : productList.length,
              itemBuilder: (context, index) {
                return Row(
                  children: [
                    SizedBox(
                      width: (MediaQuery.of(context).size.width / 2) - 34,
                      height: 240,
                      child: VegetableCardWidget(
                        product: productList[index],
                      ),
                    ),
                    const SizedBox(width: 8),
                  ],
                );
              },
            ),
          );
        } else if (state is FailureState) {
          final errorMessage = state.error;

          return SizedBox(
            height: 240,
            child: Center(
              child: Column(
                mainAxisSize: MainAxisSize.min,
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  Image.asset(
                    Assets.imagesEmptyList,
                    scale: 4,
                  ),
                  const SizedBox(height: 8),
                  Text(errorMessage),
                  const SizedBox(height: 8),
                  ElevatedButton(
                    onPressed: () =>
                        productViewModel.getAllProductList(widget.page),
                    style: ElevatedButton.styleFrom(
                      padding: const EdgeInsets.symmetric(
                        horizontal: 16,
                        vertical: 8,
                      ),
                      textStyle: const TextStyle(
                        fontSize: 12,
                        fontWeight: FontWeight.w500,
                      ),
                      shape: const StadiumBorder(),
                      backgroundColor: Get.theme.primaryColor,
                    ),
                    child: const Text(
                      "Refresh",
                      style: TextStyle(color: Colors.white),
                    ),
                  ),
                ],
              ),
            ),
          );
        } else {
          return loadingWidget;
        }
      }),
    );
  }
}

// ============================= ASSETS CODE LOGC =================================

// import 'package:flutter/material.dart';
// import 'package:get/get.dart';
// import 'package:gomlamasr/constants/assets.dart';
// import 'package:gomlamasr/domain/productViewModel.dart';
// import 'package:gomlamasr/models/dto/product.dart';
// import 'package:gomlamasr/utils/myStates.dart';
// import 'package:gomlamasr/views/common_widgets/vegetable_card.dart';

// class HorizontalProductList extends StatefulWidget {
//   final int page;
//   final bool isSecondList;
//   const HorizontalProductList({
//     Key? key,
//     required this.page,
//     required this.isSecondList,
//   }) : super(key: key);

//   @override
//   State<HorizontalProductList> createState() => _HorizontalProductListState();
// }

// // All products list Wite Mido
// class _HorizontalProductListState extends State<HorizontalProductList> {
//   final ProductViewModel productViewModel = Get.find<ProductViewModel>();

//   @override
//   void initState() {
//     super.initState();
//     productViewModel.getAllProductList(widget.page);
//   }

//   @override
//   Widget build(BuildContext context) {
//     final loadingWidget = SizedBox(
//       height: 240,
//       child: ListView.builder(
//         scrollDirection: Axis.horizontal,
//         itemCount: 6,
//         itemBuilder: (context, index) {
//           return Row(
//             children: [
//               Container(
//                 decoration: BoxDecoration(
//                   color: Colors.grey[200],
//                   borderRadius: BorderRadius.circular(8),
//                 ),
//                 width: (MediaQuery.of(context).size.width / 2) - 34,
//                 height: 240,
//                 child: Column(
//                   mainAxisSize: MainAxisSize.min,
//                   children: [
//                     Container(
//                       height: 150, // mido
//                       width: double.infinity,
//                       decoration: BoxDecoration(
//                         color: Colors.grey[300],
//                         borderRadius: const BorderRadius.vertical(
//                             top: Radius.circular(8)),
//                       ),
//                     ),
//                     Padding(
//                       padding: const EdgeInsets.all(8),
//                       child: Column(
//                         mainAxisSize: MainAxisSize.min,
//                         crossAxisAlignment: CrossAxisAlignment.start,
//                         children: [
//                           Container(
//                             height: 12,
//                             width: double.infinity,
//                             color: Colors.grey[300],
//                           ),
//                           const SizedBox(height: 4),
//                           Container(
//                             height: 10,
//                             width: 60,
//                             color: Colors.grey[300],
//                           ),
//                           const SizedBox(height: 4),
//                           Container(
//                             height: 14,
//                             width: 80,
//                             color: Colors.grey[300],
//                           ),
//                         ],
//                       ),
//                     ),
//                   ],
//                 ),
//               ),
//               const SizedBox(width: 8),
//             ],
//           );
//         },
//       ),
//     );

//     return RepaintBoundary(
//       child: Obx(() {
//         if (productViewModel.currentState is LoadingState) {
//           return loadingWidget;
//         } else if (productViewModel.currentState is LoadedState) {
//           List<Product> productList =
//               (productViewModel.currentState as LoadedState).data;
//           if (widget.isSecondList) {
//             productList = productList.reversed.toList();
//           }
//           return SizedBox(
//             height: 240,
//             child: ListView.builder(
//               scrollDirection: Axis.horizontal,
//               itemCount: productList.length > 20 ? 20 : productList.length,
//               itemBuilder: (context, index) {
//                 return Row(
//                   children: [
//                     SizedBox(
//                       width: (MediaQuery.of(context).size.width / 2) - 34,
//                       height: 240,
//                       child: VegetableCardWidget(
//                         product: productList[index],
//                       ),
//                     ),
//                     const SizedBox(width: 8),
//                   ],
//                 );
//               },
//             ),
//           );
//         } else if (productViewModel.currentState is FailureState) {
//           final errorMessage =
//               (productViewModel.currentState as FailureState).error;
//           return SizedBox(
//             height: 240,
//             child: Center(
//               child: Column(
//                 mainAxisSize: MainAxisSize.min,
//                 mainAxisAlignment: MainAxisAlignment.center,
//                 children: [
//                   Image.asset(
//                     Assets.imagesEmptyList,
//                     scale: 4,
//                   ),
//                   const SizedBox(height: 8),
//                   Text(errorMessage),
//                   const SizedBox(height: 8),
//                   ElevatedButton(
//                     onPressed: () =>
//                         productViewModel.getAllProductList(widget.page),
//                     style: ElevatedButton.styleFrom(
//                       padding: const EdgeInsets.symmetric(
//                           horizontal: 16, vertical: 8),
//                       textStyle: const TextStyle(
//                           fontSize: 12, fontWeight: FontWeight.w500),
//                       shape: const StadiumBorder(),
//                       backgroundColor: Get.theme.primaryColor,
//                     ),
//                     child: const Text(
//                       "Refresh",
//                       style: TextStyle(color: Colors.white),
//                     ),
//                   )
//                 ],
//               ),
//             ),
//           );
//         } else {
//           return loadingWidget;
//         }
//       }),
//     );
//   }
// }
