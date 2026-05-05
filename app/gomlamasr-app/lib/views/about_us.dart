import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:get/get.dart';
import 'package:gomlamasr/models/source/local/customer_local_storage.dart';
import 'package:gomlamasr/views/common_widgets/custom_appbar.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:url_launcher/url_launcher.dart';

class Environment {
  // 'uat' or 'pro'
  static const String environment = 'uat';
  // static const String environment = 'pro';
}

class AboutUsScreen extends StatefulWidget {
  const AboutUsScreen({Key? key}) : super(key: key);

  @override
  State<AboutUsScreen> createState() => _AboutUsScreenState();
}

class _AboutUsScreenState extends State<AboutUsScreen> {
  CustomerLocalStorage? storage;

  @override
  void initState() {
    super.initState();
    _initStorage();
  }

  Future<void> _initStorage() async {
    final prefs = await SharedPreferences.getInstance();
    setState(() {
      storage = CustomerLocalStorage(sharedPreferences: prefs);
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
    if (storage == null) {
      return const Scaffold(
        body: Center(child: CircularProgressIndicator()),
      );
    }

    // تحديد الرابط بناءً على البيئة
    String storeLogoUrl = Environment.environment == 'pro'
        ? 'https://gomlamasr.com/uploads/users/store_logo/${storage!.storeLogo}'
        : 'https://staging.gomlamasr.com/uploads/users/store_logo/${storage!.storeLogo}';

    return AnnotatedRegion<SystemUiOverlayStyle>(
      value: SystemUiOverlayStyle(
        statusBarColor: Get.theme.primaryColor, // لون الـ StatusBar
        statusBarIconBrightness: Brightness.light, // أيقونات بيضاء
      ),
      child: SafeArea(
        child: Scaffold(
          backgroundColor: Get.theme.colorScheme.onBackground, // خلفية ناعمة
          appBar: CustomAppBar(
            title: "معلومات عن المتجر",
            backgroundColor: Get.theme.colorScheme.background, // نفس لون الثيم
            textColor: Colors.black87,
            centerTitle: true,
            bottomHeight: 0,
            borderRadius: 0,
            showBackButton: false,
            elevation: 4.0,
            shadowColor: const Color(0xFFDBDBDB),
          ),

          body: SingleChildScrollView(
            padding: const EdgeInsets.all(16),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                // 🖼 صورة المتجر
                if (storage!.storeLogo != null &&
                    storage!.storeLogo!.isNotEmpty)
                  Center(
                    child: ClipRRect(
                      borderRadius: BorderRadius.circular(12),
                      child: Image.network(
                        storeLogoUrl, // استخدام الرابط المتغير بناءً على البيئة
                        height: 120,
                        fit: BoxFit.cover,
                        errorBuilder: (context, error, stackTrace) => Container(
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
                Card(
                  elevation: 3,
                  shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(12)),
                  margin: const EdgeInsets.symmetric(vertical: 8),
                  child: ListTile(
                    leading: const Icon(Icons.store, color: Colors.blue),
                    title: Text("اسم المتجر"),
                    subtitle: Text(storage!.storeName ?? '-'),
                  ),
                ),

                // 🏠 عنوان المتجر
                Card(
                  elevation: 3,
                  shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(12)),
                  margin: const EdgeInsets.symmetric(vertical: 8),
                  child: ListTile(
                    leading: const Icon(Icons.location_on, color: Colors.green),
                    title: Text("عنوان المتجر"),
                    subtitle: Text(storage!.storeAddress ?? '-'),
                  ),
                ),

                // 📝 وصف المتجر
                Card(
                  elevation: 3,
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(12),
                  ),
                  margin: const EdgeInsets.symmetric(vertical: 8),
                  child: Padding(
                    padding: const EdgeInsets.all(12.0),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        // DESCRIPTION
                        ListTile(
                          leading: const Icon(Icons.description,
                              color: Colors.orange),
                          title: const Text("وصف المتجر"),
                          subtitle: Text(storage!.storeMetaDescription ?? '-'),
                          contentPadding: EdgeInsets.zero,
                        ),

                        const SizedBox(height: 20),
                        Divider(color: Colors.grey.shade300, thickness: 0.7),
                        const SizedBox(height: 10),

                        // SOCIAL BUTTONS
                        Center(
                          child: Wrap(
                            spacing: 20,
                            runSpacing: 20,
                            alignment: WrapAlignment.center,
                            children: [
                              if (storage?.facebookLink != null &&
                                  storage!.facebookLink!.isNotEmpty)
                                socialButton(
                                  image: 'assets/images/facebook.png',
                                  onTap: () => openLink(storage!.facebookLink!),
                                ),
                              if (storage?.telegramLink != null &&
                                  storage!.telegramLink!.isNotEmpty)
                                socialButton(
                                  image: 'assets/images/telegram.png',
                                  onTap: () => openLink(storage!.telegramLink!),
                                ),
                              if (storage?.whatsappLink != null &&
                                  storage!.whatsappLink!.isNotEmpty)
                                socialButton(
                                  image: 'assets/images/whatsapp.png',
                                  onTap: () => openLink(storage!.whatsappLink!),
                                ),
                            ],
                          ),
                        ),
                      ],
                    ),
                  ),
                )
              ],
            ),
          ),
        ),
      ),
    );
  }
}

