import 'package:flutter/material.dart';
import 'package:shimmer/shimmer.dart';

/// A collection of reusable shimmer loading widgets for the grocery app
class ShimmerWidgets {
  static const Color _baseColor = Color(0xFFE0E0E0);
  static const Color _highlightColor = Color(0xFFF5F5F5);
  static const Color _greenBaseColor = Color(0xFFE8F5E8);
  static const Color _greenHighlightColor = Color(0xFFF1F8F1);

  /// Shimmer widget for category pills in AppBar
  // static Widget categoryPillsShimmer() {
  //   return Container(
  //     height: 40,
  //     child: ListView.separated(
  //       scrollDirection: Axis.horizontal,
  //       itemCount: 3,
  //       separatorBuilder: (context, index) => SizedBox(width: 4),
  //       itemBuilder: (context, index) => Shimmer.fromColors(
  //         baseColor: Colors.white.withOpacity(0.3),
  //         highlightColor: Colors.white.withOpacity(0.5),
  //         child: Container(
  //           width: 120,
  //           height: 30,
  //           decoration: BoxDecoration(
  //             color: Colors.white,
  //             borderRadius: BorderRadius.circular(4),
  //           ),
  //         ),
  //       ),
  //     ),
  //   );
  // }

  // mido
  static Widget categoryPillsShimmer() {
    return SizedBox(
      height: 44, // ارتفاع أقرب للحجم الفعلي للـPill
      child: ListView.separated(
        scrollDirection: Axis.horizontal,
        padding: const EdgeInsets.symmetric(horizontal: 8),
        itemCount: 3,
        separatorBuilder: (_, __) => const SizedBox(width: 8),
        itemBuilder: (context, index) => Shimmer.fromColors(
          // ألوان أنسب لتأثير اللمعان
          baseColor: Colors.grey.shade300,
          highlightColor: Colors.grey.shade100,
          child: Container(
            width: 100,
            height: 36,
            decoration: BoxDecoration(
              color: Colors.grey.shade300,
              borderRadius: BorderRadius.circular(20), // يشبه الـPill
            ),
          ),
        ),
      ),
    );
  }

