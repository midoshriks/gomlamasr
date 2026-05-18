import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:gomlamasr/constants/assets.dart';
import 'package:gomlamasr/domain/productViewModel.dart';
import 'package:gomlamasr/domain/registrationViewModel.dart';
import 'package:gomlamasr/domain/storeViewModel.dart';
import 'package:gomlamasr/models/dto/product.dart';
import 'package:url_launcher/url_launcher.dart';
import '../carousel.dart';
import 'package:gomlamasr/utils/app_snackbar.dart';

class StoreBannersSection extends StatelessWidget {
  const StoreBannersSection({Key? key}) : super(key: key);

  /// فتح رابط خارجي
  Future<void> _openExternalLink(String url) async {
    final Uri uri = Uri.parse(url);

    if (!await launchUrl(
      uri,
      mode: LaunchMode.externalApplication,
    )) {
      // Get.snackbar(
      //   "خطأ",
      //   "تعذر فتح الرابط",
      //   snackPosition: SnackPosition.BOTTOM,
      // );
      AppSnackbar.error('تعذر فتح الرابط', title: 'خطأ');
    }
  }

  /// اظهار رسالة أن الإعلان للعرض فقط
  void _showInfoSheet() {
    Get.bottomSheet(
      Container(
        padding: const EdgeInsets.symmetric(horizontal: 24, vertical: 20),
        decoration: const BoxDecoration(
          color: Colors.white,
          borderRadius: BorderRadius.vertical(
            top: Radius.circular(24),
          ),
        ),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            /// الخط الصغير فوق
            Container(
              width: 40,
              height: 4,
              margin: const EdgeInsets.only(bottom: 20),
              decoration: BoxDecoration(
                color: Colors.grey[300],
                borderRadius: BorderRadius.circular(10),
              ),
            ),

            Icon(
              Icons.campaign_rounded,
              size: 40,
              color: Get.theme.primaryColor,
            ),

            const SizedBox(height: 12),

            const Text(
              "إعلان",
              style: TextStyle(
                fontSize: 18,
                fontWeight: FontWeight.bold,
              ),
            ),

            const SizedBox(height: 8),

            const Text(
              "هذا الإعلان للعرض فقط",
              textAlign: TextAlign.center,
              style: TextStyle(
                fontSize: 15,
                color: Colors.black54,
              ),
            ),

            const SizedBox(height: 20),

            SizedBox(
              width: double.infinity,
              child: ElevatedButton(
                onPressed: () {
                  Get.back();
                },
                style: ElevatedButton.styleFrom(
                  backgroundColor: Get.theme.primaryColor,
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(12),
                  ),
                ),
                child: const Text(
                  "حسناً",
                  style: TextStyle(color: Colors.white),
                ),
              ),
            ),
          ],
        ),
      ),
      isScrollControlled: true,
    );
  }

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.fromLTRB(0, 8, 0, 8),
      child: Obx(() {
        final storeVM = Get.find<StoreViewModel>();
        final productViewModel = Get.find<ProductViewModel>();
        final currentStore = storeVM.currentStore.value;

        if (storeVM.loading.value) {
          return const SizedBox(
            height: 160,
            child: Center(child: CircularProgressIndicator()),
          );
        }

        if (currentStore == null || currentStore.banners.isEmpty) {
          return SizedBox(
            height: 160,
            child: ClipRRect(
              borderRadius: BorderRadius.circular(16),
              child: Image.asset(
                Assets.imagesBanner1,
                width: double.infinity,
                fit: BoxFit.cover,
              ),
            ),
          );
        }

        // final bannerUrls = currentStore.banners
        //     .map((b) => "https://gomlamasr.com/${b.path}")
        //     .toList();

        final String baseUrl = Environment.environment == 'uat'
            ? 'https://gomlamasr.com'
            : 'https://staging.gomlamasr.com';

        final bannerUrls =
            currentStore.banners.map((b) => "$baseUrl/${b.path}").toList();

        return StoreBannersCarousel(
          // key: ValueKey(currentStore.banners.map((b) => b.id).join()),
          key: ValueKey(
              '${currentStore.banners.map((b) => b.id).join()}_${currentStore.banners.length}'),

          bannerUrls: bannerUrls,
          // ✅ أضف السطر ده بس
          hasLinkFlags:
              currentStore.banners.map((b) => b.linkType != null).toList(),

          onBannerTap: (index) async {
            try {
              final banner = currentStore.banners[index];

              /// لو مربوط بمنتج
              if (banner.linkType == "product" && banner.linkId != null) {
                final bannerId = banner.linkId.toString();

                Product? localProduct;

                try {
                  localProduct = productViewModel.productList.firstWhere(
                    (p) => p.id.toString() == bannerId,
                  );
                } catch (_) {
                  localProduct = null;
                }

                if (localProduct != null) {
                  Get.toNamed("/details", arguments: localProduct);
                  return;
                }

                Get.dialog(
                  const Center(child: CircularProgressIndicator()),
                  barrierDismissible: false,
                );

                final product = await productViewModel.getProductById(
                  BigInt.parse(bannerId),
                );

                if (Get.isDialogOpen == true) {
                  Get.back();
                }

                if (product == null) {
                  // Get.snackbar(
                  //   "تنبيه",
                  //   "تعذر تحميل بيانات المنتج",
                  //   snackPosition: SnackPosition.BOTTOM,
                  // );
                  AppSnackbar.warning('تعذر تحميل بيانات المنتج',
                      title: 'تنبيه');
                  return;
                }

                Get.toNamed("/details", arguments: product);
              }

              /// رابط خارجي
              else if (banner.linkType == "external" &&
                  banner.linkUrl != null &&
                  banner.linkUrl!.isNotEmpty) {
                _openExternalLink(banner.linkUrl!);
              }

              /// اعلان بدون رابط
              else {
                // _showInfoSheet();
                return;
              }
            } catch (e) {
              if (Get.isDialogOpen == true) {
                Get.back();
              }

              // Get.snackbar(
              //   "تنبيه",
              //   "حدث خطأ أثناء فتح المنتج",
              //   snackPosition: SnackPosition.BOTTOM,
              // );
              AppSnackbar.warning('حدث خطأ أثناء فتح المنتج', title: 'تنبيه');
            }
          },
        );
      }),
    );
  }
}
// ============================ ASSETS CODE ========================
