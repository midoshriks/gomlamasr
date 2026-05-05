import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:get/get.dart';
import 'package:gomlamasr/domain/categorieViewModel.dart';
import 'package:gomlamasr/models/dto/categorie.dart';
import 'package:gomlamasr/utils/myStates.dart';
import 'package:gomlamasr/views/common_widgets/categories_view.dart';
import 'package:gomlamasr/views/common_widgets/custom_appbar.dart';
import 'package:gomlamasr/views/common_widgets/shimmer_widgets.dart';

class Categories extends StatefulWidget {
  @override
  State<Categories> createState() => _CategoriesState();
}

class _CategoriesState extends State<Categories>
    with AutomaticKeepAliveClientMixin {
  final CategorieViewModel _categorieViewModel = Get.find<CategorieViewModel>();

  @override
  Widget build(BuildContext context) {
    super.build(context);
    return AnnotatedRegion<SystemUiOverlayStyle>(
      value: SystemUiOverlayStyle(
        statusBarColor: Get.theme.primaryColor,
        statusBarIconBrightness: Brightness.light,
      ),
      child: Scaffold(
        backgroundColor: Get.theme.colorScheme.onBackground,
        appBar: CustomAppBar(
          title: "categories".tr,
          backgroundColor: Get.theme.colorScheme.background,
          textColor: Colors.black87,
          centerTitle: true,
          bottomHeight: 0,
          borderRadius: 0,
          showBackButton: false,
          elevation: 4.0,
          shadowColor: const Color(0xFFDBDBDB),
        ),
        body: _buildBody(),
      ),
    );
  }

  Widget _buildBody() {
    return Obx(() {
      final state = _categorieViewModel.currentState;

      if (state is LoadingState) {
        return ShimmerWidgets.categoriesGridShimmer();
      } else if (state is LoadedState) {
        final List<Categorie> categories = state.data as List<Categorie>;
        return _buildLoadedState(categories);
      } else if (state is FailureState) {
        return _buildErrorState(state.error);
      } else {
        return ShimmerWidgets.categoriesGridShimmer();
      }
    });
  }

  Widget _buildLoadedState(List<Categorie> categories) {
    return RefreshIndicator(
      onRefresh: () async {
        HapticFeedback.lightImpact();
        await _categorieViewModel.getAllCategories();
      },
      color: Get.theme.primaryColor,
      backgroundColor: Get.theme.cardColor,
      child: CustomScrollView(
        controller: CategorieViewModel.scrollController,
        physics: const BouncingScrollPhysics(
          parent: AlwaysScrollableScrollPhysics(),
        ),
        slivers: [
          SliverPadding(
            padding: const EdgeInsets.all(16.0),
            sliver: SliverGrid(
              gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
                crossAxisCount: 3,
                childAspectRatio: 0.65, // مناسب للصورة + النص
                crossAxisSpacing: 5,
                mainAxisSpacing: 5,
              ),
              delegate: SliverChildBuilderDelegate(
                (context, index) {
                  final category = categories[index];
                  return Hero(
                    // tag: 'category_${category.id}_$index',
                    tag: 'category_${category.id}',
                    child: CategoriesView(
                      imagePath: category.imagefrontsmallurl ??
                          'assets/images/organic.png',
                      catName: category.name,
                      isSelected: false,
                      onTap: () => _handleCategoryTap(category, index),
                    ),
                  );
                },
                childCount: categories.length,
              ),
            ),
          ),
          const SliverPadding(padding: EdgeInsets.only(bottom: 20)),
        ],
      ),
    );
  }

  Widget _buildErrorState(String message) {
    return Center(
      child: Column(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          const Icon(Icons.error_outline, size: 48, color: Colors.red),
          const SizedBox(height: 12),
          Text('Error loading categories: $message'),
          const SizedBox(height: 12),
          ElevatedButton(
            onPressed: () => _categorieViewModel.getAllCategories(),
            child: const Text('Try Again'),
          ),
        ],
      ),
    );
  }

  void _handleCategoryTap(Categorie category, int index) {
    HapticFeedback.selectionClick();
    Get.toNamed(
      "/category",
      arguments: {'category': category, 'categoryIndex': index},
    );
  }

  @override
  bool get wantKeepAlive => true;
}



// import 'package:flutter/material.dart';
// import 'package:flutter/services.dart';
// import 'package:get/get.dart';
// import 'package:gomlamasr/domain/categorieViewModel.dart';
// import 'package:gomlamasr/models/dto/categorie.dart';
// import 'package:gomlamasr/utils/myStates.dart';
// import 'package:gomlamasr/views/common_widgets/categories_view.dart';
// import 'package:gomlamasr/views/common_widgets/custom_appbar.dart';
// import 'package:gomlamasr/views/common_widgets/shimmer_widgets.dart';

// class Categories extends StatefulWidget {
//   @override
//   State<Categories> createState() => _CategoriesState();
// }

// class _CategoriesState extends State<Categories>
//     with AutomaticKeepAliveClientMixin {
//   final CategorieViewModel _categorieViewModel = Get.find<CategorieViewModel>();

//   @override
//   void initState() {
//     super.initState();
//   }

