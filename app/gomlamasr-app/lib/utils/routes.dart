import 'package:get/get.dart';
import 'package:gomlamasr/views/about_us.dart';
import 'package:gomlamasr/views/auth/forgot_password.dart';
import 'package:gomlamasr/views/auth/verify_otp.dart';
import 'package:gomlamasr/views/cart.dart';
import 'package:gomlamasr/views/dashboard.dart';
import 'package:gomlamasr/views/home.dart';
import 'package:gomlamasr/views/auth/login.dart';
import 'package:gomlamasr/views/order/order_response.dart';
import 'package:gomlamasr/views/profile.dart';
import 'package:gomlamasr/views/auth/registration.dart';
import 'package:gomlamasr/views/splash.dart';
import 'package:gomlamasr/views/store/favorite-stores.dart';
import 'package:gomlamasr/views/store/stores.dart';
import 'package:gomlamasr/views/user/user.dart';
import 'package:gomlamasr/views/vegetable_detail.dart';
import 'package:gomlamasr/views/vegetables.dart';
import 'package:gomlamasr/views/welcome.dart';
import 'package:gomlamasr/views/categories.dart';
import 'package:gomlamasr/views/category.dart';
import 'package:gomlamasr/views/order/order_screen.dart';

class MyRoutes {
  static final List<GetPage> pages = [
    GetPage(name: '/splash', page: () => SplashScreen()),
    // GetPage(name: '/splash', page: () => HomeScreen()), // for testing purpose
    GetPage(name: '/', page: () => WelcomeScreen()),
    GetPage(name: '/registration', page: () => RegistrationScreen()),
    GetPage(name: '/login', page: () => LoginScreen()),
    GetPage(name: '/forgot-password', page: () => ForgotPasswordScreen()),
    GetPage(name: '/verify-otp', page: () => VerifyOtpScreen()),
    GetPage(name: '/dashboard', page: () => HomeScreen()),
    GetPage(name: '/home', page: () => DashboardScreen()),
    GetPage(name: '/categories', page: () => Categories()),
    GetPage(name: '/category', page: () => CategoryPage()),
    GetPage(name: '/cart', page: () => CartScreen()),
    GetPage(name: '/profile', page: () => Profile()),
    GetPage(name: '/user', page: () => UserPage()),
    GetPage(name: '/vegetables', page: () => VegetablesScreen()),
    GetPage(name: '/order', page: () => OrderScreen()),
    GetPage(name: '/orderresponse', page: () => OrderResponseScreen()),
    GetPage(name: '/aboutus', page: () => AboutUsScreen()),
    GetPage(name: '/store', page: () => StoreScreen()),
    GetPage(name: '/favorite-stores', page: () => FavoriteStoresScreen()),
    //GetPage(name: '/search', page: () => VegetablesSearchScreen()),
    GetPage(name: '/details', page: () => VegetableDetailScreen()),
    //GetPage(name: '/ArExperience', page: () => ArExperience()),
  ];
}
