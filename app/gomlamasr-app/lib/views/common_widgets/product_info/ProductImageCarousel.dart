import 'package:cached_network_image/cached_network_image.dart';
import 'package:carousel_slider/carousel_slider.dart';
import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:photo_view/photo_view.dart';
import 'package:photo_view/photo_view_gallery.dart';

class ProductImageCarousel extends StatefulWidget {
  final List<String> imageUrls;

  const ProductImageCarousel({required this.imageUrls, super.key});

  @override
  State<ProductImageCarousel> createState() => _ProductImageCarouselState();
}

class _ProductImageCarouselState extends State<ProductImageCarousel> {
  int _currentIndex = 0;

  // الدالة هذه تُحدد إذا كانت الصورة فارغة أو تحتوي على URL خاطئة
  String getImageUrl(String? imageUrl) {
    if (imageUrl != null &&
        imageUrl.isNotEmpty &&
        !imageUrl.contains("no-image.jpg")) {
      return imageUrl;
    } else {
      return 'https://gomlamasr.com/assets/front/img/no-image.jpg'; // الصورة البديلة
    }
  }

  @override
  Widget build(BuildContext context) {
    return Column(
      children: [
        CarouselSlider.builder(
          itemCount: widget.imageUrls.length,
          itemBuilder: (context, index, realIndex) {
            final imageUrl = widget.imageUrls[index];
            final validImageUrl =
                getImageUrl(imageUrl); // استخدام الدالة للحصول على URL صالح

            return InkWell(
              onTap: () {
                Get.to(() => PhotoViewGallery.builder(
                      itemCount: widget.imageUrls.length,
                      pageController: PageController(initialPage: index),
                      builder: (context, i) {
                        final url = widget.imageUrls[i];
                        final validUrl =
                            getImageUrl(url); // استخدام الدالة هنا أيضًا

                        return PhotoViewGalleryPageOptions.customChild(
                          child: CachedNetworkImage(
                            imageUrl: validUrl,
                            fit: BoxFit.contain,
                            placeholder: (context, url) => const Center(
                                child: CircularProgressIndicator()),
                            errorWidget: (context, url, error) => Image.asset(
                                'assets/images/organic.png'), // صورة بديلة
                          ),
                        );
                      },
                    ));
              },
              child: CachedNetworkImage(
                imageUrl: validImageUrl, // هنا استخدمنا الـ URL الصحيح
                fit: BoxFit.cover,
                width: MediaQuery.of(context).size.width,
                height: 200,
                placeholder: (context, url) =>
                    const Center(child: CircularProgressIndicator()),
                errorWidget: (context, url, error) =>
                    Image.asset('assets/images/organic.png'), // صورة بديلة
              ),
            );
          },
          options: CarouselOptions(
            autoPlay: true,
            enlargeCenterPage: true,
            viewportFraction: 0.9,
            aspectRatio: 16 / 9,
            onPageChanged: (index, reason) {
              setState(() {
                _currentIndex = index;
              });
            },
          ),
        ),

        const SizedBox(height: 12),

        /// Dots Indicator
        Row(
          mainAxisAlignment: MainAxisAlignment.center,
          children: widget.imageUrls.asMap().entries.map((entry) {
            int index = entry.key;
            return Container(
              width: 8,
              height: 8,
              margin: const EdgeInsets.symmetric(horizontal: 4),
              decoration: BoxDecoration(
                shape: BoxShape.circle,
                color: _currentIndex == index
                    ? Get.theme.primaryColor
                    : Colors.grey,
              ),
            );
          }).toList(),
        ),
      ],
    );
  }
}

// import 'package:cached_network_image/cached_network_image.dart';
// import 'package:carousel_slider/carousel_slider.dart';
// import 'package:flutter/material.dart';
// import 'package:get/get.dart';
// import 'package:photo_view/photo_view.dart';
// import 'package:photo_view/photo_view_gallery.dart';

// class ProductImageCarousel extends StatefulWidget {
//   final List<String> imageUrls;

//   const ProductImageCarousel({required this.imageUrls, super.key});

//   @override
//   State<ProductImageCarousel> createState() => _ProductImageCarouselState();
// }

// class _ProductImageCarouselState extends State<ProductImageCarousel> {
//   int _currentIndex = 0;

//   @override
//   Widget build(BuildContext context) {
//     return Column(
//       children: [
//         CarouselSlider.builder(
//           itemCount: widget.imageUrls.length,
//           itemBuilder: (context, index, realIndex) {
//             final imageUrl = widget.imageUrls[index];
//             return InkWell(
//               onTap: () {
//                 Get.to(() => PhotoViewGallery.builder(
//                       itemCount: widget.imageUrls.length,
//                       pageController: PageController(initialPage: index),
//                       builder: (context, i) {
//                         return PhotoViewGalleryPageOptions(
//                           imageProvider:
//                               CachedNetworkImageProvider(widget.imageUrls[i]),
//                           minScale: PhotoViewComputedScale.contained,
//                           maxScale: PhotoViewComputedScale.covered * 2,
//                         );
//                       },
//                     ));
//               },
//               child: CachedNetworkImage(
//                 imageUrl: imageUrl,
//                 fit: BoxFit.cover,
//                 width: MediaQuery.of(context).size.width,
//                 height: 200,
//                 placeholder: (context, url) =>
//                     const Center(child: CircularProgressIndicator()),
//                 errorWidget: (context, url, error) => const Icon(Icons.error),
//               ),
//             );
//           },
//           options: CarouselOptions(
//             autoPlay: true,
//             enlargeCenterPage: true,
//             viewportFraction: 0.9,
//             aspectRatio: 16 / 9,
//             onPageChanged: (index, reason) {
//               setState(() {
//                 _currentIndex = index;
//               });
//             },
//           ),
//         ),

//         const SizedBox(height: 12),

//         /// Dots Indicator
//         Row(
//           mainAxisAlignment: MainAxisAlignment.center,
//           children: widget.imageUrls.asMap().entries.map((entry) {
//             int index = entry.key;
//             return Container(
//               width: 8,
//               height: 8,
//               margin: const EdgeInsets.symmetric(horizontal: 4),
//               decoration: BoxDecoration(
//                 shape: BoxShape.circle,
//                 color: _currentIndex == index
//                     ? Get.theme.primaryColor
//                     : Colors.grey,
//               ),
//             );
//           }).toList(),
//         ),
//       ],
//     );
//   }
// }
