import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:get/get.dart';
import 'package:gomlamasr/constants/assets.dart';
import 'package:gomlamasr/domain/registrationViewModel.dart';
import 'package:gomlamasr/models/source/local/customer_local_storage.dart';
import 'package:gomlamasr/models/dto/customer_dto.dart';
import 'package:gomlamasr/utils/app_snackbar.dart';
import 'package:gomlamasr/views/about_us.dart';
import 'package:gomlamasr/views/common_widgets/custom_appbar.dart';
import 'package:gomlamasr/views/common_widgets/profileList.dart';
import 'package:gomlamasr/views/order/order_response.dart';
import 'package:gomlamasr/views/store/favorite-stores.dart';
import 'package:share_plus/share_plus.dart';
// import 'package:shared_preferences/shared_preferences.dart';
import 'package:url_launcher/url_launcher.dart';

class Profile extends StatefulWidget {
  Profile({Key? key}) : super(key: key);

  @override
  State<Profile> createState() => _ProfileState();
}

class _ProfileState extends State<Profile> {
  CustomerDto? _customer;
  late CustomerLocalStorage _storage;

  @override
  void initState() {
    super.initState();
    _storage = Get.find<CustomerLocalStorage>();
    _loadCustomer();
  }

  // ← بيشتغل كل مرة ترجع للصفحة
  @override
  void didChangeDependencies() {
    super.didChangeDependencies();
    _loadCustomer();
  }

  void _loadCustomer() {
    setState(() {
      _customer = _storage.getCustomer();
    });
  }

  Future<void> openLink(String url) async {
    final uri = Uri.parse(url);
    if (!await launchUrl(uri, mode: LaunchMode.externalApplication)) {
      Get.snackbar("خطأ", "لا يمكن فتح الرابط",
          snackPosition: SnackPosition.BOTTOM);
    }
  }

