import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:get/get.dart';
import 'package:gomlamasr/domain/registrationViewModel.dart';
import 'package:gomlamasr/models/source/local/customer_local_storage.dart';
import 'package:gomlamasr/utils/app_snackbar.dart';
import 'package:gomlamasr/views/common_widgets/custom_appbar.dart';
import 'package:url_launcher/url_launcher.dart';

class AboutUsScreen extends StatefulWidget {
  const AboutUsScreen({Key? key}) : super(key: key);

  @override
  State<AboutUsScreen> createState() => _AboutUsScreenState();
}

class _AboutUsScreenState extends State<AboutUsScreen> {
  late CustomerLocalStorage storage;

  @override
  void initState() {
    super.initState();
    storage = Get.find<CustomerLocalStorage>();
  }

  @override
  void didChangeDependencies() {
    super.didChangeDependencies();
    setState(() {
      storage = Get.find<CustomerLocalStorage>();
    });
  }

  Future<void> _openLink(String url) async {
    final uri = Uri.parse(url);
    if (!await launchUrl(uri, mode: LaunchMode.externalApplication)) {
      AppSnackbar.error('لا يمكن فتح الرابط');
    }
  }

  @override
  Widget build(BuildContext context) {
    final storeLogoUrl = Environment.environment == 'pro'
        ? 'https://gomlamasr.com/uploads/users/store_logo/${storage.storeLogo}'
        : 'https://uat-api.gomlamasr.com/uploads/users/store_logo/${storage.storeLogo}';

    return AnnotatedRegion<SystemUiOverlayStyle>(
      value: SystemUiOverlayStyle(
        statusBarColor: Get.theme.primaryColor,
        statusBarIconBrightness: Brightness.light,
      ),
      child: SafeArea(
        child: Scaffold(
          backgroundColor: Get.theme.colorScheme.onBackground,
          appBar: CustomAppBar(
            title: "معلومات عن المتجر",
            backgroundColor: Get.theme.colorScheme.background,
            textColor: Colors.black87,
            centerTitle: true,
            bottomHeight: 0,
            borderRadius: 0,
            showBackButton: false,
            elevation: 4.0,
            shadowColor: const Color(0xFFDBDBDB),
          ),
          body: RefreshIndicator(
            onRefresh: () async {
              setState(() {
                storage = Get.find<CustomerLocalStorage>();
              });
            },
            child: SingleChildScrollView(
              physics: const AlwaysScrollableScrollPhysics(),
              padding: const EdgeInsets.all(16),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  // 🖼 صورة المتجر
                  if (storage.storeLogo != null &&
                      storage.storeLogo!.isNotEmpty)
                    Center(
                      child: ClipRRect(
                        borderRadius: BorderRadius.circular(12),
                        child: Image.network(
                          storeLogoUrl,
                          height: 120,
                          fit: BoxFit.cover,
                          errorBuilder: (_, __, ___) => Container(
                            height: 120,
                            width: 120,
                            color: Colors.grey[200],
                            child: const Icon(Icons.store,
                                size: 60, color: Colors.grey),
                          ),
                        ),
                      ),
                    ),
                  const SizedBox(height: 24),

                  // 🏷 اسم المتجر
                  _infoCard(
                    icon: Icons.store,
                    iconColor: Colors.blue,
                    title: 'اسم المتجر',
                    value: storage.storeName,
                  ),

                  // 🏠 عنوان المتجر
                  _infoCard(
                    icon: Icons.location_on,
                    iconColor: Colors.green,
                    title: 'عنوان المتجر',
                    value: storage.storeAddress,
                  ),

                  // 📝 وصف + سوشيال
                  Card(
                    elevation: 3,
                    shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(12)),
                    margin: const EdgeInsets.symmetric(vertical: 8),
                    child: Padding(
                      padding: const EdgeInsets.all(12),
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          ListTile(
                            leading: const Icon(Icons.description,
                                color: Colors.orange),
                            title: const Text('وصف المتجر'),
                            subtitle: Text(storage.storeMetaDescription ?? '-'),
                            contentPadding: EdgeInsets.zero,
                          ),
                          const SizedBox(height: 20),
                          Divider(color: Colors.grey.shade300, thickness: 0.7),
                          const SizedBox(height: 10),

                          // سوشيال
                          Center(
                            child: Wrap(
                              spacing: 20,
                              runSpacing: 20,
                              alignment: WrapAlignment.center,
                              children: [
                                if (storage.facebookLink != null &&
                                    storage.facebookLink!.isNotEmpty)
                                  socialButton(
                                    image: 'assets/images/facebook.png',
                                    onTap: () =>
                                        _openLink(storage.facebookLink!),
                                  ),
                                if (storage.telegramLink != null &&
                                    storage.telegramLink!.isNotEmpty)
                                  socialButton(
                                    image: 'assets/images/telegram.png',
                                    onTap: () =>
                                        _openLink(storage.telegramLink!),
                                  ),
                                if (storage.whatsappLink != null &&
                                    storage.whatsappLink!.isNotEmpty)
                                  socialButton(
                                    image: 'assets/images/whatsapp.png',
                                    onTap: () =>
                                        _openLink(storage.whatsappLink!),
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
          ),
        ),
      ),
    );
  }

  Widget _infoCard({
    required IconData icon,
    required Color iconColor,
    required String title,
    String? value,
  }) {
    return Card(
      elevation: 3,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      margin: const EdgeInsets.symmetric(vertical: 8),
      child: ListTile(
        leading: Icon(icon, color: iconColor),
        title: Text(title),
        subtitle: Text(value ?? '-'),
      ),
    );
  }
}

Widget socialButton({
  required String image,
  required Function() onTap,
}) {
  return InkWell(
    onTap: onTap,
    borderRadius: BorderRadius.circular(50),
    child: Container(
      width: 55,
      height: 55,
      padding: const EdgeInsets.all(10),
      decoration: BoxDecoration(
        shape: BoxShape.circle,
        color: Colors.white,
        boxShadow: [
          BoxShadow(
            color: Colors.black.withOpacity(0.09),
            blurRadius: 8,
            offset: const Offset(0, 3),
          ),
        ],
      ),
      child: Image.asset(image, fit: BoxFit.contain),
    ),
  );
}
