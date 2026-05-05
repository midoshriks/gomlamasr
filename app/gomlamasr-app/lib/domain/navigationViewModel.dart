import 'package:get/get.dart';

class NavigationViewModel extends GetxController {
  static NavigationViewModel get instance => Get.find<NavigationViewModel>();
  
  final RxBool showBottomNav = true.obs;
  final RxInt currentTabIndex = 0.obs;
  
  void hideBottomNav() {
    showBottomNav.value = false;
  }
  
  void showBottomNavigation() {
    showBottomNav.value = true;
  }
  
  void setCurrentTab(int index) {
    currentTabIndex.value = index;
  }
  
  void navigateToMainTab(int tabIndex) {
    currentTabIndex.value = tabIndex;
    showBottomNavigation();
    Get.until((route) => route.settings.name == '/dashboard');
  }
  
  void navigateToVegetables({Map<String, dynamic>? arguments}) {
    hideBottomNav();
    Get.toNamed('/vegetables', arguments: arguments);
  }
  
  void navigateToVegetableDetail({required dynamic product}) {
    hideBottomNav();
    Get.toNamed('/details', arguments: product);
  }
  
  void navigateToCategoriesWithSubs() {
    hideBottomNav();
    Get.toNamed('/categories_with_subs');
  }
  
  void navigateBack() {
    Get.back();
    // Check if we're back to main screen and show bottom nav
    if (Get.currentRoute == '/dashboard') {
      showBottomNavigation();
    }
  }
}