import 'package:carousel_slider/carousel_slider.dart';
import 'package:flutter/material.dart';

class StoreBannersCarousel extends StatefulWidget {
  final List<String> bannerUrls;
  final void Function(int index)? onBannerTap;

  const StoreBannersCarousel({
    super.key,
    required this.bannerUrls,
    this.onBannerTap,
  });

  @override
  State<StoreBannersCarousel> createState() => _StoreBannersCarouselState();
}

class _StoreBannersCarouselState extends State<StoreBannersCarousel> {
  late List<String> _urls;

  @override
  void initState() {
    super.initState();
    _urls = widget.bannerUrls;
  }

  @override
  void didUpdateWidget(StoreBannersCarousel oldWidget) {
    super.didUpdateWidget(oldWidget);
    // لو الـ URLs اتغيرت — حدّث
    if (oldWidget.bannerUrls.join() != widget.bannerUrls.join()) {
      setState(() {
        _urls = widget.bannerUrls;
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_urls.isEmpty) {
      return const SizedBox(
        height: 140,
        child: Center(child: Text("لا توجد إعلانات حالياً")),
      );
    }

    final imageSliders = _urls.asMap().entries.map((entry) {
      final int index = entry.key;
      final String url = entry.value;

      return GestureDetector(
        onTap: () => widget.onBannerTap?.call(index),
        child: Container(
          margin: const EdgeInsets.symmetric(horizontal: 6),
          child: ClipRRect(
            borderRadius: const BorderRadius.all(Radius.circular(16)),
            child: Image.network(
              url,
              fit: BoxFit.cover,
              width: double.infinity,
              loadingBuilder: (context, child, loadingProgress) {
                if (loadingProgress == null) return child;
                return const Center(
                  child: CircularProgressIndicator(strokeWidth: 2),
                );
              },
              errorBuilder: (context, error, stackTrace) {
                return const Center(
                  child: Icon(Icons.broken_image, size: 60, color: Colors.grey),
                );
              },
            ),
          ),
        ),
      );
    }).toList();

    return CarouselSlider(
      items: imageSliders,
      options: CarouselOptions(
        height: 160,
        viewportFraction: 0.92,
        aspectRatio: 16 / 9,
        initialPage: 0,
        enableInfiniteScroll: _urls.length > 1,
        autoPlay: _urls.length > 1,
        enlargeCenterPage: true,
      ),
    );
  }
}

// class StoreBannersCarousel extends StatelessWidget {
//   final List<String> bannerUrls;
//   final void Function(int index)? onBannerTap;

//   const StoreBannersCarousel({
//     super.key,
//     required this.bannerUrls,
//     this.onBannerTap,
//   });

//   @override
//   Widget build(BuildContext context) {
//     if (bannerUrls.isEmpty) {
//       return const SizedBox(
//         height: 140,
//         child: Center(child: Text("لا توجد إعلانات حالياً")),
//       );
//     }

//     final imageSliders = bannerUrls.asMap().entries.map((entry) {
//       final int index = entry.key;
//       final String url = entry.value;

//       return GestureDetector(
//         onTap: () => onBannerTap?.call(index),
//         child: Container(
//           margin: const EdgeInsets.symmetric(horizontal: 6),
//           child: ClipRRect(
//             borderRadius: const BorderRadius.all(Radius.circular(16)),
//             child: Image.network(
//               url,
//               fit: BoxFit.cover,
//               width: double.infinity,
//               loadingBuilder: (context, child, loadingProgress) {
//                 if (loadingProgress == null) return child;
//                 return const Center(
//                   child: CircularProgressIndicator(strokeWidth: 2),
//                 );
//               },
//               errorBuilder: (context, error, stackTrace) {
//                 return const Center(
//                   child: Icon(Icons.broken_image, size: 60, color: Colors.grey),
//                 );
//               },
//             ),
//           ),
//         ),
//       );
//     }).toList();

//     return CarouselSlider(
//       items: imageSliders,
//       options: CarouselOptions(
//         height: 160,
//         viewportFraction: 0.92,
//         aspectRatio: 16 / 9,
//         initialPage: 0,
//         enableInfiniteScroll: bannerUrls.length > 1,
//         autoPlay: bannerUrls.length > 1,
//         enlargeCenterPage: true,
//       ),
//     );
//   }
// }
