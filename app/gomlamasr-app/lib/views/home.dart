import 'package:animated_theme_switcher/animated_theme_switcher.dart';
import 'package:flutter/cupertino.dart';
import 'package:flutter/material.dart';
import 'package:badges/badges.dart' as badges;
import 'package:get/get.dart';
import 'package:gomlamasr/views/profile.dart';
import 'package:gomlamasr/views/categories.dart';
import 'package:gomlamasr/views/dashboard.dart';
import 'package:gomlamasr/views/cart.dart';
import 'package:gomlamasr/domain/cartViewModel.dart';
import 'package:gomlamasr/domain/FavoriteStoresViewModel.dart';
import 'package:gomlamasr/domain/categorieViewModel.dart';
import 'package:gomlamasr/domain/productViewModel.dart';

class HomeScreen extends StatefulWidget {
  const HomeScreen({Key? key}) : super(key: key);
  static final RxInt currentIndex = 0.obs;
  static _HomeScreenState? instance;

  static void goToPage(int index) {
    instance?._goToPage(index);
  }

  @override
  _HomeScreenState createState() => _HomeScreenState();
}

class _HomeScreenState extends State<HomeScreen>
    with WidgetsBindingObserver, AutomaticKeepAliveClientMixin {
  final ShoppingCartViewModel shoppingCart = Get.find<ShoppingCartViewModel>();
  late final PageController _pageController;

  @override
  bool get wantKeepAlive => true;

  // @override
  // void initState() {
  //   super.initState();
  //   HomeScreen.instance = this; // assign the instance
  //   WidgetsBinding.instance.addObserver(this);
  //   _pageController =
  //       PageController(initialPage: HomeScreen.currentIndex.value);

  //   // تأجيل أي تحديث للـ Rx بعد انتهاء build
  //   WidgetsBinding.instance.addPostFrameCallback((_) {
  //     shoppingCart.getCartItemList();
  //   });
  // }

  @override
  void initState() {
    super.initState();
    HomeScreen.instance = this; // <-- assign the instance
    WidgetsBinding.instance.addObserver(this);
    _pageController =
        PageController(initialPage: HomeScreen.currentIndex.value);
    shoppingCart.getCartItemList();
  }

  void _goToPage(int index) {
    HomeScreen.currentIndex.value = index;
    // print(index);
    _pageController.animateToPage(
      index,
      duration: const Duration(milliseconds: 300),
      curve: Curves.easeInOut,
    );
  }

  @override
  void dispose() {
    _pageController.dispose();
    WidgetsBinding.instance.removeObserver(this);
    super.dispose();
  }

  Future<void> _doRefresh() async {
    try {
      if (Get.isRegistered<FavoriteStoresViewModel>()) {
        await Get.find<FavoriteStoresViewModel>().refreshStore();
      }
      if (Get.isRegistered<CategorieViewModel>()) {
        await Get.find<CategorieViewModel>().refreshCategories();
      }
      if (Get.isRegistered<ProductViewModel>()) {
        await Get.find<ProductViewModel>().refreshProducts();
      }
    } catch (e) {
      print('_doRefresh error: $e');
    }
  }

  @override
  void didChangeAppLifecycleState(AppLifecycleState state) async {
    if (state == AppLifecycleState.paused ||
        state == AppLifecycleState.inactive ||
        state == AppLifecycleState.detached) {
      await shoppingCart.persistCartItems();
    }

    // ← أضف السطرين دول بس
    if (state == AppLifecycleState.resumed) {
      await _doRefresh();
    }
  }

  @override
  Widget build(BuildContext context) {
    super.build(context);
    return ThemeSwitchingArea(
      child: SafeArea(
        child: Scaffold(
          body: PageView(
            controller: _pageController,
            onPageChanged: (index) => HomeScreen.currentIndex.value = index,
            children: [
              DashboardScreen(),
              Categories(),
              CartScreen(),
              Profile(),
            ],
          ),
          bottomNavigationBar: _buildBottomNavigationBar(),
        ),
      ),
    );
  }

  Widget _buildBottomNavigationBar() {
    return Obx(() {
      return BottomNavigationBar(
        currentIndex: HomeScreen.currentIndex.value,
        selectedItemColor: Get.theme.primaryColor,
        unselectedItemColor: Colors.grey,
        onTap: (index) {
          print(index);
          _pageController.animateToPage(
            index,
            duration: const Duration(milliseconds: 250),
            curve: Curves.easeInOut,
          );
        },
        items: [
          _buildItem(
              HomeScreen.currentIndex.value == 0
                  ? Icons.home_rounded
                  : Icons.home_outlined,
              "home".tr),
          _buildItem(
              HomeScreen.currentIndex.value == 1
                  ? CupertinoIcons.cube_box_fill
                  : CupertinoIcons.cube_box,
              "categories".tr),
          _buildCartItem(),
          _buildItem(
              HomeScreen.currentIndex.value == 3
                  ? Icons.settings
                  : Icons.settings_outlined,
              "settings".tr),
        ],
      );
    });
  }

  BottomNavigationBarItem _buildItem(IconData icon, String label) =>
      BottomNavigationBarItem(icon: Icon(icon), label: label);

  BottomNavigationBarItem _buildCartItem() {
    return BottomNavigationBarItem(
      icon: StreamBuilder<int>(
        stream: shoppingCart.cartUpdates,
        builder: (context, snapshot) {
          final int cartCount = snapshot.data ?? 0;
          return AnimatedSwitcher(
            duration: const Duration(milliseconds: 250),
            child: cartCount > 0
                ? badges.Badge(
                    key: ValueKey(cartCount),
                    badgeContent: Text(
                      cartCount.toString(),
                      style: const TextStyle(color: Colors.white, fontSize: 12),
                    ),
                    position: badges.BadgePosition.topEnd(top: -10, end: -10),
                    child: const Icon(Icons.shopping_cart_rounded),
                  )
                : const Icon(Icons.shopping_cart_outlined, key: ValueKey(0)),
          );
        },
      ),
      label: "cart_title".tr,
    );
  }
}