// ================= SOCIAL BUTTON ==================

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
      padding: EdgeInsets.all(10),
      decoration: BoxDecoration(
        shape: BoxShape.circle,
        color: Colors.white,
        boxShadow: [
          BoxShadow(
            color: Colors.black.withOpacity(0.09),
            blurRadius: 8,
            offset: Offset(0, 3),
          ),
        ],
      ),
      child: Image.asset(image, fit: BoxFit.contain),
    ),
  );
}

// import 'package:flutter/material.dart';
// import 'package:flutter/services.dart';
// import 'package:get/get.dart';
// import 'package:gomlamasr/models/source/local/customer_local_storage.dart';
// import 'package:gomlamasr/views/common_widgets/custom_appbar.dart';
// import 'package:shared_preferences/shared_preferences.dart';
// import 'package:url_launcher/url_launcher.dart';

// class AboutUsScreen extends StatefulWidget {
//   const AboutUsScreen({Key? key}) : super(key: key);

//   @override
//   State<AboutUsScreen> createState() => _AboutUsScreenState();
// }

// class _AboutUsScreenState extends State<AboutUsScreen> {
//   CustomerLocalStorage? storage;

//   @override
//   void initState() {
//     super.initState();
//     _initStorage();
//   }

//   Future<void> _initStorage() async {
//     final prefs = await SharedPreferences.getInstance();
//     setState(() {
//       storage = CustomerLocalStorage(sharedPreferences: prefs);
//     });
//   }

//   Future<void> openLink(String url) async {
//     final uri = Uri.parse(url);

//     if (!await launchUrl(uri, mode: LaunchMode.externalApplication)) {
//       Get.snackbar("خطأ", "لا يمكن فتح الرابط",
//           snackPosition: SnackPosition.BOTTOM);
//     }
//   }

//   @override
//   Widget build(BuildContext context) {
//     if (storage == null) {
//       return const Scaffold(
//         body: Center(child: CircularProgressIndicator()),
//       );
//     }

//     return AnnotatedRegion<SystemUiOverlayStyle>(
//       value: SystemUiOverlayStyle(
//         statusBarColor: Get.theme.primaryColor, // لون الـ StatusBar
//         statusBarIconBrightness: Brightness.light, // أيقونات بيضاء
//       ),
//       child: SafeArea(
//         child: Scaffold(
//           backgroundColor: Get.theme.colorScheme.onBackground, // خلفية ناعمة
//           appBar: CustomAppBar(
//             title: "معلومات عن المتجر",
//             backgroundColor: Get.theme.colorScheme.background, // نفس لون الثيم
//             textColor: Colors.black87,
//             centerTitle: true,
//             bottomHeight: 0,
//             borderRadius: 0,
//             showBackButton: false,
//             elevation: 4.0,
//             shadowColor: const Color(0xFFDBDBDB),
//           ),

//           body: SingleChildScrollView(
//             padding: const EdgeInsets.all(16),
//             child: Column(
//               crossAxisAlignment: CrossAxisAlignment.start,
//               children: [
//                 // 🖼 صورة المتجر
//                 if (storage!.storeLogo != null &&
//                     storage!.storeLogo!.isNotEmpty)
//                   Center(
//                     child: ClipRRect(
//                       borderRadius: BorderRadius.circular(12),
//                       child: Image.network(
//                         "https://staging.gomlamasr.com/uploads/users/store_logo/${storage!.storeLogo}",
//                         height: 120,
//                         fit: BoxFit.cover,
//                         errorBuilder: (context, error, stackTrace) => Container(
//                           height: 120,
//                           width: 120,
//                           color: Colors.grey[200],
//                           child: const Icon(Icons.store,
//                               size: 60, color: Colors.grey),
//                         ),
//                       ),
//                     ),
//                   ),
//                 const SizedBox(height: 24),

