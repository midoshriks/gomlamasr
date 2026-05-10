import 'package:carousel_slider/carousel_slider.dart';
import 'package:cached_network_image/cached_network_image.dart';
import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:gomlamasr/constants/assets.dart';
import 'package:shimmer/shimmer.dart';

class StoreBannersCarousel extends StatefulWidget {
  final List<String> bannerUrls;
  final void Function(int index)? onBannerTap;

  // ✅ جديد — قائمة بالـ indexes اللي عندها link
  final List<bool> hasLinkFlags;

  const StoreBannersCarousel({
    super.key,
    required this.bannerUrls,
    this.onBannerTap,
    this.hasLinkFlags = const [], // لو فاضية → مفيش badges
  });

  @override
  State<StoreBannersCarousel> createState() => _StoreBannersCarouselState();
}

class _StoreBannersCarouselState extends State<StoreBannersCarousel> {
  late List<String> _urls;
  final RxInt _currentIndex = 0.obs;

  @override
  void initState() {
    super.initState();
    _urls = widget.bannerUrls;
  }

  @override
  void didUpdateWidget(StoreBannersCarousel oldWidget) {
    super.didUpdateWidget(oldWidget);
    if (oldWidget.bannerUrls.join() != widget.bannerUrls.join()) {
      setState(() => _urls = widget.bannerUrls);
    }
  }

  // هل البانر ده عنده link؟
  bool _hasLink(int index) {
    if (widget.hasLinkFlags.isEmpty) return false;
    if (index >= widget.hasLinkFlags.length) return false;
    return widget.hasLinkFlags[index];
  }

  @override
  Widget build(BuildContext context) {
    if (_urls.isEmpty) {
      return AspectRatio(
        aspectRatio: 16 / 6,
        child: Padding(
          padding: const EdgeInsets.symmetric(horizontal: 12),
          child: ClipRRect(
            borderRadius: BorderRadius.circular(16),
            child: Image.asset(Assets.imagesBanner1, fit: BoxFit.cover),
          ),
        ),
      );
    }

    return Column(
      children: [
        // ── الـ Carousel ──────────────────────────────────────────
        CarouselSlider(
          options: CarouselOptions(
            // ✅ aspectRatio بدل height ثابت
            // aspectRatio: 16 / 6,
            // height: MediaQuery.of(context).size.width * 0.4,
            height: MediaQuery.of(context).size.width * 0.42,
            viewportFraction: 0.92,
            initialPage: 0,
            enableInfiniteScroll: _urls.length > 1,
            autoPlay: _urls.length > 1,
            autoPlayInterval: const Duration(seconds: 4),
            enlargeCenterPage: true,
            onPageChanged: (i, _) => _currentIndex.value = i,
          ),
          items: _urls.asMap().entries.map((entry) {
            final index = entry.key;
            final url = entry.value;

            return GestureDetector(
              onTap: () => widget.onBannerTap?.call(index),
              child: Container(
                margin: const EdgeInsets.symmetric(horizontal: 4),
                child: ClipRRect(
                  borderRadius: BorderRadius.circular(16),
                  child: Stack(
                    fit: StackFit.expand,
                    children: [
                      // ── خلفية ──
                      Container(color: Colors.grey[100]),
                      // ── الصورة مع shimmer ──────────────────────
                      CachedNetworkImage(
                        imageUrl: url,
                        fit: BoxFit.cover,
                        // fit: BoxFit.contain, // ← هنا
                        // fit: BoxFit.fitWidth,
                        placeholder: (_, __) => Shimmer.fromColors(
                          baseColor: Colors.grey[300]!,
                          highlightColor: Colors.grey[100]!,
                          child: Container(color: Colors.grey[300]),
                        ),
                        errorWidget: (_, __, ___) => Image.asset(
                          Assets.imagesBanner1,
                          fit: BoxFit.cover,
                        ),
                      ),

                      // ── badge "اضغط للمزيد" لو فيه link ─────────
                      if (_hasLink(index))
                        Positioned(
                          bottom: 10,
                          left: 10,
                          child: Container(
                            padding: const EdgeInsets.symmetric(
                                horizontal: 10, vertical: 5),
                            decoration: BoxDecoration(
                              color: Colors.black.withOpacity(0.55),
                              borderRadius: BorderRadius.circular(20),
                            ),
                            child: Row(
                              mainAxisSize: MainAxisSize.min,
                              children: const [
                                Icon(Icons.touch_app,
                                    color: Colors.white, size: 14),
                                SizedBox(width: 5),
                                Text(
                                  'اضغط للمزيد',
                                  style: TextStyle(
                                    color: Colors.white,
                                    fontSize: 11,
                                    fontWeight: FontWeight.w500,
                                  ),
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
          }).toList(),
        ),

        // ── Dots ─────────────────────────────────────────────────
        if (_urls.length > 1)
          Obx(() => Padding(
                padding: const EdgeInsets.only(top: 8),
                child: Row(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: List.generate(_urls.length, (i) {
                    final isActive = _currentIndex.value == i;
                    return AnimatedContainer(
                      duration: const Duration(milliseconds: 300),
                      margin: const EdgeInsets.symmetric(horizontal: 3),
                      width: isActive ? 16 : 6,
                      height: 6,
                      decoration: BoxDecoration(
                        color: isActive
                            ? Get.theme.primaryColor
                            : Colors.grey[300],
                        borderRadius: BorderRadius.circular(3),
                      ),
                    );
                  }),
                ),
              )),
      ],
    );
  }
}