  @override
  Widget build(BuildContext context) {
    final name = _customer?.name ?? "ضيف";
    final phone = _customer?.phone ?? "لم يتم أستكمال البيانات";
    final email = _customer?.email;

    return AnnotatedRegion<SystemUiOverlayStyle>(
      value: SystemUiOverlayStyle(
        statusBarColor: Get.theme.primaryColor,
        statusBarIconBrightness: Brightness.light,
      ),
      child: SafeArea(
        child: Scaffold(
          backgroundColor: Get.theme.colorScheme.onBackground,
          appBar: CustomAppBar(
            title: "profile_preferences".tr,
            backgroundColor: Get.theme.colorScheme.background,
            textColor: Colors.black87,
            centerTitle: true,
            bottomHeight: 0,
            borderRadius: 0,
            showBackButton: false,
            elevation: 4.0,
            shadowColor: const Color(0xFFDBDBDB),
          ),
          body: SingleChildScrollView(
            physics: const BouncingScrollPhysics(),
            padding: const EdgeInsets.all(16.0),
            child: Column(
              children: [
                const SizedBox(height: 25),

                // USER IMAGE
                Center(
                  child: Stack(
                    children: [
                      ClipRRect(
                        borderRadius: BorderRadius.circular(100),
                        child: _customer?.imageUrl != null &&
                                _customer!.imageUrl!.isNotEmpty
                            ? Image.network(
                                _customer!.imageUrl!,
                                key: ValueKey(
                                    _customer!.imageUrl), // ← أضف السطر ده
                                width: 120,
                                height: 120,
                                fit: BoxFit.cover,
                                errorBuilder: (context, error, stackTrace) =>
                                    Image.asset(
                                  Assets.imagesUser,
                                  width: 120,
                                  height: 120,
                                  fit: BoxFit.cover,
                                ),
                              )
                            : Image.asset(
                                Assets.imagesUser,
                                width: 120,
                                height: 120,
                                fit: BoxFit.cover,
                              ),
                      ),
                      Positioned(
                        bottom: 0,
                        right: 0,
                        child: GestureDetector(
                          // onTap: () => Get.toNamed('/user'),
                          onTap: () async {
                            await Get.toNamed('/user'); // ← await
                            _loadCustomer(); // ← حمّل البيانات لما يرجع
                          },
                          child: Container(
                            width: 35,
                            height: 35,
                            decoration: BoxDecoration(
                              shape: BoxShape.circle,
                              color: Get.theme.primaryColor,
                              boxShadow: const [
                                BoxShadow(
                                  color: Colors.black12,
                                  blurRadius: 6,
                                  offset: Offset(0, 3),
                                ),
                              ],
                            ),
                            child: const Icon(Icons.edit,
                                color: Colors.white, size: 18),
                          ),
                        ),
                      ),
                    ],
                  ),
                ),

                const SizedBox(height: 14),

                // USER NAME, PHONE, EMAIL
                Text(
                  name,
                  style: Theme.of(context)
                      .textTheme
                      .headlineSmall!
                      .copyWith(fontWeight: FontWeight.bold),
                ),
                const SizedBox(height: 4),
                Text(
                  phone,
                  style: Theme.of(context)
                      .textTheme
                      .bodyMedium!
                      .copyWith(color: Colors.grey[600]),
                ),
                if (email != null && email.isNotEmpty) ...[
                  const SizedBox(height: 2),
                  Text(
                    email,
                    style: Theme.of(context)
                        .textTheme
                        .bodySmall!
                        .copyWith(color: Colors.grey[500]),
                  ),
                ],

                const SizedBox(height: 25),
                Divider(color: Colors.grey.shade300, thickness: 0.7),

                // MENU
                Column(
                  children: [
                    Card(
                      shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(12)),
                      elevation: 4,
                      margin: const EdgeInsets.symmetric(vertical: 10),
                      child: Padding(
                        padding: const EdgeInsets.all(12.0),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            ProfileMenuWidget(
                              title: "personal_data".tr,
                              icon: Icons.account_circle,
                              // onPress: () => Get.toNamed('/user'),
                              onPress: () async {
                                await Get.toNamed('/user'); // ← await
                                _loadCustomer(); // ← حمّل البيانات لما يرجع
                              },
                            ),
                            ProfileMenuWidget(
                              title: "about_us".tr,
                              icon: Icons.info_outline_rounded,
                              onPress: () => Get.to(() => AboutUsScreen()),
                            ),
                            ProfileMenuWidget(
                              title: "terms_conditions".tr,
                              icon: Icons.contact_support_outlined,
                              onPress: () {},
                            ),
                            ProfileMenuWidget(
                              title: "show_requests".tr,
                              icon: Icons.receipt_long_outlined,
                              onPress: () =>
                                  Get.to(() => OrderResponseScreen()),
                            ),
                            ProfileMenuWidget(
                              title: 'المتاجر المتابعة',
                              icon: Icons.favorite_border,
                              onPress: () =>
                                  Get.to(() => FavoriteStoresScreen()),
                            ),
                            ProfileMenuWidget(
                              title: "logout".tr,
                              icon: Icons.logout,
                              endIcon: false,
                              onPress: () async {
                                final registrationVM =
                                    Get.find<RegistrationViewModel>();
                                await registrationVM.logout();
                              },
                            ),
                            const SizedBox(height: 20),
                            Divider(
                                color: Colors.grey.shade300, thickness: 0.7),
                            const SizedBox(height: 10),

                            // SOCIAL BUTTONS
                            Center(
                              child: Wrap(
                                spacing: 20,
                                runSpacing: 20,
                                alignment: WrapAlignment.center,
                                children: [
                                  if (_storage.facebookLink != null &&
                                      _storage.facebookLink!.isNotEmpty)
                                    socialButton(
                                      image: 'assets/images/facebook.png',
                                      onTap: () =>
                                          openLink(_storage.facebookLink!),
                                    ),
                                  if (_storage.telegramLink != null &&
                                      _storage.telegramLink!.isNotEmpty)
                                    socialButton(
                                      image: 'assets/images/telegram.png',
                                      onTap: () =>
                                          openLink(_storage.telegramLink!),
                                    ),
                                  if (_storage.whatsappLink != null &&
                                      _storage.whatsappLink!.isNotEmpty)
                                    socialButton(
                                      image: 'assets/images/whatsapp.png',
                                      onTap: () =>
                                          openLink(_storage.whatsappLink!),
                                    ),
                                ],
                              ),
                            ),
                          ],
                        ),
                      ),
                    ),
                    const SizedBox(height: 10),
                    Divider(color: Colors.grey.shade300, thickness: 0.7),
                    const SizedBox(height: 10),
                    Card(
                      shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(12)),
                      elevation: 4,
                      margin: const EdgeInsets.symmetric(vertical: 10),
                      child: Padding(
                        padding: const EdgeInsets.all(12.0),
                        child: Row(
                          mainAxisAlignment: MainAxisAlignment.spaceAround,
                          children: [
                            InkWell(
                              onTap: () async {
                                final storeId = _storage.storeId ?? 0;
                                Share.share(
                                  'حمّل تطبيق جملة مصر الآن 👇\n'
                                  'https://play.google.com/store/apps/details?id=com.gomlamasrapp.app&referrer=store=$storeId',
                                  subject: 'تطبيق جملة مصر',
                                );
                              },
                              child: Column(
                                mainAxisSize: MainAxisSize.min,
                                children: [
                                  Icon(Icons.share,
                                      size: 28, color: Get.theme.primaryColor),
                                  const SizedBox(height: 6),
                                  const Text("مشاركة التطبيق",
                                      style: TextStyle(fontSize: 12)),
                                ],
                              ),
                            ),
                            InkWell(
                              onTap: () async {
                                const url =
                                    'https://play.google.com/store/apps/details?id=com.gomlamasrapp.app';
                                await openLink(url);
                              },
                              child: Column(
                                mainAxisSize: MainAxisSize.min,
                                children: [
                                  const Icon(Icons.star_rate_rounded,
                                      size: 28, color: Colors.amber),
                                  const SizedBox(height: 6),
                                  const Text("تقييم التطبيق",
                                      style: TextStyle(fontSize: 12)),
                                ],
                              ),
                            ),
                            InkWell(
                              onTap: () {
                                var currentLocale = Get.locale?.languageCode;
                                if (currentLocale == 'ar') {
                                  Get.updateLocale(const Locale('en'));
                                  // Get.snackbar("Language",
                                  //     "App language switched to English",
                                  //     snackPosition: SnackPosition.BOTTOM);
                                  AppSnackbar.info(
                                      'App language switched to English');
                                } else {
                                  Get.updateLocale(const Locale('ar'));
                                  // Get.snackbar(
                                  //     "اللغة", "تم تغيير اللغة إلى العربية",
                                  //     snackPosition: SnackPosition.BOTTOM);
                                  AppSnackbar.info(
                                      'تم تغيير اللغة إلى العربية');
                                }
                              },
                              child: Column(
                                mainAxisSize: MainAxisSize.min,
                                children: [
                                  Icon(Icons.language,
                                      size: 28, color: Get.theme.primaryColor),
                                  const SizedBox(height: 6),
                                  Text(
                                    Get.locale?.languageCode == 'ar'
                                        ? "English"
                                        : "العربية",
                                    style: const TextStyle(fontSize: 12),
                                  ),
                                ],
                              ),
                            ),
                          ],
                        ),
                      ),
                    ),
                    const SizedBox(height: 10),
                  ],
                ),
                const SizedBox(height: 25),
              ],
            ),
          ),
        ),
      ),
    );
  }
}