//                 // 🏷 اسم المتجر
//                 Card(
//                   elevation: 3,
//                   shape: RoundedRectangleBorder(
//                       borderRadius: BorderRadius.circular(12)),
//                   margin: const EdgeInsets.symmetric(vertical: 8),
//                   child: ListTile(
//                     leading: const Icon(Icons.store, color: Colors.blue),
//                     title: Text("اسم المتجر"),
//                     subtitle: Text(storage!.storeName ?? '-'),
//                   ),
//                 ),

//                 // 🏠 عنوان المتجر
//                 Card(
//                   elevation: 3,
//                   shape: RoundedRectangleBorder(
//                       borderRadius: BorderRadius.circular(12)),
//                   margin: const EdgeInsets.symmetric(vertical: 8),
//                   child: ListTile(
//                     leading: const Icon(Icons.location_on, color: Colors.green),
//                     title: Text("عنوان المتجر"),
//                     subtitle: Text(storage!.storeAddress ?? '-'),
//                   ),
//                 ),

//                 // 📝 وصف المتجر
//                 // Card(
//                 //   elevation: 3,
//                 //   shape: RoundedRectangleBorder(
//                 //       borderRadius: BorderRadius.circular(12)),
//                 //   margin: const EdgeInsets.symmetric(vertical: 8),
//                 //   child: ListTile(
//                 //     leading:
//                 //         const Icon(Icons.description, color: Colors.orange),
//                 //     title: Text("وصف المتجر"),
//                 //     subtitle: Text(storage!.storeMetaDescription ?? '-'),
//                 //   ),
//                 // ),

//                 Card(
//                   elevation: 3,
//                   shape: RoundedRectangleBorder(
//                     borderRadius: BorderRadius.circular(12),
//                   ),
//                   margin: const EdgeInsets.symmetric(vertical: 8),
//                   child: Padding(
//                     padding: const EdgeInsets.all(12.0),
//                     child: Column(
//                       crossAxisAlignment: CrossAxisAlignment.start,
//                       children: [
//                         // DESCRIPTION
//                         ListTile(
//                           leading: const Icon(Icons.description,
//                               color: Colors.orange),
//                           title: const Text("وصف المتجر"),
//                           subtitle: Text(storage!.storeMetaDescription ?? '-'),
//                           contentPadding: EdgeInsets.zero,
//                         ),

//                         const SizedBox(height: 20),
//                         Divider(color: Colors.grey.shade300, thickness: 0.7),
//                         const SizedBox(height: 10),

//                         // SOCIAL BUTTONS
//                         Center(
//                           child: Wrap(
//                             spacing: 20,
//                             runSpacing: 20,
//                             alignment: WrapAlignment.center,
//                             children: [
//                               if (storage?.facebookLink != null &&
//                                   storage!.facebookLink!.isNotEmpty)
//                                 socialButton(
//                                   image: 'assets/images/facebook.png',
//                                   onTap: () => openLink(storage!.facebookLink!),
//                                 ),
//                               if (storage?.telegramLink != null &&
//                                   storage!.telegramLink!.isNotEmpty)
//                                 socialButton(
//                                   image: 'assets/images/telegram.png',
//                                   onTap: () => openLink(storage!.telegramLink!),
//                                 ),
//                               if (storage?.whatsappLink != null &&
//                                   storage!.whatsappLink!.isNotEmpty)
//                                 socialButton(
//                                   image: 'assets/images/whatsapp.png',
//                                   onTap: () => openLink(storage!.whatsappLink!),
//                                 ),
//                             ],
//                           ),
//                         ),
//                       ],
//                     ),
//                   ),
//                 )
//               ],
//             ),
//           ),
//         ),
//       ),
//     );
//   }
// }

// // ================= SOCIAL BUTTON ==================

// Widget socialButton({
//   required String image,
//   required Function() onTap,
// }) {
//   return InkWell(
//     onTap: onTap,
//     borderRadius: BorderRadius.circular(50),
//     child: Container(
//       width: 55,
//       height: 55,
//       padding: EdgeInsets.all(10),
//       decoration: BoxDecoration(
//         shape: BoxShape.circle,
//         color: Colors.white,
//         boxShadow: [
//           BoxShadow(
//             color: Colors.black.withOpacity(0.09),
//             blurRadius: 8,
//             offset: Offset(0, 3),
//           ),
//         ],
//       ),
//       child: Image.asset(image, fit: BoxFit.contain),
//     ),
//   );
// }