  /// Shimmer widget for subcategory pills
  static Widget subcategoryPillsShimmer() {
    return Container(
      height: 50,
      child: ListView.separated(
        scrollDirection: Axis.horizontal,
        padding: EdgeInsets.symmetric(horizontal: 16, vertical: 8),
        itemCount: 4,
        separatorBuilder: (context, index) => SizedBox(width: 12),
        itemBuilder: (context, index) => Shimmer.fromColors(
          baseColor: _baseColor,
          highlightColor: _highlightColor,
          child: Container(
            width: 80 + (index * 10), // Varying widths for realism
            height: 34,
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: BorderRadius.circular(20),
            ),
          ),
        ),
      ),
    );
  }

  /// Shimmer widget for section title
  static Widget sectionTitleShimmer() {
    return Padding(
      padding: EdgeInsets.all(16),
      child: Align(
        alignment: Alignment.centerLeft,
        child: Shimmer.fromColors(
          baseColor: _greenBaseColor,
          highlightColor: _greenHighlightColor,
          child: Container(
            width: 180,
            height: 24,
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: BorderRadius.circular(4),
            ),
          ),
        ),
      ),
    );
  }

  /// Shimmer widget for individual product card
  static Widget productCardShimmer() {
    return Container(
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(16),
        border: Border.all(
          color: Colors.grey.withOpacity(0.15),
          width: 1,
        ),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withOpacity(0.08),
            blurRadius: 12,
            offset: Offset(0, 6),
            spreadRadius: 0,
          ),
        ],
      ),
      child: Shimmer.fromColors(
        baseColor: _baseColor,
        highlightColor: _highlightColor,
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Product Image Shimmer
            Expanded(
              flex: 3,
              child: Container(
                width: double.infinity,
                decoration: BoxDecoration(
                  color: Colors.white,
                  borderRadius: BorderRadius.vertical(top: Radius.circular(16)),
                ),
              ),
            ),

            // Product Info Shimmer
            Expanded(
              flex: 2,
              child: Container(
                padding: EdgeInsets.all(12),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    // Product Name Shimmer
                    Expanded(
                      flex: 2,
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Container(
                            width: double.infinity,
                            height: 14,
                            decoration: BoxDecoration(
                              color: Colors.white,
                              borderRadius: BorderRadius.circular(4),
                            ),
                          ),
                          SizedBox(height: 4),
                          Container(
                            width: 80,
                            height: 12,
                            decoration: BoxDecoration(
                              color: Colors.white,
                              borderRadius: BorderRadius.circular(4),
                            ),
                          ),
                        ],
                      ),
                    ),

                    // Price Shimmer
                    Container(
                      height: 24,
                      child: Row(
                        mainAxisSize: MainAxisSize.min, // mido
                        children: [
                          Container(
                            width: 50,
                            height: 18,
                            decoration: BoxDecoration(
                              color: Colors.white,
                              borderRadius: BorderRadius.circular(6),
                            ),
                          ),
                          SizedBox(width: 8),
                          Container(
                            width: 40,
                            height: 12,
                            decoration: BoxDecoration(
                              color: Colors.white,
                              borderRadius: BorderRadius.circular(4),
                            ),
                          ),
                        ],
                      ),
                    ),
                  ],
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  /// Shimmer widget for product grid
  static Widget productGridShimmer() {
    return GridView.builder(
      physics: BouncingScrollPhysics(),
      padding: EdgeInsets.symmetric(horizontal: 6),
      gridDelegate: SliverGridDelegateWithFixedCrossAxisCount(
        crossAxisCount: 3,
        crossAxisSpacing: 4,
        mainAxisSpacing: 4,
        mainAxisExtent: 210,
      ),
      itemCount: 9, // Show 9 shimmer cards
      itemBuilder: (context, index) => productCardShimmer(),
    );
  }

  /// Generic shimmer container for custom use cases
  static Widget shimmerContainer({
    required double width,
    required double height,
    BorderRadius? borderRadius,
    Color? baseColor,
    Color? highlightColor,
  }) {
    return Shimmer.fromColors(
      baseColor: baseColor ?? _baseColor,
      highlightColor: highlightColor ?? _highlightColor,
      child: Container(
        width: width,
        height: height,
        decoration: BoxDecoration(
          color: Colors.white,
          borderRadius: borderRadius ?? BorderRadius.circular(4),
        ),
      ),
    );
  }

  /// Shimmer widget for individual category card in categories grid
  static Widget categoryCardShimmer() {
    return Shimmer.fromColors(
      baseColor: _baseColor,
      highlightColor: _highlightColor,
      child: Container(
        decoration: BoxDecoration(
          gradient: LinearGradient(
            begin: Alignment.topLeft,
            end: Alignment.bottomRight,
            colors: [
              Colors.white,
              Colors.grey.withOpacity(0.02),
            ],
          ),
          borderRadius: BorderRadius.circular(20),
          border: Border.all(
            color: Colors.grey.withOpacity(0.2),
            width: 1,
          ),
          boxShadow: [
            BoxShadow(
              color: Colors.black.withOpacity(0.08),
              blurRadius: 12,
              offset: Offset(0, 6),
              spreadRadius: 0,
            ),
            BoxShadow(
              color: Colors.black.withOpacity(0.04),
              blurRadius: 6,
              offset: Offset(0, 2),
              spreadRadius: 0,
            ),
          ],
        ),
        child: Stack(
          children: [
            // Main shimmer area
            Positioned.fill(
              child: ClipRRect(
                borderRadius: BorderRadius.circular(20),
                child: Container(
                  color: Colors.white,
                ),
              ),
            ),
            // Bottom label shimmer
            Positioned(
              left: 8,
              right: 8,
              bottom: 8,
              child: Container(
                height: 28,
                decoration: BoxDecoration(
                  color: Colors.white.withOpacity(0.8),
                  borderRadius: BorderRadius.circular(12),
                  border: Border.all(
                    color: Colors.white.withOpacity(0.3),
                    width: 1,
                  ),
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  /// Shimmer widget for categories grid
  static Widget categoriesGridShimmer() {
    return Padding(
      padding: const EdgeInsets.all(16.0),
      child: GridView.builder(
        physics: const BouncingScrollPhysics(),
        gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
          crossAxisCount: 3,
          childAspectRatio: 1,
          crossAxisSpacing: 5,
          mainAxisSpacing: 5,
        ),
        itemCount: 8, // Same as expected categories count
        itemBuilder: (context, index) => categoryCardShimmer(),
      ),
    );
  }

  /// Shimmer widget for category page overall loading state
  static Widget categoryPageShimmer() {
    return Column(
      children: [
        // Subcategory shimmer
        subcategoryPillsShimmer(),

        // Section title shimmer
        sectionTitleShimmer(),

        // Product grid shimmer
        Expanded(
          child: productGridShimmer(),
        ),
      ],
    );
  }
}
