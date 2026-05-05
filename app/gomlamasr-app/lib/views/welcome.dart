import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:gomlamasr/constants/assets.dart';
import 'package:gomlamasr/views/auth/registration.dart';
// import 'package:gomlamasr/views/common_widgets/appBar.dart';

class WelcomeScreen extends StatelessWidget {
  const WelcomeScreen({Key? key}) : super(key: key);

  @override
  Widget build(BuildContext context) {
    return SafeArea(
      child: Scaffold(
        // appBar: const MyAppBar(),
        backgroundColor: Get.theme.scaffoldBackgroundColor,
        body: Stack(
          children: [
            Container(
                decoration: BoxDecoration(
                    image: DecorationImage(
              image: AssetImage(Assets.imagesWelcomeBg),
              fit: BoxFit.cover,
            ))),
            Container(
              alignment: Alignment.center,
              child: Padding(
                padding: const EdgeInsets.all(16.0),
                child: Column(
                  children: [
                    SizedBox(
                      height: 44,
                    ),
                    CircleAvatar(
                      backgroundColor: Get.theme.cardColor,
                      radius: 36,
                      child: Padding(
                        padding: const EdgeInsets.all(8.0),
                        child: Image.asset(
                          Assets.imagesAppIcon,
                          scale: 4.0,
                        ),
                      ),
                    ),
                    SizedBox(
                      height: 32,
                    ),
                    Container(
                      margin: const EdgeInsets.symmetric(horizontal: 8),
                      child: Text(
                        "app_name".tr,
                        textAlign: TextAlign.center,
                        style: TextStyle(
                            fontSize: 24, fontWeight: FontWeight.bold),
                      ),
                    ),
                    SizedBox(
                      height: 20,
                    ),
                    Container(
                      margin: const EdgeInsets.symmetric(horizontal: 32),
                      child: Text(
                        "tagline".tr.tr,
                        textAlign: TextAlign.center,
                        style: TextStyle(
                            fontWeight: FontWeight.w500,
                            fontSize: 14,
                            color: Get.theme.colorScheme.primary),
                      ),
                    ),
                    SizedBox(
                      height: 36,
                    ),
                    TextButton(
                      onPressed: () {
                        var locale = Get.locale?.languageCode == 'ar'
                            ? Locale('en')
                            : Locale('ar');
                        Get.updateLocale(locale);
                      },
                      child: Text(
                        'change_language'.tr,
                        style: TextStyle(
                          fontWeight: FontWeight.bold,
                          color: Get.theme.primaryColor,
                        ),
                      ),
                    ),
                    FractionallySizedBox(
                      widthFactor: 0.5,
                      child: ElevatedButton(
                          onPressed: () {
                            Get.to(() => RegistrationScreen());
                          },
                          style: TextButton.styleFrom(
                            padding: const EdgeInsets.symmetric(vertical: 16),
                            textStyle: TextStyle(
                                fontSize: 14, fontWeight: FontWeight.w500),
                            shape: StadiumBorder(),
                            backgroundColor: Get.theme.primaryColor,
                          ),
                          child: Text(
                            "shop_now".tr,
                            style: TextStyle(color: Colors.white),
                          )),
                    )
                  ],
                ),
              ),
            )
          ],
        ),
      ),
    );
  }
}