//   @override
//   Widget build(BuildContext context) {
//     super.build(context);
//     return AnnotatedRegion<SystemUiOverlayStyle>(
//       value: SystemUiOverlayStyle(
//         statusBarColor: Get.theme.primaryColor, // لون الـ StatusBar
//         statusBarIconBrightness: Brightness.light, // أيقونات بيضاء
//       ),
//       child: Scaffold(
//         backgroundColor: Get.theme.colorScheme.onBackground,
//         appBar: CustomAppBar(
//           title: "categories".tr,
//           backgroundColor: Get.theme.colorScheme.background,
//           textColor: Colors.black87,
//           centerTitle: true,
//           bottomHeight: 0,
//           borderRadius: 0,
//           showBackButton: false,
//           elevation: 4.0,
//           shadowColor: const Color(0xFFDBDBDB),
//         ),
//         body: _buildBody(),
//       ),
//     );
//   }

//   Widget _buildBody() {
//     // Using the reactive state directly in Obx
//     return Obx(() {
//       final state = _categorieViewModel.currentState;

//       if (state is LoadingState) {
//         return ShimmerWidgets.categoriesGridShimmer();
//       } else if (state is LoadedState) {
//         // استلمنا List<Categorie> من الـViewModel
//         final List<Categorie> categories = state.data as List<Categorie>;
//         return _buildLoadedState(categories);
//       } else if (state is FailureState) {
//         return _buildErrorState(state.error);
//       } else {
//         return ShimmerWidgets.categoriesGridShimmer();
//       }
//     });
//   }

//   Widget _buildLoadedState(List<Categorie> categories) {
//     return RefreshIndicator(
//       onRefresh: () async {
//         HapticFeedback.lightImpact();
//         await _categorieViewModel.getAllCategories();
//       },
//       color: Get.theme.primaryColor,
//       backgroundColor: Get.theme.cardColor,
//       child: CustomScrollView(
//         controller: CategorieViewModel.scrollController,
//         physics: const BouncingScrollPhysics(
//           parent: AlwaysScrollableScrollPhysics(),
//         ),
//         slivers: [
//           SliverPadding(
//             padding: const EdgeInsets.all(16.0),
//             sliver: SliverGrid(
//               gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
//                 // crossAxisCount: 3,
//                 // childAspectRatio: 1,
//                 // crossAxisSpacing: 5,
//                 // mainAxisSpacing: 5,
//                 crossAxisCount: 3, // عنصرين في الصف
//                 childAspectRatio: 0.9, // حجم مريح بصريًا
//                 crossAxisSpacing: 10,
//                 mainAxisSpacing: 10,
//               ),
//               delegate: SliverChildBuilderDelegate(
//                 (context, index) {
//                   final category = categories[index];
//                   return Hero(
//                     tag: 'category_${category.id}_$index',
//                     child: Container(
//                       margin: const EdgeInsets.all(4), // مسافة بين العناصر
//                       decoration: BoxDecoration(
//                         color: Colors.white, // خلفية الكرت
//                         borderRadius: BorderRadius.circular(12),
//                         boxShadow: [
//                           BoxShadow(
//                             color: const Color(0xFFDBDBDB).withOpacity(0.6),
//                             blurRadius: 6,
//                             offset: const Offset(0, 3),
//                           ),
//                         ],
//                       ),
//                       child: CategoriesView(
//                         imagePath: category.imagefrontsmallurl ??
//                             'assets/images/organic.png',
//                         catName: category.name,
//                         isSelected: false,
//                         onTap: () => _handleCategoryTap(category, index),
//                       ),
//                     ),

//                     // child: Container(
//                     //   margin: const EdgeInsets.all(
//                     //       4), // مسافة بين العناصر (خارج العنصر)
//                     //   decoration: BoxDecoration(
//                     //     color: Colors.white, // خلفية الكرت
//                     //     borderRadius: BorderRadius.circular(12),
//                     //     boxShadow: [
//                     //       BoxShadow(
//                     //         color: const Color(0xFFDBDBDB).withOpacity(0.6),
//                     //         blurRadius: 6,
//                     //         offset: const Offset(0, 3),
//                     //       ),
//                     //     ],
//                     //   ),
//                     //   child: Padding(
//                     //     padding: const EdgeInsets.only(top: 16.0),
//                     //     // مسافة داخلية بين المحتوى وحدود الكرت
//                     //     // padding: const EdgeInsets.all(4.0),
//                     //     child: CategoriesView(
//                     //       imagePath: category.imagefrontsmallurl ??
//                     //           'assets/images/organic.png',
//                     //       catName: category.name,
//                     //       // context: context,
//                     //       isSelected: false,
//                     //       onTap: () => _handleCategoryTap(category, index),
//                     //     ),
//                     //   ),
//                     // ),
//                   );
//                 },
//                 childCount: categories.length,
//               ),
//             ),
//           ),
//           const SliverPadding(padding: EdgeInsets.only(bottom: 20)),
//         ],
//       ),
//     );
//   }

//   Widget _buildErrorState(String message) {
//     return Center(
//       child: Column(
//         mainAxisAlignment: MainAxisAlignment.center,
//         children: [
//           const Icon(Icons.error_outline, size: 48, color: Colors.red),
//           const SizedBox(height: 12),
//           Text('Error loading categories: $message'),
//           const SizedBox(height: 12),
//           ElevatedButton(
//             onPressed: () => _categorieViewModel.getAllCategories(),
//             child: const Text('Try Again'),
//           ),
//         ],
//       ),
//     );
//   }

//   void _handleCategoryTap(Categorie category, int index) {
//     HapticFeedback.selectionClick();
//     Get.toNamed(
//       "/category",
//       arguments: {'category': category, 'categoryIndex': index},
//     );
//   }

//   @override
//   bool get wantKeepAlive => true;
// }

