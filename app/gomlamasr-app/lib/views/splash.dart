import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:gomlamasr/constants/assets.dart';
import 'package:gomlamasr/models/source/local/customer_local_storage.dart';
import 'package:gomlamasr/models/source/local/store_local_storage.dart';
// import 'package:gomlamasr/models/source/local/customer_local_storage.dart';
import 'package:gomlamasr/utils/helper.dart';
// import 'package:gomlamasr/views/welcome.dart';
import 'package:lottie/lottie.dart';
import 'package:shared_preferences/shared_preferences.dart';
// import 'package:shared_preferences/shared_preferences.dart';

class SplashScreen extends StatefulWidget {
  const SplashScreen({Key? key}) : super(key: key);

  @override
  State<SplashScreen> createState() => _SplashScreenState();
}

class _SplashScreenState extends State<SplashScreen>
    with SingleTickerProviderStateMixin {
  late AnimationController _controller;
  late Animation<double> _fadeAnimation;

  @override
  void initState() {
    super.initState();

    _controller = AnimationController(
      duration: const Duration(seconds: 2),
      vsync: this,
    );

    _fadeAnimation = CurvedAnimation(
      parent: _controller,
      curve: Curves.easeIn,
    );

    // تأجيل التوجيه بعد انتهاء بناء الصفحة
    WidgetsBinding.instance.addPostFrameCallback((_) async {
      // تأكد أن GetX dependencies جاهزة
      final sharedPreferences = await SharedPreferences.getInstance();
      if (!Get.isRegistered<CustomerLocalStorage>()) {
        Get.put(CustomerLocalStorage(sharedPreferences: sharedPreferences));
      }

      final storage = Get.find<CustomerLocalStorage>();
      final customer = storage.getCustomer();
      // final hasFavorites = storage.hasFavoriteStores();

      final storeStorage = Get.find<StoreLocalStorage>();
      // print(customer);

      if (customer != null && storeStorage.hasStores()) {
        // if (customer != null && hasFavorites) {
        // عنده حساب ومتاجر متابعها
        Get.offAllNamed('/dashboard');
      } else {
        // يا إما مش مسجل يا إما مفيش متجر
        Get.offAllNamed('/login'); // ✅ بدل '/registration'
      }
    });

    // ابدأ الأنيميشن بعد ثانية واحدة
    Future.delayed(const Duration(seconds: 1), () {
      _controller.forward();
    });

    // انتقل إلى WelcomeScreen بعد 3 ثواني
    // Future.delayed(
    //   const Duration(seconds: 7),
    //   () => Get.offAll(() => const WelcomeScreen()),
    // );
  }

  @override
  void dispose() {
    _controller.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return SafeArea(
      child: Scaffold(
        backgroundColor: Get.theme.primaryColor,
        body: Center(
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              // Image.asset(
              //   Assets.imagesAppIcon,
              //   scale: 2.5,
              // ),
              Lottie.asset(
                Assets.splashAppIcon,
                width: 250,
                addRepaintBoundary: true,
                repeat: false,
                fit: BoxFit.cover,
                decoder: customDecoder,
              ),
              const SizedBox(height: 20),
              FadeTransition(
                opacity: _fadeAnimation,
                child: Text(
                  "app_name".tr,
                  style: const TextStyle(
                    fontSize: 20,
                    color: Colors.white,
                    fontWeight: FontWeight.w700,
                  ),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}
